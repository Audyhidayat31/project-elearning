<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaKelasModel extends Model
{
    protected $table            = 'mahasiswa_kelas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'mahasiswa_id',
        'kelas_id',
        'jadwal_id'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'id'           => 'permit_empty|is_natural_no_zero',
        'mahasiswa_id' => 'required|integer|is_not_unique[mahasiswa.mahasiswa_id]',
        'kelas_id'     => 'required|integer|is_not_unique[kelas.kelas_id]',
    ];

    protected $validationMessages = [
        'id' => [
            'is_natural_no_zero' => 'ID harus berupa angka positif',
        ],
        'mahasiswa_id' => [
            'required'      => 'Mahasiswa harus diisi',
            'integer'       => 'Mahasiswa harus berupa angka',
            'is_not_unique' => 'Mahasiswa tidak ditemukan',
        ],
        'kelas_id' => [
            'required'      => 'Kelas harus diisi',
            'integer'       => 'Kelas harus berupa angka',
            'is_not_unique' => 'Kelas tidak ditemukan',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Relationships
    public function mahasiswa()
    {
        return $this->belongsTo(MahasiswaModel::class, 'mahasiswa_id', 'mahasiswa_id');
    }

    public function kelas()
    {
        return $this->belongsTo(KelasModel::class, 'kelas_id', 'kelas_id');
    }

    // CRUD Functions

    /**
     * Dapatkan seluruh mahasiswa yang terdaftar dalam kelas tertentu
     */
    public function getMahasiswaByKelas($kelasId, $jadwalId = null)
    {
        $builder = $this->select('mahasiswa_kelas.*, mahasiswa.nim, mahasiswa.nama_lengkap, mahasiswa.email')
            ->join('mahasiswa', 'mahasiswa.mahasiswa_id = mahasiswa_kelas.mahasiswa_id');

        if ($jadwalId) {
            // Jika jadwal_id disediakan, gunakan jadwal_id
            $builder->where('mahasiswa_kelas.jadwal_id', $jadwalId);
        } else {
            // Jika tidak, gunakan kelas_id (untuk kompatibilitas dengan kode lama)
            $builder->where('mahasiswa_kelas.kelas_id', $kelasId);
        }

        return $builder->findAll();
    }

    /**
     * Dapatkan seluruh mahasiswa yang terdaftar dalam kelas tertentu
     * dengan info tambahan (jurusan, semester)
     */
    public function getMahasiswaByKelasWithInfo($jadwalId = null)
    {
        $result = $this->select('mahasiswa_kelas.id, mahasiswa.mahasiswa_id, mahasiswa.nim, mahasiswa.nama_lengkap, 
                            jurusan.nama_jurusan, mahasiswa.angkatan')
            ->join('mahasiswa', 'mahasiswa.mahasiswa_id = mahasiswa_kelas.mahasiswa_id')
            ->join('jurusan', 'jurusan.jurusan_id = mahasiswa.jurusan_id', 'left')
            ->where('mahasiswa_kelas.jadwal_id', $jadwalId)
            ->findAll();

        // Format data untuk view
        $formatted = [];
        foreach ($result as $row) {
            $formatted[] = [
                'id' => $row['id'],
                'mahasiswa_id' => $row['mahasiswa_id'],
                'nim' => $row['nim'],
                'nama' => $row['nama_lengkap'],
                'jurusan' => $row['nama_jurusan'] ?? '-',
                'semester' => 'Angkatan ' . $row['angkatan'],
                'status' => 'Terdaftar'
            ];
        }

        return $formatted;
    }

    /**
     * Cek apakah mahasiswa terdaftar di kelas tertentu
     */
    public function isMahasiswaTerdaftarDiKelas($mahasiswaId, $kelasId)
    {
        return $this->where('mahasiswa_id', $mahasiswaId)
            ->where('kelas_id', $kelasId)
            ->countAllResults() > 0;
    }

    /**
     * Tambah mahasiswa ke kelas
     */
    public function tambahMahasiswaKeKelas($mahasiswaId, $kelasId)
    {
        // Cek apakah mahasiswa sudah terdaftar di kelas ini
        if ($this->isMahasiswaTerdaftarDiKelas($mahasiswaId, $kelasId)) {
            return false;
        }

        // Insert data baru
        return $this->insert([
            'mahasiswa_id' => $mahasiswaId,
            'kelas_id' => $kelasId
        ]);
    }

    /**
     * Hapus mahasiswa dari kelas
     */
    public function hapusMahasiswaDariKelas($mahasiswaId, $kelasId)
    {
        return $this->where('mahasiswa_id', $mahasiswaId)
            ->where('kelas_id', $kelasId)
            ->delete();
    }

    /**
     * Dapatkan daftar kelas yang diikuti oleh mahasiswa
     */
    public function getKelasByMahasiswa($mahasiswaId)
    {
        return $this->select('mahasiswa_kelas.*, kelas.nama_kelas, kelas.ruangan_id')
            ->join('kelas', 'kelas.kelas_id = mahasiswa_kelas.kelas_id')
            ->where('mahasiswa_kelas.mahasiswa_id', $mahasiswaId)
            ->findAll();
    }

    /**
     * Mendapatkan semua kelas dengan informasi mata pelajaran yang diikuti oleh mahasiswa
     * 
     * @param int $mahasiswaId ID mahasiswa
     * @return array Data kelas dengan informasi mata pelajaran
     */
    public function getKelasWithMataPelajaranByMahasiswa($mahasiswaId)
    {
        return $this->select('mahasiswa_kelas.*, kelas.nama_kelas, kelas.ruangan_id, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel, jadwal.hari, jadwal.jam_mulai, jadwal.jam_selesai, dosen.nama_lengkap as nama_dosen, dosen.gelar_depan, dosen.gelar_belakang')
            ->join('kelas', 'kelas.kelas_id = mahasiswa_kelas.kelas_id')
            ->join('jadwal', 'jadwal.jadwal_id = mahasiswa_kelas.jadwal_id')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = jadwal.mapel_id')
            ->join('dosen', 'dosen.dosen_id = jadwal.dosen_id')
            ->where('mahasiswa_kelas.mahasiswa_id', $mahasiswaId)
            ->groupBy('mahasiswa_kelas.jadwal_id')
            ->findAll();
    }

    /**
     * Mendapatkan data mahasiswa berdasarkan kelas dengan informasi absensi
     * 
     * @param int $kelasId ID kelas
     * @param int $pertemuanId ID pertemuan (opsional)
     * @return array Data mahasiswa dengan informasi absensi
     */
    public function getMahasiswaWithAbsensiByKelas($jadwalId, $pertemuanId = null)
    {
        $builder = $this->db->table($this->table);
        $builder->select('mahasiswa_kelas.*, mahasiswa.nim, mahasiswa.nama_lengkap, absensi.status, absensi.keterangan, absensi.created_at');
        $builder->join('mahasiswa', 'mahasiswa.mahasiswa_id = mahasiswa_kelas.mahasiswa_id');

        // Perbaikan join condition untuk menangani pertemuanId yang null
        if ($pertemuanId) {
            $builder->join('absensi', "absensi.mahasiswa_id = mahasiswa_kelas.mahasiswa_id AND absensi.pertemuan_id = $pertemuanId", 'left');
        } else {
            // Jika tidak ada pertemuanId yang spesifik, cukup ambil data mahasiswa tanpa absensi
            $builder->join('absensi', "absensi.mahasiswa_id = mahasiswa_kelas.mahasiswa_id", 'left');
            // Tambahkan kondisi untuk memastikan tidak ada record absensi yang diambil
            $builder->where('absensi.absensi_id IS NULL');
        }

        $builder->where('mahasiswa_kelas.jadwal_id', $jadwalId);
        $builder->orderBy('mahasiswa.nim', 'ASC');

        return $builder->get()->getResultArray();
    }

    /**
     * Batch insert mahasiswa ke kelas
     * 
     * @param array $data Array of mahasiswa_id dan kelas_id
     * @return int|bool Jumlah baris yang berhasil dimasukkan atau false jika gagal
     */
    public function batchInsert($data)
    {
        try {
            // Cek dulu apakah ada data yang duplikat
            $success = 0;
            foreach ($data as $item) {
                if (!$this->isMahasiswaTerdaftarDiKelas($item['mahasiswa_id'], $item['kelas_id'])) {
                    $this->insert($item);
                    $success++;
                }
            }
            return $success;
        } catch (\Exception $e) {
            log_message('error', 'Error saat batch insert mahasiswa ke kelas: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Pindah kelas untuk mahasiswa
     * 
     * @param int $mahasiswaId ID mahasiswa
     * @param int $oldKelasId ID kelas lama
     * @param int $newKelasId ID kelas baru
     * @return bool True jika berhasil, false jika gagal
     */
    public function pindahKelas($mahasiswaId, $oldKelasId, $newKelasId)
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Hapus dari kelas lama
            $this->where('mahasiswa_id', $mahasiswaId)
                ->where('kelas_id', $oldKelasId)
                ->delete();

            // Tambahkan ke kelas baru
            $this->insert([
                'mahasiswa_id' => $mahasiswaId,
                'kelas_id' => $newKelasId
            ]);

            $db->transCommit();
            return true;
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Error saat pindah kelas: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Mendapatkan jumlah mahasiswa dalam kelas
     * 
     * @param int $kelasId ID kelas
     * @return int Jumlah mahasiswa
     */
    public function countMahasiswaInKelas($jadwalId = null)
    {
        $builder = $this->where('jadwal_id', $jadwalId);

        return $builder->countAllResults();
    }

    /**
     * Mendapatkan daftar mahasiswa dalam kelas tertentu beserta status pengumpulan tugas mereka
     * 
     * @param int $kelasId ID kelas
     * @param int $assignmentId ID tugas
     * @return array Daftar mahasiswa dengan status submission
     */
    public function getMahasiswaByKelasWithSubmission($jadwalId, $assignmentId)
    {
        $builder = $this->db->table('mahasiswa_kelas');
        $builder->select('mahasiswa.mahasiswa_id, mahasiswa.nim, mahasiswa.nama_lengkap, 
                          submission.submission_id, submission.status, submission.submitted_at, 
                          submission.link_submission, submission.score, submission.feedback');
        $builder->join('mahasiswa', 'mahasiswa.mahasiswa_id = mahasiswa_kelas.mahasiswa_id');
        $builder->join('submission', 'submission.mahasiswa_id = mahasiswa.mahasiswa_id AND submission.assignment_id = ' . $assignmentId, 'left');
        $builder->where('mahasiswa_kelas.jadwal_id', $jadwalId);
        $builder->orderBy('mahasiswa.nim', 'ASC');

        return $builder->get()->getResultArray();
    }
}
