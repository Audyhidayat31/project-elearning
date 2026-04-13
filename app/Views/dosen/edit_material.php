<?= $this->extend('dosen_class_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Edit Materi Pembelajaran</h2>

    <?php if (session()->has('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?= session('error') ?></span>
        </div>
    <?php endif; ?>

    <form id="edit-material-form" action="<?= base_url('dosen/list-kelas/' . $kelas_id . '/materi/update/' . $materi['materi_id']) ?>" method="post" enctype="multipart/form-data">
        <!-- Informasi Materi -->
        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 mb-6">
            <h3 class="text-lg font-semibold mb-3">Informasi Materi</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="judul">Judul Materi</label>
                    <input type="text" id="judul" name="judul" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" value="<?= esc($materi['judul']) ?>" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mata Kuliah</label>
                    <input type="text" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" value="<?= isset($materi['nama_mapel']) ? esc($materi['nama_mapel']) : 'Mata Kuliah' ?>" disabled>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                    <input type="text" class="w-full p-1.5 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" value="<?= isset($materi['kelas_id']) ? $materi['kelas_id'] : $kelas_id ?>" disabled>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="pertemuan_ke">Pertemuan</label>
                    <select id="pertemuan_ke" name="pertemuan_ke" class="w-full p-1.5 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" required>
                        <?php if (isset($pertemuan_list) && is_array($pertemuan_list)): ?>
                            <?php foreach ($pertemuan_list as $pertemuan): ?>
                                <option value="<?= $pertemuan['pertemuan_ke'] ?>" <?= $pertemuan['pertemuan_ke'] == $materi['pertemuan_ke'] ? 'selected' : '' ?>>
                                    Pertemuan <?= $pertemuan['pertemuan_ke'] ?>
                                </option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <?php for ($i = 1; $i <= 16; $i++): ?>
                                <option value="<?= $i ?>" <?= $i == $materi['pertemuan_ke'] ? 'selected' : '' ?>>
                                    Pertemuan <?= $i ?>
                                </option>
                            <?php endfor; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 p-1.5" rows="2"><?= esc($materi['deskripsi'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <!-- File Materi -->
        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-6">
            <h3 class="text-lg font-semibold mb-3">File Materi</h3>
            <?php if (isset($materi['file_path']) && !empty($materi['file_path'])): ?>
                <div class="flex items-center mb-4">
                    <div class="mr-4">
                        <svg class="h-12 w-12 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <div class="text-sm font-medium"><?= basename($materi['file_path']) ?></div>
                        <div class="text-xs text-gray-500">
                            <?= isset($file_size) ? $file_size : '0' ?> MB •
                            Diunggah <?= date('j F Y', strtotime($materi['tanggal_upload'])) ?>
                        </div>
                    </div>
                    <div>
                        <a href="<?= base_url($materi['file_path']) ?>" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm font-medium mr-2">Lihat</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 p-3 rounded mb-4">
                    Tidak ada file materi yang tersedia.
                </div>
            <?php endif; ?>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1" for="file_materi">Ganti File (opsional)</label>
                <input type="file" id="file_materi" name="file_materi" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <p class="mt-1 text-xs text-gray-500">Unggah file PDF, PPTX, atau DOCX (maksimal 10MB)</p>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex justify-end space-x-2">
            <button type="button" id="btn-delete" class="bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded">
                Hapus Materi
            </button>
            <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/materi') ?>" class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded">
                Batal
            </a>
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<!-- Modal Konfirmasi Hapus -->
<div id="modal-delete" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-bold mb-4">Konfirmasi Hapus</h3>
        <p class="mb-6">Apakah Anda yakin ingin menghapus materi ini? Tindakan ini tidak dapat dibatalkan.</p>
        <div class="flex justify-end space-x-2">
            <button id="btn-cancel-delete" class="bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 px-4 rounded">Batal</button>
            <form id="form-delete" action="<?= base_url('dosen/list-kelas/' . $kelas_id . '/materi/delete/' . $materi['materi_id']) ?>" method="post">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded">Hapus</button>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Form submit dengan AJAX
        const editForm = document.getElementById('edit-material-form');
        if (editForm) {
            editForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(this);

                fetch(this.action, {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            window.location.href = data.redirect || window.location.href;
                        } else {
                            alert('Error: ' + (data.message || 'Terjadi kesalahan'));
                            console.error(data.errors);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat memperbarui materi.');
                    });
            });
        }

        // Modal konfirmasi hapus
        const modal = document.getElementById('modal-delete');
        const openModalBtn = document.getElementById('btn-delete');
        const cancelBtn = document.getElementById('btn-cancel-delete');
        const formDelete = document.getElementById('form-delete');

        openModalBtn.addEventListener('click', function() {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });

        cancelBtn.addEventListener('click', function() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        });

        formDelete.addEventListener('submit', function(e) {
            e.preventDefault();

            fetch(this.action, {
                    method: 'POST'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        window.location.href = data.redirect || window.location.href;
                    } else {
                        alert('Error: ' + (data.message || 'Terjadi kesalahan'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menghapus materi.');
                });
        });
    });
</script>
<?= $this->endSection() ?>