<?= $this->extend('mahasiswa_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Rekap Absensi Mahasiswa</h2>
    
    <!-- Statistik Absensi -->
    <div class="mb-8">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div class="bg-purple-50 p-4 rounded-lg border border-purple-200 text-center">
                <h3 class="text-sm font-medium text-purple-700 uppercase">Total Pertemuan</h3>
                <p class="text-3xl font-bold text-purple-800 mt-1"><?= $stats['total'] ?></p>
                <p class="text-sm text-purple-600 mt-1">Pertemuan</p>
            </div>
            <div class="bg-green-50 p-4 rounded-lg border border-green-200 text-center">
                <h3 class="text-sm font-medium text-green-700 uppercase">Hadir</h3>
                <p class="text-3xl font-bold text-green-800 mt-1"><?= $stats['hadir'] ?></p>
                <p class="text-sm text-green-600 mt-1">Pertemuan</p>
            </div>
            <div class="bg-red-50 p-4 rounded-lg border border-red-200 text-center">
                <h3 class="text-sm font-medium text-red-700 uppercase">Tidak Hadir</h3>
                <p class="text-3xl font-bold text-red-800 mt-1"><?= $stats['tidak_hadir'] ?></p>
                <p class="text-sm text-red-600 mt-1">Pertemuan</p>
            </div>
            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 text-center">
                <h3 class="text-sm font-medium text-blue-700 uppercase">Izin/Sakit</h3>
                <p class="text-3xl font-bold text-blue-800 mt-1"><?= $stats['izin'] + $stats['sakit'] ?></p>
                <p class="text-sm text-blue-600 mt-1">Pertemuan</p>
            </div>
            <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200 text-center">
                <h3 class="text-sm font-medium text-yellow-700 uppercase">Persentase Kehadiran</h3>
                <p class="text-3xl font-bold text-yellow-800 mt-1"><?= $stats['kehadiran_rate'] ?>%</p>
                <p class="text-sm text-yellow-600 mt-1">Kehadiran</p>
            </div>
        </div>
    </div>
    
    <!-- Filter & Pencarian -->
    <div class="mb-6 grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="col-span-1">
            <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Mata Kuliah</label>
            <select id="subject" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-purple-500 focus:border-purple-500">
                <option value="all">Semua Mata Kuliah</option>
                <?php foreach ($subjects as $subject): ?>
                    <option value="<?= $subject ?>"><?= $subject ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-span-1">
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select id="status" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-purple-500 focus:border-purple-500">
                <option value="all">Semua Status</option>
                <option value="Hadir">Hadir</option>
                <option value="Tidak Hadir">Tidak Hadir</option>
                <option value="Izin">Izin</option>
                <option value="Sakit">Sakit</option>
                <option value="Belum Absen">Belum Absen</option>
            </select>
        </div>
        <div class="col-span-1">
            <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Pencarian</label>
            <div class="relative">
                <input type="text" id="search" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-purple-500 focus:border-purple-500" placeholder="Cari berdasarkan tanggal, mata kuliah...">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tabel Absensi -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="py-3 px-4 text-left">Tanggal</th>
                    <th class="py-3 px-4 text-left">Mata Kuliah</th>
                    <th class="py-3 px-4 text-left">Pertemuan</th>
                    <th class="py-3 px-4 text-left">Dosen</th>
                    <th class="py-3 px-4 text-left">Waktu</th>
                    <th class="py-3 px-4 text-left">Ruang</th>
                    <th class="py-3 px-4 text-left">Materi</th>
                    <th class="py-3 px-4 text-left">Jam Absen</th>
                    <th class="py-3 px-4 text-left">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php foreach ($attendances as $attendance): ?>
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4"><?= $attendance['date'] ?></td>
                    <td class="py-3 px-4"><?= $attendance['subject'] ?></td>
                    <td class="py-3 px-4"><?= $attendance['pertemuan'] ?></td>
                    <td class="py-3 px-4"><?= $attendance['lecturer'] ?></td>
                    <td class="py-3 px-4"><?= $attendance['time'] ?></td>
                    <td class="py-3 px-4"><?= $attendance['room'] ?></td>
                    <td class="py-3 px-4"><?= $attendance['materi'] ?></td>
                    <td class="py-3 px-4"><?= $attendance['attendance_time'] ?></td>
                    <td class="py-3 px-4">
                        <span class="px-2 py-1 <?= $attendance['status_class'] ?> rounded-full text-xs">
                            <?= $attendance['status'] ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="mt-6 flex items-center justify-between">
        <div class="flex-1 flex justify-between sm:hidden">
            <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                Sebelumnya
            </a>
            <a href="#" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                Selanjutnya
            </a>
        </div>
        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-gray-700">
                    Menampilkan <span class="font-medium">1</span> sampai <span class="font-medium"><?= count($attendances) ?></span> dari <span class="font-medium"><?= $stats['total'] ?></span> absensi
                </p>
            </div>
            <div>
                <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                    <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                        <span class="sr-only">Sebelumnya</span>
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                    </a>
                    <a href="#" aria-current="page" class="z-10 bg-purple-50 border-purple-500 text-purple-600 relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                        1
                    </a>
                    <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                        <span class="sr-only">Selanjutnya</span>
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </nav>
            </div>
        </div>
    </div>
    
    <!-- Legenda Status -->
    <div class="mt-8">
        <h3 class="text-lg font-semibold mb-3">Keterangan Status</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-4">
            <div class="bg-gray-50 p-3 rounded-lg border flex items-center">
                <span class="inline-block w-4 h-4 bg-green-100 rounded-full mr-2"></span>
                <span class="text-sm">Hadir</span>
            </div>
            <div class="bg-gray-50 p-3 rounded-lg border flex items-center">
                <span class="inline-block w-4 h-4 bg-red-100 rounded-full mr-2"></span>
                <span class="text-sm">Tidak Hadir</span>
            </div>
            <div class="bg-gray-50 p-3 rounded-lg border flex items-center">
                <span class="inline-block w-4 h-4 bg-blue-100 rounded-full mr-2"></span>
                <span class="text-sm">Izin</span>
            </div>
            <div class="bg-gray-50 p-3 rounded-lg border flex items-center">
                <span class="inline-block w-4 h-4 bg-orange-100 rounded-full mr-2"></span>
                <span class="text-sm">Sakit</span>
            </div>
            <div class="bg-gray-50 p-3 rounded-lg border flex items-center">
                <span class="inline-block w-4 h-4 bg-yellow-100 rounded-full mr-2"></span>
                <span class="text-sm">Belum Absen</span>
            </div>
        </div>
    </div>
    
    <!-- Catatan -->
    <div class="mt-6 bg-blue-50 p-4 rounded-lg border border-blue-200">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-blue-800">Informasi</h3>
                <div class="mt-2 text-sm text-blue-700">
                    <p>Persentase kehadiran dihitung berdasarkan status Hadir, Izin, dan Sakit dari total pertemuan yang sudah selesai. Minimal persentase kehadiran adalah 80% untuk dapat mengikuti ujian akhir semester.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?> 