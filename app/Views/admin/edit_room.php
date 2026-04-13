<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Edit Ruangan</h2>
        <p class="text-gray-600">ID Ruangan: <?= $roomId ?></p>
    </div>

    <?php if (session()->has('errors')): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Terdapat beberapa kesalahan:</h3>
                    <div class="mt-2 text-sm text-red-700">
                        <ul class="list-disc pl-5 space-y-1">
                            <?php foreach (session('errors') as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <form action="/admin/ruangan/update/<?= $roomId ?>" method="post">
        <?= csrf_field() ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="kode_ruangan" class="block text-sm font-medium text-gray-700 mb-1">Kode Ruangan</label>
                <input type="text" id="kode_ruangan" name="kode_ruangan" placeholder="Contoh: R101" required
                    value="<?= old('kode_ruangan', $ruangan['kode_ruangan'] ?? '') ?>"
                    class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="nama_ruangan" class="block text-sm font-medium text-gray-700 mb-1">Nama Ruangan</label>
                <input type="text" id="nama_ruangan" name="nama_ruangan" placeholder="Contoh: Lab Komputer 1" required
                    value="<?= old('nama_ruangan', $ruangan['nama_ruangan'] ?? '') ?>"
                    class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="kapasitas" class="block text-sm font-medium text-gray-700 mb-1">Kapasitas</label>
                <input type="number" id="kapasitas" name="kapasitas" min="1" placeholder="Jumlah kapasitas ruangan"
                    value="<?= old('kapasitas', $ruangan['kapasitas'] ?? '') ?>"
                    class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                <p class="mt-1 text-xs text-gray-500">Opsional, masukkan jumlah maksimal orang</p>
            </div>

            <div>
                <label for="lokasi" class="block text-sm font-medium text-gray-700 mb-1">Lokasi</label>
                <input type="text" id="lokasi" name="lokasi" placeholder="Contoh: Gedung A, Lantai 1"
                    value="<?= old('lokasi', $ruangan['lokasi'] ?? '') ?>"
                    class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                <p class="mt-1 text-xs text-gray-500">Opsional, lokasi ruangan</p>
            </div>

            <div>
                <label for="tipe_ruangan" class="block text-sm font-medium text-gray-700 mb-1">Tipe Ruangan</label>
                <select id="tipe_ruangan" name="tipe_ruangan"
                    class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                    <option value="">Pilih Tipe Ruangan (Opsional)</option>
                    <option value="kelas" <?= (old('tipe_ruangan', $ruangan['tipe'] ?? '') == 'kelas') ? 'selected' : '' ?>>Kelas</option>
                    <option value="lab" <?= (old('tipe_ruangan', $ruangan['tipe'] ?? '') == 'lab') ? 'selected' : '' ?>>Laboratorium</option>
                </select>
                <p class="mt-1 text-xs text-gray-500">Opsional, tipe/jenis ruangan</p>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="/admin/ruangan" class="text-sm font-semibold text-gray-700 hover:text-gray-900">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">Simpan Perubahan</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>