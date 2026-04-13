<?= $this->extend('mahasiswa_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Tugas Yang Sudah Dikumpulkan</h2>

    <!-- Flash Message -->
    <?php if (session()->has('message')): ?>
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 rounded-md p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium"><?= session('message') ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Filter & Pencarian -->
    <div class="mb-6 grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="col-span-1">
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select id="status" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-purple-500 focus:border-purple-500">
                <option value="all">Semua Status</option>
                <option value="submitted">Sudah Dikumpulkan</option>
                <option value="late">Terlambat</option>
                <option value="graded">Sudah Dinilai</option>
            </select>
        </div>
        <div class="col-span-1">
            <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Mata Kuliah</label>
            <select id="subject" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-purple-500 focus:border-purple-500">
                <option value="all">Semua Mata Kuliah</option>
                <?php foreach ($mata_pelajaran as $mapel): ?>
                    <option value="<?= $mapel['id'] ?>"><?= $mapel['kode'] ?> - <?= $mapel['nama'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <!-- Daftar Tugas Yang Sudah Dikumpulkan -->
    <div class="space-y-4">
        <?php if (empty($submissions)): ?>
            <div class="bg-gray-50 p-8 rounded-lg border border-gray-200 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada tugas yang dikumpulkan</h3>
                <p class="mt-1 text-sm text-gray-500">Mulai kerjakan tugas dan kumpulkan di sini.</p>
                <div class="mt-6">
                    <a href="<?= site_url('mahasiswa/assignments') ?>" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                        <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Lihat Daftar Tugas
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- No Results Message - Initially Hidden -->
            <div id="no-results-message" class="bg-gray-50 p-8 rounded-lg border border-gray-200 text-center hidden">
                <svg class="mx-auto h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada tugas yang sesuai filter</h3>
                <p class="mt-1 text-sm text-gray-500">Coba ubah kriteria filter untuk melihat hasil lainnya.</p>
            </div>

            <?php foreach ($submissions as $submission): ?>
                <div class="submission-item bg-white p-4 rounded-lg border border-gray-200 hover:shadow-md transition-shadow" data-mapel-id="<?= $submission['mapel_id'] ?>">
                    <div class="flex flex-col md:flex-row md:justify-between md:items-start">
                        <div>
                            <h3 class="font-medium text-lg"><?= $submission['title'] ?></h3>
                            <p class="text-sm text-gray-500"><?= $submission['subject'] ?> • <?= $submission['lecturer'] ?></p>
                            <div class="mt-2">
                                <?php if ($submission['status'] == 'submitted'): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800" data-status="submitted">
                                        Sudah Dikumpulkan
                                    </span>
                                <?php elseif ($submission['status'] == 'late'): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800" data-status="late">
                                        Terlambat
                                    </span>
                                <?php elseif ($submission['status'] == 'graded'): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800" data-status="graded">
                                        Sudah Dinilai: <?= $submission['grade'] ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="mt-4 md:mt-0">
                            <p class="text-sm text-gray-500 mb-2">Dikumpulkan: <?= $submission['submission_date'] ?></p>
                            <div class="flex space-x-2 justify-end">
                                <a href="<?= site_url('mahasiswa/submissions/' . $submission['id']) ?>" class="inline-block px-4 py-2 border border-purple-600 text-purple-600 text-sm rounded hover:bg-purple-50 transition">
                                    Lihat Detail
                                </a>
                                <?php if ($submission['status'] == 'submitted'): ?>
                                    <a href="<?= site_url('mahasiswa/assignments/' . $submission['assignment_id'] . '/edit') ?>" class="inline-block px-4 py-2 bg-purple-600 text-white text-sm rounded hover:bg-purple-700 transition">
                                        Edit
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="text-sm text-gray-600"><?= $submission['note'] ?></p>
                    </div>

                    <!-- Link Drive -->
                    <div class="mt-4 bg-blue-50 p-3 rounded-md">
                        <div class="flex items-center">
                            <svg class="h-5 w-5 text-blue-600 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7.71 3.5L1.15 15l3.43 5.95c.14.25.44.32.68.18l6.53-3.81c.36-.21.31-.74-.08-.86L4.4 14.4c-.24-.07-.32-.36-.17-.55L10 6.12c.18-.22.1-.59-.17-.65L8.08 5c-.15-.03-.29 0-.37.15zm2.9 8.07h8.98l-4.92-8.5c-.14-.25-.44-.32-.68-.18L7.49 6.7c-.27.16-.25.56.04.7l3.08 2.16z" />
                                <path d="M14.61 22.5c.17.29.6.29.78 0l6.46-11.19-4.92-8.5L8.23 15l6.38 7.5z" />
                            </svg>
                            <a href="<?= $submission['drive_link'] ?>" target="_blank" class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                                <?= $submission['drive_link'] ?>
                                <svg class="h-4 w-4 inline-block ml-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <?php if (isset($submission['feedback'])): ?>
                        <!-- Feedback -->
                        <div class="mt-4 bg-yellow-50 p-3 rounded-md">
                            <h4 class="text-sm font-medium text-gray-700 mb-1">Feedback Dosen:</h4>
                            <p class="text-sm text-gray-600"><?= $submission['feedback'] ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <?php if (!empty($submissions)): ?>
        <!-- Pagination -->
        <div class="mt-6 flex justify-between items-center">
            <p class="text-sm text-gray-600">Menampilkan <?= count($submissions) ?> dari <?= count($submissions) ?> pengumpulan</p>
            <div class="flex space-x-2">
                <button class="px-3 py-1 border rounded text-sm text-gray-400 cursor-not-allowed">Sebelumnya</button>
                <button class="px-3 py-1 bg-purple-600 text-white rounded text-sm hover:bg-purple-700">1</button>
                <button class="px-3 py-1 border rounded text-sm text-gray-400 cursor-not-allowed">Selanjutnya</button>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusFilter = document.getElementById('status');
        const subjectFilter = document.getElementById('subject');
        const submissions = document.querySelectorAll('.submission-item');
        const noResultsMessage = document.getElementById('no-results-message');

        console.log('Filter initialized with:');
        console.log('- Status options:', statusFilter ? statusFilter.options.length : 'Not found');
        console.log('- Subject options:', subjectFilter ? subjectFilter.options.length : 'Not found');
        console.log('- Total submissions:', submissions.length);

        // Debugging: Log all available mata pelajaran options
        if (subjectFilter) {
            for (let i = 0; i < subjectFilter.options.length; i++) {
                console.log(`Option ${i}: value=${subjectFilter.options[i].value}, text=${subjectFilter.options[i].text}`);
            }
        }

        // Debugging: Log all submissions with their data attributes
        submissions.forEach((submission, index) => {
            const statusElement = submission.querySelector('.inline-flex');
            console.log(`Submission ${index}: mapel_id=${submission.getAttribute('data-mapel-id')}, status=${statusElement ? statusElement.getAttribute('data-status') : 'null'}`);
        });

        function applyFilters() {
            const statusValue = statusFilter.value;
            const subjectValue = subjectFilter.value;

            console.log(`Filtering: status=${statusValue}, subject=${subjectValue}`);

            let visibleCount = 0;
            submissions.forEach(submission => {
                const statusElement = submission.querySelector('.inline-flex');
                const submissionStatus = statusElement ? statusElement.getAttribute('data-status') : null;
                const submissionMapelId = submission.getAttribute('data-mapel-id');

                let statusMatch = statusValue === 'all';
                if (!statusMatch && submissionStatus === statusValue) {
                    statusMatch = true;
                }

                let subjectMatch = subjectValue === 'all';
                if (!subjectMatch && submissionMapelId === subjectValue) {
                    subjectMatch = true;
                }

                if (statusMatch && subjectMatch) {
                    submission.classList.remove('hidden');
                    visibleCount++;
                } else {
                    submission.classList.add('hidden');
                }
            });

            // Show/hide no results message
            if (visibleCount === 0) {
                noResultsMessage.classList.remove('hidden');
            } else {
                noResultsMessage.classList.add('hidden');
            }

            console.log(`Filter applied: ${visibleCount} items visible`);
            updateCounter();
        }

        function updateCounter() {
            const visibleSubmissions = document.querySelectorAll('.submission-item:not(.hidden)').length;
            const totalSubmissions = submissions.length;

            const counterElement = document.querySelector('p.text-sm.text-gray-600');
            if (counterElement) {
                counterElement.textContent = `Menampilkan ${visibleSubmissions} dari ${totalSubmissions} pengumpulan`;
            }
        }

        // Add event listeners
        if (statusFilter) {
            statusFilter.addEventListener('change', applyFilters);
            console.log('Status filter event listener added');
        }

        if (subjectFilter) {
            subjectFilter.addEventListener('change', applyFilters);
            console.log('Subject filter event listener added');
        }
    });
</script>

<?= $this->endSection() ?>