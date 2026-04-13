<?php

namespace App\Database\Seeds\AdminSeeds;

use CodeIgniter\Database\Seeder;

class SemesterSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama_semester'   => '1',
                'tahun_ajaran'    => '2023/2024',
                'status'          => 'aktif',
                'tanggal_mulai'   => '2023-09-04',
                'tanggal_selesai' => '2024-01-26'
            ],
            [
                'nama_semester'   => '2',
                'tahun_ajaran'    => '2023/2024',
                'status'          => 'tidak_aktif',
                'tanggal_mulai'   => '2024-02-12',
                'tanggal_selesai' => '2024-06-28'
            ],
            [
                'nama_semester'   => '3',
                'tahun_ajaran'    => '2024/2025',
                'status'          => 'tidak_aktif',
                'tanggal_mulai'   => '2024-09-02',
                'tanggal_selesai' => '2025-01-24'
            ],
            [
                'nama_semester'   => '4',
                'tahun_ajaran'    => '2024/2025',
                'status'          => 'tidak_aktif',
                'tanggal_mulai'   => '2025-02-10',
                'tanggal_selesai' => '2025-06-27'
            ],
            [
                'nama_semester'   => '5',
                'tahun_ajaran'    => '2025/2026',
                'status'          => 'tidak_aktif',
                'tanggal_mulai'   => '2025-09-01',
                'tanggal_selesai' => '2026-01-23'
            ],
            [
                'nama_semester'   => '6',
                'tahun_ajaran'    => '2025/2026',
                'status'          => 'tidak_aktif',
                'tanggal_mulai'   => '2026-02-09',
                'tanggal_selesai' => '2026-06-26'
            ]
        ];

        // Masukkan data ke tabel semester
        $this->db->table('semester')->insertBatch($data);
    }
}
