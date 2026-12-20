<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'sale_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'customer_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'method' => ['type' => 'ENUM', 'constraint' => ['cash', 'gcash', 'utang'], 'default' => 'cash'],
            'amount' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => '0.00'],
            'reference_no' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'received_by' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'notes' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('sale_id');
        $this->forge->addKey('customer_id');
        $this->forge->addKey('method');
        $this->forge->addForeignKey('sale_id', 'sales', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('customer_id', 'customers', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('received_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('payments', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('payments', true);
    }
}
