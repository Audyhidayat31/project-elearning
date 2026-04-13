<?php

use App\Controllers\Admin;
use App\Controllers\Auth;
use App\Controllers\Dosen;
use App\Controllers\Mahasiswa;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/login', [Auth::class, 'loginMahasiswaDosen']);
$routes->post('/login', [Auth::class, 'processLoginMahasiswaDosen']);
$routes->get('/login-admin', [Auth::class, 'loginAdmin']);
$routes->post('/login-admin', [Auth::class, 'processLoginAdmin']);
$routes->get('/logout', [Auth::class, 'logout']);

// Admin routes
$routes->group('admin', function ($routes) {
    $routes->get('/', [Admin::class, 'index']);
    $routes->get('dashboard', [Admin::class, 'index']);

    // API Routes untuk fetch data
    $routes->get('api/jurusan/by-fakultas/(:num)', [Admin::class, 'getJurusanByFakultas/$1']);
    $routes->get('api/mapel/by-jurusan/(:num)', [Admin::class, 'getMapelByJurusan/$1']);
    $routes->get('api/kelas/by-jurusan-semester/(:num)/(:num)', [Admin::class, 'getKelasByJurusanSemester/$1/$2']);
    $routes->get('api/dosen/by-jurusan/(:num)', [Admin::class, 'getDosenByJurusan/$1']);
    $routes->get('api/komposisi-nilai/by-mapel/(:num)', [Admin::class, 'getKomposisiNilaiByMapel/$1']);
    $routes->get('api/ruangan/available', [Admin::class, 'getAvailableRuangan']);
    $routes->get('api/mahasiswa/search', [Admin::class, 'searchMahasiswa']);
    $routes->get('api/dashboard/stats', [Admin::class, 'getDashboardStats']);

    // Manajemen Semester
    $routes->get('semester', [Admin::class, 'manageSemesters']);
    $routes->get('semester/add', [Admin::class, 'addSemester']);
    $routes->post('semester/add', [Admin::class, 'addSemester']);
    $routes->get('semester/edit/(:num)', [Admin::class, 'editSemester']);
    $routes->get('semester/delete/(:num)', [Admin::class, 'deleteSemester']);
    $routes->post('semester/edit/(:num)', [Admin::class, 'updateSemester']);

    // Teacher routes
    $routes->get('dosen', [Admin::class, 'manageTeachers']);
    $routes->get('dosen/add', [Admin::class, 'addTeacher']);
    $routes->post('dosen/add', [Admin::class, 'saveTeacher']);
    $routes->get('dosen/edit/(:num)', [Admin::class, 'editTeacher']);
    $routes->post('dosen/edit/(:num)', [Admin::class, 'updateTeacher']);
    $routes->get('dosen/delete/(:num)', [Admin::class, 'deleteTeacher']);

    // Manajemen Fakultas/Jurusan
    $routes->get('fakultas', [Admin::class, 'manageFaculties']);
    $routes->get('fakultas/add', [Admin::class, 'addFaculty']);
    $routes->post('fakultas/add', [Admin::class, 'addFaculty']);
    $routes->get('fakultas/edit/(:num)', [Admin::class, 'editFaculty']);
    $routes->post('fakultas/edit/(:num)', [Admin::class, 'editFaculty']);
    $routes->get('fakultas/delete/(:num)', [Admin::class, 'deleteFaculty']);

    // Manajemen Ruangan
    $routes->get('ruangan', [Admin::class, 'manageRooms']);
    $routes->get('ruangan/add', [Admin::class, 'addRoom']);
    $routes->post('ruangan/save', [Admin::class, 'saveRoom']);
    $routes->get('ruangan/edit/(:num)', [Admin::class, 'editRoom/$1']);
    $routes->post('ruangan/update/(:num)', [Admin::class, 'updateRoom/$1']);
    $routes->get('ruangan/delete/(:num)', [Admin::class, 'deleteRoom/$1']);

    // Manajemen Komposisi Nilai
    $routes->get('komposisi-nilai', [Admin::class, 'manageGradeCompositions']);
    $routes->get('komposisi-nilai/(:num)', [Admin::class, 'manageSubjectGradeComposition/$1']);

    $routes->get('komposisi-nilai/add', [Admin::class, 'addGradeComposition']);
    $routes->post('komposisi-nilai/save', [Admin::class, 'saveGradeComposition']);

    $routes->get('komposisi-nilai/edit/(:num)', [Admin::class, 'editGradeComposition/$1']);
    $routes->post('komposisi-nilai/update/(:num)', [Admin::class, 'updateGradeComposition/$1']);

    $routes->get('komposisi-nilai/delete/(:num)', [Admin::class, 'deleteGradeComposition/$1']);
    $routes->post('komposisi-nilai/remove/(:num)', [Admin::class, 'removeGradeComposition/$1']);

    // Manajemen Jadwal detail
    $routes->get('jadwal', [Admin::class, 'manageSchedules']);
    $routes->get('jadwal/add', [Admin::class, 'addSchedule']);
    $routes->post('jadwal/add', [Admin::class, 'saveSchedule']);
    $routes->get('jadwal/edit/(:num)', [Admin::class, 'editSchedule']);
    $routes->post('jadwal/edit/(:num)', [Admin::class, 'updateSchedule']);
    $routes->get('jadwal/delete/(:num)', [Admin::class, 'deleteSchedule']);
    $routes->post('jadwal/delete/(:num)', [Admin::class, 'deleteSchedule']);

    // Manajemen Peserta Jadwal
    $routes->get('jadwal/(:num)/peserta', [Admin::class, 'manageScheduleParticipants']);
    $routes->get('jadwal/(:num)/peserta/add', [Admin::class, 'addScheduleParticipant']);
    $routes->post('jadwal/(:num)/peserta/add', [Admin::class, 'saveScheduleParticipant']);
    $routes->get('jadwal/(:num)/peserta/delete/(:num)', [Admin::class, 'deleteScheduleParticipant']);
    // $routes->get('jadwal/(:num)/peserta/update/(:num)', [Admin::class, 'updateScheduleParticipant']); // ga kepake jangan di implemetasikan
    // $routes->post('jadwal/(:num)/peserta/update/(:num)', [Admin::class, 'saveUpdateScheduleParticipant']); // ga kepake jangan di implemetasikan

    // Manajemen Akun Mahasiswa

    $routes->get('mahasiswa', [Admin::class, 'manageStudents']);
    $routes->get('mahasiswa/add', [Admin::class, 'addStudent']);
    $routes->post('mahasiswa/add', [Admin::class, 'saveStudent']);
    $routes->get('mahasiswa/edit/(:num)', [Admin::class, 'editStudent']);
    $routes->post('mahasiswa/edit/(:num)', [Admin::class, 'updateStudent']);
    $routes->get('mahasiswa/delete/(:num)', [Admin::class, 'deleteStudent']);

    // Manajemen Mata Pelajaran
    $routes->get('mata-pelajaran', [Admin::class, 'manageSubjects']);
    $routes->get('mata-pelajaran/add', [Admin::class, 'addSubject']);
    $routes->post('mata-pelajaran/add', [Admin::class, 'saveSubject']);
    $routes->get('mata-pelajaran/edit/(:num)', [Admin::class, 'editSubject']);
    $routes->post('mata-pelajaran/edit/(:num)', [Admin::class, 'updateSubject']);
    $routes->get('mata-pelajaran/delete/(:num)', [Admin::class, 'deleteSubject']);

    // Manajemen Kelas
    $routes->get('kelas', [Admin::class, 'manageClasses']);
    $routes->get('kelas/add', [Admin::class, 'addClass']);
    $routes->post('kelas/add', [Admin::class, 'saveClass']);
    $routes->get('kelas/edit/(:num)', [Admin::class, 'editClass']);
    $routes->post('kelas/edit/(:num)', [Admin::class, 'updateClass']);
    $routes->get('kelas/delete/(:num)', [Admin::class, 'deleteClass']);
    // $routes->get('kelas/(:num)/peserta', [Admin::class, 'manageClassParticipants']); // ga kepake jangan di implementasi
    // $routes->get('kelas/(:num)/dosen', [Admin::class, 'manageClassTeacher']); // ga kepake jangan di implementasi
});

