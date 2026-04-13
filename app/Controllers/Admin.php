<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Admin extends Controller
{
    protected $session;

    public function __construct()
    {
        $this->session = session();

        // Validasi session admin
        if (!$this->session->has('admin_id')) {
            header('Location: ' . base_url('login-admin'));
            exit;
        }
    }

    public function index()
    {
        // Ambil statistik untuk dashboard
        $db = \Config\Database::connect();

        // Jumlah mahasiswa
        $mahasiswaCount = $db->table('mahasiswa')->countAllResults();

        // Jumlah dosen
        $dosenCount = $db->table('dosen')->countAllResults();

        // Jumlah mata pelajaran
        $mapelCount = $db->table('mata_pelajaran')->countAllResults();

        // Jumlah jadwal
        $jadwalCount = $db->table('jadwal')->countAllResults();

        // Jumlah fakultas
        $fakultasCount = $db->table('fakultas')->countAllResults();

        // Jumlah jurusan
        $jurusanCount = $db->table('jurusan')->countAllResults();

        $data = [
            'stats' => [
                'mahasiswa_count' => $mahasiswaCount,
                'dosen_count' => $dosenCount,
                'mapel_count' => $mapelCount,
                'jadwal_count' => $jadwalCount,
                'fakultas_count' => $fakultasCount,
                'jurusan_count' => $jurusanCount
            ]
        ];

        return view('admin/dashboard', $data);
    }

    // API Methods

    public function getJurusanByFakultas($fakultasId)
    {
        $jurusanModel = new \App\Models\JurusanModel();
        $jurusan = $jurusanModel->getJurusanByFakultasForDropdown($fakultasId);

        return $this->response->setJSON($jurusan);
    }

    public function getMapelByJurusan($jurusanId)
    {
        $mataPelajaranModel = new \App\Models\MataPelajaranModel();
        $mapel = $mataPelajaranModel->where('jurusan_id', $jurusanId)
            ->select('mapel_id, kode_mapel, nama_mapel')
            ->findAll();

        return $this->response->setJSON($mapel);
    }

    public function getKelasByJurusanSemester($jurusanId, $semesterId)
    {
        $kelasModel = new \App\Models\KelasModel();
        $kelas = $kelasModel->where('jurusan_id', $jurusanId)
            ->where('semester_id', $semesterId)
            ->select('kelas_id, nama_kelas')
            ->findAll();

        return $this->response->setJSON($kelas);
    }

    public function getDosenByJurusan($jurusanId)
    {
        $dosenModel = new \App\Models\DosenModel();
        $dosen = $dosenModel->where('jurusan_id', $jurusanId)
            ->select('dosen_id, nip, nama_lengkap, gelar_depan, gelar_belakang')
            ->findAll();

        return $this->response->setJSON($dosen);
    }

    public function getKomposisiNilaiByMapel($mapelId)
    {
        $komposisiNilaiModel = new \App\Models\KomposisiNilaiModel();
        $komposisi = $komposisiNilaiModel->getKomposisiNilaiByMapelId($mapelId);

        return $this->response->setJSON($komposisi);
    }

    public function getAvailableRuangan()
    {
        $day = $this->request->getGet('day');
        $startTime = $this->request->getGet('start_time');
        $endTime = $this->request->getGet('end_time');

        if (empty($day) || empty($startTime) || empty($endTime)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Parameter tidak lengkap'
            ]);
        }

        $db = \Config\Database::connect();

        // Subquery untuk mendapatkan ruangan_id yang sudah digunakan di jadwal pada hari dan jam yang sama
        $subQuery = $db->table('jadwal')
            ->select('ruangan_id')
            ->where('hari', $day)
            ->groupStart()
            ->where("TIME('$startTime') < jam_selesai", null, false)
            ->where("TIME('$startTime') >= jam_mulai", null, false)
            ->groupEnd()
            ->orGroupStart()
            ->where("TIME('$endTime') > jam_mulai", null, false)
            ->where("TIME('$endTime') <= jam_selesai", null, false)
            ->groupEnd()
            ->orGroupStart()
            ->where("TIME('$startTime') <= jam_mulai", null, false)
            ->where("TIME('$endTime') >= jam_selesai", null, false)
            ->groupEnd();

        // Query untuk mendapatkan ruangan yang tersedia (tidak ada di subquery)
        $ruanganModel = new \App\Models\RuanganModel();
        $availableRuangan = $ruanganModel->select('ruangan_id, kode_ruangan, nama_ruangan, kapasitas, lokasi')
            ->whereNotIn('ruangan_id', $subQuery)
            ->orderBy('nama_ruangan', 'ASC')
            ->findAll();

        return $this->response->setJSON($availableRuangan);
    }

    public function searchMahasiswa()
    {
        $searchTerm = $this->request->getGet('term');
        $kelasId = $this->request->getGet('kelas_id');
        $excludeClass = filter_var($this->request->getGet('exclude_class'), FILTER_VALIDATE_BOOLEAN);

        if (empty($searchTerm) || strlen($searchTerm) < 3) {
            return $this->response->setJSON([]);
        }

        $mahasiswaModel = new \App\Models\MahasiswaModel();
        $builder = $mahasiswaModel->select('mahasiswa.mahasiswa_id, mahasiswa.nim, mahasiswa.nama_lengkap, jurusan.nama_jurusan')
            ->join('jurusan', 'jurusan.jurusan_id = mahasiswa.jurusan_id', 'left')
            ->groupStart()
            ->like('mahasiswa.nim', $searchTerm)
            ->orLike('mahasiswa.nama_lengkap', $searchTerm)
            ->groupEnd()
            ->limit(10);

        // Jika perlu exclude mahasiswa yang sudah ada di kelas
        if ($excludeClass && !empty($kelasId)) {
            // Subquery untuk mahasiswa_kelas yang sudah terdaftar
            $subQuery = $mahasiswaModel->db->table('mahasiswa_kelas')
                ->select('mahasiswa_id')
                ->where('kelas_id', $kelasId);

            $builder->whereNotIn('mahasiswa.mahasiswa_id', $subQuery);
        }

        $mahasiswa = $builder->findAll();

        return $this->response->setJSON($mahasiswa);
    }

    public function getDashboardStats()
    {
        $db = \Config\Database::connect();

        // Jumlah mahasiswa
        $mahasiswaCount = $db->table('mahasiswa')->countAllResults();

        // Jumlah dosen
        $dosenCount = $db->table('dosen')->countAllResults();

        // Jumlah mata pelajaran
        $mapelCount = $db->table('mata_pelajaran')->countAllResults();

        // Jumlah jadwal
        $jadwalCount = $db->table('jadwal')->countAllResults();

        // Jumlah fakultas
        $fakultasCount = $db->table('fakultas')->countAllResults();

        // Jumlah jurusan
        $jurusanCount = $db->table('jurusan')->countAllResults();

        $stats = [
            'mahasiswa_count' => $mahasiswaCount,
            'dosen_count' => $dosenCount,
            'mapel_count' => $mapelCount,
            'jadwal_count' => $jadwalCount,
            'fakultas_count' => $fakultasCount,
            'jurusan_count' => $jurusanCount
        ];

        return $this->response->setJSON($stats);
    }

    public function manageSubjects()
    {
        $mataPelajaranModel = new \App\Models\MataPelajaranModel();
        $data['mataPelajaran'] = $mataPelajaranModel->getAllMataPelajaranWithInfo();

        return view('admin/manage_subjects', $data);
    }

    public function manageTeachers()
    {
        $dosenModel = new \App\Models\DosenModel();
        $data['dosen_list'] = $dosenModel->getAllDosenWithRelations();

        return view('admin/manage_teachers', $data);
    }

    public function manageStudents()
    {
        $mahasiswaModel = new \App\Models\MahasiswaModel();
        $jurusanModel = new \App\Models\JurusanModel();

        // Ambil parameter pencarian dan pagination
        $search = $this->request->getGet('search') ?? '';
        $page = $this->request->getGet('page') ?? 1;
        $limit = 10; // Jumlah data per halaman
        $offset = ($page - 1) * $limit;

        // Dapatkan data mahasiswa dengan pagination dan filter
        $result = $mahasiswaModel->getAllMahasiswaWithJurusan($limit, $offset, $search);

        $data = [
            'mahasiswa' => $result['mahasiswa'],
            'total' => $result['total'],
            'page' => $page,
            'limit' => $limit,
            'search' => $search,
            'jurusan_list' => $jurusanModel->getAllJurusanForDropdown()
        ];

        return view('admin/manage_students', $data);
    }

    public function manageSchedules()
    {
        $jadwalModel = new \App\Models\JadwalModel();
        $semesterModel = new \App\Models\SemesterModel();
        $jurusanModel = new \App\Models\JurusanModel();

        // Ambil parameter pencarian dan filter
        $search = $this->request->getGet('search') ?? '';
        $semesterId = $this->request->getGet('semester_id') ?? '';
        $jurusanId = $this->request->getGet('jurusan_id') ?? '';
        $page = $this->request->getGet('page') ?? 1;
        $limit = 10; // Jumlah data per halaman
        $offset = ($page - 1) * $limit;

        // Buat array filter
        $filters = [
            'semester_id' => $semesterId,
            'jurusan_id' => $jurusanId
        ];

        // Dapatkan data jadwal dengan pagination dan filter
        $result = $jadwalModel->getAllJadwal($limit, $offset, $search, $filters);

        $data = [
            'jadwal' => $result['jadwal'],
            'total' => $result['total'],
            'total_filtered' => $result['total_filtered'],
            'page' => $page,
            'limit' => $limit,
            'offset' => $offset,
            'search' => $search,
            'semester_list' => $semesterModel->getAllSemesters(),
            'jurusan_list' => $jurusanModel->getAllJurusanForDropdown(),
            'selected_semester' => $semesterId,
            'selected_jurusan' => $jurusanId
        ];

        return view('admin/manage_schedules', $data);
    }

    // Fungsi untuk manajemen Semester
    public function manageSemesters()
    {
        $semesterModel = new \App\Models\SemesterModel();
        $data['semesters'] = $semesterModel->getAllSemesters();
        return view('admin/manage_semesters', $data);
    }

    // Menambahkan fungsi untuk manajemen semester
    public function addSemester()
    {
        if ($this->request->getMethod() === 'POST') {
            $semesterModel = new \App\Models\SemesterModel();
            $data = [
                'nama_semester' => $this->request->getPost('nama_semester'),
                'tahun_ajaran'  => $this->request->getPost('tahun_ajaran'),
                'status'        => $this->request->getPost('status'),
                'tanggal_mulai' => $this->request->getPost('tanggal_mulai'),
                'tanggal_selesai' => $this->request->getPost('tanggal_selesai'),
                // 'keterangan' tidak ada di skema tabel SEMESTER, jadi diabaikan
            ];

            if ($semesterModel->save($data)) {
                return redirect()->to('/admin/semester')->with('message', 'Semester berhasil ditambahkan.');
            } else {
                return redirect()->back()->withInput()->with('errors', $semesterModel->errors());
            }
        }
        return view('admin/add_semester');
    }

    public function editSemester($semesterId)
    {
        $semesterModel = new \App\Models\SemesterModel();
        $data['semester'] = $semesterModel->find($semesterId);

        if (empty($data['semester'])) {
            return redirect()->to('/admin/semester')->with('error', 'Semester tidak ditemukan');
        }

        $data['semesterId'] = $semesterId;
        return view('admin/edit_semester', $data);
    }

    public function updateSemester($semesterId)
    {
        $semesterModel = new \App\Models\SemesterModel();

        // Validasi input
        $data = [
            'nama_semester'   => $this->request->getPost('nama_semester'),
            'tahun_ajaran'    => $this->request->getPost('tahun_ajaran'),
            'status'          => $this->request->getPost('status'),
            'tanggal_mulai'   => $this->request->getPost('tanggal_mulai'),
            'tanggal_selesai' => $this->request->getPost('tanggal_selesai')
        ];

        if ($semesterModel->updateSemester($semesterId, $data)) {
            return redirect()->to('/admin/semester')->with('message', 'Semester berhasil diperbarui');
        } else {
            return redirect()->back()->withInput()->with('errors', $semesterModel->errors());
        }
    }

    public function deleteSemester($semesterId)
    {
        $semesterModel = new \App\Models\SemesterModel();

        if ($semesterModel->deleteSemesterAndRelations($semesterId)) {
            return redirect()->to('/admin/semester')->with('message', 'Semester berhasil dihapus');
        } else {
            return redirect()->to('/admin/semester')->with('error', 'Gagal menghapus semester. Semester masih digunakan pada kelas atau jadwal.');
        }
    }

    // Fungsi untuk manajemen Fakultas/Jurusan
    public function manageFaculties()
    {
        $jurusanModel = new \App\Models\JurusanModel();
        $data['jurusan_list'] = $jurusanModel->getJurusanWithFakultas();
        return view('admin/manage_faculties', $data);
    }

    // Menambahkan fungsi untuk manajemen fakultas
    public function addFaculty()
    {
        log_message('debug', 'Fungsi addFaculty dijalankan');

        if ($this->request->getMethod() === 'POST') {
            log_message('debug', 'Request method adalah POST');
            $fakultasModel = new \App\Models\FakultasModel();
            $jurusanModel = new \App\Models\JurusanModel();

            // Data untuk tabel Fakultas
            $fakultasData = [
                'kode_fakultas' => $this->request->getPost('kode_fakultas'),
                'nama_fakultas' => $this->request->getPost('nama_fakultas'),
                'deskripsi'     => '' // Deskripsi dikosongkan sesuai permintaan
            ];

            log_message('debug', 'Data fakultas yang akan disimpan: ' . json_encode($fakultasData));

            // Simpan data fakultas terlebih dahulu
            try {
                if ($fakultasModel->insert($fakultasData)) {
                    $fakultasId = $fakultasModel->getInsertID();
                    log_message('debug', 'Fakultas berhasil disimpan dengan ID: ' . $fakultasId);

                    // Data untuk tabel Jurusan
                    $jurusanData = [
                        'fakultas_id'  => $fakultasId,
                        'kode_jurusan' => $this->request->getPost('kode_jurusan'),
                        'nama_jurusan' => $this->request->getPost('nama_jurusan'),
                        'deskripsi'    => $this->request->getPost('deskripsi') // Deskripsi jurusan diambil dari form
                    ];

                    log_message('debug', 'Data jurusan yang akan disimpan: ' . json_encode($jurusanData));

                    try {
                        if ($jurusanModel->insert($jurusanData)) {
                            log_message('debug', 'Jurusan berhasil disimpan');
                            return redirect()->to('/admin/fakultas')->with('message', 'Fakultas dan Jurusan berhasil ditambahkan.');
                        } else {
                            log_message('error', 'Gagal menyimpan jurusan: ' . json_encode($jurusanModel->errors()));
                            // Jika penyimpanan jurusan gagal, hapus fakultas yang sudah disimpan
                            $fakultasModel->delete($fakultasId);
                            log_message('debug', 'Fakultas dihapus karena jurusan gagal disimpan');
                            return redirect()->back()->withInput()->with('errors', $jurusanModel->errors());
                        }
                    } catch (\Exception $e) {
                        log_message('error', 'Exception saat menyimpan jurusan: ' . $e->getMessage());
                        $fakultasModel->delete($fakultasId);
                        return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
                    }
                } else {
                    log_message('error', 'Gagal menyimpan fakultas: ' . json_encode($fakultasModel->errors()));
                    return redirect()->back()->withInput()->with('errors', $fakultasModel->errors());
                }
            } catch (\Exception $e) {
                log_message('error', 'Exception saat menyimpan fakultas: ' . $e->getMessage());
                return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
            }
        }

        return view('admin/add_faculty');
    }

    public function editFaculty($facultyId)
    {
        $fakultasModel = new \App\Models\FakultasModel();
        $jurusanModel = new \App\Models\JurusanModel();

        // Mendapatkan data fakultas
        $fakultas = $fakultasModel->getFakultasById($facultyId);

        // Mendapatkan jurusan terkait dengan fakultas ini
        $jurusan = $jurusanModel->getJurusanByFakultasId($facultyId);

        // Dalam kasus ini kita ambil jurusan pertama saja,
        // karena form hanya menampilkan satu jurusan
        $jurusan = !empty($jurusan) ? $jurusan[0] : [];

        $data = [
            'facultyId' => $facultyId,
            'fakultas' => $fakultas,
            'jurusan' => $jurusan
        ];

        // Jika request POST, proses update data
        if ($this->request->getMethod() === 'POST') {
            // Data untuk tabel Fakultas
            $fakultasData = [
                'fakultas_id' => $facultyId,
                'kode_fakultas' => $this->request->getPost('kode_fakultas'),
                'nama_fakultas' => $this->request->getPost('nama_fakultas'),
                'deskripsi'     => '' // Deskripsi dikosongkan sesuai permintaan
            ];

            // Data untuk tabel Jurusan
            $jurusanData = [
                'jurusan_id'   => $jurusan['jurusan_id'] ?? null,
                'fakultas_id'  => $facultyId,
                'kode_jurusan' => $this->request->getPost('kode_jurusan'),
                'nama_jurusan' => $this->request->getPost('nama_jurusan'),
                'deskripsi'    => $this->request->getPost('deskripsi')
            ];

            // Simpan perubahan data fakultas
            if ($fakultasModel->save($fakultasData)) {
                // Jika jurusan sudah ada, update data jurusan
                if (!empty($jurusan)) {
                    if ($jurusanModel->save($jurusanData)) {
                        return redirect()->to('/admin/fakultas')
                            ->with('message', 'Fakultas dan Jurusan berhasil diperbarui.');
                    } else {
                        return redirect()->back()->withInput()
                            ->with('errors', $jurusanModel->errors());
                    }
                } else {
                    // Jika belum ada jurusan, tampilkan pesan sukses update fakultas saja
                    return redirect()->to('/admin/fakultas')
                        ->with('message', 'Fakultas berhasil diperbarui.');
                }
            } else {
                return redirect()->back()->withInput()
                    ->with('errors', $fakultasModel->errors());
            }
        }

        return view('admin/edit_faculty', $data);
    }

    public function deleteFaculty($facultyId)
    {
        $fakultasModel = new \App\Models\FakultasModel();
        $jurusanModel = new \App\Models\JurusanModel();

        // Mendapatkan jurusan terkait dengan fakultas ini
        $jurusan = $jurusanModel->getJurusanByFakultasId($facultyId);

        // Hapus semua jurusan terkait terlebih dahulu
        foreach ($jurusan as $item) {
            $jurusanModel->delete($item['jurusan_id']);
        }

        // Hapus fakultas
        if ($fakultasModel->delete($facultyId)) {
            return redirect()->to('/admin/fakultas')
                ->with('message', 'Fakultas dan semua jurusan terkait berhasil dihapus.');
        } else {
            return redirect()->to('/admin/fakultas')
                ->with('error', 'Terjadi kesalahan saat menghapus fakultas.');
        }
    }

    // Fungsi untuk manajemen Ruangan
    public function manageRooms()
    {
        $ruanganModel = new \App\Models\RuanganModel();

        // Ambil parameter pencarian dan pagination
        $search = $this->request->getGet('search') ?? '';
        $page = $this->request->getGet('page') ?? 1;
        $limit = 10; // Jumlah data per halaman
        $offset = ($page - 1) * $limit;

        // Dapatkan data ruangan dengan pagination dan filter
        $result = $ruanganModel->getAllRuangan($limit, $offset, $search);

        $data = [
            'ruangan' => $result['ruangan'],
            'total' => $result['total'],
            'total_filtered' => $result['total_filtered'],
            'page' => $page,
            'limit' => $limit,
            'search' => $search
        ];

        return view('admin/manage_rooms', $data);
    }

    // Menambahkan fungsi untuk manajemen ruangan
    public function addRoom()
    {
        return view('admin/add_room');
    }

    public function saveRoom()
    {
        $ruanganModel = new \App\Models\RuanganModel();

        // Ambil data dari form
        $data = [
            'kode_ruangan' => $this->request->getPost('kode_ruangan'),
            'nama_ruangan' => $this->request->getPost('nama_ruangan'),
            'kapasitas' => $this->request->getPost('kapasitas'),
            'tipe' => $this->request->getPost('tipe_ruangan'),
            'lokasi' => $this->request->getPost('lokasi')
        ];

        // Validasi dan simpan data
        if ($ruanganModel->insertRuangan($data)) {
            return redirect()->to('/admin/ruangan')->with('message', 'Ruangan berhasil ditambahkan');
        } else {
            return redirect()->back()->withInput()->with('errors', $ruanganModel->errors());
        }
    }

    public function editRoom($roomId)
    {
        $ruanganModel = new \App\Models\RuanganModel();
        $data['ruangan'] = $ruanganModel->getRuanganById($roomId);

        if (empty($data['ruangan'])) {
            return redirect()->to('/admin/ruangan')->with('error', 'Ruangan tidak ditemukan');
        }

        $data['roomId'] = $roomId;
        return view('admin/edit_room', $data);
    }

    public function updateRoom($roomId)
    {
        $ruanganModel = new \App\Models\RuanganModel();

        // Pastikan ruangan ada
        $ruangan = $ruanganModel->getRuanganById($roomId);
        if (empty($ruangan)) {
            return redirect()->to('/admin/ruangan')->with('error', 'Ruangan tidak ditemukan');
        }

        // Ambil data dari form
        $data = [
            'ruangan_id' => $roomId, // Pastikan ruangan_id tersedia untuk validasi
            'kode_ruangan' => $this->request->getPost('kode_ruangan'),
            'nama_ruangan' => $this->request->getPost('nama_ruangan'),
            'kapasitas' => $this->request->getPost('kapasitas'),
            'tipe' => $this->request->getPost('tipe_ruangan'),
            'lokasi' => $this->request->getPost('lokasi')
        ];

        // Update data ruangan
        if ($ruanganModel->updateRuangan($roomId, $data)) {
            return redirect()->to('/admin/ruangan')->with('message', 'Ruangan berhasil diperbarui');
        } else {
            return redirect()->back()->withInput()->with('errors', $ruanganModel->errors());
        }
    }

    public function deleteRoom($roomId)
    {
        $ruanganModel = new \App\Models\RuanganModel();

        // Cek apakah ruangan ada
        $ruangan = $ruanganModel->getRuanganById($roomId);
        if (empty($ruangan)) {
            return redirect()->to('/admin/ruangan')->with('error', 'Ruangan tidak ditemukan');
        }

        // Hapus ruangan secara aman (memeriksa relasi)
        if ($ruanganModel->deleteRuanganSafe($roomId)) {
            return redirect()->to('/admin/ruangan')->with('message', 'Ruangan berhasil dihapus');
        } else {
            return redirect()->to('/admin/ruangan')->with('error', 'Ruangan tidak dapat dihapus karena masih digunakan dalam jadwal atau kelas');
        }
    }

    // Fungsi untuk manajemen Komposisi Nilai
    public function manageGradeCompositions()
    {
        $komposisiNilaiModel = new \App\Models\KomposisiNilaiModel();
        $data['komposisi_nilai'] = $komposisiNilaiModel->getAllKomposisiNilaiWithMapel();

        return view('admin/manage_grade_compositions', $data);
    }

    public function manageSubjectGradeComposition($subjectId)
    {
        $mataPelajaranModel = new \App\Models\MataPelajaranModel();
        $data['mapel'] = $mataPelajaranModel->getMataPelajaranWithKomposisiNilai($subjectId);

        if (empty($data['mapel'])) {
            return redirect()->to('/admin/mata-pelajaran')
                ->with('error', 'Mata pelajaran tidak ditemukan');
        }

        return view('admin/manage_subject_grade_composition', $data);
    }

    // Menambahkan fungsi untuk manajemen komposisi nilai
    public function addGradeComposition()
    {
        $mataPelajaranModel = new \App\Models\MataPelajaranModel();
        $data['mata_pelajaran'] = $mataPelajaranModel->getAllMataPelajaranForDropdown();

        return view('admin/add_grade_composition', $data);
    }

    public function saveGradeComposition()
    {
        $komposisiNilaiModel = new \App\Models\KomposisiNilaiModel();

        // Validasi input terlebih dahulu
        $validation = \Config\Services::validation();
        $validation->setRules([
            'mapel_id' => 'required|integer|is_not_unique[mata_pelajaran.mapel_id]',
            'nilai_kehadiran' => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[100]',
            'nilai_tugas' => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[100]',
            'nilai_uts' => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[100]',
            'nilai_uas' => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[100]',
        ]);

        // Ambil data dari form
        $data = [
            'mapel_id' => $this->request->getPost('mapel_id'),
            'nilai_kehadiran' => $this->request->getPost('nilai_kehadiran'),
            'nilai_tugas' => $this->request->getPost('nilai_tugas'),
            'nilai_uts' => $this->request->getPost('nilai_uts'),
            'nilai_uas' => $this->request->getPost('nilai_uas'),
        ];

        // Validasi data
        if (!$validation->run($data)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Hitung total persentase
        $totalPersentase = (int)$data['nilai_kehadiran'] +
            (int)$data['nilai_tugas'] +
            (int)$data['nilai_uts'] +
            (int)$data['nilai_uas'];

        if ($totalPersentase !== 100) {
            return redirect()->back()->withInput()
                ->with('error', 'Total persentase harus 100%. Total saat ini: ' . $totalPersentase . '%');
        }

        // Simpan data
        if ($komposisiNilaiModel->saveKomposisiNilai($data)) {
            return redirect()->to('/admin/komposisi-nilai')
                ->with('message', 'Komposisi nilai berhasil disimpan');
        } else {
            return redirect()->back()->withInput()
                ->with('errors', $komposisiNilaiModel->errors());
        }
    }

    public function editGradeComposition($compositionId)
    {
        $komposisiNilaiModel = new \App\Models\KomposisiNilaiModel();
        $mataPelajaranModel = new \App\Models\MataPelajaranModel();

        // Ambil data komposisi nilai
        $data['komposisi_nilai'] = $komposisiNilaiModel->getKomposisiNilaiById($compositionId);

        if (empty($data['komposisi_nilai'])) {
            return redirect()->to('/admin/komposisi-nilai')
                ->with('error', 'Komposisi nilai tidak ditemukan');
        }

        $data['mata_pelajaran'] = $mataPelajaranModel->getAllMataPelajaranForDropdown();
        $data['compositionId'] = $compositionId;

        return view('admin/edit_grade_composition', $data);
    }

    public function updateGradeComposition($compositionId)
    {
        $komposisiNilaiModel = new \App\Models\KomposisiNilaiModel();

        // Ambil data komposisi nilai yang ada
        $existingKomposisi = $komposisiNilaiModel->find($compositionId);
        if (empty($existingKomposisi)) {
            return redirect()->to('/admin/komposisi-nilai')
                ->with('error', 'Komposisi nilai tidak ditemukan');
        }

        // Validasi input terlebih dahulu
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nilai_kehadiran' => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[100]',
            'nilai_tugas' => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[100]',
            'nilai_uts' => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[100]',
            'nilai_uas' => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[100]',
        ]);

        // Ambil data dari form
        $data = [
            'nilai_kehadiran' => $this->request->getPost('nilai_kehadiran'),
            'nilai_tugas' => $this->request->getPost('nilai_tugas'),
            'nilai_uts' => $this->request->getPost('nilai_uts'),
            'nilai_uas' => $this->request->getPost('nilai_uas'),
        ];

        // Gunakan mapel_id yang sudah ada
        $data['mapel_id'] = $existingKomposisi['mapel_id'];

        // Validasi data
        if (!$validation->run($data)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Hitung total persentase
        $totalPersentase = (int)$data['nilai_kehadiran'] +
            (int)$data['nilai_tugas'] +
            (int)$data['nilai_uts'] +
            (int)$data['nilai_uas'];

        if ($totalPersentase !== 100) {
            return redirect()->back()->withInput()
                ->with('error', 'Total persentase harus 100%. Total saat ini: ' . $totalPersentase . '%');
        }

        // Update data dengan updateKomposisiNilai
        if ($komposisiNilaiModel->updateKomposisiNilai($compositionId, $data)) {
            return redirect()->to('/admin/komposisi-nilai')
                ->with('message', 'Komposisi nilai berhasil diperbarui');
        } else {
            return redirect()->back()->withInput()
                ->with('errors', $komposisiNilaiModel->errors());
        }
    }

    public function deleteGradeComposition($compositionId)
    {
        $komposisiNilaiModel = new \App\Models\KomposisiNilaiModel();
        $data['komposisi_nilai'] = $komposisiNilaiModel->getKomposisiNilaiById($compositionId);

        if (empty($data['komposisi_nilai'])) {
            return redirect()->to('/admin/komposisi-nilai')
                ->with('error', 'Komposisi nilai tidak ditemukan');
        }

        $data['compositionId'] = $compositionId;

        return view('admin/delete_grade_composition', $data);
    }

    public function removeGradeComposition($compositionId)
    {
        $komposisiNilaiModel = new \App\Models\KomposisiNilaiModel();

        // Hapus komposisi nilai
        if ($komposisiNilaiModel->deleteKomposisiNilai($compositionId)) {
            return redirect()->to('/admin/komposisi-nilai')
                ->with('message', 'Komposisi nilai berhasil dihapus');
        } else {
            return redirect()->to('/admin/komposisi-nilai')
                ->with('error', 'Gagal menghapus komposisi nilai');
        }
    }

    // Fungsi untuk manajemen Jadwal detail
    public function addSchedule()
    {
        $mataPelajaranModel = new \App\Models\MataPelajaranModel();
        $dosenModel = new \App\Models\DosenModel();
        $kelasModel = new \App\Models\KelasModel();
        $semesterModel = new \App\Models\SemesterModel();
        $ruanganModel = new \App\Models\RuanganModel();

        $data = [
            'mapel_list' => $mataPelajaranModel->getAllMataPelajaranWithInfo(),
            'dosen_list' => $dosenModel->getAllDosenWithRelations(),
            'kelas_list' => $kelasModel->getAllKelasForDropdown(),
            'semester_list' => $semesterModel->getAllSemesters(),
            'ruangan_list' => $ruanganModel->getAllRuanganForDropdown()
        ];

        log_message('debug', 'Data jadwal yang akan disimpan: ' . json_encode($data));

        return view('admin/add_schedule', $data);
    }

    public function saveSchedule()
    {
        $jadwalModel = new \App\Models\JadwalModel();
        $kelasMapelModel = new \App\Models\KelasMataPelajaranModel();

        // Validasi input
        $data = [
            'mapel_id' => $this->request->getPost('subject'),
            'dosen_id' => $this->request->getPost('teacher'),
            'kelas_id' => $this->request->getPost('class'),
            'semester_id' => $this->request->getPost('semester'),
            'hari' => $this->request->getPost('day'),
            'jam_mulai' => $this->request->getPost('start_time'),
            'jam_selesai' => $this->request->getPost('end_time'),
            'ruangan_id' => $this->request->getPost('room')
        ];

        // Validasi waktu mulai < waktu selesai
        if (strtotime($data['jam_mulai']) >= strtotime($data['jam_selesai'])) {
            return redirect()->back()->withInput()->with('error', 'Waktu mulai harus lebih kecil dari waktu selesai');
        }

        // Simpan jadwal
        if ($jadwalModel->insertJadwal($data)) {
            // Cek apakah relasi kelas dan mata pelajaran sudah ada
            $existingRelation = $kelasMapelModel->where('kelas_id', $data['kelas_id'])
                ->where('mapel_id', $data['mapel_id'])
                ->first();

            // Jika relasi belum ada, tambahkan
            if (empty($existingRelation)) {
                $kelasMapelModel->insert([
                    'kelas_id' => $data['kelas_id'],
                    'mapel_id' => $data['mapel_id']
                ]);
            }

            return redirect()->to('/admin/jadwal')->with('message', 'Jadwal berhasil ditambahkan');
        } else {
            return redirect()->back()->withInput()->with('errors', $jadwalModel->errors());
        }
    }

    public function editSchedule($scheduleId)
    {
        $jadwalModel = new \App\Models\JadwalModel();
        $mataPelajaranModel = new \App\Models\MataPelajaranModel();
        $dosenModel = new \App\Models\DosenModel();
        $kelasModel = new \App\Models\KelasModel();
        $semesterModel = new \App\Models\SemesterModel();
        $ruanganModel = new \App\Models\RuanganModel();

        // Ambil data jadwal
        $jadwal = $jadwalModel->getJadwalById($scheduleId);

        if (empty($jadwal)) {
            return redirect()->to('/admin/jadwal')->with('error', 'Jadwal tidak ditemukan');
        }

        $data = [
            'jadwal' => $jadwal,
            'scheduleId' => $scheduleId,
            'mapel_list' => $mataPelajaranModel->getAllMataPelajaranWithInfo(),
            'dosen_list' => $dosenModel->getAllDosenWithRelations(),
            'kelas_list' => $kelasModel->getAllKelasForDropdown(),
            'semester_list' => $semesterModel->getAllSemesters(),
            'ruangan_list' => $ruanganModel->getAllRuanganForDropdown()
        ];

        return view('admin/edit_schedule', $data);
    }

    public function updateSchedule($scheduleId)
    {
        $jadwalModel = new \App\Models\JadwalModel();
        $kelasMapelModel = new \App\Models\KelasMataPelajaranModel();

        // Pastikan jadwal ada
        $jadwal = $jadwalModel->find($scheduleId);
        if (empty($jadwal)) {
            return redirect()->to('/admin/jadwal')->with('error', 'Jadwal tidak ditemukan');
        }

        // Ambil data dari form
        $jamMulai = $this->request->getPost('start_time');
        $jamSelesai = $this->request->getPost('end_time');

        // Pastikan format waktu adalah HH:MM tanpa detik
        // Jika format dari database HH:MM:SS, potong detiknya
        if (strlen($jamMulai) > 5 && substr_count($jamMulai, ':') > 1) {
            $jamMulai = substr($jamMulai, 0, 5);
        }

        if (strlen($jamSelesai) > 5 && substr_count($jamSelesai, ':') > 1) {
            $jamSelesai = substr($jamSelesai, 0, 5);
        }

        // Validasi input
        $data = [
            'jadwal_id' => $scheduleId, // Untuk validasi bentrok
            'mapel_id' => $this->request->getPost('subject'),
            'dosen_id' => $this->request->getPost('teacher'),
            'kelas_id' => $this->request->getPost('class'),
            'semester_id' => $this->request->getPost('semester'),
            'hari' => $this->request->getPost('day'),
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'ruangan_id' => $this->request->getPost('room')
        ];

        log_message('debug', 'Data jadwal yang akan diupdate: ' . json_encode($data));

        // Validasi waktu mulai < waktu selesai
        if (strtotime($data['jam_mulai']) >= strtotime($data['jam_selesai'])) {
            return redirect()->back()->withInput()->with('error', 'Waktu mulai harus lebih kecil dari waktu selesai');
        }

        // Update jadwal
        if ($jadwalModel->updateJadwal($scheduleId, $data)) {
            // Cek apakah relasi kelas dan mata pelajaran sudah ada
            $existingRelation = $kelasMapelModel->where('kelas_id', $data['kelas_id'])
                ->where('mapel_id', $data['mapel_id'])
                ->first();

            // Jika relasi belum ada, tambahkan
            if (empty($existingRelation)) {
                $kelasMapelModel->insert([
                    'kelas_id' => $data['kelas_id'],
                    'mapel_id' => $data['mapel_id']
                ]);
            }

            return redirect()->to('/admin/jadwal')->with('message', 'Jadwal berhasil diperbarui');
        } else {
            return redirect()->back()->withInput()->with('errors', $jadwalModel->errors());
        }
    }

    public function deleteSchedule($scheduleId)
    {
        $jadwalModel = new \App\Models\JadwalModel();

        // Pastikan jadwal ada
        $jadwal = $jadwalModel->find($scheduleId);
        if (empty($jadwal)) {
            return redirect()->to('/admin/jadwal')->with('error', 'Jadwal tidak ditemukan');
        }

        // Hapus jadwal dengan aman
        if ($jadwalModel->deleteJadwalSafe($scheduleId)) {
            return redirect()->to('/admin/jadwal')->with('message', 'Jadwal berhasil dihapus');
        } else {
            return redirect()->to('/admin/jadwal')->with('error', 'Jadwal tidak dapat dihapus karena masih digunakan dalam absensi atau pertemuan');
        }
    }

    // Fungsi untuk manajemen akun mahasiswa
    public function addStudent()
    {
        $jurusanModel = new \App\Models\JurusanModel();
        $data['jurusan_list'] = $jurusanModel->getAllJurusanForDropdown();

        return view('admin/add_student', $data);
    }

    public function saveStudent()
    {
        $mahasiswaModel = new \App\Models\MahasiswaModel();

        // Kumpulkan data dari form
        $data = [
            'nim' => $this->request->getPost('nim'),
            'nama_lengkap' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'no_telepon' => $this->request->getPost('no_telepon'),
            'alamat' => $this->request->getPost('alamat'),
            'jurusan_id' => $this->request->getPost('jurusan'),
            'angkatan' => $this->request->getPost('angkatan') ?? date('Y'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'gender' => $this->request->getPost('jenis_kelamin'),
        ];

        // Validasi manual untuk password (wajib saat tambah mahasiswa baru)
        if (empty($data['password'])) {
            return redirect()->back()->withInput()->with('errors', ['password' => 'Password harus diisi untuk mahasiswa baru']);
        }

        // Validasi dan simpan data
        if ($mahasiswaModel->insertMahasiswa($data)) {
            return redirect()->to('/admin/mahasiswa')->with('message', 'Mahasiswa berhasil ditambahkan');
        } else {
            return redirect()->back()->withInput()->with('errors', $mahasiswaModel->errors());
        }
    }

    public function editStudent($studentId)
    {
        $mahasiswaModel = new \App\Models\MahasiswaModel();
        $jurusanModel = new \App\Models\JurusanModel();

        // Ambil data mahasiswa
        $data['mahasiswa'] = $mahasiswaModel->getMahasiswaById($studentId);

        if (empty($data['mahasiswa'])) {
            return redirect()->to('/admin/mahasiswa')->with('error', 'Mahasiswa tidak ditemukan');
        }

        $data['jurusan_list'] = $jurusanModel->getAllJurusanForDropdown();
        $data['studentId'] = $studentId;

        return view('admin/edit_student', $data);
    }

    public function updateStudent($studentId)
    {
        $mahasiswaModel = new \App\Models\MahasiswaModel();

        // Pastikan mahasiswa ada
        $mahasiswa = $mahasiswaModel->find($studentId);
        if (empty($mahasiswa)) {
            return redirect()->to('/admin/mahasiswa')->with('error', 'Mahasiswa tidak ditemukan');
        }

        // Kumpulkan data dari form
        $data = [
            'nim' => $this->request->getPost('nim'),
            'nama_lengkap' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'), // Akan dihapus jika kosong di model
            'no_telepon' => $this->request->getPost('no_telepon'),
            'alamat' => $this->request->getPost('alamat'),
            'jurusan_id' => $this->request->getPost('jurusan'),
            'angkatan' => $this->request->getPost('angkatan') ?? $mahasiswa['angkatan'],
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'gender' => $this->request->getPost('jenis_kelamin'),
        ];

        // Update data mahasiswa
        if ($mahasiswaModel->updateMahasiswa($studentId, $data)) {
            return redirect()->to('/admin/mahasiswa')->with('message', 'Data mahasiswa berhasil diperbarui');
        } else {
            return redirect()->back()->withInput()->with('errors', $mahasiswaModel->errors());
        }
    }

    public function deleteStudent($studentId)
    {
        $mahasiswaModel = new \App\Models\MahasiswaModel();

        // Pastikan mahasiswa ada
        $mahasiswa = $mahasiswaModel->find($studentId);
        if (empty($mahasiswa)) {
            return redirect()->to('/admin/mahasiswa')->with('error', 'Mahasiswa tidak ditemukan');
        }

        // Hapus mahasiswa dengan aman
        if ($mahasiswaModel->deleteMahasiswaSafe($studentId)) {
            return redirect()->to('/admin/mahasiswa')->with('message', 'Mahasiswa berhasil dihapus');
        } else {
            return redirect()->to('/admin/mahasiswa')->with('error', 'Mahasiswa tidak dapat dihapus karena masih memiliki data terkait (absensi, tugas, atau nilai)');
        }
    }

    // Fungsi untuk manajemen akun dosen
    public function addTeacher()
    {
        $fakultasModel = new \App\Models\FakultasModel();
        $jurusanModel = new \App\Models\JurusanModel();

        $data['fakultas_list'] = $fakultasModel->getAllFakultasForDropdown();
        $data['jurusan_list'] = $jurusanModel->getAllJurusanForDropdown();

        return view('admin/add_teacher', $data);
    }

    public function saveTeacher()
    {
        $dosenModel = new \App\Models\DosenModel();

        // Validasi input terlebih dahulu
        $validation = \Config\Services::validation();

        // Atur aturan validasi - disesuaikan dengan nama field di form
        $validation->setRules([
            'nidn'           => 'required|alpha_numeric|min_length[5]|max_length[50]|is_unique[dosen.nip]',
            'nama'           => 'required|alpha_space|min_length[3]|max_length[255]',
            'gelar_depan'    => 'permit_empty|alpha_numeric_punct|max_length[50]',
            'gelar_belakang' => 'permit_empty|alpha_numeric_punct|max_length[50]',
            'tanggal_lahir'  => 'permit_empty|valid_date',
            'email'          => 'required|valid_email|max_length[100]|is_unique[dosen.email]',
            'password'       => 'required|min_length[8]',
            'no_telepon'     => 'permit_empty|numeric|min_length[10]|max_length[20]',
            'alamat'         => 'permit_empty',
            'fakultas'       => 'required|integer|is_not_unique[fakultas.fakultas_id]',
            'jurusan'        => 'required|integer|is_not_unique[jurusan.jurusan_id]',
            'spesialisasi'   => 'permit_empty|max_length[255]',
            'jenis_kelamin'  => 'required|in_list[L,P]'
        ]);

        // Validasi data yang dikirim
        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        // Jika validasi berhasil, proses data
        $data = [
            'nip'            => $this->request->getPost('nidn'),
            'nama_lengkap'   => $this->request->getPost('nama'),
            'gelar_depan'    => $this->request->getPost('gelar_depan'),
            'gelar_belakang' => $this->request->getPost('gelar_belakang'),
            'tanggal_lahir'  => $this->request->getPost('tanggal_lahir'),
            'email'          => $this->request->getPost('email'),
            'password'       => $this->request->getPost('password'),
            'no_telepon'     => $this->request->getPost('no_telepon'),
            'alamat'         => $this->request->getPost('alamat'),
            'fakultas_id'    => $this->request->getPost('fakultas'),
            'jurusan_id'     => $this->request->getPost('jurusan'),
            'spesialisasi'   => $this->request->getPost('spesialisasi'),
            'gender'  => $this->request->getPost('jenis_kelamin')
        ];

        log_message('debug', 'Data dosen yang akan disimpan: ' . json_encode($data));

        // Simpan data
        if ($dosenModel->insert($data)) {
            return redirect()->to('/admin/dosen')
                ->with('message', 'Data dosen berhasil ditambahkan');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('errors', $dosenModel->errors());
        }
    }

    public function editTeacher($teacherId)
    {
        $dosenModel = new \App\Models\DosenModel();
        $fakultasModel = new \App\Models\FakultasModel();
        $jurusanModel = new \App\Models\JurusanModel();

        // Ambil data dosen
        $data['dosen'] = $dosenModel->getDosenById($teacherId);

        if (empty($data['dosen'])) {
            return redirect()->to('/admin/dosen')
                ->with('error', 'Data dosen tidak ditemukan');
        }

        $data['fakultas_list'] = $fakultasModel->getAllFakultasForDropdown();
        $data['jurusan_list'] = $jurusanModel->getJurusanByFakultasForDropdown($data['dosen']['fakultas_id']);
        $data['teacherId'] = $teacherId;

        return view('admin/edit_teacher', $data);
    }

    public function updateTeacher($teacherId)
    {
        $dosenModel = new \App\Models\DosenModel();

        // Ambil data dosen yang ada
        $existingDosen = $dosenModel->find($teacherId);
        if (empty($existingDosen)) {
            return redirect()->to('/admin/dosen')
                ->with('error', 'Data dosen tidak ditemukan');
        }

        // Kumpulkan field yang dikirm dari form
        $data = [];
        $formFields = $this->request->getPost();

        // Mapping field form ke field database
        $fieldMap = [
            'nidn' => 'nip',
            'nama' => 'nama_lengkap',
            'fakultas' => 'fakultas_id',
            'jurusan' => 'jurusan_id',
            'jenis_kelamin' => 'gender',
            // Field lainnya nama sama dengan database
        ];

        // Proses data form jika ada
        foreach ($formFields as $field => $value) {
            // Skip CSRF token dan field lain yang tidak diperlukan
            if ($field === 'csrf_token_name' || $field === '') {
                continue;
            }

            // Jika field kosong, jangan sertakan di update
            if ($value === '') {
                continue;
            }

            // Mapping field jika ada
            $dbField = $fieldMap[$field] ?? $field;
            $data[$dbField] = $value;
        }

        log_message('debug', 'Data dosen yang akan diupdate: ' . json_encode($data));

        // Update data dengan updateFields
        if ($dosenModel->updateFields($teacherId, $data)) {
            return redirect()->to('/admin/dosen')
                ->with('message', 'Data dosen berhasil diperbarui');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('errors', $dosenModel->errors());
        }
    }

    public function deleteTeacher($teacherId)
    {
        $dosenModel = new \App\Models\DosenModel();

        // Cek apakah dosen ada
        $dosen = $dosenModel->find($teacherId);
        if (empty($dosen)) {
            return redirect()->to('/admin/dosen')
                ->with('error', 'Data dosen tidak ditemukan');
        }

        // Hapus data dosen
        if ($dosenModel->delete($teacherId)) {
            return redirect()->to('/admin/dosen')
                ->with('message', 'Data dosen berhasil dihapus');
        } else {
            return redirect()->to('/admin/dosen')
                ->with('error', 'Terjadi kesalahan saat menghapus data dosen');
        }
    }

    // Fungsi untuk manajemen mata pelajaran
    public function addSubject()
    {
        $jurusanModel = new \App\Models\JurusanModel();
        $semesterModel = new \App\Models\SemesterModel();

        $data['jurusan_list'] = $jurusanModel->getAllJurusanForDropdown();
        $data['semester_list'] = $semesterModel->getAllSemesters();

        log_message('debug', 'Data jurusan: ' . json_encode($data['jurusan_list']));
        log_message('debug', 'Data semester: ' . json_encode($data['semester_list']));

        return view('admin/add_subject', $data);
    }

    public function saveSubject()
    {
        // Inisialisasi model
        $mataPelajaranModel = new \App\Models\MataPelajaranModel();

        // Ambil data dari form
        $data = [
            'kode_mapel' => $this->request->getPost('kode'),
            'nama_mapel' => $this->request->getPost('nama'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
            'sks'        => $this->request->getPost('sks'),
            'jurusan_id' => $this->request->getPost('jurusan'),
            'semester_id' => $this->request->getPost('semester')
        ];

        // Validasi manual untuk kode_mapel unik
        $existingKode = $mataPelajaranModel->where('kode_mapel', $data['kode_mapel'])->first();
        if ($existingKode) {
            return redirect()->back()->withInput()
                ->with('errors', ['kode_mapel' => 'Kode mata pelajaran sudah digunakan']);
        }

        // Validasi dan simpan data mata pelajaran
        if ($mataPelajaranModel->save($data)) {
            return redirect()->to('/admin/mata-pelajaran')->with('message', 'Mata pelajaran berhasil ditambahkan');
        } else {
            // Jika validasi gagal
            return redirect()->back()->withInput()->with('errors', $mataPelajaranModel->errors());
        }
    }

    public function editSubject($subjectId)
    {
        $mataPelajaranModel = new \App\Models\MataPelajaranModel();
        $jurusanModel = new \App\Models\JurusanModel();
        $semesterModel = new \App\Models\SemesterModel();

        // Mendapatkan data mata pelajaran beserta relasinya
        $data['mapel'] = $mataPelajaranModel->getMataPelajaranWithRelations($subjectId);

        if (empty($data['mapel'])) {
            return redirect()->to('/admin/mata-pelajaran')
                ->with('error', 'Mata pelajaran tidak ditemukan');
        }

        // Mendapatkan data jurusan dan semester untuk dropdown
        $data['jurusan_list'] = $jurusanModel->getAllJurusanForDropdown();
        $data['semester_list'] = $semesterModel->getAllSemesters();

        // Mendapatkan jurusan_id dan semester_id dari kelas pertama yang terkait
        $data['selected_jurusan'] = $data['mapel']['jurusan_id'] ?? '';
        $data['selected_semester'] = $data['mapel']['semester_id'] ?? '';

        log_message('debug', 'Data edit subject: ' . json_encode($data));

        return view('admin/edit_subject', $data);
    }

    public function updateSubject($subjectId)
    {
        $mataPelajaranModel = new \App\Models\MataPelajaranModel();

        // Ambil data mata pelajaran yang akan diupdate
        $mapel = $mataPelajaranModel->getMataPelajaranById($subjectId);

        if (empty($mapel)) {
            return redirect()->to('/admin/mata-pelajaran')
                ->with('error', 'Mata pelajaran tidak ditemukan');
        }

        // Data mata pelajaran yang akan diupdate
        $data = [
            'mapel_id'   => $subjectId, // Tambahkan mapel_id untuk placeholder validasi
            'kode_mapel' => $this->request->getPost('kode'),
            'nama_mapel' => $this->request->getPost('nama'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
            'sks'        => $this->request->getPost('sks'),
            'jurusan_id' => $this->request->getPost('jurusan'),
            'semester_id' => $this->request->getPost('semester')
        ];

        log_message('debug', 'Data yang akan diupdate: ' . json_encode($data));

        // Simpan perubahan data mata pelajaran
        if ($mataPelajaranModel->updateMataPelajaran($subjectId, $data)) {
            // Ambil data tambahan untuk memperbarui relasi
            $jurusanId = $this->request->getPost('jurusan');
            $semesterId = $this->request->getPost('semester');

            // Update relasi kelas_mata_pelajaran jika ada perubahan jurusan atau semester
            if ($jurusanId && $semesterId) {
                // Hapus relasi lama
                $kelasMataPelajaranModel = new \App\Models\KelasMataPelajaranModel();
                $db = \Config\Database::connect();
                $db->table('kelas_mata_pelajaran')->where('mapel_id', $subjectId)->delete();

                // Karena tabel KELAS tidak memiliki kolom jurusan_id dan semester_id,
                // kita tidak bisa mencari kelas berdasarkan jurusan dan semester.
                // Sebagai alternatif, kita bisa menggunakan tabel MAHASISWA_KELAS untuk
                // mendapatkan kelas-kelas yang ada.
                $kelasModel = new \App\Models\KelasModel();
                $kelasList = $kelasModel->findAll();

                // Tambahkan relasi ke semua kelas yang tersedia
                // Penambahan ini bisa disesuaikan dengan kebutuhan spesifik aplikasi
                foreach ($kelasList as $kelasItem) {
                    $mataPelajaranModel->addToKelas($subjectId, $kelasItem['kelas_id']);
                }
            }

            return redirect()->to('/admin/mata-pelajaran')
                ->with('message', 'Mata pelajaran berhasil diperbarui');
        } else {
            return redirect()->back()->withInput()
                ->with('errors', $mataPelajaranModel->errors());
        }
    }

    public function deleteSubject($subjectId)
    {
        $mataPelajaranModel = new \App\Models\MataPelajaranModel();

        // Cek apakah mata pelajaran ada
        $mapel = $mataPelajaranModel->getMataPelajaranById($subjectId);

        if (empty($mapel)) {
            return redirect()->to('/admin/mata-pelajaran')
                ->with('error', 'Mata pelajaran tidak ditemukan');
        }

        // Hapus mata pelajaran dan relasinya
        if ($mataPelajaranModel->deleteMataPelajaranAndRelations($subjectId)) {
            return redirect()->to('/admin/mata-pelajaran')
                ->with('message', 'Mata pelajaran berhasil dihapus');
        } else {
            return redirect()->to('/admin/mata-pelajaran')
                ->with('error', 'Mata pelajaran tidak dapat dihapus karena masih digunakan dalam jadwal atau tugas');
        }
    }

    // Fungsi untuk manajemen kelas
    public function manageClasses()
    {
        $kelasModel = new \App\Models\KelasModel();

        // Ambil parameter pencarian dan pagination
        $search = $this->request->getGet('search') ?? '';
        $page = $this->request->getGet('page') ?? 1;
        $limit = 10; // Jumlah data per halaman
        $offset = ($page - 1) * $limit;

        // Dapatkan data kelas dengan pagination dan filter
        $result = $kelasModel->getAllKelas($limit, $offset, $search);

        $data = [
            'kelas' => $result['kelas'],
            'total' => $result['total'],
            'total_filtered' => $result['total_filtered'],
            'page' => $page,
            'limit' => $limit,
            'offset' => $offset,
            'search' => $search
        ];

        return view('admin/manage_classes', $data);
    }

    public function addClass()
    {
        $ruanganModel = new \App\Models\RuanganModel();

        $data = [
            'ruangan_list' => $ruanganModel->getAllRuanganForDropdown()
        ];

        return view('admin/add_class', $data);
    }

    public function saveClass()
    {
        $kelasModel = new \App\Models\KelasModel();

        // Validasi input
        $rules = [
            'nama_kelas' => 'required|min_length[3]|max_length[100]',
            'ruangan_id' => 'permit_empty|integer|if_exist|is_not_unique[ruangan.ruangan_id]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Ambil data dari form
        $data = [
            'nama_kelas' => $this->request->getPost('nama_kelas'),
            'ruangan_id' => $this->request->getPost('ruangan_id') ? (int)$this->request->getPost('ruangan_id') : null,
        ];

        log_message('debug', 'Data kelas yang akan disimpan: ' . json_encode($data));

        // Simpan data kelas
        if ($kelasModel->insertKelas($data)) {
            return redirect()->to('/admin/kelas')
                ->with('message', 'Kelas berhasil ditambahkan');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('errors', $kelasModel->errors());
        }
    }

    public function editClass($classId)
    {
        $kelasModel = new \App\Models\KelasModel();
        $ruanganModel = new \App\Models\RuanganModel();

        // Ambil data kelas
        $kelas = $kelasModel->getKelasById($classId);

        if (empty($kelas)) {
            return redirect()->to('/admin/kelas')
                ->with('error', 'Kelas tidak ditemukan');
        }

        $data = [
            'kelas' => $kelas,
            'ruangan_list' => $ruanganModel->getAllRuanganForDropdown()
        ];

        return view('admin/edit_class', $data);
    }

    public function updateClass($classId)
    {
        $kelasModel = new \App\Models\KelasModel();

        // Validasi terlebih dahulu
        $rules = [
            'nama_kelas' => 'required|min_length[3]|max_length[100]',
            'ruangan_id' => 'permit_empty|integer|if_exist|is_not_unique[ruangan.ruangan_id]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Pastikan kelas yang akan diupdate ada
        $kelas = $kelasModel->find($classId);
        if (empty($kelas)) {
            return redirect()->to('/admin/kelas')
                ->with('error', 'Kelas tidak ditemukan');
        }

        // Ambil data dari form
        $data = [
            'kelas_id' => $classId, // Tambahkan untuk validasi
            'nama_kelas' => $this->request->getPost('nama_kelas'),
            'ruangan_id' => $this->request->getPost('ruangan_id') ? (int)$this->request->getPost('ruangan_id') : null,
        ];

        log_message('debug', 'Data kelas yang akan disimpan: ' . json_encode($data));

        // Update data kelas
        if ($kelasModel->updateKelas($classId, $data)) {
            return redirect()->to('/admin/kelas')
                ->with('message', 'Kelas berhasil diperbarui');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('errors', $kelasModel->errors());
        }
    }

    public function deleteClass($classId)
    {
        $kelasModel = new \App\Models\KelasModel();

        // Cek apakah kelas ada
        $kelas = $kelasModel->find($classId);
        if (empty($kelas)) {
            return redirect()->to('/admin/kelas')
                ->with('error', 'Kelas tidak ditemukan');
        }

        // Hapus kelas dengan aman (memeriksa relasi)
        if ($kelasModel->deleteKelasSafe($classId)) {
            return redirect()->to('/admin/kelas')
                ->with('message', 'Kelas berhasil dihapus');
        } else {
            return redirect()->to('/admin/kelas')
                ->with('error', 'Kelas tidak dapat dihapus karena masih digunakan dalam jadwal atau memiliki mahasiswa');
        }
    }

    public function manageClassParticipants($classId)
    {
        return view('admin/manage_class_participants', ['classId' => $classId]);
    }

    public function manageClassTeacher($classId)
    {
        return view('admin/manage_class_teacher', ['classId' => $classId]);
    }

    // Manajemen Peserta Jadwal
    public function manageScheduleParticipants($jadwalId)
    {
        $jadwalModel = new \App\Models\JadwalModel();
        $mahasiswaKelasModel = new \App\Models\MahasiswaKelasModel();

        // Data jadwal
        $jadwal = $jadwalModel->getJadwalById($jadwalId);

        if (empty($jadwal)) {
            return redirect()->to('/admin/jadwal')->with('error', 'Jadwal tidak ditemukan');
        }

        // Dapatkan data peserta jadwal (mahasiswa dalam kelas)
        $peserta = $mahasiswaKelasModel->getMahasiswaByKelasWithInfo($jadwal['jadwal_id']);

        $data = [
            'jadwalId' => $jadwalId,
            'jadwal' => $jadwal,
            'peserta' => $peserta
        ];

        return view('admin/manage_class_participants', $data);
    }

    public function addScheduleParticipant($jadwalId)
    {
        $jadwalModel = new \App\Models\JadwalModel();
        $jadwal = $jadwalModel->getJadwalById($jadwalId);

        if (empty($jadwal)) {
            return redirect()->to('/admin/jadwal')->with('error', 'Jadwal tidak ditemukan');
        }

        $mahasiswaModel = new \App\Models\MahasiswaModel();
        $mahasiswaKelasModel = new \App\Models\MahasiswaKelasModel();

        // Ambil parameter pencarian dan filter untuk mencari mahasiswa
        $search = $this->request->getGet('search') ?? '';
        $page = $this->request->getGet('page') ?? 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;

        // Dapatkan mahasiswa yang belum terdaftar dalam kelas ini
        $result = $mahasiswaModel->getMahasiswaBelumTerdaftarDiKelas($jadwal['kelas_id'], $limit, $offset, $search);

        $data = [
            'jadwalId' => $jadwalId,
            'jadwal' => $jadwal,
            'mahasiswa' => $result['mahasiswa'],
            'total' => $result['total'],
            'page' => $page,
            'limit' => $limit,
            'search' => $search
        ];

        return view('admin/add_schedule_participant', $data);
    }

    public function saveScheduleParticipant($jadwalId)
    {
        $jadwalModel = new \App\Models\JadwalModel();
        $jadwal = $jadwalModel->getJadwalById($jadwalId);

        if (empty($jadwal)) {
            return redirect()->to('/admin/jadwal')->with('error', 'Jadwal tidak ditemukan');
        }

        $mahasiswaId = $this->request->getPost('mahasiswa_id');

        if (empty($mahasiswaId)) {
            return redirect()->back()->with('error', 'ID Mahasiswa tidak valid');
        }

        $mahasiswaKelasModel = new \App\Models\MahasiswaKelasModel();

        // Cek apakah mahasiswa sudah terdaftar di kelas ini
        $existing = $mahasiswaKelasModel->where('mahasiswa_id', $mahasiswaId)
            ->where('kelas_id', $jadwal['kelas_id'])
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Mahasiswa sudah terdaftar di kelas ini');
        }

        // Tambahkan mahasiswa ke kelas
        $data = [
            'mahasiswa_id' => $mahasiswaId,
            'kelas_id' => $jadwal['kelas_id'],
            'jadwal_id' => $jadwalId
        ];

        if ($mahasiswaKelasModel->insert($data)) {
            return redirect()->to('/admin/jadwal/' . $jadwalId . '/peserta')
                ->with('message', 'Mahasiswa berhasil ditambahkan ke kelas');
        } else {
            return redirect()->back()
                ->with('error', 'Gagal menambahkan mahasiswa: ' . implode(', ', $mahasiswaKelasModel->errors()));
        }
    }

    public function deleteScheduleParticipant($jadwalId, $participantId)
    {
        $jadwalModel = new \App\Models\JadwalModel();
        $jadwal = $jadwalModel->getJadwalById($jadwalId);

        if (empty($jadwal)) {
            return redirect()->to('/admin/jadwal')->with('error', 'Jadwal tidak ditemukan');
        }

        $mahasiswaKelasModel = new \App\Models\MahasiswaKelasModel();

        // Dapatkan data mahasiswa_kelas
        $participant = $mahasiswaKelasModel->find($participantId);

        if (empty($participant)) {
            return redirect()->to('/admin/jadwal/' . $jadwalId . '/peserta')
                ->with('error', 'Peserta tidak ditemukan');
        }

        // Verifikasi bahwa participant memang termasuk dalam kelas di jadwal ini
        if ($participant['kelas_id'] != $jadwal['kelas_id']) {
            return redirect()->to('/admin/jadwal/' . $jadwalId . '/peserta')
                ->with('error', 'Peserta tidak termasuk dalam kelas ini');
        }

        // Cek jika mahasiswa memiliki data di tabel absensi yang terkait jadwal ini
        $absensiModel = new \App\Models\AbsensiModel();

        // Query untuk cek apakah mahasiswa sudah memiliki data absensi
        // menggunakan join dengan tabel pertemuan untuk filter berdasarkan jadwal_id
        $absensi = $absensiModel->where('absensi.mahasiswa_id', $participant['mahasiswa_id'])
            ->join('pertemuan', 'pertemuan.pertemuan_id = absensi.pertemuan_id')
            ->where('pertemuan.jadwal_id', $jadwalId)
            ->first();

        if ($absensi) {
            return redirect()->to('/admin/jadwal/' . $jadwalId . '/peserta')
                ->with('error', 'Tidak dapat menghapus mahasiswa karena sudah memiliki data absensi');
        }

        // Hapus dari mahasiswa_kelas
        if ($mahasiswaKelasModel->delete($participantId)) {
            return redirect()->to('/admin/jadwal/' . $jadwalId . '/peserta')
                ->with('message', 'Mahasiswa berhasil dihapus dari kelas');
        } else {
            return redirect()->to('/admin/jadwal/' . $jadwalId . '/peserta')
                ->with('error', 'Gagal menghapus mahasiswa dari kelas');
        }
    }
}
