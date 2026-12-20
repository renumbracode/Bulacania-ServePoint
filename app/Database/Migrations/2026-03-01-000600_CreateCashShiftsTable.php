<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateCashShiftsTable extends Migration {
    public function up(): void {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'auto_increment'=>true],
            'business_date' => ['type'=>'DATE'],
            'opened_by' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'null'=>true],
            'opened_at' => ['type'=>'DATETIME'],
            'opening_cash' => ['type'=>'DECIMAL','constraint'=>'12,2','default'=>'0.00'],
            'closed_by' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'null'=>true],
            'closed_at' => ['type'=>'DATETIME','null'=>true],
            'counted_cash' => ['type'=>'DECIMAL','constraint'=>'12,2','null'=>true],
            'expected_cash' => ['type'=>'DECIMAL','constraint'=>'12,2','null'=>true],
            'cash_sales_total' => ['type'=>'DECIMAL','constraint'=>'12,2','default'=>'0.00'],
            'cash_in_total' => ['type'=>'DECIMAL','constraint'=>'12,2','default'=>'0.00'],
            'cash_out_total' => ['type'=>'DECIMAL','constraint'=>'12,2','default'=>'0.00'],
            'variance' => ['type'=>'DECIMAL','constraint'=>'12,2','null'=>true],
            'notes' => ['type'=>'TEXT','null'=>true],
            'status' => ['type'=>'ENUM','constraint'=>['open','closed'],'default'=>'open'],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('business_date');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('opened_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('closed_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('cash_shifts', true);
    }

    public function down(): void {
        $this->forge->dropTable('cash_shifts', true);
    }
}
