<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\DosenModel;
use App\Models\JadwalModel;
use App\Models\KelasModel;
use App\Models\MateriModel;
use App\Models\AssignmentModel;
use App\Models\AbsensiModel;
use App\Models\PertemuanModel;
use App\Models\MataPelajaranModel;

class Dosen extends Controller
{
    protected $dosenModel;
    protected $session;
    protected $dosenId;
    public function __construct()
    {
        $this->dosenModel = new DosenModel();
        $this->session = session();

        // Validasi session dosen
        if (!$this->session->has('user_id') || $this->session->get('user_type') != 'dosen') {
            header('Location: ' . base_url('login'));
            exit;
        }

        // Ambil dosenId dari session
        $this->dosenId = $this->session->get('user_id');
    }

    public function index()
    {
        // Untuk sementara kita pakai hardcoded dosen_id = 8
        // Ini akan diganti dengan session setelah login diimplementasi
        $dosenId = $this->dosenId;

        // Get dosen data
        $dosen = $this->dosenModel->getDosenById($dosenId);

        if (!$dosen) {
            return redirect()->to('/login')->with('error', 'Data dosen tidak ditemukan');
        }

        // Siapkan data untuk view
        $data = [
            'dosen' => $dosen,
            'dosenId' => $dosenId
        ];

        return view('dosen/dashboard', $data);
    }


