<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold">Edit Peserta Jadwal</h2>
            <p class="text-gray-600">ID Jadwal: <?= $jadwalId ?></p>
        </div>
        <a href="/admin/jadwal/<?= $jadwalId ?>/peserta" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
            </svg>
            Kembali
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

    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-6">
        <h3 class="text-lg font-medium text-gray-800 mb-3">Informasi Mahasiswa</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-600">NIM:</p>
                <p class="font-bold"><?= $peserta['nim'] ?></p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Nama:</p>
                <p class="font-bold"><?= $peserta['nama'] ?></p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Jurusan:</p>
                <p class="font-bold"><?= $peserta['jurusan'] ?></p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Semester:</p>
                <p class="font-bold"><?= $peserta['semester'] ?></p>
            </div>
        </div>
    </div>

    <form action="/admin/jadwal/<?= $jadwalId ?>/peserta/update/<?= $participantId ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-4">
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status Peserta</label>
            <select id="status" name="status" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                <option value="Terdaftar" <?= ($peserta['status'] == 'Terdaftar') ? 'selected' : '' ?>>Terdaftar</option>
                <option value="Pending" <?= ($peserta['status'] == 'Pending') ? 'selected' : '' ?>>Pending</option>
                <option value="Ditolak" <?= ($peserta['status'] == 'Ditolak') ? 'selected' : '' ?>>Ditolak</option>
            </select>
        </div>

        <div class="mb-4">
            <label for="catatan" class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
            <textarea id="catatan" name="catatan" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50"></textarea>
        </div>

        <div class="flex justify-end mt-6">
            <button type="button" onclick="window.history.back()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded mr-2">
                Batal
            </button>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>