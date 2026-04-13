<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Edit Data Mahasiswa</h2>
        <p class="text-gray-600">NIM: <?= $mahasiswa['nim'] ?? '' ?></p>
    </div>

    <?php if (session()->has('errors')) : ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
            <h4 class="font-bold">Terdapat kesalahan input:</h4>
            <ul class="ml-4 list-disc">
                <?php foreach (session('errors') as $error) : ?>
                    <li><?= $error ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif ?>

    <form action="/admin/mahasiswa/edit/<?= $studentId ?>" method="post">
        <?= csrf_field() ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="nim" class="block text-sm font-medium text-gray-700 mb-1">NIM</label>
                <input type="text" id="nim" name="nim" value="<?= old('nim') ?? $mahasiswa['nim'] ?? '' ?>" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" value="<?= old('nama') ?? $mahasiswa['nama_lengkap'] ?? '' ?>" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email" value="<?= old('email') ?? $mahasiswa['email'] ?? '' ?>" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password (Kosongkan jika tidak ingin mengubah)</label>
                <input type="password" id="password" name="password" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="jurusan" class="block text-sm font-medium text-gray-700 mb-1">Jurusan</label>
                <select id="jurusan" name="jurusan" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                    <option value="">Pilih Jurusan</option>
                    <?php foreach ($jurusan_list as $jurusan) : ?>
                        <option value="<?= $jurusan['jurusan_id'] ?>" <?= (old('jurusan') ?? $mahasiswa['jurusan_id'] ?? '') == $jurusan['jurusan_id'] ? 'selected' : '' ?>>
                            <?= $jurusan['nama_jurusan'] ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <div>
                <label for="angkatan" class="block text-sm font-medium text-gray-700 mb-1">Angkatan</label>
                <select id="angkatan" name="angkatan" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                    <option value="">Pilih Angkatan</option>
                    <?php
                    $currentYear = date('Y');
                    for ($year = $currentYear; $year >= $currentYear - 10; $year--) :
                    ?>
                        <option value="<?= $year ?>" <?= (old('angkatan') ?? $mahasiswa['angkatan'] ?? '') == $year ? 'selected' : '' ?>>
                            <?= $year ?>
                        </option>
                    <?php endfor ?>
                </select>
            </div>

            <div>
                <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?= old('tanggal_lahir') ?? $mahasiswa['tanggal_lahir'] ?? '' ?>" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="L" <?= (old('jenis_kelamin') ?? $mahasiswa['gender'] ?? '') == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="P" <?= (old('jenis_kelamin') ?? $mahasiswa['gender'] ?? '') == 'P' ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>

            <div>
                <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50"><?= old('alamat') ?? $mahasiswa['alamat'] ?? '' ?></textarea>
            </div>

            <div>
                <label for="no_telepon" class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                <input type="text" id="no_telepon" name="no_telepon" value="<?= old('no_telepon') ?? $mahasiswa['no_telepon'] ?? '' ?>" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>


        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="/admin/mahasiswa" class="text-sm font-semibold text-gray-700 hover:text-gray-900">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">Simpan Perubahan</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>