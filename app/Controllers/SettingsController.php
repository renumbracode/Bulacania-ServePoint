<?php

namespace App\Controllers;

use App\Models\AuditLogModel;
use App\Models\SettingModel;

class SettingsController extends BaseController
{
    public function index()
    {
        $settingModel = new SettingModel();
        $settings     = $settingModel->getMany([
            'store_name', 'store_address', 'store_contact', 'store_logo', 'currency', 'receipt_footer',
        ]);

        return view('settings/index', [
            'title'        => 'Settings',
            'pageTitle'    => 'Settings',
            'pageSubtitle' => 'Manage your store profile and system preferences.',
            'settings'     => $settings,
        ]);
    }

    public function saveStore()
    {
        $rules = [
            'store_name'     => 'required|min_length[2]|max_length[150]',
            'store_address'  => 'permit_empty|max_length[255]',
            'store_contact'  => 'permit_empty|max_length[100]',
            'currency'       => 'required|max_length[10]',
            'receipt_footer' => 'permit_empty|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $settingModel = new SettingModel();
        $fields       = ['store_name', 'store_address', 'store_contact', 'currency', 'receipt_footer'];
        $old          = $settingModel->getMany($fields);
        $new          = [];

        foreach ($fields as $field) {
            $value = trim((string) $this->request->getPost($field));
            $settingModel->setValue($field, $value, 'store');
            $new[$field] = $value;
        }

        (new AuditLogModel())->log([
            'action'      => 'settings.store_updated',
            'entity_type' => 'settings',
            'entity_id'   => 'store',
            'description' => 'Store settings updated.',
            'old_values'  => $old,
            'new_values'  => $new,
        ]);

        return redirect()->to(site_url('settings'))->with('success', 'Store settings saved.');
    }

    public function backup()
    {
        $db = config('Database')->default;
        $host = $db['hostname'] ?? 'localhost';
        $user = $db['username'] ?? 'root';
        $pass = $db['password'] ?? '';
        $name = $db['database'] ?? 'bulacania_servepoint';

        // Configurable via env; fall back to common locations then PATH.
        $mysqldump = (string) (env('database.default.mysqldumpPath') ?? '');
        $candidates = array_filter([
            $mysqldump,
            'C:\xampp\mysql\bin\mysqldump.exe',
            'C:\Program Files\MariaDB 10.4\bin\mysqldump.exe',
            'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysqldump.exe',
            '/usr/bin/mysqldump',
            '/usr/local/bin/mysqldump',
            'mysqldump',
        ]);
        $bin = 'mysqldump';
        foreach ($candidates as $c) {
            if ($c === 'mysqldump') { $bin = $c; break; }
            if (is_file($c)) { $bin = $c; break; }
        }

        $filename = $name . '-backup-' . date('Ymd-His') . '.sql';
        $dir = WRITEPATH . 'uploads/backups';
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        $tmp = $dir . DIRECTORY_SEPARATOR . $filename;

        $passArg = $pass !== '' ? ' --password=' . escapeshellarg($pass) : '';
        $cmd = escapeshellarg($bin)
            . ' --host=' . escapeshellarg($host)
            . ' --user=' . escapeshellarg($user)
            . $passArg
            . ' --single-transaction --routines --triggers --result-file=' . escapeshellarg($tmp)
            . ' ' . escapeshellarg($name) . ' 2>&1';

        $output = [];
        $code = 0;
        exec($cmd, $output, $code);

        if ($code !== 0 || !is_file($tmp) || filesize($tmp) === 0) {
            $msg = 'Backup failed. Set database.default.mysqldumpPath in .env or ensure mysqldump is in PATH.';
            if (!empty($output)) $msg .= ' (' . trim(implode(' ', array_slice($output, -1))) . ')';
            return redirect()->to(site_url('settings'))->with('error', $msg);
        }

        (new AuditLogModel())->log([
            'action' => 'system.backup',
            'entity_type' => 'database',
            'entity_id' => $name,
            'description' => 'Database backup downloaded: ' . $filename,
        ]);

        return $this->response->download($tmp, null)->setFileName($filename);
    }
}
