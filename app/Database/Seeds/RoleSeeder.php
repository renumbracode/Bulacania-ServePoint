<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
        $roles = [
            ['name' => 'Owner',   'slug' => 'owner',   'description' => 'Full system access.', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Manager', 'slug' => 'manager', 'description' => 'Manages operations and reports.', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Cashier', 'slug' => 'cashier', 'description' => 'Handles POS and day-to-day sales.', 'created_at' => $now, 'updated_at' => $now],
        ];

        foreach ($roles as $role) {
            $exists = $this->db->table('roles')->where('slug', $role['slug'])->countAllResults();
            if (! $exists) {
                $this->db->table('roles')->insert($role);
            }
        }
    }
}
