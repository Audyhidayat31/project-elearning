<?php

namespace App\Models;

use CodeIgniter\Model;

class DosenModel extends Model
{
    protected $table            = 'dosen';
    protected $primaryKey       = 'dosen_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nip',
        'nama_lengkap',
        'gelar_depan',
        'gender',
        'gelar_belakang',
        'tanggal_lahir',
        'email',
        'password',
        'no_telepon',
        'alamat',
        'fakultas_id',
        'jurusan_id',
        'spesialisasi'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'nip'          => 'required|alpha_numeric|min_length[5]|max_length[50]|is_unique[dosen.nip,dosen_id,{dosen_id}]',
        'nama_lengkap' => 'required|alpha_space|min_length[3]|max_length[255]',
        'gelar_depan'  => 'permit_empty|alpha_numeric_punct|max_length[50]',
        'gelar_belakang' => 'permit_empty|alpha_numeric_punct|max_length[50]',
        'tanggal_lahir' => 'permit_empty|valid_date',
        'email'        => 'required|valid_email|max_length[100]|is_unique[dosen.email,dosen_id,{dosen_id}]',
        'password'     => 'required|min_length[8]',
        'no_telepon'   => 'permit_empty|numeric|min_length[10]|max_length[20]',
        'alamat'       => 'permit_empty',
        'fakultas_id'  => 'required|integer|is_not_unique[fakultas.fakultas_id]',
        'jurusan_id'   => 'required|integer|is_not_unique[jurusan.jurusan_id]',
        'spesialisasi' => 'permit_empty|max_length[255]',
        'gender'       => 'permit_empty|in_list[L,P]'
    ];

    protected $validationMessages = [
        'nip' => [
            'required'      => 'NIP harus diisi',
            'alpha_numeric' => 'NIP hanya boleh berisi huruf dan angka',
            'min_length'    => 'NIP minimal 5 karakter',
            'max_length'    => 'NIP maksimal 50 karakter',
            'is_unique'     => 'NIP sudah digunakan',
        ],
        'nama_lengkap' => [
            'required'    => 'Nama lengkap harus diisi',
            'alpha_space' => 'Nama lengkap hanya boleh berisi huruf dan spasi',
            'min_length'  => 'Nama lengkap minimal 3 karakter',
            'max_length'  => 'Nama lengkap maksimal 255 karakter',
        ],
        'gelar_depan' => [
            'alpha_numeric_punct' => 'Gelar depan hanya boleh berisi huruf, angka, dan karakter khusus',
            'max_length'  => 'Gelar depan maksimal 50 karakter',
        ],
        'gelar_belakang' => [
            'alpha_numeric_punct' => 'Gelar belakang hanya boleh berisi huruf, angka, dan karakter khusus',
            'max_length'  => 'Gelar belakang maksimal 50 karakter',
        ],
        'tanggal_lahir' => [
            'valid_date' => 'Format tanggal lahir tidak valid',
        ],
        'email' => [
            'required'    => 'Email harus diisi',
            'valid_email' => 'Format email tidak valid',
            'max_length'  => 'Email maksimal 100 karakter',
            'is_unique'   => 'Email sudah digunakan',
        ],
        'password' => [
            'required'   => 'Password harus diisi',
            'min_length' => 'Password minimal 8 karakter',
        ],
        'no_telepon' => [
            'numeric'    => 'Nomor telepon hanya boleh berisi angka',
            'min_length' => 'Nomor telepon minimal 10 karakter',
            'max_length' => 'Nomor telepon maksimal 20 karakter',
        ],
        'fakultas_id' => [
            'required'      => 'Fakultas harus diisi',
            'integer'       => 'Fakultas harus berupa angka',
            'is_not_unique' => 'Fakultas tidak ditemukan',
        ],
        'jurusan_id' => [
            'required'      => 'Jurusan harus diisi',
            'integer'       => 'Jurusan harus berupa angka',
            'is_not_unique' => 'Jurusan tidak ditemukan',
        ],
        'spesialisasi' => [
            'max_length' => 'Spesialisasi maksimal 255 karakter',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['hashPassword'];
    protected $beforeUpdate   = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_BCRYPT);
        }

        return $data;
    }

    // Relationships
    public function jadwal()
    {
        return $this->hasMany(JadwalModel::class, 'dosen_id', 'dosen_id');
    }

    public function fakultas()
    {
        return $this->belongsTo(FakultasModel::class, 'fakultas_id', 'fakultas_id');
    }

    public function jurusan()
    {
        return $this->belongsTo(JurusanModel::class, 'jurusan_id', 'jurusan_id');
    }

    public function assignment()
    {
        return $this->hasMany(AssignmentModel::class, 'dosen_id', 'dosen_id');
    }

    // Fungsi untuk mendapatkan semua dosen dengan relasi fakultas dan jurusan
    public function getAllDosenWithRelations()
    {
        return $this->select('dosen.*, fakultas.nama_fakultas, jurusan.nama_jurusan')
            ->join('fakultas', 'fakultas.fakultas_id = dosen.fakultas_id', 'left')
            ->join('jurusan', 'jurusan.jurusan_id = dosen.jurusan_id', 'left')
            ->findAll();
    }

    // Fungsi untuk mendapatkan dosen berdasarkan ID dengan relasi fakultas dan jurusan
    public function getDosenById($dosenId)
    {
        return $this->select('dosen.*, fakultas.nama_fakultas, jurusan.nama_jurusan')
            ->join('fakultas', 'fakultas.fakultas_id = dosen.fakultas_id', 'left')
            ->join('jurusan', 'jurusan.jurusan_id = dosen.jurusan_id', 'left')
            ->where('dosen.dosen_id', $dosenId)
            ->first();
    }

    /**
     * Update hanya field tertentu dari data dosen
     * Berguna untuk partial update saat tidak semua field diisi
     */
    public function updateFields($id, $data)
    {
        // Ambil dosen yang ada
        $existingDosen = $this->find($id);
        if (!$existingDosen) {
            return false;
        }

        // Tambahkan dosen_id ke data untuk validasi placeholder
        $data['dosen_id'] = $id;

        // Siapkan validasi khusus untuk update
        $validationRules = [];

        // Hanya validasi field yang ada dalam request
        foreach ($data as $field => $value) {
            if (isset($this->validationRules[$field])) {
                $validationRules[$field] = $this->validationRules[$field];
            }
        }

        // Pastikan dosen_id selalu ada
        $validationRules['dosen_id'] = 'permit_empty';

        // Hapus validasi password jika tidak diupdate
        if (!isset($data['password']) || empty($data['password'])) {
            unset($validationRules['password']);
            unset($data['password']);  // Pastikan password kosong tidak diproses
        }

        // Simpan aturan validasi asli
        $origRules = $this->validationRules;

        // Set aturan validasi yang sesuai
        $this->validationRules = $validationRules;

        // Simpan data dengan save standard
        $result = $this->save($data);

        // Kembalikan aturan validasi asli
        $this->validationRules = $origRules;

        return $result;
    }

    /**
     * Menyimpan data dosen baru dengan validasi yang benar
     * 
     * @param array $data Data dosen yang akan disimpan
     * @return bool True jika berhasil disimpan, false jika gagal
     */
    public function saveDosenWithValidation($data)
    {
        // Validasi manual untuk nip dan email unik
        $builder = $this->db->table($this->table);

        // Cek NIP unik
        $checkNIP = $builder->where('nip', $data['nip'])->get()->getRowArray();
        if ($checkNIP) {
            $this->validation = \Config\Services::validation();
            $this->validation->setError('nip', 'NIP sudah digunakan');
            return false;
        }

        // Cek Email unik
        $checkEmail = $builder->where('email', $data['email'])->get()->getRowArray();
        if ($checkEmail) {
            $this->validation = \Config\Services::validation();
            $this->validation->setError('email', 'Email sudah digunakan');
            return false;
        }

        try {
            return $this->insert($data);
        } catch (\Exception $e) {
            log_message('error', 'Error saat menyimpan dosen: ' . $e->getMessage());
            $this->validation = \Config\Services::validation();
            $this->validation->setError('database', $e->getMessage());
            return false;
        }
    }

    /**
     * Update data dosen dengan validasi dan penanganan password
     * 
     * @param int $dosenId ID dosen
     * @param array $data Data dosen yang akan diupdate
     * @return bool True jika berhasil diupdate, false jika gagal
     */
    public function updateDosenWithValidation($dosenId, $data)
    {
        // Tambahkan dosen_id ke data untuk validasi placeholder
        $data['dosen_id'] = $dosenId;

        // Validasi manual untuk nip dan email unik
        $builder = $this->db->table($this->table);

        // Cek NIP unik kecuali dosen ini
        if (isset($data['nip'])) {
            $checkNIP = $builder->where('nip', $data['nip'])
                ->where('dosen_id !=', $dosenId)
                ->get()->getRowArray();
            if ($checkNIP) {
                $this->validation = \Config\Services::validation();
                $this->validation->setError('nip', 'NIP sudah digunakan');
                return false;
            }
        }

        // Cek Email unik kecuali dosen ini
        if (isset($data['email'])) {
            $checkEmail = $builder->where('email', $data['email'])
                ->where('dosen_id !=', $dosenId)
                ->get()->getRowArray();
            if ($checkEmail) {
                $this->validation = \Config\Services::validation();
                $this->validation->setError('email', 'Email sudah digunakan');
                return false;
            }
        }

        // Hapus password jika kosong
        if (isset($data['password']) && empty($data['password'])) {
            unset($data['password']);
        }

        try {
            return $this->update($dosenId, $data);
        } catch (\Exception $e) {
            log_message('error', 'Error saat update dosen: ' . $e->getMessage());
            $this->validation = \Config\Services::validation();
            $this->validation->setError('database', $e->getMessage());
            return false;
        }
    }

    /**
     * Menghapus data dosen dengan pengecekan relasi
     * 
     * @param int $dosenId ID dosen
     * @return bool True jika berhasil dihapus, false jika gagal
     */
    public function deleteDosenSafe($dosenId)
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Cek apakah dosen memiliki jadwal
            $jadwalCount = $db->table('jadwal')->where('dosen_id', $dosenId)->countAllResults();

            // Cek apakah dosen memiliki assignment/tugas
            $assignmentCount = $db->table('assignment')->where('dosen_id', $dosenId)->countAllResults();

            // Cek apakah dosen memiliki materi
            $materiCount = $db->table('materi')->where('dosen_id', $dosenId)->countAllResults();

            // Jika ada data terkait, batalkan penghapusan
            if ($jadwalCount > 0 || $assignmentCount > 0 || $materiCount > 0) {
                $db->transRollback();
                return false;
            }

            // Jika tidak ada relasi, hapus dosen
            $this->delete($dosenId);
            $db->transCommit();
            return true;
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Error saat menghapus dosen: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Mendapatkan dosen dengan jadwal mengajar
     * 
     * @param int $dosenId ID dosen
     * @return array Data dosen dengan jadwal mengajar
     */
    public function getDosenWithJadwal($dosenId)
    {
        // Ambil data dosen
        $dosen = $this->getDosenById($dosenId);

        if (!$dosen) {
            return null;
        }

        // Ambil jadwal mengajar
        $jadwalModel = new \App\Models\JadwalModel();
        $jadwal = $jadwalModel->select('jadwal.*, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel, kelas.nama_kelas, ruangan.nama_ruangan')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = jadwal.mapel_id')
            ->join('kelas', 'kelas.kelas_id = jadwal.kelas_id')
            ->join('ruangan', 'ruangan.ruangan_id = jadwal.ruangan_id')
            ->where('jadwal.dosen_id', $dosenId)
            ->findAll();

        $dosen['jadwal_mengajar'] = $jadwal;

        return $dosen;
    }

    /**
     * Mendapatkan data dashboard dosen lengkap dengan relasi
     * 
     * @param int $dosenId ID dosen
     * @return array Data dosen dengan relasi untuk dashboard
     */
    public function getDashboardData($dosenId)
    {
        try {
            $db = \Config\Database::connect();
            $builder = $db->table($this->table);

            // Get dosen data
            $dosen = $this->getDosenById($dosenId);

            if (!$dosen) {
                return null;
            }

            // Get jadwal mengajar
            $jadwalModel = new \App\Models\JadwalModel();
            $jadwal = $jadwalModel->getJadwalByDosen($dosenId);

            // Get materi
            $materiModel = new \App\Models\MateriModel();
            $materi = $materiModel->select('materi.*, mata_pelajaran.nama_mapel')
                ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = materi.mapel_id')
                ->where('materi.dosen_id', $dosenId)
                ->orderBy('materi.created_at', 'DESC')
                ->findAll(5);

            // Get tugas
            $assignmentModel = new \App\Models\AssignmentModel();
            $tugas = $assignmentModel->select('assignment.*, mata_pelajaran.nama_mapel')
                ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = assignment.mapel_id')
                ->where('assignment.dosen_id', $dosenId)
                ->orderBy('assignment.deadline', 'ASC')
                ->findAll(5);

            // Count total mahasiswa yang diajar
            $totalMahasiswa = $db->query("
                SELECT COUNT(DISTINCT mhs.mahasiswa_id) as total 
                FROM jadwal j
                JOIN mahasiswa_kelas mk ON j.kelas_id = mk.kelas_id
                JOIN mahasiswa mhs ON mk.mahasiswa_id = mhs.mahasiswa_id
                WHERE j.dosen_id = ?
            ", [$dosenId])->getRow()->total;

            // Hitung total kelas yang diajar
            $totalKelas = $jadwalModel->where('dosen_id', $dosenId)->countAllResults();

            return [
                'dosen' => $dosen,
                'jadwal' => $jadwal,
                'materi' => $materi,
                'tugas' => $tugas,
                'total_mahasiswa' => $totalMahasiswa,
                'total_kelas' => $totalKelas
            ];
        } catch (\Exception $e) {
            log_message('error', 'Error saat mengambil data dashboard dosen: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Mengambil data dosen berdasarkan username (email atau NIP)
     * Berguna untuk proses login
     * 
     * @param string $username Email atau NIP dosen
     * @return array|null Data dosen jika ditemukan, null jika tidak
     */
    public function getDosenByUsername($username)
    {
        return $this->where('email', $username)
            ->orWhere('nip', $username)
            ->first();
    }

    /**
     * Validasi login dosen
     * 
     * @param string $username Email atau NIP dosen
     * @param string $password Password
     * @return array|null Data dosen jika berhasil, null jika gagal
     */
    public function validateLogin($username, $password)
    {
        $dosen = $this->getDosenByUsername($username);

        if ($dosen && password_verify($password, $dosen['password'])) {
            // Jangan tampilkan password
            unset($dosen['password']);
            return $dosen;
        }

        return null;
    }

    /**
     * Update password dosen
     * 
     * @param int $dosenId ID dosen
     * @param string $newPassword Password baru
     * @return bool True jika berhasil, false jika gagal
     */
    public function updatePassword($dosenId, $newPassword)
    {
        return $this->update($dosenId, [
            'password' => password_hash($newPassword, PASSWORD_BCRYPT)
        ]);
    }
}
