<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="mb-6">
        <a href="/admin/jadwal" class="text-blue-600 hover:text-blue-800 flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
            </svg>
            Kembali ke Daftar Jadwal
        </a>
    </div>

    <h2 class="text-2xl font-bold mb-6">Edit Jadwal</h2>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?= session()->getFlashdata('error') ?></span>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')) : ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <ul class="list-disc list-inside">
                <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="/admin/jadwal/edit/<?= $scheduleId ?>" method="post">
        <?= csrf_field() ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Mata Pelajaran</label>
                <select id="subject" name="subject" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" required>
                    <option value="">Pilih Mata Pelajaran</option>
                    <?php foreach ($mapel_list as $mapel) : ?>
                        <option value="<?= $mapel['mapel_id'] ?>" <?= (old('subject') ? old('subject') : $jadwal['mapel_id']) == $mapel['mapel_id'] ? 'selected' : '' ?>>
                            <?= $mapel['kode_mapel'] ?> - <?= $mapel['nama_mapel'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="teacher" class="block text-sm font-medium text-gray-700 mb-1">Dosen Pengajar</label>
                <select id="teacher" name="teacher" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" required>
                    <option value="">Pilih Dosen</option>
                    <?php foreach ($dosen_list as $dosen) : ?>
                        <option value="<?= $dosen['dosen_id'] ?>" <?= (old('teacher') ? old('teacher') : $jadwal['dosen_id']) == $dosen['dosen_id'] ? 'selected' : '' ?>>
                            <?= $dosen['gelar_depan'] ? $dosen['gelar_depan'] . ' ' : '' ?><?= $dosen['nama_lengkap'] ?><?= $dosen['gelar_belakang'] ? ', ' . $dosen['gelar_belakang'] : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset(session('errors')['dosen_id'])) : ?>
                    <p class="text-red-500 text-sm mt-1"><?= session('errors')['dosen_id'] ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="class" class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                <select id="class" name="class" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" required>
                    <option value="">Pilih Kelas</option>
                    <?php foreach ($kelas_list as $kelas) : ?>
                        <option value="<?= $kelas['kelas_id'] ?>" <?= (old('class') ? old('class') : $jadwal['kelas_id']) == $kelas['kelas_id'] ? 'selected' : '' ?>>
                            <?= $kelas['nama_kelas'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset(session('errors')['kelas_id'])) : ?>
                    <p class="text-red-500 text-sm mt-1"><?= session('errors')['kelas_id'] ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="room" class="block text-sm font-medium text-gray-700 mb-1">Ruangan</label>
                <select id="room" name="room" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" required>
                    <option value="">Pilih Ruangan</option>
                    <?php foreach ($ruangan_list as $ruangan) : ?>
                        <option value="<?= $ruangan['ruangan_id'] ?>" <?= (old('room') ? old('room') : $jadwal['ruangan_id']) == $ruangan['ruangan_id'] ? 'selected' : '' ?>>
                            <?= $ruangan['kode_ruangan'] ?> - <?= $ruangan['nama_ruangan'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset(session('errors')['ruangan_id'])) : ?>
                    <p class="text-red-500 text-sm mt-1"><?= session('errors')['ruangan_id'] ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="day" class="block text-sm font-medium text-gray-700 mb-1">Hari</label>
                <select id="day" name="day" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" required>
                    <option value="">Pilih Hari</option>
                    <option value="Senin" <?= (old('day') ? old('day') : $jadwal['hari']) == 'Senin' ? 'selected' : '' ?>>Senin</option>
                    <option value="Selasa" <?= (old('day') ? old('day') : $jadwal['hari']) == 'Selasa' ? 'selected' : '' ?>>Selasa</option>
                    <option value="Rabu" <?= (old('day') ? old('day') : $jadwal['hari']) == 'Rabu' ? 'selected' : '' ?>>Rabu</option>
                    <option value="Kamis" <?= (old('day') ? old('day') : $jadwal['hari']) == 'Kamis' ? 'selected' : '' ?>>Kamis</option>
                    <option value="Jumat" <?= (old('day') ? old('day') : $jadwal['hari']) == 'Jumat' ? 'selected' : '' ?>>Jumat</option>
                    <option value="Sabtu" <?= (old('day') ? old('day') : $jadwal['hari']) == 'Sabtu' ? 'selected' : '' ?>>Sabtu</option>
                </select>
            </div>

            <div>
                <label for="semester" class="block text-sm font-medium text-gray-700 mb-1">Semester</label>
                <select id="semester" name="semester" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" required>
                    <option value="">Pilih Semester</option>
                    <?php foreach ($semester_list as $semester) : ?>
                        <option value="<?= $semester['semester_id'] ?>" <?= (old('semester') ? old('semester') : $jadwal['semester_id']) == $semester['semester_id'] ? 'selected' : '' ?>>
                            Semester <?= $semester['nama_semester'] ?> <?= $semester['tahun_ajaran'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="start_time" class="block text-sm font-medium text-gray-700 mb-1">Waktu Mulai</label>
                <input type="time" id="start_time" name="start_time" value="<?= old('start_time') ?? (substr($jadwal['jam_mulai'], 0, 5) ?? '') ?>" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" required>
            </div>

            <div>
                <label for="end_time" class="block text-sm font-medium text-gray-700 mb-1">Waktu Selesai</label>
                <input type="time" id="end_time" name="end_time" value="<?= old('end_time') ?? (substr($jadwal['jam_selesai'], 0, 5) ?? '') ?>" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" required>
            </div>
        </div>

        <div class="mt-8">
            <div class="flex justify-end space-x-2">
                <a href="/admin/jadwal" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Batal</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Simpan Perubahan</button>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>