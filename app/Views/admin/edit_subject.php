<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Edit Mata Pelajaran</h2>
        <p class="text-gray-600">ID Mata Pelajaran: <?= $mapel['mapel_id'] ?></p>
    </div>

    <?php if (session()->has('errors')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc pl-5">
                <?php foreach (session('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="/admin/mata-pelajaran/edit/<?= $mapel['mapel_id'] ?>" method="post">
        <?= csrf_field() ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="kode" class="block text-sm font-medium text-gray-700 mb-1">Kode Mata Pelajaran</label>
                <input type="text" placeholder="Kode Mata Pelajaran" id="kode" name="kode" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" value="<?= old('kode', $mapel['kode_mapel']) ?>">
                <?php if (session()->has('errors') && isset(session('errors')['kode_mapel'])): ?>
                    <p class="mt-1 text-sm text-red-600"><?= session('errors')['kode_mapel'] ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Mata Pelajaran</label>
                <input type="text" placeholder="Nama Mata Pelajaran" id="nama" name="nama" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" value="<?= old('nama', $mapel['nama_mapel']) ?>">
                <?php if (session()->has('errors') && isset(session('errors')['nama_mapel'])): ?>
                    <p class="mt-1 text-sm text-red-600"><?= session('errors')['nama_mapel'] ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="sks" class="block text-sm font-medium text-gray-700 mb-1">SKS</label>
                <input type="number" id="sks" name="sks" min="1" placeholder="1-6" max="6" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" value="<?= old('sks', $mapel['sks']) ?>">
                <?php if (session()->has('errors') && isset(session('errors')['sks'])): ?>
                    <p class="mt-1 text-sm text-red-600"><?= session('errors')['sks'] ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="jurusan" class="block text-sm font-medium text-gray-700 mb-1">Jurusan</label>
                <select id="jurusan" name="jurusan" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                    <option value="">Pilih Jurusan</option>
                    <?php foreach ($jurusan_list as $jurusan): ?>
                        <option value="<?= $jurusan['jurusan_id'] ?>" <?= old('jurusan', $selected_jurusan) == $jurusan['jurusan_id'] ? 'selected' : '' ?>><?= esc($jurusan['nama_jurusan']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="semester" class="block text-sm font-medium text-gray-700 mb-1">Semester</label>
                <select id="semester" name="semester" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                    <option value="">Pilih Semester</option>
                    <?php foreach ($semester_list as $semester): ?>
                        <option value="<?= $semester['semester_id'] ?>" <?= old('semester', $selected_semester) == $semester['semester_id'] ? 'selected' : '' ?>>
                            Semester <?= esc($semester['nama_semester']) ?> (<?= esc($semester['tahun_ajaran']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea placeholder="Deskripsi Mata Pelajaran" id="deskripsi" name="deskripsi" rows="4" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50"><?= old('deskripsi', $mapel['deskripsi']) ?></textarea>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="/admin/mata-pelajaran" class="text-sm font-semibold text-gray-700 hover:text-gray-900">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">Simpan Perubahan</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>