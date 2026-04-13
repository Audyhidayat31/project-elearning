<?= $this->extend('mahasiswa_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Riwayat Absensi</h2>

    <!-- Statistik Kehadiran -->
    <div class="mb-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-indigo-50 p-4 rounded-lg border border-indigo-200 text-center">
            <div class="text-3xl font-bold text-indigo-700"><?= $persentaseKehadiran ?>%</div>
            <div class="text-sm text-gray-600">Persentase Kehadiran</div>
        </div>
        <div class="bg-green-50 p-4 rounded-lg border border-green-200 text-center">
            <div class="text-3xl font-bold text-green-700"><?= $statistik['hadir'] ?></div>
            <div class="text-sm text-gray-600">Hadir</div>
        </div>
        <div class="bg-red-50 p-4 rounded-lg border border-red-200 text-center">
            <div class="text-3xl font-bold text-red-700"><?= $statistik['tidak_hadir'] ?></div>
            <div class="text-sm text-gray-600">Tidak Hadir</div>
        </div>
        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 text-center">
            <div class="text-3xl font-bold text-blue-700"><?= $statistik['izin'] ?></div>
            <div class="text-sm text-gray-600">Izin</div>
        </div>
        <div class="bg-orange-50 p-4 rounded-lg border border-orange-200 text-center">
            <div class="text-3xl font-bold text-orange-700"><?= $statistik['sakit'] ?></div>
            <div class="text-sm text-gray-600">Sakit</div>
        </div>
    </div>

    <!-- Filter Absensi -->
    <div class="mb-6 p-4 border border-gray-200 rounded-lg">
        <h3 class="font-medium mb-3">Filter Absensi</h3>
        <form action="<?= current_url() ?>" method="get" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm text-gray-600 mb-1">Mata Kuliah</label>
                <select name="mapel" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-600">
                    <option value="">Semua Mata Kuliah</option>
                    <?php foreach ($mataPelajaran as $mapel): ?>
                        <option value="<?= $mapel['id'] ?>" <?= ($filters['mapel_id'] ?? '') == $mapel['id'] ? 'selected' : '' ?>>
                            <?= esc($mapel['nama']) ?> (<?= esc($mapel['kode']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1">Status Kehadiran</label>
                <select name="status" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-600">
                    <option value="">Semua Status</option>
                    <option value="hadir" <?= ($filters['status'] ?? '') == 'hadir' ? 'selected' : '' ?>>Hadir</option>
                    <option value="tidak_hadir" <?= ($filters['status'] ?? '') == 'tidak_hadir' ? 'selected' : '' ?>>Tidak Hadir</option>
                    <option value="izin" <?= ($filters['status'] ?? '') == 'izin' ? 'selected' : '' ?>>Izin</option>
                    <option value="sakit" <?= ($filters['status'] ?? '') == 'sakit' ? 'selected' : '' ?>>Sakit</option>
                </select>
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1">Dari Tanggal</label>
                <input type="date" name="dari_tanggal" value="<?= $filters['dari_tanggal'] ?? '' ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-600">
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1">Sampai Tanggal</label>
                <input type="date" name="sampai_tanggal" value="<?= $filters['sampai_tanggal'] ?? '' ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-600">
            </div>
            <div class="md:col-span-2 lg:col-span-4 flex justify-end">
                <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 transition">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Daftar Absensi -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="py-3 px-4 text-left">Tanggal</th>
                    <th class="py-3 px-4 text-left">Mata Kuliah</th>
                    <th class="py-3 px-4 text-left">Pertemuan</th>
                    <th class="py-3 px-4 text-left">Dosen</th>
                    <th class="py-3 px-4 text-left">Ruangan</th>
                    <th class="py-3 px-4 text-left">Waktu Absen</th>
                    <th class="py-3 px-4 text-left">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php if (empty($riwayatAbsensi)): ?>
                    <tr>
                        <td colspan="7" class="py-6 px-4 text-center text-gray-500">Tidak ada data absensi yang sesuai dengan filter</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($riwayatAbsensi as $absensi): ?>
                        <?php
                        $statusClass = 'bg-gray-100 text-gray-800';
                        switch ($absensi['status']) {
                            case 'hadir':
                                $statusClass = 'bg-green-100 text-green-800';
                                $statusText = 'Hadir';
                                break;
                            case 'tidak_hadir':
                                $statusClass = 'bg-red-100 text-red-800';
                                $statusText = 'Tidak Hadir';
                                break;
                            case 'izin':
                                $statusClass = 'bg-blue-100 text-blue-800';
                                $statusText = 'Izin';
                                break;
                            case 'sakit':
                                $statusClass = 'bg-orange-100 text-orange-800';
                                $statusText = 'Sakit';
                                break;
                            default:
                                $statusText = 'Tidak Diketahui';
                        }
                        ?>
                        <tr>
                            <td class="py-3 px-4"><?= $absensi['tanggal_formatted'] ?></td>
                            <td class="py-3 px-4"><?= esc($absensi['nama_mapel']) ?> (<?= esc($absensi['kode_mapel']) ?>)</td>
                            <td class="py-3 px-4">Pertemuan <?= $absensi['pertemuan_ke'] ?></td>
                            <td class="py-3 px-4"><?= esc($absensi['dosen']) ?></td>
                            <td class="py-3 px-4"><?= esc($absensi['nama_ruangan']) ?></td>
                            <td class="py-3 px-4"><?= $absensi['waktu_absen'] ?></td>
                            <td class="py-3 px-4"><span class="px-2 py-1 <?= $statusClass ?> rounded-full text-xs"><?= $statusText ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination (Tambahkan jika diperlukan) -->
    <div class="mt-6 flex justify-center">
        <!-- Pagination controls would go here -->
    </div>

    <div class="mt-6">
        <a href="<?= site_url('mahasiswa/absensi') ?>" class="text-purple-600 hover:text-purple-800">
            &larr; Kembali ke halaman absensi
        </a>
    </div>
</div>
<?= $this->endSection() ?>