<?= $this->extend('dosen_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Daftar Kelas Saya</h2>


    <!-- Daftar Kelas -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php if (empty($kelas_list)): ?>
            <div class="col-span-3 text-center py-8">
                <p class="text-gray-500">Tidak ada kelas yang diajar saat ini.</p>
            </div>
        <?php else: ?>
            <?php foreach ($kelas_list as $kelas): ?>
                <?php
                $cardClass = $kelas['is_active'] ?
                    'bg-green-50 border border-green-200' :
                    'bg-red-50 border border-red-200';
                $headerClass = $kelas['is_active'] ? 'bg-green-600' : 'bg-red-600';
                $badgeClass = $kelas['is_active'] ?
                    'bg-green-100 text-green-800' :
                    'bg-red-100 text-red-800';
                $status = $kelas['is_active'] ? 'Aktif' : 'Tidak Aktif';
                $buttonClass = $kelas['is_active'] ?
                    'bg-green-600 hover:bg-green-700' :
                    'bg-red-600 hover:bg-red-700';
                ?>
                <!-- Kelas Card -->
                <div class="<?= $cardClass ?> rounded-lg shadow-sm overflow-hidden">
                    <div class="p-4 <?= $headerClass ?> text-white">
                        <div class="flex justify-between items-center">
                            <h3 class="font-bold"><?= $kelas['nama_mapel'] ?></h3>
                            <span class="px-2 py-1 <?= $badgeClass ?> text-xs rounded-full"><?= $status ?></span>
                        </div>
                        <p class="text-sm <?= $kelas['is_active'] ? 'text-green-100' : 'text-red-100' ?>"><?= $kelas['nama_kelas'] ?></p>
                    </div>
                    <div class="p-4">
                        <div class="grid grid-cols-2 gap-2 mb-4">
                            <div>
                                <span class="text-xs text-gray-500">Hari:</span>
                                <span class="text-sm font-medium ml-1"><?= $kelas['hari'] ?></span>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500">Jam:</span>
                                <span class="text-sm font-medium ml-1"><?= substr($kelas['jam_mulai'], 0, 5) ?> - <?= substr($kelas['jam_selesai'], 0, 5) ?></span>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500">Ruang:</span>
                                <span class="text-sm font-medium ml-1"><?= $kelas['ruangan'] ?></span>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500">SKS:</span>
                                <span class="text-sm font-medium ml-1"><?= $kelas['sks'] ?></span>
                            </div>
                        </div>
                        <div>
                            <a href="<?= base_url('dosen/list-kelas/' . $kelas['jadwal_id']) ?>" class="block text-center <?= $buttonClass ?> text-white py-2 rounded">
                                Masuk Kelas
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>