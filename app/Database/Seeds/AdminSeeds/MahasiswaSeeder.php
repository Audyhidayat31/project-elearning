<?php

namespace App\Database\Seeds\AdminSeeds;

use CodeIgniter\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run()
    {
        $this->insertMahasiswa();
        $this->insertMahasiswaKelas();
    }

    private function insertMahasiswa()
    {
        $data = [
            // Mahasiswa jurusan Teknik Informatika (jurusan_id: 7) angkatan 2021
            [
                'nim'          => '2021071001',
                'nama_lengkap' => 'Andi Wijaya',
                'email'        => 'andi.wijaya@student.example.ac.id',
                'password'     => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'   => '081234567810',
                'alamat'       => 'Jl. Merdeka No. 15, Jakarta',
                'jurusan_id'   => 7, // Teknik Informatika
                'angkatan'     => '2021',
                'tanggal_lahir' => '2003-05-12',
                'gender'       => 'L'
            ],
            [
                'nim'          => '2021071002',
                'nama_lengkap' => 'Budi Setiawan',
                'email'        => 'budi.setiawan@student.example.ac.id',
                'password'     => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'   => '081234567811',
                'alamat'       => 'Jl. Sudirman No. 25, Jakarta',
                'jurusan_id'   => 7, // Teknik Informatika
                'angkatan'     => '2021',
                'tanggal_lahir' => '2003-08-22',
                'gender'       => 'L'
            ],
            [
                'nim'          => '2021071003',
                'nama_lengkap' => 'Cindy Paramita',
                'email'        => 'cindy.paramita@student.example.ac.id',
                'password'     => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'   => '081234567812',
                'alamat'       => 'Jl. Gajah Mada No. 10, Jakarta',
                'jurusan_id'   => 7, // Teknik Informatika
                'angkatan'     => '2021',
                'tanggal_lahir' => '2003-03-17',
                'gender'       => 'P'
            ],
            [
                'nim'          => '2021071004',
                'nama_lengkap' => 'Deni Kurniawan',
                'email'        => 'deni.kurniawan@student.example.ac.id',
                'password'     => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'   => '081234567813',
                'alamat'       => 'Jl. Asia Afrika No. 30, Bandung',
                'jurusan_id'   => 7, // Teknik Informatika
                'angkatan'     => '2021',
                'tanggal_lahir' => '2002-12-05',
                'gender'       => 'L'
            ],
            [
                'nim'          => '2021071005',
                'nama_lengkap' => 'Eka Putri',
                'email'        => 'eka.putri@student.example.ac.id',
                'password'     => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'   => '081234567814',
                'alamat'       => 'Jl. Diponegoro No. 15, Yogyakarta',
                'jurusan_id'   => 7, // Teknik Informatika
                'angkatan'     => '2021',
                'tanggal_lahir' => '2003-06-30',
                'gender'       => 'P'
            ],

            // Mahasiswa jurusan Teknik Informatika (jurusan_id: 7) angkatan 2022
            [
                'nim'          => '2022071001',
                'nama_lengkap' => 'Farhan Ahmad',
                'email'        => 'farhan.ahmad@student.example.ac.id',
                'password'     => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'   => '081234567815',
                'alamat'       => 'Jl. Kebon Jeruk No. 5, Jakarta',
                'jurusan_id'   => 7, // Teknik Informatika
                'angkatan'     => '2022',
                'tanggal_lahir' => '2004-01-15',
                'gender'       => 'L'
            ],
            [
                'nim'          => '2022071002',
                'nama_lengkap' => 'Gina Safitri',
                'email'        => 'gina.safitri@student.example.ac.id',
                'password'     => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'   => '081234567816',
                'alamat'       => 'Jl. Menteng No. 20, Jakarta',
                'jurusan_id'   => 7, // Teknik Informatika
                'angkatan'     => '2022',
                'tanggal_lahir' => '2004-05-25',
                'gender'       => 'P'
            ],

            // Mahasiswa jurusan Teknik Informatika (jurusan_id: 7) angkatan 2023
            [
                'nim'          => '2023071001',
                'nama_lengkap' => 'Hendra Gunawan',
                'email'        => 'hendra.gunawan@student.example.ac.id',
                'password'     => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'   => '081234567817',
                'alamat'       => 'Jl. Cikini No. 10, Jakarta',
                'jurusan_id'   => 7, // Teknik Informatika
                'angkatan'     => '2023',
                'tanggal_lahir' => '2005-02-18',
                'gender'       => 'L'
            ],
            [
                'nim'          => '2023071002',
                'nama_lengkap' => 'Indah Permata',
                'email'        => 'indah.permata@student.example.ac.id',
                'password'     => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'   => '081234567818',
                'alamat'       => 'Jl. Cendrawasih No. 15, Surabaya',
                'jurusan_id'   => 7, // Teknik Informatika
                'angkatan'     => '2023',
                'tanggal_lahir' => '2004-11-30',
                'gender'       => 'P'
            ],

            // Mahasiswa jurusan Sistem Informasi (jurusan_id: 8) angkatan 2021
            [
                'nim'          => '2021081001',
                'nama_lengkap' => 'Joko Susilo',
                'email'        => 'joko.susilo@student.example.ac.id',
                'password'     => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'   => '081234567819',
                'alamat'       => 'Jl. Pahlawan No. 20, Surabaya',
                'jurusan_id'   => 8, // Sistem Informasi
                'angkatan'     => '2021',
                'tanggal_lahir' => '2003-07-14',
                'gender'       => 'L'
            ],
            [
                'nim'          => '2021081002',
                'nama_lengkap' => 'Kartika Dewi',
                'email'        => 'kartika.dewi@student.example.ac.id',
                'password'     => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'   => '081234567820',
                'alamat'       => 'Jl. Sisingamangaraja No. 25, Medan',
                'jurusan_id'   => 8, // Sistem Informasi
                'angkatan'     => '2021',
                'tanggal_lahir' => '2003-09-05',
                'gender'       => 'P'
            ],

            // Mahasiswa jurusan Sistem Informasi (jurusan_id: 8) angkatan 2022
            [
                'nim'          => '2022081001',
                'nama_lengkap' => 'Lutfi Rahman',
                'email'        => 'lutfi.rahman@student.example.ac.id',
                'password'     => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'   => '081234567821',
                'alamat'       => 'Jl. Veteran No. 15, Malang',
                'jurusan_id'   => 8, // Sistem Informasi
                'angkatan'     => '2022',
                'tanggal_lahir' => '2004-03-22',
                'gender'       => 'L'
            ],

            // Mahasiswa jurusan Manajemen (jurusan_id: 4) angkatan 2021
            [
                'nim'          => '2021041001',
                'nama_lengkap' => 'Marisa Putri',
                'email'        => 'marisa.putri@student.example.ac.id',
                'password'     => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'   => '081234567822',
                'alamat'       => 'Jl. Ahmad Yani No. 30, Jakarta',
                'jurusan_id'   => 4, // Manajemen
                'angkatan'     => '2021',
                'tanggal_lahir' => '2003-10-11',
                'gender'       => 'P'
            ],
            [
                'nim'          => '2021041002',
                'nama_lengkap' => 'Novandi',
                'email'        => 'novandi@student.example.ac.id',
                'password'     => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'   => '081234567823',
                'alamat'       => 'Jl. Gatot Subroto No. 25, Jakarta',
                'jurusan_id'   => 4, // Manajemen
                'angkatan'     => '2021',
                'tanggal_lahir' => '2003-04-18',
                'gender'       => 'L'
            ],

            // Mahasiswa jurusan Teknik Elektro (jurusan_id: 2) angkatan 2021
            [
                'nim'          => '2021021001',
                'nama_lengkap' => 'Oscar Pratama',
                'email'        => 'oscar.pratama@student.example.ac.id',
                'password'     => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'   => '081234567824',
                'alamat'       => 'Jl. MT Haryono No. 15, Jakarta',
                'jurusan_id'   => 2, // Teknik Elektro
                'angkatan'     => '2021',
                'tanggal_lahir' => '2003-08-30',
                'gender'       => 'L'
            ],
            [
                'nim'          => '2021021002',
                'nama_lengkap' => 'Putri Rahayu',
                'email'        => 'putri.rahayu@student.example.ac.id',
                'password'     => password_hash('qweqwe123', PASSWORD_BCRYPT),
                'no_telepon'   => '081234567825',
                'alamat'       => 'Jl. Imam Bonjol No. 20, Jakarta',
                'jurusan_id'   => 2, // Teknik Elektro
                'angkatan'     => '2021',
                'tanggal_lahir' => '2003-06-21',
                'gender'       => 'P'
            ]
        ];

        // Masukkan data ke tabel mahasiswa
        $this->db->table('mahasiswa')->insertBatch($data);

        echo "Data mahasiswa berhasil dimasukkan" . PHP_EOL;
    }

    private function insertMahasiswaKelas()
    {
        // Ambil ID mahasiswa yang telah tersimpan di database
        $mahasiswaAndiWijaya = $this->db->table('mahasiswa')->where('nim', '2021071001')->get()->getRow();
        $mahasiswaBudiSetiawan = $this->db->table('mahasiswa')->where('nim', '2021071002')->get()->getRow();
        $mahasiswaCindyParamita = $this->db->table('mahasiswa')->where('nim', '2021071003')->get()->getRow();
        $mahasiswaDeniKurniawan = $this->db->table('mahasiswa')->where('nim', '2021071004')->get()->getRow();
        $mahasiswaEkaPutri = $this->db->table('mahasiswa')->where('nim', '2021071005')->get()->getRow();
        $mahasiswaFarhanAhmad = $this->db->table('mahasiswa')->where('nim', '2022071001')->get()->getRow();
        $mahasiswaGinaSafitri = $this->db->table('mahasiswa')->where('nim', '2022071002')->get()->getRow();
        $mahasiswaHendraGunawan = $this->db->table('mahasiswa')->where('nim', '2023071001')->get()->getRow();
        $mahasiswaIndahPermata = $this->db->table('mahasiswa')->where('nim', '2023071002')->get()->getRow();
        $mahasiswaJokoSusilo = $this->db->table('mahasiswa')->where('nim', '2021081001')->get()->getRow();
        $mahasiswaKartikaDewi = $this->db->table('mahasiswa')->where('nim', '2021081002')->get()->getRow();
        $mahasiswaLutfiRahman = $this->db->table('mahasiswa')->where('nim', '2022081001')->get()->getRow();
        $mahasiswaMarisaPutri = $this->db->table('mahasiswa')->where('nim', '2021041001')->get()->getRow();
        $mahasiswaNovandi = $this->db->table('mahasiswa')->where('nim', '2021041002')->get()->getRow();
        $mahasiswaOscarPratama = $this->db->table('mahasiswa')->where('nim', '2021021001')->get()->getRow();
        $mahasiswaPutriRahayu = $this->db->table('mahasiswa')->where('nim', '2021021002')->get()->getRow();

        // Ambil jadwal berdasarkan kelas dan mata pelajaran
        $jadwalTI1A_Algoritma = $this->db->table('jadwal')
            ->where('kelas_id', 1)
            ->where('mapel_id', 1)
            ->get()->getRow();

        $jadwalTI1A_Matematika = $this->db->table('jadwal')
            ->where('kelas_id', 1)
            ->where('mapel_id', 2)
            ->get()->getRow();

        $jadwalTI1A_Logika = $this->db->table('jadwal')
            ->where('kelas_id', 1)
            ->where('mapel_id', 3)
            ->get()->getRow();

        $jadwalTI1A_PTI = $this->db->table('jadwal')
            ->where('kelas_id', 1)
            ->where('mapel_id', 4)
            ->get()->getRow();

        $jadwalTI2A_StrukturData = $this->db->table('jadwal')
            ->where('kelas_id', 3)
            ->where('mapel_id', 5)
            ->get()->getRow();

        $jadwalTI2A_BasisData = $this->db->table('jadwal')
            ->where('kelas_id', 3)
            ->where('mapel_id', 6)
            ->get()->getRow();

        $jadwalTI3A_Jaringan = $this->db->table('jadwal')
            ->where('kelas_id', 5)
            ->where('mapel_id', 8)
            ->get()->getRow();

        $jadwalTI3A_SisOp = $this->db->table('jadwal')
            ->where('kelas_id', 5)
            ->where('mapel_id', 9)
            ->get()->getRow();

        $jadwalSI1A_PSI = $this->db->table('jadwal')
            ->where('kelas_id', 7)
            ->where('mapel_id', 11)
            ->get()->getRow();

        $jadwalSI1A_DasarPemrograman = $this->db->table('jadwal')
            ->where('kelas_id', 7)
            ->where('mapel_id', 12)
            ->get()->getRow();

        $jadwalMNJ1A_PengantarBisnis = $this->db->table('jadwal')
            ->where('kelas_id', 18)
            ->where('mapel_id', 17)
            ->get()->getRow();

        $jadwalMNJ1A_MSDM = $this->db->table('jadwal')
            ->where('kelas_id', 18)
            ->where('mapel_id', 18)
            ->get()->getRow();

        $jadwalTE1A_DRL = $this->db->table('jadwal')
            ->where('kelas_id', 16)
            ->where('mapel_id', 20)
            ->get()->getRow();

        $mahasiswaKelasData = [
            // TI-1A (kelas_id: 1) - Mahasiswa Teknik Informatika angkatan 2023
            [
                'mahasiswa_id' => $mahasiswaHendraGunawan->mahasiswa_id,
                'kelas_id' => 1,
                'jadwal_id' => $jadwalTI1A_Algoritma->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaHendraGunawan->mahasiswa_id,
                'kelas_id' => 1,
                'jadwal_id' => $jadwalTI1A_Matematika->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaHendraGunawan->mahasiswa_id,
                'kelas_id' => 1,
                'jadwal_id' => $jadwalTI1A_Logika->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaHendraGunawan->mahasiswa_id,
                'kelas_id' => 1,
                'jadwal_id' => $jadwalTI1A_PTI->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaIndahPermata->mahasiswa_id,
                'kelas_id' => 1,
                'jadwal_id' => $jadwalTI1A_Algoritma->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaIndahPermata->mahasiswa_id,
                'kelas_id' => 1,
                'jadwal_id' => $jadwalTI1A_Matematika->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaIndahPermata->mahasiswa_id,
                'kelas_id' => 1,
                'jadwal_id' => $jadwalTI1A_Logika->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaIndahPermata->mahasiswa_id,
                'kelas_id' => 1,
                'jadwal_id' => $jadwalTI1A_PTI->jadwal_id
            ],

            // TI-2A (kelas_id: 3) - Mahasiswa Teknik Informatika angkatan 2022
            [
                'mahasiswa_id' => $mahasiswaFarhanAhmad->mahasiswa_id,
                'kelas_id' => 3,
                'jadwal_id' => $jadwalTI2A_StrukturData->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaFarhanAhmad->mahasiswa_id,
                'kelas_id' => 3,
                'jadwal_id' => $jadwalTI2A_BasisData->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaGinaSafitri->mahasiswa_id,
                'kelas_id' => 3,
                'jadwal_id' => $jadwalTI2A_StrukturData->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaGinaSafitri->mahasiswa_id,
                'kelas_id' => 3,
                'jadwal_id' => $jadwalTI2A_BasisData->jadwal_id
            ],

            // TI-3A (kelas_id: 5) - Mahasiswa Teknik Informatika angkatan 2021
            [
                'mahasiswa_id' => $mahasiswaAndiWijaya->mahasiswa_id,
                'kelas_id' => 5,
                'jadwal_id' => $jadwalTI3A_Jaringan->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaAndiWijaya->mahasiswa_id,
                'kelas_id' => 5,
                'jadwal_id' => $jadwalTI3A_SisOp->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaBudiSetiawan->mahasiswa_id,
                'kelas_id' => 5,
                'jadwal_id' => $jadwalTI3A_Jaringan->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaBudiSetiawan->mahasiswa_id,
                'kelas_id' => 5,
                'jadwal_id' => $jadwalTI3A_SisOp->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaCindyParamita->mahasiswa_id,
                'kelas_id' => 5,
                'jadwal_id' => $jadwalTI3A_Jaringan->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaCindyParamita->mahasiswa_id,
                'kelas_id' => 5,
                'jadwal_id' => $jadwalTI3A_SisOp->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaDeniKurniawan->mahasiswa_id,
                'kelas_id' => 5,
                'jadwal_id' => $jadwalTI3A_Jaringan->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaDeniKurniawan->mahasiswa_id,
                'kelas_id' => 5,
                'jadwal_id' => $jadwalTI3A_SisOp->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaEkaPutri->mahasiswa_id,
                'kelas_id' => 5,
                'jadwal_id' => $jadwalTI3A_Jaringan->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaEkaPutri->mahasiswa_id,
                'kelas_id' => 5,
                'jadwal_id' => $jadwalTI3A_SisOp->jadwal_id
            ],

            // SI-1A (kelas_id: 7) - Mahasiswa Sistem Informasi angkatan 2022
            [
                'mahasiswa_id' => $mahasiswaLutfiRahman->mahasiswa_id,
                'kelas_id' => 7,
                'jadwal_id' => $jadwalSI1A_PSI->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaLutfiRahman->mahasiswa_id,
                'kelas_id' => 7,
                'jadwal_id' => $jadwalSI1A_DasarPemrograman->jadwal_id
            ],

            // SI-2A (kelas_id: 9) - Mahasiswa Sistem Informasi angkatan 2021
            // Tidak ada jadwal untuk kelas SI-2A di JadwalSeeder

            // MNJ-1A (kelas_id: 18) - Mahasiswa Manajemen angkatan 2021
            [
                'mahasiswa_id' => $mahasiswaMarisaPutri->mahasiswa_id,
                'kelas_id' => 18,
                'jadwal_id' => $jadwalMNJ1A_PengantarBisnis->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaMarisaPutri->mahasiswa_id,
                'kelas_id' => 18,
                'jadwal_id' => $jadwalMNJ1A_MSDM->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaNovandi->mahasiswa_id,
                'kelas_id' => 18,
                'jadwal_id' => $jadwalMNJ1A_PengantarBisnis->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaNovandi->mahasiswa_id,
                'kelas_id' => 18,
                'jadwal_id' => $jadwalMNJ1A_MSDM->jadwal_id
            ],

            // TE-1A (kelas_id: 16) - Mahasiswa Teknik Elektro angkatan 2021
            [
                'mahasiswa_id' => $mahasiswaOscarPratama->mahasiswa_id,
                'kelas_id' => 16,
                'jadwal_id' => $jadwalTE1A_DRL->jadwal_id
            ],
            [
                'mahasiswa_id' => $mahasiswaPutriRahayu->mahasiswa_id,
                'kelas_id' => 16,
                'jadwal_id' => $jadwalTE1A_DRL->jadwal_id
            ]
        ];

        // Masukkan data ke tabel mahasiswa_kelas
        $this->db->table('mahasiswa_kelas')->insertBatch($mahasiswaKelasData);

        echo "Data relasi mahasiswa-kelas berhasil dimasukkan" . PHP_EOL;
    }
}
