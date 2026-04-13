<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAssignmentTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'assignment_id' => [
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
            'jenis_tugas' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'Tugas Individu',
            ],
            'instructions' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'link_drive' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'deadline' => [
                'type' => 'DATETIME',
            ],
            'max_score' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 100,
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

        $this->forge->addKey('assignment_id', true);
        $this->forge->addForeignKey('mapel_id', 'mata_pelajaran', 'mapel_id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('dosen_id', 'dosen', 'dosen_id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('jadwal_id', 'jadwal', 'jadwal_id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('assignment');
    }

    public function down()
    {
        $this->forge->dropForeignKey('assignment', 'assignment_mapel_id_foreign');
        $this->forge->dropForeignKey('assignment', 'assignment_dosen_id_foreign');
        $this->forge->dropTable('assignment');
    }
}
