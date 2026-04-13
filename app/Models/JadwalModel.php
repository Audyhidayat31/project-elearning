<?php

namespace App\Models;

use CodeIgniter\Model;

class JadwalModel extends Model
{
    protected $table            = 'jadwal';
    protected $primaryKey       = 'jadwal_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'mapel_id',
        'dosen_id',
        'kelas_id',
        'semester_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'ruangan_id'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'mapel_id'    => 'required|integer|is_not_unique[mata_pelajaran.mapel_id]',
        'dosen_id'     => 'required|integer|is_not_unique[dosen.dosen_id]',
        'kelas_id'    => 'required|integer|is_not_unique[kelas.kelas_id]',
        'semester_id' => 'required|integer|is_not_unique[semester.semester_id]',
        'hari'        => 'required|in_list[Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu]',
        'jam_mulai'   => 'required|regex_match[/^([0-1][0-9]|2[0-3]):[0-5][0-9]$/]',
        'jam_selesai' => 'required|regex_match[/^([0-1][0-9]|2[0-3]):[0-5][0-9]$/]',
        'ruangan_id'  => 'required|integer|is_not_unique[ruangan.ruangan_id]',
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
        'kelas_id' => [
            'required'      => 'Kelas harus diisi',
            'integer'       => 'Kelas harus berupa angka',
            'is_not_unique' => 'Kelas tidak ditemukan',
        ],
        'semester_id' => [
            'required'      => 'Semester harus diisi',
            'integer'       => 'Semester harus berupa angka',
            'is_not_unique' => 'Semester tidak ditemukan',
        ],
        'hari' => [
            'required' => 'Hari harus diisi',
            'in_list'  => 'Hari harus salah satu dari: Senin, Selasa, Rabu, Kamis, Jumat, Sabtu, Minggu',
        ],
        'jam_mulai' => [
            'required'     => 'Jam mulai harus diisi',
            'regex_match'  => 'Format jam mulai tidak valid, gunakan format HH:MM (00:00 - 23:59)',
        ],
        'jam_selesai' => [
            'required'     => 'Jam selesai harus diisi',
            'regex_match'  => 'Format jam selesai tidak valid, gunakan format HH:MM (00:00 - 23:59)',
        ],
        'ruangan_id' => [
            'required'      => 'Ruangan harus diisi',
            'integer'       => 'Ruangan harus berupa angka',
            'is_not_unique' => 'Ruangan tidak ditemukan',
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

    public function kelas()
    {
        return $this->belongsTo(KelasModel::class, 'kelas_id', 'kelas_id');
    }

    public function semester()
    {
        return $this->belongsTo(SemesterModel::class, 'semester_id', 'semester_id');
    }

    public function ruangan()
    {
        return $this->belongsTo(RuanganModel::class, 'ruangan_id', 'ruangan_id');
    }

    public function absensi()
    {
        return $this->hasMany(AbsensiModel::class, 'jadwal_id', 'jadwal_id');
    }

    /**
     * Mendapatkan semua jadwal dengan informasi terkait
     * 
     * @param int $limit Batas jumlah data per halaman
     * @param int $offset Offset untuk pagination
     * @param string $search Keyword pencarian
     * @param array $filters Filter tambahan seperti semester_id, jurusan_id, dll
     * @return array
     */
    public function getAllJadwal($limit = 10, $offset = 0, $search = '', $filters = [])
    {
        $builder = $this->builder();
        $builder->select('jadwal.*, mata_pelajaran.kode_mapel, mata_pelajaran.nama_mapel, 
                        CONCAT(dosen.gelar_depan, " ", dosen.nama_lengkap, ", ", dosen.gelar_belakang) as nama_dosen, 
                        kelas.nama_kelas, ruangan.kode_ruangan, ruangan.nama_ruangan,
                        semester.nama_semester, semester.tahun_ajaran');
        $builder->join('mata_pelajaran', 'mata_pelajaran.mapel_id = jadwal.mapel_id');
        $builder->join('dosen', 'dosen.dosen_id = jadwal.dosen_id');
        $builder->join('kelas', 'kelas.kelas_id = jadwal.kelas_id');
        $builder->join('ruangan', 'ruangan.ruangan_id = jadwal.ruangan_id');
        $builder->join('semester', 'semester.semester_id = jadwal.semester_id');

        // Jika ada kata kunci pencarian
        if (!empty($search)) {
            $builder->groupStart()
                ->like('mata_pelajaran.nama_mapel', $search)
                ->orLike('mata_pelajaran.kode_mapel', $search)
                ->orLike('dosen.nama_lengkap', $search)
                ->orLike('kelas.nama_kelas', $search)
                ->orLike('ruangan.nama_ruangan', $search)
                ->orLike('jadwal.hari', $search)
                ->groupEnd();
        }

        // Tambahkan filter jika ada
        if (!empty($filters)) {
            foreach ($filters as $key => $value) {
                if (!empty($value)) {
                    if ($key == 'jurusan_id') {
                        // Filter berdasarkan jurusan melalui tabel kelas
                        $builder->join('jurusan', 'jurusan.jurusan_id = mata_pelajaran.jurusan_id', 'left');
                        $builder->where('mata_pelajaran.jurusan_id', $value);
                    } else {
                        $builder->where("jadwal.$key", $value);
                    }
                }
            }
        }

        $builder->orderBy('jadwal.hari', 'ASC')
            ->orderBy('jadwal.jam_mulai', 'ASC');

        $data = [
            'jadwal' => $builder->limit($limit, $offset)->get()->getResultArray(),
            'total' => $this->countAllResults(),
            'total_filtered' => $builder->countAllResults()
        ];

        return $data;
    }

    /**
     * Mendapatkan jadwal berdasarkan ID dengan relasi
     * 
     * @param int $jadwalId ID jadwal
     * @return array|null
     */
    public function getJadwalById($jadwalId)
    {
        $builder = $this->builder();
        $builder->select('jadwal.*, mata_pelajaran.kode_mapel, mata_pelajaran.nama_mapel, 
                        dosen.nip, dosen.nama_lengkap as nama_dosen, dosen.gelar_depan, dosen.gelar_belakang, 
                        kelas.nama_kelas, ruangan.kode_ruangan, ruangan.nama_ruangan,
                        semester.nama_semester, semester.tahun_ajaran');
        $builder->join('mata_pelajaran', 'mata_pelajaran.mapel_id = jadwal.mapel_id');
        $builder->join('dosen', 'dosen.dosen_id = jadwal.dosen_id');
        $builder->join('kelas', 'kelas.kelas_id = jadwal.kelas_id');
        $builder->join('ruangan', 'ruangan.ruangan_id = jadwal.ruangan_id');
        $builder->join('semester', 'semester.semester_id = jadwal.semester_id');
        $builder->where('jadwal.jadwal_id', $jadwalId);

        return $builder->get()->getRowArray();
    }

    /**
     * Menyimpan jadwal baru
     * 
     * @param array $data Data jadwal
     * @return bool
     */
    public function insertJadwal($data)
    {
        // Validasi bentrok jadwal (ruangan, dosen, kelas pada hari dan jam yang sama)
        $bentrokMessages = $this->validateJadwalBentrok($data);
        if (!empty($bentrokMessages)) {
            // Pastikan validation instance tersedia
            $this->validation = \Config\Services::validation();

            // Tambahkan pesan error ke validation errors
            foreach ($bentrokMessages as $field => $message) {
                $this->validation->setError($field, $message);
            }
            return false;
        }

        return $this->insert($data);
    }

    /**
     * Memperbarui data jadwal
     * 
     * @param int $jadwalId ID jadwal
     * @param array $data Data jadwal yang diperbarui
     * @return bool
     */
    public function updateJadwal($jadwalId, $data)
    {
        // Pastikan jadwal_id ada dalam data untuk validasi
        if (!isset($data['jadwal_id'])) {
            $data['jadwal_id'] = $jadwalId;
        }

        // Validasi bentrok jadwal (kecuali dengan jadwal yang sedang diupdate)
        $bentrokMessages = $this->validateJadwalBentrok($data, $jadwalId);
        if (!empty($bentrokMessages)) {
            // Pastikan validation instance tersedia
            $this->validation = \Config\Services::validation();

            // Tambahkan pesan error ke validation errors
            foreach ($bentrokMessages as $field => $message) {
                $this->validation->setError($field, $message);
            }
            return false;
        }

        return $this->update($jadwalId, $data);
    }

    /**
     * Menghapus jadwal dengan mengecek relasi terlebih dahulu
     * 
     * @param int $jadwalId ID jadwal
     * @return bool
     */
    public function deleteJadwalSafe($jadwalId)
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Cek apakah ada absensi terkait
            $absensiModel = new \App\Models\AbsensiModel();
            $absensiCount = $absensiModel->where('jadwal_id', $jadwalId)->countAllResults();

            // Cek apakah ada pertemuan terkait
            $pertemuanModel = new \App\Models\PertemuanModel();
            $pertemuanCount = $pertemuanModel->where('jadwal_id', $jadwalId)->countAllResults();

            // Jika ada data terkait, batalkan penghapusan
            if ($absensiCount > 0 || $pertemuanCount > 0) {
                $db->transRollback();
                return false;
            }

            // Jika tidak ada relasi, hapus jadwal
            $this->delete($jadwalId);
            $db->transCommit();
            return true;
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Error saat menghapus jadwal: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Validasi bentrok jadwal
     * 
     * @param array $data Data jadwal
     * @param int|null $excludeId ID jadwal yang dikecualikan (untuk update)
     * @return array Error messages jika ada bentrok
     */
    private function validateJadwalBentrok($data, $excludeId = null)
    {
        $errorMessages = [];
        $db = \Config\Database::connect();

        // Parameter yang perlu dicek bentrok
        $hari = $data['hari'];
        $jamMulai = $data['jam_mulai'];
        $jamSelesai = $data['jam_selesai'];
        $ruanganId = $data['ruangan_id'];
        $dosenId = $data['dosen_id'];
        $kelasId = $data['kelas_id'];

        // Debug informasi
        log_message('debug', "Validasi bentrok: Hari=$hari, Jam Mulai=$jamMulai, Jam Selesai=$jamSelesai");

        // === CEK BENTROK RUANGAN ===
        $ruanganQuery = $db->table('jadwal')
            ->where('ruangan_id', $ruanganId)
            ->where('hari', $hari);

        if (!is_null($excludeId)) {
            $ruanganQuery->where('jadwal_id !=', $excludeId);
        }

        // Cek apakah ada jadwal yang tumpang tindih waktunya
        $ruanganQuery->groupStart()
            // Cek apakah jam mulai baru berada dalam rentang jadwal lama
            ->groupStart()
            ->where("TIME('$jamMulai') <", "TIME(jam_selesai)", false)
            ->where("TIME('$jamMulai') >=", "TIME(jam_mulai)", false)
            ->groupEnd()
            // ATAU jam selesai baru berada dalam rentang jadwal lama
            ->orGroupStart()
            ->where("TIME('$jamSelesai') >", "TIME(jam_mulai)", false)
            ->where("TIME('$jamSelesai') <=", "TIME(jam_selesai)", false)
            ->groupEnd()
            // ATAU jadwal baru mencakup jadwal lama
            ->orGroupStart()
            ->where("TIME('$jamMulai') <=", "TIME(jam_mulai)", false)
            ->where("TIME('$jamSelesai') >=", "TIME(jam_selesai)", false)
            ->groupEnd()
            ->groupEnd();

        $ruanganBentrok = $ruanganQuery->get()->getResult();

        // === CEK BENTROK DOSEN ===
        $dosenQuery = $db->table('jadwal')
            ->where('dosen_id', $dosenId)
            ->where('hari', $hari);

        if (!is_null($excludeId)) {
            $dosenQuery->where('jadwal_id !=', $excludeId);
        }

        // Cek apakah ada jadwal yang tumpang tindih waktunya
        $dosenQuery->groupStart()
            // Cek apakah jam mulai baru berada dalam rentang jadwal lama
            ->groupStart()
            ->where("TIME('$jamMulai') <", "TIME(jam_selesai)", false)
            ->where("TIME('$jamMulai') >=", "TIME(jam_mulai)", false)
            ->groupEnd()
            // ATAU jam selesai baru berada dalam rentang jadwal lama
            ->orGroupStart()
            ->where("TIME('$jamSelesai') >", "TIME(jam_mulai)", false)
            ->where("TIME('$jamSelesai') <=", "TIME(jam_selesai)", false)
            ->groupEnd()
            // ATAU jadwal baru mencakup jadwal lama
            ->orGroupStart()
            ->where("TIME('$jamMulai') <=", "TIME(jam_mulai)", false)
            ->where("TIME('$jamSelesai') >=", "TIME(jam_selesai)", false)
            ->groupEnd()
            ->groupEnd();

        $dosenBentrok = $dosenQuery->get()->getResult();

        // === CEK BENTROK KELAS ===
        $kelasQuery = $db->table('jadwal')
            ->where('kelas_id', $kelasId)
            ->where('hari', $hari);

        if (!is_null($excludeId)) {
            $kelasQuery->where('jadwal_id !=', $excludeId);
        }

        // Cek apakah ada jadwal yang tumpang tindih waktunya
        $kelasQuery->groupStart()
            // Cek apakah jam mulai baru berada dalam rentang jadwal lama
            ->groupStart()
            ->where("TIME('$jamMulai') <", "TIME(jam_selesai)", false)
            ->where("TIME('$jamMulai') >=", "TIME(jam_mulai)", false)
            ->groupEnd()
            // ATAU jam selesai baru berada dalam rentang jadwal lama
            ->orGroupStart()
            ->where("TIME('$jamSelesai') >", "TIME(jam_mulai)", false)
            ->where("TIME('$jamSelesai') <=", "TIME(jam_selesai)", false)
            ->groupEnd()
            // ATAU jadwal baru mencakup jadwal lama
            ->orGroupStart()
            ->where("TIME('$jamMulai') <=", "TIME(jam_mulai)", false)
            ->where("TIME('$jamSelesai') >=", "TIME(jam_selesai)", false)
            ->groupEnd()
            ->groupEnd();

        $kelasBentrok = $kelasQuery->get()->getResult();

        // Debug query SQL
        log_message('debug', 'Ruangan SQL: ' . $ruanganQuery->getCompiledSelect(false));
        log_message('debug', 'Dosen SQL: ' . $dosenQuery->getCompiledSelect(false));
        log_message('debug', 'Kelas SQL: ' . $kelasQuery->getCompiledSelect(false));

        // Periksa hasil query bentrok
        if (count($ruanganBentrok) > 0) {
            $errorMessages['ruangan_id'] = 'Ruangan sudah digunakan pada hari dan jam yang sama';
            log_message('debug', 'Bentrok ruangan terdeteksi: ' . json_encode($ruanganBentrok));
        }

        if (count($dosenBentrok) > 0) {
            $errorMessages['dosen_id'] = 'Dosen sudah memiliki jadwal pada hari dan jam yang sama';
            log_message('debug', 'Bentrok dosen terdeteksi: ' . json_encode($dosenBentrok));
        }

        if (count($kelasBentrok) > 0) {
            $errorMessages['kelas_id'] = 'Kelas sudah memiliki jadwal pada hari dan jam yang sama';
            log_message('debug', 'Bentrok kelas terdeteksi: ' . json_encode($kelasBentrok));
        }

        return $errorMessages;
    }

    /**
     * Mendapatkan jadwal berdasarkan dosen
     * 
     * @param int $dosenId ID dosen
     * @param array $filters Filter tambahan
     * @return array Data jadwal dosen
     */
    public function getJadwalByDosen($dosenId, $filters = [])
    {
        $builder = $this->builder();
        $builder->select('jadwal.*, mata_pelajaran.kode_mapel, mata_pelajaran.nama_mapel, 
                        kelas.nama_kelas, ruangan.kode_ruangan, ruangan.nama_ruangan,
                        semester.nama_semester, semester.tahun_ajaran')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = jadwal.mapel_id')
            ->join('kelas', 'kelas.kelas_id = jadwal.kelas_id')
            ->join('ruangan', 'ruangan.ruangan_id = jadwal.ruangan_id')
            ->join('semester', 'semester.semester_id = jadwal.semester_id')
            ->where('jadwal.dosen_id', $dosenId);

        // Tambahkan filter jika ada
        if (!empty($filters)) {
            foreach ($filters as $key => $value) {
                if (!empty($value)) {
                    $builder->where("jadwal.$key", $value);
                }
            }
        }

        $builder->orderBy('jadwal.hari', 'ASC')
            ->orderBy('jadwal.jam_mulai', 'ASC');

        return $builder->get()->getResultArray();
    }

    /**
     * Mendapatkan jadwal berdasarkan kelas
     * 
     * @param int $kelasId ID kelas
     * @param array $filters Filter tambahan
     * @return array Data jadwal kelas
     */
    public function getJadwalByKelas($kelasId, $filters = [])
    {
        $builder = $this->builder();
        $builder->select('jadwal.*, mata_pelajaran.kode_mapel, mata_pelajaran.nama_mapel, 
                        CONCAT(dosen.gelar_depan, " ", dosen.nama_lengkap, ", ", dosen.gelar_belakang) as nama_dosen, 
                        ruangan.kode_ruangan, ruangan.nama_ruangan,
                        semester.nama_semester, semester.tahun_ajaran')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = jadwal.mapel_id')
            ->join('dosen', 'dosen.dosen_id = jadwal.dosen_id')
            ->join('ruangan', 'ruangan.ruangan_id = jadwal.ruangan_id')
            ->join('semester', 'semester.semester_id = jadwal.semester_id')
            ->where('jadwal.kelas_id', $kelasId);

        // Tambahkan filter jika ada
        if (!empty($filters)) {
            foreach ($filters as $key => $value) {
                if (!empty($value)) {
                    $builder->where("jadwal.$key", $value);
                }
            }
        }

        $builder->orderBy('jadwal.hari', 'ASC')
            ->orderBy('jadwal.jam_mulai', 'ASC');

        return $builder->get()->getResultArray();
    }

    /**
     * Mendapatkan jadwal berdasarkan mata pelajaran
     * 
     * @param int $mapelId ID mata pelajaran
     * @param array $filters Filter tambahan
     * @return array Data jadwal mata pelajaran
     */
    public function getJadwalByMapel($mapelId, $filters = [])
    {
        $builder = $this->builder();
        $builder->select('jadwal.*, mata_pelajaran.kode_mapel, mata_pelajaran.nama_mapel, 
                        CONCAT(dosen.gelar_depan, " ", dosen.nama_lengkap, ", ", dosen.gelar_belakang) as nama_dosen, 
                        kelas.nama_kelas, ruangan.kode_ruangan, ruangan.nama_ruangan,
                        semester.nama_semester, semester.tahun_ajaran')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = jadwal.mapel_id')
            ->join('dosen', 'dosen.dosen_id = jadwal.dosen_id')
            ->join('kelas', 'kelas.kelas_id = jadwal.kelas_id')
            ->join('ruangan', 'ruangan.ruangan_id = jadwal.ruangan_id')
            ->join('semester', 'semester.semester_id = jadwal.semester_id')
            ->where('jadwal.mapel_id', $mapelId);

        // Tambahkan filter jika ada
        if (!empty($filters)) {
            foreach ($filters as $key => $value) {
                if (!empty($value)) {
                    $builder->where("jadwal.$key", $value);
                }
            }
        }

        $builder->orderBy('jadwal.hari', 'ASC')
            ->orderBy('jadwal.jam_mulai', 'ASC');

        return $builder->get()->getResultArray();
    }

    /**
     * Memeriksa bentrok jadwal untuk mahasiswa tertentu
     * Berguna saat mendaftarkan mahasiswa ke kelas
     * 
     * @param int $mahasiswaId ID mahasiswa
     * @param int $jadwalId ID jadwal yang akan dicek
     * @return bool true jika bentrok, false jika tidak bentrok
     */
    public function checkJadwalBentrokForMahasiswa($mahasiswaId, $jadwalId)
    {
        // Ambil detail jadwal yang akan dicek
        $jadwal = $this->find($jadwalId);
        if (!$jadwal) {
            return false;
        }

        // Ambil semua jadwal kelas yang diikuti mahasiswa
        $db = \Config\Database::connect();
        $builder = $db->table('mahasiswa_kelas')
            ->select('jadwal.*')
            ->join('jadwal', 'jadwal.kelas_id = mahasiswa_kelas.kelas_id')
            ->where('mahasiswa_kelas.mahasiswa_id', $mahasiswaId)
            ->where('jadwal.hari', $jadwal['hari'])
            ->where('jadwal.jadwal_id !=', $jadwalId);

        $jadwalMahasiswa = $builder->get()->getResultArray();

        // Periksa bentrok jadwal
        foreach ($jadwalMahasiswa as $jm) {
            // Cek apakah ada jadwal yang tumpang tindih waktunya
            if (($jadwal['jam_mulai'] >= $jm['jam_mulai'] && $jadwal['jam_mulai'] < $jm['jam_selesai']) ||
                ($jadwal['jam_selesai'] > $jm['jam_mulai'] && $jadwal['jam_selesai'] <= $jm['jam_selesai']) ||
                ($jadwal['jam_mulai'] <= $jm['jam_mulai'] && $jadwal['jam_selesai'] >= $jm['jam_selesai'])
            ) {
                return true; // Ada bentrok
            }
        }

        return false; // Tidak ada bentrok
    }

    /**
     * Validasi jam mulai dan selesai
     * 
     * @param string $jamMulai Jam mulai
     * @param string $jamSelesai Jam selesai
     * @return bool True jika valid, false jika tidak
     */
    public function validateJam($jamMulai, $jamSelesai)
    {
        // Validasi format HH:MM
        if (
            !preg_match('/^([0-1][0-9]|2[0-3]):([0-5][0-9])$/', $jamMulai) ||
            !preg_match('/^([0-1][0-9]|2[0-3]):([0-5][0-9])$/', $jamSelesai)
        ) {
            return false;
        }

        // Validasi jam mulai < jam selesai
        if (strtotime($jamMulai) >= strtotime($jamSelesai)) {
            return false;
        }

        return true;
    }
}
