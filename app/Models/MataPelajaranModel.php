<?php

namespace App\Models;

use CodeIgniter\Model;

class MataPelajaranModel extends Model
{
    protected $table            = 'mata_pelajaran';
    protected $primaryKey       = 'mapel_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'kode_mapel',
        'nama_mapel',
        'deskripsi',
        'sks',
        'jurusan_id',
        'semester_id'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'kode_mapel' => 'required|alpha_numeric|min_length[3]|max_length[20]',
        'nama_mapel' => 'required|min_length[3]|max_length[255]',
        'deskripsi'  => 'permit_empty',
        'sks'        => 'required|integer|greater_than[0]',
        'jurusan_id' => 'permit_empty|integer|is_not_unique[jurusan.jurusan_id]',
        'semester_id' => 'permit_empty|integer|is_not_unique[semester.semester_id]',
    ];

    protected $validationMessages = [
        'kode_mapel' => [
            'required'      => 'Kode mata pelajaran harus diisi',
            'alpha_numeric' => 'Kode mata pelajaran hanya boleh berisi huruf dan angka',
            'min_length'    => 'Kode mata pelajaran minimal 3 karakter',
            'max_length'    => 'Kode mata pelajaran maksimal 20 karakter',
        ],
        'nama_mapel' => [
            'required'   => 'Nama mata pelajaran harus diisi',
            'min_length' => 'Nama mata pelajaran minimal 3 karakter',
            'max_length' => 'Nama mata pelajaran maksimal 255 karakter',
        ],
        'sks' => [
            'required'     => 'SKS harus diisi',
            'integer'      => 'SKS harus berupa angka',
            'greater_than' => 'SKS harus lebih dari 0',
        ],
        'jurusan_id' => [
            'integer'      => 'Jurusan harus berupa angka',
            'is_not_unique' => 'Jurusan tidak ditemukan',
        ],
        'semester_id' => [
            'integer'      => 'Semester harus berupa angka',
            'is_not_unique' => 'Semester tidak ditemukan',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Relationships
    public function jadwal()
    {
        return $this->hasMany(JadwalModel::class, 'mapel_id', 'mapel_id');
    }

    public function assignment()
    {
        return $this->hasMany(AssignmentModel::class, 'mapel_id', 'mapel_id');
    }

    public function kelas()
    {
        return $this->belongsToMany(
            KelasModel::class,
            'kelas_mata_pelajaran',
            'mapel_id',
            'kelas_id'
        );
    }

    public function komposisiNilai()
    {
        return $this->hasOne(KomposisiNilaiModel::class, 'mapel_id', 'mapel_id');
    }

    public function jurusan()
    {
        return $this->belongsTo(JurusanModel::class, 'jurusan_id', 'jurusan_id');
    }

    public function semester()
    {
        return $this->belongsTo(SemesterModel::class, 'semester_id', 'semester_id');
    }

    /**
     * Mendapatkan mata pelajaran berdasarkan jurusan dan semester
     *
     * @param int $jurusanId ID jurusan
     * @param int $semesterId ID semester
     * @return array
     */
    public function getByJurusanSemester($jurusanId, $semesterId)
    {
        return $this->where('jurusan_id', $jurusanId)
            ->where('semester_id', $semesterId)
            ->findAll();
    }

    /**
     * Menambahkan mata pelajaran ke kelas
     *
     * @param int $mapelId ID mata pelajaran
     * @param int $kelasId ID kelas
     * @return bool
     */
    public function addToKelas($mapelId, $kelasId)
    {
        $kelasMataPelajaranModel = new KelasMataPelajaranModel();

        // Cek apakah relasi sudah ada
        $exists = $kelasMataPelajaranModel->where('mapel_id', $mapelId)
            ->where('kelas_id', $kelasId)
            ->countAllResults() > 0;

        if (!$exists) {
            return $kelasMataPelajaranModel->insert([
                'mapel_id' => $mapelId,
                'kelas_id' => $kelasId
            ]);
        }

        return false; // Relasi sudah ada
    }

    /**
     * Mendapatkan mata pelajaran berdasarkan ID
     *
     * @param int $mapelId ID mata pelajaran
     * @return array|null
     */
    public function getMataPelajaranById($mapelId)
    {
        return $this->find($mapelId);
    }

    /**
     * Mendapatkan mata pelajaran dengan relasi kelas
     *
     * @param int $mapelId ID mata pelajaran
     * @return array
     */
    public function getMataPelajaranWithRelations($mapelId)
    {
        $mapel = $this->find($mapelId);

        if (!$mapel) {
            return null;
        }

        // Mendapatkan data jurusan dan semester
        if (!empty($mapel['jurusan_id'])) {
            $jurusanModel = new \App\Models\JurusanModel();
            $mapel['jurusan'] = $jurusanModel->find($mapel['jurusan_id']);
        }

        if (!empty($mapel['semester_id'])) {
            $semesterModel = new \App\Models\SemesterModel();
            $mapel['semester'] = $semesterModel->find($mapel['semester_id']);
        }

        // Mendapatkan kelas yang terkait dengan mata pelajaran
        $kelasMataPelajaranModel = new \App\Models\KelasMataPelajaranModel();
        $kelasIds = $kelasMataPelajaranModel->select('kelas_id')
            ->where('mapel_id', $mapelId)
            ->findAll();

        $kelasModel = new \App\Models\KelasModel();
        $kelas = [];

        foreach ($kelasIds as $item) {
            // Hanya ambil data kelas tanpa join ke jurusan dan semester
            $kelasData = $kelasModel->find($item['kelas_id']);

            if ($kelasData) {
                $kelas[] = $kelasData;
            }
        }

        $mapel['kelas'] = $kelas;

        return $mapel;
    }

    /**
     * Menyimpan mata pelajaran baru dengan validasi yang benar
     *
     * @param array $data Data mata pelajaran yang akan disimpan
     * @return bool True jika berhasil disimpan, false jika gagal
     */
    public function saveMataPelajaran($data)
    {
        // Validasi manual untuk kode_mapel unik
        $existingKode = $this->where('kode_mapel', $data['kode_mapel'])->first();
        if ($existingKode) {
            $this->validation = \Config\Services::validation();
            $this->validation->setError('kode_mapel', 'Kode mata pelajaran sudah digunakan');
            return false;
        }

        try {
            // Simpan data mata pelajaran
            return $this->insert($data);
        } catch (\Exception $e) {
            log_message('error', 'Error saat menyimpan mata pelajaran: ' . $e->getMessage());

            // Set error validation
            $this->validation = \Config\Services::validation();
            $this->validation->setError('database', $e->getMessage());
            return false;
        }
    }

    /**
     * Memperbarui data mata pelajaran dengan validasi yang benar
     *
     * @param int $mapelId ID mata pelajaran
     * @param array $data Data mata pelajaran yang akan diperbarui
     * @return bool True jika berhasil diperbarui, false jika gagal
     */
    public function updateMataPelajaran($mapelId, $data)
    {
        // Pastikan mapel_id ada dalam data untuk placeholder validasi
        if (!isset($data['mapel_id'])) {
            $data['mapel_id'] = $mapelId;
        }

        log_message('debug', 'Data yang akan diupdate di model: ' . json_encode($data));

        try {
            // Validasi manual untuk kode_mapel (unique)
            $builder = $this->db->table($this->table);
            $checkDuplicate = $builder->where('kode_mapel', $data['kode_mapel'])
                ->where('mapel_id !=', $mapelId)
                ->get()
                ->getNumRows();

            if ($checkDuplicate > 0) {
                // Kode mapel sudah digunakan oleh record lain
                $this->validation = \Config\Services::validation();
                $this->validation->setError('kode_mapel', 'Kode mata pelajaran sudah digunakan');
                return false;
            }

            // Jika tidak ada duplikasi, lanjutkan dengan update
            return $this->update($mapelId, $data);
        } catch (\Exception $e) {
            log_message('error', 'Error saat update mata pelajaran: ' . $e->getMessage());

            // Set error validation
            $this->validation = \Config\Services::validation();
            $this->validation->setError('database', $e->getMessage());
            return false;
        }
    }

    /**
     * Menghapus mata pelajaran dan relasinya
     *
     * @param int $mapelId ID mata pelajaran
     * @return bool
     */
    public function deleteMataPelajaranAndRelations($mapelId)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        // Hapus relasi di kelas_mata_pelajaran
        $kelasMataPelajaranModel = new \App\Models\KelasMataPelajaranModel();
        $kelasMataPelajaranModel->where('mapel_id', $mapelId)->delete();

        // Hapus komposisi nilai terkait
        $komposisiNilaiModel = new \App\Models\KomposisiNilaiModel();
        $komposisiNilaiModel->where('mapel_id', $mapelId)->delete();

        // Cek apakah ada jadwal terkait
        $jadwalModel = new \App\Models\JadwalModel();
        $jadwalCount = $jadwalModel->where('mapel_id', $mapelId)->countAllResults();

        // Cek apakah ada tugas terkait
        $assignmentModel = new \App\Models\AssignmentModel();
        $assignmentCount = $assignmentModel->where('mapel_id', $mapelId)->countAllResults();

        // Jika tidak ada relasi yang tidak bisa dihapus, lanjutkan penghapusan
        if ($jadwalCount == 0 && $assignmentCount == 0) {
            $this->delete($mapelId);
            $db->transComplete();
            return true;
        } else {
            // Ada relasi yang tidak bisa dihapus, batalkan transaksi
            $db->transRollback();
            return false;
        }
    }

    /**
     * Mendapatkan semua mata pelajaran dengan informasi tambahan
     * 
     * @return array
     */
    public function getAllMataPelajaranWithInfo()
    {
        $builder = $this->select('mata_pelajaran.*, jurusan.nama_jurusan, semester.nama_semester, semester.tahun_ajaran')
            ->join('jurusan', 'jurusan.jurusan_id = mata_pelajaran.jurusan_id', 'left')
            ->join('semester', 'semester.semester_id = mata_pelajaran.semester_id', 'left')
            ->orderBy('nama_mapel', 'ASC');
        return $builder->findAll();
    }

    /**
     * Mendapatkan mata pelajaran dengan komposisi nilai dan dosen pengajar
     * 
     * @param int $mapelId ID mata pelajaran
     * @return array Data mata pelajaran dengan komposisi nilai dan dosen pengajar
     */
    public function getMataPelajaranDetailed($mapelId)
    {
        // Dapatkan data mata pelajaran
        $mapel = $this->select('mata_pelajaran.*, jurusan.nama_jurusan, semester.nama_semester, semester.tahun_ajaran')
            ->join('jurusan', 'jurusan.jurusan_id = mata_pelajaran.jurusan_id', 'left')
            ->join('semester', 'semester.semester_id = mata_pelajaran.semester_id', 'left')
            ->where('mata_pelajaran.mapel_id', $mapelId)
            ->first();

        if (!$mapel) {
            return null;
        }

        // Dapatkan komposisi nilai
        $komposisiNilaiModel = new \App\Models\KomposisiNilaiModel();
        $komposisiNilai = $komposisiNilaiModel->where('mapel_id', $mapelId)->first();

        // Dapatkan dosen pengajar
        $jadwalModel = new \App\Models\JadwalModel();
        $dosen = $jadwalModel->select('dosen.dosen_id, dosen.nip, dosen.nama_lengkap, dosen.gelar_depan, dosen.gelar_belakang')
            ->join('dosen', 'dosen.dosen_id = jadwal.dosen_id', 'left')
            ->where('jadwal.mapel_id', $mapelId)
            ->groupBy('dosen.dosen_id')
            ->findAll();

        // Tambahkan komposisi nilai dan dosen pengajar ke data mata pelajaran
        $mapel['komposisi_nilai'] = $komposisiNilai ?? [];
        $mapel['dosen_pengajar'] = $dosen ?? [];

        return $mapel;
    }

    /**
     * Mendapatkan mata pelajaran yang belum memiliki komposisi nilai
     * 
     * @return array Data mata pelajaran tanpa komposisi nilai
     */
    public function getMapelWithoutKomposisiNilai()
    {
        // Subquery untuk mendapatkan mapel_id yang sudah memiliki komposisi nilai
        $subQuery = $this->db->table('komposisi_nilai')
            ->select('mapel_id');

        // Query utama untuk mendapatkan mata pelajaran yang tidak ada di subquery
        return $this->select('mapel_id, kode_mapel, nama_mapel')
            ->whereNotIn('mapel_id', $subQuery)
            ->findAll();
    }

    /**
     * Mendapatkan daftar mata pelajaran untuk dropdown
     * 
     * @return array Data mata pelajaran untuk dropdown
     */
    public function getAllMataPelajaranForDropdown()
    {
        return $this->select('mapel_id, CONCAT(kode_mapel, " - ", nama_mapel) as nama_mapel_lengkap')
            ->orderBy('nama_mapel', 'ASC')
            ->findAll();
    }

    /**
     * Mendapatkan mata pelajaran untuk mahasiswa berdasarkan semester
     * 
     * @param int $mahasiswaId ID mahasiswa
     * @param string $semester Semester (Ganjil/Genap)
     * @param string $tahunAjaran Tahun ajaran (mis: 2022/2023)
     * @return array Data mata pelajaran yang diambil mahasiswa
     */
    public function getMataPelajaranByMahasiswaSemester($mahasiswaId, $semester, $tahunAjaran)
    {
        return $this->select('mata_pelajaran.*, nilai_akhir.nilai_absensi, nilai_akhir.nilai_tugas, nilai_akhir.nilai_uts, nilai_akhir.nilai_uas, nilai_akhir.nilai_akhir, nilai_akhir.grade')
            ->join('nilai_akhir', 'nilai_akhir.mapel_id = mata_pelajaran.mapel_id')
            ->where('nilai_akhir.mahasiswa_id', $mahasiswaId)
            ->where('nilai_akhir.semester', $semester)
            ->where('nilai_akhir.tahun_ajaran', $tahunAjaran)
            ->findAll();
    }

    /**
     * Mendapatkan semua mata pelajaran yang diambil oleh mahasiswa
     * 
     * @param int $mahasiswaId ID mahasiswa
     * @return array Data semua mata pelajaran yang diambil mahasiswa
     */
    public function getAllMataPelajaranByMahasiswa($mahasiswaId)
    {
        return $this->select('mata_pelajaran.*, nilai_akhir.nilai_absensi, nilai_akhir.nilai_tugas, nilai_akhir.nilai_uts, nilai_akhir.nilai_uas, nilai_akhir.nilai_akhir, nilai_akhir.grade, nilai_akhir.semester, nilai_akhir.tahun_ajaran')
            ->join('nilai_akhir', 'nilai_akhir.mapel_id = mata_pelajaran.mapel_id')
            ->where('nilai_akhir.mahasiswa_id', $mahasiswaId)
            ->orderBy('nilai_akhir.tahun_ajaran', 'DESC')
            ->orderBy('nilai_akhir.semester', 'DESC')
            ->findAll();
    }

    /**
     * Mendapatkan total SKS yang diambil mahasiswa per semester
     * 
     * @param int $mahasiswaId ID mahasiswa
     * @param string $semester Semester (Ganjil/Genap)
     * @param string $tahunAjaran Tahun ajaran
     * @return int Total SKS
     */
    public function getTotalSKSByMahasiswaSemester($mahasiswaId, $semester, $tahunAjaran)
    {
        $result = $this->selectSum('mata_pelajaran.sks')
            ->join('nilai_akhir', 'nilai_akhir.mapel_id = mata_pelajaran.mapel_id')
            ->where('nilai_akhir.mahasiswa_id', $mahasiswaId)
            ->where('nilai_akhir.semester', $semester)
            ->where('nilai_akhir.tahun_ajaran', $tahunAjaran)
            ->first();

        return $result['sks'] ?? 0;
    }

    /**
     * Mendapatkan daftar semester yang telah diambil mahasiswa
     * 
     * @param int $mahasiswaId ID mahasiswa
     * @return array Data semester yang telah diambil
     */
    public function getSemesterByMahasiswa($mahasiswaId)
    {
        $db = \Config\Database::connect();
        return $db->table('nilai_akhir')
            ->select('semester, tahun_ajaran')
            ->where('mahasiswa_id', $mahasiswaId)
            ->groupBy('semester, tahun_ajaran')
            ->orderBy('tahun_ajaran', 'DESC')
            ->orderBy('semester', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Mendapatkan mata pelajaran beserta komposisi nilainya
     * 
     * @param int $mapelId ID mata pelajaran
     * @return array Data mata pelajaran dengan komposisi nilai
     */
    public function getMataPelajaranWithKomposisiNilai($mapelId)
    {
        // Dapatkan data mata pelajaran
        $mapel = $this->select('mata_pelajaran.*, jurusan.nama_jurusan, semester.nama_semester, semester.tahun_ajaran')
            ->join('jurusan', 'jurusan.jurusan_id = mata_pelajaran.jurusan_id', 'left')
            ->join('semester', 'semester.semester_id = mata_pelajaran.semester_id', 'left')
            ->where('mata_pelajaran.mapel_id', $mapelId)
            ->first();

        if (!$mapel) {
            return null;
        }

        // Dapatkan komposisi nilai
        $komposisiNilaiModel = new \App\Models\KomposisiNilaiModel();
        $komposisiNilai = $komposisiNilaiModel->getKomposisiNilaiByMapelId($mapelId);

        // Tambahkan komposisi nilai ke data mata pelajaran
        $mapel['komposisi_nilai'] = $komposisiNilai ?? [];

        return $mapel;
    }
}
