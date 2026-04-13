<?php

namespace App\Models;

use CodeIgniter\Model;

class PertemuanModel extends Model
{
    protected $table            = 'pertemuan';
    protected $primaryKey       = 'pertemuan_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'jadwal_id',
        'pertemuan_ke',
        'tanggal',
        'status_absensi',
        'waktu_mulai_absen',
        'waktu_selesai_absen'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'jadwal_id'          => 'required|integer|is_not_unique[jadwal.jadwal_id]',
        'pertemuan_ke'       => 'required|integer|less_than_equal_to[16]|greater_than[0]',
        'tanggal'            => 'required|valid_date',
        'status_absensi'     => 'required|in_list[active,inactive,closed]',
        'waktu_mulai_absen'  => 'permit_empty|valid_date',
        'waktu_selesai_absen' => 'permit_empty|valid_date',
    ];

    protected $validationMessages = [
        'jadwal_id' => [
            'required'      => 'Jadwal harus diisi',
            'integer'       => 'Jadwal harus berupa angka',
            'is_not_unique' => 'Jadwal tidak ditemukan',
        ],
        'pertemuan_ke' => [
            'required'           => 'Pertemuan ke berapa harus diisi',
            'integer'            => 'Pertemuan ke berapa harus berupa angka',
            'less_than_equal_to' => 'Pertemuan ke berapa maksimal 16',
            'greater_than'       => 'Pertemuan ke berapa minimal 1',
        ],
        'tanggal' => [
            'required'   => 'Tanggal harus diisi',
            'valid_date' => 'Format tanggal tidak valid',
        ],
        'status_absensi' => [
            'required' => 'Status absensi harus diisi',
            'in_list'  => 'Status absensi harus salah satu dari: active, inactive, closed',
        ],
        'waktu_mulai_absen' => [
            'valid_date' => 'Format waktu mulai tidak valid',
        ],
        'waktu_selesai_absen' => [
            'valid_date' => 'Format waktu selesai tidak valid',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Relationships
    public function jadwal()
    {
        return $this->belongsTo(JadwalModel::class, 'jadwal_id', 'jadwal_id');
    }

    // Mendapatkan absensi untuk pertemuan ini
    public function getAbsensi()
    {
        $absensiModel = new AbsensiModel();
        return $absensiModel->where('jadwal_id', $this->attributes['jadwal_id'])
            ->where('tanggal', $this->attributes['tanggal'])
            ->findAll();
    }

    // Aktivasi absensi
    public function activateAbsensi($pertemuan_id)
    {
        $pertemuan = $this->find($pertemuan_id);
        if ($pertemuan) {
            return $this->update($pertemuan_id, [
                'status_absensi' => 'active',
                'waktu_mulai_absen' => date('Y-m-d H:i:s')
            ]);
        }
        return false;
    }

    // Tutup absensi
    public function closeAbsensi($pertemuan_id)
    {
        $pertemuan = $this->find($pertemuan_id);
        if ($pertemuan) {
            return $this->update($pertemuan_id, [
                'status_absensi' => 'closed',
                'waktu_selesai_absen' => date('Y-m-d H:i:s')
            ]);
        }
        return false;
    }

    /**
     * Mendapatkan pertemuan berdasarkan jadwal dengan informasi lengkap
     * 
     * @param int $jadwalId ID jadwal
     * @return array Data pertemuan
     */
    public function getPertemuanByJadwal($jadwalId)
    {
        return $this->where('jadwal_id', $jadwalId)
            ->orderBy('pertemuan_ke', 'ASC')
            ->findAll();
    }

    /**
     * Mendapatkan pertemuan berdasarkan ID dengan informasi relasi
     * 
     * @param int $pertemuanId ID pertemuan
     * @return array|null Data pertemuan atau null jika tidak ditemukan
     */
    public function getPertemuanById($pertemuanId)
    {
        return $this->select('pertemuan.*, jadwal.hari, jadwal.jam_mulai, jadwal.jam_selesai, kelas.nama_kelas, mata_pelajaran.nama_mapel')
            ->join('jadwal', 'jadwal.jadwal_id = pertemuan.jadwal_id')
            ->join('kelas', 'kelas.kelas_id = jadwal.kelas_id')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = jadwal.mapel_id')
            ->where('pertemuan.pertemuan_id', $pertemuanId)
            ->first();
    }

    /**
     * Mendapatkan pertemuan berdasarkan jadwal dan nomor pertemuan
     * 
     * @param int $jadwalId ID jadwal
     * @param int $pertemuanKe Nomor pertemuan
     * @return array|null Data pertemuan atau null jika tidak ditemukan
     */
    public function getPertemuanByJadwalAndNomor($jadwalId, $pertemuanKe)
    {
        return $this->where('jadwal_id', $jadwalId)
            ->where('pertemuan_ke', $pertemuanKe)
            ->first();
    }

    /**
     * Mendapatkan pertemuan terbaru berdasarkan jadwal
     * 
     * @param int $jadwalId ID jadwal
     * @return array|null Data pertemuan terbaru atau null jika tidak ada
     */
    public function getLatestPertemuanByJadwal($jadwalId)
    {
        return $this->where('jadwal_id', $jadwalId)
            ->orderBy('pertemuan_ke', 'DESC')
            ->first();
    }

    /**
     * Membuat pertemuan baru
     * 
     * @param array $data Data pertemuan
     * @return int|bool ID pertemuan baru atau false jika gagal
     */
    public function createPertemuan($data)
    {
        // Cek apakah pertemuan sudah ada
        $existingPertemuan = $this->getPertemuanByJadwalAndNomor($data['jadwal_id'], $data['pertemuan_ke']);
        if ($existingPertemuan) {
            // Buat validation error
            $this->validation = \Config\Services::validation();
            $this->validation->setError('pertemuan_ke', 'Pertemuan ke-' . $data['pertemuan_ke'] . ' sudah ada');
            return false;
        }

        // Atur status absensi ke inactive jika tidak diset
        if (!isset($data['status_absensi'])) {
            $data['status_absensi'] = 'inactive';
        }

        return $this->insert($data);
    }

    /**
     * Update pertemuan
     * 
     * @param int $pertemuanId ID pertemuan
     * @param array $data Data pertemuan
     * @return bool True jika berhasil, false jika gagal
     */
    public function updatePertemuan($pertemuanId, $data)
    {
        // Cek apakah pertemuan ada
        $pertemuan = $this->find($pertemuanId);
        if (!$pertemuan) {
            $this->validation = \Config\Services::validation();
            $this->validation->setError('id', 'Pertemuan tidak ditemukan');
            return false;
        }

        // Cek duplikasi jika ada perubahan nomor pertemuan
        if (isset($data['pertemuan_ke']) && $data['pertemuan_ke'] != $pertemuan['pertemuan_ke']) {
            $jadwalId = $data['jadwal_id'] ?? $pertemuan['jadwal_id'];
            $existingPertemuan = $this->getPertemuanByJadwalAndNomor($jadwalId, $data['pertemuan_ke']);

            if ($existingPertemuan && $existingPertemuan['pertemuan_id'] != $pertemuanId) {
                // Buat validation error
                $this->validation = \Config\Services::validation();
                $this->validation->setError('pertemuan_ke', 'Pertemuan ke-' . $data['pertemuan_ke'] . ' sudah ada');
                return false;
            }
        }

        // Validasi status absensi jika diubah
        if (isset($data['status_absensi'])) {
            if (!in_array($data['status_absensi'], ['active', 'inactive', 'closed'])) {
                $this->validation = \Config\Services::validation();
                $this->validation->setError('status_absensi', 'Status absensi tidak valid');
                return false;
            }

            // Jika status diubah menjadi active, set waktu mulai absen
            if ($data['status_absensi'] == 'active' && $pertemuan['status_absensi'] != 'active') {
                $data['waktu_mulai_absen'] = date('Y-m-d H:i:s');
            }

            // Jika status diubah menjadi closed, set waktu selesai absen
            if ($data['status_absensi'] == 'closed' && $pertemuan['status_absensi'] != 'closed') {
                $data['waktu_selesai_absen'] = date('Y-m-d H:i:s');
            }
        }

        return $this->update($pertemuanId, $data);
    }

    /**
     * Hapus pertemuan dengan validasi
     * 
     * @param int $pertemuanId ID pertemuan
     * @return bool True jika berhasil, false jika gagal
     */
    public function deletePertemuanSafe($pertemuanId)
    {
        // Cek apakah pertemuan ada
        $pertemuan = $this->find($pertemuanId);
        if (!$pertemuan) {
            return false;
        }

        // Cek apakah ada absensi
        $db = \Config\Database::connect();
        $absensiCount = $db->table('absensi')
            ->where('pertemuan_id', $pertemuanId)
            ->countAllResults();

        if ($absensiCount > 0) {
            // Jika sudah ada absensi, tidak boleh dihapus
            $this->validation = \Config\Services::validation();
            $this->validation->setError('pertemuan_id', 'Pertemuan ini sudah memiliki data absensi, tidak dapat dihapus');
            return false;
        }

        return $this->delete($pertemuanId);
    }

    /**
     * Mendapatkan pertemuan hari ini berdasarkan dosen
     * 
     * @param int $dosenId ID dosen
     * @return array Data pertemuan hari ini
     */
    public function getPertemuanHariIniByDosen($dosenId)
    {
        $today = date('Y-m-d');

        return $this->select('pertemuan.*, jadwal.hari, jadwal.jam_mulai, jadwal.jam_selesai, kelas.nama_kelas, mata_pelajaran.nama_mapel, ruangan.nama_ruangan')
            ->join('jadwal', 'jadwal.jadwal_id = pertemuan.jadwal_id')
            ->join('kelas', 'kelas.kelas_id = jadwal.kelas_id')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = jadwal.mapel_id')
            ->join('ruangan', 'ruangan.ruangan_id = jadwal.ruangan_id')
            ->where('jadwal.dosen_id', $dosenId)
            ->where('pertemuan.tanggal', $today)
            ->findAll();
    }

    /**
     * Mendapatkan pertemuan hari ini berdasarkan mahasiswa
     * 
     * @param int $mahasiswaId ID mahasiswa
     * @return array Data pertemuan hari ini
     */
    public function getPertemuanHariIniByMahasiswa($mahasiswaId)
    {
        $today = date('Y-m-d');

        $db = \Config\Database::connect();
        $builder = $db->table('mahasiswa_kelas');
        $builder->select('pertemuan.*, jadwal.hari, jadwal.jam_mulai, jadwal.jam_selesai, kelas.nama_kelas, 
                         mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel, ruangan.nama_ruangan, 
                         dosen.nama_lengkap as nama_dosen, dosen.gelar_depan, dosen.gelar_belakang');

        // Flow: mahasiswa_kelas -> jadwal -> pertemuan
        $builder->join('jadwal', 'jadwal.jadwal_id = mahasiswa_kelas.jadwal_id');
        $builder->join('pertemuan', 'pertemuan.jadwal_id = jadwal.jadwal_id');

        // Join tabel lainnya
        $builder->join('kelas', 'kelas.kelas_id = jadwal.kelas_id');
        $builder->join('mata_pelajaran', 'mata_pelajaran.mapel_id = jadwal.mapel_id');
        $builder->join('ruangan', 'ruangan.ruangan_id = jadwal.ruangan_id');
        $builder->join('dosen', 'dosen.dosen_id = jadwal.dosen_id');

        // Filter
        $builder->where('mahasiswa_kelas.mahasiswa_id', $mahasiswaId);
        $builder->where('pertemuan.tanggal', $today);
        $builder->orderBy('jadwal.jam_mulai', 'ASC');

        return $builder->get()->getResultArray();
    }

    /**
     * Mendapatkan riwayat pertemuan berdasarkan mahasiswa
     * 
     * @param int $mahasiswaId ID mahasiswa
     * @param int $limit Batas jumlah data
     * @param int $offset Offset data
     * @return array Data riwayat pertemuan
     */
    public function getRiwayatPertemuanByMahasiswa($mahasiswaId, $limit = 10, $offset = 0)
    {
        $today = date('Y-m-d');

        return $this->select('pertemuan.*, jadwal.hari, jadwal.jam_mulai, jadwal.jam_selesai, kelas.nama_kelas, 
                             mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel, ruangan.nama_ruangan, 
                             dosen.nama_lengkap as nama_dosen, dosen.gelar_depan, dosen.gelar_belakang')
            ->join('jadwal', 'jadwal.jadwal_id = pertemuan.jadwal_id')
            ->join('kelas', 'kelas.kelas_id = jadwal.kelas_id')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = jadwal.mapel_id')
            ->join('ruangan', 'ruangan.ruangan_id = jadwal.ruangan_id')
            ->join('dosen', 'dosen.dosen_id = jadwal.dosen_id')
            ->join('mahasiswa_kelas', 'mahasiswa_kelas.kelas_id = kelas.kelas_id')
            ->where('mahasiswa_kelas.mahasiswa_id', $mahasiswaId)
            ->where('pertemuan.tanggal <', $today)
            ->orderBy('pertemuan.tanggal', 'DESC')
            ->orderBy('jadwal.jam_mulai', 'ASC')
            ->limit($limit, $offset)
            ->findAll();
    }
}
