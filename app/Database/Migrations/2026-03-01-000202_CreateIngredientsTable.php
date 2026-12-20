<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreateIngredientsTable extends Migration {
    public function up(): void {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'auto_increment'=>true],
            'name' => ['type'=>'VARCHAR','constraint'=>150],
            'unit_id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'null'=>true],
            'current_stock' => ['type'=>'DECIMAL','constraint'=>'12,3','default'=>'0.000'],
            'reorder_level' => ['type'=>'DECIMAL','constraint'=>'12,3','default'=>'0.000'],
            'cost_per_unit' => ['type'=>'DECIMAL','constraint'=>'10,2','default'=>'0.00'],
            'is_active' => ['type'=>'TINYINT','constraint'=>1,'default'=>1],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('name');
        $this->forge->addForeignKey('unit_id','units','id','SET NULL','CASCADE');
        $this->forge->createTable('ingredients', true);
    }
    public function down(): void { $this->forge->dropTable('ingredients', true); }
}
