<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table            = 'admin';
    protected $primaryKey       = 'admin_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'username',
        'password',
        'email',
        'nama_lengkap'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'username'     => 'required|alpha_numeric_space|min_length[3]|max_length[100]|is_unique[admin.username,admin_id,{admin_id}]',
        'password'     => 'required|min_length[8]',
        'email'        => 'required|valid_email|max_length[100]|is_unique[admin.email,admin_id,{admin_id}]',
        'nama_lengkap' => 'required|alpha_space|min_length[3]|max_length[255]',
    ];

    protected $validationMessages = [
        'username' => [
            'required'             => 'Username harus diisi',
            'alpha_numeric_space'  => 'Username hanya boleh berisi huruf, angka, dan spasi',
            'min_length'           => 'Username minimal 3 karakter',
            'max_length'           => 'Username maksimal 100 karakter',
            'is_unique'            => 'Username sudah digunakan',
        ],
        'password' => [
            'required'   => 'Password harus diisi',
            'min_length' => 'Password minimal 8 karakter',
        ],
        'email' => [
            'required'    => 'Email harus diisi',
            'valid_email' => 'Format email tidak valid',
            'max_length'  => 'Email maksimal 100 karakter',
            'is_unique'   => 'Email sudah digunakan',
        ],
        'nama_lengkap' => [
            'required'    => 'Nama lengkap harus diisi',
            'alpha_space' => 'Nama lengkap hanya boleh berisi huruf dan spasi',
            'min_length'  => 'Nama lengkap minimal 3 karakter',
            'max_length'  => 'Nama lengkap maksimal 255 karakter',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['hashPassword'];
    protected $beforeUpdate   = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_BCRYPT);
        }

        return $data;
    }

    /**
     * Validasi login admin
     * 
     * @param string $username Username admin
     * @param string $password Password
     * @return array|null Data admin jika berhasil login, null jika gagal
     */
    public function validateLogin($username, $password)
    {
        $admin = $this->where('username', $username)
            ->orWhere('email', $username)
            ->first();

        if ($admin && password_verify($password, $admin['password'])) {
            // Jangan tampilkan password
            unset($admin['password']);
            return $admin;
        }

        return null;
    }
}
