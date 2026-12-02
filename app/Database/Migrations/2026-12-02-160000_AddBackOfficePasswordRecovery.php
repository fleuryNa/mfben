<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBackOfficePasswordRecovery extends Migration
{
    public function up()
    {
        $this->forge->addColumn('backoffice_users', [
            'email' => ['type' => 'VARCHAR', 'constraint' => 254, 'null' => true],
            'reset_token_hash' => ['type' => 'CHAR', 'constraint' => 64, 'null' => true],
            'reset_expires_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('backoffice_users', ['email', 'reset_token_hash', 'reset_expires_at']);
    }
}
