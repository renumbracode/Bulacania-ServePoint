<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreateEmployeesTables extends Migration {
    public function up(): void {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'auto_increment'=>true],
            'user_id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'null'=>true],
            'full_name' => ['type'=>'VARCHAR','constraint'=>150],
            'role_title' => ['type'=>'VARCHAR','constraint'=>80,'null'=>true],
            'phone' => ['type'=>'VARCHAR','constraint'=>50,'null'=>true],
            'address' => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'daily_rate' => ['type'=>'DECIMAL','constraint'=>'10,2','default'=>'0.00'],
            'hire_date' => ['type'=>'DATE','null'=>true],
            'is_active' => ['type'=>'TINYINT','constraint'=>1,'default'=>1],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->addForeignKey('user_id','users','id','SET NULL','CASCADE');
        $this->forge->createTable('employees', true);

        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'auto_increment'=>true],
            'employee_id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true],
            'pay_date' => ['type'=>'DATE'],
            'period_start' => ['type'=>'DATE','null'=>true],
            'period_end' => ['type'=>'DATE','null'=>true],
            'amount' => ['type'=>'DECIMAL','constraint'=>'10,2','default'=>'0.00'],
            'method' => ['type'=>'ENUM','constraint'=>['cash','gcash','other'],'default'=>'cash'],
            'notes' => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'created_by' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'null'=>true],
            'created_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('employee_id');
        $this->forge->addForeignKey('employee_id','employees','id','CASCADE','CASCADE');
        $this->forge->addForeignKey('created_by','users','id','SET NULL','CASCADE');
        $this->forge->createTable('salaries', true);
    }
    public function down(): void {
        $this->forge->dropTable('salaries', true);
        $this->forge->dropTable('employees', true);
    }
}
