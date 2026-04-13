<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table            = 'mahasiswa';
    protected $primaryKey       = 'mahasiswa_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nim',
        'nama_lengkap',
        'email',
        'password',
        'no_telepon',
        'alamat',
        'jurusan_id',
        'angkatan',
        'tanggal_lahir',
        'gender',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'mahasiswa_id' => 'permit_empty|is_natural_no_zero',
        'nim'          => 'required|alpha_numeric|min_length[5]|max_length[20]|is_unique[mahasiswa.nim,mahasiswa_id,{mahasiswa_id}]',
        'nama_lengkap' => 'required|alpha_space|min_length[3]|max_length[255]',
        'email'        => 'required|valid_email|max_length[100]|is_unique[mahasiswa.email,mahasiswa_id,{mahasiswa_id}]',
        'password'     => 'permit_empty|min_length[8]|max_length[255]',
        'no_telepon'   => 'permit_empty|numeric|min_length[10]|max_length[20]',
        'alamat'       => 'permit_empty|max_length[255]',
        'jurusan_id'   => 'required|integer|is_not_unique[jurusan.jurusan_id]',
        'angkatan'     => 'required|numeric|exact_length[4]',
        'tanggal_lahir' => 'permit_empty|valid_date',
        'gender'       => 'required|in_list[L,P]',
    ];

    protected $validationMessages = [
        'mahasiswa_id' => [
            'is_natural_no_zero' => 'ID mahasiswa harus berupa angka positif',
        ],
        'nim' => [
            'required'      => 'NIM harus diisi',
            'alpha_numeric' => 'NIM hanya boleh berisi huruf dan angka',
            'min_length'    => 'NIM minimal 5 karakter',
            'max_length'    => 'NIM maksimal 20 karakter',
            'is_unique'     => 'NIM sudah digunakan',
        ],
        'nama_lengkap' => [
            'required'   => 'Nama lengkap harus diisi',
            'alpha_space' => 'Nama lengkap hanya boleh berisi huruf dan spasi',
            'min_length' => 'Nama lengkap minimal 3 karakter',
            'max_length' => 'Nama lengkap maksimal 255 karakter',
        ],
        'email' => [
            'required'    => 'Email harus diisi',
            'valid_email' => 'Format email tidak valid',
            'max_length'  => 'Email maksimal 100 karakter',
            'is_unique'   => 'Email sudah digunakan',
        ],
        'password' => [
            'min_length' => 'Password minimal 8 karakter',
            'max_length' => 'Password maksimal 255 karakter',
        ],
        'no_telepon' => [
            'numeric'    => 'No telepon harus berupa angka',
            'min_length' => 'No telepon minimal 10 karakter',
            'max_length' => 'No telepon maksimal 20 karakter',
        ],
        'jurusan_id' => [
            'required'      => 'Jurusan harus diisi',
            'integer'       => 'Jurusan harus berupa angka',
            'is_not_unique' => 'Jurusan tidak ditemukan',
        ],
        'angkatan' => [
            'required'     => 'Angkatan harus diisi',
            'numeric'      => 'Angkatan harus berupa angka',
            'exact_length' => 'Angkatan harus 4 digit (tahun)',
        ],
        'tanggal_lahir' => [
            'valid_date' => 'Format tanggal lahir tidak valid',
        ],
        'gender' => [
            'required'  => 'Jenis kelamin harus diisi',
            'in_list'   => 'Jenis kelamin harus L atau P',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Fungsi untuk hash password sebelum insert/update
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password']) && !empty($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }

    // Relationships
    public function jurusan()
    {
        return $this->belongsTo(JurusanModel::class, 'jurusan_id', 'jurusan_id');
    }

    // CRUD Functions
    public function getAllMahasiswaWithJurusan($limit = null, $offset = 0, $search = '')
    {
        $builder = $this->select('mahasiswa.*, jurusan.nama_jurusan')
            ->join('jurusan', 'jurusan.jurusan_id = mahasiswa.jurusan_id', 'left');

        if (!empty($search)) {
            $builder->groupStart()
                ->like('nim', $search)
                ->orLike('nama_lengkap', $search)
                ->orLike('email', $search)
                ->groupEnd();
        }

        // Get total count for pagination
        $total = $builder->countAllResults(false);

        if ($limit !== null) {
            $builder->limit($limit, $offset);
        }

        $mahasiswa = $builder->orderBy('mahasiswa.created_at', 'DESC')->findAll();

        return [
            'mahasiswa' => $mahasiswa,
            'total' => $total
        ];
    }

    public function getMahasiswaById($mahasiswaId)
    {
        return $this->select('mahasiswa.*, jurusan.nama_jurusan')
            ->join('jurusan', 'jurusan.jurusan_id = mahasiswa.jurusan_id', 'left')
            ->where('mahasiswa.mahasiswa_id', $mahasiswaId)
            ->first();
    }

    public function getMahasiswaByNIM($nim)
    {
        return $this->where('nim', $nim)->first();
    }

    public function insertMahasiswa($data)
    {
        return $this->insert($data);
    }

    public function updateMahasiswa($mahasiswaId, $data)
    {
        // Pastikan mahasiswa_id disertakan untuk validasi is_unique
        $data['mahasiswa_id'] = $mahasiswaId;

        // Jika password kosong, hapus dari data update
        if (isset($data['password']) && empty($data['password'])) {
            unset($data['password']);
        }

        return $this->update($mahasiswaId, $data);
    }

    public function deleteMahasiswaSafe($mahasiswaId)
    {
        // Cek relasi terlebih dahulu (absensi, submission, dll)
        $db = \Config\Database::connect();

        // Cek jika mahasiswa memiliki data di tabel absensi
        $absensiCount = $db->table('absensi')
            ->where('mahasiswa_id', $mahasiswaId)
            ->countAllResults();

        if ($absensiCount > 0) {
            return false;
        }

        // Cek jika mahasiswa memiliki data di tabel submission
        $submissionCount = $db->table('submission')
            ->where('mahasiswa_id', $mahasiswaId)
            ->countAllResults();

        if ($submissionCount > 0) {
            return false;
        }

        // Cek jika mahasiswa memiliki data di tabel nilai_akhir
        $nilaiCount = $db->table('nilai_akhir')
            ->where('mahasiswa_id', $mahasiswaId)
            ->countAllResults();

        if ($nilaiCount > 0) {
            return false;
        }

        // Jika tidak ada relasi, hapus mahasiswa
        return $this->delete($mahasiswaId);
    }

    public function getMahasiswaByFilters($filters = [])
    {
        $builder = $this->select('mahasiswa.*, jurusan.nama_jurusan')
            ->join('jurusan', 'jurusan.jurusan_id = mahasiswa.jurusan_id', 'left');

        foreach ($filters as $field => $value) {
            if (!empty($value)) {
                if ($field == 'search') {
                    $builder->groupStart()
                        ->like('nim', $value)
                        ->orLike('nama_lengkap', $value)
                        ->orLike('email', $value)
                        ->groupEnd();
                } else {
                    $builder->where("mahasiswa.$field", $value);
                }
            }
        }

        return $builder->findAll();
    }

    /**
     * Mendapatkan daftar mahasiswa yang belum terdaftar di kelas tertentu
     * 
     * @param int $kelasId ID dari kelas
     * @param int $limit Batasan jumlah data
     * @param int $offset Offset untuk paginasi
     * @param string $search Kata kunci pencarian
     * @return array Array berisi daftar mahasiswa dan total
     */
    public function getMahasiswaBelumTerdaftarDiKelas($kelasId, $limit = null, $offset = 0, $search = '')
    {
        // Subquery untuk mendapatkan ID mahasiswa yang sudah terdaftar di kelas
        $db = \Config\Database::connect();
        $subQuery = $db->table('mahasiswa_kelas')
            ->select('mahasiswa_id')
            ->where('kelas_id', $kelasId);

        // Query utama untuk mendapatkan mahasiswa yang belum terdaftar
        $builder = $this->select('mahasiswa.mahasiswa_id, mahasiswa.nim, mahasiswa.nama_lengkap, jurusan.nama_jurusan, mahasiswa.angkatan')
            ->join('jurusan', 'jurusan.jurusan_id = mahasiswa.jurusan_id', 'left')
            ->whereNotIn('mahasiswa.mahasiswa_id', $subQuery);

        // Tambahkan pencarian jika ada
        if (!empty($search)) {
            $builder->groupStart()
                ->like('mahasiswa.nim', $search)
                ->orLike('mahasiswa.nama_lengkap', $search)
                ->groupEnd();
        }

        // Hitung total untuk paginasi
        $total = $builder->countAllResults(false);

        // Terapkan limit dan offset jika ada
        if ($limit !== null) {
            $builder->limit($limit, $offset);
        }

        // Ambil data
        $result = $builder->orderBy('mahasiswa.nim', 'ASC')->findAll();

        return [
            'mahasiswa' => $result,
            'total' => $total
        ];
    }

    /**
     * Mendapatkan daftar kelas yang diikuti mahasiswa
     * 
     * @param int $mahasiswaId ID mahasiswa
     * @return array Daftar kelas yang diikuti mahasiswa
     */
    public function getKelasMahasiswa($mahasiswaId)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('mahasiswa_kelas')
            ->select('mahasiswa_kelas.id, kelas.kelas_id, kelas.nama_kelas, 
                             ruangan.nama_ruangan, ruangan.kode_ruangan')
            ->join('kelas', 'kelas.kelas_id = mahasiswa_kelas.kelas_id')
            ->join('ruangan', 'ruangan.ruangan_id = kelas.ruangan_id', 'left')
            ->where('mahasiswa_kelas.mahasiswa_id', $mahasiswaId);

        return $builder->get()->getResultArray();
    }

    /**
     * Mendapatkan daftar jadwal untuk mahasiswa berdasarkan kelas yang diikuti
     * 
     * @param int $mahasiswaId ID mahasiswa
     * @param int $semesterId ID semester (opsional)
     * @return array Daftar jadwal untuk mahasiswa
     */
    public function getJadwalMahasiswa($mahasiswaId, $semesterId = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('mahasiswa_kelas')
            ->select('jadwal.*, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel, 
                             dosen.nama_lengkap AS nama_dosen, kelas.nama_kelas,
                             ruangan.nama_ruangan, ruangan.kode_ruangan')
            ->join('kelas', 'kelas.kelas_id = mahasiswa_kelas.kelas_id')
            ->join('jadwal', 'jadwal.kelas_id = kelas.kelas_id')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = jadwal.mapel_id')
            ->join('dosen', 'dosen.dosen_id = jadwal.dosen_id')
            ->join('ruangan', 'ruangan.ruangan_id = jadwal.ruangan_id')
            ->where('mahasiswa_kelas.mahasiswa_id', $mahasiswaId);

        // Filter berdasarkan semester jika ada
        if ($semesterId) {
            $builder->where('jadwal.semester_id', $semesterId);
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Validasi login mahasiswa
     * 
     * @param string $username Email atau NIM mahasiswa
     * @param string $password Password
     * @return array|null Data mahasiswa jika berhasil login, null jika gagal
     */
    public function validateLogin($username, $password)
    {
        $mahasiswa = $this->where('email', $username)
            ->orWhere('nim', $username)
            ->first();

        if ($mahasiswa && password_verify($password, $mahasiswa['password'])) {
            // Jangan tampilkan password
            unset($mahasiswa['password']);
            return $mahasiswa;
        }

        return null;
    }
}
