<?php

namespace App\Models;

use CodeIgniter\Model;

class MateriModel extends Model
{
    protected $table            = 'materi';
    protected $primaryKey       = 'materi_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'mapel_id',
        'dosen_id',
        'judul',
        'deskripsi',
        'pertemuan_ke',
        'file_path',
        'tanggal_upload'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'mapel_id'      => 'required|integer|is_not_unique[mata_pelajaran.mapel_id]',
        'dosen_id'       => 'required|integer|is_not_unique[dosen.dosen_id]',
        'judul'         => 'required|min_length[3]|max_length[255]',
        'deskripsi'     => 'permit_empty',
        'pertemuan_ke'  => 'required|integer|less_than_equal_to[16]|greater_than[0]',
        'file_path'     => 'required|max_length[255]',
        'tanggal_upload' => 'required|valid_date',
    ];

    protected $validationMessages = [
        'mapel_id' => [
            'required'      => 'Mata pelajaran harus diisi',
            'integer'       => 'Mata pelajaran harus berupa angka',
            'is_not_unique' => 'Mata pelajaran tidak ditemukan',
        ],
        'dosen_id' => [
            'required'      => 'Dosen harus diisi',
            'integer'       => 'Dosen harus berupa angka',
            'is_not_unique' => 'Dosen tidak ditemukan',
        ],
        'judul' => [
            'required'   => 'Judul harus diisi',
            'min_length' => 'Judul minimal 3 karakter',
            'max_length' => 'Judul maksimal 255 karakter',
        ],
        'pertemuan_ke' => [
            'required'           => 'Pertemuan ke berapa harus diisi',
            'integer'            => 'Pertemuan ke berapa harus berupa angka',
            'less_than_equal_to' => 'Pertemuan ke berapa maksimal 16',
            'greater_than'       => 'Pertemuan ke berapa minimal 1',
        ],
        'file_path' => [
            'required'   => 'Path file harus diisi',
            'max_length' => 'Path file maksimal 255 karakter',
        ],
        'tanggal_upload' => [
            'required'   => 'Tanggal upload harus diisi',
            'valid_date' => 'Format tanggal tidak valid',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Relationships
    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaranModel::class, 'mapel_id', 'mapel_id');
    }

    public function dosen()
    {
        return $this->belongsTo(DosenModel::class, 'dosen_id', 'dosen_id');
    }

    /**
     * Mendapatkan materi berdasarkan ID dengan informasi relasi
     * 
     * @param int $materiId ID materi
     * @return array|null Data materi atau null jika tidak ditemukan
     */
    public function getMateriById($materiId)
    {
        return $this->select('materi.*, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel, dosen.nama_lengkap as nama_dosen, dosen.gelar_depan, dosen.gelar_belakang')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = materi.mapel_id')
            ->join('dosen', 'dosen.dosen_id = materi.dosen_id')
            ->where('materi.materi_id', $materiId)
            ->first();
    }

    /**
     * Mendapatkan materi berdasarkan mata pelajaran
     * 
     * @param int $mapelId ID mata pelajaran
     * @return array Data materi
     */
    public function getMateriByMataPelajaran($mapelId)
    {
        return $this->select('materi.*, dosen.nama_lengkap as nama_dosen')
            ->join('dosen', 'dosen.dosen_id = materi.dosen_id')
            ->where('materi.mapel_id', $mapelId)
            ->orderBy('materi.pertemuan_ke', 'ASC')
            ->orderBy('materi.tanggal_upload', 'DESC')
            ->findAll();
    }

    /**
     * Mendapatkan materi berdasarkan dosen
     * 
     * @param int $dosenId ID dosen
     * @return array Data materi
     */
    public function getMateriByDosen($dosenId)
    {
        return $this->select('materi.*, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = materi.mapel_id')
            ->where('materi.dosen_id', $dosenId)
            ->orderBy('materi.tanggal_upload', 'DESC')
            ->findAll();
    }

    /**
     * Mendapatkan materi berdasarkan mata pelajaran dan pertemuan
     * 
     * @param int $mapelId ID mata pelajaran
     * @param int $pertemuanKe Nomor pertemuan
     * @return array|null Data materi atau null jika tidak ditemukan
     */
    public function getMateriByMataPelajaranAndPertemuan($mapelId, $pertemuanKe)
    {
        return $this->select('materi.*')
            ->where('materi.mapel_id', $mapelId)
            ->where('materi.pertemuan_ke', $pertemuanKe)
            ->first();
    }

    /**
     * Insert materi baru dengan validasi
     * 
     * @param array $data Data materi
     * @return int|bool ID materi baru atau false jika gagal
     */
    public function insertMateri($data)
    {
        // Pastikan tanggal upload diset
        if (!isset($data['tanggal_upload'])) {
            $data['tanggal_upload'] = date('Y-m-d');
        }

        // Validasi manual: cek duplikasi materi pada pertemuan yang sama
        $existingMateri = $this->getMateriByMataPelajaranAndPertemuan($data['mapel_id'], $data['pertemuan_ke']);
        if ($existingMateri) {
            // Jika ingin mengganti materi yang ada, gunakan updateMateri
            // Buat validation error untuk menghindari duplikasi
            $this->validation = \Config\Services::validation();
            $this->validation->setError('pertemuan_ke', 'Materi untuk pertemuan ini sudah ada');
            return false;
        }

        return $this->insert($data);
    }

    /**
     * Update materi dengan validasi
     * 
     * @param int $materiId ID materi
     * @param array $data Data materi
     * @return bool True jika berhasil, false jika gagal
     */
    public function updateMateri($materiId, $data)
    {
        // Ambil data materi saat ini
        $currentMateri = $this->find($materiId);
        if (!$currentMateri) {
            return false;
        }

        // Jika ada perubahan pertemuan, cek duplikasi
        if (isset($data['pertemuan_ke']) && $data['pertemuan_ke'] != $currentMateri['pertemuan_ke']) {
            // Cek hanya jika pertemuan berubah
            $mapelId = $data['mapel_id'] ?? $currentMateri['mapel_id'];
            $existingMateri = $this->getMateriByMataPelajaranAndPertemuan($mapelId, $data['pertemuan_ke']);

            if ($existingMateri && $existingMateri['materi_id'] != $materiId) {
                $this->validation = \Config\Services::validation();
                $this->validation->setError('pertemuan_ke', 'Materi untuk pertemuan ini sudah ada');
                return false;
            }
        }

        return $this->update($materiId, $data);
    }

    /**
     * Hapus materi dengan validasi keamanan
     * 
     * @param int $materiId ID materi
     * @param int $dosenId ID dosen (untuk validasi kepemilikan)
     * @return bool True jika berhasil, false jika gagal
     */
    public function deleteMateriSafe($materiId, $dosenId)
    {
        // Cek kepemilikan
        $materi = $this->find($materiId);
        if (!$materi || $materi['dosen_id'] != $dosenId) {
            return false;
        }

        // Hapus file jika ada
        if (!empty($materi['file_path'])) {
            $filePath = FCPATH . $materi['file_path'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        return $this->delete($materiId);
    }

    /**
     * Mendapatkan semua materi untuk mahasiswa tertentu berdasarkan kelas yang diikuti
     * 
     * @param int $mahasiswaId ID mahasiswa
     * @param string|null $kodeMapel Kode mata pelajaran untuk filter (opsional)
     * @param string|null $search Parameter pencarian (opsional)
     * @return array Data materi
     */
    public function getMateriForMahasiswa($mahasiswaId, $kodeMapel = null, $search = null)
    {
        $db = \Config\Database::connect();

        // Query untuk mendapatkan materi berdasarkan kelas mahasiswa
        $builder = $db->table('materi m')
            ->select('m.materi_id, m.judul, m.deskripsi, m.pertemuan_ke, m.file_path, m.tanggal_upload, 
                     mp.nama_mapel, mp.kode_mapel, 
                     d.nama_lengkap as nama_dosen, d.gelar_depan, d.gelar_belakang')
            ->join('mata_pelajaran mp', 'mp.mapel_id = m.mapel_id')
            ->join('dosen d', 'd.dosen_id = m.dosen_id')
            ->join('jadwal j', 'j.mapel_id = mp.mapel_id')
            ->join('kelas k', 'k.kelas_id = j.kelas_id')
            ->join('mahasiswa_kelas mk', 'mk.kelas_id = k.kelas_id')
            ->where('mk.mahasiswa_id', $mahasiswaId);

        // Filter berdasarkan kode mata pelajaran jika ada
        if (!empty($kodeMapel)) {
            $builder->where('mp.kode_mapel', $kodeMapel);
        }

        // Filter berdasarkan kata kunci pencarian jika ada
        if (!empty($search)) {
            $builder->groupStart()
                ->like('m.judul', $search)
                ->orLike('m.deskripsi', $search)
                ->orLike('mp.nama_mapel', $search)
                ->groupEnd();
        }

        // Urutkan berdasarkan tanggal upload terbaru dan pertemuan
        $builder->orderBy('m.tanggal_upload', 'DESC')
            ->orderBy('m.pertemuan_ke', 'ASC');

        // Group by untuk menghindari duplikasi
        $builder->groupBy('m.materi_id');

        $materi = $builder->get()->getResultArray();

        // Format nama dosen dan tambahkan informasi tambahan
        foreach ($materi as &$item) {
            $namaDosen = $item['gelar_depan'] ? $item['gelar_depan'] . ' ' : '';
            $namaDosen .= $item['nama_dosen'];
            $namaDosen .= $item['gelar_belakang'] ? ', ' . $item['gelar_belakang'] : '';

            $item['dosen_lengkap'] = $namaDosen;
            $item['pertemuan'] = 'Pertemuan ' . $item['pertemuan_ke'];
            $item['upload_date'] = date('d M Y', strtotime($item['tanggal_upload']));

            // Tentukan tipe file berdasarkan ekstensi
            $fileInfo = pathinfo($item['file_path']);
            $fileExtension = strtolower($fileInfo['extension'] ?? '');

            $item['file_type'] = 'DOKUMEN';
            if ($fileExtension == 'pdf') {
                $item['file_type'] = 'PDF';
            } elseif (in_array($fileExtension, ['ppt', 'pptx'])) {
                $item['file_type'] = 'SLIDES';
            }
        }

        return $materi;
    }

    /**
     * Memeriksa apakah mahasiswa memiliki akses ke materi tertentu
     * 
     * @param int $mahasiswaId ID mahasiswa
     * @param int $materiId ID materi
     * @return bool True jika memiliki akses, false jika tidak
     */
    public function checkMahasiswaHasAccessToMateri($mahasiswaId, $materiId)
    {
        $db = \Config\Database::connect();

        // Cek apakah mahasiswa memiliki akses ke mata pelajaran dari materi ini
        $result = $db->table('materi m')
            ->select('1')
            ->join('mata_pelajaran mp', 'mp.mapel_id = m.mapel_id')
            ->join('jadwal j', 'j.mapel_id = mp.mapel_id')
            ->join('kelas k', 'k.kelas_id = j.kelas_id')
            ->join('mahasiswa_kelas mk', 'mk.kelas_id = k.kelas_id')
            ->where('m.materi_id', $materiId)
            ->where('mk.mahasiswa_id', $mahasiswaId)
            ->limit(1)
            ->get()
            ->getRowArray();

        return !empty($result);
    }

    /**
     * Mendapatkan detail materi untuk mahasiswa
     * 
     * @param int $materiId ID materi
     * @return array|null Detail materi atau null jika tidak ditemukan
     */
    public function getMateriDetailForMahasiswa($materiId)
    {
        $db = \Config\Database::connect();

        // Query untuk mendapatkan detail materi
        $material = $db->table('materi m')
            ->select('m.*, mp.nama_mapel, mp.kode_mapel, 
                     d.nama_lengkap as nama_dosen, d.gelar_depan, d.gelar_belakang')
            ->join('mata_pelajaran mp', 'mp.mapel_id = m.mapel_id')
            ->join('dosen d', 'd.dosen_id = m.dosen_id')
            ->where('m.materi_id', $materiId)
            ->get()
            ->getRowArray();

        // Tambahkan informasi ukuran file jika file ada
        if ($material && !empty($material['file_path'])) {
            $filePath = FCPATH . $material['file_path'];
            if (file_exists($filePath)) {
                $fileSize = filesize($filePath);
                // Format ukuran file ke MB
                $material['file_size'] = round($fileSize / 1048576, 2) . ' MB';
            }
        }

        return $material;
    }
}
