<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNilaiAkhirTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'nilai_id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'mahasiswa_id' => [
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
            'semester' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => false,
            ],
            'tahun_ajaran' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => false,
            ],
            'nilai_absensi' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
            ],
            'nilai_tugas' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
            ],
            'nilai_uts' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
            ],
            'nilai_uas' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
            ],
            'nilai_akhir' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
            ],
            'grade' => [
                'type'       => 'ENUM',
                'constraint' => ['A', 'B', 'C', 'D', 'E'],
                'null'       => true,
            ],
            'jadwal_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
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


        $this->forge->addKey('nilai_id', true);
        $this->forge->addForeignKey('mahasiswa_id', 'mahasiswa', 'mahasiswa_id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('mapel_id', 'mata_pelajaran', 'mapel_id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('jadwal_id', 'jadwal', 'jadwal_id', 'CASCADE', 'RESTRICT');
        // Tambahkan unique index untuk kombinasi mahasiswa_id, mapel_id, semester, dan tahun_ajaran
        $this->forge->addUniqueKey(['mahasiswa_id', 'mapel_id', 'semester', 'tahun_ajaran', 'jadwal_id']);
        $this->forge->createTable('nilai_akhir');
    }

    public function down()
    {
        $this->forge->dropForeignKey('nilai_akhir', 'nilai_akhir_mahasiswa_id_foreign');
        $this->forge->dropForeignKey('nilai_akhir', 'nilai_akhir_mapel_id_foreign');
        $this->forge->dropTable('nilai_akhir');
    }
}
