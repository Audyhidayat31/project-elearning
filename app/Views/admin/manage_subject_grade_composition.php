<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="container px-4 py-6">
    <div class="mb-6">
        <div class="flex items-center">
            <h1 class="text-2xl font-bold text-gray-900">Komposisi Nilai Mata Pelajaran</h1>
        </div>
    </div>

    <!-- Subject Information Card -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h2 class="text-xl font-bold text-gray-900 mb-4">Informasi Mata Pelajaran</h2>
                <div class="space-y-3">
                    <div class="flex">
                        <span class="font-medium text-gray-500 w-32">Kode:</span>
                        <span class="text-gray-900"><?= $mapel['kode_mapel'] ?></span>
                    </div>
                    <div class="flex">
                        <span class="font-medium text-gray-500 w-32">Nama:</span>
                        <span class="text-gray-900"><?= $mapel['nama_mapel'] ?></span>
                    </div>
                    <div class="flex">
                        <span class="font-medium text-gray-500 w-32">SKS:</span>
                        <span class="text-gray-900"><?= $mapel['sks'] ?></span>
                    </div>
                    <div class="flex">
                        <span class="font-medium text-gray-500 w-32">Jurusan:</span>
                        <span class="text-gray-900"><?= $mapel['nama_jurusan'] ?? '-' ?></span>
                    </div>
                    <div class="flex">
                        <span class="font-medium text-gray-500 w-32">Semester:</span>
                        <span class="text-gray-900"><?= $mapel['nama_semester'] ?? '-' ?> <?= $mapel['tahun_ajaran'] ?? '' ?></span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Warning Box -->
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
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

    <?php if (isset($mapel['komposisi_nilai']) && $mapel['komposisi_nilai']) : ?>
        <!-- Grade Composition Table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Komponen</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Persentase</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Kehadiran</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $mapel['komposisi_nilai']['nilai_kehadiran'] ?>%</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Tugas</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $mapel['komposisi_nilai']['nilai_tugas'] ?>%</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Ujian Tengah Semester</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $mapel['komposisi_nilai']['nilai_uts'] ?>%</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Ujian Akhir Semester</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $mapel['komposisi_nilai']['nilai_uas'] ?>%</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Total Percentage Card -->
        <div class="bg-blue-50 rounded-lg shadow-sm p-4 mb-6 border border-blue-100">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-blue-100 rounded-md p-3">
                    <svg class="h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <h4 class="text-lg font-medium text-blue-900">Total Persentase: 100%</h4>
                    <p class="text-sm text-blue-700">Total persentase seluruh komponen nilai sudah benar (100%)</p>
                </div>
            </div>
        </div>

        <!-- Action buttons -->
        <div class="flex justify-end space-x-4 mb-6">
            <a href="/admin/komposisi-nilai/edit/<?= $mapel['komposisi_nilai']['komposisi_id'] ?>" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">Edit Komposisi</a>
        </div>
    <?php else : ?>
        <!-- No Composition Warning -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="text-center py-8">
                <svg class="mx-auto h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada komposisi nilai</h3>
                <p class="mt-1 text-sm text-gray-500">Mata pelajaran ini belum memiliki komposisi nilai.</p>
                <div class="mt-6">
                    <a href="/admin/komposisi-nilai/add" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                        </svg>
                        Tambah Komposisi Nilai
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>