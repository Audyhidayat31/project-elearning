<?= $this->extend('mahasiswa_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <!-- Pesan Flash -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- Header dengan Navigasi Kembali -->
    <div class="flex items-center mb-6">
        <a href="<?= site_url('mahasiswa/materi') ?>" class="flex items-center text-purple-600 hover:text-purple-800 mr-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Materi
        </a>
    </div>

    <!-- Informasi Materi -->
    <div class="bg-purple-50 p-6 rounded-lg border border-purple-200 mb-6">
        <div class="flex flex-col md:flex-row">
            <div class="flex-1">
                <h3 class="text-xl font-bold text-purple-800"><?= $material['title'] ?></h3>
                <p class="text-gray-600 mt-2"><?= $material['description'] ?></p>

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <span class="text-sm font-medium text-gray-600">Mata Kuliah:</span>
                        <span class="text-sm ml-1"><?= $material['subject'] ?></span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-600">Dosen:</span>
                        <span class="text-sm ml-1"><?= $material['lecturer'] ?></span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-600">Pertemuan:</span>
                        <span class="text-sm ml-1"><?= $material['meeting'] ?></span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-600">Tanggal Unggah:</span>
                        <span class="text-sm ml-1"><?= $material['upload_date'] ?></span>
                    </div>
                </div>
            </div>

            <div class="mt-4 md:mt-0 md:ml-6 md:w-1/3 flex flex-col justify-center items-center">
                <div class="p-4 bg-white shadow-sm rounded-lg border border-gray-200 text-center w-full">
                    <?php if ($material['file_type'] == 'PDF'): ?>
                        <svg class="mx-auto h-12 w-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    <?php elseif ($material['file_type'] == 'SLIDES'): ?>
                        <svg class="mx-auto h-12 w-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 13v-1m4 1v-3m4 3V8M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                        </svg>
                    <?php elseif ($material['file_type'] == 'WORD'): ?>
                        <svg class="mx-auto h-12 w-12 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    <?php else: ?>
                        <svg class="mx-auto h-12 w-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    <?php endif; ?>
                    <p class="mt-2 text-sm font-medium"><?= $material['file_name'] ?></p>
                    <p class="text-xs text-gray-500"><?= $material['file_size'] ?></p>
                    <a href="<?= base_url($material['file_url']) ?>" download class="mt-3 inline-block bg-purple-600 hover:bg-purple-700 text-white text-sm py-1 px-4 rounded">
                        Download
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Preview Materi dengan iframe -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold mb-3">Preview Materi</h3>
        <div class="bg-gray-100 border rounded-lg overflow-hidden">
            <div class="bg-gray-200 p-2 flex items-center justify-between">
                <div class="text-sm font-medium"><?= $material['file_name'] ?></div>
                <div>
                    <a href="<?= base_url($material['file_url']) ?>" download class="text-purple-600 hover:text-purple-800 text-sm">Download</a>
                </div>
            </div>
            <div class="p-4">
                <?php if ($material['file_type'] == 'PDF'): ?>
                    <div class="relative" style="padding-top: 75%;">
                        <iframe
                            src="<?= base_url($material['file_url']) ?>"
                            class="absolute top-0 left-0 w-full h-full"
                            frameborder="0"
                            allowfullscreen></iframe>
                    </div>
                <?php else: ?>
                    <div class="p-8 text-center">
                        <p class="text-gray-500">Preview tidak tersedia untuk format <?= $material['file_type'] ?>. Silahkan download file untuk melihat konten.</p>
                        <a href="<?= base_url($material['file_url']) ?>" download class="mt-4 inline-block bg-purple-600 hover:bg-purple-700 text-white text-sm py-2 px-4 rounded">
                            Download File
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>