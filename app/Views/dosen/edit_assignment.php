<?= $this->extend('dosen_class_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Edit Tugas</h2>
        <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/tugas') ?>" class="text-gray-500 hover:text-gray-700">
            <span class="inline-flex items-center">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali
            </span>
        </a>
    </div>

    <!-- Form Edit Tugas -->
    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 mb-6">
        <form id="form-edit-assignment" action="<?= base_url('dosen/list-kelas/' . $kelas_id . '/tugas/update/' . $assignment['assignment_id']) ?>" method="post" enctype="multipart/form-data">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">Judul Tugas <span class="text-red-600">*</span></label>
                    <input type="text" id="judul" name="judul" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" value="<?= esc($assignment['judul']) ?>" required>
                </div>
                <div>
                    <label for="jenis_tugas" class="block text-sm font-medium text-gray-700 mb-1">Jenis Tugas <span class="text-red-600">*</span></label>
                    <select id="jenis_tugas" name="jenis_tugas" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" required>
                        <option value="">Pilih Jenis Tugas</option>
                        <option value="Tugas Individu" <?= ($assignment['jenis_tugas'] ?? '') === 'Tugas Individu' ? 'selected' : '' ?>>Tugas Individu</option>
                        <option value="Tugas Kelompok" <?= ($assignment['jenis_tugas'] ?? '') === 'Tugas Kelompok' ? 'selected' : '' ?>>Tugas Kelompok</option>
                        <option value="Quiz" <?= ($assignment['jenis_tugas'] ?? '') === 'Quiz' ? 'selected' : '' ?>>Quiz</option>
                        <option value="UTS" <?= ($assignment['jenis_tugas'] ?? '') === 'UTS' ? 'selected' : '' ?>>UTS</option>
                        <option value="UAS" <?= ($assignment['jenis_tugas'] ?? '') === 'UAS' ? 'selected' : '' ?>>UAS</option>
                    </select>
                </div>
                <div>
                    <label for="deadline" class="block text-sm font-medium text-gray-700 mb-1">Deadline <span class="text-red-600">*</span></label>
                    <input type="datetime-local" id="deadline" name="deadline" class="w-full p-1.5 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" value="<?= date('Y-m-d\TH:i', strtotime($assignment['deadline'])) ?>" required>
                </div>
                <div>
                    <label for="max_score" class="block text-sm font-medium text-gray-700 mb-1">Nilai Maksimal <span class="text-red-600">*</span></label>
                    <input type="number" id="max_score" name="max_score" min="1" max="100" value="<?= $assignment['max_score'] ?? 100 ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" required>
                </div>
                <div class="md:col-span-2">
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Tugas</label>
                    <textarea id="deskripsi" name="deskripsi" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" rows="3"><?= esc($assignment['deskripsi'] ?? '') ?></textarea>
                </div>
                <div class="md:col-span-2">
                    <label for="instructions" class="block text-sm font-medium text-gray-700 mb-1">Instruksi Pengerjaan</label>
                    <textarea id="instructions" name="instructions" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" rows="3"><?= esc($assignment['instructions'] ?? '') ?></textarea>
                </div>
                <div>
                    <label for="attachment" class="block text-sm font-medium text-gray-700 mb-1">File Attachment</label>
                    <div class="flex flex-col space-y-2">
                        <div class="text-sm">
                            <?php
                            $fileInfo = pathinfo($assignment['link_drive']);
                            $filename = $fileInfo['basename'] ?? 'file_attachment';
                            ?>
                            <span class="font-medium">File saat ini:</span>
                            <a href="<?= base_url($assignment['link_drive']) ?>" target="_blank" class="text-blue-600 hover:underline"><?= esc($filename) ?></a>
                        </div>
                        <input type="file" id="attachment" name="attachment" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        <p class="text-xs text-gray-500">Format yang diizinkan: PDF, ZIP, DOCX (Max 10MB). Biarkan kosong jika tidak ingin mengganti file.</p>
                    </div>
                </div>
            </div>
            <div class="mt-6 flex justify-between items-center">
                <div>
                    <span class="text-sm text-gray-600">Dibuat: <?= date('d M Y H:i', strtotime($assignment['created_at'])) ?></span>
                    <?php if ($assignment['updated_at'] !== $assignment['created_at']) : ?>
                        <span class="text-sm text-gray-600 ml-3">Diubah: <?= date('d M Y H:i', strtotime($assignment['updated_at'])) ?></span>
                    <?php endif; ?>
                </div>
                <div class="flex space-x-3">
                    <button type="button" id="btn-delete-assignment" data-id="<?= $assignment['assignment_id'] ?>" class="bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded">
                        Hapus
                    </button>
                    <button type="submit" id="btn-update-assignment" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded">
                        Perbarui Tugas
                    </button>
                </div>
            </div>
        </form>
        <div id="error-container" class="mt-4 hidden bg-red-50 p-3 rounded border border-red-200">
            <ul id="error-list" class="text-xs text-red-600"></ul>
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
        const form = document.getElementById('form-edit-assignment');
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

            // Check file if provided
            const attachment = document.getElementById('attachment').files[0];
            if (attachment) {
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
                        window.location.href = data.redirect || '<?= base_url('dosen/list-kelas/' . $kelas_id . '/tugas') ?>';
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

        // Handle delete assignment
        const btnDeleteAssignment = document.getElementById('btn-delete-assignment');
        const modalDelete = document.getElementById('modal-delete');
        const btnCancelDelete = document.getElementById('btn-cancel-delete');
        const btnConfirmDelete = document.getElementById('btn-confirm-delete');

        btnDeleteAssignment.addEventListener('click', function() {
            modalDelete.classList.remove('hidden');
        });

        btnCancelDelete.addEventListener('click', function() {
            modalDelete.classList.add('hidden');
        });

        btnConfirmDelete.addEventListener('click', function() {
            const assignmentId = btnDeleteAssignment.dataset.id;

            fetch(`<?= base_url('dosen/list-kelas/' . $kelas_id . '/tugas/hapus/') ?>${assignmentId}`, {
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
                        window.location.href = data.redirect || '<?= base_url('dosen/list-kelas/' . $kelas_id . '/tugas') ?>';
                    } else {
                        alert(data.message || 'Gagal menghapus tugas');
                    }
                    modalDelete.classList.add('hidden');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan. Silakan coba lagi.');
                    modalDelete.classList.add('hidden');
                });
        });
    });
</script>
<?= $this->endSection() ?>