<?= $this->extend('mahasiswa_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Dashboard Mahasiswa</h2>

    <div class="flex items-center bg-purple-50 p-4 rounded-lg border border-purple-200 mb-6">
        <div class="mr-4">
            <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center text-purple-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
        </div>
        <div>
            <h3 class="text-lg font-medium">Selamat Datang, <?= $mahasiswa['nama_lengkap'] ?? 'Mahasiswa' ?></h3>
            <p class="text-sm text-gray-600">NIM: <?= $mahasiswa['nim'] ?? '-' ?> | Jurusan: <?= $mahasiswa['jurusan_id'] ?? '-' ?> | Angkatan: <?= $mahasiswa['angkatan'] ?? '-' ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Card Mata Kuliah -->
        <div class="bg-blue-50 p-6 rounded-lg border border-blue-200">
            <div class="text-center">
                <div class="text-3xl font-bold text-blue-800 mb-1"><?= $jumlahMapel ?? '0' ?></div>
                <div class="text-sm text-gray-600">Mata Kuliah</div>
            </div>
        </div>

        <!-- Card Absensi -->
        <div class="bg-green-50 p-6 rounded-lg border border-green-200">
            <div class="text-center">
                <div class="text-3xl font-bold text-green-800 mb-1"><?= $persentaseKehadiran ?? '0' ?>%</div>
                <div class="text-sm text-gray-600">Tingkat Kehadiran</div>
            </div>
        </div>

        <!-- Card Tugas -->
        <div class="bg-yellow-50 p-6 rounded-lg border border-yellow-200">
            <div class="text-center">
                <div class="text-3xl font-bold text-yellow-800 mb-1"><?= $jumlahTugasMenunggu ?? '0' ?></div>
                <div class="text-sm text-gray-600">Tugas Menunggu</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Jadwal Hari Ini -->
        <div>
            <h3 class="text-xl font-semibold mb-4">Jadwal Hari Ini</h3>
            <div class="bg-gray-50 rounded-lg border">
                <?php if (empty($jadwalHariIni)) : ?>
                    <div class="p-4 text-center text-gray-500">
                        Tidak ada jadwal untuk hari ini
                    </div>
                <?php else : ?>
                    <?php foreach ($jadwalHariIni as $index => $jadwal) : ?>
                        <div class="p-4 <?= $index < count($jadwalHariIni) - 1 ? 'border-b' : '' ?>">
                            <div class="flex">
                                <div class="w-20 text-center p-2 bg-blue-100 text-blue-800 rounded">
                                    <div class="text-xs"><?= substr($jadwal['jam_mulai'] ?? '00:00', 0, 5) ?></div>
                                    <div class="font-medium"><?= substr($jadwal['jam_selesai'] ?? '00:00', 0, 5) ?></div>
                                </div>
                                <div class="ml-4">
                                    <h4 class="font-medium"><?= $jadwal['nama_mapel'] ?? 'Mata Kuliah' ?></h4>
                                    <p class="text-sm text-gray-500">
                                        <?= $jadwal['dosen'] ?? 'Dosen' ?> •
                                        <?= $jadwal['nama_ruangan'] ?? 'Ruangan' ?>
                                    </p>
                                    <?php if (isset($jadwal['status_absensi']) && $jadwal['status_absensi'] == 'active') : ?>
                                        <span class="inline-block mt-1 bg-green-100 text-green-800 text-xs px-2 py-1 rounded">Absensi Dibuka</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tugas Terbaru -->
        <div>
            <h3 class="text-xl font-semibold mb-4">Tugas Terbaru</h3>
            <div class="bg-gray-50 rounded-lg border divide-y">
                <?php if (empty($tugasTerbaru)) : ?>
                    <div class="p-4 text-center text-gray-500">
                        Tidak ada tugas terbaru
                    </div>
                <?php else : ?>
                    <?php foreach ($tugasTerbaru as $tugas) : ?>
                        <div class="p-4">
                            <div class="flex justify-between">
                                <div>
                                    <h4 class="font-medium"><?= $tugas['judul'] ?? 'Tugas' ?></h4>
                                    <p class="text-sm text-gray-500">
                                        <?= $tugas['nama_mapel'] ?? 'Mata Kuliah' ?> •
                                        <?= isset($tugas['nama_dosen']) ?
                                            (($tugas['gelar_depan'] ? $tugas['gelar_depan'] . ' ' : '') .
                                                $tugas['nama_dosen'] .
                                                ($tugas['gelar_belakang'] ? ', ' . $tugas['gelar_belakang'] : '')) : 'Dosen' ?>
                                    </p>
                                </div>
                                <?php if (isset($tugas['submission_status']) && $tugas['submission_status'] != 'graded'): ?>
                                    <span class="text-sm <?= isset($tugas['deadline_label']) && $tugas['deadline_label'] == 'Deadline Hari Ini' ? 'text-red-500' : 'text-gray-500' ?>">
                                        Deadline: <?= isset($tugas['deadline_label']) ? $tugas['deadline_label'] : '-' ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-sm text-green-500">
                                        Nilai: <?= isset($tugas['score']) ? $tugas['score'] : '-' ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <?php if (isset($tugas['submission_status']) && $tugas['submission_status'] != 'graded'): ?>
                                <div class="mt-2 flex justify-end">
                                    <a href="/mahasiswa/assignments/<?= $tugas['assignment_id'] ?? '' ?>" class="text-sm text-blue-600 hover:underline">Kerjakan</a>
                                </div>
                            <?php else: ?>
                                <div class="mt-2 flex justify-end">
                                    <a href="/mahasiswa/assignments/<?= $tugas['assignment_id'] ?? '' ?>" class="text-sm text-blue-600 hover:underline">Lihat Detail</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                    <div class="p-3 bg-gray-100">
                        <a href="/mahasiswa/assignments" class="text-sm text-blue-600 hover:underline">Lihat Semua Tugas</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-xl font-semibold mb-4">Materi Terbaru</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php if (empty($materiTerbaru)) : ?>
                <div class="col-span-3 p-4 text-center text-gray-500 bg-gray-50 rounded-lg border">
                    Belum ada materi yang diunggah
                </div>
            <?php else : ?>
                <?php foreach ($materiTerbaru as $materi) : ?>
                    <div class="bg-gray-50 p-4 rounded-lg border">
                        <div class="flex justify-between items-start mb-2">
                            <h4 class="font-medium"><?= $materi['judul'] ?? 'Materi' ?></h4>
                            <span class="text-xs text-gray-500"><?= $materi['upload_date'] ?? '-' ?></span>
                        </div>
                        <p class="text-sm text-gray-500 mb-3">
                            <?= $materi['nama_mapel'] ?? 'Mata Kuliah' ?> • <?= $materi['pertemuan'] ?? 'Pertemuan' ?>
                        </p>
                        <div class="flex justify-end">
                            <a href="/mahasiswa/materi/<?= $materi['materi_id'] ?? '' ?>" class="text-sm text-blue-600 hover:underline">Lihat Materi</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div>
        <h3 class="text-xl font-semibold mt-6">Daftar Mata Kuliah</h3>
        <div class="bg-gray-50 rounded-lg border mb-8">
            <?php if (empty($daftarJadwal)) : ?>
                <div class="p-4 text-center text-gray-500">
                    Tidak ada mata kuliah yang diikuti
                </div>
            <?php else : ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="py-2 px-4 text-left text-sm font-semibold text-gray-700">Mata Kuliah</th>
                                <th class="py-2 px-4 text-left text-sm font-semibold text-gray-700">Kelas</th>
                                <th class="py-2 px-4 text-left text-sm font-semibold text-gray-700">Dosen</th>
                                <th class="py-2 px-4 text-left text-sm font-semibold text-gray-700">Hari</th>
                                <th class="py-2 px-4 text-left text-sm font-semibold text-gray-700">Jam</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $hariIni = date('l');
                            $namaHariIndonesia = [
                                'Monday' => 'Senin',
                                'Tuesday' => 'Selasa',
                                'Wednesday' => 'Rabu',
                                'Thursday' => 'Kamis',
                                'Friday' => 'Jumat',
                                'Saturday' => 'Sabtu',
                                'Sunday' => 'Minggu'
                            ];
                            $hariIni = $namaHariIndonesia[$hariIni] ?? '';

                            foreach ($daftarJadwal as $jadwal) :
                                $isToday = ($jadwal['hari'] === $hariIni);
                            ?>
                                <tr class="<?= $isToday ? 'bg-green-50' : '' ?> border-b">
                                    <td class="py-3 px-4">
                                        <div class="font-medium"><?= $jadwal['nama_mapel'] ?? '-' ?></div>
                                        <div class="text-xs text-gray-500"><?= $jadwal['kode_mapel'] ?? '-' ?></div>
                                    </td>
                                    <td class="py-3 px-4"><?= $jadwal['nama_kelas'] ?? '-' ?></td>
                                    <td class="py-3 px-4">
                                        <?php
                                        $namaDosen = '';
                                        if (!empty($jadwal['nama_dosen'])) {
                                            $namaDosen = ($jadwal['gelar_depan'] ? $jadwal['gelar_depan'] . ' ' : '') .
                                                $jadwal['nama_dosen'] .
                                                ($jadwal['gelar_belakang'] ? ', ' . $jadwal['gelar_belakang'] : '');
                                        } else {
                                            $namaDosen = '-';
                                        }
                                        echo $namaDosen;
                                        ?>
                                    </td>
                                    <td class="py-3 px-4">
                                        <?php if ($isToday): ?>
                                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2 py-1 rounded"><?= $jadwal['hari'] ?? '-' ?></span>
                                        <?php else: ?>
                                            <?= $jadwal['hari'] ?? '-' ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 px-4">
                                        <?php
                                        if (!empty($jadwal['jam_mulai']) && !empty($jadwal['jam_selesai'])) {
                                            echo substr($jadwal['jam_mulai'], 0, 5) . ' - ' . substr($jadwal['jam_selesai'], 0, 5);
                                        } else {
                                            echo '-';
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>