<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreateRecipeItemsTable extends Migration {
    public function up(): void {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'auto_increment'=>true],
            'recipe_id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true],
            'ingredient_id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true],
            'qty' => ['type'=>'DECIMAL','constraint'=>'12,3','default'=>'0.000'],
            'created_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('recipe_id');
        $this->forge->addKey('ingredient_id');
        $this->forge->addForeignKey('recipe_id','recipes','id','CASCADE','CASCADE');
        $this->forge->addForeignKey('ingredient_id','ingredients','id','RESTRICT','CASCADE');
        $this->forge->createTable('recipe_items', true);
    }
    public function down(): void { $this->forge->dropTable('recipe_items', true); }
}
