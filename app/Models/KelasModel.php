<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\MahasiswaModel;

class KelasModel extends Model
{
    protected $table            = 'kelas';
    protected $primaryKey       = 'kelas_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_kelas',
        'ruangan_id'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'nama_kelas'  => 'required|min_length[3]|max_length[100]',
        'ruangan_id'  => 'permit_empty|integer|if_exist|is_not_unique[ruangan.ruangan_id]',
        'kelas_id'    => 'permit_empty|integer',
    ];

    protected $validationMessages = [
        'nama_kelas' => [
            'required'   => 'Nama kelas harus diisi',
            'min_length' => 'Nama kelas minimal 3 karakter',
            'max_length' => 'Nama kelas maksimal 100 karakter',
        ],
        'ruangan_id' => [
            'integer'       => 'Ruangan harus berupa angka',
            'is_not_unique' => 'Ruangan tidak ditemukan',
        ]
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Relationships
    public function mahasiswa()
    {
        return $this->hasMany(MahasiswaModel::class, 'kelas_id', 'kelas_id');
    }

    public function jadwal()
    {
        return $this->hasMany(JadwalModel::class, 'kelas_id', 'kelas_id');
    }

    public function ruangan()
    {
        return $this->belongsTo(RuanganModel::class, 'ruangan_id', 'ruangan_id');
    }

    public function mataPelajaran()
    {
        return $this->belongsToMany(
            'App\Models\MataPelajaranModel',
            'kelas_mata_pelajaran',
            'kelas_id',
            'mapel_id'
        );
    }

    /**
     * Mendapatkan semua kelas dengan informasi terkait
     * 
     * @param int $limit Batas jumlah data per halaman
     * @param int $offset Offset untuk pagination
     * @param string $search Keyword pencarian
     * @return array
     */
    public function getAllKelas($limit = 10, $offset = 0, $search = '')
    {
        $builder = $this->builder();
        $builder->select('kelas.*, ruangan.nama_ruangan, ruangan.kode_ruangan');
        $builder->join('ruangan', 'ruangan.ruangan_id = kelas.ruangan_id', 'left');

        // Jika ada kata kunci pencarian
        if (!empty($search)) {
            $builder->groupStart()
                ->like('nama_kelas', $search)
                ->orLike('ruangan.nama_ruangan', $search)
                ->orLike('ruangan.kode_ruangan', $search)
                ->groupEnd();
        }

        $builder->orderBy('kelas.kelas_id', 'DESC');

        return [
            'kelas' => $builder->limit($limit, $offset)->get()->getResultArray(),
            'total' => $this->countAllResults(),
            'total_filtered' => $builder->countAllResults()
        ];
    }

    /**
     * Mendapatkan kelas berdasarkan ID
     * 
     * @param int $kelasId ID kelas
     * @return array|null
     */
    public function getKelasById($kelasId)
    {
        $builder = $this->builder();
        $builder->select('kelas.*, ruangan.nama_ruangan, ruangan.kode_ruangan');
        $builder->join('ruangan', 'ruangan.ruangan_id = kelas.ruangan_id', 'left');
        $builder->where('kelas.kelas_id', $kelasId);

        return $builder->get()->getRowArray();
    }

    /**
     * Menyimpan data kelas baru
     * 
     * @param array $data Data kelas
     * @return bool
     */
    public function insertKelas($data)
    {
        return $this->insert($data);
    }

    /**
     * Memperbarui data kelas
     * 
     * @param int $kelasId ID kelas
     * @param array $data Data kelas yang diperbarui
     * @return bool
     */
    public function updateKelas($kelasId, $data)
    {
        // Pastikan kelas_id ada dalam data untuk validasi
        if (!isset($data['kelas_id'])) {
            $data['kelas_id'] = $kelasId;
        }

        return $this->update($kelasId, $data);
    }

    /**
     * Menghapus kelas dengan mengecek relasi terlebih dahulu
     * 
     * @param int $kelasId ID kelas
     * @return bool
     */
    public function deleteKelasSafe($kelasId)
    {
        // Cek dulu apakah kelas digunakan di jadwal
        $jadwalModel = new \App\Models\JadwalModel();
        $jadwalTerkait = $jadwalModel->where('kelas_id', $kelasId)->countAllResults();

        // Cek apakah ada mahasiswa dalam kelas ini
        $mahasiswaModel = new \App\Models\MahasiswaKelasModel();
        $mahasiswaTerkait = $mahasiswaModel->where('kelas_id', $kelasId)->countAllResults();

        // Jika kelas masih digunakan, kembalikan false
        if ($jadwalTerkait > 0 || $mahasiswaTerkait > 0) {
            return false;
        }

        // Hapus relasi mata pelajaran terlebih dahulu
        $db = \Config\Database::connect();
        $db->table('kelas_mata_pelajaran')->where('kelas_id', $kelasId)->delete();

        // Jika tidak digunakan, hapus kelas
        return $this->delete($kelasId);
    }

    /**
     * Mendapatkan semua kelas untuk dropdown
     * 
     * @return array
     */
    public function getAllKelasForDropdown()
    {
        return $this->select('kelas_id, nama_kelas')
            ->orderBy('nama_kelas', 'ASC')
            ->findAll();
    }
}
