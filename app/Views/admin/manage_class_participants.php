<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold">Manajemen Peserta Jadwal</h2>
            <p class="text-gray-600">ID Jadwal: <?= $jadwalId ?> | <?= isset($jadwal['nama_mapel']) ? $jadwal['nama_mapel'] : 'Mata Kuliah tidak ditemukan' ?></p>
        </div>
        <div class="flex space-x-2">
            <a href="/admin/jadwal/<?= $jadwalId ?>/peserta/add" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                Tambah Peserta
            </a>
            <a href="/admin/jadwal" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali
            </a>
        </div>
    </div>

    <?php if (session()->has('message')) : ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?= session('message') ?></span>
        </div>
    <?php endif; ?>

    <?php if (session()->has('error')) : ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?= session('error') ?></span>
        </div>
    <?php endif; ?>

    <div class="mb-6">
        <form action="/admin/jadwal/<?= $jadwalId ?>/peserta" method="get">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="md:col-span-3">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cari Mahasiswa</label>
                    <div class="flex">
                        <input type="text" id="search" name="search" placeholder="Cari berdasarkan NIM atau nama..."
                            value="<?= isset($search) ? $search : '' ?>"
                            class="flex-grow rounded-l-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-r-md">Cari</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg overflow-hidden">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="py-3 px-4 text-left font-semibold">ID</th>
                    <th class="py-3 px-4 text-left font-semibold">NIM</th>
                    <th class="py-3 px-4 text-left font-semibold">Nama Mahasiswa</th>
                    <th class="py-3 px-4 text-left font-semibold">Jurusan</th>
                    <th class="py-3 px-4 text-left font-semibold">Angkatan</th>
                    <th class="py-3 px-4 text-left font-semibold">Status</th>
                    <th class="py-3 px-4 text-left font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if (empty($peserta)) : ?>
                    <tr>
                        <td colspan="7" class="py-3 px-4 text-center text-gray-500">Tidak ada data peserta</td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($peserta as $item) : ?>
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4"><?= $item['id'] ?></td>
                            <td class="py-3 px-4"><?= $item['nim'] ?></td>
                            <td class="py-3 px-4"><?= $item['nama'] ?></td>
                            <td class="py-3 px-4"><?= $item['jurusan'] ?></td>
                            <td class="py-3 px-4"><?= $item['semester'] ?></td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs"><?= $item['status'] ?></span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex space-x-2">
                                    <a href="/admin/jadwal/<?= $jadwalId ?>/peserta/delete/<?= $item['id'] ?>" class="text-red-600 hover:text-red-800" onclick="return confirm('Apakah Anda yakin ingin menghapus peserta ini?')">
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
        <div class="text-gray-600">
            Menampilkan <?= count($peserta) ?> data peserta
        </div>
    </div>

    <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-md">
        <h3 class="text-lg font-medium text-blue-800 mb-2">Informasi Jadwal</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <p class="text-sm text-gray-600">Total Peserta:</p>
                <p class="text-xl font-bold"><?= count($peserta) ?> Mahasiswa</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Kode Mata Kuliah:</p>
                <p class="text-xl font-bold"><?= isset($jadwal['kode_mapel']) ? $jadwal['kode_mapel'] : '-' ?></p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Nama Mata Kuliah:</p>
                <p class="text-xl font-bold"><?= isset($jadwal['nama_mapel']) ? $jadwal['nama_mapel'] : '-' ?></p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>