<?= $this->extend('admin_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Konfirmasi Hapus Komposisi Nilai</h2>
        <p class="text-gray-600">Apakah Anda yakin ingin menghapus komposisi nilai untuk mata pelajaran berikut?</p>
    </div>

    <!-- Subject Information Card -->
    <div class="bg-gray-50 rounded-lg p-4 mb-6">
        <h3 class="text-lg font-semibold mb-2"><?= $komposisi_nilai['kode_mapel'] ?> - <?= $komposisi_nilai['nama_mapel'] ?></h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm font-medium text-gray-500">Nilai Kehadiran:</p>
                <p class="text-lg"><?= $komposisi_nilai['nilai_kehadiran'] ?>%</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Nilai Tugas:</p>
                <p class="text-lg"><?= $komposisi_nilai['nilai_tugas'] ?>%</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Nilai UTS:</p>
                <p class="text-lg"><?= $komposisi_nilai['nilai_uts'] ?>%</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Nilai UAS:</p>
                <p class="text-lg"><?= $komposisi_nilai['nilai_uas'] ?>%</p>
            </div>
        </div>
    </div>

    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-red-700">
                    <strong>Perhatian:</strong> Penghapusan komposisi nilai dapat mempengaruhi perhitungan nilai akhir. Pastikan Anda telah mempertimbangkan dampaknya.
                </p>
            </div>
        </div>
    </div>

    <form action="/admin/komposisi-nilai/remove/<?= $compositionId ?>" method="post" class="mt-6">
        <?= csrf_field() ?>
        <div class="flex items-center justify-end gap-x-6">
            <a href="/admin/komposisi-nilai" class="text-sm font-semibold text-gray-700 hover:text-gray-900">Batal</a>
            <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md">Hapus Komposisi Nilai</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>