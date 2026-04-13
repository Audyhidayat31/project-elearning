<?php

namespace App\Database\Seeds\AdminSeeds;

use CodeIgniter\Database\Seeder;

class MataPelajaranSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Mata Pelajaran untuk Teknik Informatika (jurusan_id: 7)
            [
                'kode_mapel'  => 'TI1001',
                'nama_mapel'  => 'Algoritma dan Pemrograman',
                'deskripsi'   => 'Mata kuliah dasar yang mempelajari konsep algoritma dan teknik pemrograman',
                'sks'         => 4,
                'jurusan_id'  => 7,
                'semester_id' => 1
            ],
            [
                'kode_mapel'  => 'TI1002',
                'nama_mapel'  => 'Matematika Diskrit',
                'deskripsi'   => 'Mata kuliah yang mempelajari konsep matematika untuk aplikasi komputasi',
                'sks'         => 3,
                'jurusan_id'  => 7,
                'semester_id' => 1
            ],
            [
                'kode_mapel'  => 'TI1003',
                'nama_mapel'  => 'Logika Informatika',
                'deskripsi'   => 'Mata kuliah yang mempelajari prinsip logika formal dalam ilmu komputer',
                'sks'         => 3,
                'jurusan_id'  => 7,
                'semester_id' => 1
            ],
            [
                'kode_mapel'  => 'TI1004',
                'nama_mapel'  => 'Pengantar Teknologi Informasi',
                'deskripsi'   => 'Mata kuliah dasar yang mengenalkan mahasiswa pada konsep dasar teknologi informasi',
                'sks'         => 2,
                'jurusan_id'  => 7,
                'semester_id' => 1
            ],
            [
                'kode_mapel'  => 'TI2001',
                'nama_mapel'  => 'Struktur Data',
                'deskripsi'   => 'Mata kuliah yang mempelajari berbagai struktur data dan implementasinya',
                'sks'         => 4,
                'jurusan_id'  => 7,
                'semester_id' => 2
            ],
            [
                'kode_mapel'  => 'TI2002',
                'nama_mapel'  => 'Basis Data',
                'deskripsi'   => 'Mata kuliah yang mempelajari tentang perancangan dan penggunaan basis data',
                'sks'         => 4,
                'jurusan_id'  => 7,
                'semester_id' => 2
            ],
            [
                'kode_mapel'  => 'TI2003',
                'nama_mapel'  => 'Pemrograman Berorientasi Objek',
                'deskripsi'   => 'Mata kuliah yang mempelajari paradigma pemrograman berbasis objek',
                'sks'         => 4,
                'jurusan_id'  => 7,
                'semester_id' => 2
            ],
            [
                'kode_mapel'  => 'TI3001',
                'nama_mapel'  => 'Jaringan Komputer',
                'deskripsi'   => 'Mata kuliah yang mempelajari konsep dan implementasi jaringan komputer',
                'sks'         => 4,
                'jurusan_id'  => 7,
                'semester_id' => 3
            ],
            [
                'kode_mapel'  => 'TI3002',
                'nama_mapel'  => 'Sistem Operasi',
                'deskripsi'   => 'Mata kuliah yang mempelajari prinsip dan cara kerja sistem operasi',
                'sks'         => 3,
                'jurusan_id'  => 7,
                'semester_id' => 3
            ],
            [
                'kode_mapel'  => 'TI3003',
                'nama_mapel'  => 'Analisis dan Desain Algoritma',
                'deskripsi'   => 'Mata kuliah yang mempelajari teknik analisis dan perancangan algoritma yang efisien',
                'sks'         => 3,
                'jurusan_id'  => 7,
                'semester_id' => 3
            ],

            // Mata Pelajaran untuk Sistem Informasi (jurusan_id: 8)
            [
                'kode_mapel'  => 'SI1001',
                'nama_mapel'  => 'Pengantar Sistem Informasi',
                'deskripsi'   => 'Mata kuliah dasar yang mengenalkan konsep sistem informasi',
                'sks'         => 3,
                'jurusan_id'  => 8,
                'semester_id' => 1
            ],
            [
                'kode_mapel'  => 'SI1002',
                'nama_mapel'  => 'Dasar Pemrograman',
                'deskripsi'   => 'Mata kuliah dasar tentang konsep pemrograman komputer',
                'sks'         => 4,
                'jurusan_id'  => 8,
                'semester_id' => 1
            ],
            [
                'kode_mapel'  => 'SI1003',
                'nama_mapel'  => 'Prinsip Manajemen',
                'deskripsi'   => 'Mata kuliah yang mempelajari dasar-dasar manajemen',
                'sks'         => 3,
                'jurusan_id'  => 8,
                'semester_id' => 1
            ],
            [
                'kode_mapel'  => 'SI2001',
                'nama_mapel'  => 'Analisis dan Perancangan Sistem',
                'deskripsi'   => 'Mata kuliah yang mempelajari metode analisis dan perancangan sistem informasi',
                'sks'         => 4,
                'jurusan_id'  => 8,
                'semester_id' => 2
            ],
            [
                'kode_mapel'  => 'SI2002',
                'nama_mapel'  => 'Basis Data Lanjut',
                'deskripsi'   => 'Mata kuliah lanjutan tentang manajemen basis data',
                'sks'         => 3,
                'jurusan_id'  => 8,
                'semester_id' => 2
            ],
            [
                'kode_mapel'  => 'SI3001',
                'nama_mapel'  => 'E-Business',
                'deskripsi'   => 'Mata kuliah yang mempelajari konsep dan implementasi bisnis elektronik',
                'sks'         => 3,
                'jurusan_id'  => 8,
                'semester_id' => 3
            ],

            // Mata Pelajaran untuk Manajemen (jurusan_id: 4)
            [
                'kode_mapel'  => 'MNJ1001',
                'nama_mapel'  => 'Pengantar Bisnis',
                'deskripsi'   => 'Mata kuliah yang mengenalkan konsep dasar bisnis',
                'sks'         => 3,
                'jurusan_id'  => 4,
                'semester_id' => 1
            ],
            [
                'kode_mapel'  => 'MNJ1002',
                'nama_mapel'  => 'Manajemen Sumber Daya Manusia',
                'deskripsi'   => 'Mata kuliah yang mempelajari pengelolaan sumber daya manusia dalam organisasi',
                'sks'         => 3,
                'jurusan_id'  => 4,
                'semester_id' => 1
            ],
            [
                'kode_mapel'  => 'MNJ2001',
                'nama_mapel'  => 'Manajemen Pemasaran',
                'deskripsi'   => 'Mata kuliah yang mempelajari strategi dan taktik pemasaran',
                'sks'         => 3,
                'jurusan_id'  => 4,
                'semester_id' => 2
            ],

            // Mata Pelajaran untuk Teknik Elektro (jurusan_id: 2)
            [
                'kode_mapel'  => 'TE1001',
                'nama_mapel'  => 'Dasar Rangkaian Listrik',
                'deskripsi'   => 'Mata kuliah yang mempelajari prinsip dasar rangkaian listrik',
                'sks'         => 4,
                'jurusan_id'  => 2,
                'semester_id' => 1
            ],
            [
                'kode_mapel'  => 'TE1002',
                'nama_mapel'  => 'Elektronika Dasar',
                'deskripsi'   => 'Mata kuliah yang mempelajari komponen dan rangkaian elektronika dasar',
                'sks'         => 4,
                'jurusan_id'  => 2,
                'semester_id' => 1
            ],
            [
                'kode_mapel'  => 'TE2001',
                'nama_mapel'  => 'Sistem Kendali',
                'deskripsi'   => 'Mata kuliah yang mempelajari teori dan implementasi sistem kendali',
                'sks'         => 3,
                'jurusan_id'  => 2,
                'semester_id' => 2
            ]
        ];

        // Masukkan data ke tabel mata_pelajaran
        $this->db->table('mata_pelajaran')->insertBatch($data);
    }
}
