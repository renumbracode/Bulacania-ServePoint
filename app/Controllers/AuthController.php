<?php

namespace App\Controllers;

use App\Models\AuditLogModel;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to(site_url('dashboard'));
        }

        return view('auth/login', [
            'title' => 'Login',
        ]);
    }

    public function attemptLogin()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]',
            'password' => 'required|min_length[4]|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $ip = (string) ($this->request->getIPAddress() ?? 'unknown');
        $attemptKey = 'login_attempts_' . md5($ip);
        $now = time();
        $window = 10 * 60; // 10 minutes
        $maxAttempts = 5;
        $attempts = session($attemptKey) ?? [];
        if (! is_array($attempts)) $attempts = [];
        $attempts = array_values(array_filter($attempts, static fn($ts) => is_numeric($ts) && ($now - (int) $ts) < $window));
        if (count($attempts) >= $maxAttempts) {
            $wait = $window - ($now - (int) min($attempts));
            $mins = max(1, (int) ceil($wait / 60));
            return redirect()->back()->withInput()->with('error', "Too many failed login attempts. Please try again in about {$mins} minute(s).");
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->findActiveByUsername($username);

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            $attempts[] = $now;
            session()->set($attemptKey, $attempts);

            // Audit failed attempt (no user_id)
            (new AuditLogModel())->log([
                'user_id'     => $user['id'] ?? null,
                'action'      => 'auth.login_failed',
                'entity_type' => 'user',
                'entity_id'   => $user['id'] ?? null,
                'description' => 'Failed login attempt for username: ' . $username,
            ]);

            return redirect()->back()->withInput()->with('error', 'Invalid username or password.');
        }

        session()->remove($attemptKey);

        session()->regenerate();
        session()->set([
            'user_id'      => (int) $user['id'],
            'name'         => $user['name'],
            'username'     => $user['username'],
            'role_id'      => (int) $user['role_id'],
            'role_name'    => $user['role_name'],
            'role_slug'    => $user['role_slug'],
            'is_logged_in' => true,
        ]);

        $userModel->update($user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);

        (new AuditLogModel())->log([
            'user_id'     => $user['id'],
            'action'      => 'auth.login',
            'entity_type' => 'user',
            'entity_id'   => $user['id'],
            'description' => 'User logged in.',
        ]);

        return redirect()->to(site_url('dashboard'))->with('success', 'Welcome back, ' . $user['name'] . '!');
    }

    public function logout()
    {
        $userId = session('user_id');
        if ($userId) {
            (new AuditLogModel())->log([
                'user_id'     => $userId,
                'action'      => 'auth.logout',
                'entity_type' => 'user',
                'entity_id'   => $userId,
                'description' => 'User logged out.',
            ]);
        }

        session()->destroy();
        return redirect()->to(site_url('login'))->with('success', 'You have been logged out.');
    }

    public function forgotPassword()
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to(site_url('dashboard'));
        }
        return view('auth/forgot_password', ['title' => 'Forgot Password']);
    }

    public function sendResetLink()
    {
        $identity = trim((string) $this->request->getPost('identity'));
        if ($identity === '') {
            return redirect()->back()->withInput()->with('error', 'Please enter your username or email.');
        }

        $userModel = new UserModel();
        $user = $userModel->groupStart()
            ->where('username', $identity)
            ->orWhere('email', $identity)
            ->groupEnd()
            ->where('status', 'active')
            ->first();

        // Always respond generically to avoid account enumeration.
        $generic = 'If an account matches that username/email, a password reset link has been prepared.';

        if (! $user) {
            return redirect()->back()->with('success', $generic);
        }

        $token = bin2hex(random_bytes(32));
        $hash = hash('sha256', $token);
        $expires = date('Y-m-d H:i:s', time() + 60 * 60); // 1 hour

        $userModel->update((int) $user['id'], [
            'reset_token_hash' => $hash,
            'reset_expires_at' => $expires,
        ]);

        (new AuditLogModel())->log([
            'user_id'     => (int) $user['id'],
            'action'      => 'auth.password_reset_requested',
            'entity_type' => 'user',
            'entity_id'   => (int) $user['id'],
            'description' => 'Password reset requested.',
        ]);

        $resetLink = site_url('reset-password/' . $token);

        // Local/dev convenience: show link when email may not be configured.
        if (ENVIRONMENT !== 'production') {
            session()->setFlashdata('reset_link', $resetLink);
        }

        return redirect()->back()->with('success', $generic);
    }

    public function resetPassword(string $token)
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to(site_url('dashboard'));
        }

        $token = trim($token);
        if ($token === '' || strlen($token) < 32) {
            return redirect()->to(site_url('forgot-password'))->with('error', 'Invalid or expired reset link.');
        }

        $user = $this->findValidResetUser($token);
        if (! $user) {
            return redirect()->to(site_url('forgot-password'))->with('error', 'This reset link is invalid or has expired.');
        }

        return view('auth/reset_password', [
            'title' => 'Reset Password',
            'token' => $token,
        ]);
    }

    public function handleResetPassword()
    {
        $rules = [
            'token' => 'required|min_length[32]',
            'password' => 'required|min_length[8]|max_length[255]',
            'password_confirm' => 'required|matches[password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $token = trim((string) $this->request->getPost('token'));
        $user = $this->findValidResetUser($token);
        if (! $user) {
            return redirect()->to(site_url('forgot-password'))->with('error', 'This reset link is invalid or has expired. Please request a new one.');
        }

        $userModel = new UserModel();
        $userModel->update((int) $user['id'], [
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'reset_token_hash' => null,
            'reset_expires_at' => null,
            'password_changed_at' => date('Y-m-d H:i:s'),
        ]);

        (new AuditLogModel())->log([
            'user_id'     => (int) $user['id'],
            'action'      => 'auth.password_reset_completed',
            'entity_type' => 'user',
            'entity_id'   => (int) $user['id'],
            'description' => 'Password reset completed.',
        ]);

        return redirect()->to(site_url('login'))->with('success', 'Password reset successful. Please log in with your new password.');
    }

    public function changePassword()
    {
        return view('auth/change_password', [
            'title' => 'Change Password',
            'pageTitle' => 'Change Password',
            'pageSubtitle' => 'Update your account password.',
        ]);
    }

    public function updatePassword()
    {
        $rules = [
            'current_password' => 'required|min_length[4]|max_length[255]',
            'password' => 'required|min_length[8]|max_length[255]',
            'password_confirm' => 'required|matches[password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $userId = (int) session('user_id');
        $userModel = new UserModel();
        $user = $userModel->find($userId);
        if (! $user) {
            return redirect()->to(site_url('login'))->with('error', 'Session expired. Please log in again.');
        }

        $current = (string) $this->request->getPost('current_password');
        if (! password_verify($current, (string) $user['password_hash'])) {
            return redirect()->back()->with('error', 'Current password is incorrect.');
        }

        $newPassword = (string) $this->request->getPost('password');
        if (password_verify($newPassword, (string) $user['password_hash'])) {
            return redirect()->back()->with('error', 'New password must be different from the current password.');
        }

        $userModel->update($userId, [
            'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
            'password_changed_at' => date('Y-m-d H:i:s'),
            'reset_token_hash' => null,
            'reset_expires_at' => null,
        ]);

        (new AuditLogModel())->log([
            'user_id'     => $userId,
            'action'      => 'auth.password_changed',
            'entity_type' => 'user',
            'entity_id'   => $userId,
            'description' => 'User changed their password.',
        ]);

        return redirect()->back()->with('success', 'Password changed successfully.');
    }

    private function findValidResetUser(string $token): ?array
    {
        $hash = hash('sha256', $token);
        $userModel = new UserModel();
        $user = $userModel->where('reset_token_hash', $hash)
            ->where('status', 'active')
            ->first();
        if (! $user) return null;

        $expires = $user['reset_expires_at'] ?? null;
        if (! $expires || strtotime((string) $expires) < time()) {
            return null;
        }
        return $user;
    }
}
