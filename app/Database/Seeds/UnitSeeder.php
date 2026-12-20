<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;
class UnitSeeder extends Seeder {
    public function run(): void {
        $now = date('Y-m-d H:i:s');
        $rows = [
            ['name'=>'Kilogram','abbreviation'=>'kg'],
            ['name'=>'Gram','abbreviation'=>'g'],
            ['name'=>'Piece','abbreviation'=>'pc'],
            ['name'=>'Liter','abbreviation'=>'L'],
            ['name'=>'Milliliter','abbreviation'=>'ml'],
            ['name'=>'Pack','abbreviation'=>'pack'],
            ['name'=>'Bottle','abbreviation'=>'btl'],
        ];
        foreach ($rows as $r) {
            if (!$this->db->table('units')->where('name',$r['name'])->countAllResults()) {
                $r['created_at']=$now; $r['updated_at']=$now;
                $this->db->table('units')->insert($r);
            }
        }
    }
}
