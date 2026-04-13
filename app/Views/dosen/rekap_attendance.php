<?= $this->extend('dosen_class_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Rekap Absensi</h2>

    <!-- Breadcrumb -->
    <nav class="mb-6 text-sm">
        <ol class="flex items-center space-x-2">
            <li><a href="<?= base_url('dosen/list-kelas') ?>" class="text-blue-500 hover:underline">Daftar Kelas</a></li>
            <li><span class="text-gray-500 mx-1">/</span></li>
            <li><a href="<?= base_url('dosen/list-kelas/' . $kelas_id) ?>" class="text-blue-500 hover:underline">Detail Kelas</a></li>
            <li><span class="text-gray-500 mx-1">/</span></li>
            <li><a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/absensi') ?>" class="text-blue-500 hover:underline">Absensi</a></li>
            <li><span class="text-gray-500 mx-1">/</span></li>
            <li class="text-gray-700">Rekap</li>
        </ol>
    </nav>

    <!-- Info Mata Kuliah -->
    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 mb-6">
        <h3 class="text-lg font-semibold"><?= isset($jadwal['nama_mapel']) ? $jadwal['nama_mapel'] : 'Mata Kuliah' ?></h3>
        <p class="text-sm text-gray-600">Kelas: <?= isset($jadwal['nama_kelas']) ? $jadwal['nama_kelas'] : '-' ?></p>
        <p class="text-sm text-gray-600">Jadwal: <?= isset($jadwal['hari']) ? $jadwal['hari'] : '-' ?>, <?= isset($jadwal['jam_mulai']) ? $jadwal['jam_mulai'] : '-' ?> - <?= isset($jadwal['jam_selesai']) ? $jadwal['jam_selesai'] : '-' ?></p>
    </div>

    <!-- Daftar Pertemuan -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold mb-2">Daftar Pertemuan</h3>
        <div class="flex flex-wrap gap-2 mb-4">
            <?php if (isset($pertemuan) && !empty($pertemuan)): ?>
                <?php foreach ($pertemuan as $p): ?>
                    <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/absensi/' . $p['pertemuan_id']) ?>"
                        class="px-2 py-1 text-xs rounded-full 
                   <?= $p['status_absensi'] == 'active' ? 'bg-green-100 text-green-800' : ($p['status_absensi'] == 'closed' ? 'bg-gray-100 text-gray-800' : 'bg-blue-100 text-blue-800') ?>">
                        Pertemuan <?= $p['pertemuan_ke'] ?> (<?= date('d/m/Y', strtotime($p['tanggal'])) ?>)
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-gray-500">Belum ada pertemuan</p>
            <?php endif; ?>
        </div>
    </div>

    <?php if (isset($rekapAbsensi) && !empty($rekapAbsensi)): ?>
        <!-- Rekap Absensi -->
        <div class="bg-white rounded-lg border mb-6">
            <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
                <h3 class="font-semibold">Rekap Kehadiran Mahasiswa</h3>
                <div class="flex items-center">
                    <input type="text" id="search-mahasiswa" placeholder="Cari mahasiswa..." class="rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 text-sm mr-2">
                    <button class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1 rounded text-sm">Cari</button>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIM</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hadir</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tidak Hadir</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Izin</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sakit</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Persentase</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php
                        $counter = 1;
                        foreach ($rekapAbsensi as $id => $data):
                            $mhs = $data['mahasiswa'];
                            $rekap = $data['rekap'];
                        ?>
                            <tr class="mahasiswa-row">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $counter++ ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><?= $mhs['nim'] ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $mhs['nama_lengkap'] ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600 font-medium"><?= $rekap['hadir'] ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600 font-medium"><?= $rekap['tidak_hadir'] ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-yellow-600 font-medium"><?= $rekap['izin'] ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600 font-medium"><?= $rekap['sakit'] ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-full bg-gray-200 rounded-full h-2.5 mr-2">
                                            <div class="bg-green-600 h-2.5 rounded-full" style="width: <?= $rekap['persentase_kehadiran'] ?>%"></div>
                                        </div>
                                        <span class="text-sm font-medium"><?= number_format($rekap['persentase_kehadiran'], 1) ?>%</span>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="p-3 bg-gray-50 flex items-center justify-between">
                <div class="text-sm text-gray-500">Menampilkan <?= count($rekapAbsensi) ?> mahasiswa</div>
                <div>
                    <a href="#" class="bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded text-sm">Unduh Excel</a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-lg border p-8 text-center">
            <div class="text-gray-500 mb-4">Belum ada data absensi yang tersedia</div>
            <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/absensi') ?>" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded text-sm">Kembali ke Absensi</a>
        </div>
    <?php endif; ?>

    <?php if (isset($pertemuan) && !empty($pertemuan)): ?>
        <!-- Grafik Kehadiran -->
        <div class="bg-white rounded-lg border p-6 mb-6">
            <h3 class="text-lg font-semibold mb-4">Statistik Kehadiran</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <?php
                $totalHadir = 0;
                $totalTidakHadir = 0;
                $totalIzin = 0;
                $totalSakit = 0;

                foreach ($rekapAbsensi as $data) {
                    $totalHadir += $data['rekap']['hadir'];
                    $totalTidakHadir += $data['rekap']['tidak_hadir'];
                    $totalIzin += $data['rekap']['izin'];
                    $totalSakit += $data['rekap']['sakit'];
                }

                $totalSemua = $totalHadir + $totalTidakHadir + $totalIzin + $totalSakit;
                $persentaseHadir = $totalSemua > 0 ? ($totalHadir / $totalSemua) * 100 : 0;
                ?>

                <div class="bg-green-50 p-4 rounded-lg border border-green-200 text-center">
                    <div class="text-3xl font-bold text-green-600"><?= $totalHadir ?></div>
                    <div class="text-sm text-gray-600">Total Hadir</div>
                </div>
                <div class="bg-red-50 p-4 rounded-lg border border-red-200 text-center">
                    <div class="text-3xl font-bold text-red-600"><?= $totalTidakHadir ?></div>
                    <div class="text-sm text-gray-600">Total Tidak Hadir</div>
                </div>
                <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200 text-center">
                    <div class="text-3xl font-bold text-yellow-600"><?= $totalIzin ?></div>
                    <div class="text-sm text-gray-600">Total Izin</div>
                </div>
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 text-center">
                    <div class="text-3xl font-bold text-blue-600"><?= $totalSakit ?></div>
                    <div class="text-sm text-gray-600">Total Sakit</div>
                </div>
            </div>

            <div class="flex justify-between items-center">
                <div class="flex-1 mr-4">
                    <h4 class="font-semibold text-sm mb-2">Total Kehadiran</h4>
                    <div class="bg-gray-200 rounded-full h-4">
                        <div class="bg-green-600 h-4 rounded-full" style="width: <?= $persentaseHadir ?>%"></div>
                    </div>
                </div>
                <div class="w-auto whitespace-nowrap font-bold"><?= number_format($persentaseHadir, 1) ?>%</div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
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
    });
</script>
<?= $this->endSection() ?>