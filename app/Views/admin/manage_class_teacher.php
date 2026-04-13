<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold">Manajemen Dosen Pengajar</h2>
            <p class="text-gray-600">ID Kelas: <?= $classId ?> - IF101-A Algoritma dan Pemrograman</p>
        </div>
        <a href="/admin/kelas" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
            </svg>
            Kembali
        </a>
    </div>

    <div class="mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-3">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cari Dosen</label>
                <div class="flex">
                    <input type="text" id="search" name="search" placeholder="Cari berdasarkan NIDN atau nama..." class="flex-grow rounded-l-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-r-md">Cari</button>
                </div>
            </div>
            <div class="md:col-span-1">
                <label for="filter" class="block text-sm font-medium text-gray-700 mb-1">Filter Status</label>
                <select id="filter" name="filter" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                    <option value="all">Semua</option>
                    <option value="assigned">Terdaftar</option>
                    <option value="not-assigned">Belum Terdaftar</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg overflow-hidden">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="py-3 px-4 text-left font-semibold">ID</th>
                    <th class="py-3 px-4 text-left font-semibold">NIDN</th>
                    <th class="py-3 px-4 text-left font-semibold">Nama Dosen</th>
                    <th class="py-3 px-4 text-left font-semibold">Fakultas</th>
                    <th class="py-3 px-4 text-left font-semibold">Spesialisasi</th>
                    <th class="py-3 px-4 text-left font-semibold">Status</th>
                    <th class="py-3 px-4 text-left font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4">1</td>
                    <td class="py-3 px-4">10001</td>
                    <td class="py-3 px-4">Dr. Budi Santoso, M.Kom</td>
                    <td class="py-3 px-4">Fakultas Teknologi Informasi</td>
                    <td class="py-3 px-4">Algoritma dan Pemrograman</td>
                    <td class="py-3 px-4">
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Pengajar</span>
                    </td>
                    <td class="py-3 px-4">
                        <button class="text-red-600 hover:text-red-800 font-medium">
                            Hapus
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4">2</td>
                    <td class="py-3 px-4">10002</td>
                    <td class="py-3 px-4">Dr. Sarah Wijaya, M.SI</td>
                    <td class="py-3 px-4">Fakultas Teknologi Informasi</td>
                    <td class="py-3 px-4">Sistem Informasi</td>
                    <td class="py-3 px-4">
                        <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded-full text-xs">Bukan Pengajar</span>
                    </td>
                    <td class="py-3 px-4">
                        <button class="text-blue-600 hover:text-blue-800 font-medium">
                            Tambahkan
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4">3</td>
                    <td class="py-3 px-4">10003</td>
                    <td class="py-3 px-4">Dr. Ahmad Hidayat, M.M</td>
                    <td class="py-3 px-4">Fakultas Ekonomi</td>
                    <td class="py-3 px-4">Manajemen</td>
                    <td class="py-3 px-4">
                        <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded-full text-xs">Bukan Pengajar</span>
                    </td>
                    <td class="py-3 px-4">
                        <button class="text-blue-600 hover:text-blue-800 font-medium">
                            Tambahkan
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4">4</td>
                    <td class="py-3 px-4">10004</td>
                    <td class="py-3 px-4">Dr. Maya Putri, M.Pd</td>
                    <td class="py-3 px-4">Fakultas Pendidikan</td>
                    <td class="py-3 px-4">Pendidikan Matematika</td>
                    <td class="py-3 px-4">
                        <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded-full text-xs">Bukan Pengajar</span>
                    </td>
                    <td class="py-3 px-4">
                        <button class="text-blue-600 hover:text-blue-800 font-medium">
                            Tambahkan
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    
    <div class="mt-4 flex justify-between items-center">
        <div class="text-gray-600">Menampilkan 1-4 dari 4 data</div>
        <div class="flex space-x-1">
            <button class="px-3 py-1 bg-gray-200 text-gray-700 rounded-md disabled" disabled>Sebelumnya</button>
            <button class="px-3 py-1 bg-blue-600 text-white rounded-md">1</button>
            <button class="px-3 py-1 bg-gray-200 text-gray-700 rounded-md disabled" disabled>Selanjutnya</button>
        </div>
    </div>
    
    <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-md">
        <h3 class="text-lg font-medium text-blue-800 mb-2">Informasi Kelas</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-600">Mata Pelajaran:</p>
                <p class="text-xl font-bold">IF101 - Algoritma dan Pemrograman</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Dosen Utama:</p>
                <p class="text-xl font-bold">Dr. Budi Santoso, M.Kom</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Semester:</p>
                <p class="text-xl font-bold">Ganjil 2023/2024</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Jumlah Pertemuan:</p>
                <p class="text-xl font-bold">16 Pertemuan</p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?> 