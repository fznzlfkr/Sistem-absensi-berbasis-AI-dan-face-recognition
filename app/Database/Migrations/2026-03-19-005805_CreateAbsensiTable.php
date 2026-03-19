<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAbsensiTable extends Migration
{
    public function up()
{
    $this->forge->addField([
        'id_absensi' => [
            'type' => 'INT',
            'auto_increment' => true,
        ],
        'id_user' => [
            'type' => 'INT',
        ],
        'tanggal' => [
            'type' => 'DATE',
        ],
        'jam_masuk' => [
            'type' => 'TIME',
            'null' => true,
        ],
        'jam_keluar' => [
            'type' => 'TIME',
            'null' => true,
        ],
        'status' => [
            'type' => 'VARCHAR',
            'constraint' => 50,
        ],
        'created_at' => [
            'type' => 'DATETIME',
            'null' => true,
        ],
    ]);

    $this->forge->addKey('id_absensi', true);

    $this->forge->addForeignKey('id_user', 'user', 'id_user', 'CASCADE', 'CASCADE');

    $this->forge->createTable('absensi');
}

public function down()
{
    $this->forge->dropTable('absensi');
}
}
