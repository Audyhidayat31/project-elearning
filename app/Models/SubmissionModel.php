<?php

namespace App\Models;

use CodeIgniter\Model;

class SubmissionModel extends Model
{
    protected $table            = 'submission';
    protected $primaryKey       = 'submission_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'assignment_id',
        'mahasiswa_id',
        'link_submission',
        'catatan',
        'submitted_at',
        'score',
        'feedback',
        'status'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'assignment_id' => 'required|integer|is_not_unique[assignment.assignment_id]',
        'mahasiswa_id'  => 'required|integer|is_not_unique[mahasiswa.mahasiswa_id]',
        'link_submission' => 'required|valid_url|max_length[255]',
        'catatan'       => 'permit_empty',
        'submitted_at'  => 'required|valid_date',
        'score'         => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'feedback'      => 'permit_empty',
        'status'        => 'required|in_list[submitted,graded,late]',
    ];

    protected $validationMessages = [
        'assignment_id' => [
            'required'      => 'Assignment ID harus diisi',
            'integer'       => 'Assignment ID harus berupa angka',
            'is_not_unique' => 'Assignment tidak ditemukan',
        ],
        'mahasiswa_id' => [
            'required'      => 'Mahasiswa ID harus diisi',
            'integer'       => 'Mahasiswa ID harus berupa angka',
            'is_not_unique' => 'Mahasiswa tidak ditemukan',
        ],
        'link_submission' => [
            'required'   => 'Link submission harus diisi',
            'valid_url'  => 'Format URL tidak valid',
            'max_length' => 'Link submission maksimal 255 karakter',
        ],
        'submitted_at' => [
            'required'   => 'Waktu submit harus diisi',
            'valid_date' => 'Format tanggal tidak valid',
        ],
        'score' => [
            'numeric'              => 'Nilai harus berupa angka',
            'greater_than_equal_to' => 'Nilai minimal 0',
            'less_than_equal_to'   => 'Nilai maksimal 100',
        ],
        'status' => [
            'required' => 'Status harus diisi',
            'in_list'  => 'Status harus salah satu dari: submitted, graded, late',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Relationships
    public function assignment()
    {
        return $this->belongsTo(AssignmentModel::class, 'assignment_id', 'assignment_id');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(MahasiswaModel::class, 'mahasiswa_id', 'mahasiswa_id');
    }

    /**
     * Mendapatkan submission berdasarkan ID dengan informasi mahasiswa dan assignment
     * 
     * @param int $submissionId ID submission
     * @return array|null Data submission atau null jika tidak ditemukan
     */
    public function getSubmissionById($submissionId)
    {
        return $this->select('submission.*, 
                            mahasiswa.nama_lengkap as nama_mahasiswa, mahasiswa.nim,
                            assignment.judul as judul_assignment')
            ->join('mahasiswa', 'mahasiswa.mahasiswa_id = submission.mahasiswa_id')
            ->join('assignment', 'assignment.assignment_id = submission.assignment_id')
            ->where('submission.submission_id', $submissionId)
            ->first();
    }

    /**
     * Mendapatkan submissions untuk assignment tertentu
     * 
     * @param int $assignmentId ID assignment
     * @return array Data submissions
     */
    public function getSubmissionsByAssignment($assignmentId)
    {
        return $this->select('submission.*, 
                            mahasiswa.nama_lengkap as nama_mahasiswa, mahasiswa.nim')
            ->join('mahasiswa', 'mahasiswa.mahasiswa_id = submission.mahasiswa_id')
            ->where('submission.assignment_id', $assignmentId)
            ->orderBy('submission.submitted_at', 'DESC')
            ->findAll();
    }

    /**
     * Mendapatkan submissions untuk mahasiswa tertentu
     * 
     * @param int $mahasiswaId ID mahasiswa
     * @return array Data submissions
     */
    public function getSubmissionsByMahasiswa($mahasiswaId)
    {
        return $this->select('submission.*, 
                            assignment.judul as judul_assignment, 
                            assignment.deadline, 
                            assignment.max_score')
            ->join('assignment', 'assignment.assignment_id = submission.assignment_id')
            ->where('submission.mahasiswa_id', $mahasiswaId)
            ->orderBy('submission.submitted_at', 'DESC')
            ->findAll();
    }

    /**
     * Menyimpan data submission baru dengan validasi
     * 
     * @param array $data Data submission
     * @return int|bool ID submission baru atau false jika gagal
     */
    public function saveSubmission($data)
    {
        // Set status berdasarkan deadline
        if (!isset($data['status'])) {
            // Ambil deadline assignment
            $assignmentModel = new AssignmentModel();
            $assignment = $assignmentModel->find($data['assignment_id']);

            if ($assignment) {
                $deadline = strtotime($assignment['deadline']);
                $submitTime = strtotime($data['submitted_at'] ?? date('Y-m-d H:i:s'));

                if ($submitTime > $deadline) {
                    $data['status'] = 'late';
                } else {
                    $data['status'] = 'submitted';
                }
            } else {
                $data['status'] = 'submitted';
            }
        }

        // Cek apakah mahasiswa sudah submit untuk assignment ini
        $existingSubmission = $this->where('assignment_id', $data['assignment_id'])
            ->where('mahasiswa_id', $data['mahasiswa_id'])
            ->first();

        if ($existingSubmission) {
            // Update submission yang ada
            return $this->update($existingSubmission['submission_id'], $data);
        } else {
            // Tambah baru
            return $this->insert($data);
        }
    }

    /**
     * Memberi nilai pada submission
     * 
     * @param int $submissionId ID submission
     * @param float $score Nilai
     * @param string $feedback Feedback untuk mahasiswa
     * @return bool True jika berhasil, false jika gagal
     */
    public function gradeSubmission($submissionId, $score, $feedback = '')
    {
        return $this->update($submissionId, [
            'score' => $score,
            'feedback' => $feedback,
            'status' => 'graded'
        ]);
    }

    /**
     * Menghapus submission dengan validasi keamanan
     * 
     * @param int $submissionId ID submission
     * @param int $mahasiswaId ID mahasiswa (untuk validasi kepemilikan)
     * @return bool True jika berhasil, false jika gagal
     */
    public function deleteSubmissionSafe($submissionId, $mahasiswaId)
    {
        // Cek kepemilikan
        $submission = $this->find($submissionId);
        if (!$submission || $submission['mahasiswa_id'] != $mahasiswaId) {
            return false;
        }

        // Cek status, jika sudah dinilai tidak boleh dihapus
        if ($submission['status'] == 'graded') {
            return false;
        }

        return $this->delete($submissionId);
    }

    /**
     * Mendapatkan statistik pengumpulan tugas untuk dashboard dosen berdasarkan jadwal
     * 
     * @param int $jadwal_id ID jadwal
     * @return array Data statistik (total_mahasiswa, total_assignments, submitted, late, graded, not_submitted, avg_score, persentase_submitted)
     */
    public function getSubmissionStats($jadwal_id)
    {
        $db = \Config\Database::connect();

        // Mendapatkan data jadwal
        $jadwal = $db->table('jadwal')->where('jadwal_id', $jadwal_id)->get()->getRowArray();
        if (!$jadwal) {
            return [
                'total_mahasiswa' => 0,
                'total_assignments' => 0,
                'submitted' => 0,
                'late' => 0,
                'graded' => 0,
                'not_submitted' => 0,
                'avg_score' => 0,
                'persentase_submitted' => 0
            ];
        }

        // Dapatkan jumlah mahasiswa yang terdaftar di kelas pada jadwal ini
        $builder = $db->table('mahasiswa_kelas');
        $builder->where('jadwal_id', $jadwal_id);
        $totalMahasiswa = $builder->countAllResults();

        if ($totalMahasiswa == 0) {
            return [
                'total_mahasiswa' => 0,
                'total_assignments' => 0,
                'submitted' => 0,
                'late' => 0,
                'graded' => 0,
                'not_submitted' => 0,
                'avg_score' => 0,
                'persentase_submitted' => 0
            ];
        }

        // Dapatkan semua assignment untuk jadwal ini
        $assignments = $db->table('assignment')
            ->where('jadwal_id', $jadwal_id)
            ->get()->getResultArray();

        $totalAssignments = count($assignments);
        if ($totalAssignments == 0) {
            return [
                'total_mahasiswa' => $totalMahasiswa,
                'total_assignments' => 0,
                'submitted' => 0,
                'late' => 0,
                'graded' => 0,
                'not_submitted' => 0,
                'avg_score' => 0,
                'persentase_submitted' => 0
            ];
        }

        // Kumpulkan semua ID assignment
        $assignmentIds = array_column($assignments, 'assignment_id');

        // Dapatkan statistik submission untuk semua assignment dalam jadwal ini
        $submitted = $this->whereIn('assignment_id', $assignmentIds)
            ->where('status', 'submitted')
            ->countAllResults();

        $late = $this->whereIn('assignment_id', $assignmentIds)
            ->where('status', 'late')
            ->countAllResults();

        $graded = $this->whereIn('assignment_id', $assignmentIds)
            ->where('status', 'graded')
            ->countAllResults();

        $totalSubmitted = $submitted + $late + $graded;

        // Total potensial submission = jumlah mahasiswa × jumlah tugas
        $totalPotentialSubmissions = $totalMahasiswa * $totalAssignments;
        $notSubmitted = $totalPotentialSubmissions - $totalSubmitted;

        // Hitung rata-rata nilai untuk submission yang sudah dinilai
        $avgScore = 0;
        if ($graded > 0) {
            $avgScore = $this->selectAvg('score')
                ->whereIn('assignment_id', $assignmentIds)
                ->where('status', 'graded')
                ->first()['score'] ?? 0;
            $avgScore = round($avgScore, 2);
        }

        // Hitung persentase submission
        $persentaseSubmitted = 0;
        if ($totalPotentialSubmissions > 0) {
            $persentaseSubmitted = round(($totalSubmitted / $totalPotentialSubmissions) * 100);
        }

        return [
            'total_mahasiswa' => $totalMahasiswa,
            'total_assignments' => $totalAssignments,
            'submitted' => $submitted,
            'late' => $late,
            'graded' => $graded,
            'not_submitted' => $notSubmitted,
            'avg_score' => $avgScore,
            'persentase_submitted' => $persentaseSubmitted
        ];
    }

    /**
     * Mendapatkan submission berdasarkan mahasiswa dan assignment
     * 
     * @param int $mahasiswaId ID mahasiswa
     * @param int $assignmentId ID assignment
     * @return array|null Data submission atau null jika tidak ditemukan
     */
    public function getSubmissionByMahasiswaAndAssignment($mahasiswaId, $assignmentId)
    {
        return $this->select('submission.*, assignment.judul, assignment.deadline, assignment.max_score')
            ->join('assignment', 'assignment.assignment_id = submission.assignment_id', 'left')
            ->where('submission.mahasiswa_id', $mahasiswaId)
            ->where('submission.assignment_id', $assignmentId)
            ->first();
    }

    /**
     * Mendapatkan submission berdasarkan mahasiswa dan assignment dengan informasi lengkap
     * 
     * @param int $mahasiswaId ID mahasiswa
     * @param int $assignmentId ID assignment
     * @return array|null Data submission atau null jika tidak ditemukan
     */
    public function getDetailedSubmissionByMahasiswaAndAssignment($mahasiswaId, $assignmentId)
    {
        return $this->select('submission.*, assignment.judul, assignment.deadline, assignment.max_score, 
                            assignment.deskripsi, assignment.instructions, assignment.jenis_tugas,
                            mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel,
                            dosen.nama_lengkap as nama_dosen, dosen.gelar_depan, dosen.gelar_belakang')
            ->join('assignment', 'assignment.assignment_id = submission.assignment_id')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = assignment.mapel_id')
            ->join('dosen', 'dosen.dosen_id = assignment.dosen_id')
            ->where('submission.mahasiswa_id', $mahasiswaId)
            ->where('submission.assignment_id', $assignmentId)
            ->first();
    }

    /**
     * Mendapatkan semua submission dari mahasiswa dengan informasi assignment
     * 
     * @param int $mahasiswaId ID mahasiswa
     * @return array Data semua submission dari mahasiswa
     */
    public function getAllSubmissionsByMahasiswa($mahasiswaId)
    {
        return $this->select('submission.*, 
                           assignment.judul, assignment.mapel_id, assignment.deadline, assignment.max_score,
                           mata_pelajaran.nama_mapel,
                           dosen.nama_lengkap as nama_dosen, dosen.gelar_depan, dosen.gelar_belakang')
            ->join('assignment', 'assignment.assignment_id = submission.assignment_id')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = assignment.mapel_id')
            ->join('dosen', 'dosen.dosen_id = assignment.dosen_id')
            ->where('submission.mahasiswa_id', $mahasiswaId)
            ->orderBy('submission.submitted_at', 'DESC')
            ->findAll();
    }

    /**
     * Mendapatkan detail submission dengan semua informasi terkait
     * 
     * @param int $submissionId ID submission
     * @param int $mahasiswaId ID mahasiswa untuk validasi kepemilikan (opsional)
     * @return array|null Detail submission atau null jika tidak ditemukan/tidak berhak akses
     */
    public function getSubmissionDetail($submissionId, $mahasiswaId = null)
    {
        $builder = $this->select('submission.*, 
                              assignment.judul, assignment.mapel_id, assignment.deadline, assignment.max_score, 
                              assignment.deskripsi, assignment.instructions, assignment.jenis_tugas,
                              mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel,
                              dosen.nama_lengkap as nama_dosen, dosen.gelar_depan, dosen.gelar_belakang')
            ->join('assignment', 'assignment.assignment_id = submission.assignment_id')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = assignment.mapel_id')
            ->join('dosen', 'dosen.dosen_id = assignment.dosen_id')
            ->where('submission.submission_id', $submissionId);

        // Jika mahasiswa_id disediakan, validasi kepemilikan
        if ($mahasiswaId !== null) {
            $builder->where('submission.mahasiswa_id', $mahasiswaId);
        }

        return $builder->first();
    }

    /**
     * Update submission dengan validasi
     * 
     * @param int $submissionId ID submission
     * @param array $data Data submission yang akan diupdate
     * @param int $mahasiswaId ID mahasiswa untuk validasi kepemilikan
     * @return bool True jika berhasil, false jika gagal atau tidak berhak
     */
    public function updateSubmissionSafe($submissionId, $data, $mahasiswaId)
    {
        // Cek kepemilikan dan status
        $submission = $this->find($submissionId);

        if (!$submission) {
            $this->validation = \Config\Services::validation();
            $this->validation->setError('id', 'Submission tidak ditemukan');
            return false;
        }

        if ($submission['mahasiswa_id'] != $mahasiswaId) {
            $this->validation = \Config\Services::validation();
            $this->validation->setError('mahasiswa_id', 'Anda tidak berhak mengubah submission ini');
            return false;
        }

        // Jika status sudah graded, tidak boleh update link_submission
        if ($submission['status'] == 'graded' && isset($data['link_submission'])) {
            $this->validation = \Config\Services::validation();
            $this->validation->setError('link_submission', 'Tidak dapat mengubah link submission karena sudah dinilai');
            return false;
        }

        // Validasi URL
        if (isset($data['link_submission']) && !filter_var($data['link_submission'], FILTER_VALIDATE_URL)) {
            $this->validation = \Config\Services::validation();
            $this->validation->setError('link_submission', 'Format URL tidak valid');
            return false;
        }

        // Update waktu pengiriman jika mengubah link atau catatan
        if (isset($data['link_submission']) || isset($data['catatan'])) {
            $data['submitted_at'] = date('Y-m-d H:i:s');
        }

        return $this->update($submissionId, $data);
    }

    /**
     * Mendapatkan status pengumpulan tugas untuk seorang mahasiswa
     * 
     * @param int $mahasiswaId ID mahasiswa
     * @return array Statistik pengumpulan tugas (total, submitted, late, graded)
     */
    public function getSubmissionStatsByMahasiswa($mahasiswaId)
    {
        $db = \Config\Database::connect();

        // Mendapatkan semua tugas yang harus dikerjakan mahasiswa
        $totalAssignments = $db->table('assignment')
            ->join('jadwal', 'jadwal.mapel_id = assignment.mapel_id')
            ->join('mahasiswa_kelas', 'mahasiswa_kelas.kelas_id = jadwal.kelas_id')
            ->where('mahasiswa_kelas.mahasiswa_id', $mahasiswaId)
            ->countAllResults();

        // Menghitung jumlah submission berdasarkan status
        $submitted = $this->where('mahasiswa_id', $mahasiswaId)
            ->where('status', 'submitted')
            ->countAllResults();

        $late = $this->where('mahasiswa_id', $mahasiswaId)
            ->where('status', 'late')
            ->countAllResults();

        $graded = $this->where('mahasiswa_id', $mahasiswaId)
            ->where('status', 'graded')
            ->countAllResults();

        $totalSubmitted = $submitted + $late + $graded;
        $notSubmitted = $totalAssignments - $totalSubmitted;

        // Rata-rata nilai
        $avgScore = 0;
        if ($graded > 0) {
            $avgScore = $this->selectAvg('score')
                ->where('mahasiswa_id', $mahasiswaId)
                ->where('status', 'graded')
                ->first()['score'] ?? 0;
            $avgScore = round($avgScore, 2);
        }

        // Persentase pengumpulan
        $completionRate = ($totalAssignments > 0) ? round(($totalSubmitted / $totalAssignments) * 100) : 0;

        return [
            'total_assignments' => $totalAssignments,
            'submitted' => $submitted,
            'late' => $late,
            'graded' => $graded,
            'not_submitted' => $notSubmitted,
            'avg_score' => $avgScore,
            'completion_rate' => $completionRate
        ];
    }
}
