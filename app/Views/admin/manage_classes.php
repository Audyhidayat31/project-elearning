<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Manajemen Kelas</h2>
        <a href="/admin/kelas/add" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Tambah Kelas
        </a>
    </div>

    <!-- Search Form -->
    <div class="mb-4">
        <form action="/admin/kelas" method="get">
            <div class="flex">
                <input type="text" name="search" value="<?= isset($search) ? $search : '' ?>" placeholder="Cari kelas..." class="flex-grow p-2 border rounded-l">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white p-2 rounded-r">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
        </form>
    </div>

    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('message')): ?>
        <div class="p-3 mb-4 text-green-700 bg-green-100 rounded">
            <?= session()->getFlashdata('message') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="p-3 mb-4 text-red-700 bg-red-100 rounded">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg overflow-hidden">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="py-3 px-4 text-left font-semibold">ID</th>
                    <th class="py-3 px-4 text-left font-semibold">Nama Kelas</th>
                    <th class="py-3 px-4 text-left font-semibold">Ruangan</th>
                    <th class="py-3 px-4 text-left font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if (empty($kelas)): ?>
                    <tr>
                        <td colspan="4" class="py-4 px-4 text-center text-gray-500">Tidak ada data kelas</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($kelas as $row): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4"><?= $row['kelas_id'] ?></td>
                            <td class="py-3 px-4"><?= $row['nama_kelas'] ?></td>
                            <td class="py-3 px-4">
                                <?= $row['kode_ruangan'] ?? '' ?> - <?= $row['nama_ruangan'] ?? '-' ?>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex space-x-2">
                                    <a href="/admin/kelas/edit/<?= $row['kelas_id'] ?>" class="text-blue-600 hover:text-blue-800">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                        </svg>
                                    </a>
                                    <a href="/admin/kelas/delete/<?= $row['kelas_id'] ?>" class="text-red-600 hover:text-red-800" onclick="return confirm('Apakah Anda yakin ingin menghapus kelas ini?');">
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

    <!-- Pagination -->
    <?php if (isset($pager)): ?>
        <div class="mt-4 flex justify-between items-center">
            <div class="text-gray-600">
                Menampilkan <?= ($total_filtered > 0) ? $offset + 1 : 0 ?> - <?= min($offset + $limit, $total_filtered) ?> dari <?= $total_filtered ?> data
                (Total: <?= $total ?> data)
            </div>
            <div class="flex space-x-1">
                <?php if ($page > 1): ?>
                    <a href="/admin/kelas?page=<?= $page - 1 ?>&search=<?= $search ?>" class="px-3 py-1 bg-gray-200 text-gray-700 rounded-md">Sebelumnya</a>
                <?php else: ?>
                    <button class="px-3 py-1 bg-gray-200 text-gray-500 rounded-md opacity-50 cursor-not-allowed" disabled>Sebelumnya</button>
                <?php endif; ?>

                <?php
                $totalPages = ceil($total_filtered / $limit);
                $maxPagesToShow = 5;
                $startPage = max(1, $page - floor($maxPagesToShow / 2));
                $endPage = min($totalPages, $startPage + $maxPagesToShow - 1);
                ?>

                <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                    <?php if ($i == $page): ?>
                        <span class="px-3 py-1 bg-blue-600 text-white rounded-md"><?= $i ?></span>
                    <?php else: ?>
                        <a href="/admin/kelas?page=<?= $i ?>&search=<?= $search ?>" class="px-3 py-1 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-md"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="/admin/kelas?page=<?= $page + 1 ?>&search=<?= $search ?>" class="px-3 py-1 bg-gray-200 text-gray-700 rounded-md">Selanjutnya</a>
                <?php else: ?>
                    <button class="px-3 py-1 bg-gray-200 text-gray-500 rounded-md opacity-50 cursor-not-allowed" disabled>Selanjutnya</button>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>