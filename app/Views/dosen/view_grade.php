<?= $this->extend('dosen_class_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">


    <!-- Informasi Nilai -->
    <div class="bg-blue-50 p-6 rounded-lg border border-blue-200 mb-6">
        <div class="flex flex-col md:flex-row">
            <div class="flex-1">
                <h3 class="text-xl font-bold text-blue-800">Nilai <?= $mapel['nama_mapel'] ?> (<?= $kelas['nama_kelas'] ?>)</h3>
                <p class="text-gray-600 mt-2"><?= $semester['nama_semester'] ?> <?= $semester['tahun_ajaran'] ?></p>

                <div class="mt-4 grid grid-cols-2 gap-4">
                    <div>
                        <span class="text-sm font-medium text-gray-600">Tahun Akademik:</span>
                        <span class="text-sm ml-1"><?= $semester['tahun_ajaran'] ?></span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-600">Semester:</span>
                        <span class="text-sm ml-1"><?= $semester['nama_semester'] ?></span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-600">Mata Kuliah:</span>
                        <span class="text-sm ml-1"><?= $mapel['nama_mapel'] ?></span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-600">Kelas:</span>
                        <span class="text-sm ml-1"><?= $kelas['nama_kelas'] ?></span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-600">Jumlah Mahasiswa:</span>
                        <span class="text-sm ml-1"><?= $jumlah_mahasiswa ?></span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-600">Dosen:</span>
                        <span class="text-sm ml-1"><?= $dosen['nama_lengkap'] ?></span>
                    </div>
                </div>
            </div>

            <div class="mt-4 md:mt-0 md:ml-6 md:w-1/3 flex flex-col justify-center items-center">
                <div class="w-full bg-white p-4 rounded-lg border border-gray-200">
                    <div class="text-center mb-2">
                        <div class="text-sm font-medium text-gray-600">Nilai Rata-rata</div>
                        <div class="text-3xl font-bold text-blue-600"><?= $rata_rata_nilai ?></div>
                    </div>
                    <div class="bg-gray-200 h-1.5 rounded-full overflow-hidden">
                        <div class="bg-blue-600 h-1.5 rounded-full" style="width: <?= $rata_rata_nilai ?>%"></div>
                    </div>
                    <div class="mt-2 flex justify-between text-xs text-gray-500">
                        <div>0</div>
                        <div>100</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Komposisi Nilai -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold mb-3">Komposisi Nilai</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                <div class="flex items-center">
                    <div class="rounded-full bg-green-100 p-3 mr-4">
                        <svg class="h-6 w-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Kehadiran</div>
                        <div class="text-lg font-bold"><?= $komposisi_nilai['nilai_kehadiran'] ?>%</div>
                    </div>
                </div>
            </div>
            <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                <div class="flex items-center">
                    <div class="rounded-full bg-yellow-100 p-3 mr-4">
                        <svg class="h-6 w-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Tugas</div>
                        <div class="text-lg font-bold"><?= $komposisi_nilai['nilai_tugas'] ?>%</div>
                    </div>
                </div>
            </div>
            <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                <div class="flex items-center">
                    <div class="rounded-full bg-purple-100 p-3 mr-4">
                        <svg class="h-6 w-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">UTS</div>
                        <div class="text-lg font-bold"><?= $komposisi_nilai['nilai_uts'] ?>%</div>
                    </div>
                </div>
            </div>
            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                <div class="flex items-center">
                    <div class="rounded-full bg-blue-100 p-3 mr-4">
                        <svg class="h-6 w-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">UAS</div>
                        <div class="text-lg font-bold"><?= $komposisi_nilai['nilai_uas'] ?>%</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Distribusi Nilai -->
    <div class="mb-6 bg-white rounded-lg border p-4">
        <h3 class="text-lg font-semibold mb-4">Distribusi Nilai</h3>
        <div class="flex items-center mb-2">
            <div class="w-1/5 text-center">
                <div class="h-24 mx-auto w-16 bg-red-100 flex items-end justify-center rounded-t">
                    <div class="bg-red-500 w-12 rounded-t" style="height: <?= min(100, max(5, $distribusi_nilai['E'] / $jumlah_mahasiswa * 100)) ?>%"></div>
                </div>
                <div class="mt-2 text-sm font-medium">E (0-50)</div>
                <div class="text-xs text-gray-500"><?= $distribusi_nilai['E'] ?> Mahasiswa</div>
            </div>
            <div class="w-1/5 text-center">
                <div class="h-24 mx-auto w-16 bg-orange-100 flex items-end justify-center rounded-t">
                    <div class="bg-orange-500 w-12 rounded-t" style="height: <?= min(100, max(5, $distribusi_nilai['D'] / $jumlah_mahasiswa * 100)) ?>%"></div>
                </div>
                <div class="mt-2 text-sm font-medium">D (51-60)</div>
                <div class="text-xs text-gray-500"><?= $distribusi_nilai['D'] ?> Mahasiswa</div>
            </div>
            <div class="w-1/5 text-center">
                <div class="h-24 mx-auto w-16 bg-yellow-100 flex items-end justify-center rounded-t">
                    <div class="bg-yellow-500 w-12 rounded-t" style="height: <?= min(100, max(5, $distribusi_nilai['C'] / $jumlah_mahasiswa * 100)) ?>%"></div>
                </div>
                <div class="mt-2 text-sm font-medium">C (61-70)</div>
                <div class="text-xs text-gray-500"><?= $distribusi_nilai['C'] ?> Mahasiswa</div>
            </div>
            <div class="w-1/5 text-center">
                <div class="h-24 mx-auto w-16 bg-blue-100 flex items-end justify-center rounded-t">
                    <div class="bg-blue-500 w-12 rounded-t" style="height: <?= min(100, max(5, $distribusi_nilai['B'] / $jumlah_mahasiswa * 100)) ?>%"></div>
                </div>
                <div class="mt-2 text-sm font-medium">B (71-80)</div>
                <div class="text-xs text-gray-500"><?= $distribusi_nilai['B'] ?> Mahasiswa</div>
            </div>
            <div class="w-1/5 text-center">
                <div class="h-24 mx-auto w-16 bg-green-100 flex items-end justify-center rounded-t">
                    <div class="bg-green-500 w-12 rounded-t" style="height: <?= min(100, max(5, $distribusi_nilai['A'] / $jumlah_mahasiswa * 100)) ?>%"></div>
                </div>
                <div class="mt-2 text-sm font-medium">A (81-100)</div>
                <div class="text-xs text-gray-500"><?= $distribusi_nilai['A'] ?> Mahasiswa</div>
            </div>
        </div>
    </div>

    <!-- Daftar Nilai Mahasiswa -->
    <div class="bg-white rounded-lg border mb-6">
        <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
            <h3 class="font-semibold">Daftar Nilai Mahasiswa</h3>
            <div class="flex items-center space-x-2">
                <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/nilai/edit') ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">Edit Nilai</a>
                <button class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm ml-2">Ekspor Nilai</button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIM</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Absensi (<?= $komposisi_nilai['nilai_kehadiran'] ?>%)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tugas (<?= $komposisi_nilai['nilai_tugas'] ?>%)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">UTS (<?= $komposisi_nilai['nilai_uts'] ?>%)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">UAS (<?= $komposisi_nilai['nilai_uas'] ?>%)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai Akhir</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php $no = 1; ?>
                    <?php if (empty($nilai_mahasiswa)): ?>
                        <tr>
                            <td colspan="9" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data nilai untuk kelas ini</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($nilai_mahasiswa as $nilai): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $no++ ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><?= $nilai['nim'] ?? '-' ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $nilai['nama_lengkap'] ?? '-' ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= isset($nilai['nilai_absensi']) ? number_format($nilai['nilai_absensi'], 0) : '-' ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= isset($nilai['nilai_tugas']) ? number_format($nilai['nilai_tugas'], 0) : '-' ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= isset($nilai['nilai_uts']) ? number_format($nilai['nilai_uts'], 0) : '-' ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= isset($nilai['nilai_uas']) ? number_format($nilai['nilai_uas'], 0) : '-' ?></td>
                                <?php
                                $colorClass = 'text-gray-700';
                                if (isset($nilai['nilai_akhir'])) {
                                    if ($nilai['nilai_akhir'] >= 80) {
                                        $colorClass = 'text-green-700';
                                    } elseif ($nilai['nilai_akhir'] >= 70) {
                                        $colorClass = 'text-blue-700';
                                    } elseif ($nilai['nilai_akhir'] >= 60) {
                                        $colorClass = 'text-yellow-700';
                                    } elseif ($nilai['nilai_akhir'] >= 50) {
                                        $colorClass = 'text-orange-700';
                                    } else {
                                        $colorClass = 'text-red-700';
                                    }
                                }
                                ?>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium <?= $colorClass ?>">
                                    <?= isset($nilai['nilai_akhir']) ? number_format($nilai['nilai_akhir'], 2) : '-' ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if (isset($nilai['grade'])): ?>
                                        <?php
                                        $gradeClass = 'bg-red-100 text-red-800';
                                        if ($nilai['grade'] == 'A') {
                                            $gradeClass = 'bg-green-100 text-green-800';
                                        } elseif ($nilai['grade'] == 'B') {
                                            $gradeClass = 'bg-blue-100 text-blue-800';
                                        } elseif ($nilai['grade'] == 'C') {
                                            $gradeClass = 'bg-yellow-100 text-yellow-800';
                                        } elseif ($nilai['grade'] == 'D') {
                                            $gradeClass = 'bg-orange-100 text-orange-800';
                                        }
                                        ?>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $gradeClass ?>"><?= $nilai['grade'] ?></span>
                                    <?php else: ?>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if (!empty($nilai_mahasiswa) && count($nilai_mahasiswa) > 5): ?>
            <div class="p-3 bg-gray-50 flex items-center justify-between">
                <div class="text-sm text-gray-500">Menampilkan <?= count($nilai_mahasiswa) ?> dari <?= $jumlah_mahasiswa ?> mahasiswa</div>
                <div class="flex space-x-1">
                    <button class="px-3 py-1 bg-gray-200 rounded text-sm">Sebelumnya</button>
                    <button class="px-3 py-1 bg-green-600 text-white rounded text-sm">1</button>
                    <button class="px-3 py-1 bg-gray-200 rounded text-sm">2</button>
                    <button class="px-3 py-1 bg-gray-200 rounded text-sm">3</button>
                    <button class="px-3 py-1 bg-gray-200 rounded text-sm">Selanjutnya</button>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>