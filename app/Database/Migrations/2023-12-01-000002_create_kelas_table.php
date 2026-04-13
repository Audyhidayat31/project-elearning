<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKelasTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'kelas_id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_kelas' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'ruangan_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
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

        $this->forge->addKey('kelas_id', true);
        $this->forge->addForeignKey('ruangan_id', 'ruangan', 'ruangan_id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('kelas');
    }

    public function down()
    {
        $this->forge->dropForeignKey('kelas', 'kelas_ruangan_id_foreign');
        $this->forge->dropTable('kelas');
    }
}
