<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDailyMenusTables extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'menu_date' => ['type' => 'DATE'],
            'title' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'status' => ['type' => 'ENUM', 'constraint' => ['draft', 'published'], 'default' => 'draft'],
            'notes' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_by' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('menu_date');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('daily_menus', true);

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'daily_menu_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'product_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'price' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => '0.00'],
            'prepared_qty' => ['type' => 'INT', 'constraint' => 10, 'default' => 0],
            'is_available' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'is_sold_out' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'sort_order' => ['type' => 'INT', 'constraint' => 10, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('daily_menu_id');
        $this->forge->addKey('product_id');
        $this->forge->addUniqueKey(['daily_menu_id', 'product_id']);
        $this->forge->addForeignKey('daily_menu_id', 'daily_menus', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('daily_menu_items', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('daily_menu_items', true);
        $this->forge->dropTable('daily_menus', true);
    }
}
