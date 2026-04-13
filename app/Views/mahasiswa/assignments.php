<?= $this->extend('mahasiswa_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Tugas Mahasiswa</h2>
    
    <!-- Filter & Pencarian -->
    <div class="mb-6 grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="col-span-1">
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select id="status" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-purple-500 focus:border-purple-500">
                <option value="all">Semua Status</option>
                <option value="pending">Belum Dikerjakan</option>
                <option value="submitted">Sudah Dikumpulkan</option>
                <option value="late">Terlambat</option>
                <option value="graded">Sudah Dinilai</option>
            </select>
        </div>
        <div class="col-span-1">
            <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Mata Kuliah</label>
            <select id="subject" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-purple-500 focus:border-purple-500">
                <option value="all">Semua Mata Kuliah</option>
                <option value="web">Pemrograman Web</option>
                <option value="algorithm">Algoritma dan Pemrograman</option>
                <option value="database">Basis Data</option>
            </select>
        </div>
        <div class="col-span-1">
            <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Pencarian</label>
            <div class="relative">
                <input type="text" id="search" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-purple-500 focus:border-purple-500" placeholder="Cari tugas...">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Daftar Tugas -->
    <div class="space-y-4">
        <!-- Tugas 1 -->
        <div class="bg-red-50 p-4 rounded-lg border border-red-200">
            <div class="flex flex-col md:flex-row md:justify-between md:items-start">
                <div>
                    <h3 class="font-medium text-lg">Quiz Basis Data</h3>
                    <p class="text-sm text-gray-500">Basis Data • Ahmad Riyadi</p>
                    <div class="mt-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            Deadline Hari Ini
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 ml-2">
                            Belum Dikerjakan
                        </span>
                    </div>
                </div>
                <div class="mt-4 md:mt-0">
                    <p class="text-sm text-gray-500 mb-2">Deadline: 15 Nov 2023, 23:59</p>
                    <button class="px-4 py-2 bg-purple-600 text-white text-sm rounded hover:bg-purple-700 transition">
                        Kerjakan Sekarang
                    </button>
                </div>
            </div>
            <div class="mt-4">
                <p class="text-sm text-gray-600">Quiz tentang konsep dasar database SQL, normalisasi, dan query dasar.</p>
            </div>
        </div>
        
        <!-- Tugas 2 -->
        <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
            <div class="flex flex-col md:flex-row md:justify-between md:items-start">
                <div>
                    <h3 class="font-medium text-lg">Project Web</h3>
                    <p class="text-sm text-gray-500">Pemrograman Web • Budi Santoso</p>
                    <div class="mt-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            3 Hari Lagi
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 ml-2">
                            Belum Dikerjakan
                        </span>
                    </div>
                </div>
                <div class="mt-4 md:mt-0">
                    <p class="text-sm text-gray-500 mb-2">Deadline: 18 Nov 2023, 23:59</p>
                    <button class="px-4 py-2 bg-purple-600 text-white text-sm rounded hover:bg-purple-700 transition">
                        Kerjakan Sekarang
                    </button>
                </div>
            </div>
            <div class="mt-4">
                <p class="text-sm text-gray-600">Membuat project website responsif dengan HTML, CSS, dan JavaScript.</p>
            </div>
        </div>
        
        <!-- Tugas 3 -->
        <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
            <div class="flex flex-col md:flex-row md:justify-between md:items-start">
                <div>
                    <h3 class="font-medium text-lg">Tugas Algoritma</h3>
                    <p class="text-sm text-gray-500">Algoritma dan Pemrograman • Dewi Lestari</p>
                    <div class="mt-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            5 Hari Lagi
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 ml-2">
                            Belum Dikerjakan
                        </span>
                    </div>
                </div>
                <div class="mt-4 md:mt-0">
                    <p class="text-sm text-gray-500 mb-2">Deadline: 20 Nov 2023, 23:59</p>
                    <button class="px-4 py-2 bg-purple-600 text-white text-sm rounded hover:bg-purple-700 transition">
                        Kerjakan Sekarang
                    </button>
                </div>
            </div>
            <div class="mt-4">
                <p class="text-sm text-gray-600">Implementasi algoritma sorting dan searching dalam bahasa pemrograman pilihan.</p>
            </div>
        </div>
        
        <!-- Tugas 4 -->
        <div class="bg-green-50 p-4 rounded-lg border border-green-200">
            <div class="flex flex-col md:flex-row md:justify-between md:items-start">
                <div>
                    <h3 class="font-medium text-lg">Praktikum PHP</h3>
                    <p class="text-sm text-gray-500">Pemrograman Web • Budi Santoso</p>
                    <div class="mt-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Sudah Dikumpulkan
                        </span>
                    </div>
                </div>
                <div class="mt-4 md:mt-0">
                    <p class="text-sm text-gray-500 mb-2">Dikumpulkan: 12 Nov 2023, 20:45</p>
                    <button class="px-4 py-2 border border-purple-600 text-purple-600 text-sm rounded hover:bg-purple-50 transition">
                        Lihat Tugas
                    </button>
                </div>
            </div>
            <div class="mt-4">
                <p class="text-sm text-gray-600">Membuat aplikasi CRUD sederhana dengan PHP dan MySQL.</p>
            </div>
        </div>
        
        <!-- Tugas 5 -->
        <div class="bg-green-50 p-4 rounded-lg border border-green-200">
            <div class="flex flex-col md:flex-row md:justify-between md:items-start">
                <div>
                    <h3 class="font-medium text-lg">Laporan Praktikum Database</h3>
                    <p class="text-sm text-gray-500">Basis Data • Ahmad Riyadi</p>
                    <div class="mt-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            Sudah Dinilai: 85
                        </span>
                    </div>
                </div>
                <div class="mt-4 md:mt-0">
                    <p class="text-sm text-gray-500 mb-2">Deadline: 5 Nov 2023, 23:59</p>
                    <button class="px-4 py-2 border border-purple-600 text-purple-600 text-sm rounded hover:bg-purple-50 transition">
                        Lihat Nilai
                    </button>
                </div>
            </div>
            <div class="mt-4">
                <p class="text-sm text-gray-600">Laporan hasil praktikum perancangan dan implementasi database relasional.</p>
                <div class="mt-2">
                    <p class="text-sm text-gray-600"><span class="font-medium">Komentar Dosen:</span> Laporan sudah bagus, tapi masih ada beberapa hal yang perlu diperbaiki pada bagian relasi antar tabel.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Pagination -->
    <div class="mt-6 flex justify-between items-center">
        <p class="text-sm text-gray-600">Menampilkan 5 dari 12 tugas</p>
        <div class="flex space-x-2">
            <button class="px-3 py-1 border rounded text-sm text-gray-600 hover:bg-gray-50">Sebelumnya</button>
            <button class="px-3 py-1 bg-purple-600 text-white rounded text-sm hover:bg-purple-700">1</button>
            <button class="px-3 py-1 border rounded text-sm text-gray-600 hover:bg-gray-50">2</button>
            <button class="px-3 py-1 border rounded text-sm text-gray-600 hover:bg-gray-50">3</button>
            <button class="px-3 py-1 border rounded text-sm text-gray-600 hover:bg-gray-50">Selanjutnya</button>
        </div>
    </div>
</div>
<?= $this->endSection() ?> 