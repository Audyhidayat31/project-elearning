<?= $this->extend('dosen_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Daftar Materi Semua Kelas</h2>

    <!-- Filter dan Pencarian -->
    <div class="mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
        <div class="flex flex-col md:flex-row md:items-end space-y-4 md:space-y-0 md:space-x-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Filter Mata Kuliah</label>
                <select id="filter-mapel" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">
                    <option value="">Semua Mata Kuliah</option>
                    <?php
                    $uniqueMapel = [];
                    if (!empty($materi_list)) {
                        foreach ($materi_list as $materi) {
                            $mapelId = $materi['mapel_id'];
                            $mapelNama = $materi['nama_mapel'];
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
                <select id="filter-kelas" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">
                    <option value="">Semua Kelas</option>
                    <?php
                    $uniqueKelas = [];
                    if (!empty($materi_list)) {
                        foreach ($materi_list as $materi) {
                            $kelas = $materi['kelas'];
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
                <label class="block text-sm font-medium text-gray-700 mb-1">Pertemuan</label>
                <select id="filter-pertemuan" class="w-full p-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">
                    <option value="">Semua Pertemuan</option>
                    <?php
                    $uniquePertemuan = [];
                    if (!empty($materi_list)) {
                        for ($i = 1; $i <= 16; $i++) {
                            echo "<option value=\"$i\">Pertemuan $i</option>";
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
                <div class="flex">
                    <input id="search-input" type="text" placeholder="Cari materi..." class="w-full p-2 rounded-l-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">
                    <button id="search-btn" class="bg-blue-600 text-white px-4 rounded-r-md hover:bg-blue-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Materi -->
    <div class="bg-white rounded-lg border mb-6 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Materi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mata Kuliah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelas</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pertemuan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Unggah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Format</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="materi-table-body">
                <?php if (empty($materi_list)): ?>
                    <tr>
                        <td colspan="8" class="px-6 py-4 text-center text-gray-500">Tidak ada data materi yang tersedia</td>
                    </tr>
                <?php else: ?>
                    <?php $counter = 1; ?>
                    <?php foreach ($materi_list as $materi): ?>
                        <tr class="materi-row"
                            data-mapel="<?= $materi['mapel_id'] ?>"
                            data-kelas="<?= $materi['kelas'] ?>"
                            data-pertemuan="<?= $materi['pertemuan_ke'] ?>">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $counter++ ?></td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium"><?= esc($materi['judul']) ?></div>
                                <div class="text-xs text-gray-500"><?= esc($materi['deskripsi'] ?? '') ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= esc($materi['nama_mapel']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= esc($materi['kelas']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= esc($materi['pertemuan_format']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= date('d M Y', strtotime($materi['tanggal_upload'])) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= esc($materi['format']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                                <a href="<?= base_url($materi['file_path']) ?>" target="_blank" class="text-blue-600 hover:text-blue-900">Lihat</a>
                                <a href="#" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                <a href="<?= base_url($materi['file_path']) ?>" download class="text-green-600 hover:text-green-900">Unduh</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="bg-gray-50 px-6 py-3 flex items-center justify-between">
            <div class="text-sm text-gray-500">
                Menampilkan <?= count($materi_list) ?> dari <?= count($materi_list) ?> materi
            </div>
            <div class="flex space-x-1">
                <button class="px-3 py-1 bg-gray-200 rounded text-sm">Sebelumnya</button>
                <button class="px-3 py-1 bg-blue-600 text-white rounded text-sm">1</button>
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
        const filterPertemuan = document.getElementById('filter-pertemuan');
        const searchInput = document.getElementById('search-input');
        const searchBtn = document.getElementById('search-btn');

        function filterTable() {
            const mapelFilter = filterMapel.value;
            const kelasFilter = filterKelas.value;
            const pertemuanFilter = filterPertemuan.value;
            const searchText = searchInput.value.toLowerCase();

            const rows = document.querySelectorAll('.materi-row');

            rows.forEach(row => {
                const mapel = row.getAttribute('data-mapel');
                const kelas = row.getAttribute('data-kelas');
                const pertemuan = row.getAttribute('data-pertemuan');
                const text = row.textContent.toLowerCase();

                const mapelMatch = !mapelFilter || mapel === mapelFilter;
                const kelasMatch = !kelasFilter || kelas === kelasFilter;
                const pertemuanMatch = !pertemuanFilter || pertemuan === pertemuanFilter;
                const textMatch = !searchText || text.includes(searchText);

                if (mapelMatch && kelasMatch && pertemuanMatch && textMatch) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        filterMapel.addEventListener('change', filterTable);
        filterKelas.addEventListener('change', filterTable);
        filterPertemuan.addEventListener('change', filterTable);
        searchBtn.addEventListener('click', filterTable);
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') filterTable();
        });
    });
</script>
<?= $this->endSection() ?>