// Dosen routes
$routes->group('dosen', function ($routes) {
    $routes->get('/', [Dosen::class, 'index']);

    // API untuk dashboard dosen
    $routes->get('api/dashboard/stats', [Dosen::class, 'getDashboardStats']);
    $routes->get('api/jadwal/today', [Dosen::class, 'getJadwalHariIni']);
    $routes->get('api/kelas/active', [Dosen::class, 'getKelasAktif']);
    $routes->get('api/tugas/active', [Dosen::class, 'getTugasAktif']);
    $routes->get('api/materi/recent', [Dosen::class, 'getMateriTerbaru']);
    $routes->get('api/absensi/status', [Dosen::class, 'getStatusAbsensi']);

    // list all tugas
    $routes->get('list-tugas', [Dosen::class, 'listTugas']);
    $routes->get('list-materi', [Dosen::class, 'listMateri']);

    $routes->get('list-kelas', [Dosen::class, 'listKelas']);
    $routes->get('list-kelas/(:num)', [Dosen::class, 'kelasDetail']);
    // $routes->get('list-kelas/(:num)/statistik', [Dosen::class, 'kelasStatistik']); // ga kepake jangan di implementasi

    // $routes->get('list-kelas/(:num)/mahasiswa', [Dosen::class, 'listMahasiswaKelas']); // ga kepake dan jangan di implementasi
    // $routes->post('list-kelas/(:num)/tambah-mahasiswa', [Dosen::class, 'tambahMahasiswaKelas']); // ga kepake dan jangan di implementasi
    // $routes->post('list-kelas/(:num)/hapus-mahasiswa', [Dosen::class, 'hapusMahasiswaKelas']); // ga kepake dan jangan di implementasi

    // Routes dalam grup kelas
    // $routes->get('list-kelas/(:num)/absensi/lihat/(:num)', [Dosen::class, 'viewAttendance']); // ga kepake
    $routes->get('list-kelas/(:num)/absensi', [Dosen::class, 'manageAttendance']);
    $routes->post('list-kelas/(:num)/absensi/open/(:num)', [Dosen::class, 'openAttendance']);
    $routes->post('list-kelas/(:num)/absensi/close/(:num)', [Dosen::class, 'closeAttendance']);
    $routes->get('list-kelas/(:num)/absensi/create', [Dosen::class, 'createPertemuan']);
    $routes->post('list-kelas/(:num)/absensi/create', [Dosen::class, 'savePertemuan']);
    $routes->post('list-kelas/(:num)/absensi/save/(:num)', [Dosen::class, 'saveAttendance']);
    $routes->get('list-kelas/(:num)/absensi/rekap', [Dosen::class, 'rekapAttendance']);
    $routes->get('list-kelas/(:num)/absensi/edit', [Dosen::class, 'editAttendance']);
    $routes->get('list-kelas/(:num)/absensi/(:num)', [Dosen::class, 'manageAttendanceByPertemuan']);
    $routes->get('list-kelas/(:num)/absensi/(:num)/edit', [Dosen::class, 'editAttendance']);
    $routes->post('list-kelas/(:num)/absensi/(:num)/update', [Dosen::class, 'updateAttendance']);

    $routes->get('list-kelas/(:num)/materi', [Dosen::class, 'manageMaterials']);
    $routes->get('list-kelas/(:num)/materi/lihat/(:num)', [Dosen::class, 'viewMaterial']);
    $routes->get('list-kelas/(:num)/materi/edit/(:num)', [Dosen::class, 'editMaterial']);
    $routes->post('list-kelas/(:num)/materi/add', [Dosen::class, 'addMaterial']);
    $routes->post('list-kelas/(:num)/materi/update/(:num)', [Dosen::class, 'updateMaterial']);
    $routes->post('list-kelas/(:num)/materi/delete/(:num)', [Dosen::class, 'deleteMaterial']);

    $routes->get('list-kelas/(:num)/tugas', [Dosen::class, 'manageAssignments']);
    $routes->get('list-kelas/(:num)/tugas/lihat/(:num)', [Dosen::class, 'viewAssignment']);
    $routes->get('list-kelas/(:num)/tugas/edit/(:num)', [Dosen::class, 'editAssignment']);
    $routes->get('list-kelas/(:num)/tugas/lihat-edit/(:num)', [Dosen::class, 'viewAssignmentEdit']);

    // Routes untuk manageAssignments, viewAssignment, editAssignment
    // $routes->get('list-kelas/(:num)/tugas/buat', [Dosen::class, 'createAssignment']);
    $routes->post('list-kelas/(:num)/tugas/simpan', [Dosen::class, 'saveAssignment']);
    $routes->post('list-kelas/(:num)/tugas/hapus/(:num)', [Dosen::class, 'deleteAssignment']);
    $routes->post('list-kelas/(:num)/tugas/update/(:num)', [Dosen::class, 'updateAssignment']);
    $routes->post('list-kelas/(:num)/submission/nilai/(:num)', [Dosen::class, 'gradeSubmission']);

    $routes->get('list-kelas/(:num)/nilai', [Dosen::class, ' ']);
    $routes->get('list-kelas/(:num)/nilai/edit', [Dosen::class, 'editGrade']);
    $routes->post('list-kelas/(:num)/nilai/save', [Dosen::class, 'saveGrade']);
    $routes->post('list-kelas/(:num)/nilai/delete/(:num)', [Dosen::class, 'deleteGrade']);
    // $routes->get('list-kelas/(:num)/nilai/lihat/(:num)', [Dosen::class, 'viewGrade']); // ga kepake jangan di implementasi
});

