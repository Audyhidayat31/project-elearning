<?= $this->extend('dosen_class_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Kelola Absensi</h2>

    <!-- Link ke Rekap Absensi -->
    <div class="mb-6 flex justify-between items-center">
        <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/absensi/rekap') ?>" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded inline-flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm2 10a1 1 0 10-2 0v3a1 1 0 102 0v-3zm4-1a1 1 0 011 1v3a1 1 0 11-2 0v-3a1 1 0 011-1zm-8-6a1 1 0 00-1 1v.01a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
            </svg>
            Lihat Rekap Absensi
        </a>

        <div class="flex space-x-2">
            <?php if (!isset($pertemuan_id)): ?>
                <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/absensi/create') ?>" class="bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded text-sm mr-2">+ Buat Pertemuan</a>
            <?php endif; ?>
            <?php if (isset($pertemuan_id)): ?>
                <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/absensi/' . $pertemuan_id . '/edit') ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded text-sm mr-2">Edit Absensi</a>
            <?php endif; ?>
            <!--   </?php if (isset($activePertemuan) && $activePertemuan): ?>
                <button id="btn-close-attendance" data-pertemuan-id="</?= $activePertemuan['pertemuan_id'] ?>" data-kelas-id="</?= $kelas_id ?>" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded text-sm">Tutup Absensi</button>
            </?php endif; ?>-->
        </div>
    </div>

    <!-- Status Absensi -->
    <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200 mb-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold"><?= $jadwal['nama_mapel'] ?? 'Mata Pelajaran' ?> (<?= $jadwal['nama_kelas'] ?? 'Kelas' ?>)</h3>
                <?php if (isset($activePertemuan) && $activePertemuan): ?>
                    <p class="text-sm text-gray-600">Pertemuan ke-<?= $activePertemuan['pertemuan_ke'] ?> dari 16 • <?= date('d M Y', strtotime($activePertemuan['tanggal'])) ?></p>
                <?php else: ?>
                    <p class="text-sm text-gray-600">Tidak ada pertemuan aktif</p>
                <?php endif; ?>
            </div>
            <div class="mt-3 md:mt-0 flex items-center">
                <?php if (isset($activePertemuan) && $activePertemuan && $activePertemuan['status_absensi'] == 'active'): ?>
                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full mr-3">Absensi Aktif</span>
                <?php elseif (isset($activePertemuan) && $activePertemuan && $activePertemuan['status_absensi'] == 'inactive'): ?>
                    <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full mr-3">Belum Aktif</span>
                <?php elseif (isset($activePertemuan) && $activePertemuan && $activePertemuan['status_absensi'] == 'closed'): ?>
                    <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full mr-3">Sudah Ditutup</span>
                <?php else: ?>
                    <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full mr-3">Tidak Ada Pertemuan</span>
                <?php endif; ?>
            </div>
        </div>
        <?php if (isset($activePertemuan) && $activePertemuan): ?>
            <div class="mt-4 flex flex-wrap">
                <?php if ($activePertemuan['waktu_mulai_absen'] && $activePertemuan['waktu_selesai_absen']): ?>
                    <div class="w-1/2 md:w-1/4 mb-2">
                        <span class="text-sm text-gray-500">Durasi:</span>
                        <span class="font-semibold ml-1">
                            <?php
                            $start = new DateTime($activePertemuan['waktu_mulai_absen']);
                            $end = new DateTime($activePertemuan['waktu_selesai_absen']);
                            $diff = $start->diff($end);
                            echo $diff->format('%H:%I');
                            ?>
                        </span>
                    </div>
                <?php endif; ?>
                <?php if ($activePertemuan['waktu_mulai_absen']): ?>
                    <div class="w-1/2 md:w-1/4 mb-2">
                        <span class="text-sm text-gray-500">Mulai:</span>
                        <span class="font-semibold ml-1"><?= date('H:i', strtotime($activePertemuan['waktu_mulai_absen'])) ?></span>
                    </div>
                <?php endif; ?>
                <?php if ($activePertemuan['waktu_selesai_absen']): ?>
                    <div class="w-1/2 md:w-1/4 mb-2">
                        <span class="text-sm text-gray-500">Berakhir:</span>
                        <span class="font-semibold ml-1"><?= date('H:i', strtotime($activePertemuan['waktu_selesai_absen'])) ?></span>
                    </div>
                <?php endif; ?>
                <div class="w-1/2 md:w-1/4 mb-2">
                    <span class="text-sm text-gray-500">Kode:</span>
                    <span class="font-semibold ml-1"><?= $jadwal['kode_mapel'] ?>-<?= $activePertemuan['pertemuan_ke'] ?></span>
                </div>
            </div>
        <?php endif; ?>

        <?php if (isset($pertemuan) && $pertemuan && !isset($activePertemuan)): ?>
            <div class="mt-4">
                <div class="text-sm text-gray-700 mb-2">Daftar Pertemuan:</div>
                <div class="flex flex-wrap gap-2">
                    <?php foreach ($pertemuan as $p): ?>
                        <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/absensi/' . $p['pertemuan_id']) ?>"
                            class="px-2 py-1 text-xs rounded-full 
                   <?= $p['status_absensi'] == 'active' ? 'bg-green-100 text-green-800' : ($p['status_absensi'] == 'closed' ? 'bg-gray-100 text-gray-800' : 'bg-blue-100 text-blue-800') ?>">
                            Pertemuan <?= $p['pertemuan_ke'] ?>
                            <?php if ($p['status_absensi'] == 'active'): ?>
                                <span class="ml-1">(Aktif)</span>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (isset($pertemuan) && empty($pertemuan)): ?>
            <div class="mt-4 text-center py-8">
                <div class="text-gray-500">Belum ada pertemuan yang dibuat</div>
                <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/absensi/create') ?>" class="mt-3 inline-block bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded text-sm">
                    + Buat Pertemuan Baru
                </a>
            </div>
        <?php endif; ?>

        <?php if (isset($activePertemuan) && $activePertemuan && $activePertemuan['status_absensi'] == 'inactive'): ?>
            <div class="mt-4 text-center">
                <button id="btn-open-attendance" data-pertemuan-id="<?= $activePertemuan['pertemuan_id'] ?>" data-kelas-id="<?= $kelas_id ?>" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded text-sm">
                    Buka Absensi Sekarang
                </button>
            </div>
        <?php endif; ?>

        <?php if (isset($activePertemuan) && $activePertemuan && $activePertemuan['status_absensi'] == 'active'): ?>
            <div class="mt-4 text-center">
                <button id="btn-close-attendance" data-pertemuan-id="<?= $activePertemuan['pertemuan_id'] ?>" data-kelas-id="<?= $kelas_id ?>" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded text-sm">
                    Tutup Absensi Sekarang
                </button>
            </div>
        <?php endif; ?>
    </div>

    <!-- Statistik Kehadiran -->
    <?php if (isset($activePertemuan) && $activePertemuan): ?>
        <div class="mb-6 grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-green-50 p-4 rounded-lg border border-green-200 text-center">
                <div class="text-3xl font-bold text-green-600"><?= $absensiStats['hadir'] ?></div>
                <div class="text-sm text-gray-600">Hadir</div>
            </div>
            <div class="bg-red-50 p-4 rounded-lg border border-red-200 text-center">
                <div class="text-3xl font-bold text-red-600"><?= $absensiStats['tidak_hadir'] ?></div>
                <div class="text-sm text-gray-600">Tidak Hadir</div>
            </div>
            <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200 text-center">
                <div class="text-3xl font-bold text-yellow-600"><?= $absensiStats['izin'] ?></div>
                <div class="text-sm text-gray-600">Izin</div>
            </div>
            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 text-center">
                <div class="text-3xl font-bold text-blue-600"><?= $absensiStats['sakit'] ?></div>
                <div class="text-sm text-gray-600">Sakit</div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Daftar Mahasiswa -->
    <?php if (isset($mahasiswa) && !empty($mahasiswa)): ?>
        <div class="bg-white rounded-lg border mb-6">
            <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
                <h3 class="font-semibold">Daftar Mahasiswa</h3>
                <div class="flex items-center">
                    <input type="text" id="search-mahasiswa" placeholder="Cari mahasiswa..." class="rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 text-sm mr-2">
                    <button class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1 rounded text-sm">Cari</button>
                </div>
            </div>

            <?php if (isset($activePertemuan) && $activePertemuan && $activePertemuan['status_absensi'] == 'active'): ?>
                <form id="form-absensi" action="<?= base_url('dosen/list-kelas/' . $kelas_id . '/absensi/save/' . $activePertemuan['pertemuan_id']) ?>" method="post">
                <?php endif; ?>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIM</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
                                <?php if (isset($activePertemuan) && $activePertemuan && $activePertemuan['status_absensi'] == 'active'): ?>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php
                            $counter = 1;
                            foreach ($mahasiswa as $mhs):
                            ?>
                                <tr class="mahasiswa-row">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $counter++ ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><?= $mhs['nim'] ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $mhs['nama_lengkap'] ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if (isset($activePertemuan) && $activePertemuan && $activePertemuan['status_absensi'] == 'active'): ?>
                                            <select name="attendance[<?= $mhs['mahasiswa_id'] ?>]" class="rounded-md border-gray-300 text-sm">
                                                <option value="hadir" <?= (isset($mhs['status']) && $mhs['status'] == 'hadir') ? 'selected' : '' ?>>Hadir</option>
                                                <option value="tidak_hadir" <?= (isset($mhs['status']) && $mhs['status'] == 'tidak_hadir') ? 'selected' : '' ?>>Tidak Hadir</option>
                                                <option value="izin" <?= (isset($mhs['status']) && $mhs['status'] == 'izin') ? 'selected' : '' ?>>Izin</option>
                                                <option value="sakit" <?= (isset($mhs['status']) && $mhs['status'] == 'sakit') ? 'selected' : '' ?>>Sakit</option>
                                            </select>
                                        <?php else: ?>
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                <?= !isset($mhs['status']) || $mhs['status'] == 'tidak_hadir' ? 'bg-red-100 text-red-800' : ($mhs['status'] == 'hadir' ? 'bg-green-100 text-green-800' : ($mhs['status'] == 'izin' ? 'bg-yellow-100 text-yellow-800' :
                                                'bg-blue-100 text-blue-800')) ?>">
                                                <?= isset($mhs['status']) ? ucfirst(str_replace('_', ' ', $mhs['status'])) : 'Tidak Hadir' ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php
                                        if (isset($mhs['created_at']) && $mhs['status'] === 'hadir') {
                                            echo date('H:i', strtotime($mhs['created_at']));
                                        } else {
                                            echo '-';
                                        }
                                        ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php if (isset($activePertemuan) && $activePertemuan && $activePertemuan['status_absensi'] == 'active'): ?>
                                            <input type="text" name="keterangan_<?= $mhs['mahasiswa_id'] ?>" class="rounded-md border-gray-300 text-sm w-full" value="<?= $mhs['keterangan'] ?? '' ?>">
                                        <?php else: ?>
                                            <?= $mhs['keterangan'] ?? '-' ?>
                                        <?php endif; ?>
                                    </td>
                                    <?php if (isset($activePertemuan) && $activePertemuan && $activePertemuan['status_absensi'] == 'active'): ?>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <button type="button" class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded text-xs save-row" data-mahasiswa-id="<?= $mhs['mahasiswa_id'] ?>">Simpan</button>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (isset($activePertemuan) && $activePertemuan && $activePertemuan['status_absensi'] == 'active'): ?>
                    <div class="p-4 bg-gray-50 flex justify-end">
                        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Simpan Semua Absensi</button>
                    </div>
                </form>
            <?php endif; ?>

            <div class="p-3 bg-gray-50 flex items-center justify-between">
                <div class="text-sm text-gray-500">Menampilkan <?= count($mahasiswa) ?> mahasiswa</div>
                <div class="flex space-x-1">
                    <!-- Pagination bisa ditambahkan di sini jika perlu -->
                </div>
            </div>
        </div>

    <?php endif; ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle open attendance
        const openAttendanceBtn = document.getElementById('btn-open-attendance');
        if (openAttendanceBtn) {
            openAttendanceBtn.addEventListener('click', function() {
                const pertemuanId = this.getAttribute('data-pertemuan-id');
                const kelasId = this.getAttribute('data-kelas-id');

                fetch(`<?= base_url('dosen/list-kelas/') ?>${kelasId}/absensi/open/${pertemuanId}`, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            if (data.redirect) {
                                window.location.href = data.redirect;
                            }
                        } else {
                            alert(data.message || 'Terjadi kesalahan');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan');
                    });
            });
        }

        // Handle close attendance
        const closeAttendanceBtn = document.getElementById('btn-close-attendance');
        if (closeAttendanceBtn) {
            closeAttendanceBtn.addEventListener('click', function() {
                if (confirm('Apakah Anda yakin ingin menutup absensi? Mahasiswa yang belum absen akan dianggap tidak hadir.')) {
                    const pertemuanId = this.getAttribute('data-pertemuan-id');
                    const kelasId = this.getAttribute('data-kelas-id');

                    fetch(`<?= base_url('dosen/list-kelas/') ?>${kelasId}/absensi/close/${pertemuanId}`, {
                            method: 'POST',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert(data.message);
                                if (data.redirect) {
                                    window.location.href = data.redirect;
                                }
                            } else {
                                alert(data.message || 'Terjadi kesalahan');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Terjadi kesalahan');
                        });
                }
            });
        }

        // Handle search mahasiswa
        const searchInput = document.getElementById('search-mahasiswa');
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = document.querySelectorAll('.mahasiswa-row');

                rows.forEach(row => {
                    const nim = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                    const name = row.querySelector('td:nth-child(3)').textContent.toLowerCase();

                    if (nim.includes(searchTerm) || name.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }

        // Handle save individual row
        const saveRowButtons = document.querySelectorAll('.save-row');
        if (saveRowButtons.length) {
            saveRowButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const mahasiswaId = this.getAttribute('data-mahasiswa-id');
                    const row = this.closest('tr');
                    const statusSelect = row.querySelector(`select[name="attendance[${mahasiswaId}]"]`);
                    const keteranganInput = row.querySelector(`input[name="keterangan_${mahasiswaId}"]`);

                    if (!statusSelect || !keteranganInput) return;

                    const pertemuanId = document.getElementById('btn-close-attendance')?.getAttribute('data-pertemuan-id');
                    const kelasId = document.getElementById('btn-close-attendance')?.getAttribute('data-kelas-id');

                    if (!pertemuanId || !kelasId) return;

                    const formData = new FormData();
                    formData.append(`attendance[${mahasiswaId}]`, statusSelect.value);
                    formData.append(`keterangan_${mahasiswaId}`, keteranganInput.value);

                    fetch(`<?= base_url('dosen/list-kelas/') ?>${kelasId}/absensi/save/${pertemuanId}`, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert('Data absensi mahasiswa berhasil disimpan');
                                if (data.redirect) {
                                    window.location.href = data.redirect;
                                }
                            } else {
                                alert(data.message || 'Terjadi kesalahan');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Terjadi kesalahan');
                        });
                });
            });
        }

        // Handle form submit untuk "Simpan Semua Absensi"
        const absensiForm = document.getElementById('form-absensi');
        if (absensiForm) {
            absensiForm.addEventListener('submit', function(e) {
                e.preventDefault(); // Mencegah submit form biasa

                const formData = new FormData(this);
                const action = this.getAttribute('action');

                fetch(action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message || 'Data absensi berhasil disimpan');
                            if (data.redirect) {
                                window.location.href = data.redirect;
                            }
                        } else {
                            alert(data.message || 'Terjadi kesalahan');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat menyimpan data absensi');
                    });
            });
        }
    });
</script>
<?= $this->endSection() ?>