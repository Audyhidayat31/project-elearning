<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAbsensiTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'absensi_id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'pertemuan_id' => [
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
            'mahasiswa_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'tanggal' => [
                'type' => 'DATE',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['hadir', 'tidak_hadir', 'izin', 'sakit'],
                'default'    => 'tidak_hadir',
            ],
            'keterangan' => [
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

        $this->forge->addKey('absensi_id', true);
        $this->forge->addForeignKey('jadwal_id', 'jadwal', 'jadwal_id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('mahasiswa_id', 'mahasiswa', 'mahasiswa_id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('pertemuan_id', 'pertemuan', 'pertemuan_id', 'CASCADE', 'RESTRICT');
        // Tambahkan unique index untuk kombinasi pertemuan_id, mahasiswa_id
        $this->forge->addUniqueKey(['pertemuan_id', 'mahasiswa_id']);
        $this->forge->createTable('absensi');
    }

    public function down()
    {
        $this->forge->dropForeignKey('absensi', 'absensi_jadwal_id_foreign');
        $this->forge->dropForeignKey('absensi', 'absensi_mahasiswa_id_foreign');
        $this->forge->dropForeignKey('absensi', 'absensi_pertemuan_id_foreign');
        $this->forge->dropTable('absensi');
    }
}
