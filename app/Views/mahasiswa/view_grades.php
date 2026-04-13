<?= $this->extend('mahasiswa_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Nilai Mahasiswa</h2>

    <!-- Ringkasan Nilai -->
    <div class="mb-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-purple-50 p-4 rounded-lg border border-purple-200 text-center">
                <h3 class="text-sm font-medium text-purple-700 uppercase">IP Semester</h3>
                <p class="text-3xl font-bold text-purple-800 mt-1"><?= number_format($current['ip_semester'], 2) ?></p>
                <p class="text-sm text-purple-600 mt-1">Semester <?= $current['semester'] ?></p>
            </div>
            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 text-center">
                <h3 class="text-sm font-medium text-blue-700 uppercase">IPK</h3>
                <p class="text-3xl font-bold text-blue-800 mt-1"><?= number_format($current['ipk'], 2) ?></p>
                <p class="text-sm text-blue-600 mt-1">Total <?= $current['total_sks'] ?> SKS</p>
            </div>
            <div class="bg-green-50 p-4 rounded-lg border border-green-200 text-center">
                <h3 class="text-sm font-medium text-green-700 uppercase">Nilai Tertinggi</h3>
                <p class="text-3xl font-bold text-green-800 mt-1"><?= $current['nilai_tertinggi'] ?></p>
                <p class="text-sm text-green-600 mt-1"><?= $current['jumlah_nilai_a'] ?> Mata Kuliah</p>
            </div>
            <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200 text-center">
                <h3 class="text-sm font-medium text-yellow-700 uppercase">SKS Semester</h3>
                <p class="text-3xl font-bold text-yellow-800 mt-1"><?= $current['sks_semester'] ?></p>
                <p class="text-sm text-yellow-600 mt-1"><?= $current['jumlah_matkul'] ?> Mata Kuliah</p>
            </div>
        </div>
    </div>

    <!-- Tab Navigasi -->
    <div class="mb-6 border-b">
        <ul class="flex flex-wrap -mb-px" id="nilaiTab">
            <li class="mr-2">
                <a href="#" class="inline-block py-2 px-4 text-purple-600 border-b-2 border-purple-600 font-medium tab-link active" data-tab="semester-berjalan">
                    Semester Berjalan
                </a>
            </li>
            <li class="mr-2">
                <a href="#" class="inline-block py-2 px-4 text-gray-500 hover:text-gray-700 hover:border-gray-300 border-b-2 border-transparent tab-link" data-tab="riwayat-nilai">
                    Riwayat Nilai
                </a>
            </li>
            <li class="mr-2">
                <a href="#" class="inline-block py-2 px-4 text-gray-500 hover:text-gray-700 hover:border-gray-300 border-b-2 border-transparent tab-link" data-tab="transkrip">
                    Transkrip
                </a>
            </li>
        </ul>
    </div>

    <!-- Tabel Nilai Semester Berjalan -->
    <div class="tab-content active" id="semester-berjalan">
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border">
                <thead>
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="py-3 px-4 text-left">Kode</th>
                        <th class="py-3 px-4 text-left">Mata Kuliah</th>
                        <th class="py-3 px-4 text-center">SKS</th>
                        <th class="py-3 px-4 text-center">Absensi</th>
                        <th class="py-3 px-4 text-center">Tugas</th>
                        <th class="py-3 px-4 text-center">UTS</th>
                        <th class="py-3 px-4 text-center">UAS</th>
                        <th class="py-3 px-4 text-center">Nilai Akhir</th>
                        <th class="py-3 px-4 text-center">Grade</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach ($current['nilai'] as $nilai): ?>
                        <tr>
                            <td class="py-3 px-4"><?= $nilai['kode_mapel'] ?></td>
                            <td class="py-3 px-4"><?= $nilai['nama_mapel'] ?></td>
                            <td class="py-3 px-4 text-center"><?= $nilai['sks'] ?></td>
                            <td class="py-3 px-4 text-center"><?= $nilai['nilai_absensi'] ?></td>
                            <td class="py-3 px-4 text-center"><?= $nilai['nilai_tugas'] ?></td>
                            <td class="py-3 px-4 text-center"><?= $nilai['nilai_uts'] ?></td>
                            <td class="py-3 px-4 text-center"><?= $nilai['nilai_uas'] ?></td>
                            <td class="py-3 px-4 text-center"><?= $nilai['nilai_akhir'] ?></td>
                            <td class="py-3 px-4 text-center">
                                <?php
                                $bgColor = 'bg-green-100 text-green-800';
                                if ($nilai['grade'] == 'B') $bgColor = 'bg-blue-100 text-blue-800';
                                else if ($nilai['grade'] == 'C') $bgColor = 'bg-yellow-100 text-yellow-800';
                                else if ($nilai['grade'] == 'D') $bgColor = 'bg-orange-100 text-orange-800';
                                else if ($nilai['grade'] == 'E') $bgColor = 'bg-red-100 text-red-800';
                                ?>
                                <span class="px-2 py-1 <?= $bgColor ?> rounded-full text-xs"><?= $nilai['grade'] ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="2" class="py-3 px-4 font-medium">Total</td>
                        <td class="py-3 px-4 text-center font-medium"><?= $current['sks_semester'] ?></td>
                        <td colspan="4"></td>
                        <td class="py-3 px-4 text-center font-medium">
                            <?php
                            $avgNilaiAkhir = 0;
                            $count = count($current['nilai']);
                            foreach ($current['nilai'] as $nilai) {
                                $avgNilaiAkhir += $nilai['nilai_akhir'];
                            }
                            if ($count > 0) $avgNilaiAkhir = $avgNilaiAkhir / $count;
                            echo number_format($avgNilaiAkhir, 2);
                            ?>
                        </td>
                        <td class="py-3 px-4 text-center font-medium"><?= number_format($current['ip_semester'], 2) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Tabel Riwayat Nilai -->
    <div class="tab-content hidden" id="riwayat-nilai">
        <?php if (empty($history)): ?>
            <div class="py-4 text-center text-gray-500">
                <p>Belum ada riwayat nilai semester sebelumnya.</p>
            </div>
        <?php else: ?>
            <div class="mb-4">
                <label for="semester-select" class="block text-sm font-medium text-gray-700 mb-2">Pilih Semester</label>
                <select id="semester-select" class="border rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent">
                    <?php foreach ($history as $key => $item): ?>
                        <option value="<?= $key ?>"><?= $item['semester'] ?> - <?= $item['tahun'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <?php
            $firstKey = array_key_first($history);
            $firstItem = reset($history);
            ?>
            <div class="overflow-x-auto mt-4 semester-history" id="semester-history-<?= $firstKey ?>">
                <h3 class="text-lg font-semibold mb-4">Semester <?= $firstItem['semester'] ?> - <?= $firstItem['tahun'] ?></h3>
                <table class="min-w-full bg-white border">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700">
                            <th class="py-3 px-4 text-left">Kode</th>
                            <th class="py-3 px-4 text-left">Mata Kuliah</th>
                            <th class="py-3 px-4 text-center">SKS</th>
                            <th class="py-3 px-4 text-center">Nilai Akhir</th>
                            <th class="py-3 px-4 text-center">Grade</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <!-- Data dinamis akan diisi melalui JavaScript -->
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="2" class="py-3 px-4 font-medium">Total</td>
                            <td class="py-3 px-4 text-center font-medium"><?= $firstItem['total_sks'] ?></td>
                            <td class="py-3 px-4 text-center font-medium">-</td>
                            <td class="py-3 px-4 text-center font-medium"><?= number_format($firstItem['ip_semester'], 2) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Tabel Transkrip -->
    <div class="tab-content hidden" id="transkrip">
        <div class="overflow-x-auto">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-semibold">Transkrip Nilai</h3>
                    <p class="text-sm text-gray-600">NIM: <?= $transcript['nim'] ?> | Nama: <?= $transcript['nama'] ?></p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-semibold">IPK: <?= number_format($transcript['ipk'], 2) ?></p>
                    <p class="text-sm text-gray-600">Total SKS: <?= $transcript['total_sks'] ?></p>
                </div>
            </div>

            <table class="min-w-full bg-white border">
                <thead>
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="py-3 px-4 text-left">Kode</th>
                        <th class="py-3 px-4 text-left">Mata Kuliah</th>
                        <th class="py-3 px-4 text-center">SKS</th>
                        <th class="py-3 px-4 text-center">Semester</th>
                        <th class="py-3 px-4 text-center">Tahun</th>
                        <th class="py-3 px-4 text-center">Grade</th>
                        <th class="py-3 px-4 text-center">Bobot</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php
                    $semester = '';
                    $semesters = [];

                    // Kumpulkan data mata kuliah per semester
                    foreach ($transcript['nilai'] as $nilai) {
                        $semesterKey = $nilai['semester'] . '-' . $nilai['tahun_ajaran'];
                        if (!isset($semesters[$semesterKey])) {
                            $semesters[$semesterKey] = [
                                'semester' => $nilai['semester'],
                                'tahun_ajaran' => $nilai['tahun_ajaran'],
                                'mata_kuliah' => []
                            ];
                        }
                        $semesters[$semesterKey]['mata_kuliah'][] = $nilai;
                    }

                    // Urutkan semester dari yang terbaru
                    krsort($semesters);

                    // Tampilkan data
                    foreach ($semesters as $semesterKey => $semesterData):
                        $semester = $semesterData['semester'];
                        $tahunAjaran = $semesterData['tahun_ajaran'];
                    ?>
                        <tr class="bg-purple-50">
                            <td colspan="7" class="py-2 px-4 font-medium text-purple-800">Semester <?= $semester ?> - <?= $tahunAjaran ?></td>
                        </tr>
                        <?php foreach ($semesterData['mata_kuliah'] as $nilai): ?>
                            <tr>
                                <td class="py-2 px-4"><?= $nilai['kode_mapel'] ?></td>
                                <td class="py-2 px-4"><?= $nilai['nama_mapel'] ?></td>
                                <td class="py-2 px-4 text-center"><?= $nilai['sks'] ?></td>
                                <td class="py-2 px-4 text-center"><?= $nilai['semester'] ?></td>
                                <td class="py-2 px-4 text-center"><?= $nilai['tahun_ajaran'] ?></td>
                                <td class="py-2 px-4 text-center"><?= $nilai['grade'] ?></td>
                                <td class="py-2 px-4 text-center">
                                    <?php
                                    $bobot = 0;
                                    switch ($nilai['grade']) {
                                        case 'A':
                                            $bobot = 4.0;
                                            break;
                                        case 'B':
                                            $bobot = 3.0;
                                            break;
                                        case 'C':
                                            $bobot = 2.0;
                                            break;
                                        case 'D':
                                            $bobot = 1.0;
                                            break;
                                        case 'E':
                                            $bobot = 0.0;
                                            break;
                                    }
                                    echo number_format($bobot, 1);
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Informasi Nilai -->
    <div class="mt-8">
        <h3 class="text-lg font-semibold mb-3">Informasi Konversi Nilai</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-gray-50 p-3 rounded-lg border">
                <ul class="text-sm divide-y">
                    <li class="py-1 flex justify-between">
                        <span>A (4.0)</span>
                        <span>85 - 100</span>
                    </li>
                    <li class="py-1 flex justify-between">
                        <span>A- (3.7)</span>
                        <span>80 - 84</span>
                    </li>
                    <li class="py-1 flex justify-between">
                        <span>B+ (3.3)</span>
                        <span>75 - 79</span>
                    </li>
                </ul>
            </div>
            <div class="bg-gray-50 p-3 rounded-lg border">
                <ul class="text-sm divide-y">
                    <li class="py-1 flex justify-between">
                        <span>B (3.0)</span>
                        <span>70 - 74</span>
                    </li>
                    <li class="py-1 flex justify-between">
                        <span>B- (2.7)</span>
                        <span>65 - 69</span>
                    </li>
                    <li class="py-1 flex justify-between">
                        <span>C+ (2.3)</span>
                        <span>60 - 64</span>
                    </li>
                </ul>
            </div>
            <div class="bg-gray-50 p-3 rounded-lg border">
                <ul class="text-sm divide-y">
                    <li class="py-1 flex justify-between">
                        <span>C (2.0)</span>
                        <span>55 - 59</span>
                    </li>
                    <li class="py-1 flex justify-between">
                        <span>C- (1.7)</span>
                        <span>50 - 54</span>
                    </li>
                    <li class="py-1 flex justify-between">
                        <span>D (1.0)</span>
                        <span>40 - 49</span>
                    </li>
                </ul>
            </div>
            <div class="bg-gray-50 p-3 rounded-lg border">
                <ul class="text-sm divide-y">
                    <li class="py-1 flex justify-between">
                        <span>E (0.0)</span>
                        <span>0 - 39</span>
                    </li>
                    <li class="py-1 flex justify-between">
                        <span>T</span>
                        <span>Tidak Lengkap</span>
                    </li>
                    <li class="py-1 flex justify-between">
                        <span>K</span>
                        <span>Kosong/Tidak Ada</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Tombol Download -->
    <div class="mt-6 flex justify-end">
        <button class="flex items-center px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
            Download Laporan Nilai
        </button>
    </div>
</div>

<!-- Script untuk Tab Navigation -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabLinks = document.querySelectorAll('.tab-link');
        const tabContents = document.querySelectorAll('.tab-content');

        tabLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();

                // Nonaktifkan semua tab
                tabLinks.forEach(item => {
                    item.classList.remove('text-purple-600', 'border-purple-600');
                    item.classList.add('text-gray-500', 'border-transparent');
                });

                // Sembunyikan semua konten
                tabContents.forEach(content => {
                    content.classList.add('hidden');
                    content.classList.remove('active');
                });

                // Aktifkan tab yang diklik
                this.classList.remove('text-gray-500', 'border-transparent');
                this.classList.add('text-purple-600', 'border-purple-600');

                // Tampilkan konten yang sesuai
                const tabId = this.getAttribute('data-tab');
                document.getElementById(tabId).classList.remove('hidden');
                document.getElementById(tabId).classList.add('active');
            });
        });

        // Event listener untuk pilihan semester pada riwayat nilai
        const semesterSelect = document.getElementById('semester-select');
        if (semesterSelect) {
            semesterSelect.addEventListener('change', function() {
                const selectedSemesterId = this.value;

                // Sembunyikan semua konten semester
                document.querySelectorAll('.semester-history').forEach(content => {
                    content.style.display = 'none';
                });

                // Tampilkan semester yang dipilih
                const selectedSemesterContent = document.getElementById('semester-history-' + selectedSemesterId);
                if (selectedSemesterContent) {
                    selectedSemesterContent.style.display = 'block';
                }
            });
        }
    });
</script>

<?= $this->endSection() ?>