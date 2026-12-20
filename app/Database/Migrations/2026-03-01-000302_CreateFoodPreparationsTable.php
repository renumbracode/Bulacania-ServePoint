<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFoodPreparationsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'daily_menu_item_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'quantity_prepared' => ['type' => 'INT', 'constraint' => 10, 'default' => 0],
            'notes' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'prepared_at' => ['type' => 'DATETIME', 'null' => true],
            'created_by' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('daily_menu_item_id');
        $this->forge->addForeignKey('daily_menu_item_id', 'daily_menu_items', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('food_preparations', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('food_preparations', true);
    }
}
