<?= $this->extend('dosen_class_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <!-- Buat Tugas Baru -->
    <div class="mb-6 bg-purple-50 p-4 rounded-lg border border-purple-200">
        <h3 class="text-lg font-semibold mb-3">Buat Tugas Baru</h3>
        <form id="form-create-assignment" action="<?= base_url('dosen/list-kelas/' . $kelas_id . '/tugas/simpan') ?>" method="post" enctype="multipart/form-data">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">Judul Tugas <span class="text-red-600">*</span></label>
                    <input type="text" id="judul" name="judul" class="w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200" placeholder="Contoh: Project Website Portfolio" required>
                </div>
                <div>
                    <label for="jenis_tugas" class="block text-sm font-medium text-gray-700 mb-1">Jenis Tugas <span class="text-red-600">*</span></label>
                    <select id="jenis_tugas" name="jenis_tugas" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200" required>
                        <option value="">Pilih Jenis Tugas</option>
                        <option value="Tugas Individu">Tugas Individu</option>
                        <option value="Tugas Kelompok">Tugas Kelompok</option>
                        <option value="Quiz">Quiz</option>
                        <option value="UTS">UTS</option>
                        <option value="UAS">UAS</option>
                    </select>
                </div>
                <div>
                    <label for="deadline" class="block text-sm font-medium text-gray-700 mb-1">Deadline <span class="text-red-600">*</span></label>
                    <input type="datetime-local" id="deadline" name="deadline" class="w-full p-1.5 rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200" required>
                </div>
                <div>
                    <label for="max_score" class="block text-sm font-medium text-gray-700 mb-1">Nilai Maksimal <span class="text-red-600">*</span></label>
                    <input type="number" id="max_score" name="max_score" min="1" max="100" value="100" class="w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200" required>
                </div>
                <div class="md:col-span-2">
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Tugas</label>
                    <textarea id="deskripsi" name="deskripsi" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200" rows="3" placeholder="Jelaskan detail tugas, kriteria penilaian, dan instruksi pengumpulan"></textarea>
                </div>
                <div class="md:col-span-2">
                    <label for="instructions" class="block text-sm font-medium text-gray-700 mb-1">Instruksi Pengerjaan</label>
                    <textarea id="instructions" name="instructions" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200" rows="3" placeholder="Berikan petunjuk step-by-step untuk mengerjakan tugas"></textarea>
                </div>
                <div>
                    <label for="attachment" class="block text-sm font-medium text-gray-700 mb-1">File Attachment <span class="text-red-600">*</span></label>
                    <div class="flex items-center">
                        <input type="file" id="attachment" name="attachment" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100" required>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Format yang diizinkan: PDF, ZIP, DOCX (Max 10MB)</p>
                </div>
            </div>
            <div class="mt-4 text-right">
                <button type="submit" id="btn-create-assignment" class="bg-purple-600 hover:bg-purple-700 text-white py-2 px-6 rounded">
                    Buat Tugas
                </button>
            </div>
        </form>
        <div id="error-container" class="mt-4 hidden bg-red-50 p-3 rounded border border-red-200">
            <ul id="error-list" class="text-xs text-red-600"></ul>
        </div>
    </div>

    <!-- Daftar Tugas -->
    <div class="bg-white rounded-lg border mb-6">
        <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
            <h3 class="font-semibold">Daftar Tugas - <?= isset($mapel['nama_mapel']) ? $mapel['nama_mapel'] : 'Mata Kuliah' ?> (<?= isset($kelas['nama_kelas']) ? $kelas['nama_kelas'] : 'Kelas' ?>)</h3>
            <div class="flex items-center">
                <input type="text" id="search-tugas" placeholder="Cari tugas..." class="rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 text-sm mr-2">
                <button id="btn-search" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1 rounded text-sm">Cari</button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deadline</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dikumpulkan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="tugas-table-body">
                    <?php if (empty($assignments)) : ?>
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">Belum ada tugas yang dibuat</td>
                        </tr>
                    <?php else : ?>
                        <?php $no = 1;
                        foreach ($assignments as $assignment) : ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $no++ ?></td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium"><?= esc($assignment['judul']) ?></div>
                                    <div class="text-xs text-gray-500">Max: <?= $assignment['max_score'] ?? 100 ?> poin</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= esc($assignment['jenis_tugas'] ?? '-') ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= date('d M Y H:i', strtotime($assignment['deadline'])) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if ($assignment['status'] === 'Aktif') : ?>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                                    <?php elseif ($assignment['status'] === 'Selesai') : ?>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Selesai</span>
                                    <?php else : ?>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Mendatang</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php
                                    $submitted = ($assignment['submission_stats']['submitted'] ?? 0) +
                                        ($assignment['submission_stats']['late'] ?? 0) +
                                        ($assignment['submission_stats']['graded'] ?? 0);
                                    $total = $jumlah_mahasiswa;
                                    echo $submitted . '/' . $total;
                                    ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                                    <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/tugas/lihat/' . $assignment['assignment_id']) ?>" class="text-blue-600 hover:text-blue-900">Lihat</a>
                                    <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/tugas/edit/' . $assignment['assignment_id']) ?>" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                    <button data-id="<?= $assignment['assignment_id'] ?>" class="text-red-600 hover:text-red-900 btn-delete-tugas">Hapus</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="p-3 bg-gray-50 flex items-center justify-between">
            <div class="text-sm text-gray-500">Menampilkan <?= count($assignments) ?> tugas</div>
        </div>
    </div>
</div>

<!-- Modal konfirmasi hapus -->
<div id="modal-delete" class="fixed inset-0 z-50 hidden overflow-auto bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg max-w-md mx-auto">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Konfirmasi Hapus</h3>
        <p class="text-gray-600 mb-4">Anda yakin ingin menghapus tugas ini? Tindakan ini tidak dapat dibatalkan.</p>

        <div class="flex justify-end space-x-2">
            <button id="btn-cancel-delete" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">Batal</button>
            <button id="btn-confirm-delete" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Hapus</button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle form submission
        const form = document.getElementById('form-create-assignment');
        const errorContainer = document.getElementById('error-container');
        const errorList = document.getElementById('error-list');

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // Clear previous errors
            errorContainer.classList.add('hidden');
            errorList.innerHTML = '';

            // Client-side validation
            const judul = document.getElementById('judul').value.trim();
            const jenis = document.getElementById('jenis_tugas').value;
            const deadline = document.getElementById('deadline').value;
            const maxScore = document.getElementById('max_score').value;
            const attachment = document.getElementById('attachment').files[0];

            let valid = true;
            let errors = [];

            if (judul.length < 3) {
                valid = false;
                errors.push('Judul tugas minimal 3 karakter');
            }

            if (!jenis) {
                valid = false;
                errors.push('Pilih jenis tugas');
            }

            if (!deadline) {
                valid = false;
                errors.push('Tentukan deadline tugas');
            }

            if (!maxScore || maxScore < 1 || maxScore > 100) {
                valid = false;
                errors.push('Nilai maksimal harus antara 1-100');
            }

            if (!attachment) {
                valid = false;
                errors.push('Upload file attachment');
            } else {
                // Check file size (max 10MB)
                if (attachment.size > 10 * 1024 * 1024) {
                    valid = false;
                    errors.push('Ukuran file maksimal 10MB');
                }

                // Check file type
                const allowedTypes = ['application/pdf', 'application/zip', 'application/x-zip-compressed', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
                if (!allowedTypes.includes(attachment.type)) {
                    valid = false;
                    errors.push('Format file tidak didukung (hanya PDF, ZIP, DOC, atau DOCX)');
                }
            }

            if (!valid) {
                errorContainer.classList.remove('hidden');
                errors.forEach(error => {
                    const li = document.createElement('li');
                    li.textContent = error;
                    errorList.appendChild(li);
                });
                return;
            }

            // If valid, submit form with AJAX
            const formData = new FormData(form);

            formData.append('mapel_id', '<?= $mapel['mapel_id'] ?>');

            fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        window.location.href = data.redirect;
                    } else {
                        errorContainer.classList.remove('hidden');

                        if (data.errors) {
                            Object.values(data.errors).forEach(error => {
                                const li = document.createElement('li');
                                li.textContent = error;
                                errorList.appendChild(li);
                            });
                        } else {
                            const li = document.createElement('li');
                            li.textContent = data.message || 'Terjadi kesalahan. Silakan coba lagi.';
                            errorList.appendChild(li);
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    errorContainer.classList.remove('hidden');
                    const li = document.createElement('li');
                    li.textContent = 'Terjadi kesalahan. Silakan coba lagi.';
                    errorList.appendChild(li);
                });
        });

        // Handle delete tugas
        const modal = document.getElementById('modal-delete');
        const btnCancelDelete = document.getElementById('btn-cancel-delete');
        const btnConfirmDelete = document.getElementById('btn-confirm-delete');
        let deleteId = null;

        // Show modal when delete button clicked
        document.querySelectorAll('.btn-delete-tugas').forEach(button => {
            button.addEventListener('click', function() {
                deleteId = this.dataset.id;
                modal.classList.remove('hidden');
            });
        });

        // Hide modal when cancel button clicked
        btnCancelDelete.addEventListener('click', function() {
            modal.classList.add('hidden');
            deleteId = null;
        });

        // Handle confirm delete
        btnConfirmDelete.addEventListener('click', function() {
            if (!deleteId) return;

            fetch(`<?= base_url('dosen/list-kelas/' . $kelas_id . '/tugas/hapus/') ?>${deleteId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        window.location.reload();
                    } else {
                        alert(data.message || 'Gagal menghapus tugas');
                    }
                    modal.classList.add('hidden');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan. Silakan coba lagi.');
                    modal.classList.add('hidden');
                });
        });

        // Search functionality
        const searchInput = document.getElementById('search-tugas');
        const searchButton = document.getElementById('btn-search');

        searchButton.addEventListener('click', function() {
            const searchTerm = searchInput.value.toLowerCase();
            const rows = document.querySelectorAll('#tugas-table-body tr');

            rows.forEach(row => {
                const title = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                const type = row.querySelector('td:nth-child(3)').textContent.toLowerCase();

                if (title.includes(searchTerm) || type.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Reset search when input is cleared
        searchInput.addEventListener('input', function() {
            if (this.value === '') {
                const rows = document.querySelectorAll('#tugas-table-body tr');
                rows.forEach(row => {
                    row.style.display = '';
                });
            }
        });
    });
</script>
<?= $this->endSection() ?>