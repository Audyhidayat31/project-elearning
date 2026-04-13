<?= $this->extend('dosen_class_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Buat Pertemuan Baru</h2>

    <!-- Breadcrumb -->
    <nav class="mb-6 text-sm">
        <ol class="flex items-center space-x-2">
            <li><a href="<?= base_url('dosen/list-kelas') ?>" class="text-blue-500 hover:underline">Daftar Kelas</a></li>
            <li><span class="text-gray-500 mx-1">/</span></li>
            <li><a href="<?= base_url('dosen/list-kelas/' . $kelas_id) ?>" class="text-blue-500 hover:underline">Detail Kelas</a></li>
            <li><span class="text-gray-500 mx-1">/</span></li>
            <li><a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/absensi') ?>" class="text-blue-500 hover:underline">Absensi</a></li>
            <li><span class="text-gray-500 mx-1">/</span></li>
            <li class="text-gray-700">Buat Pertemuan</li>
        </ol>
    </nav>

    <!-- Info Mata Kuliah -->
    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 mb-6">
        <h3 class="text-lg font-semibold"><?= isset($jadwal['nama_mapel']) ? $jadwal['nama_mapel'] : 'Mata Kuliah' ?></h3>
        <p class="text-sm text-gray-600">Kelas: <?= isset($jadwal['nama_kelas']) ? $jadwal['nama_kelas'] : '-' ?></p>
        <p class="text-sm text-gray-600">Jadwal: <?= isset($jadwal['hari']) ? $jadwal['hari'] : '-' ?>, <?= isset($jadwal['jam_mulai']) ? $jadwal['jam_mulai'] : '-' ?> - <?= isset($jadwal['jam_selesai']) ? $jadwal['jam_selesai'] : '-' ?></p>
    </div>

    <!-- Form Pertemuan Baru -->
    <div class="bg-white rounded-lg border p-6 mb-6">
        <h3 class="text-lg font-semibold mb-4">Form Pertemuan</h3>

        <?php if (session()->has('errors')): ?>
            <div class="bg-red-50 border border-red-200 text-red-800 p-4 mb-4 rounded-lg">
                <ul class="list-disc pl-5">
                    <?php foreach (session('errors') as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (session()->has('success')): ?>
            <div class="bg-green-50 border border-green-200 text-green-800 p-4 mb-4 rounded-lg">
                <?= session('success') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('dosen/list-kelas/' . $kelas_id . '/absensi/create') ?>" method="post">
            <div class="mb-4">
                <label for="pertemuan_ke" class="block text-sm font-medium text-gray-700 mb-1">Pertemuan Ke</label>
                <input type="number" id="pertemuan_ke" name="pertemuan_ke" min="1" max="16" value="<?= isset($nextPertemuanKe) ? $nextPertemuanKe : old('pertemuan_ke') ?>" required class="rounded-md shadow-sm border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 block w-full">
                <p class="text-sm text-gray-500 mt-1">Masukkan nomor pertemuan (1-16)</p>
            </div>

            <div class="mb-4">
                <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pertemuan</label>
                <input type="date" id="tanggal" name="tanggal" required value="<?= old('tanggal') ?? date('Y-m-d') ?>" class="rounded-md shadow-sm border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 block w-full">
                <p class="text-sm text-gray-500 mt-1">Pilih tanggal pertemuan</p>
            </div>

            <div class="flex justify-between items-center mt-6">
                <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/absensi') ?>" class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded">Batal</a>
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded">Simpan Pertemuan</button>
            </div>
        </form>
    </div>

    <!-- Info Penggunaan -->
    <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
        <h4 class="font-semibold mb-2">Informasi Penggunaan</h4>
        <ul class="list-disc pl-5 text-sm text-gray-700 space-y-1">
            <li>Pertemuan yang dibuat akan memiliki status <b>Tidak Aktif</b> secara default</li>
            <li>Aktivasi absensi dapat dilakukan setelah pertemuan dibuat</li>
            <li>Maksimal 16 pertemuan per semester untuk setiap kelas</li>
            <li>Pastikan tanggal pertemuan sudah sesuai</li>
        </ul>
    </div>
</div>
<?= $this->endSection() ?>