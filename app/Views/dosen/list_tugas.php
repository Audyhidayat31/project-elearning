<?= $this->extend('dosen_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Daftar Tugas Semua Kelas</h2>

    <!-- Filter dan Pencarian -->
    <div class="mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
        <div class="flex flex-col md:flex-row md:items-end space-y-4 md:space-y-0 md:space-x-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Filter Mata Kuliah</label>
                <select id="filter-mapel" class="w-full rounded-md p-2 border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200">
                    <option value="">Semua Mata Kuliah</option>
                    <?php
                    $uniqueMapel = [];
                    if (!empty($tugas_list)) {
                        foreach ($tugas_list as $tugas) {
                            $mapelId = $tugas['mapel_id'];
                            $mapelNama = $tugas['nama_mapel'];
                            if (!isset($uniqueMapel[$mapelId])) {
                                $uniqueMapel[$mapelId] = $mapelNama;
                                echo "<option value=\"$mapelId\">$mapelNama</option>";
                            }
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Filter Kelas</label>
                <select id="filter-kelas" class="w-full rounded-md p-2 border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200">
                    <option value="">Semua Kelas</option>
                    <?php
                    $uniqueKelas = [];
                    if (!empty($tugas_list)) {
                        foreach ($tugas_list as $tugas) {
                            $kelas = $tugas['kelas'];
                            if (!in_array($kelas, $uniqueKelas)) {
                                $uniqueKelas[] = $kelas;
                                echo "<option>$kelas</option>";
                            }
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Filter Jenis Tugas</label>
                <select id="filter-jenis" class="w-full rounded-md p-2 border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200">
                    <option value="">Semua Jenis</option>
                    <?php
                    $uniqueJenis = [];
                    if (!empty($tugas_list)) {
                        foreach ($tugas_list as $tugas) {
                            $jenis = $tugas['jenis'];
                            if (!in_array($jenis, $uniqueJenis)) {
                                $uniqueJenis[] = $jenis;
                                echo "<option>$jenis</option>";
                            }
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select id="filter-status" class="w-full rounded-md p-2 border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200">
                    <option value="">Semua Status</option>
                    <option>Aktif</option>
                    <option>Selesai</option>
                    <option>Mendatang</option>
                </select>
            </div>
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
                <div class="flex">
                    <input id="search-input" type="text" placeholder="Cari tugas..." class="w-full p-2 rounded-l-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200">
                    <button id="search-btn" class="bg-green-600 text-white px-4 rounded-r-md hover:bg-green-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Tugas -->
    <div class="bg-white rounded-lg border mb-6 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Tugas</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mata Kuliah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelas</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deadline</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="tugas-table-body">
                <?php if (empty($tugas_list)): ?>
                    <tr>
                        <td colspan="8" class="px-6 py-4 text-center text-gray-500">Tidak ada data tugas yang tersedia</td>
                    </tr>
                <?php else: ?>
                    <?php $counter = 1; ?>
                    <?php foreach ($tugas_list as $tugas): ?>
                        <tr class="tugas-row"
                            data-mapel="<?= $tugas['mapel_id'] ?>"
                            data-kelas="<?= $tugas['kelas'] ?>"
                            data-jenis="<?= $tugas['jenis'] ?>"
                            data-status="<?= $tugas['status'] ?>">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $counter++ ?></td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium"><?= esc($tugas['judul']) ?></div>
                                <div class="text-xs text-gray-500">Bobot: <?= $tugas['max_score'] ?> poin</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= esc($tugas['nama_mapel']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= esc($tugas['kelas']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= esc($tugas['jenis']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= date('d M Y', strtotime($tugas['deadline'])) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                $badgeClass = '';
                                switch ($tugas['status']) {
                                    case 'Aktif':
                                        $badgeClass = 'bg-green-100 text-green-800';
                                        break;
                                    case 'Selesai':
                                        $badgeClass = 'bg-gray-100 text-gray-800';
                                        break;
                                    case 'Mendatang':
                                        $badgeClass = 'bg-yellow-100 text-yellow-800';
                                        break;
                                }
                                ?>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $badgeClass ?>"><?= $tugas['status'] ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                                <a href="<?= base_url('dosen/list-kelas/' . $tugas['kelas_id'] . '/tugas/lihat/' . $tugas['assignment_id']) ?>" class="text-blue-600 hover:text-blue-900">Lihat</a>
                                <a href="<?= base_url('dosen/list-kelas/' . $tugas['kelas_id'] . '/tugas/edit/' . $tugas['assignment_id']) ?>" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="bg-gray-50 px-6 py-3 flex items-center justify-between">
            <div class="text-sm text-gray-500">
                Menampilkan <?= count($tugas_list) ?> dari <?= count($tugas_list) ?> tugas
            </div>
            <div class="flex space-x-1">
                <button class="px-3 py-1 bg-gray-200 rounded text-sm">Sebelumnya</button>
                <button class="px-3 py-1 bg-green-600 text-white rounded text-sm">1</button>
                <button class="px-3 py-1 bg-gray-200 rounded text-sm">Selanjutnya</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Filter functionality
        const filterMapel = document.getElementById('filter-mapel');
        const filterKelas = document.getElementById('filter-kelas');
        const filterStatus = document.getElementById('filter-status');
        const filterJenis = document.getElementById('filter-jenis');
        const searchInput = document.getElementById('search-input');
        const searchBtn = document.getElementById('search-btn');

        function filterTable() {
            const mapelFilter = filterMapel.value;
            const kelasFilter = filterKelas.value;
            const statusFilter = filterStatus.value;
            const jenisFilter = filterJenis.value;
            const searchText = searchInput.value.toLowerCase();

            const rows = document.querySelectorAll('.tugas-row');

            rows.forEach(row => {
                const mapel = row.getAttribute('data-mapel');
                const kelas = row.getAttribute('data-kelas');
                const status = row.getAttribute('data-status');
                const jenis = row.getAttribute('data-jenis');
                const text = row.textContent.toLowerCase();

                const mapelMatch = !mapelFilter || mapel === mapelFilter;
                const kelasMatch = !kelasFilter || kelas === kelasFilter;
                const statusMatch = !statusFilter || status === statusFilter;
                const jenisMatch = !jenisFilter || jenis === jenisFilter;
                const textMatch = !searchText || text.includes(searchText);

                if (mapelMatch && kelasMatch && statusMatch && jenisMatch && textMatch) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        filterMapel.addEventListener('change', filterTable);
        filterKelas.addEventListener('change', filterTable);
        filterStatus.addEventListener('change', filterTable);
        filterJenis.addEventListener('change', filterTable);
        searchBtn.addEventListener('click', filterTable);
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') filterTable();
        });
    });
</script>
<?= $this->endSection() ?>