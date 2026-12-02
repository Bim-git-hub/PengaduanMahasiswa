<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSuaraUntadTables extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'           => ['type' => 'INTEGER', 'auto_increment' => true],
            'ticket_code'  => ['type' => 'VARCHAR', 'constraint' => 20],
            'category'     => ['type' => 'VARCHAR', 'constraint' => 50],
            'title'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'description'  => ['type' => 'TEXT'],
            'is_anonymous' => ['type' => 'BOOLEAN', 'default' => 1],
            'reporter_name' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'default' => null],
            'status'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Menunggu'],
            'created_at'   => ['type' => 'DATETIME'],
            'deleted_at'   => ['type' => 'DATETIME', 'null' => true, 'default' => null],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('ticket_code');
        $this->forge->createTable('complaints', true);

        $this->forge->addField([
            'id'           => ['type' => 'INTEGER', 'auto_increment' => true],
            'complaint_id' => ['type' => 'INTEGER'],
            'message'      => ['type' => 'TEXT'],
            'created_at'   => ['type' => 'DATETIME'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('complaint_id', 'complaints', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('responses', true);

        $this->forge->addField([
            'id'            => ['type' => 'INTEGER', 'auto_increment' => true],
            'username'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('username');
        $this->forge->createTable('admins', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('responses', true);
        $this->forge->dropTable('complaints', true);
        $this->forge->dropTable('admins', true);
    }
}
