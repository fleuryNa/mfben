<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBackOfficeAccess extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'username' => ['type' => 'VARCHAR', 'constraint' => 64],
            'name' => ['type' => 'VARCHAR', 'constraint' => 150],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'role' => ['type' => 'VARCHAR', 'constraint' => 20],
            'session_version' => ['type' => 'VARCHAR', 'constraint' => 32],
            'active' => ['type' => 'TINYINT', 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('username');
        $this->forge->createTable('backoffice_users', true);

        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'actor' => ['type' => 'VARCHAR', 'constraint' => 64],
            'event' => ['type' => 'VARCHAR', 'constraint' => 32],
            'target' => ['type' => 'VARCHAR', 'constraint' => 100, 'default' => ''],
            'occurred_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('occurred_at');
        $this->forge->createTable('backoffice_access_log', true);
    }

    public function down()
    {
        $this->forge->dropTable('backoffice_access_log', true);
        $this->forge->dropTable('backoffice_users', true);
    }
}
