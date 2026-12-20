<?php
namespace App\Controllers;

use App\Models\AuditLogModel;
use App\Models\RoleModel;
use App\Models\UserModel;

class UserController extends BaseController {
    public function index() {
        $users = (new UserModel())
            ->select('users.*, roles.name as role_name, roles.slug as role_slug')
            ->join('roles', 'roles.id = users.role_id', 'left')
            ->orderBy('users.created_at', 'DESC')
            ->findAll();
        $roles = (new RoleModel())->orderBy('name', 'ASC')->findAll();
        return view('users/index', [
            'title' => 'Users',
            'pageTitle' => 'User Management',
            'pageSubtitle' => 'Manage system accounts, roles, and access.',
            'users' => $users,
            'roles' => $roles,
        ]);
    }

    public function store() {
        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
            'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'role_id' => 'required|is_natural_no_zero',
            'password' => 'required|min_length[8]|max_length[255]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $role = (new RoleModel())->find((int) $this->request->getPost('role_id'));
        if (! $role) return redirect()->back()->withInput()->with('error', 'Invalid role.');

        $model = new UserModel();
        $id = $model->insert([
            'role_id' => (int) $role['id'],
            'name' => trim((string) $this->request->getPost('name')),
            'username' => trim((string) $this->request->getPost('username')),
            'email' => trim((string) $this->request->getPost('email')) ?: null,
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'status' => $this->request->getPost('status') === 'inactive' ? 'inactive' : 'active',
        ], true);

        (new AuditLogModel())->log([
            'action' => 'user.created',
            'entity_type' => 'user',
            'entity_id' => $id,
            'description' => 'User account created: ' . trim((string) $this->request->getPost('username')),
        ]);

        return redirect()->to(site_url('users'))->with('success', 'User created.');
    }

    public function toggleStatus($id) {
        $id = (int) $id;
        if ($id === (int) session('user_id')) {
            return redirect()->back()->with('error', 'You cannot deactivate your own account.');
        }
        $model = new UserModel();
        $user = $model->find($id);
        if (! $user) return redirect()->back()->with('error', 'User not found.');

        $newStatus = ($user['status'] ?? 'active') === 'active' ? 'inactive' : 'active';
        $model->update($id, ['status' => $newStatus]);

        (new AuditLogModel())->log([
            'action' => 'user.status_changed',
            'entity_type' => 'user',
            'entity_id' => $id,
            'description' => 'User status changed to ' . $newStatus . '.',
            'old_values' => ['status' => $user['status'] ?? null],
            'new_values' => ['status' => $newStatus],
        ]);

        return redirect()->to(site_url('users'))->with('success', 'User status updated.');
    }

    public function resetPassword($id) {
        $id = (int) $id;
        $model = new UserModel();
        $user = $model->find($id);
        if (! $user) return redirect()->back()->with('error', 'User not found.');

        $tempPassword = $this->generateTempPassword();
        $model->update($id, [
            'password_hash' => password_hash($tempPassword, PASSWORD_DEFAULT),
            'reset_token_hash' => null,
            'reset_expires_at' => null,
            'password_changed_at' => date('Y-m-d H:i:s'),
        ]);

        (new AuditLogModel())->log([
            'action' => 'user.password_reset_by_admin',
            'entity_type' => 'user',
            'entity_id' => $id,
            'description' => 'Password reset by admin for user ' . ($user['username'] ?? $id) . '.',
        ]);

        return redirect()->to(site_url('users'))->with('success', 'Password reset for ' . ($user['username'] ?? 'user') . '. Temporary password: ' . $tempPassword);
    }

    private function generateTempPassword(): string {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789!@#$%';
        $out = '';
        $max = strlen($chars) - 1;
        for ($i = 0; $i < 12; $i++) {
            $out .= $chars[random_int(0, $max)];
        }
        return $out;
    }
}
