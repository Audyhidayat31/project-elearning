<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKelasMataPelajaranTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'kelas_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'mapel_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('kelas_id', 'kelas', 'kelas_id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('mapel_id', 'mata_pelajaran', 'mapel_id', 'CASCADE', 'RESTRICT');
        $this->forge->addUniqueKey(['kelas_id', 'mapel_id']);
        $this->forge->createTable('kelas_mata_pelajaran');
    }

    public function down()
    {
        $this->forge->dropForeignKey('kelas_mata_pelajaran', 'kelas_mata_pelajaran_kelas_id_foreign');
        $this->forge->dropForeignKey('kelas_mata_pelajaran', 'kelas_mata_pelajaran_mapel_id_foreign');
        $this->forge->dropTable('kelas_mata_pelajaran');
    }
} 