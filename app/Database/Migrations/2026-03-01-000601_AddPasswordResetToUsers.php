<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class AddPasswordResetToUsers extends Migration {
    public function up(): void {
        $fields = [
            'reset_token_hash' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'last_login_at'],
            'reset_expires_at' => ['type' => 'DATETIME', 'null' => true, 'after' => 'reset_token_hash'],
            'password_changed_at' => ['type' => 'DATETIME', 'null' => true, 'after' => 'reset_expires_at'],
        ];
        $this->forge->addColumn('users', $fields);
    }

    public function down(): void {
        $this->forge->dropColumn('users', ['reset_token_hash', 'reset_expires_at', 'password_changed_at']);
    }
}
