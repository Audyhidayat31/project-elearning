<?= $this->extend('dosen_class_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Nilai Pengumpulan Tugas</h2>
        <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/tugas/lihat/' . $assignment['assignment_id']) ?>" class="text-gray-500 hover:text-gray-700">
            <span class="inline-flex items-center">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali
            </span>
        </a>
    </div>

    <!-- Informasi Tugas -->
    <div class="mb-6 bg-blue-50 p-4 rounded-lg border border-blue-200">
        <h3 class="text-lg font-semibold mb-3">Informasi Tugas</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <span class="block text-sm font-medium text-gray-700">Judul:</span>
                <span class="block text-sm text-gray-900"><?= esc($assignment['judul']) ?></span>
            </div>
            <div>
                <span class="block text-sm font-medium text-gray-700">Jenis Tugas:</span>
                <span class="block text-sm text-gray-900"><?= esc($assignment['jenis_tugas'] ?? 'Tugas') ?></span>
            </div>
            <div>
                <span class="block text-sm font-medium text-gray-700">Deadline:</span>
                <span class="block text-sm text-gray-900"><?= date('d M Y H:i', strtotime($assignment['deadline'])) ?></span>
            </div>
            <div>
                <span class="block text-sm font-medium text-gray-700">Nilai Maksimal:</span>
                <span class="block text-sm text-gray-900"><?= $assignment['max_score'] ?? 100 ?></span>
            </div>
            <div>
                <span class="block text-sm font-medium text-gray-700">Status:</span>
                <?php
                $deadline = strtotime($assignment['deadline']);
                $now = time();
                if ($deadline < $now) {
                    echo '<span class="text-xs px-2 py-1 bg-gray-100 text-gray-800 rounded-full font-semibold">Selesai</span>';
                } elseif ($deadline > $now && $deadline < ($now + (2 * 24 * 60 * 60))) {
                    echo '<span class="text-xs px-2 py-1 bg-green-100 text-green-800 rounded-full font-semibold">Aktif</span>';
                } else {
                    echo '<span class="text-xs px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full font-semibold">Mendatang</span>';
                }
                ?>
            </div>
            <div>
                <span class="block text-sm font-medium text-gray-700">File Tugas:</span>
                <a href="<?= base_url($assignment['link_drive']) ?>" target="_blank" class="text-sm text-blue-600 hover:underline">Download</a>
            </div>
        </div>
    </div>

    <!-- Daftar Pengumpulan Tugas -->
    <div class="mb-6">
        <div class="flex justify-between items-center mb-3">
            <h3 class="text-lg font-semibold">Daftar Pengumpulan</h3>
            <div class="flex items-center space-x-2">
                <input type="text" id="search-mahasiswa" placeholder="Cari mahasiswa..." class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 text-sm">
            </div>
        </div>

        <div class="bg-white rounded-lg border overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIM</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Mahasiswa</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu Pengumpulan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="mahasiswa-table-body">
                        <?php if (empty($mahasiswa)) : ?>
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-gray-500">Tidak ada data mahasiswa</td>
                            </tr>
                        <?php else : ?>
                            <?php $no = 1;
                            foreach ($mahasiswa as $mhs) : ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $no++ ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= esc($mhs['nim']) ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?= esc($mhs['nama_lengkap']) ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if (isset($mhs['submission']) && $mhs['submission']) : ?>
                                            <?php if ($mhs['submission']['status'] === 'graded') : ?>
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Dinilai</span>
                                            <?php elseif ($mhs['submission']['status'] === 'late') : ?>
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Terlambat</span>
                                            <?php else : ?>
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Dikumpulkan</span>
                                            <?php endif; ?>
                                        <?php else : ?>
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Belum</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?= isset($mhs['submission']['submitted_at']) ? date('d M Y H:i', strtotime($mhs['submission']['submitted_at'])) : '-' ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if (isset($mhs['submission']['score'])) : ?>
                                            <div class="flex items-center">
                                                <span class="text-sm font-semibold"><?= $mhs['submission']['score'] ?></span>
                                                <?php
                                                $percentage = ($mhs['submission']['score'] / ($assignment['max_score'] ?? 100)) * 100;
                                                $colorClass = '';
                                                if ($percentage >= 80) {
                                                    $colorClass = 'bg-green-500';
                                                } elseif ($percentage >= 60) {
                                                    $colorClass = 'bg-yellow-500';
                                                } else {
                                                    $colorClass = 'bg-red-500';
                                                }
                                                ?>
                                                <div class="ml-3 flex-1 w-24">
                                                    <div class="bg-gray-200 rounded-full h-1.5">
                                                        <div class="<?= $colorClass ?> h-1.5 rounded-full" style="width: <?= $percentage ?>%"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php else : ?>
                                            <span class="text-sm text-gray-500">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                                        <?php if (isset($mhs['submission']) && $mhs['submission']) : ?>
                                            <button
                                                class="text-blue-600 hover:text-blue-900 btn-nilai"
                                                data-id="<?= $mhs['submission']['submission_id'] ?>"
                                                data-nama="<?= $mhs['nama_lengkap'] ?>"
                                                data-nim="<?= $mhs['nim'] ?>"
                                                data-link="<?= $mhs['submission']['link_submission'] ?>"
                                                data-catatan="<?= $mhs['submission']['catatan'] ?? '' ?>"
                                                data-score="<?= $mhs['submission']['score'] ?? '' ?>"
                                                data-feedback="<?= $mhs['submission']['feedback'] ?? '' ?>">
                                                <?= isset($mhs['submission']['score']) ? 'Edit Nilai' : 'Beri Nilai' ?>
                                            </button>
                                            <a href="<?= $mhs['submission']['link_submission'] ?>" target="_blank" class="text-green-600 hover:text-green-900">Lihat</a>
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
            <div class="px-6 py-3 bg-gray-50 border-t border-gray-200 text-xs text-gray-500">
                Menampilkan <?= count($mahasiswa) ?> mahasiswa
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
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

        // Modal untuk memberi nilai
        const modalNilai = document.getElementById('modal-nilai');
        const btnCancelNilai = document.getElementById('btn-cancel-nilai');
        const formNilai = document.getElementById('form-nilai');

        // Buka modal nilai
        document.querySelectorAll('.btn-nilai').forEach(button => {
            button.addEventListener('click', function() {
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

        // Tutup modal nilai
        btnCancelNilai.addEventListener('click', function() {
            modalNilai.classList.add('hidden');
        });

        // Submit form nilai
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
    });
</script>
<?= $this->endSection() ?>