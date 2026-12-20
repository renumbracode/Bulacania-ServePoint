<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $ownerRole = $this->db->table('roles')->where('slug', 'owner')->get()->getRowArray();
        if (! $ownerRole) {
            return;
        }

        $exists = $this->db->table('users')->where('username', 'owner')->countAllResults();
        if ($exists) {
            return;
        }

        $now = date('Y-m-d H:i:s');
        $this->db->table('users')->insert([
            'role_id'       => $ownerRole['id'],
            'name'          => 'System Owner',
            'username'      => 'owner',
            'email'         => null,
            'password_hash' => password_hash('owner123', PASSWORD_DEFAULT),
            'status'        => 'active',
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);
    }
}
