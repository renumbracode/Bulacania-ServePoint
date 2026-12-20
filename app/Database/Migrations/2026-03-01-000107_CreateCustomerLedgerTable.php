<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCustomerLedgerTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'customer_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'sale_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'payment_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'entry_type' => ['type' => 'ENUM', 'constraint' => ['charge', 'payment', 'adjustment']],
            'amount' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => '0.00'], // positive
            'balance_after' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => '0.00'],
            'notes' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_by' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('customer_id');
        $this->forge->addKey('sale_id');
        $this->forge->addKey('created_at');
        $this->forge->addForeignKey('customer_id', 'customers', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('sale_id', 'sales', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('payment_id', 'payments', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('customer_ledger', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('customer_ledger', true);
    }
}
