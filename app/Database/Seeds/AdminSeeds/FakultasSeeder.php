<?php

namespace App\Database\Seeds\AdminSeeds;

use CodeIgniter\Database\Seeder;

class FakultasSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama_fakultas' => 'Fakultas Teknik',
                'kode_fakultas' => 'FT',
                'deskripsi'     => 'Fakultas yang fokus pada bidang keteknikan dan rekayasa'
            ],
            [
                'nama_fakultas' => 'Fakultas Ekonomi dan Bisnis',
                'kode_fakultas' => 'FEB',
                'deskripsi'     => 'Fakultas yang fokus pada bidang ekonomi, manajemen, dan bisnis'
            ],
            [
                'nama_fakultas' => 'Fakultas Ilmu Komputer',
                'kode_fakultas' => 'FILKOM',
                'deskripsi'     => 'Fakultas yang fokus pada bidang ilmu komputer dan teknologi informasi'
            ],
            [
                'nama_fakultas' => 'Fakultas Kedokteran',
                'kode_fakultas' => 'FK',
                'deskripsi'     => 'Fakultas yang fokus pada bidang kedokteran dan kesehatan'
            ],
            [
                'nama_fakultas' => 'Fakultas Ilmu Sosial dan Politik',
                'kode_fakultas' => 'FISIP',
                'deskripsi'     => 'Fakultas yang fokus pada bidang sosial dan politik'
            ],
            [
                'nama_fakultas' => 'Fakultas Hukum',
                'kode_fakultas' => 'FH',
                'deskripsi'     => 'Fakultas yang fokus pada bidang hukum dan perundang-undangan'
            ],
            [
                'nama_fakultas' => 'Fakultas Ilmu Budaya',
                'kode_fakultas' => 'FIB',
                'deskripsi'     => 'Fakultas yang fokus pada bidang bahasa, sastra, dan budaya'
            ]
        ];

        // Masukkan data ke tabel fakultas
        $this->db->table('fakultas')->insertBatch($data);
    }
}
