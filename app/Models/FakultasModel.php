<?php

namespace App\Models;

use CodeIgniter\Model;

class FakultasModel extends Model
{
    protected $table            = 'fakultas';
    protected $primaryKey       = 'fakultas_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_fakultas',
        'kode_fakultas',
        'deskripsi'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'fakultas_id' => 'permit_empty|is_natural_no_zero',
        'nama_fakultas' => 'required|min_length[3]|max_length[255]',
        'kode_fakultas' => 'required|alpha_numeric|min_length[2]|max_length[20]|is_unique[fakultas.kode_fakultas,fakultas_id,{fakultas_id}]',
        'deskripsi'     => 'permit_empty',
    ];

    protected $validationMessages = [
        'fakultas_id' => [
            'is_natural_no_zero' => 'ID fakultas harus berupa angka positif',
        ],
        'nama_fakultas' => [
            'required'   => 'Nama fakultas harus diisi',
            'min_length' => 'Nama fakultas minimal 3 karakter',
            'max_length' => 'Nama fakultas maksimal 255 karakter',
        ],
        'kode_fakultas' => [
            'required'      => 'Kode fakultas harus diisi',
            'alpha_numeric' => 'Kode fakultas hanya boleh berisi huruf dan angka',
            'min_length'    => 'Kode fakultas minimal 2 karakter',
            'max_length'    => 'Kode fakultas maksimal 20 karakter',
            'is_unique'     => 'Kode fakultas sudah digunakan',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Mendapatkan fakultas berdasarkan ID
    public function getFakultasById($fakultasId)
    {
        return $this->find($fakultasId);
    }

    // Relationships
    public function jurusan()
    {
        return $this->hasMany(JurusanModel::class, 'fakultas_id', 'fakultas_id');
    }

    public function dosen()
    {
        return $this->hasMany(DosenModel::class, 'fakultas_id', 'fakultas_id');
    }

    // Mendapatkan semua fakultas untuk dropdown
    public function getAllFakultasForDropdown()
    {
        return $this->select('fakultas_id, nama_fakultas')
            ->orderBy('nama_fakultas', 'ASC')
            ->findAll();
    }
}
