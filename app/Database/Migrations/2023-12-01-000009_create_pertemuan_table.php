<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePertemuanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'pertemuan_id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'jadwal_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'pertemuan_ke' => [
                'type'       => 'INT',
                'constraint' => 2,
                'null'       => false,
                'comment'    => 'Pertemuan ke 1-16',
            ],
            'tanggal' => [
                'type' => 'DATE',
                'null' => false,
            ],
            'status_absensi' => [
                'type'       => 'ENUM',
                'constraint' => ['active', 'inactive', 'closed'],
                'default'    => 'inactive',
            ],
            'waktu_mulai_absen' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'waktu_selesai_absen' => [
                'type' => 'DATETIME',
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

        $this->forge->addKey('pertemuan_id', true);
        $this->forge->addForeignKey('jadwal_id', 'jadwal', 'jadwal_id', 'CASCADE', 'RESTRICT');
        // Tambahkan unique index untuk kombinasi jadwal_id dan pertemuan_ke
        $this->forge->addUniqueKey(['jadwal_id', 'pertemuan_ke']);
        $this->forge->createTable('pertemuan');
    }

    public function down()
    {
        $this->forge->dropForeignKey('pertemuan', 'pertemuan_jadwal_id_foreign');
        $this->forge->dropTable('pertemuan');
    }
} 