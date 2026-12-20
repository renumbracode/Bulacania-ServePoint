<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreateRecipesTable extends Migration {
    public function up(): void {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'auto_increment'=>true],
            'product_id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true],
            'notes' => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('product_id');
        $this->forge->addForeignKey('product_id','products','id','CASCADE','CASCADE');
        $this->forge->createTable('recipes', true);
    }
    public function down(): void { $this->forge->dropTable('recipes', true); }
}
