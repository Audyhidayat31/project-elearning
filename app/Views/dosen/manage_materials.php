<?= $this->extend('dosen_class_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Kelola Materi Pembelajaran</h2>

    <!-- Upload Materi Baru -->
    <div class="mb-6 bg-blue-50 p-4 rounded-lg border border-blue-200">
        <h3 class="text-lg font-semibold mb-3">Unggah Materi Baru</h3>
        <form id="upload-materi-form" action="<?= base_url('dosen/list-kelas/' . $kelas_id . '/materi/add') ?>" method="post" enctype="multipart/form-data">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="judul">Judul Materi</label>
                    <input type="text" id="judul" name="judul" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" placeholder="Contoh: Pengenalan HTML dan CSS" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="pertemuan_ke">Pertemuan</label>
                    <select id="pertemuan_ke" name="pertemuan_ke" class="w-full p-1.5 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" required>
                        <?php if (isset($pertemuan_list) && is_array($pertemuan_list)): ?>
                            <?php foreach ($pertemuan_list as $pertemuan): ?>
                                <option value="<?= $pertemuan['pertemuan_ke'] ?>">Pertemuan <?= $pertemuan['pertemuan_ke'] ?></option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <?php for ($i = 1; $i <= 16; $i++): ?>
                                <option value="<?= $i ?>">Pertemuan <?= $i ?></option>
                            <?php endfor; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" class="w-full p-1.5 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" rows="2" placeholder="Deskripsi singkat tentang materi"></textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="file_materi">File Materi (PDF/DOCX/PPTX)</label>
                    <div class="flex items-center">
                        <input type="file" id="file_materi" name="file_materi" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Format yang diizinkan: PDF, DOCX, PPTX. Max size: 10MB</p>
                </div>
            </div>
            <div class="mt-4 text-right">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-6 rounded">
                    Unggah Materi
                </button>
            </div>
        </form>
    </div>

    <!-- Alert Message -->
    <?php if (session()->has('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?= session('success') ?></span>
        </div>
    <?php endif; ?>

    <?php if (session()->has('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?= session('error') ?></span>
        </div>
    <?php endif; ?>

    <!-- Daftar Materi -->
    <div class="bg-white rounded-lg border mb-6">
        <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
            <h3 class="font-semibold">Daftar Materi - <?= isset($mapel['nama_mapel']) ? esc($mapel['nama_mapel']) : 'Mata Kuliah' ?> (<?= isset($kelas['nama_kelas']) ? esc($kelas['nama_kelas']) : 'Kelas' ?>)</h3>
            <div class="flex items-center">
                <input type="text" id="search-materi" placeholder="Cari materi..." class="rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 text-sm mr-2">
                <button id="btn-search" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1 rounded text-sm">Cari</button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pertemuan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Unggah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="materi-list">
                    <?php if (isset($materi_list) && count($materi_list) > 0): ?>
                        <?php $i = 1;
                        foreach ($materi_list as $materi): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $i++ ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium"><?= esc($materi['judul']) ?></div>
                                    <div class="text-xs text-gray-500"><?= esc($materi['deskripsi'] ?? '-') ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Pertemuan <?= $materi['pertemuan_ke'] ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= date('j F Y', strtotime($materi['tanggal_upload'])) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                                    <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/materi/lihat/' . $materi['materi_id']) ?>" class="text-blue-600 hover:text-blue-900">Lihat</a>
                                    <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/materi/edit/' . $materi['materi_id']) ?>" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                    <button class="text-red-600 hover:text-red-900 btn-delete" data-id="<?= $materi['materi_id'] ?>">Hapus</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada materi</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if (isset($materi_list) && count($materi_list) > 0): ?>
            <div class="p-3 bg-gray-50 flex items-center justify-between">
                <div class="text-sm text-gray-500">Menampilkan <?= count($materi_list) ?> materi</div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div id="modal-delete" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-bold mb-4">Konfirmasi Hapus</h3>
        <p class="mb-6">Apakah Anda yakin ingin menghapus materi ini? Tindakan ini tidak dapat dibatalkan.</p>
        <div class="flex justify-end space-x-2">
            <button id="btn-cancel-delete" class="bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 px-4 rounded">Batal</button>
            <form id="form-delete" action="" method="post">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded">Hapus</button>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Form submit dengan AJAX
        const uploadForm = document.getElementById('upload-materi-form');
        if (uploadForm) {
            uploadForm.addEventListener('submit', function(e) {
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
                        alert('Terjadi kesalahan saat mengunggah materi.');
                    });
            });
        }

        // Konfirmasi hapus
        const modal = document.getElementById('modal-delete');
        const deleteButtons = document.querySelectorAll('.btn-delete');
        const cancelButton = document.getElementById('btn-cancel-delete');
        const formDelete = document.getElementById('form-delete');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const materiId = this.getAttribute('data-id');
                formDelete.action = `<?= base_url('dosen/list-kelas/' . $kelas_id . '/materi/delete/') ?>${materiId}`;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
        });

        cancelButton.addEventListener('click', function() {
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

        // Pencarian materi
        const searchInput = document.getElementById('search-materi');
        const searchButton = document.getElementById('btn-search');
        const materiList = document.getElementById('materi-list');

        if (searchButton && searchInput) {
            searchButton.addEventListener('click', function() {
                const query = searchInput.value.toLowerCase();
                const rows = materiList.querySelectorAll('tr');

                rows.forEach(row => {
                    const title = row.querySelector('td:nth-child(2) div:first-child');
                    const desc = row.querySelector('td:nth-child(2) div:last-child');

                    if (!title) return;

                    const titleText = title.textContent.toLowerCase();
                    const descText = desc ? desc.textContent.toLowerCase() : '';

                    if (titleText.includes(query) || descText.includes(query)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });

            // Reset pencarian saat input kosong
            searchInput.addEventListener('input', function() {
                if (this.value === '') {
                    const rows = materiList.querySelectorAll('tr');
                    rows.forEach(row => {
                        row.style.display = '';
                    });
                }
            });
        }
    });
</script>
<?= $this->endSection() ?>