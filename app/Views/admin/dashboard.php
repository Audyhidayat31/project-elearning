<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Dashboard Admin</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Card Mata Pelajaran -->
        <div class="bg-blue-50 p-6 rounded-lg border border-blue-200">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Mata Pelajaran</h3>
                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium"><?= $stats['mapel_count'] ?? 0 ?> Total</span>
            </div>
            <p class="text-gray-600 mb-4">Mengelola daftar mata pelajaran dan pengaturan SKS.</p>
            <a href="/admin/mata-pelajaran" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Kelola</a>
        </div>

        <!-- Card Dosen -->
        <div class="bg-green-50 p-6 rounded-lg border border-green-200">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Dosen</h3>
                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium"><?= $stats['dosen_count'] ?? 0 ?> Total</span>
            </div>
            <p class="text-gray-600 mb-4">Mengelola akun dosen dan pembagian mata pelajaran.</p>
            <a href="/admin/dosen" class="inline-block bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Kelola</a>
        </div>

        <!-- Card Mahasiswa -->
        <div class="bg-purple-50 p-6 rounded-lg border border-purple-200">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Mahasiswa</h3>
                <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium"><?= $stats['mahasiswa_count'] ?? 0 ?> Total</span>
            </div>
            <p class="text-gray-600 mb-4">Mengelola akun mahasiswa dan pembagian kelas.</p>
            <a href="/admin/mahasiswa" class="inline-block bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded">Kelola</a>
        </div>

        <!-- Card Jadwal -->
        <div class="bg-yellow-50 p-6 rounded-lg border border-yellow-200">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Jadwal</h3>
                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium"><?= $stats['jadwal_count'] ?? 0 ?> Total</span>
            </div>
            <p class="text-gray-600 mb-4">Mengelola jadwal perkuliahan untuk setiap kelas.</p>
            <a href="/admin/jadwal" class="inline-block bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded">Kelola</a>
        </div>

        <!-- Card Fakultas & Jurusan -->
        <div class="bg-red-50 p-6 rounded-lg border border-red-200">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Fakultas & Jurusan</h3>
                <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-medium"><?= $stats['fakultas_count'] ?? 0 ?> / <?= $stats['jurusan_count'] ?? 0 ?></span>
            </div>
            <p class="text-gray-600 mb-4">Mengelola fakultas dan jurusan yang ada di kampus.</p>
            <a href="/admin/fakultas" class="inline-block bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">Kelola</a>
        </div>

        <!-- Card Komposisi Nilai -->
        <div class="bg-indigo-50 p-6 rounded-lg border border-indigo-200">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Komposisi Nilai</h3>
                <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm font-medium">Atur</span>
            </div>
            <p class="text-gray-600 mb-4">Mengelola komposisi nilai untuk setiap mata pelajaran.</p>
            <a href="/admin/komposisi-nilai" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded">Kelola</a>
        </div>
    </div>

    <!--    <div class="mt-8">
        <h3 class="text-xl font-semibold mb-4">Aktivitas Terbaru</h3>
        <div class="bg-gray-50 rounded-lg border">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengguna</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aktivitas</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Hari ini, 08:30</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">Admin (Anda)</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Menambahkan mata pelajaran baru: Algoritma dan Pemrograman</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Hari ini, 07:45</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">Budi Santoso (Dosen)</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Mengunggah materi baru: Pemrograman Berorientasi Objek - Pertemuan 5</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Kemarin, 15:20</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">Admin (Anda)</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Menambahkan akun dosen baru: Sarah Wijaya</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>-->
</div>
<?= $this->endSection() ?>