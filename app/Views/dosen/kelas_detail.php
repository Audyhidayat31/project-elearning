<?= $this->extend('dosen_class_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6"><?= $kelas['nama_kelas'] ?> - <?= $jadwal['nama_mapel'] ?></h2>

    <!-- Informasi Kelas -->
    <div class="bg-green-50 p-4 rounded-lg border border-green-200 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <h3 class="text-lg font-semibold mb-3">Informasi Umum</h3>
                <div class="grid grid-cols-2 gap-2">
                    <div class="text-sm font-medium text-gray-600">Mata Kuliah:</div>
                    <div class="text-sm"><?= $jadwal['nama_mapel'] ?></div>

                    <div class="text-sm font-medium text-gray-600">Kode MK:</div>
                    <div class="text-sm"><?= $jadwal['kode_mapel'] ?></div>

                    <div class="text-sm font-medium text-gray-600">SKS:</div>
                    <div class="text-sm"><?= $jadwal['sks'] ?? '3' ?></div>

                    <div class="text-sm font-medium text-gray-600">Semester:</div>
                    <div class="text-sm"><?= $jadwal['nama_semester'] ?> <?= $jadwal['tahun_ajaran'] ?></div>

                    <div class="text-sm font-medium text-gray-600">Status:</div>
                    <div class="text-sm">
                        <?php if ($is_active): ?>
                            <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">Aktif</span>
                        <?php else: ?>
                            <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full">Tidak Aktif</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div>
                <h3 class="text-lg font-semibold mb-3">Jadwal & Lokasi</h3>
                <div class="grid grid-cols-2 gap-2">
                    <div class="text-sm font-medium text-gray-600">Hari:</div>
                    <div class="text-sm"><?= $jadwal['hari'] ?></div>

                    <div class="text-sm font-medium text-gray-600">Jam:</div>
                    <div class="text-sm"><?= substr($jadwal['jam_mulai'], 0, 5) ?> - <?= substr($jadwal['jam_selesai'], 0, 5) ?></div>

                    <div class="text-sm font-medium text-gray-600">Ruang:</div>
                    <div class="text-sm"><?= $jadwal['nama_ruangan'] ?></div>

                    <div class="text-sm font-medium text-gray-600">Kode Ruang:</div>
                    <div class="text-sm"><?= $jadwal['kode_ruangan'] ?></div>

                    <div class="text-sm font-medium text-gray-600">Pertemuan:</div>
                    <div class="text-sm"><?= $pertemuan_saat_ini ?> dari <?= $total_pertemuan ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Kelas -->
    <div class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
            <div class="flex items-center">
                <div class="rounded-full bg-blue-100 p-3 mr-4">
                    <svg class="h-6 w-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Jumlah Mahasiswa</div>
                    <div class="text-xl font-bold"><?= $jumlah_mahasiswa ?></div>
                </div>
            </div>
        </div>
        <div class="bg-green-50 p-4 rounded-lg border border-green-200">
            <div class="flex items-center">
                <div class="rounded-full bg-green-100 p-3 mr-4">
                    <svg class="h-6 w-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Tingkat Kehadiran</div>
                    <div class="text-xl font-bold"><?= $statistik_absensi['persentase_kehadiran'] ?>%</div>
                </div>
            </div>
        </div>
        <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
            <div class="flex items-center">
                <div class="rounded-full bg-purple-100 p-3 mr-4">
                    <svg class="h-6 w-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Tugas Terkumpul</div>
                    <div class="text-xl font-bold"><?= $statistik_tugas['persentase_submission'] ?>%</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Akses Cepat -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="/dosen/list-kelas/<?= $id ?>/absensi" class="bg-green-600 hover:bg-green-700 text-white p-4 rounded-lg shadow-sm flex items-center">
            <div class="rounded-full bg-green-500 p-2 mr-3">
                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <div class="font-bold">Absensi</div>
                <div class="text-sm text-green-100">Kelola absensi kelas</div>
            </div>
        </a>

        <a href="/dosen/list-kelas/<?= $id ?>/materi" class="bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-lg shadow-sm flex items-center">
            <div class="rounded-full bg-blue-500 p-2 mr-3">
                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <div>
                <div class="font-bold">Materi</div>
                <div class="text-sm text-blue-100">Kelola materi pembelajaran</div>
            </div>
        </a>

        <a href="/dosen/list-kelas/<?= $id ?>/tugas" class="bg-purple-600 hover:bg-purple-700 text-white p-4 rounded-lg shadow-sm flex items-center">
            <div class="rounded-full bg-purple-500 p-2 mr-3">
                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
            </div>
            <div>
                <div class="font-bold">Tugas</div>
                <div class="text-sm text-purple-100">Kelola tugas dan ujian</div>
            </div>
        </a>

        <a href="/dosen/list-kelas/<?= $id ?>/nilai" class="bg-yellow-600 hover:bg-yellow-700 text-white p-4 rounded-lg shadow-sm flex items-center">
            <div class="rounded-full bg-yellow-500 p-2 mr-3">
                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path>
                </svg>
            </div>
            <div>
                <div class="font-bold">Nilai</div>
                <div class="text-sm text-yellow-100">Kelola nilai mahasiswa</div>
            </div>
        </a>
    </div>
</div>
<?= $this->endSection() ?>