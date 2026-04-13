<?php

namespace App\Models;

use CodeIgniter\Model;

class AssignmentModel extends Model
{
    protected $table            = 'assignment';
    protected $primaryKey       = 'assignment_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'mapel_id',
        'dosen_id',
        'judul',
        'deskripsi',
        'jenis_tugas',
        'instructions',
        'link_drive',
        'deadline',
        'max_score',
        'jadwal_id'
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
        'judul'       => 'required|min_length[3]|max_length[255]',
        'deskripsi'   => 'permit_empty',
        'jenis_tugas' => 'permit_empty|max_length[50]',
        'instructions' => 'permit_empty',
        'link_drive'  => 'permit_empty|valid_url',
        'deadline'    => 'required|valid_date',
        'max_score'   => 'required|integer|greater_than[0]',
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
        'link_drive' => [
            'valid_url' => 'Format URL tidak valid',
        ],
        'deadline' => [
            'required'   => 'Deadline harus diisi',
            'valid_date' => 'Format tanggal tidak valid',
        ],
        'max_score' => [
            'required'     => 'Nilai maksimal harus diisi',
            'integer'      => 'Nilai maksimal harus berupa angka',
            'greater_than' => 'Nilai maksimal harus lebih dari 0',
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

    public function submission()
    {
        return $this->hasMany(SubmissionModel::class, 'assignment_id', 'assignment_id');
    }

    /**
     * Mendapatkan tugas berdasarkan ID dengan informasi relasi
     * 
     * @param int $assignmentId ID tugas
     * @return array|null Data tugas atau null jika tidak ditemukan
     */
    public function getAssignmentById($assignmentId)
    {
        return $this->select('assignment.*, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel, dosen.nama_lengkap as nama_dosen, dosen.gelar_depan, dosen.gelar_belakang')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = assignment.mapel_id')
            ->join('dosen', 'dosen.dosen_id = assignment.dosen_id')
            ->where('assignment.assignment_id', $assignmentId)
            ->first();
    }

    /**
     * Mendapatkan tugas berdasarkan mata pelajaran
     * 
     * @param int $mapelId ID mata pelajaran
     * @param bool $activeOnly Filter hanya tugas yang masih aktif (belum deadline)
     * @return array Data tugas
     */
    public function getAssignmentsByMapel($mapelId, $activeOnly = false)
    {
        $this->select('assignment.*, dosen.nama_lengkap as nama_dosen, dosen.gelar_depan, dosen.gelar_belakang')
            ->join('dosen', 'dosen.dosen_id = assignment.dosen_id', 'left')
            ->where('assignment.mapel_id', $mapelId);

        if ($activeOnly) {
            $this->where('assignment.deadline >=', date('Y-m-d H:i:s'));
        }

        log_message('debug', 'MapelID: ' . $mapelId . ', Query: ' . $this->getLastQuery());

        return $this->orderBy('assignment.deadline', 'ASC')->findAll();
    }

    /**
     * Mendapatkan tugas berdasarkan dosen
     * 
     * @param int $dosenId ID dosen
     * @param bool $activeOnly Filter hanya tugas yang masih aktif (belum deadline)
     * @return array Data tugas
     */
    public function getAssignmentsByDosen($dosenId, $activeOnly = false)
    {
        $this->select('assignment.*, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = assignment.mapel_id')
            ->where('assignment.dosen_id', $dosenId);

        if ($activeOnly) {
            $this->where('assignment.deadline >=', date('Y-m-d H:i:s'));
        }

        return $this->orderBy('assignment.deadline', 'ASC')->findAll();
    }

    /**
     * Insert tugas baru dengan validasi
     * 
     * @param array $data Data tugas
     * @return int|bool ID tugas baru atau false jika gagal
     */
    public function insertAssignment($data)
    {
        // Validasi deadline format
        if (!isset($data['deadline']) || !strtotime($data['deadline'])) {
            $this->validation = \Config\Services::validation();
            $this->validation->setError('deadline', 'Format deadline tidak valid');
            return false;
        }

        // Validasi max_score
        if (!isset($data['max_score']) || !is_numeric($data['max_score']) || $data['max_score'] <= 0) {
            $this->validation = \Config\Services::validation();
            $this->validation->setError('max_score', 'Nilai maksimal harus lebih dari 0');
            return false;
        }

        return $this->insert($data);
    }

    /**
     * Update tugas dengan validasi
     * 
     * @param int $assignmentId ID tugas
     * @param array $data Data tugas
     * @return bool True jika berhasil, false jika gagal
     */
    public function updateAssignment($assignmentId, $data)
    {
        // Validasi deadline format jika ada
        if (isset($data['deadline']) && !strtotime($data['deadline'])) {
            $this->validation = \Config\Services::validation();
            $this->validation->setError('deadline', 'Format deadline tidak valid');
            return false;
        }

        // Validasi max_score jika ada
        if (isset($data['max_score']) && (!is_numeric($data['max_score']) || $data['max_score'] <= 0)) {
            $this->validation = \Config\Services::validation();
            $this->validation->setError('max_score', 'Nilai maksimal harus lebih dari 0');
            return false;
        }

        return $this->update($assignmentId, $data);
    }

    /**
     * Hapus tugas dengan validasi keamanan
     * 
     * @param int $assignmentId ID tugas
     * @param int $dosenId ID dosen (untuk validasi kepemilikan)
     * @return bool True jika berhasil, false jika gagal
     */
    public function deleteAssignmentSafe($assignmentId, $dosenId)
    {
        // Cek kepemilikan
        $assignment = $this->find($assignmentId);
        if (!$assignment) {
            $this->validation = \Config\Services::validation();
            $this->validation->setError('id', 'Tugas tidak ditemukan');
            return false;
        }

        if ($assignment['dosen_id'] != $dosenId) {
            $this->validation = \Config\Services::validation();
            $this->validation->setError('dosen_id', 'Anda tidak berhak menghapus tugas ini');
            return false;
        }

        // Cek apakah sudah ada submission
        $db = \Config\Database::connect();
        $submissionCount = $db->table('submission')
            ->where('assignment_id', $assignmentId)
            ->countAllResults();

        if ($submissionCount > 0) {
            // Jika sudah ada submission, tidak boleh dihapus
            $this->validation = \Config\Services::validation();
            $this->validation->setError('assignment_id', 'Tugas ini sudah memiliki submission, tidak dapat dihapus');
            return false;
        }

        return $this->delete($assignmentId);
    }

    /**
     * Mendapatkan tugas aktif untuk dashboard
     * 
     * @param int $dosenId ID dosen
     * @param int $limit Batas jumlah data
     * @return array Data tugas aktif
     */
    public function getActiveAssignmentsForDashboard($dosenId, $limit = 5)
    {
        return $this->select('assignment.*, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = assignment.mapel_id')
            ->where('assignment.dosen_id', $dosenId)
            ->where('assignment.deadline >=', date('Y-m-d'))
            ->orderBy('assignment.deadline', 'ASC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Mendapatkan tugas-tugas yang harus dikerjakan oleh mahasiswa berdasarkan kelas yang diikuti
     * 
     * @param int $mahasiswaId ID mahasiswa
     * @param bool $activeOnly Filter hanya tugas yang aktif (belum deadline)
     * @param bool $withSubmissionStatus Sertakan status pengumpulan
     * @param bool $onlyNotSubmitted Filter hanya tugas yang belum dikumpulkan
     * @return array Data tugas untuk mahasiswa
     */
    public function getAssignmentsForMahasiswa($mahasiswaId, $activeOnly = false, $withSubmissionStatus = false, $onlyNotSubmitted = false)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('assignment');

        // Select dan join tabel yang diperlukan
        $builder->select('assignment.*, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel, 
                      dosen.nama_lengkap as nama_dosen, dosen.gelar_depan, dosen.gelar_belakang,
                      submission.submission_id, submission.status as submission_status, 
                      submission.submitted_at as submission_date, submission.score, submission.feedback')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = assignment.mapel_id')
            ->join('dosen', 'dosen.dosen_id = assignment.dosen_id')
            ->join('jadwal', 'jadwal.mapel_id = assignment.mapel_id', 'inner')
            ->join('mahasiswa_kelas', 'mahasiswa_kelas.jadwal_id = jadwal.jadwal_id', 'inner')
            // Left join dengan submission untuk cek status pengumpulan
            ->join('submission', 'submission.assignment_id = assignment.assignment_id AND submission.mahasiswa_id = ' . $mahasiswaId, 'left');

        // Filter berdasarkan mahasiswa
        $builder->where('mahasiswa_kelas.mahasiswa_id', $mahasiswaId);

        // Filter assignment aktif jika diperlukan
        if ($activeOnly) {
            $builder->where('assignment.deadline >=', date('Y-m-d H:i:s'));
        }

        // Filter hanya yang belum dikumpulkan jika diperlukan
        if ($onlyNotSubmitted) {
            $builder->where('submission.submission_id IS NULL');
        }

        // Menghindari duplikasi
        $builder->groupBy('assignment.assignment_id');

        // Urutkan berdasarkan deadline
        $builder->orderBy('assignment.deadline', 'ASC');

        $assignments = $builder->get()->getResultArray();

        // Tambahkan informasi days_left dan deadline_label
        foreach ($assignments as &$assignment) {
            // Default submission status jika tidak ada submission
            if (empty($assignment['submission_id'])) {
                $assignment['submission_status'] = 'not_submitted';
                $assignment['submission_date'] = null;
                $assignment['score'] = null;
                $assignment['feedback'] = null;
            }

            // Hitung hari tersisa
            $deadline = new \DateTime($assignment['deadline']);
            $today = new \DateTime();
            $interval = $today->diff($deadline);
            $assignment['days_left'] = $deadline >= $today ? $interval->days : -$interval->days;

            // Set label deadline
            if ($deadline->format('Y-m-d') == $today->format('Y-m-d')) {
                $assignment['deadline_label'] = 'Deadline Hari Ini';
            } elseif ($deadline > $today) {
                $assignment['deadline_label'] = $assignment['days_left'] . ' Hari Lagi';
            } else {
                $assignment['deadline_label'] = 'Sudah Lewat';
            }
        }

        return $assignments;
    }

    /**
     * Mendapatkan detail assignment dengan informasi status submission untuk mahasiswa tertentu
     * 
     * @param int $assignmentId ID assignment
     * @param int $mahasiswaId ID mahasiswa
     * @return array|null Data assignment dengan status submission
     */
    public function getAssignmentDetailForMahasiswa($assignmentId, $mahasiswaId)
    {
        // Dapatkan detail assignment
        $assignment = $this->select('assignment.*, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel, 
                                  dosen.nama_lengkap as nama_dosen, dosen.gelar_depan, dosen.gelar_belakang')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = assignment.mapel_id')
            ->join('dosen', 'dosen.dosen_id = assignment.dosen_id')
            ->where('assignment.assignment_id', $assignmentId)
            ->first();

        if (!$assignment) {
            return null;
        }

        // Verifikasi bahwa mahasiswa berhak mengakses tugas ini (berada di kelas yang sama)
        $db = \Config\Database::connect();
        $isEligible = $db->table('mahasiswa_kelas')
            ->join('jadwal', 'jadwal.kelas_id = mahasiswa_kelas.kelas_id')
            ->where('mahasiswa_kelas.mahasiswa_id', $mahasiswaId)
            ->where('jadwal.mapel_id', $assignment['mapel_id'])
            ->countAllResults() > 0;

        if (!$isEligible) {
            return null; // Mahasiswa tidak berhak mengakses assignment ini
        }

        // Cek status submission
        $submissionModel = new \App\Models\SubmissionModel();
        $submission = $submissionModel->where('assignment_id', $assignmentId)
            ->where('mahasiswa_id', $mahasiswaId)
            ->first();

        if ($submission) {
            $assignment['submission_status'] = $submission['status'];
            $assignment['submission_date'] = $submission['submitted_at'];
            $assignment['submission_id'] = $submission['submission_id'];
            $assignment['link_submission'] = $submission['link_submission'];
            $assignment['catatan'] = $submission['catatan'];
            $assignment['score'] = $submission['score'];
            $assignment['feedback'] = $submission['feedback'];
        } else {
            $assignment['submission_status'] = 'not_submitted';
            $assignment['submission_date'] = null;
            $assignment['submission_id'] = null;
            $assignment['link_submission'] = null;
            $assignment['catatan'] = null;
            $assignment['score'] = null;
            $assignment['feedback'] = null;
        }

        // Hitung hari tersisa
        $deadline = new \DateTime($assignment['deadline']);
        $today = new \DateTime();
        $interval = $today->diff($deadline);
        $assignment['days_left'] = $deadline >= $today ? $interval->days : -$interval->days;

        // Set label deadline
        if ($deadline->format('Y-m-d') == $today->format('Y-m-d')) {
            $assignment['deadline_label'] = 'Deadline Hari Ini';
        } elseif ($deadline > $today) {
            $assignment['deadline_label'] = $assignment['days_left'] . ' Hari Lagi';
        } else {
            $assignment['deadline_label'] = 'Sudah Lewat';
        }

        return $assignment;
    }
}
