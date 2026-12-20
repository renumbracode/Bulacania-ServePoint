<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreateSuppliersTable extends Migration {
    public function up(): void {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'auto_increment'=>true],
            'name' => ['type'=>'VARCHAR','constraint'=>150],
            'contact_person' => ['type'=>'VARCHAR','constraint'=>100,'null'=>true],
            'phone' => ['type'=>'VARCHAR','constraint'=>50,'null'=>true],
            'address' => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'is_active' => ['type'=>'TINYINT','constraint'=>1,'default'=>1],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('suppliers', true);
    }
    public function down(): void { $this->forge->dropTable('suppliers', true); }
}
