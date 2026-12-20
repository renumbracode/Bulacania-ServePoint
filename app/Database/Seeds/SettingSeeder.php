<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
        $defaults = [
            ['key' => 'store_name',     'value' => 'Bulacania Carinderia',                 'group_name' => 'store'],
            ['key' => 'store_address',  'value' => '',                                     'group_name' => 'store'],
            ['key' => 'store_contact',  'value' => '',                                     'group_name' => 'store'],
            ['key' => 'currency',       'value' => 'PHP',                                  'group_name' => 'store'],
            ['key' => 'receipt_footer', 'value' => 'Thank you! Please come again.',        'group_name' => 'store'],
        ];

        foreach ($defaults as $row) {
            $exists = $this->db->table('settings')->where('key', $row['key'])->countAllResults();
            if (! $exists) {
                $row['updated_at'] = $now;
                $this->db->table('settings')->insert($row);
            }
        }
    }
}
