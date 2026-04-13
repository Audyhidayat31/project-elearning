<?php

namespace App\Database\Seeds\AdminSeeds;

use CodeIgniter\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Jurusan di Fakultas Teknik (fakultas_id: 1)
            [
                'fakultas_id'   => 1,
                'nama_jurusan'  => 'Teknik Sipil',
                'kode_jurusan'  => 'TS',
                'deskripsi'     => 'Program studi yang mempelajari perencanaan, perancangan, dan pengembangan infrastruktur'
            ],
            [
                'fakultas_id'   => 1,
                'nama_jurusan'  => 'Teknik Elektro',
                'kode_jurusan'  => 'TE',
                'deskripsi'     => 'Program studi yang mempelajari pemanfaatan energi listrik dan elektromagnetik'
            ],
            [
                'fakultas_id'   => 1,
                'nama_jurusan'  => 'Teknik Mesin',
                'kode_jurusan'  => 'TM',
                'deskripsi'     => 'Program studi yang mempelajari perancangan, pengembangan, dan pembuatan peralatan mekanik'
            ],

            // Jurusan di Fakultas Ekonomi dan Bisnis (fakultas_id: 2)
            [
                'fakultas_id'   => 2,
                'nama_jurusan'  => 'Manajemen',
                'kode_jurusan'  => 'MNJ',
                'deskripsi'     => 'Program studi yang mempelajari pengelolaan sumber daya manusia dan organisasi'
            ],
            [
                'fakultas_id'   => 2,
                'nama_jurusan'  => 'Akuntansi',
                'kode_jurusan'  => 'AKN',
                'deskripsi'     => 'Program studi yang mempelajari pencatatan, pengukuran, dan pelaporan keuangan'
            ],
            [
                'fakultas_id'   => 2,
                'nama_jurusan'  => 'Ekonomi Pembangunan',
                'kode_jurusan'  => 'EP',
                'deskripsi'     => 'Program studi yang mempelajari ekonomi makro dan kebijakan ekonomi'
            ],

            // Jurusan di Fakultas Ilmu Komputer (fakultas_id: 3)
            [
                'fakultas_id'   => 3,
                'nama_jurusan'  => 'Teknik Informatika',
                'kode_jurusan'  => 'TI',
                'deskripsi'     => 'Program studi yang mempelajari pengembangan perangkat lunak dan algoritma komputasi'
            ],
            [
                'fakultas_id'   => 3,
                'nama_jurusan'  => 'Sistem Informasi',
                'kode_jurusan'  => 'SI',
                'deskripsi'     => 'Program studi yang mempelajari integrasi teknologi informasi dengan proses bisnis'
            ],
            [
                'fakultas_id'   => 3,
                'nama_jurusan'  => 'Teknologi Informasi',
                'kode_jurusan'  => 'TIF',
                'deskripsi'     => 'Program studi yang mempelajari penerapan teknologi informasi untuk menyelesaikan masalah'
            ],

            // Jurusan di Fakultas Kedokteran (fakultas_id: 4)
            [
                'fakultas_id'   => 4,
                'nama_jurusan'  => 'Pendidikan Dokter',
                'kode_jurusan'  => 'PD',
                'deskripsi'     => 'Program studi yang mempelajari ilmu kedokteran dan praktik medis'
            ],
            [
                'fakultas_id'   => 4,
                'nama_jurusan'  => 'Ilmu Keperawatan',
                'kode_jurusan'  => 'IK',
                'deskripsi'     => 'Program studi yang mempelajari asuhan keperawatan dan pelayanan kesehatan'
            ],

            // Jurusan di Fakultas Ilmu Sosial dan Politik (fakultas_id: 5)
            [
                'fakultas_id'   => 5,
                'nama_jurusan'  => 'Ilmu Komunikasi',
                'kode_jurusan'  => 'IKOM',
                'deskripsi'     => 'Program studi yang mempelajari teori dan praktik komunikasi'
            ],
            [
                'fakultas_id'   => 5,
                'nama_jurusan'  => 'Hubungan Internasional',
                'kode_jurusan'  => 'HI',
                'deskripsi'     => 'Program studi yang mempelajari hubungan antar negara dan diplomasi'
            ],

            // Jurusan di Fakultas Hukum (fakultas_id: 6)
            [
                'fakultas_id'   => 6,
                'nama_jurusan'  => 'Ilmu Hukum',
                'kode_jurusan'  => 'IH',
                'deskripsi'     => 'Program studi yang mempelajari sistem hukum dan perundang-undangan'
            ],

            // Jurusan di Fakultas Ilmu Budaya (fakultas_id: 7)
            [
                'fakultas_id'   => 7,
                'nama_jurusan'  => 'Sastra Inggris',
                'kode_jurusan'  => 'SING',
                'deskripsi'     => 'Program studi yang mempelajari bahasa dan sastra Inggris'
            ],
            [
                'fakultas_id'   => 7,
                'nama_jurusan'  => 'Sastra Indonesia',
                'kode_jurusan'  => 'SID',
                'deskripsi'     => 'Program studi yang mempelajari bahasa dan sastra Indonesia'
            ]
        ];

        // Masukkan data ke tabel jurusan
        $this->db->table('jurusan')->insertBatch($data);
    }
}
