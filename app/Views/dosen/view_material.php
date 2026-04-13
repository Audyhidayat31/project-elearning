<?= $this->extend('dosen_class_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Detail Materi Pembelajaran</h2>

    <?php if (session()->has('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?= session('error') ?></span>
        </div>
    <?php endif; ?>

    <!-- Informasi Materi -->
    <div class="bg-blue-50 p-6 rounded-lg border border-blue-200 mb-6">
        <div class="flex flex-col md:flex-row">
            <div class="flex-1">
                <h3 class="text-xl font-bold text-blue-800"><?= esc($materi['judul']) ?></h3>
                <p class="text-gray-600 mt-2"><?= esc($materi['deskripsi'] ?? 'Tidak ada deskripsi') ?></p>

                <div class="mt-4 grid grid-cols-2 gap-4">
                    <div>
                        <span class="text-sm font-medium text-gray-600">Mata Kuliah:</span>
                        <span class="text-sm ml-1"><?= isset($materi['nama_mapel']) ? esc($materi['nama_mapel']) : 'Tidak diketahui' ?></span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-600">Kelas:</span>
                        <span class="text-sm ml-1"><?= isset($materi['nama_kelas']) ? esc($materi['nama_kelas']) : $kelas_id ?></span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-600">Pertemuan:</span>
                        <span class="text-sm ml-1">Pertemuan <?= $materi['pertemuan_ke'] ?></span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-600">Dosen:</span>
                        <span class="text-sm ml-1">
                            <?php
                            $dosenFullName = '';
                            if (!empty($materi['gelar_depan'])) $dosenFullName .= $materi['gelar_depan'] . ' ';
                            $dosenFullName .= $materi['nama_dosen'] ?? 'Tidak diketahui';
                            if (!empty($materi['gelar_belakang'])) $dosenFullName .= ', ' . $materi['gelar_belakang'];
                            echo esc($dosenFullName);
                            ?>
                        </span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-600">Tanggal Unggah:</span>
                        <span class="text-sm ml-1"><?= date('j F Y', strtotime($materi['tanggal_upload'])) ?></span>
                    </div>
                </div>
            </div>

            <div class="mt-4 md:mt-0 md:ml-6 md:w-1/3 flex flex-col justify-center items-center">
                <?php if (isset($materi['file_path']) && !empty($materi['file_path'])): ?>
                    <div class="p-4 bg-white shadow-sm rounded-lg border border-gray-200 text-center w-full">
                        <svg class="mx-auto h-12 w-12 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        <p class="mt-2 text-sm font-medium"><?= basename($materi['file_path']) ?></p>
                        <p class="text-xs text-gray-500"><?= isset($file_size) ? $file_size . ' MB' : 'Ukuran tidak diketahui' ?></p>
                        <a href="<?= base_url($materi['file_path']) ?>" download class="mt-3 inline-block bg-blue-500 hover:bg-blue-600 text-white text-sm py-1 px-4 rounded">
                            Download
                        </a>
                    </div>
                <?php else: ?>
                    <div class="p-4 bg-white shadow-sm rounded-lg border border-gray-200 text-center w-full">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="mt-2 text-sm font-medium">Tidak ada file</p>
                        <p class="text-xs text-gray-500">File materi tidak tersedia</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Preview Materi jika ada dan format PDF -->
    <?php if (isset($materi['file_path']) && !empty($materi['file_path']) && isset($file_info) && strtolower($file_info['extension']) === 'pdf'): ?>
        <div class="mb-6">
            <h3 class="text-lg font-semibold mb-3">Preview Materi</h3>
            <div class="bg-gray-100 border rounded-lg overflow-hidden">
                <div class="bg-gray-200 p-2 flex items-center justify-between">
                    <div class="text-sm font-medium"><?= basename($materi['file_path']) ?></div>
                    <div>
                        <a href="<?= base_url($materi['file_path']) ?>" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">Buka di Tab Baru</a>
                    </div>
                </div>
                <div class="p-4 flex justify-center">
                    <iframe src="<?= base_url($materi['file_path']) ?>" class="w-full" style="height: 500px;"></iframe>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Tombol Aksi -->
    <div class="flex justify-between mt-6">
        <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/materi') ?>" class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded">
            Kembali ke Daftar Materi
        </a>
        <div>
            <a href="<?= base_url('dosen/list-kelas/' . $kelas_id . '/materi/edit/' . $materi['materi_id']) ?>" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded">
                Edit Materi
            </a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>