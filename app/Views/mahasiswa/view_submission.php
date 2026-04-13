<?= $this->extend('mahasiswa_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <!-- Header dengan Navigasi Kembali -->
    <div class="flex items-center mb-6">

        <h2 class="text-2xl font-bold flex-1">Detail Pengumpulan Tugas</h2>
    </div>

    <!-- Status Badge -->
    <div class="mb-6">
        <?php if ($submission['status'] == 'submitted'): ?>
            <div class="bg-green-50 border border-green-200 rounded-md p-4 flex items-start">
                <svg class="h-6 w-6 text-green-600 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <div>
                    <h3 class="text-sm font-medium text-green-800">Sudah Dikumpulkan</h3>
                    <div class="mt-1 text-sm text-green-700">
                        <p>Tugas ini sudah dikumpulkan pada <?= $submission['submission_date'] ?>.</p>
                    </div>
                </div>
            </div>
        <?php elseif ($submission['status'] == 'graded'): ?>
            <div class="bg-blue-50 border border-blue-200 rounded-md p-4 flex items-start">
                <svg class="h-6 w-6 text-blue-600 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <h3 class="text-sm font-medium text-blue-800">Sudah Dinilai: <?= $submission['grade'] ?></h3>
                    <div class="mt-1 text-sm text-blue-700">
                        <p>Tugas ini sudah dinilai oleh dosen dengan nilai <?= $submission['grade'] ?>.</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Informasi Tugas -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold mb-2">Informasi Tugas</h3>
        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
            <h4 class="font-medium text-lg"><?= $submission['title'] ?></h4>
            <p class="text-sm text-gray-600 mt-1"><?= $submission['subject'] ?> • <?= $submission['lecturer'] ?></p>
            <p class="text-sm text-gray-600 mt-1">Deadline: <?= $submission['deadline'] ?></p>
            <div class="mt-4">
                <h5 class="text-sm font-medium text-gray-700">Deskripsi Tugas:</h5>
                <p class="text-sm text-gray-600 mt-1"><?= $submission['description'] ?></p>
            </div>
            <div class="mt-4">
                <h5 class="text-sm font-medium text-gray-700">Instruksi:</h5>
                <p class="text-sm text-gray-600 mt-1"><?= $submission['instructions'] ?></p>
            </div>
        </div>
    </div>

    <!-- Link Google Drive -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold mb-2">Link Google Drive</h3>
        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
            <div class="flex items-center">
                <svg class="h-8 w-8 text-blue-600 mr-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M7.71 3.5L1.15 15l3.43 5.95c.14.25.44.32.68.18l6.53-3.81c.36-.21.31-.74-.08-.86L4.4 14.4c-.24-.07-.32-.36-.17-.55L10 6.12c.18-.22.1-.59-.17-.65L8.08 5c-.15-.03-.29 0-.37.15zm2.9 8.07h8.98l-4.92-8.5c-.14-.25-.44-.32-.68-.18L7.49 6.7c-.27.16-.25.56.04.7l3.08 2.16z" />
                    <path d="M14.61 22.5c.17.29.6.29.78 0l6.46-11.19-4.92-8.5L8.23 15l6.38 7.5z" />
                </svg>
                <div>
                    <p class="font-medium">Tautan ke file tugas</p>
                    <div class="mt-1">
                        <a href="<?= $submission['drive_link'] ?>" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm flex items-center">
                            <?= $submission['drive_link'] ?>
                            <svg class="h-4 w-4 ml-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Diunggah pada: <?= $submission['uploaded_at'] ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Catatan Pengumpulan -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold mb-2">Catatan Pengumpulan</h3>
        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
            <p class="text-gray-700"><?= $submission['note'] ?></p>
        </div>
    </div>

    <?php if ($submission['status'] == 'graded' && isset($submission['feedback'])): ?>
        <!-- Feedback dari Dosen -->
        <div class="mb-6">
            <h3 class="text-lg font-semibold mb-2">Feedback dari Dosen</h3>
            <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                <div class="flex items-center mb-3">
                    <img class="h-10 w-10 rounded-full object-cover mr-3" src="https://ui-avatars.com/api/?name=<?= urlencode($submission['lecturer']) ?>&background=6D28D9&color=fff" alt="Profile">
                    <div>
                        <p class="font-medium"><?= $submission['lecturer'] ?></p>
                        <p class="text-xs text-gray-500">Dosen <?= $submission['subject'] ?></p>
                    </div>
                </div>
                <p class="text-gray-700"><?= $submission['feedback'] ?></p>
            </div>
        </div>
    <?php endif; ?>

    <!-- Tombol Aksi -->
    <div class="flex justify-end">
        <?php if ($submission['status'] != 'graded'): ?>
            <a href="<?= site_url('mahasiswa/submissions/' . $submission['id'] . '/edit') ?>" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Edit Pengumpulan
            </a>
        <?php else: ?>
            <span class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-500 bg-gray-100 cursor-not-allowed">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Tugas Sudah Dinilai
            </span>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>