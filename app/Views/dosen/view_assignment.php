<?= $this->extend('dosen_class_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <!-- Header Tugas -->
    <div class="mb-6 border-b pb-4">
        <div class="flex justify-between items-start">
            <div>
                <h2 class="text-2xl font-bold text-gray-800"><?= esc($assignment['judul']) ?></h2>
                <p class="text-sm text-gray-600 mt-1">
                    <?= esc($assignment['nama_mapel']) ?> - <?= esc($kelas['nama_kelas']) ?>
                </p>
                <div class="mt-3 flex gap-4 text-sm">
                    <span class="inline-flex items-center">
                        <svg class="w-4 h-4 mr-1 text-gray-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                        </svg>
                        Deadline: <?= date('d M Y H:i', strtotime($assignment['deadline'])) ?>
                    </span>
                    <span class="inline-flex items-center">
                        <svg class="w-4 h-4 mr-1 text-gray-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path>
                        </svg>
                        Jenis: <?= esc($assignment['jenis_tugas'] ?? 'Tugas') ?>
                    </span>
                    <span class="inline-flex items-center">
                        <svg class="w-4 h-4 mr-1 text-gray-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                        Nilai Maksimal: <?= $assignment['max_score'] ?? 100 ?>
                    </span>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/tugas/edit/' . $assignment['assignment_id']) ?>" class="text-white bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded text-sm">Edit Tugas</a>
                <button id="btn-delete-tugas" data-id="<?= $assignment['assignment_id'] ?>" class="text-white bg-red-600 hover:bg-red-700 px-4 py-2 rounded text-sm">Hapus Tugas</button>
            </div>
        </div>
        <div class="mt-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <?php
                $deadline = strtotime($assignment['deadline']);
                $now = time();
                $status = '';
                $color = '';

                if ($deadline < $now) {
                    $status = 'Selesai';
                    $color = 'gray';
                } elseif ($deadline > $now && $deadline < ($now + (2 * 24 * 60 * 60))) { // 2 hari ke depan
                    $status = 'Aktif';
                    $color = 'green';
                } else {
                    $status = 'Mendatang';
                    $color = 'yellow';
                }
                ?>
                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-<?= $color ?>-100 text-<?= $color ?>-800">
                    <?= $status ?>
                </span>
                <span class="text-sm text-gray-500">
                    Dibuat oleh: <?= esc($assignment['gelar_depan'] ?? '') ?> <?= esc($assignment['nama_dosen']) ?> <?= esc($assignment['gelar_belakang'] ?? '') ?>
                </span>
            </div>
            <div>
                <a href="<?php echo base_url($assignment['link_drive']); ?>" target="_blank" class="text-blue-600 hover:underline text-sm flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                    Download Attachment
                </a>
            </div>
        </div>
    </div>

    <!-- Deskripsi dan Instruksi Tugas -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Deskripsi Tugas -->
        <div class="bg-gray-50 p-4 rounded-lg">
            <h3 class="text-lg font-semibold mb-3">Deskripsi Tugas</h3>
            <div class="prose max-w-none">
                <?php if (!empty($assignment['deskripsi'])) : ?>
                    <?= nl2br(esc($assignment['deskripsi'])) ?>
                <?php else : ?>
                    <p class="text-gray-500">Tidak ada deskripsi tugas.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Instruksi Pengerjaan -->
        <div class="bg-gray-50 p-4 rounded-lg">
            <h3 class="text-lg font-semibold mb-3">Instruksi Pengerjaan</h3>
            <div class="prose max-w-none">
                <?php if (!empty($assignment['instructions'])) : ?>
                    <?= nl2br(esc($assignment['instructions'])) ?>
                <?php else : ?>
                    <p class="text-gray-500">Tidak ada instruksi pengerjaan.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Statistik Pengumpulan -->
    <div class="mb-8">
        <h3 class="text-lg font-semibold mb-3">Statistik Pengumpulan</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                <div class="text-sm font-medium text-blue-600">Total Mahasiswa</div>
                <div class="text-2xl font-bold mt-1"><?= $stats['total_mahasiswa'] ?? 0 ?></div>
            </div>
            <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                <div class="text-sm font-medium text-green-600">Telah Mengumpulkan</div>
                <div class="text-2xl font-bold mt-1">
                    <?= ($stats['submitted'] ?? 0) + ($stats['late'] ?? 0) + ($stats['graded'] ?? 0) ?>
                    <span class="text-sm font-normal text-gray-500">(<?= $stats['persentase_submitted'] ?? 0 ?>%)</span>
                </div>
            </div>
            <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                <div class="text-sm font-medium text-yellow-600">Terlambat</div>
                <div class="text-2xl font-bold mt-1"><?= $stats['late'] ?? 0 ?></div>
            </div>
            <div class="bg-red-50 p-4 rounded-lg border border-red-200">
                <div class="text-sm font-medium text-red-600">Belum Mengumpulkan</div>
                <div class="text-2xl font-bold mt-1"><?= $stats['not_submitted'] ?? 0 ?></div>
            </div>
            <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                <div class="text-sm font-medium text-purple-600">Rata-rata Nilai</div>
                <div class="text-2xl font-bold mt-1"><?= $stats['avg_score'] ?? '-' ?></div>
            </div>
        </div>
    </div>

    <!-- Daftar Submission -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold mb-3">Daftar Pengumpulan</h3>
        <div class="bg-white rounded-lg border mb-6">
            <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
                <h4 class="font-semibold">Submission Mahasiswa</h4>
                <div>
                    <input type="text" id="search-mahasiswa" placeholder="Cari mahasiswa..." class="rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 text-sm">
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIM</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Mahasiswa</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu Pengumpulan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="mahasiswa-table-body">
                        <?php if (empty($mahasiswa)) : ?>
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-gray-500">Tidak ada data mahasiswa</td>
                            </tr>
                        <?php else : ?>
                            <?php
                            // Menyiapkan array submissions untuk lookup lebih cepat
                            $submissionsMap = [];
                            foreach ($submissions as $sub) {
                                $submissionsMap[$sub['submission_id']] = $sub;
                            }

                            $no = 1;
                            foreach ($mahasiswa as $mhs) :
                                // Ambil detail submission jika ada
                                $submissionDetail = !empty($mhs['submission_id']) ? $submissionsMap[$mhs['submission_id']] : null;
                            ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $no++ ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= esc($mhs['nim']) ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><?= esc($mhs['nama_lengkap']) ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if (!empty($mhs['submission_id'])) : ?>
                                            <?php if ($mhs['status'] === 'graded') : ?>
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Dinilai</span>
                                            <?php elseif ($mhs['status'] === 'late') : ?>
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Terlambat</span>
                                            <?php else : ?>
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Dikumpulkan</span>
                                            <?php endif; ?>
                                        <?php else : ?>
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Belum</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?= !empty($mhs['submitted_at']) ? date('d M Y H:i', strtotime($mhs['submitted_at'])) : '-' ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?= !empty($mhs['score']) ? $mhs['score'] : '-' ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                                        <?php if (!empty($mhs['submission_id'])) : ?>
                                            <button
                                                class="text-blue-600 hover:text-blue-900 btn-nilai"
                                                data-id="<?= $mhs['submission_id'] ?>"
                                                data-nama="<?= $mhs['nama_lengkap'] ?>"
                                                data-nim="<?= $mhs['nim'] ?>"
                                                data-link="<?= $mhs['link_submission'] ?>"
                                                data-catatan="<?= $submissionDetail['catatan'] ?? '' ?>"
                                                data-score="<?= $mhs['score'] ?? '' ?>"
                                                data-feedback="<?= $mhs['feedback'] ?? '' ?>">
                                                <?= !empty($mhs['score']) ? 'Edit Nilai' : 'Beri Nilai' ?>
                                            </button>
                                            <a href="<?= $mhs['link_submission'] ?>" target="_blank" class="text-green-600 hover:text-green-900">Lihat</a>
                                        <?php else : ?>
                                            <span class="text-gray-500">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Nilai -->
<div id="modal-nilai" class="fixed inset-0 z-50 hidden overflow-auto bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg max-w-lg w-full mx-auto">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Beri Nilai Submission</h3>
        <form id="form-nilai">
            <input type="hidden" id="submission-id" name="submission_id">

            <div class="mb-4">
                <div class="font-medium text-gray-700">Nama Mahasiswa:</div>
                <div id="nama-mahasiswa" class="mt-1 text-gray-600"></div>
            </div>

            <div class="mb-4 grid grid-cols-2 gap-4">
                <div>
                    <div class="font-medium text-gray-700">NIM:</div>
                    <div id="nim-mahasiswa" class="mt-1 text-gray-600"></div>
                </div>
                <div>
                    <div class="font-medium text-gray-700">Link Submission:</div>
                    <div class="mt-1 text-gray-600">
                        <a id="link-submission" href="#" target="_blank" class="text-blue-600 hover:underline">Lihat Submission</a>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <div class="font-medium text-gray-700">Catatan Mahasiswa:</div>
                <div id="catatan-mahasiswa" class="mt-1 text-gray-600 text-sm bg-gray-50 p-2 rounded"></div>
            </div>

            <div class="mb-4">
                <label for="score" class="block text-sm font-medium text-gray-700 mb-1">Nilai <span class="text-red-600">*</span></label>
                <input type="number" id="score" name="score" min="0" max="100" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" required>
                <p class="text-xs text-gray-500 mt-1">Nilai antara 0-100</p>
            </div>

            <div class="mb-4">
                <label for="feedback" class="block text-sm font-medium text-gray-700 mb-1">Feedback</label>
                <textarea id="feedback" name="feedback" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"></textarea>
            </div>

            <div class="flex justify-end space-x-2">
                <button type="button" id="btn-cancel-nilai" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Simpan Nilai</button>
            </div>
        </form>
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
        // Tombol beri nilai
        const modalNilai = document.getElementById('modal-nilai');
        const btnCancelNilai = document.getElementById('btn-cancel-nilai');
        const formNilai = document.getElementById('form-nilai');

        // Tombol hapus tugas
        const btnDeleteTugas = document.getElementById('btn-delete-tugas');
        const modalDelete = document.getElementById('modal-delete');
        const btnCancelDelete = document.getElementById('btn-cancel-delete');
        const btnConfirmDelete = document.getElementById('btn-confirm-delete');

        // Search functionality
        const searchInput = document.getElementById('search-mahasiswa');

        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#mahasiswa-table-body tr');

            rows.forEach(row => {
                const nim = row.querySelector('td:nth-child(2)')?.textContent.toLowerCase() || '';
                const nama = row.querySelector('td:nth-child(3)')?.textContent.toLowerCase() || '';

                if (nim.includes(searchTerm) || nama.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Beri nilai
        document.querySelectorAll('.btn-nilai').forEach(button => {
            button.addEventListener('click', function() {
                console.log(this.dataset);
                const id = this.dataset.id;
                const nama = this.dataset.nama;
                const nim = this.dataset.nim;
                const link = this.dataset.link;
                const catatan = this.dataset.catatan;
                const score = this.dataset.score;
                const feedback = this.dataset.feedback;

                document.getElementById('submission-id').value = id;
                document.getElementById('nama-mahasiswa').textContent = nama;
                document.getElementById('nim-mahasiswa').textContent = nim;
                document.getElementById('link-submission').href = link;
                document.getElementById('catatan-mahasiswa').textContent = catatan || 'Tidak ada catatan';
                document.getElementById('score').value = score || '';
                document.getElementById('feedback').value = feedback || '';

                modalNilai.classList.remove('hidden');
            });
        });

        btnCancelNilai.addEventListener('click', function() {
            modalNilai.classList.add('hidden');
        });

        formNilai.addEventListener('submit', function(e) {
            e.preventDefault();

            const submissionId = document.getElementById('submission-id').value;
            const score = document.getElementById('score').value;
            const feedback = document.getElementById('feedback').value;

            fetch(`<?= base_url('dosen/list-kelas/' . $kelas_id . '/submission/nilai/') ?>${submissionId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: `submission_id=${submissionId}&score=${score}&feedback=${feedback}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        window.location.reload();
                    } else {
                        alert(data.message || 'Gagal menyimpan nilai');
                    }
                    modalNilai.classList.add('hidden');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan. Silakan coba lagi.');
                    modalNilai.classList.add('hidden');
                });
        });

        // Hapus tugas
        btnDeleteTugas.addEventListener('click', function() {
            modalDelete.classList.remove('hidden');
        });

        btnCancelDelete.addEventListener('click', function() {
            modalDelete.classList.add('hidden');
        });

        btnConfirmDelete.addEventListener('click', function() {
            const assignmentId = btnDeleteTugas.dataset.id;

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
                        window.location.href = data.redirect || `<?= base_url('dosen/list-kelas/' . $kelas_id . '/tugas') ?>`;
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