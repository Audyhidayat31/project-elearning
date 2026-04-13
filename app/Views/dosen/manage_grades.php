<!--</?= $this->extend('guru_class_layout') ?>

</?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Kelola Nilai</h2>
  
    
     Ringkasan Nilai 
    <div class="mb-6 bg-blue-50 p-4 rounded-lg border border-blue-200">
        <h3 class="text-lg font-semibold mb-3">Ringkasan Nilai - Pemrograman Web (SI-3A)</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            <div class="bg-white p-3 rounded-lg border border-gray-200">
                <div class="text-center">
                    <div class="text-xs text-gray-500">Nilai Rata-rata</div>
                    <div class="text-2xl font-bold text-blue-600">78.5</div>
                </div>
                <div class="bg-gray-200 h-1.5 rounded-full overflow-hidden mt-2">
                    <div class="bg-blue-600 h-1.5 rounded-full" style="width: 78.5%"></div>
                </div>
            </div>
            <div class="bg-white p-3 rounded-lg border border-gray-200">
                <div class="text-center">
                    <div class="text-xs text-gray-500">Nilai Tertinggi</div>
                    <div class="text-2xl font-bold text-green-600">95</div>
                </div>
                <div class="bg-gray-200 h-1.5 rounded-full overflow-hidden mt-2">
                    <div class="bg-green-600 h-1.5 rounded-full" style="width: 95%"></div>
                </div>
            </div>
            <div class="bg-white p-3 rounded-lg border border-gray-200">
                <div class="text-center">
                    <div class="text-xs text-gray-500">Nilai Terendah</div>
                    <div class="text-2xl font-bold text-red-600">45</div>
                </div>
                <div class="bg-gray-200 h-1.5 rounded-full overflow-hidden mt-2">
                    <div class="bg-red-600 h-1.5 rounded-full" style="width: 45%"></div>
                </div>
            </div>
        </div>
        <div class="text-center">
            <a href="</?= base_url('dosen/list-kelas/' . $kelas_id . '/nilai/lihat/1') ?>" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                Lihat Detail Nilai Lengkap
            </a>
        </div>
    </div>
    
     Daftar Kelompok Nilai 
    <div class="bg-white rounded-lg border mb-6">
        <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
            <h3 class="font-semibold">Daftar Kelompok Nilai</h3>
            <div class="flex items-center">
                <button class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm">Buat Kelompok Nilai Baru</button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mata Kuliah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelas</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Semester</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Mahasiswa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai Rata-rata</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">1</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">Pemrograman Web</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">SI-3A</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Genap 2024/2025</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">27</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-700">78.5</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                            <a href="</?= base_url('dosen/list-kelas/' . $kelas_id . '/nilai/lihat/1') ?>" class="text-blue-600 hover:text-blue-900">Lihat</a>
                            <a href="</?= base_url('dosen/list-kelas/' . $kelas_id . '/nilai/edit/1') ?>" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">Basis Data</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">SI-2B</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Genap 2024/2025</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">30</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-700">75.8</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                            <a href="</?= base_url('dosen/list-kelas/' . $kelas_id . '/nilai/lihat/2') ?>" class="text-blue-600 hover:text-blue-900">Lihat</a>
                            <a href="</?= base_url('dosen/list-kelas/' . $kelas_id . '/nilai/edit/2') ?>" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">3</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">Algoritma dan Pemrograman</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">SI-1A</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Genap 2024/2025</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">32</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-700">72.4</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                            <a href="</?= base_url('dosen/list-kelas/' . $kelas_id . '/nilai/lihat/3') ?>" class="text-blue-600 hover:text-blue-900">Lihat</a>
                            <a href="</?= base_url('dosen/list-kelas/' . $kelas_id . '/nilai/edit/3') ?>" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">4</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">Pemrograman Web Lanjut</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">SI-4A</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Ganjil 2024/2025</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">25</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-700">82.3</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                            <a href="</?= base_url('dosen/list-kelas/' . $kelas_id . '/nilai/lihat/4') ?>" class="text-blue-600 hover:text-blue-900">Lihat</a>
                            <a href="</?= base_url('dosen/list-kelas/' . $kelas_id . '/nilai/edit/4') ?>" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">5</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">Sistem Informasi Manajemen</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">SI-5A</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Ganjil 2024/2025</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">28</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-700">79.1</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                            <a href="</?= base_url('dosen/list-kelas/' . $kelas_id . '/nilai/lihat/5') ?>" class="text-blue-600 hover:text-blue-900">Lihat</a>
                            <a href="</?= base_url('dosen/list-kelas/' . $kelas_id . '/nilai/edit/5') ?>" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="p-3 bg-gray-50 flex items-center justify-between">
            <div class="text-sm text-gray-500">Menampilkan 5 dari 5 kelompok nilai</div>
            <div class="flex space-x-1">
                <button class="px-3 py-1 bg-gray-200 rounded text-sm">Sebelumnya</button>
                <button class="px-3 py-1 bg-green-600 text-white rounded text-sm">1</button>
                <button class="px-3 py-1 bg-gray-200 rounded text-sm">Selanjutnya</button>
            </div>
        </div>
    </div>
</div>
</?= $this->endSection() ?> -->