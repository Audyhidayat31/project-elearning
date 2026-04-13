<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKomposisiNilaiTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'komposisi_id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'mapel_id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'null'           => false,
            ],
            'nilai_kehadiran' => [
                'type'       => 'INT',
                'constraint' => 3,
                'null'       => false,
                'default'    => 0,
            ],
            'nilai_tugas' => [
                'type'       => 'INT',
                'constraint' => 3,
                'null'       => false,
                'default'    => 0,
            ],
            'nilai_uts' => [
                'type'       => 'INT',
                'constraint' => 3,
                'null'       => false,
                'default'    => 0,
            ],
            'nilai_uas' => [
                'type'       => 'INT',
                'constraint' => 3,
                'null'       => false,
                'default'    => 0,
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

        $this->forge->addKey('komposisi_id', true);
        $this->forge->addForeignKey('mapel_id', 'mata_pelajaran', 'mapel_id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('komposisi_nilai');
    }

    public function down()
    {
        $this->forge->dropTable('komposisi_nilai');
    }
} 