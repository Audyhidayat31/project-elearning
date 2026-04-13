<?= $this->extend('mahasiswa_layout'); ?>

<?= $this->section('content'); ?>

<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex items-center mb-6">
        <a href="<?= site_url('mahasiswa/assignments/' . $assignment['id']) ?>" class="mr-4 flex items-center text-gray-600 hover:text-purple-600 transition">
            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="ml-1">Kembali</span>
        </a>
        <h2 class="text-2xl font-bold flex-1">Edit Pengumpulan Tugas</h2>
    </div>

    <!-- Flash Messages -->
    <?php if (session()->has('success')): ?>
        <div class="mb-4 bg-green-50 border border-green-200 text-green-800 rounded-md p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium"><?= session('success') ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if (session()->has('errors')): ?>
        <div class="mb-4 bg-red-50 border border-red-200 text-red-800 rounded-md p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium">Terdapat kesalahan pada pengisian form:</p>
                    <ul class="mt-1 text-xs text-red-700 list-disc list-inside">
                        <?php foreach (session('errors') as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Informasi Tugas -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold mb-2">Informasi Tugas</h3>
        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
            <h4 class="font-medium text-lg"><?= $assignment['title'] ?></h4>
            <p class="text-sm text-gray-600 mt-1"><?= $assignment['subject'] ?> • <?= $assignment['lecturer'] ?></p>
            <p class="text-sm text-gray-600 mt-1">Deadline: <?= $assignment['deadline'] ?></p>
            <div class="mt-2">
                <?php if ($assignment['status'] == 'not_submitted'): ?>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                        Belum Dikumpulkan
                    </span>
                <?php elseif ($assignment['status'] == 'submitted'): ?>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        Sudah Dikumpulkan
                    </span>
                <?php elseif ($assignment['status'] == 'late'): ?>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                        Terlambat
                    </span>
                <?php endif; ?>
                <span class="ml-2 text-xs text-gray-500"><?= $assignment['deadline_label'] ?></span>
            </div>
        </div>
    </div>

    <!-- Form Edit Submission -->
    <form action="<?= site_url('mahasiswa/assignments/' . $assignment['id'] . '/edit') ?>" method="post" class="space-y-6">
        <?= csrf_field() ?>

        <!-- Link Google Drive -->
        <div>
            <label for="drive_link" class="block text-sm font-medium text-gray-700 mb-1">Link Google Drive <span class="text-red-500">*</span></label>
            <div class="mt-1 relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7.71 3.5L1.15 15l3.43 5.95c.14.25.44.32.68.18l6.53-3.81c.36-.21.31-.74-.08-.86L4.4 14.4c-.24-.07-.32-.36-.17-.55L10 6.12c.18-.22.1-.59-.17-.65L8.08 5c-.15-.03-.29 0-.37.15zm2.9 8.07h8.98l-4.92-8.5c-.14-.25-.44-.32-.68-.18L7.49 6.7c-.27.16-.25.56.04.7l3.08 2.16z" />
                        <path d="M14.61 22.5c.17.29.6.29.78 0l6.46-11.19-4.92-8.5L8.23 15l6.38 7.5z" />
                    </svg>
                </div>
                <input type="url" name="drive_link" id="drive_link"
                    value="<?= old('drive_link', $assignment['drive_link']) ?>"
                    class="pl-10 p-2 focus:ring-purple-500 focus:border-purple-500 block w-full sm:text-sm border-gray-300 rounded-md"
                    placeholder="https://drive.google.com/..." required>
            </div>
            <p class="mt-1 text-sm text-gray-500">
                Masukkan link Google Drive yang berisi file tugas Anda.
            </p>
        </div>

        <!-- Catatan -->
        <div>
            <label for="note" class="block text-sm font-medium text-gray-700 mb-1">Catatan (Opsional)</label>
            <textarea id="note" name="note" rows="4"
                class="shadow-sm p-2 focus:ring-purple-500 focus:border-purple-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md"
                placeholder="Berikan catatan tambahan untuk tugas ini..."><?= old('note', $assignment['note']) ?></textarea>
            <p class="mt-1 text-sm text-gray-500">
                Tambahkan catatan tambahan untuk membantu dosen dalam memahami tugas Anda.
            </p>
        </div>

        <!-- Tombol Simpan -->
        <div class="flex justify-end">
            <a href="<?= site_url('mahasiswa/assignments/' . $assignment['id']) ?>" class="mr-2 inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                <svg class="h-4 w-4 mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<?= $this->endSection(); ?>