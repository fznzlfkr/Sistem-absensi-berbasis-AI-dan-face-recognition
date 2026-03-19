<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAdminTable extends Migration
{
    public function up()
{
    $this->forge->addField([
        'id_admin' => [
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
            'default' => 'admin', // Default role adalah 'admin'
        ],
    ]);

    $this->forge->addKey('id_admin', true);
    $this->forge->createTable('admin');
}

public function down()
{
    $this->forge->dropTable('admin');
}
}
