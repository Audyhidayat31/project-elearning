<?= $this->extend('mahasiswa_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Daftar Tugas</h2>

    <!-- Filter & Pencarian -->
    <div class="mb-6 grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="col-span-1">
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select id="status" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-purple-500 focus:border-purple-500">
                <option value="all">Semua Status</option>
                <option value="not_submitted">Belum Dikerjakan</option>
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
        <div class="col-span-1">
            <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Pencarian</label>
            <div class="relative">
                <input type="text" id="search" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-purple-500 focus:border-purple-500" placeholder="Cari tugas...">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Tugas -->
    <div class="space-y-4">
        <!-- No Results Message - Initially Hidden -->
        <div id="no-results-message" class="bg-gray-50 p-8 rounded-lg border border-gray-200 text-center hidden">
            <svg class="mx-auto h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada tugas yang sesuai filter</h3>
            <p class="mt-1 text-sm text-gray-500">Coba ubah kriteria filter untuk melihat hasil lainnya.</p>
        </div>

        <?php foreach ($assignments as $assignment): ?>
            <?php
            $bgColor = 'bg-gray-50';
            $borderColor = 'border-gray-200';

            if ($assignment['status'] == 'not_submitted') {
                if ($assignment['days_left'] == 0) {
                    $bgColor = 'bg-red-50';
                    $borderColor = 'border-red-200';
                } else {
                    $bgColor = 'bg-yellow-50';
                    $borderColor = 'border-yellow-200';
                }
            } elseif ($assignment['status'] == 'submitted' || $assignment['status'] == 'late') {
                $bgColor = 'bg-green-50';
                $borderColor = 'border-green-200';
            } elseif ($assignment['status'] == 'graded') {
                $bgColor = 'bg-blue-50';
                $borderColor = 'border-blue-200';
            }
            ?>
            <div class="assignment-item <?= $bgColor ?> p-4 rounded-lg border <?= $borderColor ?>"
                data-mapel-id="<?= $assignment['mapel_id'] ?>"
                data-kode-mapel="<?= $assignment['kode_mapel'] ?>"
                data-status="<?= $assignment['status'] ?>">
                <div class="flex flex-col md:flex-row md:justify-between md:items-start">
                    <div>
                        <h3 class="font-medium text-lg"><?= $assignment['title'] ?></h3>
                        <p class="text-sm text-gray-500"><?= $assignment['subject'] ?> • <?= $assignment['lecturer'] ?></p>
                        <div class="mt-2">
                            <?php if ($assignment['status'] == 'not_submitted' && $assignment['days_left'] == 0): ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <?= $assignment['deadline_label'] ?>
                                </span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 ml-2">
                                    Belum Dikerjakan
                                </span>
                            <?php elseif ($assignment['status'] == 'not_submitted'): ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <?= $assignment['deadline_label'] ?>
                                </span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 ml-2">
                                    Belum Dikerjakan
                                </span>
                            <?php elseif ($assignment['status'] == 'submitted'): ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Sudah Dikumpulkan
                                </span>
                            <?php elseif ($assignment['status'] == 'late'): ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                    Terlambat Dikumpulkan
                                </span>
                            <?php elseif ($assignment['status'] == 'graded'): ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    Sudah Dinilai: <?= $assignment['grade'] ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <p class="text-sm text-gray-500 mb-2">
                            <?php if ($assignment['status'] != 'not_submitted'): ?>
                                Dikumpulkan: <?= $assignment['submission_date'] ?>
                            <?php else: ?>
                                Deadline: <?= $assignment['deadline'] ?>
                            <?php endif; ?>
                        </p>
                        <?php if ($assignment['status'] == 'not_submitted'): ?>
                            <a href="<?= site_url('mahasiswa/assignments/' . $assignment['id']) ?>" class="inline-block px-4 py-2 bg-purple-600 text-white text-sm rounded hover:bg-purple-700 transition">
                                Lihat Tugas
                            </a>
                        <?php else: ?>
                            <a href="<?= site_url('mahasiswa/submissions/' . $assignment['submission_id']) ?>" class="inline-block px-4 py-2 border border-purple-600 text-purple-600 text-sm rounded hover:bg-purple-50 transition">
                                Lihat Pengumpulan
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-sm text-gray-600"><?= $assignment['description'] ?></p>
                    <?php if (isset($assignment['feedback']) && !empty($assignment['feedback'])): ?>
                        <div class="mt-2">
                            <p class="text-sm text-gray-600"><span class="font-medium">Komentar Dosen:</span> <?= $assignment['feedback'] ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex justify-between items-center">
        <p class="text-sm text-gray-600">Menampilkan <?= count($assignments) ?> tugas</p>
        <div class="flex space-x-2">
            <button class="px-3 py-1 border rounded text-sm text-gray-400 cursor-not-allowed">Sebelumnya</button>
            <button class="px-3 py-1 bg-purple-600 text-white rounded text-sm hover:bg-purple-700">1</button>
            <button class="px-3 py-1 border rounded text-sm text-gray-400 cursor-not-allowed">Selanjutnya</button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusFilter = document.getElementById('status');
        const subjectFilter = document.getElementById('subject');
        const searchInput = document.getElementById('search');
        const assignments = document.querySelectorAll('.assignment-item');
        const noResultsMessage = document.getElementById('no-results-message');

        console.log('Filter initialized with:');
        console.log('- Status options:', statusFilter ? statusFilter.options.length : 'Not found');
        console.log('- Subject options:', subjectFilter ? subjectFilter.options.length : 'Not found');
        console.log('- Total assignments:', assignments.length);

        function filterAssignments() {
            const statusValue = statusFilter.value;
            const subjectValue = subjectFilter.value;
            const searchValue = searchInput.value.toLowerCase();

            console.log(`Filtering: status=${statusValue}, subject=${subjectValue}, search=${searchValue}`);

            let visibleCount = 0;

            assignments.forEach(function(assignment) {
                const title = assignment.querySelector('h3').innerText.toLowerCase();
                const subject = assignment.querySelector('p').innerText.toLowerCase();
                const assignmentStatus = assignment.getAttribute('data-status');
                const mapelId = assignment.getAttribute('data-mapel-id');

                // Check status match
                let statusMatch = statusValue === 'all';
                if (!statusMatch && assignmentStatus === statusValue) {
                    statusMatch = true;
                }

                // Check subject match
                let subjectMatch = subjectValue === 'all';
                if (!subjectMatch && mapelId === subjectValue) {
                    subjectMatch = true;
                }

                // Check search match
                let searchMatch = searchValue === '' ||
                    title.includes(searchValue) ||
                    subject.includes(searchValue);

                if (statusMatch && subjectMatch && searchMatch) {
                    assignment.style.display = 'block';
                    visibleCount++;
                } else {
                    assignment.style.display = 'none';
                }
            });

            // Show/hide no results message
            if (visibleCount === 0) {
                noResultsMessage.classList.remove('hidden');
            } else {
                noResultsMessage.classList.add('hidden');
            }

            console.log(`Filter applied: ${visibleCount} assignments visible`);
            updateCounter(visibleCount);
        }

        function updateCounter(visibleCount) {
            const totalAssignments = assignments.length;
            const counterElement = document.querySelector('p.text-sm.text-gray-600');

            if (counterElement) {
                counterElement.textContent = `Menampilkan ${visibleCount} dari ${totalAssignments} tugas`;
            }
        }

        // Add event listeners
        if (statusFilter) {
            statusFilter.addEventListener('change', filterAssignments);
            console.log('Status filter event listener added');
        }

        if (subjectFilter) {
            subjectFilter.addEventListener('change', filterAssignments);
            console.log('Subject filter event listener added');
        }

        if (searchInput) {
            searchInput.addEventListener('input', filterAssignments);
            console.log('Search input event listener added');
        }
    });
</script>

<?= $this->endSection() ?>