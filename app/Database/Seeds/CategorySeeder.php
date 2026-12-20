<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
        $rows = [
            ['name' => 'Ulam',   'slug' => 'ulam',   'sort_order' => 1, 'is_active' => 1, 'created_at'=>$now,'updated_at'=>$now],
            ['name' => 'Rice',   'slug' => 'rice',   'sort_order' => 2, 'is_active' => 1, 'created_at'=>$now,'updated_at'=>$now],
            ['name' => 'Drinks', 'slug' => 'drinks', 'sort_order' => 3, 'is_active' => 1, 'created_at'=>$now,'updated_at'=>$now],
            ['name' => 'Snacks', 'slug' => 'snacks', 'sort_order' => 4, 'is_active' => 1, 'created_at'=>$now,'updated_at'=>$now],
            ['name' => 'Extras', 'slug' => 'extras', 'sort_order' => 5, 'is_active' => 1, 'created_at'=>$now,'updated_at'=>$now],
        ];
        foreach ($rows as $row) {
            if (! $this->db->table('categories')->where('slug', $row['slug'])->countAllResults()) {
                $this->db->table('categories')->insert($row);
            }
        }
    }
}
