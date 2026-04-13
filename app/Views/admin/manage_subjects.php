<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Manajemen Mata Pelajaran</h2>
        <a href="/admin/mata-pelajaran/add" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Tambah Mata Pelajaran
        </a>
    </div>

    <?php if (session()->has('message')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?= session('message') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->has('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?= session('error') ?>
        </div>
    <?php endif; ?>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg overflow-hidden">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="py-3 px-4 text-left font-semibold">ID</th>
                    <th class="py-3 px-4 text-left font-semibold">Kode</th>
                    <th class="py-3 px-4 text-left font-semibold">Nama Mata Pelajaran</th>
                    <th class="py-3 px-4 text-left font-semibold">SKS</th>
                    <th class="py-3 px-4 text-left font-semibold">Jurusan</th>
                    <th class="py-3 px-4 text-left font-semibold">Semester</th>
                    <th class="py-3 px-4 text-left font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if (empty($mataPelajaran)): ?>
                    <tr>
                        <td colspan="7" class="py-4 px-6 text-center text-gray-500">Tidak ada data mata pelajaran</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($mataPelajaran as $mapel): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4"><?= $mapel['mapel_id'] ?></td>
                            <td class="py-3 px-4"><?= esc($mapel['kode_mapel']) ?></td>
                            <td class="py-3 px-4"><?= esc($mapel['nama_mapel']) ?></td>
                            <td class="py-3 px-4"><?= $mapel['sks'] ?></td>
                            <td class="py-3 px-4">
                                <?php if (!empty($mapel['kelas'])): ?>
                                    <?= esc($mapel['kelas'][0]['nama_jurusan'] ?? '-') ?>
                                <?php else: ?>
                                    <?= esc($mapel['nama_jurusan'] ?? '-') ?>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-4">
                                <?php if (!empty($mapel['kelas'])): ?>
                                    <?= esc($mapel['kelas'][0]['nama_semester'] ?? '-') ?> (<?= esc($mapel['kelas'][0]['tahun_ajaran'] ?? '-') ?>)
                                <?php else: ?>
                                    <?= esc($mapel['nama_semester'] ?? '-') ?> (<?= esc($mapel['tahun_ajaran'] ?? '-') ?>)
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex space-x-2">
                                    <a href="/admin/mata-pelajaran/edit/<?= $mapel['mapel_id'] ?>" class="text-blue-600 hover:text-blue-800">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                        </svg>
                                    </a>
                                    <a href="/admin/mata-pelajaran/delete/<?= $mapel['mapel_id'] ?>" class="text-red-600 hover:text-red-800" onclick="return confirm('Apakah Anda yakin ingin menghapus mata pelajaran ini?');">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4 flex justify-between items-center">
        <div class="text-gray-600">Menampilkan <?= count($mataPelajaran) ?> data</div>
    </div>
</div>
<?= $this->endSection() ?>