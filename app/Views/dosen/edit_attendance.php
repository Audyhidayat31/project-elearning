<?= $this->extend('dosen_class_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">

    <?php if (isset($pertemuan_id)): ?>
        <!-- Edit absensi untuk pertemuan spesifik -->
        <div class="flex justify-between mb-6">
            <h2 class="text-2xl font-bold">Edit Absensi Pertemuan</h2>
            <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/absensi/' . $pertemuan_id) ?>" class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-2 rounded text-sm">Kembali</a>
        </div>

        <form id="edit-attendance-form" action="<?= base_url('dosen/list-kelas/' . $kelas_id . '/absensi/' . $pertemuan_id . '/update') ?>" method="post">
            <!-- Informasi Pertemuan -->
            <div class="bg-white rounded-lg border mb-6">
                <div class="p-4 border-b bg-gray-50">
                    <h3 class="font-semibold">Informasi Pertemuan</h3>
                </div>
                <div class="p-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <p class="text-sm text-gray-700 mb-1">Mata Pelajaran:</p>
                            <p class="font-medium"><?= $jadwal['nama_mapel'] ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-700 mb-1">Kelas:</p>
                            <p class="font-medium"><?= $jadwal['nama_kelas'] ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-700 mb-1">Pertemuan ke:</p>
                            <p class="font-medium">Pertemuan ke-<?= $pertemuan['pertemuan_ke'] ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-700 mb-1">Tanggal:</p>
                            <p class="font-medium"><?= date('d F Y', strtotime($pertemuan['tanggal'])) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daftar Mahasiswa -->
            <div class="bg-white rounded-lg border mb-6">
                <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
                    <h3 class="font-semibold">Edit Kehadiran Mahasiswa</h3>
                    <div>
                        <input type="text" id="search-mahasiswa" placeholder="Cari mahasiswa..." class="rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 text-sm">
                    </div>
                </div>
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
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php $counter = 1; ?>
                            <?php foreach ($mahasiswa as $mhs): ?>
                                <tr class="mahasiswa-row">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $counter++ ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><?= $mhs['nim'] ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $mhs['nama_lengkap'] ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <select name="attendance[<?= $mhs['mahasiswa_id'] ?>]" class="rounded-md p-2 border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 text-sm">
                                            <option value="hadir" <?= (isset($mhs['absensi']) && $mhs['absensi']['status'] == 'hadir') ? 'selected' : '' ?>>Hadir</option>
                                            <option value="tidak_hadir" <?= (isset($mhs['absensi']) && $mhs['absensi']['status'] == 'tidak_hadir') ? 'selected' : (!isset($mhs['absensi']) ? 'selected' : '') ?>>Tidak Hadir</option>
                                            <option value="izin" <?= (isset($mhs['absensi']) && $mhs['absensi']['status'] == 'izin') ? 'selected' : '' ?>>Izin</option>
                                            <option value="sakit" <?= (isset($mhs['absensi']) && $mhs['absensi']['status'] == 'sakit') ? 'selected' : '' ?>>Sakit</option>
                                        </select>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if (isset($mhs['absensi']) && $mhs['absensi']['created_at'] && $mhs['absensi']['status'] == 'hadir'): ?>
                                            <input type="time" class="rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 text-sm" disabled value="<?= date('H:i', strtotime($mhs['absensi']['created_at'])) ?>">
                                        <?php else: ?>
                                            <input type="time" class="rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 text-sm" disabled>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="text" name="keterangan_<?= $mhs['mahasiswa_id'] ?>" class="rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 text-sm w-full" placeholder="Keterangan" value="<?= isset($mhs['absensi']) ? $mhs['absensi']['keterangan'] : '' ?>">
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="p-3 bg-gray-50 flex items-center justify-between">
                    <div class="text-sm text-gray-500">Menampilkan <?= count($mahasiswa) ?> mahasiswa</div>
                </div>
            </div>

            <div class="flex justify-end">
                <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/absensi/' . $pertemuan_id) ?>" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded mr-2">
                    Kembali
                </a>
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded">
                    Simpan Perubahan
                </button>
            </div>
        </form>

    <?php else: ?>
        <!-- Pilih pertemuan yang akan diedit -->
        <div class="flex justify-between mb-6">
            <h2 class="text-2xl font-bold">Pilih Pertemuan</h2>
            <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/absensi') ?>" class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-2 rounded text-sm">Kembali</a>
        </div>

        <div class="bg-white rounded-lg border mb-6">
            <div class="p-4 border-b bg-gray-50">
                <h3 class="font-semibold">Daftar Pertemuan</h3>
            </div>
            <div class="p-4">
                <?php if (!empty($pertemuan)): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <?php foreach ($pertemuan as $p): ?>
                            <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/absensi/' . $p['pertemuan_id'] . '/edit') ?>" class="block p-4 border rounded-lg hover:bg-gray-50">
                                <div class="font-medium">Pertemuan ke-<?= $p['pertemuan_ke'] ?></div>
                                <div class="text-sm text-gray-600"><?= date('d F Y', strtotime($p['tanggal'])) ?></div>
                                <div class="mt-2">
                                    <span class="inline-block px-2 py-1 text-xs rounded-full 
                                <?= $p['status_absensi'] == 'active' ? 'bg-green-100 text-green-800' : ($p['status_absensi'] == 'closed' ? 'bg-gray-100 text-gray-800' : 'bg-blue-100 text-blue-800') ?>">
                                        <?= $p['status_absensi'] == 'active' ? 'Aktif' : ($p['status_absensi'] == 'closed' ? 'Ditutup' : 'Belum Aktif') ?>
                                    </span>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <div class="text-gray-500">Belum ada pertemuan yang dibuat</div>
                        <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/absensi/create') ?>" class="mt-3 inline-block bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded text-sm">
                            + Buat Pertemuan Baru
                        </a>
                    </div>
                <?php endif; ?>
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