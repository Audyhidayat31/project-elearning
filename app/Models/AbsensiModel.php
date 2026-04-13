<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiModel extends Model
{
    protected $table            = 'absensi';
    protected $primaryKey       = 'absensi_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'pertemuan_id',
        'jadwal_id',
        'mahasiswa_id',
        'tanggal',
        'status',
        'keterangan'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'pertemuan_id' => 'required|integer|is_not_unique[pertemuan.pertemuan_id]',
        'jadwal_id'    => 'required|integer|is_not_unique[jadwal.jadwal_id]',
        'mahasiswa_id' => 'required|integer|is_not_unique[mahasiswa.mahasiswa_id]',
        'tanggal'      => 'required|valid_date',
        'status'       => 'required|in_list[hadir,tidak_hadir,izin,sakit]',
        'keterangan'   => 'permit_empty',
    ];

    protected $validationMessages = [
        'pertemuan_id' => [
            'required'      => 'Pertemuan harus diisi',
            'integer'       => 'Pertemuan harus berupa angka',
            'is_not_unique' => 'Pertemuan tidak ditemukan',
        ],
        'jadwal_id' => [
            'required'      => 'Jadwal harus diisi',
            'integer'       => 'Jadwal harus berupa angka',
            'is_not_unique' => 'Jadwal tidak ditemukan',
        ],
        'mahasiswa_id' => [
            'required'      => 'Mahasiswa harus diisi',
            'integer'       => 'Mahasiswa harus berupa angka',
            'is_not_unique' => 'Mahasiswa tidak ditemukan',
        ],
        'tanggal' => [
            'required'   => 'Tanggal harus diisi',
            'valid_date' => 'Format tanggal tidak valid',
        ],
        'status' => [
            'required' => 'Status harus diisi',
            'in_list'  => 'Status harus salah satu dari: hadir, tidak_hadir, izin, sakit',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Relationships
    public function pertemuan()
    {
        return $this->belongsTo(PertemuanModel::class, 'pertemuan_id', 'pertemuan_id');
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalModel::class, 'jadwal_id', 'jadwal_id');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(MahasiswaModel::class, 'mahasiswa_id', 'mahasiswa_id');
    }

    /**
     * Mendapatkan absensi berdasarkan pertemuan dan mahasiswa
     * 
     * @param int $pertemuanId ID pertemuan
     * @param int $mahasiswaId ID mahasiswa
     * @return array|null Data absensi atau null jika tidak ditemukan
     */
    public function getAbsensiByPertemuanAndMahasiswa($pertemuanId, $mahasiswaId)
    {
        return $this->where('pertemuan_id', $pertemuanId)
            ->where('mahasiswa_id', $mahasiswaId)
            ->first();
    }

    /**
     * Mendapatkan absensi berdasarkan pertemuan dengan data mahasiswa
     * 
     * @param int $pertemuanId ID pertemuan
     * @return array Data absensi dengan data mahasiswa
     */
    public function getAbsensiByPertemuanWithMahasiswa($pertemuanId)
    {
        return $this->select('absensi.*, mahasiswa.nim, mahasiswa.nama_lengkap')
            ->join('mahasiswa', 'mahasiswa.mahasiswa_id = absensi.mahasiswa_id')
            ->where('absensi.pertemuan_id', $pertemuanId)
            ->findAll();
    }

    /**
     * Mendapatkan rekap absensi untuk mahasiswa dalam jadwal tertentu
     * 
     * @param int $jadwalId ID jadwal
     * @param int $mahasiswaId ID mahasiswa
     * @return array Rekap absensi
     */
    public function getRekapAbsensiByJadwalAndMahasiswa($jadwalId, $mahasiswaId)
    {
        $db = \Config\Database::connect();

        // Ambil semua pertemuan dalam jadwal
        $pertemuanModel = new \App\Models\PertemuanModel();
        $pertemuan = $pertemuanModel->where('jadwal_id', $jadwalId)->findAll();

        // Persiapkan data rekap
        $hadir = 0;
        $tidakHadir = 0;
        $izin = 0;
        $sakit = 0;
        $total = count($pertemuan);

        // Ambil data absensi untuk setiap pertemuan
        foreach ($pertemuan as $p) {
            $absensi = $this->where('pertemuan_id', $p['pertemuan_id'])
                ->where('mahasiswa_id', $mahasiswaId)
                ->first();

            if ($absensi) {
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
            } else {
                // Jika belum ada data absensi, dianggap tidak hadir
                $tidakHadir++;
            }
        }

        return [
            'hadir' => $hadir,
            'tidak_hadir' => $tidakHadir,
            'izin' => $izin,
            'sakit' => $sakit,
            'total' => $total,
            'persentase_kehadiran' => $total > 0 ? ($hadir / $total) * 100 : 0
        ];
    }

    /**
     * Mengisi absensi mahasiswa
     * 
     * @param int $pertemuanId ID pertemuan
     * @param int $mahasiswaId ID mahasiswa
     * @param string $status Status absensi (hadir, tidak_hadir, izin, sakit)
     * @param string $keterangan Keterangan tambahan
     * @return bool True jika berhasil, false jika gagal
     */
    public function isiAbsensi($pertemuanId, $mahasiswaId, $status, $keterangan = '')
    {
        // Cek apakah pertemuan valid dan masih aktif
        $pertemuanModel = new \App\Models\PertemuanModel();
        $pertemuan = $pertemuanModel->find($pertemuanId);

        if (!$pertemuan) {
            return false;
        }

        // Cek apakah absensi sudah ada
        $existingAbsensi = $this->getAbsensiByPertemuanAndMahasiswa($pertemuanId, $mahasiswaId);

        if ($existingAbsensi) {
            // Update absensi yang sudah ada
            return $this->update($existingAbsensi['absensi_id'], [
                'status' => $status,
                'keterangan' => $keterangan
            ]);
        } else {
            // Insert absensi baru
            return $this->insert([
                'pertemuan_id' => $pertemuanId,
                'jadwal_id' => $pertemuan['jadwal_id'],
                'mahasiswa_id' => $mahasiswaId,
                'tanggal' => $pertemuan['tanggal'],
                'status' => $status,
                'keterangan' => $keterangan
            ]);
        }
    }

    /**
     * Batch insert/update absensi untuk satu pertemuan
     * 
     * @param array $data Array of data absensi
     * @param int $pertemuanId ID pertemuan
     * @return bool True jika berhasil, false jika gagal
     */
    public function batchSaveAbsensi($data, $pertemuanId)
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Ambil data pertemuan
            $pertemuanModel = new \App\Models\PertemuanModel();
            $pertemuan = $pertemuanModel->find($pertemuanId);

            if (!$pertemuan) {
                $db->transRollback();
                return false;
            }

            foreach ($data as $item) {
                // Cek apakah absensi sudah ada
                $existingAbsensi = $this->getAbsensiByPertemuanAndMahasiswa($pertemuanId, $item['mahasiswa_id']);

                if ($existingAbsensi) {
                    // Update absensi yang sudah ada
                    $this->update($existingAbsensi['absensi_id'], [
                        'status' => $item['status'],
                        'keterangan' => $item['keterangan'] ?? ''
                    ]);
                } else {
                    // Insert absensi baru
                    $this->insert([
                        'pertemuan_id' => $pertemuanId,
                        'jadwal_id' => $pertemuan['jadwal_id'],
                        'mahasiswa_id' => $item['mahasiswa_id'],
                        'tanggal' => $pertemuan['tanggal'],
                        'status' => $item['status'],
                        'keterangan' => $item['keterangan'] ?? ''
                    ]);
                }
            }

            $db->transCommit();
            return true;
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Error saat batch save absensi: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Mendapatkan status absensi mahasiswa pada hari ini
     *
     * @param int $mahasiswaId ID mahasiswa
     * @return array Data absensi hari ini dengan informasi pertemuan dan mata pelajaran
     */
    public function getAbsensiHariIniByMahasiswa($mahasiswaId)
    {
        $today = date('Y-m-d');

        // Mendapatkan semua pertemuan hari ini untuk kelas yang diikuti mahasiswa
        $pertemuanModel = new \App\Models\PertemuanModel();
        $pertemuanHariIni = $pertemuanModel->getPertemuanHariIniByMahasiswa($mahasiswaId);

        $result = [];

        foreach ($pertemuanHariIni as $pertemuan) {
            // Cek status absensi mahasiswa untuk pertemuan ini
            $absensi = $this->where('pertemuan_id', $pertemuan['pertemuan_id'])
                ->where('mahasiswa_id', $mahasiswaId)
                ->first();

            // Format nama dosen
            $namaDosen = $pertemuan['gelar_depan'] ? $pertemuan['gelar_depan'] . ' ' : '';
            $namaDosen .= $pertemuan['nama_dosen'];
            $namaDosen .= $pertemuan['gelar_belakang'] ? ', ' . $pertemuan['gelar_belakang'] : '';

            // Data pertemuan dan status absensi
            $absensiData = [
                'pertemuan_id' => $pertemuan['pertemuan_id'],
                'jadwal_id' => $pertemuan['jadwal_id'],
                'mapel' => [
                    'nama' => $pertemuan['nama_mapel'],
                    'kode' => $pertemuan['kode_mapel']
                ],
                'jam' => $pertemuan['jam_mulai'] . ' - ' . $pertemuan['jam_selesai'],
                'ruangan' => $pertemuan['nama_ruangan'],
                'dosen' => $namaDosen,
                'pertemuan_ke' => $pertemuan['pertemuan_ke'],
                'status_absensi' => $pertemuan['status_absensi'],
                'waktu_mulai_absen' => $pertemuan['waktu_mulai_absen'],
                'waktu_selesai_absen' => $pertemuan['waktu_selesai_absen']
            ];

            // Tambahkan info absensi jika sudah melakukan absensi
            if ($absensi) {
                $absensiData['absensi_id'] = $absensi['absensi_id'];
                $absensiData['status'] = $absensi['status'];
                $absensiData['waktu_absen'] = date('H:i', strtotime($absensi['created_at']));
            } else {
                $absensiData['status'] = null;
                $absensiData['waktu_absen'] = null;
            }

            $result[] = $absensiData;
        }

        return $result;
    }

    /**
     * Mendapatkan riwayat absensi untuk mahasiswa
     *
     * @param int $mahasiswaId ID mahasiswa
     * @param int $limit Batas jumlah data
     * @param int $offset Offset data
     * @param array $filters Filter tambahan (misal: mapel_id, status, dll)
     * @return array Data riwayat absensi
     */
    public function getAbsensiRiwayatMahasiswa($mahasiswaId, $limit = 10, $offset = 0, $filters = [])
    {
        $builder = $this->builder();
        $builder->select('absensi.*, pertemuan.pertemuan_ke, pertemuan.tanggal, 
                         jadwal.jam_mulai, jadwal.jam_selesai, 
                         mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel, 
                         ruangan.nama_ruangan,
                         dosen.nama_lengkap as nama_dosen, dosen.gelar_depan, dosen.gelar_belakang')
            ->join('pertemuan', 'pertemuan.pertemuan_id = absensi.pertemuan_id')
            ->join('jadwal', 'jadwal.jadwal_id = absensi.jadwal_id')
            ->join('mata_pelajaran', 'mata_pelajaran.mapel_id = jadwal.mapel_id')
            ->join('ruangan', 'ruangan.ruangan_id = jadwal.ruangan_id')
            ->join('dosen', 'dosen.dosen_id = jadwal.dosen_id')
            ->where('absensi.mahasiswa_id', $mahasiswaId);

        // Tambahkan filter jika ada
        if (!empty($filters)) {
            foreach ($filters as $key => $value) {
                if ($key === 'mapel_id' && !empty($value)) {
                    $builder->where('jadwal.mapel_id', $value);
                } elseif ($key === 'status' && !empty($value)) {
                    $builder->where('absensi.status', $value);
                } elseif ($key === 'dari_tanggal' && !empty($value)) {
                    $builder->where('pertemuan.tanggal >=', $value);
                } elseif ($key === 'sampai_tanggal' && !empty($value)) {
                    $builder->where('pertemuan.tanggal <=', $value);
                }
            }
        }

        $builder->orderBy('pertemuan.tanggal', 'DESC')
            ->orderBy('jadwal.jam_mulai', 'ASC');

        $result = [
            'absensi' => $builder->limit($limit, $offset)->get()->getResultArray(),
            'total' => $builder->countAllResults(false)
        ];

        // Format data untuk tampilan
        foreach ($result['absensi'] as &$item) {
            // Format nama dosen
            $namaDosen = $item['gelar_depan'] ? $item['gelar_depan'] . ' ' : '';
            $namaDosen .= $item['nama_dosen'];
            $namaDosen .= $item['gelar_belakang'] ? ', ' . $item['gelar_belakang'] : '';

            $item['dosen'] = $namaDosen;
            $item['jam'] = $item['jam_mulai'] . ' - ' . $item['jam_selesai'];
            $item['tanggal_formatted'] = date('d M Y', strtotime($item['tanggal']));
            $item['waktu_absen'] = $item['created_at'] ? date('H:i', strtotime($item['created_at'])) : '-';
        }

        return $result;
    }

    /**
     * Mengecek apakah mahasiswa dapat melakukan absensi pada pertemuan tertentu
     *
     * @param int $pertemuanId ID pertemuan
     * @param int $mahasiswaId ID mahasiswa
     * @return bool|array false jika tidak bisa absen, atau array data pertemuan jika bisa
     */
    public function cekBisaAbsensi($pertemuanId, $mahasiswaId)
    {
        $pertemuanModel = new \App\Models\PertemuanModel();
        $pertemuan = $pertemuanModel->getPertemuanById($pertemuanId);

        log_message('error', "Pertemuan: " . json_encode($pertemuan));

        if (!$pertemuan) {
            return false;
        }

        // Cek apakah status absensi aktif
        if ($pertemuan['status_absensi'] !== 'active') {
            return false;
        }

        // Dapatkan kelas_id dari JadwalModel karena tidak tersedia di hasil getPertemuanById
        $jadwalModel = new \App\Models\JadwalModel();
        $jadwal = $jadwalModel->find($pertemuan['jadwal_id']);

        if (!$jadwal) {
            return false;
        }

        $kelas_id = $jadwal['kelas_id'];

        // Cek apakah mahasiswa terdaftar di kelas ini
        $mahasiswaKelasModel = new \App\Models\MahasiswaKelasModel();
        $kelasCheck = $mahasiswaKelasModel->where('mahasiswa_id', $mahasiswaId)
            ->where('kelas_id', $kelas_id)
            ->countAllResults();

        if ($kelasCheck == 0) {
            return false;
        }

        // Cek apakah sudah pernah absen
        $existingAbsensi = $this->getAbsensiByPertemuanAndMahasiswa($pertemuanId, $mahasiswaId);
        if ($existingAbsensi) {
            // Jika sudah absen, tidak bisa absen lagi
            return false;
        }

        return $pertemuan;
    }

    /**
     * Mendapatkan statistik kehadiran untuk mahasiswa
     * 
     * @param int $mahasiswaId ID mahasiswa
     * @return array Data statistik (hadir, tidak_hadir, izin, sakit, total, persentase_kehadiran)
     */
    public function getStatistikKehadiranMahasiswa($mahasiswaId)
    {
        $db = \Config\Database::connect();

        // Hitung total pertemuan yang seharusnya dihadiri mahasiswa
        $totalPertemuanQuery = $db->table('pertemuan')
            ->select('COUNT(DISTINCT pertemuan.pertemuan_id) as total')
            ->join('jadwal', 'jadwal.jadwal_id = pertemuan.jadwal_id')
            ->join('kelas', 'kelas.kelas_id = jadwal.kelas_id')
            ->join('mahasiswa_kelas', 'mahasiswa_kelas.kelas_id = kelas.kelas_id')
            ->where('mahasiswa_kelas.mahasiswa_id', $mahasiswaId)
            ->where('pertemuan.tanggal <=', date('Y-m-d')) // Hanya pertemuan yang sudah lewat
            ->get()->getRowArray();

        $totalPertemuan = $totalPertemuanQuery['total'] ?? 0;

        // Jika tidak ada pertemuan, return data kosong
        if ($totalPertemuan == 0) {
            return [
                'hadir' => 0,
                'tidak_hadir' => 0,
                'izin' => 0,
                'sakit' => 0,
                'total' => 0,
                'persentase_kehadiran' => 0
            ];
        }

        // Hitung jumlah kehadiran berdasarkan status
        $statistikQuery = $db->table('absensi')
            ->select('status, COUNT(*) as total')
            ->where('mahasiswa_id', $mahasiswaId)
            ->groupBy('status')
            ->get()->getResultArray();

        // Inisialisasi data statistik
        $statistik = [
            'hadir' => 0,
            'tidak_hadir' => 0,
            'izin' => 0,
            'sakit' => 0,
            'total' => $totalPertemuan
        ];

        // Isi data statistik berdasarkan hasil query
        foreach ($statistikQuery as $stat) {
            if (isset($statistik[$stat['status']])) {
                $statistik[$stat['status']] = (int)$stat['total'];
            }
        }

        // Hitung persentase kehadiran (hadir + izin + sakit)
        $kehadiran = $statistik['hadir'] + $statistik['izin'] + $statistik['sakit'];
        $tidakHadir = $statistik['tidak_hadir'];
        $tercatat = $kehadiran + $tidakHadir;

        // Pertemuan yang tidak tercatat dianggap tidak hadir
        $belumTercatat = $totalPertemuan - $tercatat;
        $statistik['tidak_hadir'] += $belumTercatat;

        // Hitung persentase
        $statistik['persentase_kehadiran'] = $totalPertemuan > 0
            ? round(($kehadiran / $totalPertemuan) * 100)
            : 0;

        return $statistik;
    }
}
