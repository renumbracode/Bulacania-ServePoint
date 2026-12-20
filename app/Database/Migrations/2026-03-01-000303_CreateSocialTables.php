<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSocialTables extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'platform' => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'facebook'],
            'page_name' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'page_id' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'access_token' => ['type' => 'TEXT', 'null' => true],
            'is_active' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('facebook_accounts', true);

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'facebook_account_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'daily_menu_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'post_type' => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'daily_menu'],
            'caption' => ['type' => 'TEXT', 'null' => true],
            'image_path' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status' => ['type' => 'ENUM', 'constraint' => ['draft', 'generated', 'published', 'failed'], 'default' => 'generated'],
            'platform_post_id' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'error_message' => ['type' => 'TEXT', 'null' => true],
            'published_at' => ['type' => 'DATETIME', 'null' => true],
            'created_by' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('daily_menu_id');
        $this->forge->addForeignKey('facebook_account_id', 'facebook_accounts', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('daily_menu_id', 'daily_menus', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('social_posts', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('social_posts', true);
        $this->forge->dropTable('facebook_accounts', true);
    }
}
