<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Tambah Komposisi Nilai Baru</h2>
        <p class="text-gray-600">Isi formulir berikut untuk menambahkan komposisi nilai baru</p>
    </div>

    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-yellow-700">
                    Pastikan total persentase semua komponen nilai adalah 100%.
                </p>
            </div>
        </div>
    </div>

    <!-- Tampilkan pesan error jika ada -->
    <?php if (session()->has('errors')) : ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Terdapat beberapa kesalahan:</h3>
                    <ul class="mt-1 text-sm text-red-700">
                        <?php foreach (session('errors') as $error) : ?>
                            <li><?= $error ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Tampilkan pesan error khusus jika ada -->
    <?php if (session()->has('error')) : ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700"><?= session('error') ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <form action="/admin/komposisi-nilai/save" method="post">
        <?= csrf_field() ?>

        <div class="mb-6">
            <label for="mapel_id" class="block text-sm font-medium text-gray-700 mb-1">Mata Pelajaran</label>
            <select id="mapel_id" name="mapel_id" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                <option value="">Pilih Mata Pelajaran</option>
                <?php foreach ($mata_pelajaran as $mapel): ?>
                    <option value="<?= $mapel['mapel_id'] ?>"><?= $mapel['nama_mapel_lengkap'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="bg-blue-50 p-4 rounded-lg mb-6">
            <h3 class="font-bold text-blue-800 mb-2">Komponen Penilaian</h3>
            <p class="text-sm text-blue-700 mb-3">Tetapkan persentase untuk setiap komponen (total harus 100%)</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="nilai_kehadiran" class="block text-sm font-medium text-gray-700 mb-1">Nilai Kehadiran (%)</label>
                    <input type="number" id="nilai_kehadiran" name="nilai_kehadiran" min="0" max="100" placeholder="Masukkan nilai 0-100" required value="<?= old('nilai_kehadiran', 10) ?>" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                </div>

                <div>
                    <label for="nilai_tugas" class="block text-sm font-medium text-gray-700 mb-1">Nilai Tugas (%)</label>
                    <input type="number" id="nilai_tugas" name="nilai_tugas" min="0" max="100" placeholder="Masukkan nilai 0-100" required value="<?= old('nilai_tugas', 30) ?>" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                </div>

                <div>
                    <label for="nilai_uts" class="block text-sm font-medium text-gray-700 mb-1">Nilai UTS (%)</label>
                    <input type="number" id="nilai_uts" name="nilai_uts" min="0" max="100" placeholder="Masukkan nilai 0-100" required value="<?= old('nilai_uts', 30) ?>" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                </div>

                <div>
                    <label for="nilai_uas" class="block text-sm font-medium text-gray-700 mb-1">Nilai UAS (%)</label>
                    <input type="number" id="nilai_uas" name="nilai_uas" min="0" max="100" placeholder="Masukkan nilai 0-100" required value="<?= old('nilai_uas', 30) ?>" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                </div>
            </div>

            <div class="mt-4 p-3 bg-white rounded-lg shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="font-medium">Total Persentase:</span>
                    <span id="totalPercentage" class="font-bold">100%</span>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="/admin/komposisi-nilai" class="text-sm font-semibold text-gray-700 hover:text-gray-900">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">Simpan</button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const kehadiranInput = document.getElementById('nilai_kehadiran');
        const tugasInput = document.getElementById('nilai_tugas');
        const utsInput = document.getElementById('nilai_uts');
        const uasInput = document.getElementById('nilai_uas');
        const totalElement = document.getElementById('totalPercentage');

        // Fungsi untuk menghitung total persentase
        function calculateTotal() {
            const kehadiran = parseInt(kehadiranInput.value) || 0;
            const tugas = parseInt(tugasInput.value) || 0;
            const uts = parseInt(utsInput.value) || 0;
            const uas = parseInt(uasInput.value) || 0;

            const total = kehadiran + tugas + uts + uas;
            totalElement.textContent = total + '%';

            // Ubah warna teks berdasarkan total
            if (total === 100) {
                totalElement.classList.remove('text-red-600');
                totalElement.classList.add('text-green-600');
            } else {
                totalElement.classList.remove('text-green-600');
                totalElement.classList.add('text-red-600');
            }
        }

        // Jalankan perhitungan saat halaman dimuat
        calculateTotal();

        // Jalankan perhitungan setiap kali nilai berubah
        kehadiranInput.addEventListener('input', calculateTotal);
        tugasInput.addEventListener('input', calculateTotal);
        utsInput.addEventListener('input', calculateTotal);
        uasInput.addEventListener('input', calculateTotal);
    });
</script>
<?= $this->endSection() ?>