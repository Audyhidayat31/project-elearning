<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Manajemen Komposisi Nilai</h2>
        <a href="/admin/komposisi-nilai/add" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Tambah Komposisi
        </a>
    </div>

    <div class="mb-6">
        <p class="text-gray-600 mb-2">Komposisi nilai adalah standar perhitungan nilai untuk semua mata pelajaran. Mata pelajaran dapat menggunakan komposisi nilai kustom jika diperlukan.</p>
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-yellow-700">
                        Pastikan total persentase semua komponen nilai adalah 100%.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tampilkan pesan sukses atau error -->
    <?php if (session()->has('message')) : ?>
        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-green-700"><?= session('message') ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if (session()->has('error')) : ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700"><?= session('error') ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg overflow-hidden">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="py-3 px-4 text-left font-semibold">ID</th>
                    <th class="py-3 px-4 text-left font-semibold">Kode</th>
                    <th class="py-3 px-4 text-left font-semibold">Mata Pelajaran</th>
                    <th class="py-3 px-4 text-left font-semibold">Komposisi Nilai</th>
                    <th class="py-3 px-4 text-left font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if (empty($komposisi_nilai)) : ?>
                    <tr class="hover:bg-gray-50">
                        <td colspan="5" class="py-3 px-4 text-center text-gray-500">Belum ada data komposisi nilai</td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($komposisi_nilai as $row) : ?>
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4"><?= $row['komposisi_id'] ?></td>
                            <td class="py-3 px-4"><?= $row['kode_mapel'] ?></td>
                            <td class="py-3 px-4"><?= $row['nama_mapel'] ?></td>
                            <td class="py-3 px-4">
                                <div class="flex flex-col">
                                    <span class="text-xs text-gray-500">Kehadiran: <?= $row['nilai_kehadiran'] ?>%</span>
                                    <span class="text-xs text-gray-500">Tugas: <?= $row['nilai_tugas'] ?>%</span>
                                    <span class="text-xs text-gray-500">UTS: <?= $row['nilai_uts'] ?>%</span>
                                    <span class="text-xs text-gray-500">UAS: <?= $row['nilai_uas'] ?>%</span>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex space-x-2">
                                    <a href="/admin/komposisi-nilai/<?= $row['mapel_id'] ?>" class="text-blue-600 hover:text-blue-800">
                                        Lihat
                                    </a>
                                    <a href="/admin/komposisi-nilai/edit/<?= $row['komposisi_id'] ?>" class="text-blue-600 hover:text-blue-800">
                                        Edit
                                    </a>
                                    <a href="/admin/komposisi-nilai/delete/<?= $row['komposisi_id'] ?>" class="text-red-600 hover:text-red-800">
                                        Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!--  <div class="mt-6 bg-blue-50 p-4 rounded-lg">
        <h3 class="text-lg font-semibold text-blue-800 mb-2">Mata Pelajaran dengan Komposisi Nilai Kustom</h3>
        <div class="overflow-x-auto">
            
        </div>
    </div>-->
</div>
<?= $this->endSection() ?>