// Mahasiswa routes
$routes->group('mahasiswa', function ($routes) {
    $routes->get('/', [Mahasiswa::class, 'index']);
    $routes->get('absensi', [Mahasiswa::class, 'attendance']);

    // Absensi routes - consolidated and cleaned up
    $routes->post('absensi/do-absen/(:num)', [Mahasiswa::class, 'doAbsen/$1']);
    $routes->get('absensi/semua', [Mahasiswa::class, 'allAttendance']);

    $routes->get('materi', [Mahasiswa::class, 'viewMaterials']);
    $routes->get('materi/(:num)', [Mahasiswa::class, 'viewMaterialByID']);
    // $routes->get('tugas', [Mahasiswa::class, 'assignments']); // ga kepake jangan di implementasi
    $routes->get('nilai', [Mahasiswa::class, 'viewGrades']);

    // Routes baru untuk assignments dan submissions
    $routes->get('assignments', [Mahasiswa::class, 'listAssignments']);
    $routes->get('assignments/(:num)', [Mahasiswa::class, 'viewAssignment']);
    $routes->get('assignments/(:num)/submit', [Mahasiswa::class, 'submitAssignmentForm']);
    $routes->post('assignments/(:num)/submit', [Mahasiswa::class, 'submitAssignment']);
    $routes->get('assignments/(:num)/edit', [Mahasiswa::class, 'editAssignment']);
    $routes->post('assignments/(:num)/edit', [Mahasiswa::class, 'editAssignment']);

    $routes->get('submissions', [Mahasiswa::class, 'listSubmissions']);
    $routes->get('submissions/(:num)', [Mahasiswa::class, 'viewSubmission']);
    $routes->get('submissions/(:num)/edit', [Mahasiswa::class, 'editSubmission']);
    $routes->post('submissions/(:num)/edit', [Mahasiswa::class, 'editSubmission']);
});
