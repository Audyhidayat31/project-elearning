<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Manajemen Jadwal</h2>
        <a href="/admin/jadwal/add" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Tambah Jadwal Baru
        </a>
    </div>

    <?php if (session()->getFlashdata('message')) : ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?= session()->getFlashdata('message') ?></span>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?= session()->getFlashdata('error') ?></span>
        </div>
    <?php endif; ?>

    <form action="/admin/jadwal" method="get" class="mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label for="semester_id" class="block text-sm font-medium text-gray-700 mb-1">Filter Semester</label>
                <select id="semester_id" name="semester_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                    <option value="">Semua Semester</option>
                    <?php foreach ($semester_list as $semester) : ?>
                        <option value="<?= $semester['semester_id'] ?>" <?= ($selected_semester == $semester['semester_id']) ? 'selected' : '' ?>>
                            Semester <?= $semester['nama_semester'] ?> <?= $semester['tahun_ajaran'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="jurusan_id" class="block text-sm font-medium text-gray-700 mb-1">Filter Jurusan</label>
                <select id="jurusan_id" name="jurusan_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                    <option value="">Semua Jurusan</option>
                    <?php foreach ($jurusan_list as $jurusan) : ?>
                        <option value="<?= $jurusan['jurusan_id'] ?>" <?= ($selected_jurusan == $jurusan['jurusan_id']) ? 'selected' : '' ?>>
                            <?= $jurusan['nama_jurusan'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Pencarian</label>
                <input type="text" id="search" name="search" value="<?= $search ?>" placeholder="Cari jadwal..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>
            <div class="flex items-end">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Filter</button>
                <?php if (!empty($search) || !empty($selected_semester) || !empty($selected_jurusan)) : ?>
                    <a href="/admin/jadwal" class="ml-2 px-4 py-2 bg-gray-300 text-gray-700 rounded">Reset</a>
                <?php endif; ?>
            </div>
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg overflow-hidden">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="py-3 px-4 text-left font-semibold">ID</th>
                    <th class="py-3 px-4 text-left font-semibold">Mata Pelajaran</th>
                    <th class="py-3 px-4 text-left font-semibold">Dosen</th>
                    <th class="py-3 px-4 text-left font-semibold">Kelas</th>
                    <th class="py-3 px-4 text-left font-semibold">Hari</th>
                    <th class="py-3 px-4 text-left font-semibold">Jam</th>
                    <th class="py-3 px-4 text-left font-semibold">Ruangan</th>
                    <th class="py-3 px-4 text-left font-semibold">Semester</th>
                    <th class="py-3 px-4 text-left font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if (empty($jadwal)) : ?>
                    <tr>
                        <td colspan="9" class="py-6 px-4 text-center text-gray-500">Tidak ada data jadwal yang ditemukan</td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($jadwal as $item) : ?>
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4"><?= $item['jadwal_id'] ?></td>
                            <td class="py-3 px-4"><?= $item['kode_mapel'] ?> - <?= $item['nama_mapel'] ?></td>
                            <td class="py-3 px-4"><?= $item['nama_dosen'] ?></td>
                            <td class="py-3 px-4"><?= $item['nama_kelas'] ?></td>
                            <td class="py-3 px-4"><?= $item['hari'] ?></td>
                            <td class="py-3 px-4"><?= $item['jam_mulai'] ?> - <?= $item['jam_selesai'] ?></td>
                            <td class="py-3 px-4"><?= $item['kode_ruangan'] ?> - <?= $item['nama_ruangan'] ?></td>
                            <td class="py-3 px-4">Semester <?= $item['nama_semester'] ?> <?= $item['tahun_ajaran'] ?></td>
                            <td class="py-3 px-4">
                                <div class="flex space-x-2">
                                    <a href="/admin/jadwal/edit/<?= $item['jadwal_id'] ?>" class="text-blue-600 hover:text-blue-800">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                        </svg>
                                    </a>
                                    <a href="/admin/jadwal/delete/<?= $item['jadwal_id'] ?>" class="text-red-600 hover:text-red-800" onclick="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?')">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                    </a>
                                    <a href="/admin/jadwal/<?= $item['jadwal_id'] ?>/peserta" class="text-green-600 hover:text-green-800">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" />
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

    <?php
    $totalPages = ceil($total_filtered / $limit);
    if ($totalPages > 1) :
    ?>
        <div class="mt-4 flex justify-between items-center">
            <div class="text-gray-600">
                Menampilkan <?= ($offset + 1) ?>-<?= min($offset + $limit, $total_filtered) ?> dari <?= $total_filtered ?> data
            </div>
            <div class="flex space-x-1">
                <?php if ($page > 1) : ?>
                    <a href="?page=<?= $page - 1 ?>&search=<?= $search ?>&semester_id=<?= $selected_semester ?>&jurusan_id=<?= $selected_jurusan ?>" class="px-3 py-1 bg-gray-200 text-gray-700 rounded-md">Sebelumnya</a>
                <?php else : ?>
                    <button class="px-3 py-1 bg-gray-200 text-gray-400 rounded-md cursor-not-allowed" disabled>Sebelumnya</button>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                    <?php if ($i == $page) : ?>
                        <span class="px-3 py-1 bg-blue-600 text-white rounded-md"><?= $i ?></span>
                    <?php else : ?>
                        <a href="?page=<?= $i ?>&search=<?= $search ?>&semester_id=<?= $selected_semester ?>&jurusan_id=<?= $selected_jurusan ?>" class="px-3 py-1 bg-gray-200 text-gray-700 rounded-md"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $totalPages) : ?>
                    <a href="?page=<?= $page + 1 ?>&search=<?= $search ?>&semester_id=<?= $selected_semester ?>&jurusan_id=<?= $selected_jurusan ?>" class="px-3 py-1 bg-gray-200 text-gray-700 rounded-md">Selanjutnya</a>
                <?php else : ?>
                    <button class="px-3 py-1 bg-gray-200 text-gray-400 rounded-md cursor-not-allowed" disabled>Selanjutnya</button>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>