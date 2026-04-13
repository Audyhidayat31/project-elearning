<?php

namespace App\Models;

use CodeIgniter\Model;

class KelasMataPelajaranModel extends Model
{
    protected $table            = 'kelas_mata_pelajaran';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'kelas_id',
        'mapel_id'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = '';  // Tidak ada kolom updated_at di tabel ini

    // Validation
    protected $validationRules = [
        'kelas_id' => 'required|integer|is_not_unique[kelas.kelas_id]',
        'mapel_id' => 'required|integer|is_not_unique[mata_pelajaran.mapel_id]',
    ];

    protected $validationMessages = [
        'kelas_id' => [
            'required'      => 'ID kelas harus diisi',
            'integer'       => 'ID kelas harus berupa angka',
            'is_not_unique' => 'Kelas tidak ditemukan',
        ],
        'mapel_id' => [
            'required'      => 'ID mata pelajaran harus diisi',
            'integer'       => 'ID mata pelajaran harus berupa angka',
            'is_not_unique' => 'Mata pelajaran tidak ditemukan',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Relationships
    public function kelas()
    {
        return $this->belongsTo(KelasModel::class, 'kelas_id', 'kelas_id');
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaranModel::class, 'mapel_id', 'mapel_id');
    }

    /**
     * Mendapatkan semua mata pelajaran yang terkait dengan kelas
     *
     * @param int $kelasId ID kelas
     * @return array
     */
    public function getMataPelajaranByKelas($kelasId)
    {
        $builder = $this->db->table($this->table);
        $builder->select('mata_pelajaran.*');
        $builder->join('mata_pelajaran', 'mata_pelajaran.mapel_id = kelas_mata_pelajaran.mapel_id');
        $builder->where('kelas_mata_pelajaran.kelas_id', $kelasId);

        return $builder->get()->getResultArray();
    }

    /**
     * Mendapatkan semua kelas yang terkait dengan mata pelajaran
     *
     * @param int $mapelId ID mata pelajaran
     * @return array
     */
    public function getKelasByMataPelajaran($mapelId)
    {
        $builder = $this->db->table($this->table);
        $builder->select('kelas.*, jurusan.nama_jurusan, semester.nama_semester, semester.tahun_ajaran');
        $builder->join('kelas', 'kelas.kelas_id = kelas_mata_pelajaran.kelas_id');
        $builder->join('jurusan', 'jurusan.jurusan_id = kelas.jurusan_id');
        $builder->join('semester', 'semester.semester_id = kelas.semester_id');
        $builder->where('kelas_mata_pelajaran.mapel_id', $mapelId);

        return $builder->get()->getResultArray();
    }

    /**
     * Mendapatkan detail kelas mata pelajaran dengan informasi lengkap
     * 
     * @param int $kelasId ID kelas
     * @param int $mapelId ID mata pelajaran
     * @return array|null Data kelas mata pelajaran atau null jika tidak ditemukan
     */
    public function getKelasMataPelajaranDetail($kelasId, $mapelId)
    {
        return $this->select('kelas_mata_pelajaran.*, kelas.nama_kelas, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel')
            ->join('kelas', 'kelas.kelas_id = kelas_mata_pelajaran.kelas_id')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = kelas_mata_pelajaran.mapel_id')
            ->where('kelas_mata_pelajaran.kelas_id', $kelasId)
            ->where('kelas_mata_pelajaran.mapel_id', $mapelId)
            ->first();
    }

    /**
     * Cek apakah mata pelajaran sudah diassign ke kelas
     * 
     * @param int $kelasId ID kelas
     * @param int $mapelId ID mata pelajaran
     * @return bool True jika sudah diassign, false jika belum
     */
    public function isMataPelajaranAssignedToKelas($kelasId, $mapelId)
    {
        return $this->where('kelas_id', $kelasId)
            ->where('mapel_id', $mapelId)
            ->countAllResults() > 0;
    }

    /**
     * Batch insert mata pelajaran ke kelas
     * 
     * @param array $data Array of kelas_id dan mapel_id
     * @return int|bool Jumlah baris yang berhasil dimasukkan atau false jika gagal
     */
    public function batchInsert($data)
    {
        try {
            // Cek dulu apakah ada data yang duplikat
            $success = 0;
            foreach ($data as $item) {
                if (!$this->isMataPelajaranAssignedToKelas($item['kelas_id'], $item['mapel_id'])) {
                    $this->insert($item);
                    $success++;
                }
            }
            return $success;
        } catch (\Exception $e) {
            log_message('error', 'Error saat batch insert mata pelajaran ke kelas: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Assign mata pelajaran ke kelas (jika belum diassign)
     * 
     * @param int $kelasId ID kelas
     * @param int $mapelId ID mata pelajaran
     * @return int|bool ID record baru, true jika sudah ada, atau false jika gagal
     */
    public function assignMataPelajaranToKelas($kelasId, $mapelId)
    {
        // Cek dulu apakah sudah diassign
        if ($this->isMataPelajaranAssignedToKelas($kelasId, $mapelId)) {
            return true;
        }

        // Jika belum, insert data baru
        return $this->insert([
            'kelas_id' => $kelasId,
            'mapel_id' => $mapelId
        ]);
    }

    /**
     * Unassign mata pelajaran dari kelas
     * 
     * @param int $kelasId ID kelas
     * @param int $mapelId ID mata pelajaran
     * @return bool True jika berhasil, false jika gagal
     */
    public function unassignMataPelajaranFromKelas($kelasId, $mapelId)
    {
        return $this->where('kelas_id', $kelasId)
            ->where('mapel_id', $mapelId)
            ->delete();
    }

    /**
     * Mendapatkan semua mata pelajaran yang bisa ditambahkan ke kelas
     * (mata pelajaran yang belum diassign ke kelas)
     * 
     * @param int $kelasId ID kelas
     * @param int $jurusanId ID jurusan kelas
     * @return array Data mata pelajaran yang bisa ditambahkan
     */
    public function getAvailableMataPelajaranForKelas($kelasId, $jurusanId)
    {
        // Ambil mata pelajaran yang sudah diassign ke kelas
        $assignedMapel = $this->select('mapel_id')
            ->where('kelas_id', $kelasId)
            ->findAll();

        $assignedIds = array_map(function ($item) {
            return $item['mapel_id'];
        }, $assignedMapel);

        // Query mata pelajaran yang sesuai jurusan dan belum diassign
        $builder = $this->db->table('mata_pelajaran');
        $builder->select('mapel_id, kode_mapel, nama_mapel');

        // Filter berdasarkan jurusan
        $builder->where('jurusan_id', $jurusanId);

        // Exclude mata pelajaran yang sudah diassign
        if (!empty($assignedIds)) {
            $builder->whereNotIn('mapel_id', $assignedIds);
        }

        $builder->orderBy('nama_mapel', 'ASC');

        return $builder->get()->getResultArray();
    }
}
