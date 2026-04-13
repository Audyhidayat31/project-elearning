<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\NilaiAkhirModel;
use App\Models\MataPelajaranModel;
use App\Models\MahasiswaModel;

class Mahasiswa extends Controller
{

    protected $mahasiswaId;
    protected $session;
    protected $mahasiswaModel;

    public function __construct()
    {
        $this->session = session();
        $this->mahasiswaModel = new MahasiswaModel();

        // Validasi session mahasiswa
        if (!$this->session->has('user_id') || $this->session->get('user_type') != 'mahasiswa') {
            header('Location: ' . base_url('login'));
            exit;
        }

        // Ambil mahasiswaId dari session
        $this->mahasiswaId = $this->session->get('user_id');
    }

    public function index()
    {
        // ID mahasiswa yang digunakan
        $mahasiswaId = $this->mahasiswaId;

        // Inisialisasi model yang diperlukan
        $mahasiswaModel = new \App\Models\MahasiswaModel();
        $mahasiswaKelasModel = new \App\Models\MahasiswaKelasModel();
        $absensiModel = new \App\Models\AbsensiModel();
        $pertemuanModel = new \App\Models\PertemuanModel();
        $assignmentModel = new \App\Models\AssignmentModel();
        $materiModel = new \App\Models\MateriModel();

        // Mengambil data mahasiswa
        $mahasiswa = $mahasiswaModel->find($mahasiswaId);
        if (!$mahasiswa) {
            return redirect()->to('/')->with('error', 'Data mahasiswa tidak ditemukan');
        }

        // Mendapatkan kelas-kelas yang diikuti mahasiswa
        $kelasMapel = $mahasiswaKelasModel->getKelasWithMataPelajaranByMahasiswa($mahasiswaId);

        log_message('error', 'Data kelasMapel: ' . json_encode($kelasMapel));
        // Hitung jumlah mata kuliah unik
        $uniqueMapel = [];
        foreach ($kelasMapel as $km) {
            if (!empty($km['kode_mapel'])) {
                $uniqueMapel[$km['kode_mapel']] = [
                    'nama' => $km['nama_mapel'],
                    'kode' => $km['kode_mapel']
                ];
            }
        }

        // Mendapatkan persentase kehadiran
        $statistikKehadiran = $absensiModel->getStatistikKehadiranMahasiswa($mahasiswaId);

        // Mendapatkan jadwal hari ini
        $jadwalHariIni = $pertemuanModel->getPertemuanHariIniByMahasiswa($mahasiswaId);

        // Mendapatkan tugas yang belum dikerjakan
        $assignments = $assignmentModel->getAssignmentsForMahasiswa($mahasiswaId, true, true);
        log_message('error', 'Data assignments tugas mahasiswa 2: ' . json_encode($assignments));
        $tugasMenunggu = array_filter($assignments, function ($assignment) {
            return $assignment['submission_status'] == 'not_submitted';
        });

        // Mendapatkan tugas terbaru (3 teratas)
        $tugasTerbaru = array_slice($assignments, 0, 3);

        // Mendapatkan materi terbaru (3 teratas)
        $materiTerbaru = $materiModel->getMateriForMahasiswa($mahasiswaId);
        $materiTerbaru = array_slice($materiTerbaru, 0, 3);

        // Data untuk view
        $data = [
            'mahasiswa' => $mahasiswa,
            'jumlahMapel' => count($uniqueMapel),
            'persentaseKehadiran' => $statistikKehadiran['persentase_kehadiran'] ?? 0,
            'jumlahTugasMenunggu' => count($tugasMenunggu),
            'jadwalHariIni' => $jadwalHariIni,
            'tugasTerbaru' => $tugasTerbaru,
            'materiTerbaru' => $materiTerbaru,
            'daftarJadwal' => $kelasMapel
        ];

        log_message('error', 'Data tugasTerbaru: ' . json_encode($tugasTerbaru));

        return view('mahasiswa/dashboard', $data);
    }

    public function attendance()
    {
        // ID mahasiswa yang digunakan
        $mahasiswaId = $this->mahasiswaId;

        // Inisialisasi model yang diperlukan
        $absensiModel = new \App\Models\AbsensiModel();

        // Mendapatkan informasi absensi hari ini
        $absensiHariIni = $absensiModel->getAbsensiHariIniByMahasiswa($mahasiswaId);

        // Mendapatkan riwayat absensi
        $filters = [];
        if ($mapelFilter = $this->request->getGet('mapel')) {
            $filters['mapel_id'] = $mapelFilter;
        }
        if ($statusFilter = $this->request->getGet('status')) {
            $filters['status'] = $statusFilter;
        }

        $limit = 5; // Tampilkan 5 data riwayat di halaman utama
        $riwayatAbsensi = $absensiModel->getAbsensiRiwayatMahasiswa($mahasiswaId, $limit, 0, $filters);

        // Hitung statistik kehadiran
        $totalAbsensi = $riwayatAbsensi['total'];
        $hadir = 0;
        $tidakHadir = 0;
        $izin = 0;
        $sakit = 0;

        foreach ($riwayatAbsensi['absensi'] as $absensi) {
            switch ($absensi['status']) {
                case 'hadir':
                    $hadir++;
                    break;
                case 'tidak_hadir':
                    $tidakHadir++;
                    break;
                case 'izin':
                    $izin++;
                    break;
                case 'sakit':
                    $sakit++;
                    break;
            }
        }

        // Data untuk view
        $data = [
            'absensiHariIni' => $absensiHariIni,
            'riwayatAbsensi' => $riwayatAbsensi['absensi'],
            'totalRiwayat' => $riwayatAbsensi['total'],
            'statistik' => [
                'hadir' => $hadir,
                'tidak_hadir' => $tidakHadir,
                'izin' => $izin,
                'sakit' => $sakit,
                'total' => $totalAbsensi
            ]
        ];

        log_message('error', 'Riwayat Absensi: ' . json_encode($absensiHariIni));
        return view('mahasiswa/attendance', $data);
    }

