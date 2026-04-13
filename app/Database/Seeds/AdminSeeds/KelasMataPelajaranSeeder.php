<?php

namespace App\Database\Seeds\AdminSeeds;

use CodeIgniter\Database\Seeder;

class KelasMataPelajaranSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Kelas TI-1A (kelas_id: 1) - Mata Pelajaran Teknik Informatika
            [
                'kelas_id' => 1, // TI-1A
                'mapel_id' => 1  // Algoritma dan Pemrograman
            ],
            [
                'kelas_id' => 1, // TI-1A
                'mapel_id' => 2  // Matematika Diskrit
            ],
            [
                'kelas_id' => 1, // TI-1A
                'mapel_id' => 3  // Logika Informatika
            ],
            [
                'kelas_id' => 1, // TI-1A
                'mapel_id' => 4  // Pengantar Teknologi Informasi
            ],

            // Kelas TI-1B (kelas_id: 2) - Mata Pelajaran Teknik Informatika
            [
                'kelas_id' => 2, // TI-1B
                'mapel_id' => 1  // Algoritma dan Pemrograman
            ],
            [
                'kelas_id' => 2, // TI-1B
                'mapel_id' => 2  // Matematika Diskrit
            ],
            [
                'kelas_id' => 2, // TI-1B
                'mapel_id' => 3  // Logika Informatika
            ],
            [
                'kelas_id' => 2, // TI-1B
                'mapel_id' => 4  // Pengantar Teknologi Informasi
            ],

            // Kelas TI-2A (kelas_id: 3) - Mata Pelajaran Teknik Informatika
            [
                'kelas_id' => 3, // TI-2A
                'mapel_id' => 5  // Struktur Data
            ],
            [
                'kelas_id' => 3, // TI-2A
                'mapel_id' => 6  // Basis Data
            ],
            [
                'kelas_id' => 3, // TI-2A
                'mapel_id' => 7  // Pemrograman Berorientasi Objek
            ],

            // Kelas TI-2B (kelas_id: 4) - Mata Pelajaran Teknik Informatika
            [
                'kelas_id' => 4, // TI-2B
                'mapel_id' => 5  // Struktur Data
            ],
            [
                'kelas_id' => 4, // TI-2B
                'mapel_id' => 6  // Basis Data
            ],
            [
                'kelas_id' => 4, // TI-2B
                'mapel_id' => 7  // Pemrograman Berorientasi Objek
            ],

            // Kelas TI-3A (kelas_id: 5) - Mata Pelajaran Teknik Informatika
            [
                'kelas_id' => 5, // TI-3A
                'mapel_id' => 8  // Jaringan Komputer
            ],
            [
                'kelas_id' => 5, // TI-3A
                'mapel_id' => 9  // Sistem Operasi
            ],
            [
                'kelas_id' => 5, // TI-3A
                'mapel_id' => 10  // Analisis dan Desain Algoritma
            ],

            // Kelas SI-1A (kelas_id: 7) - Mata Pelajaran Sistem Informasi
            [
                'kelas_id' => 7, // SI-1A
                'mapel_id' => 11  // Pengantar Sistem Informasi
            ],
            [
                'kelas_id' => 7, // SI-1A
                'mapel_id' => 12  // Dasar Pemrograman
            ],
            [
                'kelas_id' => 7, // SI-1A
                'mapel_id' => 13  // Prinsip Manajemen
            ],

            // Kelas SI-2A (kelas_id: 9) - Mata Pelajaran Sistem Informasi
            [
                'kelas_id' => 9, // SI-2A
                'mapel_id' => 14  // Analisis dan Perancangan Sistem
            ],
            [
                'kelas_id' => 9, // SI-2A
                'mapel_id' => 15  // Basis Data Lanjut
            ],

            // Kelas LAB-KOM-A (kelas_id: 11) - Praktikum Teknik Informatika
            [
                'kelas_id' => 11, // LAB-KOM-A
                'mapel_id' => 1  // Algoritma dan Pemrograman (praktikum)
            ],
            [
                'kelas_id' => 11, // LAB-KOM-A
                'mapel_id' => 5  // Struktur Data (praktikum)
            ],

            // Kelas LAB-NET-A (kelas_id: 13) - Praktikum Jaringan
            [
                'kelas_id' => 13, // LAB-NET-A
                'mapel_id' => 8  // Jaringan Komputer (praktikum)
            ],

            // Kelas MNJ-1A (kelas_id: 18) - Mata Pelajaran Manajemen
            [
                'kelas_id' => 18, // MNJ-1A
                'mapel_id' => 17  // Pengantar Bisnis
            ],
            [
                'kelas_id' => 18, // MNJ-1A
                'mapel_id' => 18  // Manajemen Sumber Daya Manusia
            ],

            // Kelas TE-1A (kelas_id: 16) - Mata Pelajaran Teknik Elektro
            [
                'kelas_id' => 16, // TE-1A
                'mapel_id' => 20  // Dasar Rangkaian Listrik
            ],
            [
                'kelas_id' => 16, // TE-1A
                'mapel_id' => 21  // Elektronika Dasar
            ]
        ];

        // Masukkan data ke tabel kelas_mata_pelajaran
        $this->db->table('kelas_mata_pelajaran')->insertBatch($data);
    }
}
