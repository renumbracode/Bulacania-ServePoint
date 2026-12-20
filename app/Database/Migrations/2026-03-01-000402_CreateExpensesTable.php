<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreateExpensesTable extends Migration {
    public function up(): void {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'auto_increment'=>true],
            'expense_date' => ['type'=>'DATE'],
            'category' => ['type'=>'VARCHAR','constraint'=>100],
            'description' => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'amount' => ['type'=>'DECIMAL','constraint'=>'10,2','default'=>'0.00'],
            'payment_method' => ['type'=>'ENUM','constraint'=>['cash','gcash','other'],'default'=>'cash'],
            'reference_no' => ['type'=>'VARCHAR','constraint'=>100,'null'=>true],
            'is_recurring' => ['type'=>'TINYINT','constraint'=>1,'default'=>0],
            'created_by' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'null'=>true],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('expense_date');
        $this->forge->addKey('category');
        $this->forge->addForeignKey('created_by','users','id','SET NULL','CASCADE');
        $this->forge->createTable('expenses', true);
    }
    public function down(): void { $this->forge->dropTable('expenses', true); }
}
