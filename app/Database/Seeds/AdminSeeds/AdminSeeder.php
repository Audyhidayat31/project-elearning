<?php

namespace App\Database\Seeds\AdminSeeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'username'      => 'admin',
            'password'      => password_hash('qweqwe123', PASSWORD_BCRYPT),
            'email'         => 'admin@example.com',
            'nama_lengkap'  => 'Administrator',
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s')
        ];

        // Masukkan data ke tabel admin
        $this->db->table('admin')->insert($data);

        echo "Admin seeder executed successfully" . PHP_EOL;
    }
}
