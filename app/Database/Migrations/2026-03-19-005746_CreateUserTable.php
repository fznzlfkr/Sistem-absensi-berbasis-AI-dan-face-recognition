<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUserTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
        'id_user' => [
            'type' => 'INT',
            'auto_increment' => true,
        ],
        'nama' => [
            'type' => 'VARCHAR',
            'constraint' => 100,
        ],
        'email' => [
            'type' => 'VARCHAR',
            'constraint' => 100,
            'unique' => true,
        ],
        'password' => [
            'type' => 'VARCHAR',
            'constraint' => 255,
        ],
        'role' => [
            'type' => 'VARCHAR',
            'constraint' => 20,
            'default' => 'user', // Default role adalah 'user'
        ],
    ]);

    $this->forge->addKey('id_user', true);
    $this->forge->createTable('user');
    }

    public function down()
    {
         $this->forge->dropTable('user');
    }
}
