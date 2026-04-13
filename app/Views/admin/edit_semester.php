<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Edit Semester</h2>
        <p class="text-gray-600">ID Semester: <?= $semesterId ?></p>
    </div>

    <!-- Tampilkan pesan error jika ada -->
    <?php if (session()->has('errors')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul>
                <?php foreach (session('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="/admin/semester/edit/<?= $semesterId ?>" method="post">
        <?= csrf_field() ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="nama_semester" class="block text-sm font-medium text-gray-700 mb-1">Nama Semester</label>
                <select id="nama_semester" name="nama_semester" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                    <option value="">Pilih Semester</option>
                    <option value="Ganjil" <?= (isset($semester['nama_semester']) && $semester['nama_semester'] == 'Ganjil') ? 'selected' : '' ?>>Ganjil</option>
                    <option value="Genap" <?= (isset($semester['nama_semester']) && $semester['nama_semester'] == 'Genap') ? 'selected' : '' ?>>Genap</option>
                </select>
            </div>

            <div>
                <label for="tahun_ajaran" class="block text-sm font-medium text-gray-700 mb-1">Tahun Ajaran</label>
                <select id="tahun_ajaran" name="tahun_ajaran" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                    <option value="">Pilih Tahun Ajaran</option>
                    <option value="2022/2023" <?= (isset($semester['tahun_ajaran']) && $semester['tahun_ajaran'] == '2022/2023') ? 'selected' : '' ?>>2022/2023</option>
                    <option value="2023/2024" <?= (isset($semester['tahun_ajaran']) && $semester['tahun_ajaran'] == '2023/2024') ? 'selected' : '' ?>>2023/2024</option>
                    <option value="2024/2025" <?= (isset($semester['tahun_ajaran']) && $semester['tahun_ajaran'] == '2024/2025') ? 'selected' : '' ?>>2024/2025</option>
                    <option value="2025/2026" <?= (isset($semester['tahun_ajaran']) && $semester['tahun_ajaran'] == '2025/2026') ? 'selected' : '' ?>>2025/2026</option>
                </select>
            </div>

            <div>
                <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="<?= isset($semester['tanggal_mulai']) ? $semester['tanggal_mulai'] : '' ?>" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai</label>
                <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="<?= isset($semester['tanggal_selesai']) ? $semester['tanggal_selesai'] : '' ?>" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select id="status" name="status" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                    <option value="aktif" <?= (isset($semester['status']) && $semester['status'] == 'aktif') ? 'selected' : '' ?>>Aktif</option>
                    <option value="tidak_aktif" <?= (isset($semester['status']) && $semester['status'] == 'tidak_aktif') ? 'selected' : '' ?>>Tidak Aktif</option>
                </select>
            </div>

            <div>
                <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                <textarea id="keterangan" name="keterangan" rows="3" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">Semester Ganjil tahun ajaran 2023/2024</textarea>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="/admin/semester" class="text-sm font-semibold text-gray-700 hover:text-gray-900">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">Simpan Perubahan</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>