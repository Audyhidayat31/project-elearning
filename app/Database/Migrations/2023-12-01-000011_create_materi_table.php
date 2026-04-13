<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMateriTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'materi_id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'mapel_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'dosen_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'judul' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'deskripsi' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'pertemuan_ke' => [
                'type'       => 'INT',
                'constraint' => 2,
                'null'       => false,
                'comment'    => 'Pertemuan ke 1-16',
            ],
            'file_path' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],
            'tanggal_upload' => [
                'type' => 'DATETIME',
                'null' => false,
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

        $this->forge->addKey('materi_id', true);
        $this->forge->addForeignKey('mapel_id', 'mata_pelajaran', 'mapel_id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('dosen_id', 'dosen', 'dosen_id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('materi');
    }

    public function down()
    {
        $this->forge->dropForeignKey('materi', 'materi_mapel_id_foreign');
        $this->forge->dropForeignKey('materi', 'materi_dosen_id_foreign');
        $this->forge->dropTable('materi');
    }
} 