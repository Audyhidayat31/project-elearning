<?php

namespace App\Models;

use CodeIgniter\Model;

class NilaiAkhirModel extends Model
{
    protected $table            = 'nilai_akhir';
    protected $primaryKey       = 'nilai_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'mahasiswa_id',
        'mapel_id',
        'semester',
        'tahun_ajaran',
        'nilai_absensi',
        'nilai_tugas',
        'nilai_uts',
        'nilai_uas',
        'nilai_akhir',
        'grade',
        'jadwal_id'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'mahasiswa_id'  => 'required|integer|is_not_unique[mahasiswa.mahasiswa_id]',
        'mapel_id'      => 'required|integer|is_not_unique[mata_pelajaran.mapel_id]',
        'semester'      => 'required|max_length[20]',
        'tahun_ajaran'  => 'required|max_length[20]',
        'nilai_absensi' => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'nilai_tugas'   => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'nilai_uts'     => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'nilai_uas'     => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'nilai_akhir'   => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'grade'         => 'permit_empty|in_list[A,B,C,D,E]',
    ];

    protected $validationMessages = [
        'mahasiswa_id' => [
            'required'      => 'Mahasiswa harus diisi',
            'integer'       => 'Mahasiswa harus berupa angka',
            'is_not_unique' => 'Mahasiswa tidak ditemukan',
        ],
        'mapel_id' => [
            'required'      => 'Mata pelajaran harus diisi',
            'integer'       => 'Mata pelajaran harus berupa angka',
            'is_not_unique' => 'Mata pelajaran tidak ditemukan',
        ],
        'semester' => [
            'required'   => 'Semester harus diisi',
            'max_length' => 'Semester maksimal 20 karakter',
        ],
        'tahun_ajaran' => [
            'required'   => 'Tahun ajaran harus diisi',
            'max_length' => 'Tahun ajaran maksimal 20 karakter',
        ],
        'nilai_absensi' => [
            'numeric'              => 'Nilai absensi harus berupa angka',
            'greater_than_equal_to' => 'Nilai absensi tidak boleh negatif',
            'less_than_equal_to'    => 'Nilai absensi maksimal 100',
        ],
        'nilai_tugas' => [
            'numeric'              => 'Nilai tugas harus berupa angka',
            'greater_than_equal_to' => 'Nilai tugas tidak boleh negatif',
            'less_than_equal_to'    => 'Nilai tugas maksimal 100',
        ],
        'nilai_uts' => [
            'numeric'              => 'Nilai UTS harus berupa angka',
            'greater_than_equal_to' => 'Nilai UTS tidak boleh negatif',
            'less_than_equal_to'    => 'Nilai UTS maksimal 100',
        ],
        'nilai_uas' => [
            'numeric'              => 'Nilai UAS harus berupa angka',
            'greater_than_equal_to' => 'Nilai UAS tidak boleh negatif',
            'less_than_equal_to'    => 'Nilai UAS maksimal 100',
        ],
        'nilai_akhir' => [
            'numeric'              => 'Nilai akhir harus berupa angka',
            'greater_than_equal_to' => 'Nilai akhir tidak boleh negatif',
            'less_than_equal_to'    => 'Nilai akhir maksimal 100',
        ],
        'grade' => [
            'in_list' => 'Grade harus salah satu dari: A, B, C, D, E',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Relationships
    public function mahasiswa()
    {
        return $this->belongsTo(MahasiswaModel::class, 'mahasiswa_id', 'mahasiswa_id');
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaranModel::class, 'mapel_id', 'mapel_id');
    }

    // Menghitung nilai akhir dan grade
    public function hitungNilaiAkhir($nilai_id)
    {
        $nilai = $this->find($nilai_id);
        if (!$nilai) {
            return false;
        }

        // Bobot nilai
        $bobot_absensi = 0.1;
        $bobot_tugas = 0.3;
        $bobot_uts = 0.25;
        $bobot_uas = 0.35;

        $nilai_akhir = 0;

        // Hitung nilai akhir jika ada nilai komponen
        if (
            !empty($nilai['nilai_absensi']) && !empty($nilai['nilai_tugas']) &&
            !empty($nilai['nilai_uts']) && !empty($nilai['nilai_uas'])
        ) {
            $nilai_akhir = ($nilai['nilai_absensi'] * $bobot_absensi) +
                ($nilai['nilai_tugas'] * $bobot_tugas) +
                ($nilai['nilai_uts'] * $bobot_uts) +
                ($nilai['nilai_uas'] * $bobot_uas);
        }

        // Tentukan grade berdasarkan nilai akhir
        $grade = 'E'; // Default grade

        if ($nilai_akhir >= 85) {
            $grade = 'A';
        } elseif ($nilai_akhir >= 75) {
            $grade = 'B';
        } elseif ($nilai_akhir >= 65) {
            $grade = 'C';
        } elseif ($nilai_akhir >= 50) {
            $grade = 'D';
        }

        // Update nilai akhir dan grade
        return $this->update($nilai_id, [
            'nilai_akhir' => $nilai_akhir,
            'grade' => $grade
        ]);
    }

    // Export data nilai ke CSV/Excel
    public function exportNilai($mapel_id, $semester, $tahun_ajaran)
    {
        return $this->select('mahasiswa.nim, mahasiswa.nama_lengkap, mata_pelajaran.nama_mapel, nilai_akhir.*')
            ->join('mahasiswa', 'mahasiswa.mahasiswa_id = nilai_akhir.mahasiswa_id')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = nilai_akhir.mapel_id')
            ->where('nilai_akhir.mapel_id', $mapel_id)
            ->where('nilai_akhir.semester', $semester)
            ->where('nilai_akhir.tahun_ajaran', $tahun_ajaran)
            ->findAll();
    }

    /**
     * Mendapatkan nilai mahasiswa berdasarkan kelas dan mata pelajaran
     *
     * @param int $kelas_id ID kelas
     * @param int $mapel_id ID mata pelajaran
     * @param string $semester Semester
     * @param string $tahun_ajaran Tahun ajaran
     * @return array Data nilai mahasiswa
     */
    public function getNilaiByKelas($jadwal_id, $mapel_id, $semester = null, $tahun_ajaran = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('mahasiswa_kelas')
            ->select('mahasiswa.nim, mahasiswa.nama_lengkap, mahasiswa.mahasiswa_id, 
                      mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel, 
                      nilai_akhir.*')
            ->join('mahasiswa', 'mahasiswa.mahasiswa_id = mahasiswa_kelas.mahasiswa_id')
            ->join('nilai_akhir', 'nilai_akhir.mahasiswa_id = mahasiswa_kelas.mahasiswa_id AND nilai_akhir.mapel_id = ' . $db->escape($mapel_id), 'left')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = nilai_akhir.mapel_id', 'left')
            ->where('mahasiswa_kelas.jadwal_id', $jadwal_id);

        if ($semester) {
            $builder->where('nilai_akhir.semester', $semester);
        }

        if ($tahun_ajaran) {
            $builder->where('nilai_akhir.tahun_ajaran', $tahun_ajaran);
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Mendapatkan nilai mahasiswa berdasarkan mata pelajaran
     *
     * @param int $mapel_id ID mata pelajaran
     * @param string $semester Semester
     * @param string $tahun_ajaran Tahun ajaran
     * @return array Data nilai mahasiswa
     */
    public function getNilaiByMapel($mapel_id, $semester = null, $tahun_ajaran = null)
    {
        $builder = $this->select('nilai_akhir.*, mahasiswa.nim, mahasiswa.nama_lengkap')
            ->join('mahasiswa', 'mahasiswa.mahasiswa_id = nilai_akhir.mahasiswa_id')
            ->where('nilai_akhir.mapel_id', $mapel_id);

        if ($semester) {
            $builder->where('nilai_akhir.semester', $semester);
        }

        if ($tahun_ajaran) {
            $builder->where('nilai_akhir.tahun_ajaran', $tahun_ajaran);
        }

        return $builder->orderBy('mahasiswa.nim', 'ASC')->findAll();
    }

    /**
     * Mendapatkan nilai mahasiswa tertentu pada mata pelajaran tertentu
     *
     * @param int $mahasiswa_id ID mahasiswa
     * @param int $mapel_id ID mata pelajaran
     * @param string $semester Semester
     * @param string $tahun_ajaran Tahun ajaran
     * @return array|null Data nilai mahasiswa atau null jika tidak ditemukan
     */
    public function getNilaiByMahasiswaMapel($jadwal_id, $mahasiswa_id, $mapel_id, $semester = null, $tahun_ajaran = null)
    {
        $builder = $this->where('mahasiswa_id', $mahasiswa_id)
            ->where('mapel_id', $mapel_id)
            ->where('jadwal_id', $jadwal_id);

        if ($semester) {
            $builder->where('semester', $semester);
        }

        if ($tahun_ajaran) {
            $builder->where('tahun_ajaran', $tahun_ajaran);
        }

        return $builder->first();
    }

    /**
     * Menyimpan atau memperbarui nilai mahasiswa
     *
     * @param array $data Data nilai yang akan disimpan
     * @return bool|int ID nilai jika berhasil disimpan, false jika gagal
     */
    public function saveNilai($data)
    {
        // Cek apakah nilai sudah ada
        $nilai = $this->getNilaiByMahasiswaMapel(
            $data['mahasiswa_id'],
            $data['mapel_id'],
            $data['semester'] ?? null,
            $data['tahun_ajaran'] ?? null
        );

        // Periksa untuk komposisi nilai jika tersedia
        $komposisiNilai = null;
        $komposisiNilaiModel = new \App\Models\KomposisiNilaiModel();
        $komposisiNilai = $komposisiNilaiModel->getKomposisiNilaiByMapelId($data['mapel_id']);

        // Jika ada komposisi nilai, gunakan sebagai bobot
        if ($komposisiNilai) {
            $nilaiAkhir = 0;

            if (!empty($data['nilai_absensi'])) {
                $nilaiAkhir += $data['nilai_absensi'] * ($komposisiNilai['nilai_kehadiran'] / 100);
            }

            if (!empty($data['nilai_tugas'])) {
                $nilaiAkhir += $data['nilai_tugas'] * ($komposisiNilai['nilai_tugas'] / 100);
            }

            if (!empty($data['nilai_uts'])) {
                $nilaiAkhir += $data['nilai_uts'] * ($komposisiNilai['nilai_uts'] / 100);
            }

            if (!empty($data['nilai_uas'])) {
                $nilaiAkhir += $data['nilai_uas'] * ($komposisiNilai['nilai_uas'] / 100);
            }

            // Tentukan grade berdasarkan nilai akhir
            $grade = $this->determineGrade($nilaiAkhir);

            $data['nilai_akhir'] = $nilaiAkhir;
            $data['grade'] = $grade;
        }

        try {
            if ($nilai) {
                // Update nilai yang sudah ada
                $result = $this->update($nilai['nilai_id'], $data);
                return $result ? $nilai['nilai_id'] : false;
            } else {
                // Buat nilai baru
                return $this->insert($data);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error saat menyimpan nilai: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update nilai secara batch
     * 
     * @param array $nilaiData Array dari data nilai
     * @return bool|int Jumlah data yang berhasil diupdate, false jika gagal
     */
    public function batchUpdateNilai($nilaiData)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $success = 0;
        $errors = [];

        foreach ($nilaiData as $data) {
            $result = $this->saveNilai($data);
            if ($result) {
                $success++;
            } else {
                $errors[] = $data;
            }
        }

        if (count($errors) > 0) {
            $db->transRollback();
            log_message('error', 'Gagal update batch nilai: ' . json_encode($errors));
            return false;
        }

        $db->transComplete();
        return $success;
    }

    /**
     * Menentukan grade berdasarkan nilai angka
     * 
     * @param float $nilai Nilai angka
     * @return string Grade (A, B, C, D, atau E)
     */
    private function determineGrade($nilai)
    {
        if ($nilai >= 85) {
            return 'A';
        } elseif ($nilai >= 75) {
            return 'B';
        } elseif ($nilai >= 65) {
            return 'C';
        } elseif ($nilai >= 50) {
            return 'D';
        } else {
            return 'E';
        }
    }

    /**
     * Menghapus nilai
     * 
     * @param int $nilai_id ID nilai
     * @return bool True jika berhasil dihapus, false jika gagal
     */
    public function deleteNilai($nilai_id)
    {
        try {
            return $this->delete($nilai_id);
        } catch (\Exception $e) {
            log_message('error', 'Error saat menghapus nilai: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Menentukan grade berdasarkan nilai akhir
     *
     * @param float $nilai_akhir Nilai akhir
     * @return string Grade (A, B, C, D, atau E)
     */
    public function getNilaiGrade($nilai_akhir)
    {
        if ($nilai_akhir >= 81) {
            return 'A';
        } elseif ($nilai_akhir >= 71) {
            return 'B';
        } elseif ($nilai_akhir >= 61) {
            return 'C';
        } elseif ($nilai_akhir >= 51) {
            return 'D';
        } else {
            return 'E';
        }
    }

    /**
     * Mendapatkan nilai mahasiswa berdasarkan ID mahasiswa
     *
     * @param int $mahasiswaId ID mahasiswa
     * @return array Data nilai mahasiswa
     */
    public function getNilaiByMahasiswa($mahasiswaId)
    {
        return $this->select('nilai_akhir.*, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel, mata_pelajaran.sks')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = nilai_akhir.mapel_id')
            ->where('nilai_akhir.mahasiswa_id', $mahasiswaId)
            ->orderBy('nilai_akhir.tahun_ajaran', 'DESC')
            ->orderBy('nilai_akhir.semester', 'DESC')
            ->findAll();
    }

    /**
     * Mendapatkan nilai semester tertentu untuk mahasiswa
     *
     * @param int $mahasiswaId ID mahasiswa
     * @param string $semester Semester (Ganjil/Genap)
     * @param string $tahunAjaran Tahun ajaran
     * @return array Data nilai semester
     */
    public function getNilaiSemesterMahasiswa($mahasiswaId, $semester, $tahunAjaran)
    {
        return $this->select('nilai_akhir.*, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel, mata_pelajaran.sks')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = nilai_akhir.mapel_id')
            ->where('nilai_akhir.mahasiswa_id', $mahasiswaId)
            ->where('nilai_akhir.semester', $semester)
            ->where('nilai_akhir.tahun_ajaran', $tahunAjaran)
            ->findAll();
    }

    /**
     * Menghitung Indeks Prestasi Semester (IPS)
     *
     * @param int $mahasiswaId ID mahasiswa
     * @param string $semester Semester (Ganjil/Genap)
     * @param string $tahunAjaran Tahun ajaran
     * @return float IPS mahasiswa
     */
    public function hitungIPS($mahasiswaId, $semester, $tahunAjaran)
    {
        $nilai = $this->select('nilai_akhir.grade, mata_pelajaran.sks')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = nilai_akhir.mapel_id')
            ->where('nilai_akhir.mahasiswa_id', $mahasiswaId)
            ->where('nilai_akhir.semester', $semester)
            ->where('nilai_akhir.tahun_ajaran', $tahunAjaran)
            ->findAll();

        if (empty($nilai)) {
            return 0;
        }

        $totalSKS = 0;
        $totalNilaiSKS = 0;

        foreach ($nilai as $row) {
            $bobot = $this->konversiGradeKeBobot($row['grade']);
            $totalSKS += $row['sks'];
            $totalNilaiSKS += ($bobot * $row['sks']);
        }

        return $totalSKS > 0 ? round($totalNilaiSKS / $totalSKS, 2) : 0;
    }

    /**
     * Menghitung Indeks Prestasi Kumulatif (IPK)
     *
     * @param int $mahasiswaId ID mahasiswa
     * @return float IPK mahasiswa
     */
    public function hitungIPK($mahasiswaId)
    {
        $nilai = $this->select('nilai_akhir.grade, mata_pelajaran.sks')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = nilai_akhir.mapel_id')
            ->where('nilai_akhir.mahasiswa_id', $mahasiswaId)
            ->findAll();

        if (empty($nilai)) {
            return 0;
        }

        $totalSKS = 0;
        $totalNilaiSKS = 0;

        foreach ($nilai as $row) {
            $bobot = $this->konversiGradeKeBobot($row['grade']);
            $totalSKS += $row['sks'];
            $totalNilaiSKS += ($bobot * $row['sks']);
        }

        return $totalSKS > 0 ? round($totalNilaiSKS / $totalSKS, 2) : 0;
    }

    /**
     * Konversi grade ke bobot nilai
     *
     * @param string $grade Grade (A, B, C, D, atau E)
     * @return float Bobot nilai
     */
    public function konversiGradeKeBobot($grade)
    {
        switch ($grade) {
            case 'A':
                return 4.0;
            case 'B':
                return 3.0;
            case 'C':
                return 2.0;
            case 'D':
                return 1.0;
            case 'E':
                return 0.0;
            default:
                return 0.0;
        }
    }

    /**
     * Konversi nilai angka ke grade
     * Perbaikan dari fungsi getNilaiGrade yang sudah ada
     *
     * @param float $nilai_akhir Nilai akhir
     * @return string Grade (A, B, C, D, atau E)
     */
    public function konversiNilaiAngkaKeGrade($nilai_akhir)
    {
        if ($nilai_akhir >= 81) {
            return 'A';
        } elseif ($nilai_akhir >= 71) {
            return 'B';
        } elseif ($nilai_akhir >= 61) {
            return 'C';
        } elseif ($nilai_akhir >= 51) {
            return 'D';
        } else {
            return 'E';
        }
    }

    /**
     * Mendapatkan statistik nilai mahasiswa (jumlah nilai A, B, C, dst)
     *
     * @param int $mahasiswaId ID mahasiswa
     * @return array Statistik nilai
     */
    public function getStatistikNilaiMahasiswa($mahasiswaId)
    {
        $nilai = $this->where('mahasiswa_id', $mahasiswaId)->findAll();

        $statistik = [
            'A' => 0,
            'B' => 0,
            'C' => 0,
            'D' => 0,
            'E' => 0
        ];

        foreach ($nilai as $row) {
            if (isset($statistik[$row['grade']])) {
                $statistik[$row['grade']]++;
            }
        }

        return $statistik;
    }

    /**
     * Menghitung jumlah SKS yang telah diambil mahasiswa
     *
     * @param int $mahasiswaId ID mahasiswa
     * @return int Total SKS
     */
    public function hitungTotalSKS($mahasiswaId)
    {
        $result = $this->select('SUM(mata_pelajaran.sks) as total_sks')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = nilai_akhir.mapel_id')
            ->where('nilai_akhir.mahasiswa_id', $mahasiswaId)
            ->first();

        return $result['total_sks'] ?? 0;
    }

    /**
     * Menghitung jumlah SKS dalam satu semester
     *
     * @param int $mahasiswaId ID mahasiswa
     * @param string $semester Semester (Ganjil/Genap)
     * @param string $tahunAjaran Tahun ajaran
     * @return int Total SKS semester
     */
    public function hitungSKSSemester($mahasiswaId, $semester, $tahunAjaran)
    {
        $result = $this->select('SUM(mata_pelajaran.sks) as total_sks')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = nilai_akhir.mapel_id')
            ->where('nilai_akhir.mahasiswa_id', $mahasiswaId)
            ->where('nilai_akhir.semester', $semester)
            ->where('nilai_akhir.tahun_ajaran', $tahunAjaran)
            ->first();

        return $result['total_sks'] ?? 0;
    }
}
