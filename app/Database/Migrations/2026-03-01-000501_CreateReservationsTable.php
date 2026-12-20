<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreateReservationsTable extends Migration {
    public function up(): void {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'auto_increment'=>true],
            'customer_name' => ['type'=>'VARCHAR','constraint'=>150],
            'phone' => ['type'=>'VARCHAR','constraint'=>50,'null'=>true],
            'reservation_date' => ['type'=>'DATE'],
            'reservation_time' => ['type'=>'TIME','null'=>true],
            'party_size' => ['type'=>'INT','constraint'=>10,'default'=>1],
            'items_note' => ['type'=>'TEXT','null'=>true],
            'status' => ['type'=>'ENUM','constraint'=>['pending','confirmed','cancelled','completed'],'default'=>'pending'],
            'notes' => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('reservation_date');
        $this->forge->addKey('status');
        $this->forge->createTable('reservations', true);
    }
    public function down(): void { $this->forge->dropTable('reservations', true); }
}
