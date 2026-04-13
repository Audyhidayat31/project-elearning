<?php

namespace App\Models;

use CodeIgniter\Model;

class RuanganModel extends Model
{
    protected $table            = 'ruangan';
    protected $primaryKey       = 'ruangan_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_ruangan',
        'kode_ruangan',
        'kapasitas',
        'tipe',
        'lokasi'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'nama_ruangan'  => 'required|min_length[3]|max_length[100]',
        'kode_ruangan'  => 'required|alpha_numeric_space|min_length[2]|max_length[20]',
        'kapasitas'     => 'permit_empty|integer|greater_than[0]',
        'tipe'          => 'permit_empty|max_length[50]',
        'lokasi'        => 'permit_empty|max_length[100]',
        'ruangan_id'    => 'permit_empty|integer'
    ];

    protected $validationMessages = [
        'nama_ruangan' => [
            'required'   => 'Nama ruangan harus diisi',
            'min_length' => 'Nama ruangan minimal 3 karakter',
            'max_length' => 'Nama ruangan maksimal 100 karakter',
        ],
        'kode_ruangan' => [
            'required'            => 'Kode ruangan harus diisi',
            'alpha_numeric_space' => 'Kode ruangan hanya boleh berisi huruf, angka, dan spasi',
            'min_length'          => 'Kode ruangan minimal 2 karakter',
            'max_length'          => 'Kode ruangan maksimal 20 karakter',
            'is_unique'           => 'Kode ruangan sudah digunakan',
        ],
        'kapasitas' => [
            'integer'      => 'Kapasitas harus berupa angka',
            'greater_than' => 'Kapasitas harus lebih dari 0',
        ],
        'tipe' => [
            'max_length' => 'Tipe maksimal 50 karakter',
        ],
        'lokasi' => [
            'max_length' => 'Lokasi maksimal 100 karakter',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Relationships
    public function jadwal()
    {
        return $this->hasMany(JadwalModel::class, 'ruangan_id', 'ruangan_id');
    }

    public function kelas()
    {
        return $this->hasMany(KelasModel::class, 'ruangan_id', 'ruangan_id');
    }

    /**
     * Get all ruangan with pagination
     *
     * @param int $limit Batas jumlah data per halaman
     * @param int $offset Offset untuk pagination
     * @param string $search Keyword pencarian
     * @return array
     */
    public function getAllRuangan($limit = 10, $offset = 0, $search = '')
    {
        $builder = $this->builder();

        // Jika ada kata kunci pencarian
        if (!empty($search)) {
            $builder->groupStart()
                ->like('kode_ruangan', $search)
                ->orLike('nama_ruangan', $search)
                ->orLike('lokasi', $search)
                ->orLike('tipe', $search)
                ->groupEnd();
        }

        return [
            'ruangan' => $builder->limit($limit, $offset)->get()->getResultArray(),
            'total' => $this->countAllResults(),
            'total_filtered' => $builder->countAllResults()
        ];
    }

    /**
     * Get ruangan by ID
     *
     * @param int $ruanganId ID ruangan
     * @return array|null
     */
    public function getRuanganById($ruanganId)
    {
        return $this->find($ruanganId);
    }

    /**
     * Insert ruangan baru dengan validasi
     *
     * @param array $data Data ruangan
     * @return bool
     */
    public function insertRuangan($data)
    {
        return $this->insert($data);
    }

    /**
     * Update ruangan dengan validasi
     *
     * @param int $ruanganId ID ruangan
     * @param array $data Data ruangan yang diperbarui
     * @return bool
     */
    public function updateRuangan($ruanganId, $data)
    {
        // Pastikan ruangan_id ada dalam data untuk validasi is_unique
        if (!isset($data['ruangan_id'])) {
            $data['ruangan_id'] = $ruanganId;
        }

        // Tambahkan validasi manual untuk kode_ruangan jika perlu
        if (isset($data['kode_ruangan'])) {
            // Cek apakah kode_ruangan sudah digunakan oleh ruangan lain
            $existingRuangan = $this->where('kode_ruangan', $data['kode_ruangan'])
                ->where('ruangan_id !=', $ruanganId)
                ->first();

            if ($existingRuangan) {
                // Jika kode sudah digunakan, tambahkan error
                $this->validation->setError('kode_ruangan', 'Kode ruangan sudah digunakan');
                return false;
            }
        }

        return $this->update($ruanganId, $data);
    }

    /**
     * Delete ruangan dengan mengecek relasi terlebih dahulu
     *
     * @param int $ruanganId ID ruangan
     * @return bool
     */
    public function deleteRuanganSafe($ruanganId)
    {
        // Cek dulu apakah ruangan digunakan di jadwal
        $jadwalModel = new JadwalModel();
        $jadwalTerkait = $jadwalModel->where('ruangan_id', $ruanganId)->countAllResults();

        // Cek apakah ruangan digunakan di kelas
        $kelasModel = new KelasModel();
        $kelasTerkait = $kelasModel->where('ruangan_id', $ruanganId)->countAllResults();

        // Jika ruangan masih digunakan, kembalikan false
        if ($jadwalTerkait > 0 || $kelasTerkait > 0) {
            return false;
        }

        // Jika tidak digunakan, hapus ruangan
        return $this->delete($ruanganId);
    }

    /**
     * Get semua ruangan untuk dropdown
     *
     * @return array
     */
    public function getAllRuanganForDropdown()
    {
        return $this->select('ruangan_id, nama_ruangan, kode_ruangan, kapasitas, tipe')
            ->orderBy('nama_ruangan', 'ASC')
            ->findAll();
    }

    /**
     * Cek apakah kode ruangan sudah digunakan (selain ID yang diberikan)
     *
     * @param string $kode Kode ruangan
     * @param int|null $ruanganId ID ruangan (opsional, untuk kasus update)
     * @return bool
     */
    public function isKodeRuanganUnique($kode, $ruanganId = null)
    {
        $builder = $this->builder();
        $builder->where('kode_ruangan', $kode);

        // Jika ruanganId diberikan (kasus update), kecualikan ruangan dengan ID tersebut
        if ($ruanganId !== null) {
            $builder->where('ruangan_id !=', $ruanganId);
        }

        return ($builder->countAllResults() === 0);
    }
}
