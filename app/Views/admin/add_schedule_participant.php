<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold">Tambah Peserta Jadwal</h2>
            <p class="text-gray-600">ID Jadwal: <?= $jadwalId ?> | <?= isset($jadwal['nama_mapel']) ? $jadwal['nama_mapel'] : 'Mata Kuliah tidak ditemukan' ?></p>
        </div>
        <a href="/admin/jadwal/<?= $jadwalId ?>/peserta" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
            </svg>
            Kembali
        </a>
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
        <form action="/admin/jadwal/<?= $jadwalId ?>/peserta/add" method="get">
            <?= csrf_field() ?>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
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

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white rounded-lg overflow-hidden">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="py-3 px-4 text-left font-semibold">ID</th>
                        <th class="py-3 px-4 text-left font-semibold">NIM</th>
                        <th class="py-3 px-4 text-left font-semibold">Nama Mahasiswa</th>
                        <th class="py-3 px-4 text-left font-semibold">Jurusan</th>
                        <th class="py-3 px-4 text-left font-semibold">Angkatan</th>
                        <th class="py-3 px-4 text-left font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($mahasiswa)) : ?>
                        <tr>
                            <td colspan="6" class="py-3 px-4 text-center text-gray-500">Tidak ada data mahasiswa atau semua mahasiswa sudah terdaftar</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($mahasiswa as $mhs) : ?>
                            <tr class="hover:bg-gray-50">
                                <td class="py-3 px-4"><?= $mhs['mahasiswa_id'] ?></td>
                                <td class="py-3 px-4"><?= $mhs['nim'] ?></td>
                                <td class="py-3 px-4"><?= $mhs['nama_lengkap'] ?></td>
                                <td class="py-3 px-4"><?= $mhs['nama_jurusan'] ?? '-' ?></td>
                                <td class="py-3 px-4"><?= $mhs['angkatan'] ?></td>
                                <td class="py-3 px-4">
                                    <form action="/admin/jadwal/<?= $jadwalId ?>/peserta/add" method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="mahasiswa_id" value="<?= $mhs['mahasiswa_id'] ?>">
                                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm">
                                            Tambahkan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php
    $totalPages = ceil(($total ?? 0) / ($limit ?? 10));
    ?>

    <?php if ($totalPages > 1) : ?>
        <div class="mt-4 flex justify-between items-center">
            <div class="text-gray-600">
                Menampilkan <?= count($mahasiswa) ?> mahasiswa dari total <?= $total ?>
            </div>
            <div class="flex space-x-1">
                <?php if ($page > 1) : ?>
                    <a href="?page=<?= $page - 1 ?>&search=<?= $search ?? '' ?>" class="px-3 py-1 bg-gray-200 text-gray-700 rounded-md">Sebelumnya</a>
                <?php else : ?>
                    <button class="px-3 py-1 bg-gray-200 text-gray-500 rounded-md cursor-not-allowed" disabled>Sebelumnya</button>
                <?php endif ?>

                <?php
                $startPage = max(1, min($page - 2, $totalPages - 4));
                $endPage = min($startPage + 4, $totalPages);
                ?>

                <?php for ($i = $startPage; $i <= $endPage; $i++) : ?>
                    <?php if ($i == $page) : ?>
                        <span class="px-3 py-1 bg-blue-600 text-white rounded-md"><?= $i ?></span>
                    <?php else : ?>
                        <a href="?page=<?= $i ?>&search=<?= $search ?? '' ?>" class="px-3 py-1 bg-gray-200 text-gray-700 rounded-md"><?= $i ?></a>
                    <?php endif ?>
                <?php endfor ?>

                <?php if ($page < $totalPages) : ?>
                    <a href="?page=<?= $page + 1 ?>&search=<?= $search ?? '' ?>" class="px-3 py-1 bg-gray-200 text-gray-700 rounded-md">Selanjutnya</a>
                <?php else : ?>
                    <button class="px-3 py-1 bg-gray-200 text-gray-500 rounded-md cursor-not-allowed" disabled>Selanjutnya</button>
                <?php endif ?>
            </div>
        </div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>