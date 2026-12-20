<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStockMovementsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'ingredient_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'type' => ['type' => 'ENUM', 'constraint' => ['purchase_in', 'sale_deduction', 'adjustment_in', 'adjustment_out', 'void_return', 'waste']],
            'quantity' => ['type' => 'DECIMAL', 'constraint' => '12,3', 'default' => '0.000'],
            'unit_cost' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => '0.00'],
            'reference_type' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'reference_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'notes' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_by' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('ingredient_id');
        $this->forge->addKey('type');
        $this->forge->addKey('created_at');
        $this->forge->addForeignKey('ingredient_id', 'ingredients', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('stock_movements', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('stock_movements', true);
    }
}
