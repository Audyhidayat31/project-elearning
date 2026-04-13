<?php

namespace App\Models;

use CodeIgniter\Model;

class JurusanModel extends Model
{
    protected $table            = 'jurusan';
    protected $primaryKey       = 'jurusan_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'fakultas_id',
        'nama_jurusan',
        'kode_jurusan',
        'deskripsi'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'jurusan_id'   => 'permit_empty|is_natural_no_zero',
        'fakultas_id'  => 'required|integer|is_not_unique[fakultas.fakultas_id]',
        'nama_jurusan' => 'required|min_length[3]|max_length[255]',
        'kode_jurusan' => 'required|alpha_numeric|min_length[2]|max_length[20]|is_unique[jurusan.kode_jurusan,jurusan_id,{jurusan_id}]',
        'deskripsi'    => 'permit_empty',
    ];

    protected $validationMessages = [
        'jurusan_id' => [
            'is_natural_no_zero' => 'ID jurusan harus berupa angka positif',
        ],
        'fakultas_id' => [
            'required'      => 'Fakultas harus diisi',
            'integer'       => 'Fakultas harus berupa angka',
            'is_not_unique' => 'Fakultas tidak ditemukan',
        ],
        'nama_jurusan' => [
            'required'   => 'Nama jurusan harus diisi',
            'min_length' => 'Nama jurusan minimal 3 karakter',
            'max_length' => 'Nama jurusan maksimal 255 karakter',
        ],
        'kode_jurusan' => [
            'required'      => 'Kode jurusan harus diisi',
            'alpha_numeric' => 'Kode jurusan hanya boleh berisi huruf dan angka',
            'min_length'    => 'Kode jurusan minimal 2 karakter',
            'max_length'    => 'Kode jurusan maksimal 20 karakter',
            'is_unique'     => 'Kode jurusan sudah digunakan',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Relationships
    public function fakultas()
    {
        return $this->belongsTo(FakultasModel::class, 'fakultas_id', 'fakultas_id');
    }

    public function getJurusanWithFakultas()
    {
        return $this->select('jurusan.*, fakultas.kode_fakultas, fakultas.nama_fakultas AS nama_parent_fakultas, fakultas.fakultas_id AS parent_fakultas_id')
            ->join('fakultas', 'fakultas.fakultas_id = jurusan.fakultas_id', 'left')
            ->findAll();
    }

    // Mendapatkan jurusan berdasarkan ID fakultas
    public function getJurusanByFakultasId($fakultasId)
    {
        return $this->where('fakultas_id', $fakultasId)->findAll();
    }

    public function mahasiswa()
    {
        return $this->hasMany(MahasiswaModel::class, 'jurusan_id', 'jurusan_id');
    }

    public function dosen()
    {
        return $this->hasMany(DosenModel::class, 'jurusan_id', 'jurusan_id');
    }

    public function kelas()
    {
        return $this->hasMany(KelasModel::class, 'jurusan_id', 'jurusan_id');
    }

    // Mendapatkan semua jurusan untuk dropdown
    public function getAllJurusanForDropdown()
    {
        return $this->select('jurusan_id, nama_jurusan, fakultas_id')
            ->orderBy('nama_jurusan', 'ASC')
            ->findAll();
    }

    // Mendapatkan jurusan berdasarkan fakultas untuk dropdown
    public function getJurusanByFakultasForDropdown($fakultasId)
    {
        return $this->select('jurusan_id, nama_jurusan')
            ->where('fakultas_id', $fakultasId)
            ->orderBy('nama_jurusan', 'ASC')
            ->findAll();
    }

    /**
     * Mendapatkan detail jurusan dengan fakultas terkait
     * 
     * @param int $jurusanId ID jurusan
     * @return array Data jurusan dengan fakultas terkait
     */
    public function getJurusanDetail($jurusanId)
    {
        return $this->select('jurusan.*, fakultas.nama_fakultas, fakultas.kode_fakultas')
            ->join('fakultas', 'fakultas.fakultas_id = jurusan.fakultas_id', 'left')
            ->where('jurusan.jurusan_id', $jurusanId)
            ->first();
    }

    /**
     * Menyimpan data jurusan baru
     * 
     * @param array $data Data jurusan yang akan disimpan
     * @return bool True jika berhasil disimpan, false jika gagal
     */
    public function saveJurusan($data)
    {
        // Validasi secara manual untuk kode_jurusan unik
        $existingKode = $this->where('kode_jurusan', $data['kode_jurusan'])->first();
        if ($existingKode) {
            $this->validation = \Config\Services::validation();
            $this->validation->setError('kode_jurusan', 'Kode jurusan sudah digunakan');
            return false;
        }

        return $this->insert($data);
    }

    /**
     * Memperbarui data jurusan
     * 
     * @param int $jurusanId ID jurusan
     * @param array $data Data jurusan yang akan diperbarui
     * @return bool True jika berhasil diperbarui, false jika gagal
     */
    public function updateJurusan($jurusanId, $data)
    {
        // Pastikan jurusan_id ada dalam data untuk validasi placeholders
        $data['jurusan_id'] = $jurusanId;

        // Validasi secara manual untuk kode_jurusan unik kecuali jurusan ini
        $existingKode = $this->where('kode_jurusan', $data['kode_jurusan'])
            ->where('jurusan_id !=', $jurusanId)
            ->first();

        if ($existingKode) {
            $this->validation = \Config\Services::validation();
            $this->validation->setError('kode_jurusan', 'Kode jurusan sudah digunakan');
            return false;
        }

        return $this->update($jurusanId, $data);
    }

    /**
     * Menghapus jurusan dengan memeriksa relasi terlebih dahulu
     * 
     * @param int $jurusanId ID jurusan
     * @return bool True jika berhasil dihapus, false jika gagal
     */
    public function deleteJurusanSafe($jurusanId)
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Cek apakah jurusan memiliki relasi dengan mahasiswa
            $mahasiswaCount = $db->table('mahasiswa')->where('jurusan_id', $jurusanId)->countAllResults();

            // Cek apakah jurusan memiliki relasi dengan dosen
            $dosenCount = $db->table('dosen')->where('jurusan_id', $jurusanId)->countAllResults();

            // Cek apakah jurusan memiliki relasi dengan mata pelajaran
            $mapelCount = $db->table('mata_pelajaran')->where('jurusan_id', $jurusanId)->countAllResults();

            // Jika ada data terkait, batalkan penghapusan
            if ($mahasiswaCount > 0 || $dosenCount > 0 || $mapelCount > 0) {
                $db->transRollback();
                return false;
            }

            // Jika tidak ada relasi, hapus jurusan
            $this->delete($jurusanId);
            $db->transCommit();
            return true;
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Error saat menghapus jurusan: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Menghitung jumlah mahasiswa per jurusan
     * 
     * @return array Data jumlah mahasiswa per jurusan
     */
    public function getJurusanWithMahasiswaCount()
    {
        $builder = $this->select('jurusan.*, fakultas.nama_fakultas, COUNT(mahasiswa.mahasiswa_id) as jumlah_mahasiswa')
            ->join('fakultas', 'fakultas.fakultas_id = jurusan.fakultas_id', 'left')
            ->join('mahasiswa', 'mahasiswa.jurusan_id = jurusan.jurusan_id', 'left')
            ->groupBy('jurusan.jurusan_id')
            ->orderBy('jurusan.nama_jurusan', 'ASC');

        return $builder->findAll();
    }

    /**
     * Mendapatkan mahasiswa berdasarkan jurusan
     */
    public function getMahasiswaByJurusan($jurusanId, $limit = null, $offset = 0, $search = '')
    {
        $mahasiswaModel = new \App\Models\MahasiswaModel();
        $builder = $mahasiswaModel->select('mahasiswa.*, jurusan.nama_jurusan')
            ->join('jurusan', 'jurusan.jurusan_id = mahasiswa.jurusan_id', 'left')
            ->where('mahasiswa.jurusan_id', $jurusanId);

        // Tambahkan pencarian jika ada
        if (!empty($search)) {
            $builder->groupStart()
                ->like('mahasiswa.nim', $search)
                ->orLike('mahasiswa.nama_lengkap', $search)
                ->orLike('mahasiswa.email', $search)
                ->groupEnd();
        }

        // Hitung total untuk paginasi
        $total = $builder->countAllResults(false);

        // Terapkan limit dan offset jika ada
        if ($limit !== null) {
            $builder->limit($limit, $offset);
        }

        $mahasiswa = $builder->findAll();

        return [
            'mahasiswa' => $mahasiswa,
            'total' => $total
        ];
    }

    /**
     * Mendapatkan mata pelajaran berdasarkan jurusan
     */
    public function getMataPelajaranByJurusan($jurusanId)
    {
        $mataPelajaranModel = new \App\Models\MataPelajaranModel();
        return $mataPelajaranModel->where('jurusan_id', $jurusanId)
            ->findAll();
    }

    /**
     * Mendapatkan dosen berdasarkan jurusan
     */
    public function getDosenByJurusan($jurusanId)
    {
        $dosenModel = new \App\Models\DosenModel();
        return $dosenModel->where('jurusan_id', $jurusanId)
            ->findAll();
    }

    /**
     * Mendapatkan kelas berdasarkan jurusan
     */
    public function getKelasByJurusan($jurusanId)
    {
        $kelasModel = new \App\Models\KelasModel();
        return $kelasModel->where('jurusan_id', $jurusanId)
            ->findAll();
    }
}
