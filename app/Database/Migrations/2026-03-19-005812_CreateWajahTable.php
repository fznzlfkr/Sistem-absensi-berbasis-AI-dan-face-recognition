<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWajahTable extends Migration
{
    public function up()
{
    $this->forge->addField([
        'id_wajah' => [
            'type' => 'INT',
            'auto_increment' => true,
        ],
        'id_user' => [
            'type' => 'INT',
        ],
        'data_wajah' => [
            'type' => 'TEXT',
        ],
    ]);

    $this->forge->addKey('id_wajah', true);

    $this->forge->addForeignKey('id_user', 'user', 'id_user', 'CASCADE', 'CASCADE');

    $this->forge->createTable('wajah');
}

public function down()
{
    $this->forge->dropTable('wajah');
}
}
