<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ResetPassword extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
            'type' => 'INT',
            'auto_increment' => true,
            ],
            'email' => [
            'type' => 'VARCHAR',
            'constraint' => 100,
            ],
            'token' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('password_resets');
    }

    public function down()
    {
        $this->forge->dropTable('password_resets');
    }
}
