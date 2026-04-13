<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Edit Data Dosen</h2>
        <p class="text-gray-600">ID Dosen: <?= $teacherId ?></p>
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

    <form action="/admin/dosen/edit/<?= $teacherId ?>" method="post">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="nidn" class="block text-sm font-medium text-gray-700 mb-1">NIP</label>
                <input type="text" id="nidn" name="nidn" value="<?= old('nidn', $dosen['nip'] ?? '') ?>" required class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" value="<?= old('nama', $dosen['nama_lengkap'] ?? '') ?>" required class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="gelar_depan" class="block text-sm font-medium text-gray-700 mb-1">Gelar Depan</label>
                <input type="text" id="gelar_depan" name="gelar_depan" value="<?= old('gelar_depan', $dosen['gelar_depan'] ?? '') ?>" class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="gelar_belakang" class="block text-sm font-medium text-gray-700 mb-1">Gelar Belakang</label>
                <input type="text" id="gelar_belakang" name="gelar_belakang" value="<?= old('gelar_belakang', $dosen['gelar_belakang'] ?? '') ?>" class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email" value="<?= old('email', $dosen['email'] ?? '') ?>" required class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password (Kosongkan jika tidak ingin mengubah)</label>
                <input type="password" id="password" name="password" class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="fakultas" class="block text-sm font-medium text-gray-700 mb-1">Fakultas</label>
                <select id="fakultas" name="fakultas" required class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                    <option value="">Pilih Fakultas</option>
                    <?php foreach ($fakultas_list as $fakultas) : ?>
                        <option value="<?= $fakultas['fakultas_id'] ?>" <?= old('fakultas', $dosen['fakultas_id'] ?? '') == $fakultas['fakultas_id'] ? 'selected' : '' ?>>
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
                        <option value="<?= $jurusan['jurusan_id'] ?>" <?= old('jurusan', $dosen['jurusan_id'] ?? '') == $jurusan['jurusan_id'] ? 'selected' : '' ?>>
                            <?= esc($jurusan['nama_jurusan']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="spesialisasi" class="block text-sm font-medium text-gray-700 mb-1">Spesialisasi</label>
                <input type="text" id="spesialisasi" name="spesialisasi" value="<?= old('spesialisasi', $dosen['spesialisasi'] ?? '') ?>" class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?= old('tanggal_lahir', $dosen['tanggal_lahir'] ?? '') ?>" class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" required class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="L" <?= old('jenis_kelamin', $dosen['gender'] ?? '') == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="P" <?= old('jenis_kelamin', $dosen['gender'] ?? '') == 'P' ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50"><?= old('alamat', $dosen['alamat'] ?? '') ?></textarea>
            </div>

            <div>
                <label for="no_telepon" class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                <input type="text" id="no_telepon" name="no_telepon" value="<?= old('no_telepon', $dosen['no_telepon'] ?? '') ?>" class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select id="status" name="status" required class="w-full p-2 rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
                    <option value="aktif" <?= old('status', $dosen['status'] ?? '') == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="non-aktif" <?= old('status', $dosen['status'] ?? '') == 'non-aktif' ? 'selected' : '' ?>>Non-Aktif</option>
                </select>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="/admin/dosen" class="text-sm font-semibold text-gray-700 hover:text-gray-900">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">Simpan Perubahan</button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fakultasSelect = document.getElementById('fakultas');
        const jurusanSelect = document.getElementById('jurusan');

        // Fungsi untuk memuat jurusan berdasarkan fakultas
        async function loadJurusan(fakultasId) {
            if (!fakultasId) return;

            try {
                const response = await fetch(`/api/jurusan/by-fakultas/${fakultasId}`);
                if (response.ok) {
                    const data = await response.json();

                    // Hapus semua opsi jurusan kecuali opsi default
                    while (jurusanSelect.options.length > 1) {
                        jurusanSelect.remove(1);
                    }

                    // Tambahkan opsi jurusan baru
                    data.forEach(jurusan => {
                        const option = document.createElement('option');
                        option.value = jurusan.jurusan_id;
                        option.textContent = jurusan.nama_jurusan;

                        // Pilih jurusan yang sebelumnya dipilih
                        if (jurusan.jurusan_id == '<?= $dosen['jurusan_id'] ?? '' ?>') {
                            option.selected = true;
                        }

                        jurusanSelect.add(option);
                    });
                }
            } catch (error) {
                console.error('Error loading jurusan:', error);
            }
        }

        // Load jurusan saat halaman dimuat jika fakultas sudah dipilih
        if (fakultasSelect.value) {
            loadJurusan(fakultasSelect.value);
        }

        // Tambahkan event listener untuk perubahan fakultas
        fakultasSelect.addEventListener('change', function() {
            loadJurusan(this.value);
        });
    });
</script>
<?= $this->endSection() ?>