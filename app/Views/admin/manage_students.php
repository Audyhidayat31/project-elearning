<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Manajemen Mahasiswa</h2>
        <a href="/admin/mahasiswa/add" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Tambah Mahasiswa
        </a>
    </div>

    <?php if (session()->has('message')) : ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">
            <?= session('message') ?>
        </div>
    <?php endif ?>

    <?php if (session()->has('error')) : ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
            <?= session('error') ?>
        </div>
    <?php endif ?>

    <div class="mb-4">
        <form action="/admin/mahasiswa" method="get">
            <div class="flex gap-2">
                <div class="relative flex-grow">
                    <input type="text" name="search" placeholder="Cari mahasiswa..." value="<?= $search ?? '' ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50 pl-10">
                    <div class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Cari</button>
            </div>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg overflow-hidden">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="py-3 px-4 text-left font-semibold">ID</th>
                    <th class="py-3 px-4 text-left font-semibold">NIM</th>
                    <th class="py-3 px-4 text-left font-semibold">Nama Lengkap</th>
                    <th class="py-3 px-4 text-left font-semibold">Email</th>
                    <th class="py-3 px-4 text-left font-semibold">Jurusan</th>
                    <th class="py-3 px-4 text-left font-semibold">Angkatan</th>
                    <th class="py-3 px-4 text-left font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if (!empty($mahasiswa)) : ?>
                    <?php foreach ($mahasiswa as $mhs) : ?>
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4"><?= $mhs['mahasiswa_id'] ?></td>
                            <td class="py-3 px-4"><?= $mhs['nim'] ?></td>
                            <td class="py-3 px-4"><?= $mhs['nama_lengkap'] ?></td>
                            <td class="py-3 px-4"><?= $mhs['email'] ?></td>
                            <td class="py-3 px-4"><?= $mhs['nama_jurusan'] ?? '-' ?></td>
                            <td class="py-3 px-4"><?= $mhs['angkatan'] ?? '-' ?></td>
                            <!-- <td class="py-3 px-4">
                                </?php if ($mhs['status'] == 'aktif') : ?>
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Aktif</span>
                                </?php elseif ($mhs['status'] == 'cuti') : ?>
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs">Cuti</span>
                                </?php else : ?>
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs">Non-Aktif</span>
                                </?php endif ?>
                            </td>-->
                            <td class="py-3 px-4">
                                <div class="flex space-x-2">
                                    <a href="/admin/mahasiswa/edit/<?= $mhs['mahasiswa_id'] ?>" class="text-blue-600 hover:text-blue-800">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                        </svg>
                                    </a>
                                    <a href="/admin/mahasiswa/delete/<?= $mhs['mahasiswa_id'] ?>" class="text-red-600 hover:text-red-800" onclick="return confirm('Apakah Anda yakin ingin menghapus mahasiswa ini?')">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php else : ?>
                    <tr>
                        <td class="py-3 px-4 text-center" colspan="8">Tidak ada data mahasiswa</td>
                    </tr>
                <?php endif ?>
            </tbody>
        </table>
    </div>

    <?php
    $totalPages = ceil(($total ?? 0) / ($limit ?? 10));
    ?>

    <?php if ($totalPages > 1) : ?>
        <div class="mt-4 flex justify-between items-center">
            <div class="text-gray-600">
                Menampilkan <?= (($page - 1) * $limit) + 1 ?>-<?= min($page * $limit, $total) ?> dari <?= $total ?> data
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