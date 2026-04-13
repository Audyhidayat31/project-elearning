<?= $this->extend('mahasiswa_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Absensi Mahasiswa</h2>

    <!-- Status Absensi Hari Ini -->
    <div class="mb-8">
        <h3 class="text-xl font-semibold mb-4">Absensi Hari Ini</h3>

        <?php if (empty($absensiHariIni)): ?>
            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 text-center">
                <p class="text-gray-600">Tidak ada jadwal perkuliahan hari ini</p>
            </div>
        <?php else: ?>

            <?php foreach ($absensiHariIni as $absensi): ?>
                <?php
                // Tentukan styling berdasarkan status absensi
                $cardClass = 'bg-gray-50 border-gray-200';
                $iconClass = 'bg-gray-100 text-gray-600';
                $statusText = 'Absensi Belum Dibuka';
                $statusClass = 'text-gray-600';
                $iconSvg = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />';

                if ($absensi['status_absensi'] == 'active') {
                    if (isset($absensi['status']) && !is_null($absensi['status'])) {
                        // Sudah absen
                        $cardClass = 'bg-green-50 border-green-200';
                        $iconClass = 'bg-green-100 text-green-600';
                        $statusText = 'Sudah Absen (' . $absensi['waktu_absen'] . ')';
                        $statusClass = 'text-green-600';
                        $iconSvg = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />';
                    } else {
                        // Absensi dibuka tapi belum absen
                        $cardClass = 'bg-yellow-50 border-yellow-200';
                        $iconClass = 'bg-yellow-100 text-yellow-600';
                        $statusText = 'Absensi Dibuka';
                        $statusClass = 'text-yellow-600';
                        $iconSvg = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />';
                    }
                } else if ($absensi['status_absensi'] == 'closed') {
                    if (isset($absensi['status']) && !is_null($absensi['status'])) {
                        if ($absensi['status'] == 'hadir' || $absensi['status'] == 'izin' || $absensi['status'] == 'sakit') {
                            // Absensi ditutup dan sudah absen dengan status kehadiran valid
                            $cardClass = 'bg-green-50 border-green-200';
                            $iconClass = 'bg-green-100 text-green-600';
                            $statusText = 'Sudah Absen (' . $absensi['waktu_absen'] . ')';
                            $statusClass = 'text-green-600';
                            $iconSvg = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />';
                        } else {
                            // Absensi ditutup dengan status tidak hadir
                            $cardClass = 'bg-red-50 border-red-200';
                            $iconClass = 'bg-red-100 text-red-600';
                            $statusText = 'Tidak Hadir';
                            $statusClass = 'text-red-600';
                            $iconSvg = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />';
                        }
                    } else {
                        // Absensi ditutup dan tidak sempat absen
                        $cardClass = 'bg-red-50 border-red-200';
                        $iconClass = 'bg-red-100 text-red-600';
                        $statusText = 'Tidak Sempat Absen';
                        $statusClass = 'text-red-600';
                        $iconSvg = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />';
                    }
                }
                ?>

                <div class="<?= $cardClass ?> p-4 rounded-lg border mb-4">
                    <div class="flex items-center">
                        <div class="rounded-full <?= $iconClass ?> p-3 mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <?= $iconSvg ?>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-medium"><?= esc($absensi['mapel']['nama']) ?> (<?= esc($absensi['mapel']['kode']) ?>)</h4>
                            <p class="text-sm text-gray-600"><?= esc($absensi['jam']) ?> • <?= esc($absensi['ruangan']) ?></p>
                            <p class="text-sm text-gray-600"><?= esc($absensi['dosen']) ?> • Pertemuan <?= esc($absensi['pertemuan_ke']) ?></p>
                            <p class="text-sm <?= $statusClass ?> font-medium"><?= $statusText ?></p>

                            <?php if ($absensi['status_absensi'] == 'active' && (!isset($absensi['status']) || is_null($absensi['status']))): ?>
                                <button
                                    class="mt-2 px-4 py-1 bg-yellow-600 text-white text-sm rounded hover:bg-yellow-700 transition"
                                    onclick="doAbsen(<?= $absensi['pertemuan_id'] ?>)">
                                    Absen Sekarang
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

        <?php endif; ?>
    </div>

    <!-- Riwayat Absensi -->
    <div>
        <h3 class="text-xl font-semibold mb-4">Riwayat Absensi</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border">
                <thead>
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="py-3 px-4 text-left">Tanggal</th>
                        <th class="py-3 px-4 text-left">Mata Kuliah</th>
                        <th class="py-3 px-4 text-left">Waktu</th>
                        <th class="py-3 px-4 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if (empty($riwayatAbsensi)): ?>
                        <tr>
                            <td colspan="4" class="py-3 px-4 text-center text-gray-500">Tidak ada data riwayat absensi</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($riwayatAbsensi as $riwayat): ?>
                            <?php
                            $statusClass = 'bg-gray-100 text-gray-800';
                            switch ($riwayat['status']) {
                                case 'hadir':
                                    $statusClass = 'bg-green-100 text-green-800';
                                    $statusText = 'Hadir';
                                    break;
                                case 'tidak_hadir':
                                    $statusClass = 'bg-red-100 text-red-800';
                                    $statusText = 'Tidak Hadir';
                                    break;
                                case 'izin':
                                    $statusClass = 'bg-blue-100 text-blue-800';
                                    $statusText = 'Izin';
                                    break;
                                case 'sakit':
                                    $statusClass = 'bg-orange-100 text-orange-800';
                                    $statusText = 'Sakit';
                                    break;
                                default:
                                    $statusText = 'Tidak Diketahui';
                            }
                            ?>
                            <tr>
                                <td class="py-3 px-4"><?= $riwayat['tanggal_formatted'] ?></td>
                                <td class="py-3 px-4"><?= esc($riwayat['nama_mapel']) ?></td>
                                <td class="py-3 px-4"><?= $riwayat['waktu_absen'] ?></td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-1 <?= $statusClass ?> rounded-full text-xs"><?= $statusText ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-4 flex justify-end">
            <a href="<?= site_url('mahasiswa/absensi/semua') ?>" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 transition">
                Lihat Semua Riwayat
            </a>
        </div>
    </div>
</div>

<script>
    // Fungsi untuk melakukan absensi
    function doAbsen(pertemuanId) {
        if (!pertemuanId) return;

        fetch(`<?= site_url('mahasiswa/absensi/do-absen/') ?>${pertemuanId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    location.reload(); // Refresh halaman untuk menampilkan perubahan
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat melakukan absensi');
            });
    }
</script>
<?= $this->endSection() ?>