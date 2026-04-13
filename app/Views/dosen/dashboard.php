<?= $this->extend('dosen_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Dashboard Dosen</h2>

    <div class="flex items-center bg-green-50 p-4 rounded-lg border border-green-200 mb-6">
        <div class="mr-4">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center text-green-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
        </div>
        <div>
            <h3 class="text-lg font-medium">Selamat Datang, <?= $dosen['gelar_depan'] ? $dosen['gelar_depan'] . ' ' : '' ?><?= $dosen['nama_lengkap'] ?><?= $dosen['gelar_belakang'] ? ', ' . $dosen['gelar_belakang'] : '' ?></h3>
            <p class="text-sm text-gray-600">NIP: <?= $dosen['nip'] ?> | Dosen <?= $dosen['spesialisasi'] ?? '' ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8" id="kelas-aktif-container">
        <!-- Card Kelas Aktif - akan diisi dengan Javascript -->
        <div class="bg-blue-50 p-6 rounded-lg border border-blue-200">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Kelas Aktif</h3>
                <div id="kelas-aktif-count" class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">0 Kelas</div>
            </div>
            <ul class="space-y-2" id="kelas-aktif-list">
                <!-- Akan diisi dengan Javascript -->
                <li class="flex justify-between">
                    <span>Memuat data...</span>
                    <span></span>
                </li>
            </ul>
        </div>

        <!-- Card Pertemuan Hari Ini -->
        <div class="bg-yellow-50 p-6 rounded-lg border border-yellow-200">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Pertemuan Hari Ini</h3>
                <div id="pertemuan-count" class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">0 Pertemuan</div>
            </div>
            <ul class="space-y-3" id="jadwal-hari-ini">
                <!-- Akan diisi dengan Javascript -->
                <li class="flex items-center">
                    <div class="h-2 w-2 bg-yellow-500 rounded-full mr-2"></div>
                    <div class="flex-1">
                        <p class="font-medium">Memuat data...</p>
                        <p class="text-sm text-gray-500"></p>
                    </div>
                </li>
            </ul>
        </div>

        <!-- Card Tugas -->
        <div class="bg-purple-50 p-6 rounded-lg border border-purple-200">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Tugas Aktif</h3>
                <div id="tugas-count" class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium">0 Tugas</div>
            </div>
            <ul class="space-y-2" id="tugas-list">
                <!-- Akan diisi dengan Javascript -->
                <li class="flex justify-between">
                    <span>Memuat data...</span>
                    <span class="text-sm text-gray-500"></span>
                </li>
            </ul>
            <a href="<?= base_url('dosen/list-tugas') ?>" class="inline-block mt-4 text-sm text-blue-600 hover:underline">Lihat Semua Tugas</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Status Absensi -->
        <div>
            <h3 class="text-xl font-semibold mb-4">Status Absensi</h3>
            <div class="bg-gray-50 rounded-lg border p-4" id="status-absensi-container">
                <!-- Akan diisi dengan Javascript -->
                <div id="no-absensi" class="text-center py-4">
                    <p class="text-gray-500">Tidak ada absensi aktif saat ini</p>
                </div>

                <div id="absensi-active" class="hidden">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h4 class="font-medium" id="absensi-mapel"></h4>
                            <p class="text-sm text-gray-500" id="absensi-pertemuan"></p>
                        </div>
                        <div>
                            <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">Absensi Aktif</span>
                        </div>
                    </div>
                    <div class="flex mb-2">
                        <div class="w-1/4 text-center">
                            <div class="text-2xl font-bold text-green-600" id="absensi-hadir">0</div>
                            <div class="text-xs text-gray-500">Hadir</div>
                        </div>
                        <div class="w-1/4 text-center">
                            <div class="text-2xl font-bold text-red-600" id="absensi-absen">0</div>
                            <div class="text-xs text-gray-500">Absen</div>
                        </div>
                        <div class="w-1/4 text-center">
                            <div class="text-2xl font-bold text-yellow-600" id="absensi-izin">0</div>
                            <div class="text-xs text-gray-500">Izin</div>
                        </div>
                        <div class="w-1/4 text-center">
                            <div class="text-2xl font-bold text-blue-600" id="absensi-sakit">0</div>
                            <div class="text-xs text-gray-500">Sakit</div>
                        </div>
                    </div>
                    <a href="#" id="absensi-link" class="inline-block text-sm text-blue-600 hover:underline">Kelola Absensi</a>
                </div>
            </div>
        </div>

        <!-- Materi Terbaru -->
        <div>
            <h3 class="text-xl font-semibold mb-4">Materi Terbaru</h3>
            <div class="bg-gray-50 rounded-lg border divide-y" id="materi-terbaru-container">
                <!-- Akan diisi dengan Javascript -->
                <div class="p-4" id="materi-loading">
                    <div class="flex justify-between items-start">
                        <div>
                            <h4 class="font-medium">Memuat data...</h4>
                            <p class="text-sm text-gray-500"></p>
                        </div>
                    </div>
                </div>
                <div class="p-3 bg-gray-100">
                    <a href="<?= base_url('dosen/list-materi') ?>" class="text-sm text-blue-600 hover:underline">Lihat Semua Materi</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Fungsi untuk memformat tanggal
        function formatTanggal(dateString) {
            const options = {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            };
            return new Date(dateString).toLocaleDateString('id-ID', options);
        }

        // Fungsi untuk menghitung selisih hari
        function hitungSelisihHari(dateString) {
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            const targetDate = new Date(dateString);
            targetDate.setHours(0, 0, 0, 0);

            const diffTime = targetDate - today;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            if (diffDays === 0) return 'Hari Ini';
            if (diffDays === 1) return 'Besok';
            if (diffDays < 0) return Math.abs(diffDays) + ' hari yang lalu';
            return diffDays + ' hari lagi';
        }

        // Ambil data kelas aktif
        fetch('<?= base_url('dosen/api/kelas/active') ?>')
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data.length > 0) {
                    const kelasContainer = document.getElementById('kelas-aktif-list');
                    const kelasCount = document.getElementById('kelas-aktif-count');

                    kelasContainer.innerHTML = '';
                    kelasCount.textContent = data.data.length + ' Kelas';

                    data.data.forEach(kelas => {
                        const li = document.createElement('li');
                        li.className = 'flex justify-between';
                        li.innerHTML = `
                            <span>${kelas.nama_mapel}</span>
                            <span class="text-sm text-gray-500">${kelas.nama_kelas}</span>
                        `;
                        kelasContainer.appendChild(li);
                    });
                } else {
                    document.getElementById('kelas-aktif-list').innerHTML = `
                        <li class="text-center py-2 text-gray-500">Tidak ada kelas aktif</li>
                    `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('kelas-aktif-list').innerHTML = `
                    <li class="text-center py-2 text-gray-500">Gagal memuat data</li>
                `;
            });

        // Ambil data jadwal hari ini
        fetch('<?= base_url('dosen/api/jadwal/today') ?>')
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data.length > 0) {
                    const jadwalContainer = document.getElementById('jadwal-hari-ini');
                    const pertemuanCount = document.getElementById('pertemuan-count');

                    jadwalContainer.innerHTML = '';
                    pertemuanCount.textContent = data.data.length + ' Pertemuan';

                    data.data.forEach(jadwal => {
                        const li = document.createElement('li');
                        li.className = 'flex items-center';
                        li.innerHTML = `
                            <div class="h-2 w-2 bg-yellow-500 rounded-full mr-2"></div>
                            <div class="flex-1">
                                <p class="font-medium">${jadwal.nama_mapel} (${jadwal.nama_kelas})</p>
                                <p class="text-sm text-gray-500">${jadwal.jam_mulai} - ${jadwal.jam_selesai} | ${jadwal.nama_ruangan}</p>
                            </div>
                            <a href="<?= base_url('dosen/list-kelas/') ?>${jadwal.kelas_id}/absensi" class="text-sm text-blue-600 hover:underline">Absensi</a>
                        `;
                        jadwalContainer.appendChild(li);
                    });
                } else {
                    document.getElementById('jadwal-hari-ini').innerHTML = `
                        <li class="text-center py-2 text-gray-500">Tidak ada jadwal hari ini</li>
                    `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('jadwal-hari-ini').innerHTML = `
                    <li class="text-center py-2 text-gray-500">Gagal memuat data</li>
                `;
            });

        // Ambil data tugas aktif
        fetch('<?= base_url('dosen/api/tugas/active') ?>')
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data.length > 0) {
                    const tugasContainer = document.getElementById('tugas-list');
                    const tugasCount = document.getElementById('tugas-count');

                    tugasContainer.innerHTML = '';
                    tugasCount.textContent = data.data.length + ' Tugas';

                    data.data.forEach(tugas => {
                        const li = document.createElement('li');
                        li.className = 'flex justify-between';

                        // Tentukan warna berdasarkan deadline
                        const today = new Date();
                        const deadline = new Date(tugas.deadline);
                        let deadlineClass = 'text-gray-500';

                        if (deadline <= today) {
                            deadlineClass = 'text-red-500'; // Sudah lewat deadline
                        } else {
                            const diffTime = Math.abs(deadline - today);
                            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                            if (diffDays <= 2) {
                                deadlineClass = 'text-red-500'; // Mendekati deadline (2 hari)
                            }
                        }

                        li.innerHTML = `
                            <span>${tugas.judul}</span>
                            <span class="text-sm ${deadlineClass}">Deadline: ${hitungSelisihHari(tugas.deadline)}</span>
                        `;
                        tugasContainer.appendChild(li);
                    });
                } else {
                    document.getElementById('tugas-list').innerHTML = `
                        <li class="text-center py-2 text-gray-500">Tidak ada tugas aktif</li>
                    `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('tugas-list').innerHTML = `
                    <li class="text-center py-2 text-gray-500">Gagal memuat data</li>
                `;
            });

        // Ambil data status absensi
        fetch('<?= base_url('dosen/api/absensi/status') ?>')
            .then(response => response.json())
            .then(data => {
                if (data.success && Object.keys(data.data).length > 0) {
                    // Tampilkan data absensi
                    document.getElementById('no-absensi').classList.add('hidden');
                    const absensiActive = document.getElementById('absensi-active');
                    absensiActive.classList.remove('hidden');

                    const pertemuan = data.data.pertemuan;
                    document.getElementById('absensi-mapel').textContent = pertemuan.nama_mapel + ' (' + pertemuan.nama_kelas + ')';
                    document.getElementById('absensi-pertemuan').textContent = 'Pertemuan ke-' + pertemuan.pertemuan_ke;

                    document.getElementById('absensi-hadir').textContent = data.data.hadir;
                    document.getElementById('absensi-absen').textContent = data.data.absen;
                    document.getElementById('absensi-izin').textContent = data.data.izin;
                    document.getElementById('absensi-sakit').textContent = data.data.sakit;

                    document.getElementById('absensi-link').href = "<?= base_url('dosen/list-kelas/') ?>" + pertemuan.kelas_id + "/absensi/" + pertemuan.pertemuan_id;
                } else {
                    // Tampilkan pesan tidak ada absensi aktif
                    document.getElementById('no-absensi').classList.remove('hidden');
                    document.getElementById('absensi-active').classList.add('hidden');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('no-absensi').classList.remove('hidden');
                document.getElementById('absensi-active').classList.add('hidden');
                document.getElementById('no-absensi').innerHTML = `
                    <p class="text-gray-500">Gagal memuat data absensi</p>
                `;
            });

        // Ambil data materi terbaru
        fetch('<?= base_url('dosen/api/materi/recent') ?>')
            .then(response => response.json())
            .then(data => {
                const materiContainer = document.getElementById('materi-terbaru-container');
                const materiLoading = document.getElementById('materi-loading');

                if (materiLoading) {
                    materiLoading.remove();
                }

                if (data.success && data.data.length > 0) {
                    data.data.forEach(materi => {
                        const div = document.createElement('div');
                        div.className = 'p-4';
                        div.innerHTML = `
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-medium">${materi.judul}</h4>
                                    <p class="text-sm text-gray-500">${materi.nama_mapel} • Pertemuan ${materi.pertemuan_ke}</p>
                                </div>
                                <span class="text-xs text-gray-500">Diunggah ${hitungSelisihHari(materi.tanggal_upload)}</span>
                            </div>
                        `;
                        materiContainer.insertBefore(div, materiContainer.lastElementChild);
                    });
                } else {
                    const div = document.createElement('div');
                    div.className = 'p-4 text-center';
                    div.innerHTML = `
                        <p class="text-gray-500">Belum ada materi</p>
                    `;
                    materiContainer.insertBefore(div, materiContainer.lastElementChild);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const materiContainer = document.getElementById('materi-terbaru-container');
                const materiLoading = document.getElementById('materi-loading');

                if (materiLoading) {
                    materiLoading.remove();
                }

                const div = document.createElement('div');
                div.className = 'p-4 text-center';
                div.innerHTML = `
                    <p class="text-gray-500">Gagal memuat data materi</p>
                `;
                materiContainer.insertBefore(div, materiContainer.lastElementChild);
            });
    });
</script>
<?= $this->endSection() ?>