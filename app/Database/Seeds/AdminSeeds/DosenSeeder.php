<?php

namespace App\Database\Seeds\AdminSeeds;

use CodeIgniter\Database\Seeder;

class DosenSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Dosen Fakultas Teknik (fakultas_id: 1)
            [
                'nip'           => '198005102008011001',
                'nama_lengkap'  => 'Ahmad Sutanto',
                'gelar_depan'   => 'Dr.',
                'gelar_belakang' => 'S.T., M.T.',
                'tanggal_lahir' => '1980-05-10',
                'gender'        => 'L',
                'email'         => 'ahmad.sutanto@example.ac.id',
                'password'      => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'    => '081234567890',
                'alamat'        => 'Jl. Merdeka No. 10, Jakarta',
                'fakultas_id'   => 1,
                'jurusan_id'    => 1, // Teknik Sipil
                'spesialisasi'  => 'Struktur Bangunan'
            ],
            [
                'nip'           => '197806152005011002',
                'nama_lengkap'  => 'Budi Santoso',
                'gelar_depan'   => '',
                'gelar_belakang' => 'S.T., M.Eng.',
                'tanggal_lahir' => '1978-06-15',
                'gender'        => 'L',
                'email'         => 'budi.santoso@example.ac.id',
                'password'      => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'    => '081234567891',
                'alamat'        => 'Jl. Pahlawan No. 15, Bandung',
                'fakultas_id'   => 1,
                'jurusan_id'    => 2, // Teknik Elektro
                'spesialisasi'  => 'Teknik Tenaga Listrik'
            ],
            [
                'nip'           => '198208172010011003',
                'nama_lengkap'  => 'Eko Prasetyo',
                'gelar_depan'   => 'Dr.',
                'gelar_belakang' => 'S.T., M.T.',
                'tanggal_lahir' => '1982-08-17',
                'gender'        => 'L',
                'email'         => 'eko.prasetyo@example.ac.id',
                'password'      => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'    => '081234567892',
                'alamat'        => 'Jl. Diponegoro No. 20, Surabaya',
                'fakultas_id'   => 1,
                'jurusan_id'    => 3, // Teknik Mesin
                'spesialisasi'  => 'Konversi Energi'
            ],

            // Dosen Fakultas Ekonomi dan Bisnis (fakultas_id: 2)
            [
                'nip'           => '197504212003012001',
                'nama_lengkap'  => 'Dewi Sartika',
                'gelar_depan'   => 'Dr.',
                'gelar_belakang' => 'S.E., M.M.',
                'tanggal_lahir' => '1975-04-21',
                'gender'        => 'P',
                'email'         => 'dewi.sartika@example.ac.id',
                'password'      => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'    => '081234567893',
                'alamat'        => 'Jl. Sudirman No. 30, Jakarta',
                'fakultas_id'   => 2,
                'jurusan_id'    => 4, // Manajemen
                'spesialisasi'  => 'Manajemen Strategis'
            ],
            [
                'nip'           => '198101102006041004',
                'nama_lengkap'  => 'Fajar Hidayat',
                'gelar_depan'   => '',
                'gelar_belakang' => 'S.E., M.Ak.',
                'tanggal_lahir' => '1981-01-10',
                'gender'        => 'L',
                'email'         => 'fajar.hidayat@example.ac.id',
                'password'      => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'    => '081234567894',
                'alamat'        => 'Jl. Gatot Subroto No. 25, Jakarta',
                'fakultas_id'   => 2,
                'jurusan_id'    => 5, // Akuntansi
                'spesialisasi'  => 'Akuntansi Keuangan'
            ],

            // Dosen Fakultas Ilmu Komputer (fakultas_id: 3)
            [
                'nip'           => '197912082005012002',
                'nama_lengkap'  => 'Gita Wulandari',
                'gelar_depan'   => 'Dr.',
                'gelar_belakang' => 'S.Kom., M.Cs.',
                'tanggal_lahir' => '1979-12-08',
                'gender'        => 'P',
                'email'         => 'gita.wulandari@example.ac.id',
                'password'      => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'    => '081234567895',
                'alamat'        => 'Jl. Veteran No. 15, Malang',
                'fakultas_id'   => 3,
                'jurusan_id'    => 7, // Teknik Informatika
                'spesialisasi'  => 'Machine Learning'
            ],
            [
                'nip'           => '198303152007011005',
                'nama_lengkap'  => 'Hadi Nugroho',
                'gelar_depan'   => '',
                'gelar_belakang' => 'S.Kom., M.Sc.',
                'tanggal_lahir' => '1983-03-15',
                'gender'        => 'L',
                'email'         => 'hadi.nugroho@example.ac.id',
                'password'      => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'    => '081234567896',
                'alamat'        => 'Jl. Soekarno Hatta No. 10, Malang',
                'fakultas_id'   => 3,
                'jurusan_id'    => 7, // Teknik Informatika
                'spesialisasi'  => 'Pemrograman Web'
            ],
            [
                'nip'           => '198505122009041006',
                'nama_lengkap'  => 'Indra Kusuma',
                'gelar_depan'   => '',
                'gelar_belakang' => 'S.Kom., M.T.I.',
                'tanggal_lahir' => '1985-05-12',
                'gender'        => 'L',
                'email'         => 'indra.kusuma@example.ac.id',
                'password'      => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'    => '081234567897',
                'alamat'        => 'Jl. MT Haryono No. 20, Jakarta',
                'fakultas_id'   => 3,
                'jurusan_id'    => 8, // Sistem Informasi
                'spesialisasi'  => 'Arsitektur Sistem Informasi'
            ],
            [
                'nip'           => '198707082010042003',
                'nama_lengkap'  => 'Juwita Purnama',
                'gelar_depan'   => 'Dr.',
                'gelar_belakang' => 'S.Kom., M.Kom.',
                'tanggal_lahir' => '1987-07-08',
                'gender'        => 'P',
                'email'         => 'juwita.purnama@example.ac.id',
                'password'      => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'    => '081234567898',
                'alamat'        => 'Jl. Gajah Mada No. 30, Jakarta',
                'fakultas_id'   => 3,
                'jurusan_id'    => 8, // Sistem Informasi
                'spesialisasi'  => 'Enterprise Resource Planning'
            ],

            // Dosen Fakultas Kedokteran (fakultas_id: 4)
            [
                'nip'           => '197610222001011007',
                'nama_lengkap'  => 'Kurniawan',
                'gelar_depan'   => 'dr.',
                'gelar_belakang' => 'Sp.PD., Ph.D.',
                'tanggal_lahir' => '1976-10-22',
                'gender'        => 'L',
                'email'         => 'dr.kurniawan@example.ac.id',
                'password'      => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'    => '081234567899',
                'alamat'        => 'Jl. Dipenogoro No. 50, Yogyakarta',
                'fakultas_id'   => 4,
                'jurusan_id'    => 10, // Pendidikan Dokter
                'spesialisasi'  => 'Penyakit Dalam'
            ],

            // Dosen Fakultas Ilmu Sosial dan Politik (fakultas_id: 5)
            [
                'nip'           => '198211152004012004',
                'nama_lengkap'  => 'Linda Maharani',
                'gelar_depan'   => '',
                'gelar_belakang' => 'S.Sos., M.Si.',
                'tanggal_lahir' => '1982-11-15',
                'gender'        => 'P',
                'email'         => 'linda.maharani@example.ac.id',
                'password'      => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'    => '081234567900',
                'alamat'        => 'Jl. Ahmad Yani No. 40, Surabaya',
                'fakultas_id'   => 5,
                'jurusan_id'    => 12, // Ilmu Komunikasi
                'spesialisasi'  => 'Media dan Komunikasi Massa'
            ],

            // Dosen Fakultas Hukum (fakultas_id: 6)
            [
                'nip'           => '197309142000031008',
                'nama_lengkap'  => 'Mochammad Ridwan',
                'gelar_depan'   => 'Dr.',
                'gelar_belakang' => 'S.H., M.H.',
                'tanggal_lahir' => '1973-09-14',
                'gender'        => 'L',
                'email'         => 'mochammad.ridwan@example.ac.id',
                'password'      => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'    => '081234567901',
                'alamat'        => 'Jl. Imam Bonjol No. 35, Jakarta',
                'fakultas_id'   => 6,
                'jurusan_id'    => 14, // Ilmu Hukum
                'spesialisasi'  => 'Hukum Pidana'
            ]
        ];

        // Masukkan data ke tabel dosen
        $this->db->table('dosen')->insertBatch($data);
    }
}
