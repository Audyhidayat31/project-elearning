<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Edit Kelas</h2>
        <p class="text-gray-600">ID Kelas: <?= $kelas['kelas_id'] ?></p>
    </div>

    <!-- Error Messages -->
    <?php if (session()->has('errors')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc ml-5">
                <?php foreach (session('errors') as $error): ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="/admin/kelas/edit/<?= $kelas['kelas_id'] ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="kelas_id" value="<?= $kelas['kelas_id'] ?>">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="nama_kelas" class="block text-sm font-medium text-gray-700 mb-1">Nama Kelas *</label>
                <input type="text" id="nama_kelas" name="nama_kelas"
                    value="<?= old('nama_kelas', $kelas['nama_kelas']) ?>"
                    required
                    class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                <p class="text-xs text-gray-500 mt-1">Contoh: IF-A, Informatika 2B, TI-4A</p>
            </div>

            <div>
                <label for="ruangan_id" class="block text-sm font-medium text-gray-700 mb-1">Ruangan</label>
                <select id="ruangan_id" name="ruangan_id"
                    class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                    <option value="">Pilih Ruangan (Opsional)</option>
                    <?php foreach ($ruangan_list as $ruangan): ?>
                        <option value="<?= $ruangan['ruangan_id'] ?>"
                            <?= old('ruangan_id', $kelas['ruangan_id']) == $ruangan['ruangan_id'] ? 'selected' : '' ?>>
                            <?= $ruangan['kode_ruangan'] ?> - <?= $ruangan['nama_ruangan'] ?>
                            (Kapasitas: <?= $ruangan['kapasitas'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <p class="text-xs text-gray-500 mt-1">Ruangan bersifat opsional</p>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="/admin/kelas" class="text-sm font-semibold text-gray-700 hover:text-gray-900">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">Simpan Perubahan</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>