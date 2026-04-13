<?= $this->extend('mahasiswa_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <!-- Header dengan Navigasi Kembali -->
    <div class="flex items-center mb-6">
        <a href="<?= site_url('mahasiswa/assignments') ?>" class="text-purple-600 hover:text-purple-800 flex items-center mr-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="ml-1">Kembali</span>
        </a>
        <h2 class="text-2xl font-bold flex-1"><?= $assignment['title'] ?></h2>
    </div>

    <!-- Status dan Informasi Dasar -->
    <div class="mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <p class="text-sm text-gray-500">Mata Kuliah</p>
                <p class="font-medium"><?= $assignment['subject'] ?></p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Dosen</p>
                <p class="font-medium"><?= $assignment['lecturer'] ?></p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Deadline</p>
                <p class="font-medium"><?= $assignment['deadline'] ?></p>
                <?php if ($assignment['status'] == 'not_submitted'): ?>
                    <?php if ($assignment['days_left'] == 0): ?>
                        <p class="text-sm text-red-600 font-medium">Deadline Hari Ini</p>
                    <?php elseif ($assignment['days_left'] > 0): ?>
                        <p class="text-sm text-yellow-600 font-medium"><?= $assignment['days_left'] ?> Hari Lagi</p>
                    <?php else: ?>
                        <p class="text-sm text-red-600 font-medium">Sudah Lewat</p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Status Badge -->
    <div class="mb-6">
        <?php if ($assignment['status'] == 'not_submitted'): ?>
            <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4 flex items-start">
                <svg class="h-6 w-6 text-yellow-600 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <h3 class="text-sm font-medium text-yellow-800">Belum Dikerjakan</h3>
                    <div class="mt-1 text-sm text-yellow-700">
                        <p>Tugas ini belum dikerjakan. Silakan kerjakan dan kumpulkan sebelum deadline.</p>
                    </div>
                </div>
            </div>
        <?php elseif ($assignment['status'] == 'submitted'): ?>
            <div class="bg-green-50 border border-green-200 rounded-md p-4 flex items-start">
                <svg class="h-6 w-6 text-green-600 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <div>
                    <h3 class="text-sm font-medium text-green-800">Sudah Dikumpulkan</h3>
                    <div class="mt-1 text-sm text-green-700">
                        <p>Tugas ini sudah dikumpulkan pada <?= $assignment['submission_date'] ?>.</p>
                    </div>
                </div>
            </div>
        <?php elseif ($assignment['status'] == 'late'): ?>
            <div class="bg-orange-50 border border-orange-200 rounded-md p-4 flex items-start">
                <svg class="h-6 w-6 text-orange-600 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <h3 class="text-sm font-medium text-orange-800">Dikumpulkan Terlambat</h3>
                    <div class="mt-1 text-sm text-orange-700">
                        <p>Tugas ini dikumpulkan terlambat pada <?= $assignment['submission_date'] ?>.</p>
                    </div>
                </div>
            </div>
        <?php elseif ($assignment['status'] == 'graded'): ?>
            <div class="bg-blue-50 border border-blue-200 rounded-md p-4 flex items-start">
                <svg class="h-6 w-6 text-blue-600 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <h3 class="text-sm font-medium text-blue-800">Sudah Dinilai: <?= $assignment['grade'] ?></h3>
                    <div class="mt-1 text-sm text-blue-700">
                        <p>Tugas ini sudah dinilai oleh dosen dengan nilai <?= $assignment['grade'] ?>.</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Deskripsi dan Instruksi -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold mb-2">Deskripsi</h3>
        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
            <p class="text-gray-700"><?= $assignment['description'] ?></p>
        </div>

        <h3 class="text-lg font-semibold mb-2">Instruksi</h3>
        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
            <p class="text-gray-700"><?= $assignment['instructions'] ?></p>
        </div>
    </div>

    <!-- File Lampiran -->
    <?php if (!empty($assignment['file_attachment']) || !empty($assignment['link_drive'])): ?>
        <div class="mb-6">
            <h3 class="text-lg font-semibold mb-2">File Lampiran</h3>
            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="h-8 w-8 text-red-500 mr-3" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zM14 8V3l5 5h-5zm-1 10a1 1 0 01-1 1H8a1 1 0 01-1-1v-3a1 1 0 011-1h4a1 1 0 011 1v3zm3-6H8a1 1 0 010-2h8a1 1 0 110 2z" />
                        </svg>
                        <div>
                            <p class="font-medium"><?= $assignment['file_attachment'] ?: basename($assignment['link_drive']) ?></p>
                            <p class="text-sm text-gray-500"><?= $assignment['file_size'] ?: 'File Lampiran' ?></p>
                        </div>
                    </div>
                    <a href="<?= base_url($assignment['link_drive']) ?>" target="_blank" class="text-purple-600 hover:text-purple-800 flex items-center">
                        <span class="mr-1">Download</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Tombol Aksi -->
    <div class="flex justify-end">
        <?php if ($assignment['status'] == 'not_submitted'): ?>
            <a href="<?= site_url('mahasiswa/assignments/' . $assignment['id'] . '/submit') ?>" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                </svg>
                Kumpulkan Tugas
            </a>
        <?php elseif ($assignment['status'] == 'submitted' || $assignment['status'] == 'late'): ?>
            <a href="<?= site_url('mahasiswa/submissions/' . $assignment['submission_id']) ?>" class="inline-flex items-center px-4 py-2 border border-purple-600 text-purple-600 rounded hover:bg-purple-50 transition mr-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                Lihat Pengumpulan
            </a>
            <a href="<?= site_url('mahasiswa/submissions/' . $assignment['submission_id'] . '/edit') ?>" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Edit Pengumpulan
            </a>
        <?php elseif ($assignment['status'] == 'graded'): ?>
            <a href="<?= site_url('mahasiswa/submissions/' . $assignment['submission_id']) ?>" class="inline-flex items-center px-4 py-2 border border-purple-600 text-purple-600 rounded hover:bg-purple-50 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                Lihat Nilai dan Feedback
            </a>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>