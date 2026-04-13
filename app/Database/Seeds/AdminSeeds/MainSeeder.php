<?php

namespace App\Database\Seeds\AdminSeeds;

use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    public function run()
    {
        // Truncate semua tabel terlebih dahulu
        $this->truncateTables();

        // Urutan eksekusi seeder berdasarkan dependensi
        $this->call('App\Database\Seeds\AdminSeeds\FakultasSeeder');
        $this->call('App\Database\Seeds\AdminSeeds\JurusanSeeder');
        $this->call('App\Database\Seeds\AdminSeeds\RuanganSeeder');
        $this->call('App\Database\Seeds\AdminSeeds\SemesterSeeder');
        $this->call('App\Database\Seeds\AdminSeeds\KelasSeeder');
        $this->call('App\Database\Seeds\AdminSeeds\MataPelajaranSeeder');
        $this->call('App\Database\Seeds\AdminSeeds\DosenSeeder');
        $this->call('App\Database\Seeds\AdminSeeds\KelasMataPelajaranSeeder');
        $this->call('App\Database\Seeds\AdminSeeds\JadwalSeeder');
        $this->call('App\Database\Seeds\AdminSeeds\MahasiswaSeeder');
        $this->call('App\Database\Seeds\AdminSeeds\KomposisiNilaiSeeder');
        $this->call('App\Database\Seeds\AdminSeeds\AdminSeeder');
    }

    private function truncateTables()
    {
        // Nonaktifkan foreign key checks sementara
        $this->db->query('SET FOREIGN_KEY_CHECKS=0');

        // Daftar tabel yang akan dikosongkan dalam urutan terbalik dari dependensi
        $tables = [
            'mahasiswa_kelas',
            'mahasiswa',
            'jadwal',
            'kelas_mata_pelajaran',
            'dosen',
            'mata_pelajaran',
            'kelas',
            'semester',
            'ruangan',
            'jurusan',
            'fakultas',
            'komposisi_nilai',
            'admin'
        ];

        // Truncate semua tabel yang terdaftar
        foreach ($tables as $table) {
            $this->db->table($table)->truncate();
            echo "Truncated table: $table" . PHP_EOL;
        }

        // Aktifkan kembali foreign key checks
        $this->db->query('SET FOREIGN_KEY_CHECKS=1');
    }
}
