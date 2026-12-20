<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreateFinanceTables extends Migration {
    public function up(): void {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'auto_increment'=>true],
            'txn_date' => ['type'=>'DATE'],
            'type' => ['type'=>'ENUM','constraint'=>['cash_in','cash_out','adjustment']],
            'category' => ['type'=>'VARCHAR','constraint'=>80,'null'=>true],
            'amount' => ['type'=>'DECIMAL','constraint'=>'10,2','default'=>'0.00'],
            'reference' => ['type'=>'VARCHAR','constraint'=>100,'null'=>true],
            'notes' => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'created_by' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'null'=>true],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('txn_date');
        $this->forge->addForeignKey('created_by','users','id','SET NULL','CASCADE');
        $this->forge->createTable('cash_transactions', true);

        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'auto_increment'=>true],
            'txn_date' => ['type'=>'DATE'],
            'type' => ['type'=>'ENUM','constraint'=>['cash_in','cash_out','service_fee','adjustment']],
            'amount' => ['type'=>'DECIMAL','constraint'=>'10,2','default'=>'0.00'],
            'fee_amount' => ['type'=>'DECIMAL','constraint'=>'10,2','default'=>'0.00'],
            'reference' => ['type'=>'VARCHAR','constraint'=>100,'null'=>true],
            'notes' => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'created_by' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'null'=>true],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('txn_date');
        $this->forge->addForeignKey('created_by','users','id','SET NULL','CASCADE');
        $this->forge->createTable('gcash_transactions', true);
    }
    public function down(): void {
        $this->forge->dropTable('gcash_transactions', true);
        $this->forge->dropTable('cash_transactions', true);
    }
}
