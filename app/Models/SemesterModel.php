<?php

namespace App\Models;

use CodeIgniter\Model;

class SemesterModel extends Model
{
    protected $table            = 'semester';
    protected $primaryKey       = 'semester_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_semester',
        'tahun_ajaran',
        'status',
        'tanggal_mulai',
        'tanggal_selesai'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'nama_semester' => 'required|max_length[50]',
        'tahun_ajaran'  => 'required|max_length[20]',
        'status'        => 'required|in_list[aktif,tidak_aktif]',
        'tanggal_mulai' => 'permit_empty|valid_date',
        'tanggal_selesai' => 'permit_empty|valid_date',
    ];

    protected $validationMessages = [
        'nama_semester' => [
            'required'   => 'Nama semester harus diisi',
            'max_length' => 'Nama semester maksimal 50 karakter',
        ],
        'tahun_ajaran' => [
            'required'   => 'Tahun ajaran harus diisi',
            'max_length' => 'Tahun ajaran maksimal 20 karakter',
        ],
        'status' => [
            'required' => 'Status harus diisi',
            'in_list'  => 'Status harus salah satu dari: aktif, tidak_aktif',
        ],
        'tanggal_mulai' => [
            'valid_date' => 'Format tanggal mulai tidak valid',
        ],
        'tanggal_selesai' => [
            'valid_date' => 'Format tanggal selesai tidak valid',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Method to get all semesters
    public function getAllSemesters()
    {
        return $this->findAll();
    }

    // Method to get semester by ID
    public function getSemesterById($semesterId)
    {
        return $this->find($semesterId);
    }

    // Method to update semester
    public function updateSemester($semesterId, $data)
    {
        // Set ID untuk memastikan record yang diupdate benar
        $data['semester_id'] = $semesterId;

        return $this->save($data);
    }

    // Method to delete semester and check relations
    public function deleteSemesterAndRelations($semesterId)
    {
        $db = \Config\Database::connect();
        $db->transStart();


        // Cek apakah ada relasi dengan jadwal
        $jadwalModel = new \App\Models\JadwalModel();
        $jadwalCount = $jadwalModel->where('semester_id', $semesterId)->countAllResults();

        // Jika tidak ada relasi, hapus semester
        if ($jadwalCount == 0) {
            $this->delete($semesterId);
            $db->transComplete();
            return true;
        } else {
            // Jika ada relasi, batalkan transaksi
            $db->transRollback();
            return false;
        }
    }

    // Relationships
    public function kelas()
    {
        return $this->hasMany(KelasModel::class, 'semester_id', 'semester_id');
    }

    public function jadwal()
    {
        return $this->hasMany(JadwalModel::class, 'semester_id', 'semester_id');
    }
}
