<?php

namespace App\Database\Seeds\AdminSeeds;

use CodeIgniter\Database\Seeder;

class JadwalSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Jadwal untuk kelas TI-1A
            [
                'mapel_id'    => 1, // Algoritma dan Pemrograman
                'dosen_id'    => 7, // Gita Wulandari
                'kelas_id'    => 1, // TI-1A
                'semester_id' => 1, // Ganjil 2023/2024
                'hari'        => 'Senin',
                'jam_mulai'   => '08:00',
                'jam_selesai' => '11:30',
                'ruangan_id'  => 1  // Ruang Kelas A101
            ],
            [
                'mapel_id'    => 2, // Matematika Diskrit
                'dosen_id'    => 8, // Hadi Nugroho
                'kelas_id'    => 1, // TI-1A
                'semester_id' => 1, // Ganjil 2023/2024
                'hari'        => 'Selasa',
                'jam_mulai'   => '08:00',
                'jam_selesai' => '10:30',
                'ruangan_id'  => 1  // Ruang Kelas A101
            ],
            [
                'mapel_id'    => 3, // Logika Informatika
                'dosen_id'    => 7, // Gita Wulandari
                'kelas_id'    => 1, // TI-1A
                'semester_id' => 1, // Ganjil 2023/2024
                'hari'        => 'Rabu',
                'jam_mulai'   => '13:00',
                'jam_selesai' => '15:30',
                'ruangan_id'  => 1  // Ruang Kelas A101
            ],
            [
                'mapel_id'    => 4, // Pengantar Teknologi Informasi
                'dosen_id'    => 9, // Indra Kusuma
                'kelas_id'    => 1, // TI-1A
                'semester_id' => 1, // Ganjil 2023/2024
                'hari'        => 'Kamis',
                'jam_mulai'   => '10:00',
                'jam_selesai' => '11:40',
                'ruangan_id'  => 1  // Ruang Kelas A101
            ],

            // Jadwal untuk kelas TI-1B
            [
                'mapel_id'    => 1, // Algoritma dan Pemrograman
                'dosen_id'    => 7, // Gita Wulandari
                'kelas_id'    => 2, // TI-1B
                'semester_id' => 1, // Ganjil 2023/2024
                'hari'        => 'Senin',
                'jam_mulai'   => '13:00',
                'jam_selesai' => '16:30',
                'ruangan_id'  => 2  // Ruang Kelas A102
            ],
            [
                'mapel_id'    => 2, // Matematika Diskrit
                'dosen_id'    => 8, // Hadi Nugroho
                'kelas_id'    => 2, // TI-1B
                'semester_id' => 1, // Ganjil 2023/2024
                'hari'        => 'Selasa',
                'jam_mulai'   => '13:00',
                'jam_selesai' => '15:30',
                'ruangan_id'  => 2  // Ruang Kelas A102
            ],

            // Jadwal untuk kelas TI-2A
            [
                'mapel_id'    => 5, // Struktur Data
                'dosen_id'    => 8, // Hadi Nugroho
                'kelas_id'    => 3, // TI-2A
                'semester_id' => 1, // Ganjil 2023/2024
                'hari'        => 'Senin',
                'jam_mulai'   => '08:00',
                'jam_selesai' => '11:30',
                'ruangan_id'  => 3  // Ruang Kelas A201
            ],
            [
                'mapel_id'    => 6, // Basis Data
                'dosen_id'    => 9, // Indra Kusuma
                'kelas_id'    => 3, // TI-2A
                'semester_id' => 1, // Ganjil 2023/2024
                'hari'        => 'Selasa',
                'jam_mulai'   => '08:00',
                'jam_selesai' => '11:30',
                'ruangan_id'  => 3  // Ruang Kelas A201
            ],

            // Jadwal untuk kelas TI-3A
            [
                'mapel_id'    => 8, // Jaringan Komputer
                'dosen_id'    => 8, // Hadi Nugroho
                'kelas_id'    => 5, // TI-3A
                'semester_id' => 1, // Ganjil 2023/2024
                'hari'        => 'Rabu',
                'jam_mulai'   => '08:00',
                'jam_selesai' => '11:30',
                'ruangan_id'  => 1  // Ruang Kelas A101
            ],
            [
                'mapel_id'    => 9, // Sistem Operasi
                'dosen_id'    => 7, // Gita Wulandari
                'kelas_id'    => 5, // TI-3A
                'semester_id' => 1, // Ganjil 2023/2024
                'hari'        => 'Kamis',
                'jam_mulai'   => '13:00',
                'jam_selesai' => '15:30',
                'ruangan_id'  => 1  // Ruang Kelas A101
            ],

            // Jadwal untuk kelas LAB-KOM-A (praktikum)
            [
                'mapel_id'    => 1, // Algoritma dan Pemrograman (praktikum)
                'dosen_id'    => 8, // Hadi Nugroho
                'kelas_id'    => 11, // LAB-KOM-A
                'semester_id' => 1, // Ganjil 2023/2024
                'hari'        => 'Jumat',
                'jam_mulai'   => '08:00',
                'jam_selesai' => '11:30',
                'ruangan_id'  => 5  // Laboratorium Komputer
            ],

            // Jadwal untuk kelas SI-1A
            [
                'mapel_id'    => 11, // Pengantar Sistem Informasi
                'dosen_id'    => 9, // Indra Kusuma
                'kelas_id'    => 7, // SI-1A
                'semester_id' => 1, // Ganjil 2023/2024
                'hari'        => 'Senin',
                'jam_mulai'   => '08:00',
                'jam_selesai' => '10:30',
                'ruangan_id'  => 4  // Ruang Kelas A202
            ],
            [
                'mapel_id'    => 12, // Dasar Pemrograman
                'dosen_id'    => 10, // Juwita Purnama
                'kelas_id'    => 7, // SI-1A
                'semester_id' => 1, // Ganjil 2023/2024
                'hari'        => 'Selasa',
                'jam_mulai'   => '13:00',
                'jam_selesai' => '16:30',
                'ruangan_id'  => 4  // Ruang Kelas A202
            ],

            // Jadwal untuk kelas MNJ-1A
            [
                'mapel_id'    => 17, // Pengantar Bisnis
                'dosen_id'    => 4, // Dewi Sartika
                'kelas_id'    => 18, // MNJ-1A
                'semester_id' => 1, // Ganjil 2023/2024
                'hari'        => 'Senin',
                'jam_mulai'   => '08:00',
                'jam_selesai' => '10:30',
                'ruangan_id'  => 2  // Ruang Kelas A102
            ],
            [
                'mapel_id'    => 18, // Manajemen Sumber Daya Manusia
                'dosen_id'    => 4, // Dewi Sartika
                'kelas_id'    => 18, // MNJ-1A
                'semester_id' => 1, // Ganjil 2023/2024
                'hari'        => 'Rabu',
                'jam_mulai'   => '08:00',
                'jam_selesai' => '10:30',
                'ruangan_id'  => 2  // Ruang Kelas A102
            ],

            // Jadwal untuk kelas TE-1A
            [
                'mapel_id'    => 20, // Dasar Rangkaian Listrik
                'dosen_id'    => 2, // Budi Santoso
                'kelas_id'    => 16, // TE-1A
                'semester_id' => 1, // Ganjil 2023/2024
                'hari'        => 'Kamis',
                'jam_mulai'   => '08:00',
                'jam_selesai' => '11:30',
                'ruangan_id'  => 4  // Ruang Kelas A202
            ]
        ];

        // Masukkan data ke tabel jadwal
        $this->db->table('jadwal')->insertBatch($data);
    }
}
