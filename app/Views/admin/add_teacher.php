<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Tambah Dosen Baru</h2>
        <p class="text-gray-600">Isi formulir berikut untuk menambahkan dosen baru</p>
    </div>

    <?php if (session()->has('errors')) : ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                <?php foreach (session('errors') as $error) : ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="/admin/dosen/add" method="post">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="nidn" class="block text-sm font-medium text-gray-700 mb-1">NIP</label>
                <input type="text" id="nidn" placeholder="Masukkan NIP" name="nidn" value="<?= old('nidn') ?>" required class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" id="nama" placeholder="Masukkan Nama Lengkap" name="nama" value="<?= old('nama') ?>" required class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="gelar_depan" class="block text-sm font-medium text-gray-700 mb-1">Gelar Depan</label>
                <input type="text" id="gelar_depan" placeholder="Masukkan Gelar Depan (Dr.)" name="gelar_depan" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="gelar_belakang" class="block text-sm font-medium text-gray-700 mb-1">Gelar Belakang</label>
                <input type="text" id="gelar_belakang" placeholder="Masukkan Gelar Belakang (M.Kom)" name="gelar_belakang" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" id="email" placeholder="Masukkan Email" name="email" value="<?= old('email') ?>" required class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" id="password" placeholder="Masukkan Password" name="password" required class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="fakultas" class="block text-sm font-medium text-gray-700 mb-1">Fakultas</label>
                <select id="fakultas" name="fakultas" required class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                    <option value="">Pilih Fakultas</option>
                    <?php foreach ($fakultas_list as $fakultas) : ?>
                        <option value="<?= $fakultas['fakultas_id'] ?>" <?= old('fakultas') == $fakultas['fakultas_id'] ? 'selected' : '' ?>>
                            <?= esc($fakultas['nama_fakultas']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="jurusan" class="block text-sm font-medium text-gray-700 mb-1">Jurusan</label>
                <select id="jurusan" name="jurusan" required class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                    <option value="">Pilih Jurusan</option>
                    <?php foreach ($jurusan_list as $jurusan) : ?>
                        <option value="<?= $jurusan['jurusan_id'] ?>" data-fakultas="<?= $jurusan['fakultas_id'] ?>" <?= old('jurusan') == $jurusan['jurusan_id'] ? 'selected' : '' ?> class="jurusan-option">
                            <?= esc($jurusan['nama_jurusan']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="spesialisasi" class="block text-sm font-medium text-gray-700 mb-1">Spesialisasi</label>
                <input type="text" id="spesialisasi" placeholder="Masukkan Spesialisasi" name="spesialisasi" value="<?= old('spesialisasi') ?>" class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                <input type="date" id="tanggal_lahir" placeholder="Masukkan Tanggal Lahir" name="tanggal_lahir" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                <textarea id="alamat" placeholder="Masukkan Alamat" name="alamat" rows="3" class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50"><?= old('alamat') ?></textarea>
            </div>

            <div>
                <label for="no_telepon" class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                <input type="text" id="no_telepon" placeholder="Masukkan No. Telepon" name="no_telepon" value="<?= old('no_telepon') ?>" class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select id="status" name="status" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                    <option value="aktif">Aktif</option>
                    <option value="non-aktif">Non-Aktif</option>
                </select>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="/admin/dosen" class="text-sm font-semibold text-gray-700 hover:text-gray-900">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">Simpan</button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fakultasSelect = document.getElementById('fakultas');
        const jurusanSelect = document.getElementById('jurusan');
        const jurusanOptions = document.querySelectorAll('.jurusan-option');

        // Filter jurusan berdasarkan fakultas yang dipilih
        function filterJurusan() {
            const selectedFakultas = fakultasSelect.value;

            // Sembunyikan semua opsi jurusan terlebih dahulu
            jurusanOptions.forEach(option => {
                option.style.display = 'none';
            });

            // Tampilkan opsi jurusan yang sesuai dengan fakultas yang dipilih
            if (selectedFakultas) {
                jurusanOptions.forEach(option => {
                    if (option.dataset.fakultas === selectedFakultas) {
                        option.style.display = 'block';
                    }
                });
            }

            // Reset pilihan jurusan
            jurusanSelect.value = '';
        }

        // Panggil fungsi filter saat halaman dimuat
        filterJurusan();

        // Tambahkan event listener untuk perubahan fakultas
        fakultasSelect.addEventListener('change', filterJurusan);
    });
</script>
<?= $this->endSection() ?>