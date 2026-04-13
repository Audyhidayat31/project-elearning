<?= $this->extend('dosen_class_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <!-- Komposisi Nilai -->
    <div class="bg-green-50 p-4 rounded-lg border border-green-200 mb-6">
        <h3 class="text-lg font-semibold mb-3">Komposisi Nilai</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kehadiran (%)</label>
                <input type="number" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 bg-gray-100" value="<?= $komposisi_nilai['nilai_kehadiran'] ?>" disabled>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tugas (%)</label>
                <input type="number" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 bg-gray-100" value="<?= $komposisi_nilai['nilai_tugas'] ?>" disabled>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">UTS (%)</label>
                <input type="number" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 bg-gray-100" value="<?= $komposisi_nilai['nilai_uts'] ?>" disabled>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">UAS (%)</label>
                <input type="number" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 bg-gray-100" value="<?= $komposisi_nilai['nilai_uas'] ?>" disabled>
            </div>
        </div>
    </div>

    <!-- Daftar Nilai Mahasiswa -->
    <div class="bg-white rounded-lg border mb-6">
        <div class="p-4 border-b bg-gray-50">
            <h3 class="font-semibold">Edit Nilai Mahasiswa</h3>
        </div>
        <div class="overflow-x-auto">
            <!-- Hidden CSRF token field -->
            <input type="hidden" id="csrf_token_name" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">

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
                    <?php foreach ($mahasiswa as $mhs): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $no++ ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><?= $mhs['nim'] ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $mhs['nama_lengkap'] ?></td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="number" name="nilai[<?= $mhs['mahasiswa_id'] ?>][nilai_absensi]" min="0" max="100" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 text-sm nilai-input nilai-absensi" data-mhs-id="<?= $mhs['mahasiswa_id'] ?>" value="<?= isset($mhs['nilai']['nilai_absensi']) ? $mhs['nilai']['nilai_absensi'] : '' ?>">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="number" name="nilai[<?= $mhs['mahasiswa_id'] ?>][nilai_tugas]" min="0" max="100" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 text-sm nilai-input nilai-tugas" data-mhs-id="<?= $mhs['mahasiswa_id'] ?>" value="<?= isset($mhs['nilai']['nilai_tugas']) ? $mhs['nilai']['nilai_tugas'] : '' ?>">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="number" name="nilai[<?= $mhs['mahasiswa_id'] ?>][nilai_uts]" min="0" max="100" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 text-sm nilai-input nilai-uts" data-mhs-id="<?= $mhs['mahasiswa_id'] ?>" value="<?= isset($mhs['nilai']['nilai_uts']) ? $mhs['nilai']['nilai_uts'] : '' ?>">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="number" name="nilai[<?= $mhs['mahasiswa_id'] ?>][nilai_uas]" min="0" max="100" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 text-sm nilai-input nilai-uas" data-mhs-id="<?= $mhs['mahasiswa_id'] ?>" value="<?= isset($mhs['nilai']['nilai_uas']) ? $mhs['nilai']['nilai_uas'] : '' ?>">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium nilai-akhir-display <?= isset($mhs['nilai']['nilai_akhir']) && $mhs['nilai']['nilai_akhir'] >= 80 ? 'text-green-700' : (isset($mhs['nilai']['nilai_akhir']) && $mhs['nilai']['nilai_akhir'] >= 70 ? 'text-blue-700' : 'text-gray-700') ?>" data-mhs-id="<?= $mhs['mahasiswa_id'] ?>">
                                <?= isset($mhs['nilai']['nilai_akhir']) ? number_format($mhs['nilai']['nilai_akhir'], 2) : '-' ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if (isset($mhs['nilai']['grade'])): ?>
                                    <?php
                                    $gradeClass = 'bg-red-100 text-red-800';
                                    if ($mhs['nilai']['grade'] == 'A') {
                                        $gradeClass = 'bg-green-100 text-green-800';
                                    } elseif ($mhs['nilai']['grade'] == 'B') {
                                        $gradeClass = 'bg-blue-100 text-blue-800';
                                    } elseif ($mhs['nilai']['grade'] == 'C') {
                                        $gradeClass = 'bg-yellow-100 text-yellow-800';
                                    } elseif ($mhs['nilai']['grade'] == 'D') {
                                        $gradeClass = 'bg-orange-100 text-orange-800';
                                    }
                                    ?>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $gradeClass ?>"><?= $mhs['nilai']['grade'] ?></span>
                                <?php else: ?>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if (count($mahasiswa) > 10): ?>
            <div class="p-3 bg-gray-50 flex items-center justify-between">
                <div class="text-sm text-gray-500">Menampilkan <?= count($mahasiswa) ?> dari <?= $jumlah_mahasiswa ?> mahasiswa</div>
                <div class="flex space-x-1">
                    <button type="button" class="px-3 py-1 bg-gray-200 rounded text-sm">Sebelumnya</button>
                    <button type="button" class="px-3 py-1 bg-green-600 text-white rounded text-sm">1</button>
                    <button type="button" class="px-3 py-1 bg-gray-200 rounded text-sm">2</button>
                    <button type="button" class="px-3 py-1 bg-gray-200 rounded text-sm">3</button>
                    <button type="button" class="px-3 py-1 bg-gray-200 rounded text-sm">Selanjutnya</button>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="flex justify-end">
        <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/nilai') ?>" class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded mr-2">
            Batal
        </a>
        <button type="button" id="save-grade-btn" class="bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded">
            Simpan Perubahan
        </button>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Debug mode
        const DEBUG = true;

        function log(...args) {
            if (DEBUG) {
                console.log(...args);
            }
        }

        log('DOM fully loaded, initializing grade calculator');

        // Dapatkan semua input nilai
        const nilaiInputs = document.querySelectorAll('.nilai-input');
        log(`Found ${nilaiInputs.length} nilai inputs`);

        const kehadiranBobot = <?= $komposisi_nilai['nilai_kehadiran'] ?>;
        const tugasBobot = <?= $komposisi_nilai['nilai_tugas'] ?>;
        const utsBobot = <?= $komposisi_nilai['nilai_uts'] ?>;
        const uasBobot = <?= $komposisi_nilai['nilai_uas'] ?>;

        log(`Grade weights: Kehadiran=${kehadiranBobot}%, Tugas=${tugasBobot}%, UTS=${utsBobot}%, UAS=${uasBobot}%`);

        // Button click handler untuk menyimpan nilai
        const saveButton = document.getElementById('save-grade-btn');
        saveButton.addEventListener('click', function() {
            // URL untuk menyimpan nilai
            const saveUrl = '<?= base_url('dosen/list-kelas/' . $kelas_id . '/nilai/save') ?>';
            log(`Preparing to save grades to ${saveUrl}`);

            // Tampilkan loading state
            const originalBtnText = saveButton.innerHTML;
            saveButton.disabled = true;
            saveButton.innerHTML = `
                <svg class="animate-spin h-5 w-5 mr-2 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Menyimpan...
            `;

            // Kumpulkan semua nilai dari form inputs
            const formData = new FormData();

            // Tambahkan CSRF token
            const csrfTokenName = document.getElementById('csrf_token_name').name;
            const csrfTokenValue = document.getElementById('csrf_token_name').value;
            formData.append(csrfTokenName, csrfTokenValue);
            log(`Added CSRF token: ${csrfTokenName}`);

            // Tambahkan semua input nilai
            nilaiInputs.forEach(input => {
                formData.append(input.name, input.value);
            });
            log(`Collected ${nilaiInputs.length} input values`);

            fetch(saveUrl, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    log('Response received:', data);
                    if (data.success) {
                        // Tampilkan notifikasi sukses
                        showNotification('success', data.message || 'Nilai berhasil disimpan');

                        // Redirect ke halaman nilai jika ada redirect URL
                        if (data.redirect) {
                            setTimeout(() => {
                                log(`Redirecting to ${data.redirect}`);
                                window.location.href = data.redirect;
                            }, 1000);
                        }
                    } else {
                        // Tampilkan notifikasi error
                        showNotification('error', data.message || 'Terjadi kesalahan saat menyimpan nilai');

                        // Reset button
                        saveButton.disabled = false;
                        saveButton.innerHTML = originalBtnText;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('error', 'Terjadi kesalahan pada sistem');

                    // Reset button
                    saveButton.disabled = false;
                    saveButton.innerHTML = originalBtnText;
                });
        });

        // Fungsi untuk menampilkan notifikasi
        function showNotification(type, message) {
            // Cek apakah sudah ada notifikasi yang aktif
            const existingNotif = document.querySelector('.notification-popup');
            if (existingNotif) {
                existingNotif.remove();
            }

            // Buat elemen notifikasi
            const notification = document.createElement('div');
            notification.className = `notification-popup fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg ${type === 'success' ? 'bg-green-500' : 'bg-red-500'} text-white`;
            notification.innerHTML = `
                <div class="flex items-center">
                    <svg class="h-6 w-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        ${type === 'success' 
                            ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>' 
                            : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>'}
                    </svg>
                    <span>${message}</span>
                </div>
            `;

            // Tambahkan ke DOM
            document.body.appendChild(notification);

            // Hapus notifikasi setelah 3 detik
            setTimeout(() => {
                notification.classList.add('opacity-0', 'transition-opacity', 'duration-300');
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        // Fungsi untuk menentukan grade berdasarkan nilai akhir
        function getNilaiGrade(nilai) {
            if (nilai >= 81) return 'A';
            if (nilai >= 71) return 'B';
            if (nilai >= 61) return 'C';
            if (nilai >= 51) return 'D';
            return 'E';
        }

        // Fungsi untuk mendapatkan class CSS berdasarkan grade
        function getGradeClass(grade) {
            switch (grade) {
                case 'A':
                    return 'bg-green-100 text-green-800';
                case 'B':
                    return 'bg-blue-100 text-blue-800';
                case 'C':
                    return 'bg-yellow-100 text-yellow-800';
                case 'D':
                    return 'bg-orange-100 text-orange-800';
                default:
                    return 'bg-red-100 text-red-800';
            }
        }

        // Fungsi untuk mendapatkan class CSS warna teks untuk nilai akhir
        function getNilaiAkhirClass(nilai) {
            if (nilai >= 81) return 'text-green-700';
            if (nilai >= 71) return 'text-blue-700';
            if (nilai >= 61) return 'text-yellow-700';
            if (nilai >= 51) return 'text-orange-700';
            return 'text-red-700';
        }

        // Fungsi untuk menghitung nilai akhir berdasarkan input
        function hitungNilaiAkhir(mhsId) {
            console.log(`Calculating final grade for mahasiswa ID: ${mhsId}`);

            const absensiInput = document.querySelector(`.nilai-absensi[data-mhs-id="${mhsId}"]`);
            const tugasInput = document.querySelector(`.nilai-tugas[data-mhs-id="${mhsId}"]`);
            const utsInput = document.querySelector(`.nilai-uts[data-mhs-id="${mhsId}"]`);
            const uasInput = document.querySelector(`.nilai-uas[data-mhs-id="${mhsId}"]`);
            const nilaiAkhirDisplay = document.querySelector(`.nilai-akhir-display[data-mhs-id="${mhsId}"]`);

            if (!nilaiAkhirDisplay) {
                console.error(`Element .nilai-akhir-display[data-mhs-id="${mhsId}"] not found`);
                return;
            }

            console.log(`Found all elements for mahasiswa ID: ${mhsId}`);
            console.log(`Kehadiran: ${absensiInput?.value || 'N/A'}`);
            console.log(`Tugas: ${tugasInput?.value || 'N/A'}`);
            console.log(`UTS: ${utsInput?.value || 'N/A'}`);
            console.log(`UAS: ${uasInput?.value || 'N/A'}`);

            let nilaiAkhir = 0;
            let bobot = 0;

            // Hitung kontribusi nilai absensi jika ada
            if (absensiInput && absensiInput.value) {
                nilaiAkhir += parseFloat(absensiInput.value) * (kehadiranBobot / 100);
                bobot += kehadiranBobot;
            }

            // Hitung kontribusi nilai tugas jika ada
            if (tugasInput && tugasInput.value) {
                nilaiAkhir += parseFloat(tugasInput.value) * (tugasBobot / 100);
                bobot += tugasBobot;
            }

            // Hitung kontribusi nilai UTS jika ada
            if (utsInput && utsInput.value) {
                nilaiAkhir += parseFloat(utsInput.value) * (utsBobot / 100);
                bobot += utsBobot;
            }

            // Hitung kontribusi nilai UAS jika ada
            if (uasInput && uasInput.value) {
                nilaiAkhir += parseFloat(uasInput.value) * (uasBobot / 100);
                bobot += uasBobot;
            }

            // Normalisasi nilai jika tidak semua komponen diisi
            if (bobot > 0 && bobot < 100) {
                nilaiAkhir = nilaiAkhir * (100 / bobot);
            }

            console.log(`Calculated final score: ${nilaiAkhir} (normalized with weight: ${bobot}%)`);

            if (bobot > 0) {
                // Tampilkan nilai akhir dengan 2 desimal
                nilaiAkhir = Math.round(nilaiAkhir * 100) / 100;
                nilaiAkhirDisplay.textContent = nilaiAkhir.toFixed(2);
                nilaiAkhirDisplay.className = `px-6 py-4 whitespace-nowrap text-sm font-medium nilai-akhir-display ${getNilaiAkhirClass(nilaiAkhir)}`;
                console.log(`Updated display with score ${nilaiAkhir.toFixed(2)}`);

                // Update tampilan grade
                const grade = getNilaiGrade(nilaiAkhir);
                console.log(`Determined grade: ${grade}`);

                const gradeDisplay = nilaiAkhirDisplay.closest('tr').querySelector('td:last-child span');
                if (gradeDisplay) {
                    gradeDisplay.textContent = grade;
                    gradeDisplay.className = `px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${getGradeClass(grade)}`;
                    console.log(`Updated grade display to: ${grade}`);
                } else {
                    console.error('Grade display element not found');
                }
            } else {
                nilaiAkhirDisplay.textContent = '-';
                nilaiAkhirDisplay.className = 'px-6 py-4 whitespace-nowrap text-sm font-medium nilai-akhir-display';
                console.log('No score components entered, resetting display');

                const gradeDisplay = nilaiAkhirDisplay.closest('tr').querySelector('td:last-child span');
                if (gradeDisplay) {
                    gradeDisplay.textContent = '-';
                    gradeDisplay.className = 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800';
                }
            }
        }

        // Tambahkan event listener untuk setiap input nilai
        nilaiInputs.forEach(input => {
            // Tambahkan event untuk input dan change events
            ['input', 'change', 'blur'].forEach(eventType => {
                input.addEventListener(eventType, function() {
                    console.log(`Event ${eventType} triggered for ${this.name}`);
                    const mhsId = this.dataset.mhsId;
                    hitungNilaiAkhir(mhsId);
                });
            });

            // Inisialisasi nilai akhir untuk semua input saat halaman dimuat
            const mhsId = input.dataset.mhsId;
            if (input.classList.contains('nilai-absensi')) {
                console.log(`Initializing calculation for mahasiswa ID: ${mhsId}`);
                hitungNilaiAkhir(mhsId);
            }
        });
    });
</script>
<?= $this->endSection() ?>