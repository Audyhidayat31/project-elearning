<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSubmissionTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'submission_id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'assignment_id' => [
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
            'link_submission' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'catatan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'submitted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'score' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'feedback' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['submitted', 'graded', 'late'],
                'default'    => 'submitted',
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

        $this->forge->addKey('submission_id', true);
        $this->forge->addForeignKey('assignment_id', 'assignment', 'assignment_id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('mahasiswa_id', 'mahasiswa', 'mahasiswa_id', 'CASCADE', 'RESTRICT');
        // Tambahkan unique index untuk kombinasi assignment_id dan mahasiswa_id
        $this->forge->addUniqueKey(['assignment_id', 'mahasiswa_id']);
        $this->forge->createTable('submission');
    }

    public function down()
    {
        $this->forge->dropForeignKey('submission', 'submission_assignment_id_foreign');
        $this->forge->dropForeignKey('submission', 'submission_mahasiswa_id_foreign');
        $this->forge->dropTable('submission');
    }
} 