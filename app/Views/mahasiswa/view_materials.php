<?= $this->extend('mahasiswa_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Materi Pembelajaran</h2>

    <!-- Navigasi Tab -->
    <div class="mb-6 border-b">
        <ul class="flex flex-wrap -mb-px">
            <li class="mr-2">
                <a href="<?= site_url('mahasiswa/materi') ?>" class="inline-block py-2 px-4 <?= empty($_GET['mapel']) ? 'text-purple-600 border-b-2 border-purple-600 font-medium' : 'text-gray-500 hover:text-gray-700 hover:border-gray-300 border-b-2 border-transparent' ?>">
                    Semua Materi
                </a>
            </li>
            <?php foreach ($mata_pelajaran as $mapel): ?>
                <li class="mr-2">
                    <a href="<?= site_url('mahasiswa/materi?mapel=' . $mapel['kode']) ?>" class="inline-block py-2 px-4 <?= isset($_GET['mapel']) && $_GET['mapel'] == $mapel['kode'] ? 'text-purple-600 border-b-2 border-purple-600 font-medium' : 'text-gray-500 hover:text-gray-700 hover:border-gray-300 border-b-2 border-transparent' ?>">
                        <?= $mapel['nama'] ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Pencarian -->
    <div class="mb-6">
        <form action="<?= site_url('mahasiswa/materi') ?>" method="GET">
            <?php if (isset($_GET['mapel'])): ?>
                <input type="hidden" name="mapel" value="<?= $_GET['mapel'] ?>">
            <?php endif; ?>

            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" name="search" value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-purple-500 focus:border-purple-500" placeholder="Cari materi...">
            </div>
        </form>
    </div>

    <!-- Daftar Materi -->
    <div class="space-y-4">
        <?php if (empty($materi)): ?>
            <div class="bg-yellow-50 p-4 rounded-lg text-center">
                <p class="text-yellow-700">Belum ada materi tersedia untuk mata kuliah ini.</p>
            </div>
        <?php else: ?>
            <?php foreach ($materi as $item): ?>
                <div class="bg-gray-50 p-4 rounded-lg border hover:border-purple-300 transition-colors">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-medium text-lg"><?= $item['judul'] ?></h3>
                            <p class="text-sm text-gray-500 mt-1"><?= $item['nama_mapel'] ?> • <?= $item['pertemuan'] ?></p>
                            <p class="text-xs text-gray-400 mt-1">Diupload <?= $item['upload_date'] ?></p>
                        </div>
                        <div class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full"><?= $item['file_type'] ?></div>
                    </div>
                    <p class="text-sm text-gray-600 mt-3"><?= $item['deskripsi'] ?></p>
                    <div class="mt-4 flex justify-end">
                        <a href="<?= site_url('mahasiswa/materi/' . $item['materi_id']) ?>" class="text-sm text-purple-600 hover:text-purple-800 mr-4">Lihat</a>
                        <a href="<?= base_url($item['file_path']) ?>" download class="text-sm text-purple-600 hover:text-purple-800">Download</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Pagination - Dapat diimplementasikan jika diperlukan -->
    <?php if (!empty($pager)): ?>
        <div class="mt-6 flex items-center justify-between">
            <div class="flex-1 flex justify-between sm:hidden">
                <?= $pager->links('default', 'mobile') ?>
            </div>
            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-gray-700">
                        Menampilkan <?= $pager->getFirstNum() ?> sampai <?= $pager->getLastNum() ?> dari <?= $pager->getTotal() ?> materi
                    </p>
                </div>
                <div>
                    <?= $pager->links('default', 'default_full') ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>