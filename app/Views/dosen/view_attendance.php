<?= $this->extend('dosen_class_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Detail Absensi #<?= $id ?></h2>
        <div>
            <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/absensi') ?>" class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded mr-2">
                Kembali
            </a>
            <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/absensi/edit/' . $id) ?>" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded">
                Edit
            </a>
        </div>
    </div>
    
    <!-- Informasi Absensi -->
    <div class="bg-green-50 p-4 rounded-lg border border-green-200 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <h3 class="text-lg font-semibold mb-3">Informasi Kelas</h3>
                <div class="grid grid-cols-2 gap-2">
                    <div class="text-sm font-medium text-gray-600">Mata Kuliah:</div>
                    <div class="text-sm">Pemrograman Web</div>
                    
                    <div class="text-sm font-medium text-gray-600">Kelas:</div>
                    <div class="text-sm">SI-3A</div>
                    
                    <div class="text-sm font-medium text-gray-600">Pertemuan:</div>
                    <div class="text-sm">Pertemuan 7</div>
                    
                    <div class="text-sm font-medium text-gray-600">Tanggal:</div>
                    <div class="text-sm">30 Mei 2025</div>
                </div>
            </div>
            <div>
                <h3 class="text-lg font-semibold mb-3">Status Absensi</h3>
                <div class="grid grid-cols-2 gap-2">
                    <div class="text-sm font-medium text-gray-600">Durasi:</div>
                    <div class="text-sm">30 menit</div>
                    
                    <div class="text-sm font-medium text-gray-600">Mulai:</div>
                    <div class="text-sm">08:00</div>
                    
                    <div class="text-sm font-medium text-gray-600">Berakhir:</div>
                    <div class="text-sm">08:30</div>
                    
                    <div class="text-sm font-medium text-gray-600">Kode:</div>
                    <div class="text-sm">PW3A-7</div>
                    
                    <div class="text-sm font-medium text-gray-600">Status:</div>
                    <div class="text-sm"><span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">Selesai</span></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistik Kehadiran -->
    <div class="mb-6 grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-green-50 p-4 rounded-lg border border-green-200 text-center">
            <div class="text-3xl font-bold text-green-600">23</div>
            <div class="text-sm text-gray-600">Hadir</div>
        </div>
        <div class="bg-red-50 p-4 rounded-lg border border-red-200 text-center">
            <div class="text-3xl font-bold text-red-600">2</div>
            <div class="text-sm text-gray-600">Tidak Hadir</div>
        </div>
        <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200 text-center">
            <div class="text-3xl font-bold text-yellow-600">1</div>
            <div class="text-sm text-gray-600">Izin</div>
        </div>
        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 text-center">
            <div class="text-3xl font-bold text-blue-600">1</div>
            <div class="text-sm text-gray-600">Sakit</div>
        </div>
    </div>
    
    <!-- Daftar Mahasiswa -->
    <div class="bg-white rounded-lg border mb-6">
        <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
            <h3 class="font-semibold">Daftar Kehadiran Mahasiswa</h3>
            <div class="flex items-center">
                <button class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">Ekspor Data</button>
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
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">1</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">190210001</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Andi Pratama</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Hadir</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">08:05</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">-</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">190210002</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Budi Setiawan</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Hadir</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">08:02</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">-</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">3</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">190210003</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Cindy Permata</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Sakit</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">-</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Surat dokter terlampir</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">4</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">190210004</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Deni Kurniawan</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Tidak Hadir</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">-</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Tanpa keterangan</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">5</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">190210005</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Eka Putri</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Izin</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">-</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Urusan keluarga</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="p-3 bg-gray-50 flex items-center justify-between">
            <div class="text-sm text-gray-500">Menampilkan 5 dari 27 mahasiswa</div>
            <div class="flex space-x-1">
                <button class="px-3 py-1 bg-gray-200 rounded text-sm">Sebelumnya</button>
                <button class="px-3 py-1 bg-green-600 text-white rounded text-sm">1</button>
                <button class="px-3 py-1 bg-gray-200 rounded text-sm">2</button>
                <button class="px-3 py-1 bg-gray-200 rounded text-sm">3</button>
                <button class="px-3 py-1 bg-gray-200 rounded text-sm">Selanjutnya</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?> 