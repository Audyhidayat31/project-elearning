<?php

namespace App\Database\Seeds\AdminSeeds;

use CodeIgniter\Database\Seeder;

class KomposisiNilaiSeeder extends Seeder
{
    public function run()
    {
        // Ambil semua mata pelajaran yang ada di database
        $mataPelajaranModel = new \App\Models\MataPelajaranModel();
        $mataPelajaran = $mataPelajaranModel->findAll();

        $data = [];

        // Beberapa template komposisi nilai untuk variasi
        $templates = [
            // Template standar
            [
                'nilai_kehadiran' => 10,
                'nilai_tugas' => 30,
                'nilai_uts' => 25,
                'nilai_uas' => 35
            ],
            // Template fokus tugas
            [
                'nilai_kehadiran' => 10,
                'nilai_tugas' => 40,
                'nilai_uts' => 20,
                'nilai_uas' => 30
            ],
            // Template fokus ujian
            [
                'nilai_kehadiran' => 5,
                'nilai_tugas' => 25,
                'nilai_uts' => 30,
                'nilai_uas' => 40
            ],
            // Template seimbang
            [
                'nilai_kehadiran' => 10,
                'nilai_tugas' => 30,
                'nilai_uts' => 30,
                'nilai_uas' => 30
            ],
        ];

        // Buat komposisi nilai untuk setiap mata pelajaran
        foreach ($mataPelajaran as $mapel) {
            // Pilih template secara random untuk variasi
            $template = $templates[array_rand($templates)];

            $data[] = [
                'mapel_id' => $mapel['mapel_id'],
                'nilai_kehadiran' => $template['nilai_kehadiran'],
                'nilai_tugas' => $template['nilai_tugas'],
                'nilai_uts' => $template['nilai_uts'],
                'nilai_uas' => $template['nilai_uas'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
        }

        // Masukkan data ke tabel komposisi_nilai
        $this->db->table('komposisi_nilai')->insertBatch($data);

        echo "Komposisi nilai berhasil diseed untuk " . count($data) . " mata pelajaran\n";
    }
}