    // API untuk mendapatkan statistik dashboard
    public function getDashboardStats()
    {
        $dosenId = $this->dosenId; // Hardcoded untuk sementara

        $jadwalModel = new JadwalModel();
        $materiModel = new MateriModel();
        $assignmentModel = new AssignmentModel();
        $pertemuanModel = new PertemuanModel();

        // Hitung jumlah kelas yang diajar
        $jadwalCount = $jadwalModel->where('dosen_id', $dosenId)->countAllResults();

        // Hitung jumlah materi yang diupload
        $materiCount = $materiModel->where('dosen_id', $dosenId)->countAllResults();

        // Hitung jumlah tugas yang dibuat
        $tugasCount = $assignmentModel->where('dosen_id', $dosenId)->countAllResults();

        // Hitung jumlah pertemuan yang sudah dilaksanakan
        $pertemuanCount = $pertemuanModel
            ->select('pertemuan.*')
            ->join('jadwal', 'jadwal.jadwal_id = pertemuan.jadwal_id')
            ->where('jadwal.dosen_id', $dosenId)
            ->countAllResults();

        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'kelas_count' => $jadwalCount,
                'materi_count' => $materiCount,
                'tugas_count' => $tugasCount,
                'pertemuan_count' => $pertemuanCount
            ]
        ]);
    }

    // API untuk mendapatkan jadwal hari ini
    public function getJadwalHariIni()
    {
        $dosenId = $this->dosenId; // Hardcoded untuk sementara

        $jadwalModel = new JadwalModel();

        // Dapatkan hari saat ini dalam bahasa Indonesia
        date_default_timezone_set('Asia/Bangkok');
        $hariIni = date('l');
        log_message('error', $hariIni);
        $hariIndonesia = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];

        $hari = $hariIndonesia[$hariIni];

        // Dapatkan jadwal hari ini
        $jadwal = $jadwalModel->select('jadwal.*, mata_pelajaran.nama_mapel, kelas.nama_kelas, ruangan.nama_ruangan')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = jadwal.mapel_id')
            ->join('kelas', 'kelas.kelas_id = jadwal.kelas_id')
            ->join('ruangan', 'ruangan.ruangan_id = jadwal.ruangan_id')
            ->where('jadwal.dosen_id', $dosenId)
            ->where('jadwal.hari', $hari)
            ->orderBy('jadwal.jam_mulai', 'ASC')
            ->findAll();

        return $this->response->setJSON([
            'success' => true,
            'data' => $jadwal
        ]);
    }

    // API untuk mendapatkan kelas aktif
    public function getKelasAktif()
    {
        $dosenId = $this->dosenId; // Hardcoded untuk sementara

        $jadwalModel = new JadwalModel();

        // Dapatkan semua kelas yang diajar oleh dosen
        $kelas = $jadwalModel->select('jadwal.*, mata_pelajaran.nama_mapel, kelas.nama_kelas')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = jadwal.mapel_id')
            ->join('kelas', 'kelas.kelas_id = jadwal.kelas_id')
            ->where('jadwal.dosen_id', $dosenId)
            ->findAll();

        return $this->response->setJSON([
            'success' => true,
            'data' => $kelas
        ]);
    }

    // API untuk mendapatkan tugas aktif
    public function getTugasAktif()
    {
        $dosenId = $this->dosenId; // Hardcoded untuk sementara

        $assignmentModel = new AssignmentModel();

        // Dapatkan semua tugas yang belum deadline
        $tugas = $assignmentModel->select('assignment.*, mata_pelajaran.nama_mapel')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = assignment.mapel_id')
            ->where('assignment.dosen_id', $dosenId)
            ->where('assignment.deadline >=', date('Y-m-d'))
            ->orderBy('assignment.deadline', 'ASC')
            ->findAll(5); // Ambil 5 tugas teratas

        return $this->response->setJSON([
            'success' => true,
            'data' => $tugas
        ]);
    }

    // API untuk mendapatkan materi terbaru
    public function getMateriTerbaru()
    {
        $dosenId = $this->dosenId; // Hardcoded untuk sementara

        $materiModel = new MateriModel();

        // Dapatkan materi terbaru
        $materi = $materiModel->select('materi.*, mata_pelajaran.nama_mapel')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = materi.mapel_id')
            ->where('materi.dosen_id', $dosenId)
            ->orderBy('materi.created_at', 'DESC')
            ->findAll(3); // Ambil 3 materi terbaru

        return $this->response->setJSON([
            'success' => true,
            'data' => $materi
        ]);
    }

    // API untuk mendapatkan status absensi
    public function getStatusAbsensi()
    {
        $dosenId = $this->dosenId; // Hardcoded untuk sementara

        $absensiModel = new AbsensiModel();
        $pertemuanModel = new PertemuanModel();

        // Dapatkan jadwal hari ini yang absensinya aktif
        $pertemuan = $pertemuanModel->select('pertemuan.*, jadwal.jadwal_id, mata_pelajaran.nama_mapel, kelas.nama_kelas')
            ->join('jadwal', 'jadwal.jadwal_id = pertemuan.jadwal_id')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = jadwal.mapel_id')
            ->join('kelas', 'kelas.kelas_id = jadwal.kelas_id')
            ->where('jadwal.dosen_id', $dosenId)
            ->where('pertemuan.tanggal', date('Y-m-d'))
            ->where('pertemuan.status_absensi', 'active')
            ->findAll();

        // Jika ada pertemuan aktif, ambil data absensinya
        $absensiData = [];

        if (!empty($pertemuan)) {
            $pertemuanAktif = $pertemuan[0];

            // Hitung statistik absensi
            $hadir = $absensiModel->where('pertemuan_id', $pertemuanAktif['pertemuan_id'])
                ->where('status', 'hadir')
                ->countAllResults();

            $absen = $absensiModel->where('pertemuan_id', $pertemuanAktif['pertemuan_id'])
                ->where('status', 'tidak_hadir')
                ->countAllResults();

            $izin = $absensiModel->where('pertemuan_id', $pertemuanAktif['pertemuan_id'])
                ->where('status', 'izin')
                ->countAllResults();

            $sakit = $absensiModel->where('pertemuan_id', $pertemuanAktif['pertemuan_id'])
                ->where('status', 'sakit')
                ->countAllResults();

            $absensiData = [
                'pertemuan' => $pertemuanAktif,
                'hadir' => $hadir,
                'absen' => $absen,
                'izin' => $izin,
                'sakit' => $sakit
            ];
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => $absensiData
        ]);
    }

    public function listKelas()
    {
        // Untuk sementara kita pakai hardcoded dosen_id = 8
        $dosenId = $this->dosenId;

        // Inisialisasi model yang dibutuhkan
        $jadwalModel = new JadwalModel();
        $mataPelajaranModel = new MataPelajaranModel();

        // Ambil semua jadwal untuk dosen ini dengan informasi lengkap
        $jadwalList = $jadwalModel->getJadwalByDosen($dosenId);

        // Format data untuk view
        $kelasList = [];
        date_default_timezone_set('Asia/Jakarta');
        $today = date('l');
        $hariIndonesia = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];
        $hariIni = $hariIndonesia[$today];
        $jamSekarang = date('H:i:s');

        foreach ($jadwalList as $jadwal) {
            // Tambahkan info SKS dari mata pelajaran
            $mapelInfo = $mataPelajaranModel->find($jadwal['mapel_id']);
            $sks = isset($mapelInfo['sks']) ? $mapelInfo['sks'] : 0;

            // Tentukan status aktif berdasarkan hari dan jam
            $isActive = false;
            if ($jadwal['hari'] == $hariIni) {
                if ($jamSekarang >= $jadwal['jam_mulai'] && $jamSekarang <= $jadwal['jam_selesai']) {
                    $isActive = true;
                }
            }

            $kelasList[] = [
                'jadwal_id' => $jadwal['jadwal_id'],
                'kelas_id' => $jadwal['kelas_id'],
                'mapel_id' => $jadwal['mapel_id'],
                'nama_mapel' => $jadwal['nama_mapel'],
                'kode_mapel' => $jadwal['kode_mapel'],
                'nama_kelas' => $jadwal['nama_kelas'],
                'hari' => $jadwal['hari'],
                'jam_mulai' => $jadwal['jam_mulai'],
                'jam_selesai' => $jadwal['jam_selesai'],
                'ruangan' => $jadwal['nama_ruangan'],
                'kode_ruangan' => $jadwal['kode_ruangan'],
                'sks' => $sks,
                'is_active' => $isActive,
                'semester' => $jadwal['nama_semester'],
                'tahun_ajaran' => $jadwal['tahun_ajaran']
            ];
        }

        // Urutkan kelas berdasarkan status aktif (aktif dulu) kemudian berdasarkan hari
        usort($kelasList, function ($a, $b) {
            // Prioritaskan kelas aktif
            if ($a['is_active'] && !$b['is_active']) return -1;
            if (!$a['is_active'] && $b['is_active']) return 1;

            // Jika status aktif sama, urutkan berdasarkan hari
            $hariUrutan = [
                'Senin' => 1,
                'Selasa' => 2,
                'Rabu' => 3,
                'Kamis' => 4,
                'Jumat' => 5,
                'Sabtu' => 6,
                'Minggu' => 7
            ];

            $hariA = $hariUrutan[$a['hari']] ?? 8;
            $hariB = $hariUrutan[$b['hari']] ?? 8;

            if ($hariA !== $hariB) {
                return $hariA - $hariB;
            }

            // Jika hari sama, urutkan berdasarkan jam mulai
            return strcmp($a['jam_mulai'], $b['jam_mulai']);
        });

        $data = [
            'title' => 'Daftar Kelas',
            'kelas_list' => $kelasList
        ];

        log_message('error', 'Data kelas_list: ' . json_encode($kelasList));

        return view('dosen/list_kelas', $data);
    }

    public function kelasDetail($id)
    {
        // Inisialisasi model yang dibutuhkan
        $kelasModel = new KelasModel();
        $jadwalModel = new JadwalModel();
        $mahasiswaKelasModel = new \App\Models\MahasiswaKelasModel();
        $absensiModel = new AbsensiModel();
        $assignmentModel = new AssignmentModel();
        $submissionModel = new \App\Models\SubmissionModel();
        $pertemuanModel = new PertemuanModel();
        $mataPelajaranModel = new \App\Models\MataPelajaranModel();

        // Ambil data jadwal
        $jadwal = $jadwalModel->select('jadwal.*, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel, mata_pelajaran.sks, 
                                     ruangan.nama_ruangan, ruangan.kode_ruangan, semester.nama_semester, semester.tahun_ajaran')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = jadwal.mapel_id')
            ->join('ruangan', 'ruangan.ruangan_id = jadwal.ruangan_id')
            ->join('semester', 'semester.semester_id = jadwal.semester_id')
            ->where('jadwal.jadwal_id', $id)
            ->where('jadwal.dosen_id', $this->dosenId)
            ->first();

        if (!$jadwal) {
            return redirect()->to('/dosen/list-kelas')->with('error', 'Jadwal tidak ditemukan');
        }

        // Ambil data kelas dari jadwal
        $kelas = $kelasModel->getKelasById($jadwal['kelas_id']);

        if (!$kelas) {
            return redirect()->to('/dosen/list-kelas')->with('error', 'Kelas tidak ditemukan');
        }

        // Hitung jumlah mahasiswa di kelas ini
        $jumlahMahasiswa = $mahasiswaKelasModel->countMahasiswaInKelas($id);

        // Ambil pertemuan terakhir
        $pertemuan = $pertemuanModel->where('jadwal_id', $id)
            ->orderBy('pertemuan_ke', 'ASC')
            ->findAll();
        $pertemuanSaatIni = count($pertemuan);
        $totalPertemuan = 16; // Umumnya satu semester ada 16 pertemuan

        // Hitung statistik kehadiran (persentase kehadiran mahasiswa)
        $statistikAbsensi = [
            'hadir' => 0,
            'tidak_hadir' => 0,
            'izin' => 0,
            'sakit' => 0,
            'total' => 0,
            'persentase_kehadiran' => 0
        ];

        // Jika ada pertemuan, hitung statistik absensi
        if (count($pertemuan) > 0) {
            // Ambil semua mahasiswa di kelas
            $mahasiswa = $mahasiswaKelasModel->getMahasiswaByKelas($jadwal['kelas_id'], $id);

            $totalAbsensi = count($pertemuan) * count($mahasiswa);
            $totalHadir = 0;

            foreach ($pertemuan as $p) {
                // Ambil data absensi untuk pertemuan ini
                $absensiPertemuan = $absensiModel->where([
                    'pertemuan_id' => $p['pertemuan_id'],
                    'jadwal_id' => $id
                ])->findAll();

                foreach ($absensiPertemuan as $absen) {
                    if ($absen['status'] === 'hadir') {
                        $statistikAbsensi['hadir']++;
                        $totalHadir++;
                    } elseif ($absen['status'] === 'tidak_hadir') {
                        $statistikAbsensi['tidak_hadir']++;
                    } elseif ($absen['status'] === 'izin') {
                        $statistikAbsensi['izin']++;
                    } elseif ($absen['status'] === 'sakit') {
                        $statistikAbsensi['sakit']++;
                    }
                }
            }

            $statistikAbsensi['total'] = $totalAbsensi;
            $statistikAbsensi['persentase_kehadiran'] = $totalAbsensi > 0 ?
                round(($totalHadir / $totalAbsensi) * 100) : 0;
        }

        // Ambil statistik tugas
        $tugas = $assignmentModel->where('mapel_id', $jadwal['mapel_id'])
            ->where('dosen_id', $this->dosenId)
            ->findAll();

        $submissionStats = [
            'total_tugas' => count($tugas),
            'total_submission' => 0,
            'persentase_submission' => 0
        ];

        if (count($tugas) > 0) {
            $totalSubmission = 0;
            $totalExpected = count($tugas) * $jumlahMahasiswa;

            foreach ($tugas as $t) {
                $submissions = $submissionModel->where('assignment_id', $t['assignment_id'])->countAllResults();
                $totalSubmission += $submissions;
            }

            $submissionStats['total_submission'] = $totalSubmission;
            $submissionStats['persentase_submission'] = $totalExpected > 0 ?
                round(($totalSubmission / $totalExpected) * 100) : 0;
        }

        // Status kelas aktif atau tidak (berdasarkan jam dan hari sekarang)
        $isActive = false;
        $today = date('l');
        $hariIndonesia = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];
        $hariIni = $hariIndonesia[$today];

        if ($jadwal['hari'] === $hariIni) {
            $jamSekarang = date('H:i:s');
            if ($jamSekarang >= $jadwal['jam_mulai'] && $jamSekarang <= $jadwal['jam_selesai']) {
                $isActive = true;
            }
        }

        $data = [
            'id' => $id,
            'kelas_id' => $jadwal['jadwal_id'],
            'kelas' => $kelas,
            'jadwal' => $jadwal,
            'jumlah_mahasiswa' => $jumlahMahasiswa,
            'pertemuan_saat_ini' => $pertemuanSaatIni,
            'total_pertemuan' => $totalPertemuan,
            'statistik_absensi' => $statistikAbsensi,
            'statistik_tugas' => $submissionStats,
            'is_active' => $isActive
        ];

        return view('dosen/kelas_detail', $data);
    }

    public function manageAttendance($jadwal_id)
    {
        // Get jadwal information
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->select('jadwal.*, mata_pelajaran.nama_mapel, kelas.nama_kelas, mata_pelajaran.kode_mapel')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = jadwal.mapel_id')
            ->join('kelas', 'kelas.kelas_id = jadwal.kelas_id')
            ->where('jadwal.dosen_id', $this->dosenId) // Hardcoded dosen_id
            ->where('jadwal.jadwal_id', $jadwal_id)
            ->first();

        if (!$jadwal) {
            return redirect()->to('/dosen/list-kelas')->with('error', 'Jadwal tidak ditemukan');
        }

        // Get pertemuan information
        $pertemuanModel = new PertemuanModel();
        $pertemuan = $pertemuanModel->where('jadwal_id', $jadwal['jadwal_id'])
            ->orderBy('pertemuan_ke', 'ASC')
            ->findAll();

        // Get active pertemuan if any
        $activePertemuan = $pertemuanModel->where('jadwal_id', $jadwal['jadwal_id'])
            ->where('status_absensi', 'active')
            ->first();

        // Get students in this class
        $mahasiswaKelasModel = new \App\Models\MahasiswaKelasModel();
        $mahasiswa = $mahasiswaKelasModel->getMahasiswaWithAbsensiByKelas($jadwal_id, $activePertemuan ? $activePertemuan['pertemuan_id'] : null);

        // Get attendance statistics if active pertemuan exists
        $absensiStats = [
            'hadir' => 0,
            'tidak_hadir' => 0,
            'izin' => 0,
            'sakit' => 0
        ];

        if ($activePertemuan) {
            $absensiModel = new AbsensiModel();
            $absensi = $absensiModel->where('pertemuan_id', $activePertemuan['pertemuan_id'])->findAll();

            foreach ($absensi as $a) {
                if (isset($absensiStats[$a['status']])) {
                    $absensiStats[$a['status']]++;
                }
            }

            // Count not recorded as tidak_hadir
            $absensiStats['tidak_hadir'] += (count($mahasiswa) - count($absensi));
        }

        $data = [
            'kelas_id' => $jadwal_id,
            'jadwal' => $jadwal,
            'pertemuan' => $pertemuan,
            'activePertemuan' => $activePertemuan,
            'mahasiswa' => $mahasiswa,
            'absensiStats' => $absensiStats
        ];

        return view('dosen/manage_attendance', $data);
    }

    public function manageAttendanceByPertemuan($jadwal_id, $pertemuan_id)
    {
        // Get jadwal information
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->select('jadwal.*, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel, kelas.nama_kelas')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = jadwal.mapel_id')
            ->join('kelas', 'kelas.kelas_id = jadwal.kelas_id')
            ->where('jadwal.dosen_id', $this->dosenId) // Hardcoded dosen_id
            ->where('jadwal.jadwal_id', $jadwal_id)
            ->first();

        if (!$jadwal) {
            return redirect()->to('/dosen/list-kelas')->with('error', 'Jadwal tidak ditemukan');
        }

        // Get specific pertemuan
        $pertemuanModel = new PertemuanModel();
        $specificPertemuan = $pertemuanModel->find($pertemuan_id);

        if (!$specificPertemuan || $specificPertemuan['jadwal_id'] != $jadwal['jadwal_id']) {
            return redirect()->to('/dosen/list-kelas/' . $jadwal_id . '/absensi')
                ->with('error', 'Pertemuan tidak ditemukan');
        }

        // Get all pertemuan for this jadwal
        $pertemuan = $pertemuanModel->where('jadwal_id', $jadwal['jadwal_id'])
            ->orderBy('pertemuan_ke', 'ASC')
            ->findAll();

        // Get students with their attendance status for this pertemuan
        $mahasiswaKelasModel = new \App\Models\MahasiswaKelasModel();
        $mahasiswa = $mahasiswaKelasModel->getMahasiswaWithAbsensiByKelas($jadwal_id, $pertemuan_id);

        // Get attendance statistics
        $absensiStats = [
            'hadir' => 0,
            'tidak_hadir' => 0,
            'izin' => 0,
            'sakit' => 0
        ];

        $absensiModel = new AbsensiModel();
        $absensi = $absensiModel->where('pertemuan_id', $pertemuan_id)->findAll();

        foreach ($absensi as $a) {
            if (isset($absensiStats[$a['status']])) {
                $absensiStats[$a['status']]++;
            }
        }

        // Count not recorded as tidak_hadir
        $absensiStats['tidak_hadir'] += (count($mahasiswa) - count($absensi));

        log_message('info', "jadwal: " . json_encode($jadwal));

        $data = [
            'pertemuan_id' => $pertemuan_id,
            'kelas_id' => $jadwal_id,
            'jadwal' => $jadwal,
            'pertemuan' => $pertemuan,
            'activePertemuan' => $specificPertemuan,
            'mahasiswa' => $mahasiswa,
            'absensiStats' => $absensiStats
        ];

        return view('dosen/manage_attendance', $data);
    }

    public function createPertemuan($jadwal_id)
    {
        // Get jadwal information
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->select('jadwal.*')
            ->where('jadwal.dosen_id', $this->dosenId) // Hardcoded dosen_id
            ->where('jadwal.jadwal_id', $jadwal_id)
            ->first();

        if (!$jadwal) {
            return redirect()->to('/dosen/list-kelas')->with('error', 'Jadwal tidak ditemukan');
        }

        // Get existing pertemuan to determine next pertemuan_ke
        $pertemuanModel = new PertemuanModel();
        $lastPertemuan = $pertemuanModel->getLatestPertemuanByJadwal($jadwal['jadwal_id']);

        $nextPertemuanKe = 1;
        if ($lastPertemuan) {
            $nextPertemuanKe = $lastPertemuan['pertemuan_ke'] + 1;
        }

        $data = [
            'kelas_id' => $jadwal_id,
            'jadwal' => $jadwal,
            'nextPertemuanKe' => $nextPertemuanKe
        ];

        return view('dosen/create_pertemuan', $data);
    }

    public function savePertemuan($jadwal_id)
    {
        // Get jadwal information
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->where('jadwal_id', $jadwal_id)
            ->where('dosen_id', $this->dosenId) // Hardcoded dosen_id
            ->first();

        if (!$jadwal) {
            return redirect()->to('/dosen/list-kelas')->with('error', 'Jadwal tidak ditemukan');
        }

        $rules = [
            'pertemuan_ke' => 'required|integer|less_than_equal_to[16]|greater_than[0]',
            'tanggal' => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $pertemuanModel = new PertemuanModel();

        $data = [
            'jadwal_id' => $jadwal['jadwal_id'],
            'pertemuan_ke' => $this->request->getPost('pertemuan_ke'),
            'tanggal' => $this->request->getPost('tanggal'),
            'status_absensi' => 'inactive'
        ];

        $result = $pertemuanModel->createPertemuan($data);

        if ($result === false) {
            return redirect()->back()->withInput()->with('errors', $pertemuanModel->errors());
        }

        return redirect()->to('/dosen/list-kelas/' . $jadwal_id . '/absensi')
            ->with('success', 'Pertemuan berhasil dibuat');
    }

    public function openAttendance($kelas_id, $pertemuan_id)
    {
        $pertemuanModel = new PertemuanModel();
        $pertemuan = $pertemuanModel->find($pertemuan_id);

        // Check pertemuan exists and belongs to this class/dosen
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->where('jadwal_id', $pertemuan['jadwal_id'])
            ->where('dosen_id', $this->dosenId) // Hardcoded dosen_id
            ->first();

        if (!$jadwal) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pertemuan tidak valid'
            ]);
        }

        // Ensure no other active attendance for this class
        $activePertemuan = $pertemuanModel->where('jadwal_id', $jadwal['jadwal_id'])
            ->where('status_absensi', 'active')
            ->where('pertemuan_id !=', $pertemuan_id)
            ->first();

        if ($activePertemuan) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Masih ada absensi yang aktif untuk kelas ini'
            ]);
        }

        // Activate attendance
        $success = $pertemuanModel->update($pertemuan_id, [
            'status_absensi' => 'active',
            'waktu_mulai_absen' => date('Y-m-d H:i:s')
        ]);

        if (!$success) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal membuka absensi'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Absensi berhasil dibuka',
            'redirect' => base_url('dosen/list-kelas/' . $kelas_id . '/absensi')
        ]);
    }

    public function closeAttendance($jadwal_id, $pertemuan_id)
    {
        $pertemuanModel = new PertemuanModel();
        $pertemuan = $pertemuanModel->find($pertemuan_id);

        // Check pertemuan exists and belongs to this class/dosen
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->where('jadwal_id', $pertemuan['jadwal_id'])
            ->where('dosen_id', $this->dosenId) // Hardcoded dosen_id
            ->first();

        if (!$jadwal) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pertemuan tidak valid'
            ]);
        }

        // Make sure the pertemuan is active
        if ($pertemuan['status_absensi'] !== 'active') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Absensi ini tidak aktif'
            ]);
        }

        // Close attendance
        $success = $pertemuanModel->update($pertemuan_id, [
            'status_absensi' => 'closed',
            'waktu_selesai_absen' => date('Y-m-d H:i:s')
        ]);

        if (!$success) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menutup absensi'
            ]);
        }

        // Also make sure any students without attendance record are marked as tidak_hadir
        $mahasiswaKelasModel = new \App\Models\MahasiswaKelasModel();
        $mahasiswa = $mahasiswaKelasModel->getMahasiswaByKelas(null, $jadwal_id);

        $absensiModel = new AbsensiModel();
        foreach ($mahasiswa as $mhs) {
            $existingAbsensi = $absensiModel->where('pertemuan_id', $pertemuan_id)
                ->where('mahasiswa_id', $mhs['mahasiswa_id'])
                ->first();

            if (!$existingAbsensi) {
                // Create absensi record with tidak_hadir status
                $absensiModel->insert([
                    'pertemuan_id' => $pertemuan_id,
                    'jadwal_id' => $pertemuan['jadwal_id'],
                    'mahasiswa_id' => $mhs['mahasiswa_id'],
                    'tanggal' => $pertemuan['tanggal'],
                    'status' => 'tidak_hadir',
                    'keterangan' => 'Tidak hadir tanpa keterangan'
                ]);
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Absensi berhasil ditutup',
            'redirect' => base_url('dosen/list-kelas/' . $jadwal_id . '/absensi')
        ]);
    }

    public function saveAttendance($jadwal_id, $pertemuan_id)
    {
        $pertemuanModel = new PertemuanModel();
        $pertemuan = $pertemuanModel->find($pertemuan_id);

        if (!$pertemuan) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pertemuan tidak ditemukan'
            ]);
        }

        // Check if pertemuan belongs to this class/dosen
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->where('jadwal_id', $pertemuan['jadwal_id'])
            ->where('dosen_id', $this->dosenId) // Hardcoded dosen_id
            ->first();

        if (!$jadwal) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pertemuan tidak valid'
            ]);
        }

        // Get attendance data from POST
        $attendanceData = $this->request->getPost('attendance');
        if (!is_array($attendanceData)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Format data tidak valid'
            ]);
        }

        // Process and save attendance data
        $absensiModel = new AbsensiModel();
        $absensiData = [];

        foreach ($attendanceData as $mahasiswaId => $status) {
            if (!in_array($status, ['hadir', 'tidak_hadir', 'izin', 'sakit'])) {
                $status = 'tidak_hadir'; // Default if invalid
            }

            $keterangan = $this->request->getPost('keterangan_' . $mahasiswaId) ?? '';

            $absensiData[] = [
                'mahasiswa_id' => $mahasiswaId,
                'status' => $status,
                'keterangan' => $keterangan
            ];
        }

        log_message('info', "absensiData: " . json_encode($absensiData));

        $success = $absensiModel->batchSaveAbsensi($absensiData, $pertemuan_id);

        if (!$success) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menyimpan data absensi'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Data absensi berhasil disimpan',
            'redirect' => base_url('dosen/list-kelas/' . $jadwal_id . '/absensi/' . $pertemuan_id)
        ]);
    }

    public function rekapAttendance($jadwal_id)
    {
        // Get jadwal information
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->select('jadwal.*, mata_pelajaran.nama_mapel, kelas.nama_kelas')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = jadwal.mapel_id')
            ->join('kelas', 'kelas.kelas_id = jadwal.kelas_id')
            ->where('jadwal.dosen_id', $this->dosenId) // Hardcoded dosen_id
            ->where('jadwal.jadwal_id', $jadwal_id)
            ->first();

        if (!$jadwal) {
            return redirect()->to('/dosen/list-kelas')->with('error', 'Jadwal tidak ditemukan');
        }

        // Get pertemuan information
        $pertemuanModel = new PertemuanModel();
        $pertemuan = $pertemuanModel->where('jadwal_id', $jadwal['jadwal_id'])
            ->orderBy('pertemuan_ke', 'ASC')
            ->findAll();

        // Get students in this class
        $mahasiswaKelasModel = new \App\Models\MahasiswaKelasModel();
        $mahasiswa = $mahasiswaKelasModel->getMahasiswaByKelas(null, $jadwal_id);

        // Get rekap absensi for each student
        $absensiModel = new AbsensiModel();
        $rekapAbsensi = [];

        foreach ($mahasiswa as $mhs) {
            $rekap = $absensiModel->getRekapAbsensiByJadwalAndMahasiswa(
                $jadwal['jadwal_id'],
                $mhs['mahasiswa_id']
            );

            $rekapAbsensi[$mhs['mahasiswa_id']] = [
                'mahasiswa' => $mhs,
                'rekap' => $rekap
            ];
        }

        $data = [
            'kelas_id' => $jadwal_id,
            'jadwal' => $jadwal,
            'pertemuan' => $pertemuan,
            'rekapAbsensi' => $rekapAbsensi
        ];

        return view('dosen/rekap_attendance', $data);
    }

    public function editAttendance($jadwal_id, $pertemuan_id = null)
    {
        // Get jadwal information
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->select('jadwal.*, mata_pelajaran.nama_mapel, kelas.nama_kelas')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = jadwal.mapel_id')
            ->join('kelas', 'kelas.kelas_id = jadwal.kelas_id')
            ->where('jadwal.dosen_id', $this->dosenId) // Hardcoded dosen_id
            ->where('jadwal.jadwal_id', $jadwal_id)
            ->first();

        if (!$jadwal) {
            return redirect()->to('/dosen/list-kelas')->with('error', 'Jadwal tidak ditemukan');
        }

        // Get pertemuan information
        $pertemuanModel = new PertemuanModel();

        // Jika pertemuan_id disediakan, ambil data pertemuan spesifik
        if ($pertemuan_id) {
            $pertemuan = $pertemuanModel->getPertemuanById($pertemuan_id);

            if (!$pertemuan || $pertemuan['jadwal_id'] != $jadwal['jadwal_id']) {
                return redirect()->to('/dosen/list-kelas/' . $jadwal_id . '/absensi')->with('error', 'Pertemuan tidak ditemukan');
            }

            // Ambil data absensi untuk pertemuan ini
            $absensiModel = new AbsensiModel();
            $absensiList = $absensiModel->getAbsensiByPertemuanWithMahasiswa($pertemuan_id);

            // Ambil semua mahasiswa yang terdaftar di kelas ini
            $db = \Config\Database::connect();
            $mahasiswaList = $db->table('mahasiswa_kelas')
                ->select('mahasiswa.mahasiswa_id, mahasiswa.nim, mahasiswa.nama_lengkap')
                ->join('mahasiswa', 'mahasiswa.mahasiswa_id = mahasiswa_kelas.mahasiswa_id')
                ->where('mahasiswa_kelas.jadwal_id', $jadwal_id)
                ->orderBy('mahasiswa.nim', 'ASC')
                ->get()->getResultArray();

            // Gabungkan data mahasiswa dengan data absensi
            foreach ($mahasiswaList as &$mhs) {
                $mhs['absensi'] = null;
                foreach ($absensiList as $absensi) {
                    if ($absensi['mahasiswa_id'] == $mhs['mahasiswa_id']) {
                        $mhs['absensi'] = $absensi;
                        break;
                    }
                }
            }

            $data = [
                'kelas_id' => $jadwal_id,
                'jadwal' => $jadwal,
                'pertemuan' => $pertemuan,
                'pertemuan_id' => $pertemuan_id,
                'mahasiswa' => $mahasiswaList
            ];
        } else {
            // Jika pertemuan_id tidak disediakan, tampilkan daftar pertemuan
            $pertemuanList = $pertemuanModel->where('jadwal_id', $jadwal['jadwal_id'])
                ->orderBy('pertemuan_ke', 'ASC')
                ->findAll();

            $data = [
                'kelas_id' => $jadwal_id,
                'jadwal' => $jadwal,
                'pertemuan' => $pertemuanList
            ];
        }

        return view('dosen/edit_attendance', $data);
    }

    /**
     * Update data absensi untuk pertemuan tertentu
     */
    public function updateAttendance($jadwal_id, $pertemuan_id)
    {
        // Validasi akses
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->select('jadwal.*')
            ->where('jadwal.dosen_id', $this->dosenId)
            ->where('jadwal.jadwal_id', $jadwal_id)
            ->first();

        if (!$jadwal) {
            return redirect()->to('/dosen/list-kelas')->with('error', 'Anda tidak memiliki akses ke kelas ini');
        }

        // Validasi pertemuan
        $pertemuanModel = new PertemuanModel();
        $pertemuan = $pertemuanModel->find($pertemuan_id);

        if (!$pertemuan || $pertemuan['jadwal_id'] != $jadwal['jadwal_id']) {
            return redirect()->to('/dosen/list-kelas/' . $jadwal_id . '/absensi')->with('error', 'Pertemuan tidak ditemukan');
        }

        // Ambil data dari form
        $attendance = $this->request->getPost('attendance');
        $keterangan = $this->request->getPost();

        if (!$attendance) {
            return redirect()->back()->with('error', 'Tidak ada data absensi yang dikirim');
        }

        // Proses data absensi
        $absensiModel = new AbsensiModel();
        $success = true;
        $dataAbsensi = [];

        foreach ($attendance as $mahasiswaId => $status) {
            $keteranganKey = 'keterangan_' . $mahasiswaId;
            $keteranganValue = isset($keterangan[$keteranganKey]) ? $keterangan[$keteranganKey] : '';

            $dataAbsensi[] = [
                'mahasiswa_id' => $mahasiswaId,
                'status' => $status,
                'keterangan' => $keteranganValue
            ];
        }

        if (!$absensiModel->batchSaveAbsensi($dataAbsensi, $pertemuan_id)) {
            $success = false;
        }

        if ($success) {
            return redirect()->to('/dosen/list-kelas/' . $jadwal_id . '/absensi/' . $pertemuan_id)
                ->with('success', 'Data absensi berhasil diperbarui');
        } else {
            return redirect()->back()->with('error', 'Gagal memperbarui data absensi');
        }
    }

    public function manageMaterials($jadwal_id)
    {
        // Validasi akses dosen untuk kelas ini
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->where('jadwal_id', $jadwal_id)
            ->where('dosen_id', $this->dosenId)
            ->first();

        if (!$jadwal) {
            return redirect()->to('/dosen/list-kelas')->with('error', 'Anda tidak memiliki akses ke kelas ini');
        }

        // Ambil data mata pelajaran dari jadwal
        $mataPelajaranModel = new MataPelajaranModel();
        $mapel = $mataPelajaranModel->find($jadwal['mapel_id']);

        // Ambil data kelas
        $kelasModel = new KelasModel();
        $kelas = $kelasModel->find($jadwal['kelas_id']);

        // Ambil daftar materi
        $materiModel = new MateriModel();
        $materiList = $materiModel->where('mapel_id', $jadwal['mapel_id'])
            ->where('dosen_id', $this->dosenId)
            ->orderBy('pertemuan_ke', 'ASC')
            ->findAll();

        // Ambil daftar pertemuan untuk dropdown
        $pertemuanModel = new PertemuanModel();
        $pertemuanList = $pertemuanModel->where('jadwal_id', $jadwal['jadwal_id'])
            ->orderBy('pertemuan_ke', 'ASC')
            ->findAll();

        $data = [
            'kelas_id' => $jadwal_id,
            'jadwal' => $jadwal,
            'mapel' => $mapel,
            'kelas' => $kelas,
            'materi_list' => $materiList,
            'pertemuan_list' => $pertemuanList
        ];

        return view('dosen/manage_materials', $data);
    }

    public function viewMaterial($jadwal_id, $id)
    {
        // Validasi akses dosen untuk kelas ini
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->where('jadwal_id', $jadwal_id)
            ->where('dosen_id', $this->dosenId)
            ->first();

        if (!$jadwal) {
            return redirect()->to('/dosen/list-kelas')->with('error', 'Anda tidak memiliki akses ke kelas ini');
        }

        // Ambil detail materi
        $materiModel = new MateriModel();
        $materi = $materiModel->getMateriById($id);

        if (!$materi || $materi['dosen_id'] != $this->dosenId) {
            return redirect()->to('/dosen/list-kelas/' . $jadwal_id . '/materi')
                ->with('error', 'Materi tidak ditemukan atau Anda tidak memiliki akses');
        }

        // Tambahkan info file
        $fileInfo = pathinfo($materi['file_path']);
        $fileSize = file_exists(FCPATH . $materi['file_path']) ?
            filesize(FCPATH . $materi['file_path']) : 0;
        $fileSize = round($fileSize / 1024 / 1024, 2); // Convert to MB

        $data = [
            'kelas_id' => $jadwal_id,
            'materi' => $materi,
            'file_info' => $fileInfo,
            'file_size' => $fileSize
        ];

        return view('dosen/view_material', $data);
    }

    public function editMaterial($jadwal_id, $id)
    {
        // Validasi akses dosen untuk kelas ini
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->where('jadwal_id', $jadwal_id)
            ->where('dosen_id', $this->dosenId)
            ->first();

        if (!$jadwal) {
            return redirect()->to('/dosen/list-kelas')->with('error', 'Anda tidak memiliki akses ke kelas ini');
        }

        // Ambil detail materi
        $materiModel = new MateriModel();
        $materi = $materiModel->getMateriById($id);

        if (!$materi || $materi['dosen_id'] != $this->dosenId) {
            return redirect()->to('/dosen/list-kelas/' . $jadwal_id . '/materi')
                ->with('error', 'Materi tidak ditemukan atau Anda tidak memiliki akses');
        }

        // Ambil daftar pertemuan
        $pertemuanModel = new PertemuanModel();
        $pertemuanList = $pertemuanModel->where('jadwal_id', $jadwal['jadwal_id'])
            ->orderBy('pertemuan_ke', 'ASC')
            ->findAll();

        // File info
        $fileInfo = pathinfo($materi['file_path']);
        $fileSize = file_exists(FCPATH . $materi['file_path']) ?
            filesize(FCPATH . $materi['file_path']) : 0;
        $fileSize = round($fileSize / 1024 / 1024, 2); // Convert to MB

        $data = [
            'kelas_id' => $jadwal_id,
            'materi' => $materi,
            'pertemuan_list' => $pertemuanList,
            'file_info' => $fileInfo,
            'file_size' => $fileSize
        ];

        return view('dosen/edit_material', $data);
    }

    public function addMaterial($jadwal_id)
    {
        // Validasi akses
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->where('jadwal_id', $jadwal_id)
            ->where('dosen_id', $this->dosenId)
            ->first();

        if (!$jadwal) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke kelas ini'
            ]);
        }

        // Validasi input
        $rules = [
            'judul' => 'required|min_length[3]|max_length[255]',
            'pertemuan_ke' => 'required|integer|less_than_equal_to[16]|greater_than[0]',
            'deskripsi' => 'permit_empty',
            'file_materi' => 'uploaded[file_materi]|max_size[file_materi,10240]|mime_in[file_materi,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation]'
        ];

        $messages = [
            'judul' => [
                'required' => 'Judul materi harus diisi',
                'min_length' => 'Judul materi minimal 3 karakter',
                'max_length' => 'Judul materi maksimal 255 karakter'
            ],
            'pertemuan_ke' => [
                'required' => 'Pertemuan harus diisi',
                'integer' => 'Pertemuan harus berupa angka',
                'less_than_equal_to' => 'Pertemuan maksimal 16',
                'greater_than' => 'Pertemuan minimal 1'
            ],
            'file_materi' => [
                'uploaded' => 'File materi harus diunggah',
                'max_size' => 'Ukuran file maksimal 10MB',
                'mime_in' => 'Format file harus PDF, DOCX, atau PPTX'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ]);
        }

        // Upload file
        $file = $this->request->getFile('file_materi');
        if ($file->isValid() && !$file->hasMoved()) {
            // Buat direktori jika belum ada
            $uploadPath = 'uploads/materi/';
            if (!is_dir(FCPATH . $uploadPath)) {
                mkdir(FCPATH . $uploadPath, 0777, true);
            }

            // Generate nama file yang unik
            $fileName = $file->getRandomName();
            $file->move(FCPATH . $uploadPath, $fileName);

            // Simpan data materi
            $materiModel = new MateriModel();
            $data = [
                'mapel_id' => $jadwal['mapel_id'],
                'dosen_id' => $this->dosenId,
                'judul' => $this->request->getPost('judul'),
                'deskripsi' => $this->request->getPost('deskripsi'),
                'pertemuan_ke' => $this->request->getPost('pertemuan_ke'),
                'file_path' => $uploadPath . $fileName,
                'tanggal_upload' => date('Y-m-d')
            ];

            $insertId = $materiModel->insertMateri($data);

            if ($insertId === false) {
                // Hapus file yang sudah diupload jika gagal insert ke database
                if (file_exists(FCPATH . $uploadPath . $fileName)) {
                    unlink(FCPATH . $uploadPath . $fileName);
                }

                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal menyimpan materi',
                    'errors' => $materiModel->errors()
                ]);
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Materi berhasil ditambahkan',
                'redirect' => base_url('dosen/list-kelas/' . $jadwal_id . '/materi')
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal mengunggah file',
                'error' => $file->getErrorString()
            ]);
        }
    }

    public function updateMaterial($jadwal_id, $id)
    {
        // Validasi akses
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->where('jadwal_id', $jadwal_id)
            ->where('dosen_id', $this->dosenId)
            ->first();

        if (!$jadwal) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke kelas ini'
            ]);
        }

        // Ambil data materi yang akan diupdate
        $materiModel = new MateriModel();
        $materi = $materiModel->find($id);

        if (!$materi || $materi['dosen_id'] != $this->dosenId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Materi tidak ditemukan atau Anda tidak memiliki akses'
            ]);
        }

        // Validasi input
        $rules = [
            'judul' => 'required|min_length[3]|max_length[255]',
            'pertemuan_ke' => 'required|integer|less_than_equal_to[16]|greater_than[0]',
            'deskripsi' => 'permit_empty',
            'file_materi' => 'permit_empty|max_size[file_materi,10240]|mime_in[file_materi,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation]'
        ];

        $messages = [
            'judul' => [
                'required' => 'Judul materi harus diisi',
                'min_length' => 'Judul materi minimal 3 karakter',
                'max_length' => 'Judul materi maksimal 255 karakter'
            ],
            'pertemuan_ke' => [
                'required' => 'Pertemuan harus diisi',
                'integer' => 'Pertemuan harus berupa angka',
                'less_than_equal_to' => 'Pertemuan maksimal 16',
                'greater_than' => 'Pertemuan minimal 1'
            ],
            'file_materi' => [
                'max_size' => 'Ukuran file maksimal 10MB',
                'mime_in' => 'Format file harus PDF, DOCX, atau PPTX'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ]);
        }

        // Siapkan data yang akan diupdate
        $data = [
            'judul' => $this->request->getPost('judul'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'pertemuan_ke' => $this->request->getPost('pertemuan_ke')
        ];

        // Cek apakah ada file baru yang diupload
        $file = $this->request->getFile('file_materi');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Buat direktori jika belum ada
            $uploadPath = 'uploads/materi/';
            if (!is_dir(FCPATH . $uploadPath)) {
                mkdir(FCPATH . $uploadPath, 0777, true);
            }

            // Hapus file lama jika ada
            if (file_exists(FCPATH . $materi['file_path']) && $materi['file_path'] != '') {
                unlink(FCPATH . $materi['file_path']);
            }

            // Upload file baru
            $fileName = $file->getRandomName();
            $file->move(FCPATH . $uploadPath, $fileName);
            $data['file_path'] = $uploadPath . $fileName;
        }

        // Update data materi
        $result = $materiModel->updateMateri($id, $data);

        if ($result === false) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal memperbarui materi',
                'errors' => $materiModel->errors()
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Materi berhasil diperbarui',
            'redirect' => base_url('dosen/list-kelas/' . $jadwal_id . '/materi')
        ]);
    }

    public function deleteMaterial($jadwal_id, $id)
    {
        // Validasi akses
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->where('jadwal_id', $jadwal_id)
            ->where('dosen_id', $this->dosenId)
            ->first();

        if (!$jadwal) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke kelas ini'
            ]);
        }

        // Ambil data materi yang akan dihapus
        $materiModel = new MateriModel();
        $materi = $materiModel->find($id);

        if (!$materi || $materi['dosen_id'] != $this->dosenId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Materi tidak ditemukan atau Anda tidak memiliki akses'
            ]);
        }

        // Hapus materi dari database dan file
        $result = $materiModel->deleteMateriSafe($id, $this->dosenId);

        if (!$result) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menghapus materi'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Materi berhasil dihapus',
            'redirect' => base_url('dosen/list-kelas/' . $jadwal_id . '/materi')
        ]);
    }

    public function manageAssignments($jadwal_id)
    {
        // Validasi akses dosen untuk kelas ini
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->where('jadwal_id', $jadwal_id)
            ->where('dosen_id', $this->dosenId)
            ->first();

        if (!$jadwal) {
            return redirect()->to('/dosen/list-kelas')->with('error', 'Anda tidak memiliki akses ke kelas ini');
        }

        // Ambil data mata pelajaran dari jadwal
        $mataPelajaranModel = new MataPelajaranModel();
        $mapel = $mataPelajaranModel->find($jadwal['mapel_id']);

        // Ambil data kelas
        $kelasModel = new KelasModel();
        $kelas = $kelasModel->find($jadwal['kelas_id']);

        log_message('debug', 'Jadwal: ' . json_encode($jadwal));

        // Ambil daftar tugas untuk mata pelajaran ini
        $assignmentModel = new AssignmentModel();
        $assignments = $assignmentModel->getAssignmentsByMapel($jadwal['mapel_id']);

        // Ambil jumlah mahasiswa di kelas ini
        $mahasiswaKelasModel = new \App\Models\MahasiswaKelasModel();
        $jumlahMahasiswa = $mahasiswaKelasModel->countMahasiswaInKelas($jadwal_id);

        // Hitung status dan statistik pengumpulan tugas
        foreach ($assignments as $key => $assignment) {
            // Status berdasarkan deadline
            $deadline = strtotime($assignment['deadline']);
            $now = time();

            if ($deadline < $now) {
                $assignments[$key]['status'] = 'Selesai';
            } elseif ($deadline > $now && $deadline < ($now + (2 * 24 * 60 * 60))) { // 2 hari ke depan
                $assignments[$key]['status'] = 'Aktif';
            } else {
                $assignments[$key]['status'] = 'Mendatang';
            }

            // Statistik pengumpulan
            $submissionModel = new \App\Models\SubmissionModel();
            $stats = $submissionModel->getSubmissionStats($assignment['assignment_id'], $jadwal_id);
            $assignments[$key]['submission_stats'] = $stats;
        }

        $data = [
            'kelas_id' => $jadwal_id,
            'jadwal' => $jadwal,
            'mapel' => $mapel,
            'kelas' => $kelas,
            'assignments' => $assignments,
            'jumlah_mahasiswa' => $jumlahMahasiswa
        ];

        log_message('debug', 'Data assignments: ' . json_encode($data));

        return view('dosen/manage_assignments', $data);
    }

    public function viewAssignment($jadwal_id, $id)
    {
        // Validasi akses dosen untuk kelas ini
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->where('jadwal_id', $jadwal_id)
            ->where('dosen_id', $this->dosenId)
            ->first();

        if (!$jadwal) {
            return redirect()->to('/dosen/list-kelas')->with('error', 'Anda tidak memiliki akses ke kelas ini');
        }

        // Ambil data tugas
        $assignmentModel = new AssignmentModel();
        $assignment = $assignmentModel->getAssignmentById($id);

        if (!$assignment || $assignment['dosen_id'] != $this->dosenId) {
            return redirect()->to('/dosen/list-kelas/' . $jadwal_id . '/tugas')
                ->with('error', 'Tugas tidak ditemukan atau Anda tidak memiliki akses');
        }

        // Verifikasi tugas ini adalah untuk mata pelajaran yang tepat
        if ($assignment['mapel_id'] != $jadwal['mapel_id']) {
            return redirect()->to('/dosen/list-kelas/' . $jadwal_id . '/tugas')
                ->with('error', 'Tugas ini tidak terkait dengan mata pelajaran di kelas ini');
        }

        // Ambil data kelas
        $kelasModel = new KelasModel();
        $kelas = $kelasModel->find($jadwal['kelas_id']);

        // Ambil daftar submission untuk tugas ini
        $submissionModel = new \App\Models\SubmissionModel();
        $submissions = $submissionModel->getSubmissionsByAssignment($id);

        // Ambil jumlah mahasiswa di kelas
        $mahasiswaKelasModel = new \App\Models\MahasiswaKelasModel();
        $jumlahMahasiswa = $mahasiswaKelasModel->countMahasiswaInKelas($jadwal_id);

        // Hitung statistik pengumpulan
        $stats = $submissionModel->getSubmissionStats($id, $jadwal_id);

        // Ambil daftar semua mahasiswa di kelas beserta status submissionnya
        $mahasiswa = $mahasiswaKelasModel->getMahasiswaByKelasWithSubmission($jadwal_id, $id);

        $data = [
            'kelas_id' => $jadwal_id,
            'assignment' => $assignment,
            'kelas' => $kelas,
            'submissions' => $submissions,
            'stats' => $stats,
            'mahasiswa' => $mahasiswa,
            'jumlah_mahasiswa' => $jumlahMahasiswa
        ];

        log_message('debug', 'Data view assignment Dosen ROUtes: ' . json_encode($data));

        return view('dosen/view_assignment', $data);
    }

    public function editAssignment($jadwal_id, $id)
    {
        // Validasi akses dosen untuk kelas ini
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->where('jadwal_id', $jadwal_id)
            ->where('dosen_id', $this->dosenId)
            ->first();

        if (!$jadwal) {
            return redirect()->to('/dosen/list-kelas')->with('error', 'Anda tidak memiliki akses ke kelas ini');
        }

        // Ambil data tugas
        $assignmentModel = new AssignmentModel();
        $assignment = $assignmentModel->getAssignmentById($id);

        if (!$assignment || $assignment['dosen_id'] != $this->dosenId) {
            return redirect()->to('/dosen/list-kelas/' . $jadwal_id . '/tugas')
                ->with('error', 'Tugas tidak ditemukan atau Anda tidak memiliki akses');
        }

        // Ambil data mata pelajaran dan kelas
        $mataPelajaranModel = new MataPelajaranModel();
        $mapel = $mataPelajaranModel->find($jadwal['mapel_id']);

        $kelasModel = new KelasModel();
        $kelas = $kelasModel->find($jadwal['kelas_id']);

        $data = [
            'kelas_id' => $jadwal_id,
            'assignment' => $assignment,
            'mapel' => $mapel,
            'kelas' => $kelas
        ];

        return view('dosen/edit_assignment', $data);
    }

    public function viewAssignmentEdit($jadwal_id, $id)
    {
        // Validasi akses dosen untuk kelas ini
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->where('jadwal_id', $jadwal_id)
            ->where('dosen_id', $this->dosenId)
            ->first();

        if (!$jadwal) {
            return redirect()->to('/dosen/list-kelas')->with('error', 'Anda tidak memiliki akses ke kelas ini');
        }

        // Ambil data tugas
        $assignmentModel = new AssignmentModel();
        $assignment = $assignmentModel->getAssignmentById($id);

        if (!$assignment || $assignment['dosen_id'] != $this->dosenId) {
            return redirect()->to('/dosen/list-kelas/' . $jadwal_id . '/tugas')
                ->with('error', 'Tugas tidak ditemukan atau Anda tidak memiliki akses');
        }

        // Ambil daftar submission untuk tugas ini
        $submissionModel = new \App\Models\SubmissionModel();
        $submissions = $submissionModel->getSubmissionsByAssignment($id);

        // Ambil data mahasiswa di kelas beserta status submissionnya
        $mahasiswaKelasModel = new \App\Models\MahasiswaKelasModel();
        $mahasiswa = $mahasiswaKelasModel->getMahasiswaByKelasWithSubmission($jadwal_id, $id);

        $data = [
            'kelas_id' => $jadwal_id,
            'assignment' => $assignment,
            'submissions' => $submissions,
            'mahasiswa' => $mahasiswa
        ];

        return view('dosen/view_assignment_edit', $data);
    }

    public function manageGrades($jadwal_id)
    {
        // Validasi akses dosen untuk kelas ini
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->where('jadwal_id', $jadwal_id)
            ->where('dosen_id', $this->dosenId)
            ->first();

        if (!$jadwal) {
            return redirect()->to('/dosen/list-kelas')->with('error', 'Anda tidak memiliki akses ke kelas ini');
        }

        // Ambil data mata pelajaran dari jadwal
        $mataPelajaranModel = new MataPelajaranModel();
        $mapel = $mataPelajaranModel->find($jadwal['mapel_id']);

        // Ambil data kelas
        $kelasModel = new KelasModel();
        $kelas = $kelasModel->find($jadwal['kelas_id']);

        // Ambil data semester
        $semesterModel = new \App\Models\SemesterModel();
        $semester = $semesterModel->find($jadwal['semester_id']);

        // Ambil komposisi nilai untuk mata pelajaran ini
        $komposisiNilaiModel = new \App\Models\KomposisiNilaiModel();
        $komposisiNilai = $komposisiNilaiModel->getKomposisiNilaiByMapelId($jadwal['mapel_id']);

        // Jika tidak ada komposisi nilai, buat default
        if (!$komposisiNilai) {
            $komposisiNilai = [
                'nilai_kehadiran' => 30,
                'nilai_tugas' => 20,
                'nilai_uts' => 25,
                'nilai_uas' => 25
            ];
        }

        // Ambil data nilai mahasiswa
        $nilaiAkhirModel = new \App\Models\NilaiAkhirModel();
        $nilaiMahasiswa = $nilaiAkhirModel->getNilaiByKelas(
            $jadwal_id,
            $jadwal['mapel_id'],
            $semester['nama_semester'],
            $semester['tahun_ajaran']
        );

        // Hitung jumlah mahasiswa di kelas
        $mahasiswaKelasModel = new \App\Models\MahasiswaKelasModel();
        $jumlahMahasiswa = $mahasiswaKelasModel->where('jadwal_id', $jadwal_id)->countAllResults();

        // Hitung rata-rata nilai kelas
        $totalNilai = 0;
        $countNilai = 0;

        // Hitung distribusi nilai
        $distribusi = [
            'A' => 0, // 81-100
            'B' => 0, // 71-80
            'C' => 0, // 61-70
            'D' => 0, // 51-60
            'E' => 0  // 0-50
        ];

        foreach ($nilaiMahasiswa as $nilai) {
            if (isset($nilai['nilai_akhir'])) {
                $totalNilai += $nilai['nilai_akhir'];
                $countNilai++;

                // Hitung distribusi berdasarkan grade yang ada
                if (isset($nilai['grade'])) {
                    $distribusi[$nilai['grade']]++;
                } else {
                    // Jika grade tidak ada, hitung berdasarkan nilai akhir
                    if ($nilai['nilai_akhir'] >= 81) {
                        $distribusi['A']++;
                    } elseif ($nilai['nilai_akhir'] >= 71) {
                        $distribusi['B']++;
                    } elseif ($nilai['nilai_akhir'] >= 61) {
                        $distribusi['C']++;
                    } elseif ($nilai['nilai_akhir'] >= 51) {
                        $distribusi['D']++;
                    } else {
                        $distribusi['E']++;
                    }
                }
            }
        }

        $rataRataNilai = $countNilai > 0 ? round($totalNilai / $countNilai, 1) : 0;

        // Ambil data dosen
        $dosenModel = new \App\Models\DosenModel();
        $dosen = $dosenModel->find($this->dosenId);

        $data = [
            'kelas_id' => $jadwal_id,
            'jadwal' => $jadwal,
            'mapel' => $mapel,
            'kelas' => $kelas,
            'semester' => $semester,
            'komposisi_nilai' => $komposisiNilai,
            'nilai_mahasiswa' => $nilaiMahasiswa,
            'rata_rata_nilai' => $rataRataNilai,
            'distribusi_nilai' => $distribusi,
            'jumlah_mahasiswa' => $jumlahMahasiswa,
            'dosen' => $dosen,
            'id' => $jadwal_id // untuk kompatibilitas
        ];

        return view('dosen/view_grade', $data);
    }

    public function editGrade($jadwal_id)
    {
        // Validasi akses dosen untuk kelas ini
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->where('jadwal_id', $jadwal_id)
            ->where('dosen_id', $this->dosenId)
            ->first();

        if (!$jadwal) {
            return redirect()->to('/dosen/list-kelas')->with('error', 'Anda tidak memiliki akses ke kelas ini');
        }

        // Ambil data mata pelajaran dari jadwal
        $mataPelajaranModel = new MataPelajaranModel();
        $mapel = $mataPelajaranModel->find($jadwal['mapel_id']);

        // Ambil data kelas
        $kelasModel = new KelasModel();
        $kelas = $kelasModel->find($jadwal['kelas_id']);

        // Ambil data semester
        $semesterModel = new \App\Models\SemesterModel();
        $semester = $semesterModel->find($jadwal['semester_id']);

        // Ambil komposisi nilai untuk mata pelajaran ini
        $komposisiNilaiModel = new \App\Models\KomposisiNilaiModel();
        $komposisiNilai = $komposisiNilaiModel->getKomposisiNilaiByMapelId($jadwal['mapel_id']);

        // Jika tidak ada komposisi nilai, buat default
        if (!$komposisiNilai) {
            $komposisiNilai = [
                'nilai_kehadiran' => 30,
                'nilai_tugas' => 20,
                'nilai_uts' => 25,
                'nilai_uas' => 25
            ];
        }

        // Ambil daftar mahasiswa di kelas ini beserta nilai (jika ada)
        $mahasiswaKelasModel = new \App\Models\MahasiswaKelasModel();
        $mahasiswa = $mahasiswaKelasModel->getMahasiswaByKelas(null, $jadwal_id);

        // Hitung jumlah mahasiswa di kelas
        $jumlahMahasiswa = count($mahasiswa);

        // Ambil nilai yang sudah ada
        $nilaiAkhirModel = new \App\Models\NilaiAkhirModel();

        // Hitung data-data yang diperlukan
        $totalNilai = 0;
        $countNilai = 0;

        foreach ($mahasiswa as &$mhs) {
            $nilai = $nilaiAkhirModel->getNilaiByMahasiswaMapel(
                $jadwal_id,
                $mhs['mahasiswa_id'],
                $jadwal['mapel_id'],
                $semester['nama_semester'],
                $semester['tahun_ajaran']
            );

            if ($nilai) {
                $mhs['nilai'] = $nilai;
                if (isset($nilai['nilai_akhir'])) {
                    $totalNilai += $nilai['nilai_akhir'];
                    $countNilai++;
                }
            } else {
                $mhs['nilai'] = [
                    'nilai_absensi' => null,
                    'nilai_tugas' => null,
                    'nilai_uts' => null,
                    'nilai_uas' => null,
                    'nilai_akhir' => null,
                    'grade' => null
                ];
            }
        }

        $rataRataNilai = $countNilai > 0 ? round($totalNilai / $countNilai, 1) : 0;

        // Ambil data dosen
        $dosenModel = new \App\Models\DosenModel();
        $dosen = $dosenModel->find($this->dosenId);

        $data = [
            'kelas_id' => $jadwal_id,
            'jadwal' => $jadwal,
            'mapel' => $mapel,
            'kelas' => $kelas,
            'semester' => $semester,
            'komposisi_nilai' => $komposisiNilai,
            'mahasiswa' => $mahasiswa,
            'rata_rata_nilai' => $rataRataNilai,
            'jumlah_mahasiswa' => $jumlahMahasiswa,
            'dosen' => $dosen,
            'id' => $jadwal_id // untuk kompatibilitas
        ];

        return view('dosen/edit_grade', $data);
    }

    public function saveGrade($jadwal_id)
    {
        // Validasi akses dosen untuk kelas ini
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->where('jadwal_id', $jadwal_id)
            ->where('dosen_id', $this->dosenId)
            ->first();

        if (!$jadwal) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses ke kelas ini'
                ]);
            }
            return redirect()->to('/dosen/list-kelas')->with('error', 'Anda tidak memiliki akses ke kelas ini');
        }

        // Ambil data semester
        $semesterModel = new \App\Models\SemesterModel();
        $semester = $semesterModel->find($jadwal['semester_id']);

        // Ambil komposisi nilai untuk mata pelajaran ini
        $komposisiNilaiModel = new \App\Models\KomposisiNilaiModel();
        $komposisiNilai = $komposisiNilaiModel->getKomposisiNilaiByMapelId($jadwal['mapel_id']);

        // Jika tidak ada komposisi nilai, buat default
        if (!$komposisiNilai) {
            $komposisiNilai = [
                'nilai_kehadiran' => 30,
                'nilai_tugas' => 20,
                'nilai_uts' => 25,
                'nilai_uas' => 25
            ];
        }

        // Proses input nilai
        if ($this->request->getMethod() === 'POST') {
            $nilaiData = $this->request->getPost('nilai');

            // Validasi data nilai
            $validation = \Config\Services::validation();
            $validation->setRules([
                'nilai.*.nilai_absensi' => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
                'nilai.*.nilai_tugas' => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
                'nilai.*.nilai_uts' => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
                'nilai.*.nilai_uas' => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
            ]);

            if (!$validation->run(['nilai' => $nilaiData])) {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Validasi gagal. Pastikan nilai antara 0-100.',
                        'errors' => $validation->getErrors()
                    ]);
                }
                return redirect()->back()->with('error', 'Validasi gagal. Pastikan nilai antara 0-100.')->withInput();
            }

            // Proses penyimpanan nilai
            $nilaiAkhirModel = new \App\Models\NilaiAkhirModel();
            $success = true;
            $errorMessage = '';

            foreach ($nilaiData as $mahasiswaId => $nilai) {
                // Hanya proses jika ada setidaknya satu nilai yang diisi
                if (
                    !empty($nilai['nilai_absensi']) || !empty($nilai['nilai_tugas']) ||
                    !empty($nilai['nilai_uts']) || !empty($nilai['nilai_uas'])
                ) {

                    // Hitung nilai akhir
                    $nilaiAkhir = 0;
                    $bobot = 0;

                    if (!empty($nilai['nilai_absensi'])) {
                        $nilaiAkhir += $nilai['nilai_absensi'] * ($komposisiNilai['nilai_kehadiran'] / 100);
                        $bobot += $komposisiNilai['nilai_kehadiran'];
                    }

                    if (!empty($nilai['nilai_tugas'])) {
                        $nilaiAkhir += $nilai['nilai_tugas'] * ($komposisiNilai['nilai_tugas'] / 100);
                        $bobot += $komposisiNilai['nilai_tugas'];
                    }

                    if (!empty($nilai['nilai_uts'])) {
                        $nilaiAkhir += $nilai['nilai_uts'] * ($komposisiNilai['nilai_uts'] / 100);
                        $bobot += $komposisiNilai['nilai_uts'];
                    }

                    if (!empty($nilai['nilai_uas'])) {
                        $nilaiAkhir += $nilai['nilai_uas'] * ($komposisiNilai['nilai_uas'] / 100);
                        $bobot += $komposisiNilai['nilai_uas'];
                    }

                    // Normalisasi nilai jika tidak semua komponen diisi
                    if ($bobot > 0 && $bobot < 100) {
                        $nilaiAkhir = $nilaiAkhir * (100 / $bobot);
                    }

                    $nilai['nilai_akhir'] = round($nilaiAkhir, 2);

                    // Tentukan grade
                    $nilai['grade'] = $nilaiAkhirModel->getNilaiGrade($nilai['nilai_akhir']);

                    // Simpan nilai
                    $result = $nilaiAkhirModel->saveNilai([
                        'mahasiswa_id' => $mahasiswaId,
                        'mapel_id' => $jadwal['mapel_id'],
                        'jadwal_id' => $jadwal_id,
                        'semester' => $semester['semester_id'],
                        'tahun_ajaran' => $semester['tahun_ajaran'],
                        'nilai_absensi' => $nilai['nilai_absensi'],
                        'nilai_tugas' => $nilai['nilai_tugas'],
                        'nilai_uts' => $nilai['nilai_uts'],
                        'nilai_uas' => $nilai['nilai_uas'],
                        'nilai_akhir' => $nilai['nilai_akhir'],
                        'grade' => $nilai['grade']
                    ]);

                    if (!$result) {
                        $success = false;
                        $errorMessage = 'Gagal menyimpan beberapa nilai.';
                    }
                }
            }

            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => $success,
                    'message' => $success ? 'Nilai berhasil disimpan' : $errorMessage,
                    'redirect' => $success ? site_url('dosen/list-kelas/' . $jadwal_id . '/nilai') : null
                ]);
            }

            if ($success) {
                return redirect()->to('dosen/list-kelas/' . $jadwal_id . '/nilai')
                    ->with('success', 'Nilai berhasil disimpan');
            } else {
                return redirect()->back()->with('error', $errorMessage)->withInput();
            }
        }

        // Jika bukan POST, redirect ke halaman edit
        return redirect()->to('dosen/list-kelas/' . $jadwal_id . '/nilai/edit');
    }

    public function deleteGrade($jadwal_id, $nilai_id)
    {
        // Validasi akses dosen untuk kelas ini
        $jadwalModel = new JadwalModel();
        $jadwal = $jadwalModel->where('jadwal_id', $jadwal_id)
            ->where('dosen_id', $this->dosenId)
            ->first();

        if (!$jadwal) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses ke kelas ini'
                ]);
            }
            return redirect()->to('/dosen/list-kelas')->with('error', 'Anda tidak memiliki akses ke kelas ini');
        }

        // Ambil data nilai
        $nilaiAkhirModel = new \App\Models\NilaiAkhirModel();
        $nilai = $nilaiAkhirModel->find($nilai_id);

        if (!$nilai) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Data nilai tidak ditemukan'
                ]);
            }
            return redirect()->back()->with('error', 'Data nilai tidak ditemukan');
        }

        // Pastikan nilai yang dihapus terkait dengan mata pelajaran yang diajar dosen ini
        if ($nilai['mapel_id'] != $jadwal['mapel_id']) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses untuk menghapus nilai ini'
                ]);
            }
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menghapus nilai ini');
        }

        // Hapus nilai
        $result = $nilaiAkhirModel->deleteNilai($nilai_id);

        if (!$result) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal menghapus nilai'
                ]);
            }
            return redirect()->back()->with('error', 'Gagal menghapus nilai');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Nilai berhasil dihapus'
            ]);
        }

        return redirect()->to('dosen/list-kelas/' . $jadwal_id . '/nilai')
            ->with('success', 'Nilai berhasil dihapus');
    }

    // Fungsi untuk memberi nilai pada submission
    public function gradeSubmission($jadwal_id, $id)
    {
        // Validasi akses dosen untuk kelas ini
        $jadwalModel = new JadwalModel();
        $jadwalExists = $jadwalModel->where('jadwal_id', $jadwal_id)
            ->where('dosen_id', $this->dosenId)
            ->countAllResults() > 0;

        if (!$jadwalExists) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke kelas ini'
            ]);
        }

        // Validasi input
        $rules = [
            'submission_id' => 'required|integer',
            'score' => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
            'feedback' => 'permit_empty'
        ];

        $messages = [
            'submission_id' => [
                'required' => 'ID submission harus diisi',
                'integer' => 'ID submission harus berupa angka'
            ],
            'score' => [
                'required' => 'Nilai harus diisi',
                'numeric' => 'Nilai harus berupa angka',
                'greater_than_equal_to' => 'Nilai minimal 0',
                'less_than_equal_to' => 'Nilai maksimal 100'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $submissionId = $this->request->getPost('submission_id');
        $score = $this->request->getPost('score');
        $feedback = $this->request->getPost('feedback');

        // Cek apakah submission ini terkait dengan tugas yang diajar oleh dosen ini
        $submissionModel = new \App\Models\SubmissionModel();
        $submission = $submissionModel->select('submission.*, assignment.dosen_id, assignment.assignment_id, assignment.max_score')
            ->join('assignment', 'assignment.assignment_id = submission.assignment_id')
            ->where('submission.submission_id', $submissionId)
            ->first();

        if (!$submission) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data submission tidak ditemukan'
            ]);
        }

        if ($submission['dosen_id'] != $this->dosenId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk menilai submission ini'
            ]);
        }

        // Pastikan nilai tidak melebihi max_score dari assignment
        if ($score > $submission['max_score']) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Nilai tidak boleh melebihi nilai maksimal tugas (' . $submission['max_score'] . ')'
            ]);
        }

        // Simpan nilai
        $result = $submissionModel->gradeSubmission($submissionId, $score, $feedback);

        if (!$result) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menyimpan nilai'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Nilai berhasil disimpan'
        ]);
    }

    public function listTugas()
    {
        // Untuk sementara kita pakai hardcoded dosen_id = 8
        $dosenId = $this->dosenId;

        // Inisialisasi model yang dibutuhkan
        $assignmentModel = new AssignmentModel();
        $jadwalModel = new JadwalModel();

        // Ambil semua tugas yang dibuat oleh dosen ini
        $tugasList = $assignmentModel->select('assignment.*, mata_pelajaran.nama_mapel, kelas.nama_kelas as kelas, kelas.kelas_id')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = assignment.mapel_id')
            ->join('jadwal', 'jadwal.mapel_id = mata_pelajaran.mapel_id AND jadwal.dosen_id = assignment.dosen_id')
            ->join('kelas', 'kelas.kelas_id = jadwal.kelas_id')
            ->where('assignment.dosen_id', $dosenId)
            ->groupBy('assignment.assignment_id') // Hindari duplikasi jika ada multiple jadwal
            ->orderBy('assignment.deadline', 'ASC')
            ->findAll();

        // Tambahkan status untuk setiap tugas
        foreach ($tugasList as &$tugas) {
            // Status berdasarkan deadline
            $deadline = strtotime($tugas['deadline']);
            $now = time();

            if ($deadline < $now) {
                $tugas['status'] = 'Selesai';
            } elseif ($deadline > $now && $deadline < ($now + (2 * 24 * 60 * 60))) { // 2 hari ke depan
                $tugas['status'] = 'Aktif';
            } else {
                $tugas['status'] = 'Mendatang';
            }

            // Tetapkan jenis tugas yang lebih pendek
            $tugas['jenis'] = $tugas['jenis_tugas'];
        }

        $data = [
            'title' => 'Daftar Tugas',
            'tugas_list' => $tugasList
        ];

        return view('dosen/list_tugas', $data);
    }

    public function listMateri()
    {
        // Untuk sementara kita pakai hardcoded dosen_id = 8
        $dosenId = $this->dosenId;

        // Inisialisasi model yang dibutuhkan
        $materiModel = new MateriModel();
        $jadwalModel = new JadwalModel();

        // Ambil semua materi yang dibuat oleh dosen ini
        $materiList = $materiModel->select('materi.*, mata_pelajaran.nama_mapel, kelas.nama_kelas as kelas')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = materi.mapel_id')
            ->join('jadwal', 'jadwal.mapel_id = mata_pelajaran.mapel_id AND jadwal.dosen_id = materi.dosen_id')
            ->join('kelas', 'kelas.kelas_id = jadwal.kelas_id')
            ->where('materi.dosen_id', $dosenId)
            ->groupBy('materi.materi_id') // Hindari duplikasi jika ada multiple jadwal
            ->orderBy('materi.pertemuan_ke', 'ASC')
            ->orderBy('materi.tanggal_upload', 'DESC')
            ->findAll();

        // Tambahkan format tampilan pertemuan dan format file
        foreach ($materiList as &$materi) {
            // Format pertemuan
            $materi['pertemuan_format'] = 'Pertemuan ' . $materi['pertemuan_ke'];

            // Tentukan format file berdasarkan ekstensi
            $fileExt = pathinfo($materi['file_path'], PATHINFO_EXTENSION);
            switch (strtolower($fileExt)) {
                case 'pdf':
                    $materi['format'] = 'PDF';
                    break;
                case 'ppt':
                case 'pptx':
                    $materi['format'] = 'PowerPoint';
                    break;
                case 'doc':
                case 'docx':
                    $materi['format'] = 'Word';
                    break;
                default:
                    $materi['format'] = strtoupper($fileExt);
                    break;
            }
        }

        $data = [
            'title' => 'Daftar Materi',
            'materi_list' => $materiList
        ];

        return view('dosen/list_materi', $data);
    }

    /**
     * Menyimpan tugas baru dari form
     */
    public function saveAssignment($jadwal_id)
    {
        // Validasi request
        if (!$this->request->isAJAX()) {
            return redirect()->back()->with('error', 'Invalid request');
        }

        // Ambil data dosen dan validasi akses
        $dosenId = $this->dosenId;
        if (!$dosenId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Akses ditolak. Silahkan login terlebih dahulu.'
            ]);
        }


        // Validasi form
        $rules = [
            'judul' => 'required|min_length[3]|max_length[255]',
            'jenis_tugas' => 'required',
            'deadline' => 'required|valid_date',
            'max_score' => 'required|numeric|greater_than[0]|less_than_equal_to[100]',
            'deskripsi' => 'permit_empty',
            'instructions' => 'permit_empty',
            'attachment' => 'uploaded[attachment]|max_size[attachment,10240]|mime_in[attachment,application/pdf,application/zip,application/x-zip-compressed,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document]',
        ];

        $messages = [
            'judul' => [
                'required' => 'Judul tugas harus diisi',
                'min_length' => 'Judul tugas minimal 3 karakter',
                'max_length' => 'Judul tugas maksimal 255 karakter',
            ],
            'jenis_tugas' => [
                'required' => 'Jenis tugas harus dipilih'
            ],
            'deadline' => [
                'required' => 'Deadline harus diisi',
                'valid_date' => 'Format tanggal tidak valid'
            ],
            'max_score' => [
                'required' => 'Nilai maksimal harus diisi',
                'numeric' => 'Nilai maksimal harus berupa angka',
                'greater_than' => 'Nilai maksimal harus lebih dari 0',
                'less_than_equal_to' => 'Nilai maksimal maksimal 100'
            ],
            'attachment' => [
                'uploaded' => 'File attachment harus diupload',
                'max_size' => 'Ukuran file maksimal 10MB',
                'mime_in' => 'Format file harus PDF, ZIP, DOC, atau DOCX'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ]);
        }

        // Upload file
        $file = $this->request->getFile('attachment');
        $fileName = $file->getRandomName();

        // Buat direktori jika belum ada
        $uploadPath = 'uploads/assignments/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $file->move($uploadPath, $fileName);

        // Simpan data assignment
        $assignmentModel = new \App\Models\AssignmentModel();
        $data = [
            'mapel_id' => $this->request->getPost('mapel_id'),
            'dosen_id' => $dosenId,
            'judul' => $this->request->getPost('judul'),
            'jenis_tugas' => $this->request->getPost('jenis_tugas'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'instructions' => $this->request->getPost('instructions'),
            'link_drive' => $uploadPath . $fileName,
            'deadline' => $this->request->getPost('deadline'),
            'max_score' => $this->request->getPost('max_score'),
            'jadwal_id' => $jadwal_id
        ];

        log_message('debug', 'Data assignment saved: ' . json_encode($data));

        $result = $assignmentModel->insertAssignment($data);

        if ($result === false) {
            // Hapus file jika gagal menyimpan ke database
            if (file_exists($uploadPath . $fileName)) {
                unlink($uploadPath . $fileName);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menyimpan tugas',
                'errors' => $assignmentModel->errors()
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Tugas berhasil dibuat',
            'redirect' => base_url("dosen/list-kelas/{$jadwal_id}/tugas")
        ]);
    }

    /**
     * Menghapus tugas berdasarkan ID
     */
    public function deleteAssignment($jadwal_id, $assignmentId)
    {
        // Validasi request
        if (!$this->request->isAJAX()) {
            return redirect()->back()->with('error', 'Invalid request');
        }

        // Ambil data dosen dan validasi akses
        $dosenId = $this->dosenId;
        if (!$dosenId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Akses ditolak. Silahkan login terlebih dahulu.'
            ]);
        }

        // Cari tugas dan validasi kepemilikan
        $assignmentModel = new \App\Models\AssignmentModel();
        $assignment = $assignmentModel->find($assignmentId);

        if (!$assignment) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tugas tidak ditemukan'
            ]);
        }

        if ($assignment['dosen_id'] != $dosenId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk menghapus tugas ini'
            ]);
        }

        // Cek apakah sudah ada submission
        $submissionModel = new \App\Models\SubmissionModel();
        $hasSubmission = $submissionModel->where('assignment_id', $assignmentId)->countAllResults() > 0;

        if ($hasSubmission) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tidak dapat menghapus tugas karena sudah ada pengumpulan'
            ]);
        }

        // Hapus file attachment
        if (!empty($assignment['link_drive']) && file_exists($assignment['link_drive'])) {
            unlink($assignment['link_drive']);
        }

        // Hapus tugas dari database
        $result = $assignmentModel->delete($assignmentId);

        if (!$result) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menghapus tugas'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Tugas berhasil dihapus',
            'redirect' => base_url("dosen/list-kelas/{$jadwal_id}/tugas")
        ]);
    }

    /**
     * Mengupdate tugas yang sudah ada
     */
    public function updateAssignment($jadwal_id, $assignmentId)
    {
        log_message('debug', 'Update assignment: ' . $assignmentId);
        // Validasi request
        if (!$this->request->isAJAX()) {
            return redirect()->back()->with('error', 'Invalid request');
        }

        // Ambil data dosen dan validasi akses
        $dosenId = $this->dosenId;
        if (!$dosenId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Akses ditolak. Silahkan login terlebih dahulu.'
            ]);
        }

        // Cari tugas dan validasi kepemilikan
        $assignmentModel = new \App\Models\AssignmentModel();
        $assignment = $assignmentModel->find($assignmentId);

        if (!$assignment) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tugas tidak ditemukan'
            ]);
        }

        if ($assignment['dosen_id'] != $dosenId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk mengubah tugas ini'
            ]);
        }

        // Set aturan validasi
        $rules = [
            'judul' => 'required|min_length[3]|max_length[255]',
            'jenis_tugas' => 'required',
            'deadline' => 'required|valid_date',
            'max_score' => 'required|numeric|greater_than[0]|less_than_equal_to[100]',
            'deskripsi' => 'permit_empty',
            'instructions' => 'permit_empty'
        ];

        $messages = [
            'judul' => [
                'required' => 'Judul tugas harus diisi',
                'min_length' => 'Judul tugas minimal 3 karakter',
                'max_length' => 'Judul tugas maksimal 255 karakter',
            ],
            'jenis_tugas' => [
                'required' => 'Jenis tugas harus dipilih'
            ],
            'deadline' => [
                'required' => 'Deadline harus diisi',
                'valid_date' => 'Format tanggal tidak valid'
            ],
            'max_score' => [
                'required' => 'Nilai maksimal harus diisi',
                'numeric' => 'Nilai maksimal harus berupa angka',
                'greater_than' => 'Nilai maksimal harus lebih dari 0',
                'less_than_equal_to' => 'Nilai maksimal maksimal 100'
            ]
        ];

        // Cek jika ada file yang diupload
        $file = $this->request->getFile('attachment');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $rules['attachment'] = 'uploaded[attachment]|max_size[attachment,10240]|mime_in[attachment,application/pdf,application/zip,application/x-zip-compressed,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document]';
            $messages['attachment'] = [
                'uploaded' => 'File attachment harus diupload',
                'max_size' => 'Ukuran file maksimal 10MB',
                'mime_in' => 'Format file harus PDF, ZIP, DOC, atau DOCX'
            ];
        }

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ]);
        }

        // Siapkan data yang akan diupdate
        $data = [
            'judul' => $this->request->getPost('judul'),
            'jenis_tugas' => $this->request->getPost('jenis_tugas'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'instructions' => $this->request->getPost('instructions'),
            'deadline' => $this->request->getPost('deadline'),
            'max_score' => $this->request->getPost('max_score'),
            'jadwal_id' => $jadwal_id
        ];

        // Upload file baru jika ada
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $uploadPath = 'uploads/assignments/';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $file->move($uploadPath, $fileName);

            // Hapus file lama jika ada
            if (!empty($assignment['link_drive']) && file_exists($assignment['link_drive'])) {
                unlink($assignment['link_drive']);
            }

            $data['link_drive'] = $uploadPath . $fileName;
        }

        // Update data tugas
        $result = $assignmentModel->update($assignmentId, $data);

        if (!$result) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal mengupdate tugas',
                'errors' => $assignmentModel->errors()
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Tugas berhasil diperbarui',
            'redirect' => base_url("dosen/list-kelas/{$jadwal_id}/tugas")
        ]);
    }
}
