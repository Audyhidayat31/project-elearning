<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Tambah Fakultas/Jurusan Baru</h2>
        <p class="text-gray-600">Isi formulir berikut untuk menambahkan fakultas/jurusan baru</p>
    </div>

    <form action="/admin/fakultas/add" method="post">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="kode_fakultas" class="block text-sm font-medium text-gray-700 mb-1">Kode Fakultas</label>
                <input type="text" id="kode_fakultas" name="kode_fakultas" placeholder="Contoh: FTI" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="nama_fakultas" class="block text-sm font-medium text-gray-700 mb-1">Nama Fakultas</label>
                <input type="text" id="nama_fakultas" name="nama_fakultas" placeholder="Contoh: Fakultas Teknologi Informasi" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="nama_jurusan" class="block text-sm font-medium text-gray-700 mb-1">Nama Jurusan</label>
                <input type="text" id="nama_jurusan" name="nama_jurusan" placeholder="Contoh: Teknik Informatika" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>

            <div>
                <label for="kode_jurusan" class="block text-sm font-medium text-gray-700 mb-1">Kode Jurusan</label>
                <input type="text" id="kode_jurusan" name="kode_jurusan" placeholder="Contoh: TI" required class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50">
            </div>





            <div class="md:col-span-2">
                <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" placeholder="Deskripsi fakultas/jurusan" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50"></textarea>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="/admin/fakultas" class="text-sm font-semibold text-gray-700 hover:text-gray-900">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">Simpan</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>