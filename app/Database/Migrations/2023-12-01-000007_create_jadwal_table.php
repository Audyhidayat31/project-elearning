<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateJadwalTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'jadwal_id' => [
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
            'kelas_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'semester_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'hari' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'jam_mulai' => [
                'type' => 'TIME',
            ],
            'jam_selesai' => [
                'type' => 'TIME',
            ],
            'ruangan_id' => [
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

        $this->forge->addKey('jadwal_id', true);
        $this->forge->addForeignKey('mapel_id', 'mata_pelajaran', 'mapel_id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('dosen_id', 'dosen', 'dosen_id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('kelas_id', 'kelas', 'kelas_id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('semester_id', 'semester', 'semester_id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('ruangan_id', 'ruangan', 'ruangan_id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('jadwal');
    }

    public function down()
    {
        $this->forge->dropForeignKey('jadwal', 'jadwal_mapel_id_foreign');
        $this->forge->dropForeignKey('jadwal', 'jadwal_dosen_id_foreign');
        $this->forge->dropForeignKey('jadwal', 'jadwal_kelas_id_foreign');
        $this->forge->dropForeignKey('jadwal', 'jadwal_semester_id_foreign');
        $this->forge->dropForeignKey('jadwal', 'jadwal_ruangan_id_foreign');
        $this->forge->dropTable('jadwal');
    }
} 