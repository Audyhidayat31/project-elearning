<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateJurusanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'jurusan_id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'fakultas_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'nama_jurusan' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'kode_jurusan' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'unique'     => true,
            ],
            'deskripsi' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('jurusan_id', true);
        $this->forge->addForeignKey('fakultas_id', 'fakultas', 'fakultas_id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('jurusan');
    }

    public function down()
    {
        $this->forge->dropForeignKey('jurusan', 'jurusan_fakultas_id_foreign');
        $this->forge->dropTable('jurusan');
    }
} 