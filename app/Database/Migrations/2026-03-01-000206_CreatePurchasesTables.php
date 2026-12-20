<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreatePurchasesTables extends Migration {
    public function up(): void {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'auto_increment'=>true],
            'supplier_id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'null'=>true],
            'reference_no' => ['type'=>'VARCHAR','constraint'=>60,'null'=>true],
            'purchase_date' => ['type'=>'DATE'],
            'total_cost' => ['type'=>'DECIMAL','constraint'=>'10,2','default'=>'0.00'],
            'notes' => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'created_by' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'null'=>true],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('supplier_id');
        $this->forge->addKey('purchase_date');
        $this->forge->addForeignKey('supplier_id','suppliers','id','SET NULL','CASCADE');
        $this->forge->addForeignKey('created_by','users','id','SET NULL','CASCADE');
        $this->forge->createTable('purchases', true);

        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'auto_increment'=>true],
            'purchase_id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true],
            'ingredient_id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true],
            'quantity' => ['type'=>'DECIMAL','constraint'=>'12,3','default'=>'0.000'],
            'unit_cost' => ['type'=>'DECIMAL','constraint'=>'10,2','default'=>'0.00'],
            'line_total' => ['type'=>'DECIMAL','constraint'=>'10,2','default'=>'0.00'],
            'expiry_date' => ['type'=>'DATE','null'=>true],
            'batch_no' => ['type'=>'VARCHAR','constraint'=>60,'null'=>true],
            'created_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('purchase_id');
        $this->forge->addKey('ingredient_id');
        $this->forge->addForeignKey('purchase_id','purchases','id','CASCADE','CASCADE');
        $this->forge->addForeignKey('ingredient_id','ingredients','id','RESTRICT','CASCADE');
        $this->forge->createTable('purchase_items', true);
    }
    public function down(): void {
        $this->forge->dropTable('purchase_items', true);
        $this->forge->dropTable('purchases', true);
    }
}
