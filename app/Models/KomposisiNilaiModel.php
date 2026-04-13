<?php

namespace App\Models;

use CodeIgniter\Model;

class KomposisiNilaiModel extends Model
{
    protected $table            = 'komposisi_nilai';
    protected $primaryKey       = 'komposisi_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'mapel_id',
        'nilai_kehadiran',
        'nilai_tugas',
        'nilai_uts',
        'nilai_uas'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'mapel_id'        => 'required|integer|is_not_unique[mata_pelajaran.mapel_id]',
        'nilai_kehadiran' => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[100]',
        'nilai_tugas'     => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[100]',
        'nilai_uts'       => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[100]',
        'nilai_uas'       => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[100]',
    ];

    protected $validationMessages = [
        'mapel_id' => [
            'required'      => 'ID mata pelajaran harus diisi',
            'integer'       => 'ID mata pelajaran harus berupa angka',
            'is_not_unique' => 'Mata pelajaran tidak ditemukan',
        ],
        'nilai_kehadiran' => [
            'required'             => 'Nilai kehadiran harus diisi',
            'integer'              => 'Nilai kehadiran harus berupa angka',
            'greater_than_equal_to' => 'Nilai kehadiran tidak boleh negatif',
            'less_than_equal_to'   => 'Nilai kehadiran maksimal 100',
        ],
        'nilai_tugas' => [
            'required'             => 'Nilai tugas harus diisi',
            'integer'              => 'Nilai tugas harus berupa angka',
            'greater_than_equal_to' => 'Nilai tugas tidak boleh negatif',
            'less_than_equal_to'   => 'Nilai tugas maksimal 100',
        ],
        'nilai_uts' => [
            'required'             => 'Nilai UTS harus diisi',
            'integer'              => 'Nilai UTS harus berupa angka',
            'greater_than_equal_to' => 'Nilai UTS tidak boleh negatif',
            'less_than_equal_to'   => 'Nilai UTS maksimal 100',
        ],
        'nilai_uas' => [
            'required'             => 'Nilai UAS harus diisi',
            'integer'              => 'Nilai UAS harus berupa angka',
            'greater_than_equal_to' => 'Nilai UAS tidak boleh negatif',
            'less_than_equal_to'   => 'Nilai UAS maksimal 100',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Relationships
    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaranModel::class, 'mapel_id', 'mapel_id');
    }

    /**
     * Mendapatkan komposisi nilai berdasarkan ID mata pelajaran
     *
     * @param int $mapelId ID mata pelajaran
     * @return array|null Komposisi nilai atau null jika tidak ditemukan
     */
    public function getKomposisiNilaiByMapelId($mapelId)
    {
        return $this->where('mapel_id', $mapelId)->first();
    }

    /**
     * Mendapatkan semua komposisi nilai dengan info mata pelajaran
     *
     * @return array Daftar komposisi nilai
     */
    public function getAllKomposisiNilaiWithMapel()
    {
        return $this->select('komposisi_nilai.*, mata_pelajaran.kode_mapel, mata_pelajaran.nama_mapel')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = komposisi_nilai.mapel_id')
            ->findAll();
    }

    /**
     * Mendapatkan komposisi nilai berdasarkan ID
     *
     * @param int $komposisiId ID komposisi nilai
     * @return array|null Komposisi nilai atau null jika tidak ditemukan
     */
    public function getKomposisiNilaiById($komposisiId)
    {
        return $this->select('komposisi_nilai.*, mata_pelajaran.kode_mapel, mata_pelajaran.nama_mapel')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = komposisi_nilai.mapel_id')
            ->where('komposisi_id', $komposisiId)
            ->first();
    }

    /**
     * Validasi total persentase komposisi nilai
     * Memastikan total persentase adalah 100%
     *
     * @param array $data Data komposisi nilai
     * @return bool True jika valid, false jika tidak
     */
    private function validateTotalPersentase($data)
    {
        $total = (int)$data['nilai_kehadiran'] +
            (int)$data['nilai_tugas'] +
            (int)$data['nilai_uts'] +
            (int)$data['nilai_uas'];

        if ($total !== 100) {
            $this->validation->setError('total_persentase', 'Total persentase harus 100%. Total saat ini: ' . $total . '%');
            return false;
        }

        return true;
    }

    /**
     * Menyimpan komposisi nilai dengan validasi total persentase
     *
     * @param array $data Data komposisi nilai
     * @return bool True jika berhasil disimpan, false jika gagal
     */
    public function saveKomposisiNilai($data)
    {
        // Validasi total persentase
        if (!$this->validateTotalPersentase($data)) {
            return false;
        }

        // Cek apakah sudah ada komposisi nilai untuk mata pelajaran ini
        $existing = $this->where('mapel_id', $data['mapel_id'])->first();

        if ($existing) {
            // Update komposisi nilai yang sudah ada
            return $this->update($existing['komposisi_id'], $data);
        } else {
            // Simpan komposisi nilai baru
            return $this->save($data);
        }
    }

    /**
     * Memperbarui komposisi nilai
     *
     * @param int $komposisiId ID komposisi nilai
     * @param array $data Data komposisi nilai
     * @return bool True jika berhasil diperbarui, false jika gagal
     */
    public function updateKomposisiNilai($komposisiId, $data)
    {
        // Tambahkan ID untuk validasi
        $data['komposisi_id'] = $komposisiId;

        // Validasi total persentase
        if (!$this->validateTotalPersentase($data)) {
            return false;
        }

        return $this->update($komposisiId, $data);
    }

    /**
     * Menghapus komposisi nilai
     *
     * @param int $komposisiId ID komposisi nilai
     * @return bool True jika berhasil dihapus, false jika gagal
     */
    public function deleteKomposisiNilai($komposisiId)
    {
        return $this->delete($komposisiId);
    }
}
