<?= $this->extend('mahasiswa_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <!-- Header dengan Navigasi Kembali -->
    <div class="flex items-center mb-6">
        <h2 class="text-2xl font-bold flex-1">Kumpulkan Tugas</h2>
    </div>
    
    <!-- Informasi Tugas -->
    <div class="mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
        <h3 class="font-medium text-lg"><?= $assignment['title'] ?></h3>
        <p class="text-sm text-gray-600 mt-1"><?= $assignment['subject'] ?> • <?= $assignment['lecturer'] ?></p>
        <p class="text-sm text-gray-600 mt-1">Deadline: <?= $assignment['deadline'] ?></p>
        <?php if ($assignment['days_left'] == 0): ?>
            <p class="text-sm text-red-600 font-medium mt-1">Deadline Hari Ini</p>
        <?php elseif ($assignment['days_left'] > 0): ?>
            <p class="text-sm text-yellow-600 font-medium mt-1"><?= $assignment['days_left'] ?> Hari Lagi</p>
        <?php else: ?>
            <p class="text-sm text-red-600 font-medium mt-1">Sudah Lewat</p>
        <?php endif; ?>
    </div>
    
    <!-- Form Pengumpulan -->
    <form action="<?= site_url('mahasiswa/assignments/' . $assignment['id'] . '/submit') ?>" method="post">
        <!-- Link Google Drive -->
        <div class="mb-6">
            <label for="drive_link" class="block text-lg font-semibold mb-3">Link Google Drive</label>
            <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
                <div class="flex items-center mb-4">
                    <svg class="h-8 w-8 text-blue-600 mr-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7.71 3.5L1.15 15l3.43 5.95c.14.25.44.32.68.18l6.53-3.81c.36-.21.31-.74-.08-.86L4.4 14.4c-.24-.07-.32-.36-.17-.55L10 6.12c.18-.22.1-.59-.17-.65L8.08 5c-.15-.03-.29 0-.37.15zm2.9 8.07h8.98l-4.92-8.5c-.14-.25-.44-.32-.68-.18L7.49 6.7c-.27.16-.25.56.04.7l3.08 2.16z" />
                        <path d="M14.61 22.5c.17.29.6.29.78 0l6.46-11.19-4.92-8.5L8.23 15l6.38 7.5z" />
                    </svg>
                    <div>
                        <h4 class="font-medium">Unggah tugas ke Google Drive</h4>
                        <p class="text-sm text-gray-600">Pastikan file dapat diakses oleh dosen (set ke "anyone with the link can view")</p>
                    </div>
                </div>
                <div>
                    <input 
                        type="url" 
                        id="drive_link" 
                        name="drive_link" 
                        class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-purple-500 focus:border-purple-500" 
                        placeholder="https://drive.google.com/file/d/..."
                        required
                    >
                    <p class="mt-2 text-xs text-gray-500">Contoh: https://drive.google.com/file/d/1a2b3c4d5e6f/view?usp=sharing</p>
                </div>
            </div>
            <!--<p class="mt-3 text-sm text-gray-500">
                File yang dibutuhkan:
                <ul class="list-disc list-inside ml-2">
                    </?php foreach ($assignment['required_files'] as $file): ?>
                        <li></?= $file ?></li>
                    </?php endforeach; ?>
                </ul>
            </p>-->
        </div>
        
        <!-- Catatan Pengumpulan -->
        <div class="mb-6">
            <label for="note" class="block text-lg font-semibold mb-3">Catatan Pengumpulan</label>
            <textarea id="note" name="note" rows="4" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-purple-500 focus:border-purple-500" placeholder="Tambahkan catatan untuk dosen (opsional)"></textarea>
        </div>
        
        <!-- Pernyataan -->
        <div class="mb-6">
            <div class="flex items-start">
                <div class="flex items-center h-5">
                    <input id="terms" name="terms" type="checkbox" required class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                </div>
                <div class="ml-3 text-sm">
                    <label for="terms" class="font-medium text-gray-700">Saya menyatakan bahwa</label>
                    <p class="text-gray-500">Tugas ini adalah hasil pekerjaan saya sendiri dan saya tidak menyalin atau menjiplak dari sumber lain tanpa mencantumkan referensi.</p>
                </div>
            </div>
        </div>
        
        <!-- Tombol Submit -->
        <div class="flex justify-end">
            <a href="<?= site_url('mahasiswa/assignments/' . $assignment['id']) ?>" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 mr-2">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                Kumpulkan Tugas
            </button>
        </div>
    </form>
</div>
<?= $this->endSection() ?> 