<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSalesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'sale_number' => ['type' => 'VARCHAR', 'constraint' => 40],
            'customer_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'user_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'order_type' => ['type' => 'ENUM', 'constraint' => ['dine_in', 'takeout'], 'default' => 'dine_in'],
            'subtotal' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => '0.00'],
            'discount_amount' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => '0.00'],
            'total_amount' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => '0.00'],
            'amount_paid' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => '0.00'],
            'change_amount' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => '0.00'],
            'payment_status' => ['type' => 'ENUM', 'constraint' => ['paid', 'partial', 'unpaid', 'voided'], 'default' => 'paid'],
            'status' => ['type' => 'ENUM', 'constraint' => ['completed', 'voided'], 'default' => 'completed'],
            'remarks' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'void_reason' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'voided_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('sale_number');
        $this->forge->addKey('customer_id');
        $this->forge->addKey('user_id');
        $this->forge->addKey('status');
        $this->forge->addKey('created_at');
        $this->forge->addForeignKey('customer_id', 'customers', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('sales', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('sales', true);
    }
}