    // Fungsi untuk melakukan absensi
    public function doAbsen($pertemuanId)
    {
        // ID mahasiswa yang digunakan
        $mahasiswaId = $this->mahasiswaId;

        // Inisialisasi model yang diperlukan
        $absensiModel = new \App\Models\AbsensiModel();
        $pertemuanModel = new \App\Models\PertemuanModel();

        // Validasi pertemuan dan cek apakah mahasiswa bisa absen
        $validasi = $absensiModel->cekBisaAbsensi($pertemuanId, $mahasiswaId);

        if (!$validasi) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Anda tidak dapat melakukan absensi untuk pertemuan ini'
            ]);
        }

        // Lakukan absensi (status default: hadir)
        $status = $this->request->getPost('status') ?? 'hadir';
        $keterangan = $this->request->getPost('keterangan') ?? '';

        // Validasi status
        if (!in_array($status, ['hadir', 'izin', 'sakit'])) {
            $status = 'hadir'; // Default ke hadir jika status tidak valid
        }

        // Simpan absensi
        $result = $absensiModel->isiAbsensi($pertemuanId, $mahasiswaId, $status, $keterangan);

        if ($result) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Absensi berhasil tercatat',
                'data' => [
                    'pertemuan_id' => $pertemuanId,
                    'status' => $status,
                    'waktu' => date('H:i')
                ]
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal mencatat absensi'
            ]);
        }
    }

    // Fungsi untuk menampilkan halaman semua riwayat absensi
    public function allAttendance()
    {
        // ID mahasiswa yang digunakan
        $mahasiswaId = $this->mahasiswaId;

        // Inisialisasi model yang diperlukan
        $absensiModel = new \App\Models\AbsensiModel();
        $mataPelajaranModel = new \App\Models\MataPelajaranModel();
        $mahasiswaKelasModel = new \App\Models\MahasiswaKelasModel();

        // Mendapatkan filter
        $filters = [];
        if ($mapelFilter = $this->request->getGet('mapel')) {
            $filters['mapel_id'] = $mapelFilter;
        }
        if ($statusFilter = $this->request->getGet('status')) {
            $filters['status'] = $statusFilter;
        }
        if ($dariTanggal = $this->request->getGet('dari_tanggal')) {
            $filters['dari_tanggal'] = $dariTanggal;
        }
        if ($sampaiTanggal = $this->request->getGet('sampai_tanggal')) {
            $filters['sampai_tanggal'] = $sampaiTanggal;
        }

        // Mendapatkan riwayat absensi (semua)
        $limit = 20; // Tampilkan lebih banyak data di halaman riwayat
        $offset = ($this->request->getGet('page') ?? 0) * $limit;
        $riwayatAbsensi = $absensiModel->getAbsensiRiwayatMahasiswa($mahasiswaId, $limit, $offset, $filters);

        // Mendapatkan daftar mata pelajaran yang diikuti mahasiswa untuk filter
        $kelasMapel = $mahasiswaKelasModel->getKelasWithMataPelajaranByMahasiswa($mahasiswaId);
        $uniqueMapel = [];

        foreach ($kelasMapel as $km) {
            // Pastikan data mata pelajaran tidak kosong
            if (!empty($km['nama_mapel']) && !empty($km['kode_mapel'])) {
                $key = $km['kode_mapel'];

                // Jika belum ada dalam array uniqueMapel, tambahkan
                if (!isset($uniqueMapel[$key])) {
                    $mapelId = $mataPelajaranModel->select('mapel_id')
                        ->where('kode_mapel', $km['kode_mapel'])
                        ->first()['mapel_id'] ?? null;

                    if ($mapelId) {
                        $uniqueMapel[$key] = [
                            'id' => $mapelId,
                            'kode' => $km['kode_mapel'],
                            'nama' => $km['nama_mapel']
                        ];
                    }
                }
            }
        }

        // Urutkan berdasarkan nama mata pelajaran
        usort($uniqueMapel, function ($a, $b) {
            return $a['nama'] <=> $b['nama'];
        });

        // Hitung statistik kehadiran
        $statistikQuery = $absensiModel->db->table('absensi')
            ->select('status, COUNT(*) as total')
            ->where('mahasiswa_id', $mahasiswaId)
            ->groupBy('status')
            ->get()->getResultArray();

        $statistik = [
            'hadir' => 0,
            'tidak_hadir' => 0,
            'izin' => 0,
            'sakit' => 0,
            'total' => $riwayatAbsensi['total']
        ];

        foreach ($statistikQuery as $stat) {
            $statistik[$stat['status']] = (int)$stat['total'];
        }

        // Hitung persentase kehadiran
        $kehadiran = $statistik['hadir'] + $statistik['izin'] + $statistik['sakit'];
        $total = $kehadiran + $statistik['tidak_hadir'];
        $persentaseKehadiran = $total > 0 ? round(($kehadiran / $total) * 100) : 0;

        // Data untuk view
        $data = [
            'riwayatAbsensi' => $riwayatAbsensi['absensi'],
            'totalRiwayat' => $riwayatAbsensi['total'],
            'mataPelajaran' => array_values($uniqueMapel),
            'statistik' => $statistik,
            'persentaseKehadiran' => $persentaseKehadiran,
            'filters' => $filters
        ];


        return view('mahasiswa/all_attendance', $data);
    }

    public function viewMaterials()
    {
        // ID mahasiswa yang digunakan
        $mahasiswaId = $this->mahasiswaId;

        // Inisialisasi model yang diperlukan
        $mahasiswaKelasModel = new \App\Models\MahasiswaKelasModel();
        $materiModel = new \App\Models\MateriModel();

        // Mendapatkan kelas-kelas yang diikuti mahasiswa dengan mata pelajaran terkait
        $kelasMapel = $mahasiswaKelasModel->getKelasWithMataPelajaranByMahasiswa($mahasiswaId);

        // Mengelompokkan mata pelajaran berdasarkan nama & kode untuk tab filter
        $uniqueMapel = [];
        foreach ($kelasMapel as $km) {
            // Pastikan data mata pelajaran tidak kosong
            if (!empty($km['nama_mapel']) && !empty($km['kode_mapel'])) {
                // Gunakan kode_mapel sebagai kunci array untuk menghindari duplikat
                $key = $km['kode_mapel'];

                // Jika belum ada dalam array uniqueMapel, tambahkan
                if (!isset($uniqueMapel[$key])) {
                    $uniqueMapel[$key] = [
                        'kode' => $km['kode_mapel'],
                        'nama' => $km['nama_mapel']
                    ];
                }
            }
        }

        // Urutkan berdasarkan nama mata pelajaran
        usort($uniqueMapel, function ($a, $b) {
            return $a['nama'] <=> $b['nama'];
        });

        // Filter berdasarkan mata pelajaran
        $mapelFilter = $this->request->getGet('mapel');

        // Parameter pencarian
        $searchQuery = $this->request->getGet('search');

        // Mendapatkan materi pembelajaran
        $materiModel = new \App\Models\MateriModel();
        $materi = $materiModel->getMateriForMahasiswa($mahasiswaId, $mapelFilter, $searchQuery);

        return view('mahasiswa/view_materials', [
            'materi' => $materi,
            'mata_pelajaran' => array_values($uniqueMapel)
        ]);
    }

    public function viewMaterialByID($id = null)
    {
        // Validasi ID
        if (!is_numeric($id) || $id <= 0) {
            return redirect()->to('/mahasiswa/materi')->with('error', 'ID Materi tidak valid');
        }

        // ID mahasiswa yang digunakan
        $mahasiswaId = $this->mahasiswaId;

        // Load model yang diperlukan
        $materiModel = new \App\Models\MateriModel();
        $mahasiswaKelasModel = new \App\Models\MahasiswaKelasModel();

        // Cek apakah mahasiswa memiliki akses ke materi ini
        if (!$materiModel->checkMahasiswaHasAccessToMateri($mahasiswaId, $id)) {
            return redirect()->to('/mahasiswa/materi')
                ->with('error', 'Anda tidak memiliki akses ke materi ini');
        }

        // Dapatkan detail materi
        $material = $materiModel->getMateriDetailForMahasiswa($id);

        if (!$material) {
            return redirect()->to('/mahasiswa/materi')
                ->with('error', 'Materi tidak ditemukan');
        }

        // Format nama dosen
        $namaDosen = $material['gelar_depan'] ? $material['gelar_depan'] . ' ' : '';
        $namaDosen .= $material['nama_dosen'];
        $namaDosen .= $material['gelar_belakang'] ? ', ' . $material['gelar_belakang'] : '';

        // Format tanggal upload
        $uploadDate = date('d M Y', strtotime($material['tanggal_upload']));

        // Tentukan tipe file berdasarkan ekstensi
        $fileInfo = pathinfo($material['file_path']);
        $fileExtension = strtolower($fileInfo['extension'] ?? '');

        $fileType = 'DOKUMEN';
        if ($fileExtension == 'pdf') {
            $fileType = 'PDF';
        } elseif (in_array($fileExtension, ['ppt', 'pptx'])) {
            $fileType = 'SLIDES';
        } elseif (in_array($fileExtension, ['doc', 'docx'])) {
            $fileType = 'WORD';
        }

        // Format data untuk view
        $formattedMaterial = [
            'id' => $material['materi_id'],
            'title' => $material['judul'],
            'subject' => $material['nama_mapel'],
            'lecturer' => $namaDosen,
            'meeting' => 'Pertemuan ' . $material['pertemuan_ke'],
            'upload_date' => $uploadDate,
            'description' => $material['deskripsi'],
            'file_name' => basename($material['file_path']),
            'file_size' => $material['file_size'] ?? '? MB',
            'file_type' => $fileType,
            'file_url' => $material['file_path']
        ];

        return view('mahasiswa/view_material_detail', ['material' => $formattedMaterial]);
    }

    public function assignments()
    {
        return view('mahasiswa/assignments');
    }

    public function viewGrades()
    {
        // ID mahasiswa yang digunakan
        $mahasiswaId = $this->mahasiswaId;

        // Inisialisasi model yang diperlukan
        $nilaiAkhirModel = new NilaiAkhirModel();
        $mataPelajaranModel = new MataPelajaranModel();
        $mahasiswaModel = new MahasiswaModel();

        // Mendapatkan informasi mahasiswa
        $mahasiswa = $mahasiswaModel->find($mahasiswaId);
        if (!$mahasiswa) {
            return redirect()->to('/mahasiswa')->with('error', 'Mahasiswa tidak ditemukan');
        }

        // Mendapatkan semester aktif
        $db = \Config\Database::connect();
        $semesterAktif = $db->table('semester')
            ->where('status', 'aktif')
            ->get()->getRowArray();

        $currentSemester = $semesterAktif['nama_semester'] ?? '1';
        $currentTahunAjaran = $semesterAktif['tahun_ajaran'] ?? '2022/2023';

        // Mendapatkan nilai-nilai semester berjalan menggunakan fungsi yang sudah dibuat
        $currentNilai = $nilaiAkhirModel->getNilaiSemesterMahasiswa($mahasiswaId, $currentSemester, $currentTahunAjaran);

        // Menghitung IP Semester menggunakan fungsi yang sudah dibuat
        $ipSemester = $nilaiAkhirModel->hitungIPS($mahasiswaId, $currentSemester, $currentTahunAjaran);
        $totalSKS = $nilaiAkhirModel->hitungSKSSemester($mahasiswaId, $currentSemester, $currentTahunAjaran);
        $jumlahMatkul = count($currentNilai);

        // Mendapatkan statistik nilai
        $statistikNilai = $nilaiAkhirModel->getStatistikNilaiMahasiswa($mahasiswaId);
        $jumlahNilaiA = $statistikNilai['A'] ?? 0;

        // Menentukan nilai tertinggi
        $nilaiTertinggi = 'E';
        if ($statistikNilai['A'] > 0) $nilaiTertinggi = 'A';
        else if ($statistikNilai['B'] > 0) $nilaiTertinggi = 'B';
        else if ($statistikNilai['C'] > 0) $nilaiTertinggi = 'C';
        else if ($statistikNilai['D'] > 0) $nilaiTertinggi = 'D';

        // Mendapatkan riwayat nilai semester-semester sebelumnya
        // Menggunakan fungsi getSemesterByMahasiswa dari MataPelajaranModel
        $semesterList = $mataPelajaranModel->getSemesterByMahasiswa($mahasiswaId);

        // Menghitung IP untuk setiap semester dalam riwayat
        $historyData = [];
        foreach ($semesterList as $history) {
            if ($history['semester'] == $currentSemester && $history['tahun_ajaran'] == $currentTahunAjaran) {
                // Lewati semester berjalan
                continue;
            }

            $ipSemesterHistory = $nilaiAkhirModel->hitungIPS($mahasiswaId, $history['semester'], $history['tahun_ajaran']);
            $totalSKSSemester = $nilaiAkhirModel->hitungSKSSemester($mahasiswaId, $history['semester'], $history['tahun_ajaran']);

            // Split semester key untuk keselasan
            $semesterKey = 'semester_' . strtolower(str_replace(' ', '_', $history['semester'])) . '_' . str_replace('/', '_', $history['tahun_ajaran']);

            $historyData[$semesterKey] = [
                'semester' => $history['semester'],
                'tahun' => $history['tahun_ajaran'],
                'ip_semester' => $ipSemesterHistory,
                'total_sks' => $totalSKSSemester
            ];
        }

        // Menghitung IPK kumulatif
        $ipk = $nilaiAkhirModel->hitungIPK($mahasiswaId);
        $totalSKSAll = $nilaiAkhirModel->hitungTotalSKS($mahasiswaId);

        // Mendapatkan semua nilai untuk transkrip
        $allNilai = $nilaiAkhirModel->getNilaiByMahasiswa($mahasiswaId);

        // Data untuk semester berjalan
        $currentSemesterData = [
            'semester' => $currentSemester,
            'tahun' => $currentTahunAjaran,
            'ip_semester' => $ipSemester,
            'ipk' => $ipk,
            'total_sks' => $totalSKSAll,
            'nilai_tertinggi' => $nilaiTertinggi,
            'jumlah_nilai_a' => $jumlahNilaiA,
            'sks_semester' => $totalSKS,
            'jumlah_matkul' => $jumlahMatkul,
            'nilai' => $currentNilai
        ];

        // Data untuk transkrip
        $transcriptData = [
            'nim' => $mahasiswa['nim'],
            'nama' => $mahasiswa['nama_lengkap'],
            'ipk' => $ipk,
            'total_sks' => $totalSKSAll,
            'nilai' => $allNilai
        ];

        $data = [
            'current' => $currentSemesterData,
            'history' => $historyData,
            'transcript' => $transcriptData
        ];

        log_message('error', 'Data View Grades: ' . json_encode($data));

        return view('mahasiswa/view_grades', $data);
    }

    // Fungsi baru untuk assignments dan submissions

    public function listAssignments()
    {
        // ID mahasiswa yang digunakan
        $mahasiswaId = $this->mahasiswaId;

        // Load model yang diperlukan
        $assignmentModel = new \App\Models\AssignmentModel();
        $mahasiswaKelasModel = new \App\Models\MahasiswaKelasModel();
        $mataPelajaranModel = new \App\Models\MataPelajaranModel();

        // Mendapatkan kelas-kelas yang diikuti mahasiswa dengan mata pelajaran terkait
        $kelasMapel = $mahasiswaKelasModel->getKelasWithMataPelajaranByMahasiswa($mahasiswaId);

        // Mengelompokkan mata pelajaran berdasarkan nama & kode untuk dropdown filter
        $uniqueMapel = [];
        foreach ($kelasMapel as $km) {
            // Pastikan data mata pelajaran tidak kosong
            if (!empty($km['nama_mapel']) && !empty($km['kode_mapel'])) {
                // Gunakan kode_mapel sebagai kunci array untuk menghindari duplikat
                $key = $km['kode_mapel'];

                // Jika belum ada dalam array uniqueMapel, tambahkan
                if (!isset($uniqueMapel[$key])) {
                    $mapelId = $mataPelajaranModel->select('mapel_id')
                        ->where('kode_mapel', $km['kode_mapel'])
                        ->first()['mapel_id'] ?? null;

                    if ($mapelId) {
                        $uniqueMapel[$key] = [
                            'id' => $mapelId,
                            'kode' => $km['kode_mapel'],
                            'nama' => $km['nama_mapel']
                        ];
                    }
                }
            }
        }

        // Mengurutkan mata pelajaran berdasarkan nama
        usort($uniqueMapel, function ($a, $b) {
            return $a['nama'] <=> $b['nama'];
        });

        // Dapatkan semua tugas untuk mahasiswa dengan status submission
        $assignments = $assignmentModel->getAssignmentsForMahasiswa($mahasiswaId, false, true);

        // Format data untuk view
        $formattedAssignments = [];
        foreach ($assignments as $assignment) {
            $namaDosen = $assignment['gelar_depan'] ? $assignment['gelar_depan'] . ' ' : '';
            $namaDosen .= $assignment['nama_dosen'];
            $namaDosen .= $assignment['gelar_belakang'] ? ', ' . $assignment['gelar_belakang'] : '';

            $formattedAssignments[] = [
                'id' => $assignment['assignment_id'],
                'title' => $assignment['judul'],
                'subject' => $assignment['nama_mapel'] . ' (' . $assignment['kode_mapel'] . ')',
                'mapel_id' => $assignment['mapel_id'],
                'kode_mapel' => $assignment['kode_mapel'],
                'lecturer' => $namaDosen,
                'status' => $assignment['submission_status'], // not_submitted, submitted, late, atau graded
                'submission_id' => $assignment['submission_id'],
                'submission_date' => $assignment['submission_date'] ? date('d M Y, H:i', strtotime($assignment['submission_date'])) : null,
                'days_left' => $assignment['days_left'],
                'deadline_label' => $assignment['deadline_label'],
                'deadline' => date('d M Y, H:i', strtotime($assignment['deadline'])),
                'description' => $assignment['deskripsi'],
                'grade' => $assignment['score'],
                'feedback' => $assignment['feedback']
            ];
        }

        return view('mahasiswa/list_assignments', [
            'assignments' => $formattedAssignments,
            'mata_pelajaran' => array_values($uniqueMapel)  // Konversi ke array numerik
        ]);
    }

    public function viewAssignment($id = null)
    {
        // ID mahasiswa yang digunakan
        $mahasiswaId = $this->mahasiswaId;

        // Jika ID tidak ada, redirect ke daftar assignments
        if (!$id) {
            return redirect()->to('/mahasiswa/assignments');
        }

        // Load model yang diperlukan
        $assignmentModel = new \App\Models\AssignmentModel();

        // Dapatkan detail assignment dengan validasi akses
        $assignmentData = $assignmentModel->getAssignmentDetailForMahasiswa($id, $mahasiswaId);

        // Jika tidak ditemukan atau tidak berhak akses
        if (!$assignmentData) {
            return redirect()->to('/mahasiswa/assignments')->with('error', 'Tugas tidak ditemukan');
        }

        // Format nama dosen
        $namaDosen = $assignmentData['gelar_depan'] ? $assignmentData['gelar_depan'] . ' ' : '';
        $namaDosen .= $assignmentData['nama_dosen'];
        $namaDosen .= $assignmentData['gelar_belakang'] ? ', ' . $assignmentData['gelar_belakang'] : '';

        // Format data untuk view
        $assignment = [
            'id' => $assignmentData['assignment_id'],
            'title' => $assignmentData['judul'],
            'subject' => $assignmentData['nama_mapel'] . ' (' . $assignmentData['kode_mapel'] . ')',
            'lecturer' => $namaDosen,
            'deadline' => date('d M Y, H:i', strtotime($assignmentData['deadline'])),
            'description' => $assignmentData['deskripsi'],
            'status' => $assignmentData['submission_status'], // not_submitted, submitted, late, atau graded
            'submission_id' => $assignmentData['submission_id'],
            'submission_date' => $assignmentData['submission_date'] ? date('d M Y, H:i', strtotime($assignmentData['submission_date'])) : null,
            'days_left' => $assignmentData['days_left'],
            'deadline_label' => $assignmentData['deadline_label'],
            'instructions' => $assignmentData['instructions'],
            'max_score' => $assignmentData['max_score'],
            'link_drive' => $assignmentData['link_drive'],
            'file_attachment' => basename($assignmentData['link_drive'] ?? ''),
            'file_size' => null, // File size tidak tersedia dari database
            'grade' => $assignmentData['score'],
            'feedback' => $assignmentData['feedback']
        ];

        return view('mahasiswa/view_assignment', ['assignment' => $assignment]);
    }

    public function submitAssignmentForm($id = null)
    {
        // ID mahasiswa yang digunakan
        $mahasiswaId = $this->mahasiswaId;

        // Jika ID tidak ada, redirect ke daftar assignments
        if (!$id) {
            return redirect()->to('/mahasiswa/assignments');
        }

        // Load model yang diperlukan
        $assignmentModel = new \App\Models\AssignmentModel();
        $submissionModel = new \App\Models\SubmissionModel();

        // Dapatkan detail assignment dengan validasi akses
        $assignmentData = $assignmentModel->getAssignmentDetailForMahasiswa($id, $mahasiswaId);

        // Jika tidak ditemukan atau tidak berhak akses
        if (!$assignmentData) {
            return redirect()->to('/mahasiswa/assignments')->with('error', 'Tugas tidak ditemukan');
        }

        // Cek apakah sudah pernah submit
        $existingSubmission = $submissionModel->getSubmissionByMahasiswaAndAssignment($mahasiswaId, $id);
        if ($existingSubmission && $existingSubmission['status'] == 'graded') {
            return redirect()->to('/mahasiswa/submissions/' . $existingSubmission['submission_id'])
                ->with('info', 'Tugas ini sudah dinilai dan tidak dapat diedit lagi');
        }

        // Format nama dosen
        $namaDosen = $assignmentData['gelar_depan'] ? $assignmentData['gelar_depan'] . ' ' : '';
        $namaDosen .= $assignmentData['nama_dosen'];
        $namaDosen .= $assignmentData['gelar_belakang'] ? ', ' . $assignmentData['gelar_belakang'] : '';

        // Format data untuk view
        $assignment = [
            'id' => $assignmentData['assignment_id'],
            'title' => $assignmentData['judul'],
            'subject' => $assignmentData['nama_mapel'] . ' (' . $assignmentData['kode_mapel'] . ')',
            'lecturer' => $namaDosen,
            'deadline' => date('d M Y, H:i', strtotime($assignmentData['deadline'])),
            'description' => $assignmentData['deskripsi'],
            'status' => $assignmentData['submission_status'] ?? 'not_submitted',
            'days_left' => $assignmentData['days_left'],
            'deadline_label' => $assignmentData['deadline_label'],
            'instructions' => $assignmentData['instructions'],
            'max_score' => $assignmentData['max_score'],
            'file_attachment' => null,
            'file_size' => null,
            'required_files' => ['Link Google Drive tugas'],
            'drive_link' => $existingSubmission['link_submission'] ?? '',
            'catatan' => $existingSubmission['catatan'] ?? ''
        ];

        return view('mahasiswa/submit_assignment', ['assignment' => $assignment]);
    }

    public function submitAssignment($id = null)
    {
        // ID mahasiswa yang digunakan
        $mahasiswaId = $this->mahasiswaId;

        // Jika ID tidak ada, redirect ke daftar assignments
        if (!$id) {
            return redirect()->to('/mahasiswa/assignments');
        }

        // Load model yang diperlukan
        $assignmentModel = new \App\Models\AssignmentModel();
        $submissionModel = new \App\Models\SubmissionModel();

        // Dapatkan detail assignment dengan validasi akses
        $assignmentData = $assignmentModel->getAssignmentDetailForMahasiswa($id, $mahasiswaId);

        // Jika tidak ditemukan atau tidak berhak akses
        if (!$assignmentData) {
            return redirect()->to('/mahasiswa/assignments')->with('error', 'Tugas tidak ditemukan');
        }

        // Cek apakah sudah pernah submit
        $existingSubmission = $submissionModel->getSubmissionByMahasiswaAndAssignment($mahasiswaId, $id);

        // Jika sudah dinilai, tidak boleh diedit
        if ($existingSubmission && $existingSubmission['status'] == 'graded') {
            return redirect()->to('/mahasiswa/submissions/' . $existingSubmission['submission_id'])
                ->with('error', 'Tugas yang sudah dinilai tidak dapat diedit');
        }

        // Validasi input
        $rules = [
            'drive_link' => 'required|valid_url|max_length[255]',
            'catatan' => 'permit_empty'
        ];

        $messages = [
            'drive_link' => [
                'required' => 'Link submission harus diisi',
                'valid_url' => 'Format URL tidak valid',
                'max_length' => 'Link maksimal 255 karakter'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Set data submission
        $submissionData = [
            'assignment_id' => $id,
            'mahasiswa_id' => $mahasiswaId,
            'link_submission' => $this->request->getPost('drive_link'),
            'catatan' => $this->request->getPost('note'),
            'submitted_at' => date('Y-m-d H:i:s')
        ];

        // Cek status deadline
        $deadline = new \DateTime($assignmentData['deadline']);
        $now = new \DateTime();
        if ($now > $deadline) {
            $submissionData['status'] = 'late';
        } else {
            $submissionData['status'] = 'submitted';
        }

        // Simpan submission
        $submissionId = $submissionModel->saveSubmission($submissionData);

        if ($submissionId) {
            // Pesan berdasarkan apakah ini adalah pengumpulan baru atau edit
            $message = $existingSubmission ? 'Tugas berhasil diperbarui' : 'Tugas berhasil dikumpulkan';

            // Arahkan ke halaman detail submission
            return redirect()->to('/mahasiswa/submissions/' . $submissionId)
                ->with('success', $message);
        } else {
            return redirect()->back()->withInput()
                ->with('errors', $submissionModel->errors());
        }
    }

    public function listSubmissions()
    {
        // ID mahasiswa yang digunakan
        $mahasiswaId = $this->mahasiswaId;

        // Load model yang diperlukan
        $submissionModel = new \App\Models\SubmissionModel();
        $mahasiswaKelasModel = new \App\Models\MahasiswaKelasModel();
        $mataPelajaranModel = new \App\Models\MataPelajaranModel();

        // Mendapatkan kelas-kelas yang diikuti mahasiswa dengan mata pelajaran terkait
        $kelasMapel = $mahasiswaKelasModel->getKelasWithMataPelajaranByMahasiswa($mahasiswaId);

        // Mengelompokkan mata pelajaran berdasarkan nama & kode untuk dropdown filter
        $uniqueMapel = [];
        foreach ($kelasMapel as $km) {
            // Pastikan data mata pelajaran tidak kosong
            if (!empty($km['nama_mapel']) && !empty($km['kode_mapel'])) {
                // Gunakan kode_mapel sebagai kunci array untuk menghindari duplikat
                $key = $km['kode_mapel'];

                // Jika belum ada dalam array uniqueMapel, tambahkan
                if (!isset($uniqueMapel[$key])) {
                    $mapelId = $mataPelajaranModel->select('mapel_id')
                        ->where('kode_mapel', $km['kode_mapel'])
                        ->first()['mapel_id'] ?? null;

                    if ($mapelId) {
                        $uniqueMapel[$key] = [
                            'id' => $mapelId,
                            'kode' => $km['kode_mapel'],
                            'nama' => $km['nama_mapel']
                        ];
                    }
                }
            }
        }

        // Mengurutkan mata pelajaran berdasarkan nama
        usort($uniqueMapel, function ($a, $b) {
            return $a['nama'] <=> $b['nama'];
        });

        // Dapatkan semua submission mahasiswa dengan informasi tugas
        $submissions = $submissionModel->getAllSubmissionsByMahasiswa($mahasiswaId);

        // Format data untuk view
        $formattedSubmissions = [];
        foreach ($submissions as $submission) {
            $namaDosen = $submission['gelar_depan'] ? $submission['gelar_depan'] . ' ' : '';
            $namaDosen .= $submission['nama_dosen'];
            $namaDosen .= $submission['gelar_belakang'] ? ', ' . $submission['gelar_belakang'] : '';

            $formattedSubmissions[] = [
                'id' => $submission['submission_id'],
                'assignment_id' => $submission['assignment_id'],
                'title' => $submission['judul'],
                'subject' => $submission['nama_mapel'],
                'mapel_id' => $submission['mapel_id'],
                'lecturer' => $namaDosen,
                'status' => $submission['status'],
                'submission_date' => date('d M Y, H:i', strtotime($submission['submitted_at'])),
                'deadline' => date('d M Y, H:i', strtotime($submission['deadline'])),
                'drive_link' => $submission['link_submission'],
                'note' => $submission['catatan'],
                'grade' => $submission['score'],
                'feedback' => $submission['feedback']
            ];
        }

        log_message('debug', 'MatakuliahList: ' . json_encode(array_values($uniqueMapel)));

        return view('mahasiswa/list_submissions', [
            'submissions' => $formattedSubmissions,
            'mata_pelajaran' => array_values($uniqueMapel)  // Konversi ke array numerik
        ]);
    }

    public function viewSubmission($id = null)
    {
        // ID mahasiswa yang digunakan
        $mahasiswaId = $this->mahasiswaId;

        // Jika ID tidak ada, redirect ke daftar submissions
        if (!$id) {
            return redirect()->to('/mahasiswa/submissions');
        }

        // Load model yang diperlukan
        $submissionModel = new \App\Models\SubmissionModel();

        // Dapatkan detail submission dengan validasi kepemilikan
        $submissionData = $submissionModel->getSubmissionDetail($id, $mahasiswaId);

        // Jika tidak ditemukan atau bukan miliknya, redirect
        if (!$submissionData) {
            return redirect()->to('/mahasiswa/submissions')->with('error', 'Submission tidak ditemukan');
        }

        // Format nama dosen
        $namaDosen = $submissionData['gelar_depan'] ? $submissionData['gelar_depan'] . ' ' : '';
        $namaDosen .= $submissionData['nama_dosen'];
        $namaDosen .= $submissionData['gelar_belakang'] ? ', ' . $submissionData['gelar_belakang'] : '';

        // Format data untuk view
        $submission = [
            'id' => $submissionData['submission_id'],
            'assignment_id' => $submissionData['assignment_id'],
            'title' => $submissionData['judul'],
            'subject' => $submissionData['nama_mapel'] . ' (' . $submissionData['kode_mapel'] . ')',
            'lecturer' => $namaDosen,
            'status' => $submissionData['status'],
            'submission_date' => date('d M Y, H:i', strtotime($submissionData['submitted_at'])),
            'deadline' => date('d M Y, H:i', strtotime($submissionData['deadline'])),
            'drive_link' => $submissionData['link_submission'],
            'uploaded_at' => date('d M Y, H:i', strtotime($submissionData['created_at'])),
            'note' => $submissionData['catatan'],
            'description' => $submissionData['deskripsi'],
            'instructions' => $submissionData['instructions'],
            'grade' => $submissionData['score'],
            'feedback' => $submissionData['feedback']
        ];

        return view('mahasiswa/view_submission', ['submission' => $submission]);
    }

    public function editSubmission($id = null)
    {
        // ID mahasiswa yang digunakan
        $mahasiswaId = $this->mahasiswaId;

        // Jika ID tidak ada, redirect ke daftar submissions
        if (!$id) {
            return redirect()->to('/mahasiswa/submissions');
        }

        // Load model yang diperlukan
        $submissionModel = new \App\Models\SubmissionModel();

        // Dapatkan detail submission dengan validasi kepemilikan
        $submissionData = $submissionModel->getSubmissionDetail($id, $mahasiswaId);

        // Jika tidak ditemukan atau bukan miliknya, redirect
        if (!$submissionData) {
            return redirect()->to('/mahasiswa/submissions')->with('error', 'Submission tidak ditemukan');
        }

        // Jika status sudah graded, tidak boleh diedit
        if ($submissionData['status'] == 'graded') {
            return redirect()->to('/mahasiswa/submissions/' . $id)->with('error', 'Submission yang sudah dinilai tidak dapat diedit');
        }

        // Format nama dosen
        $namaDosen = $submissionData['gelar_depan'] ? $submissionData['gelar_depan'] . ' ' : '';
        $namaDosen .= $submissionData['nama_dosen'];
        $namaDosen .= $submissionData['gelar_belakang'] ? ', ' . $submissionData['gelar_belakang'] : '';

        // Format data untuk view
        $submission = [
            'id' => $submissionData['submission_id'],
            'assignment_id' => $submissionData['assignment_id'],
            'title' => $submissionData['judul'],
            'subject' => $submissionData['nama_mapel'] . ' (' . $submissionData['kode_mapel'] . ')',
            'lecturer' => $namaDosen,
            'status' => $submissionData['status'],
            'submission_date' => date('d M Y, H:i', strtotime($submissionData['submitted_at'])),
            'deadline' => date('d M Y, H:i', strtotime($submissionData['deadline'])),
            'drive_link' => $submissionData['link_submission'],
            'note' => $submissionData['catatan']
        ];

        // Jika form di-submit (POST)
        if ($this->request->getMethod() === 'post') {
            // Validasi input
            $rules = [
                'drive_link' => 'required|valid_url|max_length[255]',
                'note' => 'permit_empty'
            ];

            $messages = [
                'drive_link' => [
                    'required' => 'Link submission harus diisi',
                    'valid_url' => 'Format URL tidak valid',
                    'max_length' => 'Link maksimal 255 karakter'
                ]
            ];

            if ($this->validate($rules, $messages)) {
                // Data untuk update
                $updateData = [
                    'link_submission' => $this->request->getPost('drive_link'),
                    'catatan' => $this->request->getPost('note')
                ];

                // Update submission
                if ($submissionModel->updateSubmissionSafe($id, $updateData, $mahasiswaId)) {
                    return redirect()->to('/mahasiswa/submissions/' . $id)
                        ->with('success', 'Submission berhasil diperbarui');
                } else {
                    return redirect()->back()->withInput()
                        ->with('errors', $submissionModel->errors());
                }
            } else {
                return redirect()->back()->withInput()
                    ->with('errors', $this->validator->getErrors());
            }
        }

        return view('mahasiswa/edit_submission', ['submission' => $submission]);
    }

    public function editAssignment($id = null)
    {
        // ID mahasiswa yang digunakan
        $mahasiswaId = $this->mahasiswaId;

        // Jika ID tidak ada, redirect ke daftar assignments
        if (!$id) {
            return redirect()->to('/mahasiswa/assignments');
        }

        // Load model yang diperlukan
        $assignmentModel = new \App\Models\AssignmentModel();
        $submissionModel = new \App\Models\SubmissionModel();

        // Dapatkan detail assignment dengan validasi akses
        $assignmentData = $assignmentModel->getAssignmentDetailForMahasiswa($id, $mahasiswaId);

        // Jika tidak ditemukan atau tidak berhak akses
        if (!$assignmentData) {
            return redirect()->to('/mahasiswa/assignments')->with('error', 'Tugas tidak ditemukan');
        }

        // Cek apakah sudah pernah submit
        $existingSubmission = $submissionModel->getSubmissionByMahasiswaAndAssignment($mahasiswaId, $id);

        // Jika sudah dinilai, tidak boleh diedit
        if ($existingSubmission && $existingSubmission['status'] == 'graded') {
            return redirect()->to('/mahasiswa/submissions/' . $existingSubmission['submission_id'])
                ->with('error', 'Tugas yang sudah dinilai tidak dapat diedit');
        }

        // Format nama dosen
        $namaDosen = $assignmentData['gelar_depan'] ? $assignmentData['gelar_depan'] . ' ' : '';
        $namaDosen .= $assignmentData['nama_dosen'];
        $namaDosen .= $assignmentData['gelar_belakang'] ? ', ' . $assignmentData['gelar_belakang'] : '';

        // Format data untuk view
        $assignment = [
            'id' => $assignmentData['assignment_id'],
            'title' => $assignmentData['judul'],
            'subject' => $assignmentData['nama_mapel'] . ' (' . $assignmentData['kode_mapel'] . ')',
            'lecturer' => $namaDosen,
            'deadline' => date('d M Y, H:i', strtotime($assignmentData['deadline'])),
            'description' => $assignmentData['deskripsi'],
            'status' => $assignmentData['submission_status'] ?? 'not_submitted',
            'days_left' => $assignmentData['days_left'],
            'deadline_label' => $assignmentData['deadline_label'],
            'drive_link' => $existingSubmission ? $existingSubmission['link_submission'] : '',
            'note' => $existingSubmission ? $existingSubmission['catatan'] : '',
            'submission_id' => $existingSubmission ? $existingSubmission['submission_id'] : null
        ];

        // Jika form di-submit (POST)
        if ($this->request->getMethod() === 'POST') {
            // Validasi input
            $rules = [
                'drive_link' => 'required|valid_url|max_length[255]',
                'note' => 'permit_empty'
            ];

            $messages = [
                'drive_link' => [
                    'required' => 'Link submission harus diisi',
                    'valid_url' => 'Format URL tidak valid',
                    'max_length' => 'Link maksimal 255 karakter'
                ]
            ];

            if ($this->validate($rules, $messages)) {
                // Data untuk submission
                $submissionData = [
                    'assignment_id' => $id,
                    'mahasiswa_id' => $mahasiswaId,
                    'link_submission' => $this->request->getPost('drive_link'),
                    'catatan' => $this->request->getPost('note'),
                    'submitted_at' => date('Y-m-d H:i:s')
                ];

                // Cek status deadline untuk penentuan status submission
                $deadline = new \DateTime($assignmentData['deadline']);
                $now = new \DateTime();
                if ($now > $deadline) {
                    $submissionData['status'] = 'late';
                } else {
                    $submissionData['status'] = 'submitted';
                }

                // Simpan submission
                $submissionId = $submissionModel->saveSubmission($submissionData);

                if ($submissionId) {
                    return redirect()->to('/mahasiswa/submissions/' . $submissionId)
                        ->with('success', 'Tugas berhasil diperbarui');
                } else {
                    return redirect()->back()->withInput()
                        ->with('errors', $submissionModel->errors());
                }
            } else {
                return redirect()->back()->withInput()
                    ->with('errors', $this->validator->getErrors());
            }
        }

        return view('mahasiswa/edit_assignment', ['assignment' => $assignment]);
    }

    public function viewAllAttendance()
    {
        // Data hardcoded untuk semua absensi mahasiswa
        $attendances = [
            // November 2023
            [
                'date' => '15 Nov 2023',
                'subject' => 'Pemrograman Web',
                'time' => '08:00 - 09:40',
                'room' => 'Ruang Lab 2',
                'lecturer' => 'Budi Santoso',
                'attendance_time' => '08:15',
                'status' => 'Hadir',
                'status_class' => 'bg-green-100 text-green-800',
                'pertemuan' => 'Pertemuan 5',
                'materi' => 'HTML, CSS dan JavaScript lanjutan'
            ],
            [
                'date' => '15 Nov 2023',
                'subject' => 'Algoritma dan Pemrograman',
                'time' => '10:00 - 11:40',
                'room' => 'Ruang 203',
                'lecturer' => 'Dewi Lestari',
                'attendance_time' => '-',
                'status' => 'Belum Absen',
                'status_class' => 'bg-yellow-100 text-yellow-800',
                'pertemuan' => 'Pertemuan 5',
                'materi' => 'Algoritma Sorting'
            ],
            [
                'date' => '14 Nov 2023',
                'subject' => 'Basis Data',
                'time' => '13:00 - 14:40',
                'room' => 'Ruang Lab 1',
                'lecturer' => 'Ahmad Riyadi',
                'attendance_time' => '13:05',
                'status' => 'Hadir',
                'status_class' => 'bg-green-100 text-green-800',
                'pertemuan' => 'Pertemuan 4',
                'materi' => 'Normalisasi Database'
            ],
            [
                'date' => '13 Nov 2023',
                'subject' => 'Matematika Diskrit',
                'time' => '10:00 - 11:40',
                'room' => 'Ruang 201',
                'lecturer' => 'Rina Wijaya',
                'attendance_time' => '10:10',
                'status' => 'Hadir',
                'status_class' => 'bg-green-100 text-green-800',
                'pertemuan' => 'Pertemuan 4',
                'materi' => 'Teori Graf'
            ],
            [
                'date' => '10 Nov 2023',
                'subject' => 'Pemrograman Web',
                'time' => '08:00 - 09:40',
                'room' => 'Ruang Lab 2',
                'lecturer' => 'Budi Santoso',
                'attendance_time' => '-',
                'status' => 'Tidak Hadir',
                'status_class' => 'bg-red-100 text-red-800',
                'pertemuan' => 'Pertemuan 4',
                'materi' => 'Pengenalan JavaScript'
            ],
            // Oktober 2023
            [
                'date' => '8 Nov 2023',
                'subject' => 'Sistem Informasi',
                'time' => '13:00 - 14:40',
                'room' => 'Ruang 105',
                'lecturer' => 'Irfan Mahendra',
                'attendance_time' => '13:10',
                'status' => 'Hadir',
                'status_class' => 'bg-green-100 text-green-800',
                'pertemuan' => 'Pertemuan 4',
                'materi' => 'Analisis Kebutuhan Sistem'
            ],
            [
                'date' => '7 Nov 2023',
                'subject' => 'Algoritma dan Pemrograman',
                'time' => '10:00 - 11:40',
                'room' => 'Ruang 203',
                'lecturer' => 'Dewi Lestari',
                'attendance_time' => '10:05',
                'status' => 'Hadir',
                'status_class' => 'bg-green-100 text-green-800',
                'pertemuan' => 'Pertemuan 4',
                'materi' => 'Algoritma Searching'
            ],
            [
                'date' => '6 Nov 2023',
                'subject' => 'Matematika Diskrit',
                'time' => '10:00 - 11:40',
                'room' => 'Ruang 201',
                'lecturer' => 'Rina Wijaya',
                'attendance_time' => '-',
                'status' => 'Izin',
                'status_class' => 'bg-blue-100 text-blue-800',
                'pertemuan' => 'Pertemuan 3',
                'materi' => 'Logika Matematika'
            ],
            [
                'date' => '3 Nov 2023',
                'subject' => 'Pemrograman Web',
                'time' => '08:00 - 09:40',
                'room' => 'Ruang Lab 2',
                'lecturer' => 'Budi Santoso',
                'attendance_time' => '08:20',
                'status' => 'Hadir',
                'status_class' => 'bg-green-100 text-green-800',
                'pertemuan' => 'Pertemuan 3',
                'materi' => 'CSS Framework'
            ],
            [
                'date' => '1 Nov 2023',
                'subject' => 'Basis Data',
                'time' => '13:00 - 14:40',
                'room' => 'Ruang Lab 1',
                'lecturer' => 'Ahmad Riyadi',
                'attendance_time' => '13:15',
                'status' => 'Hadir',
                'status_class' => 'bg-green-100 text-green-800',
                'pertemuan' => 'Pertemuan 3',
                'materi' => 'SQL Lanjutan'
            ],
            // Oktober 2023
            [
                'date' => '31 Okt 2023',
                'subject' => 'Sistem Informasi',
                'time' => '13:00 - 14:40',
                'room' => 'Ruang 105',
                'lecturer' => 'Irfan Mahendra',
                'attendance_time' => '13:05',
                'status' => 'Hadir',
                'status_class' => 'bg-green-100 text-green-800',
                'pertemuan' => 'Pertemuan 3',
                'materi' => 'SDLC'
            ],
            [
                'date' => '30 Okt 2023',
                'subject' => 'Matematika Diskrit',
                'time' => '10:00 - 11:40',
                'room' => 'Ruang 201',
                'lecturer' => 'Rina Wijaya',
                'attendance_time' => '-',
                'status' => 'Sakit',
                'status_class' => 'bg-orange-100 text-orange-800',
                'pertemuan' => 'Pertemuan 2',
                'materi' => 'Himpunan'
            ],
            [
                'date' => '27 Okt 2023',
                'subject' => 'Pemrograman Web',
                'time' => '08:00 - 09:40',
                'room' => 'Ruang Lab 2',
                'lecturer' => 'Budi Santoso',
                'attendance_time' => '08:25',
                'status' => 'Hadir',
                'status_class' => 'bg-green-100 text-green-800',
                'pertemuan' => 'Pertemuan 2',
                'materi' => 'CSS Dasar'
            ],
            [
                'date' => '25 Okt 2023',
                'subject' => 'Basis Data',
                'time' => '13:00 - 14:40',
                'room' => 'Ruang Lab 1',
                'lecturer' => 'Ahmad Riyadi',
                'attendance_time' => '13:00',
                'status' => 'Hadir',
                'status_class' => 'bg-green-100 text-green-800',
                'pertemuan' => 'Pertemuan 2',
                'materi' => 'SQL Dasar'
            ],
            [
                'date' => '24 Okt 2023',
                'subject' => 'Algoritma dan Pemrograman',
                'time' => '10:00 - 11:40',
                'room' => 'Ruang 203',
                'lecturer' => 'Dewi Lestari',
                'attendance_time' => '10:15',
                'status' => 'Hadir',
                'status_class' => 'bg-green-100 text-green-800',
                'pertemuan' => 'Pertemuan 2',
                'materi' => 'Struktur Data Dasar'
            ]
        ];

        // Menghitung statistik absensi
        $total = count($attendances);
        $hadir = count(array_filter($attendances, function ($a) {
            return $a['status'] == 'Hadir';
        }));
        $tidak_hadir = count(array_filter($attendances, function ($a) {
            return $a['status'] == 'Tidak Hadir';
        }));
        $izin = count(array_filter($attendances, function ($a) {
            return $a['status'] == 'Izin';
        }));
        $sakit = count(array_filter($attendances, function ($a) {
            return $a['status'] == 'Sakit';
        }));
        $belum_absen = count(array_filter($attendances, function ($a) {
            return $a['status'] == 'Belum Absen';
        }));

        // Persentase kehadiran
        $kehadiran_rate = ($total > 0) ? round((($hadir + $izin + $sakit) / ($total - $belum_absen)) * 100) : 0;

        // Data mata kuliah untuk filter
        $subjects = array_unique(array_column($attendances, 'subject'));

        return view('mahasiswa/view_all_attendance', [
            'attendances' => $attendances,
            'stats' => [
                'total' => $total,
                'hadir' => $hadir,
                'tidak_hadir' => $tidak_hadir,
                'izin' => $izin,
                'sakit' => $sakit,
                'belum_absen' => $belum_absen,
                'kehadiran_rate' => $kehadiran_rate
            ],
            'subjects' => $subjects
        ]);
    }
}
