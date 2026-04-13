<?php

namespace App\Database\Seeds\AdminSeeds;

use CodeIgniter\Database\Seeder;

class RuanganSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Ruang Kelas
            [
                'nama_ruangan' => 'Ruang Kelas A101',
                'kode_ruangan' => 'A101',
                'kapasitas'    => 40,
                'tipe'         => 'Kelas',
                'lokasi'       => 'Gedung A Lantai 1'
            ],
            [
                'nama_ruangan' => 'Ruang Kelas A102',
                'kode_ruangan' => 'A102',
                'kapasitas'    => 40,
                'tipe'         => 'Kelas',
                'lokasi'       => 'Gedung A Lantai 1'
            ],
            [
                'nama_ruangan' => 'Ruang Kelas A201',
                'kode_ruangan' => 'A201',
                'kapasitas'    => 40,
                'tipe'         => 'Kelas',
                'lokasi'       => 'Gedung A Lantai 2'
            ],
            [
                'nama_ruangan' => 'Ruang Kelas A202',
                'kode_ruangan' => 'A202',
                'kapasitas'    => 40,
                'tipe'         => 'Kelas',
                'lokasi'       => 'Gedung A Lantai 2'
            ],

            // Ruang Lab
            [
                'nama_ruangan' => 'Laboratorium Komputer',
                'kode_ruangan' => 'LAB-KOM',
                'kapasitas'    => 30,
                'tipe'         => 'Laboratorium',
                'lokasi'       => 'Gedung B Lantai 1'
            ],
            [
                'nama_ruangan' => 'Laboratorium Jaringan',
                'kode_ruangan' => 'LAB-NET',
                'kapasitas'    => 30,
                'tipe'         => 'Laboratorium',
                'lokasi'       => 'Gedung B Lantai 1'
            ],
            [
                'nama_ruangan' => 'Laboratorium Multimedia',
                'kode_ruangan' => 'LAB-MM',
                'kapasitas'    => 25,
                'tipe'         => 'Laboratorium',
                'lokasi'       => 'Gedung B Lantai 2'
            ],
            [
                'nama_ruangan' => 'Laboratorium Sistem Cerdas',
                'kode_ruangan' => 'LAB-SC',
                'kapasitas'    => 25,
                'tipe'         => 'Laboratorium',
                'lokasi'       => 'Gedung B Lantai 2'
            ],

            // Ruang Seminar
            [
                'nama_ruangan' => 'Ruang Seminar 1',
                'kode_ruangan' => 'SEM-1',
                'kapasitas'    => 100,
                'tipe'         => 'Seminar',
                'lokasi'       => 'Gedung C Lantai 3'
            ],
            [
                'nama_ruangan' => 'Ruang Seminar 2',
                'kode_ruangan' => 'SEM-2',
                'kapasitas'    => 80,
                'tipe'         => 'Seminar',
                'lokasi'       => 'Gedung C Lantai 3'
            ],

            // Ruang Auditorium
            [
                'nama_ruangan' => 'Auditorium Utama',
                'kode_ruangan' => 'AUD-UT',
                'kapasitas'    => 300,
                'tipe'         => 'Auditorium',
                'lokasi'       => 'Gedung C Lantai 1'
            ],

            // Ruang Rapat
            [
                'nama_ruangan' => 'Ruang Rapat Dosen',
                'kode_ruangan' => 'RR-DOS',
                'kapasitas'    => 20,
                'tipe'         => 'Rapat',
                'lokasi'       => 'Gedung D Lantai 2'
            ],
            [
                'nama_ruangan' => 'Ruang Rapat Fakultas',
                'kode_ruangan' => 'RR-FAK',
                'kapasitas'    => 30,
                'tipe'         => 'Rapat',
                'lokasi'       => 'Gedung D Lantai 3'
            ],

            // Ruang Ujian
            [
                'nama_ruangan' => 'Ruang Ujian 1',
                'kode_ruangan' => 'UJ-1',
                'kapasitas'    => 50,
                'tipe'         => 'Ujian',
                'lokasi'       => 'Gedung E Lantai 1'
            ],
            [
                'nama_ruangan' => 'Ruang Ujian 2',
                'kode_ruangan' => 'UJ-2',
                'kapasitas'    => 50,
                'tipe'         => 'Ujian',
                'lokasi'       => 'Gedung E Lantai 2'
            ]
        ];

        // Masukkan data ke tabel ruangan
        $this->db->table('ruangan')->insertBatch($data);
    }
}
