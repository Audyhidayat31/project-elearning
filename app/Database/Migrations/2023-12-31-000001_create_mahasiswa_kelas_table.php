<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMahasiswaKelasTable extends Migration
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
            'mahasiswa_id' => [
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

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('mahasiswa_id', 'mahasiswa', 'mahasiswa_id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('kelas_id', 'kelas', 'kelas_id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('jadwal_id', 'jadwal', 'jadwal_id', 'CASCADE', 'CASCADE');
        // Tambahkan unique key untuk mencegah duplikasi mahasiswa dalam jadwal kelas yang sama
        $this->forge->addUniqueKey(['mahasiswa_id', 'kelas_id', 'jadwal_id']);
        $this->forge->createTable('mahasiswa_kelas');
    }

    public function down()
    {
        $this->forge->dropForeignKey('mahasiswa_kelas', 'mahasiswa_kelas_mahasiswa_id_foreign');
        $this->forge->dropForeignKey('mahasiswa_kelas', 'mahasiswa_kelas_kelas_id_foreign');
        $this->forge->dropTable('mahasiswa_kelas');
    }
}
