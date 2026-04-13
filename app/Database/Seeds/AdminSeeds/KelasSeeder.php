<?php

namespace App\Database\Seeds\AdminSeeds;

use CodeIgniter\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Kelas Teknik Informatika
            [
                'nama_kelas'  => 'TI-1A',
                'ruangan_id'  => 1 // Ruang Kelas A101
            ],
            [
                'nama_kelas'  => 'TI-1B',
                'ruangan_id'  => 2 // Ruang Kelas A102
            ],
            [
                'nama_kelas'  => 'TI-2A',
                'ruangan_id'  => 3 // Ruang Kelas A201
            ],
            [
                'nama_kelas'  => 'TI-2B',
                'ruangan_id'  => 4 // Ruang Kelas A202
            ],
            [
                'nama_kelas'  => 'TI-3A',
                'ruangan_id'  => 1 // Ruang Kelas A101
            ],
            [
                'nama_kelas'  => 'TI-3B',
                'ruangan_id'  => 2 // Ruang Kelas A102
            ],

            // Kelas Sistem Informasi
            [
                'nama_kelas'  => 'SI-1A',
                'ruangan_id'  => 3 // Ruang Kelas A201
            ],
            [
                'nama_kelas'  => 'SI-1B',
                'ruangan_id'  => 4 // Ruang Kelas A202
            ],
            [
                'nama_kelas'  => 'SI-2A',
                'ruangan_id'  => 1 // Ruang Kelas A101
            ],
            [
                'nama_kelas'  => 'SI-2B',
                'ruangan_id'  => 2 // Ruang Kelas A102
            ],

            // Kelas Laboratorium Komputer
            [
                'nama_kelas'  => 'LAB-KOM-A',
                'ruangan_id'  => 5 // Laboratorium Komputer
            ],
            [
                'nama_kelas'  => 'LAB-KOM-B',
                'ruangan_id'  => 5 // Laboratorium Komputer
            ],

            // Kelas Laboratorium Jaringan
            [
                'nama_kelas'  => 'LAB-NET-A',
                'ruangan_id'  => 6 // Laboratorium Jaringan
            ],
            [
                'nama_kelas'  => 'LAB-NET-B',
                'ruangan_id'  => 6 // Laboratorium Jaringan
            ],

            // Kelas Laboratorium Multimedia
            [
                'nama_kelas'  => 'LAB-MM-A',
                'ruangan_id'  => 7 // Laboratorium Multimedia
            ],

            // Kelas Teknik Elektro
            [
                'nama_kelas'  => 'TE-1A',
                'ruangan_id'  => 3 // Ruang Kelas A201
            ],
            [
                'nama_kelas'  => 'TE-2A',
                'ruangan_id'  => 4 // Ruang Kelas A202
            ],

            // Kelas Manajemen
            [
                'nama_kelas'  => 'MNJ-1A',
                'ruangan_id'  => 1 // Ruang Kelas A101
            ],
            [
                'nama_kelas'  => 'MNJ-1B',
                'ruangan_id'  => 2 // Ruang Kelas A102
            ],

            // Kelas Akuntansi
            [
                'nama_kelas'  => 'AKN-1A',
                'ruangan_id'  => 3 // Ruang Kelas A201
            ]
        ];

        // Masukkan data ke tabel kelas
        $this->db->table('kelas')->insertBatch($data);
    }
}
