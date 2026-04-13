<?= $this->extend('dosen_class_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Daftar Mahasiswa - <?= $kelas['nama_kelas'] ?></h2>

    <!-- Breadcrumb -->
    <nav class="mb-6 text-sm">
        <ol class="flex items-center space-x-2">
            <li><a href="<?= base_url('dosen/list-kelas') ?>" class="text-blue-500 hover:underline">Daftar Kelas</a></li>
            <li><span class="text-gray-500 mx-1">/</span></li>
            <li><a href="<?= base_url('dosen/list-kelas/' . $kelas_id) ?>" class="text-blue-500 hover:underline">Detail Kelas</a></li>
            <li><span class="text-gray-500 mx-1">/</span></li>
            <li class="text-gray-600 font-medium">Daftar Mahasiswa</li>
        </ol>
    </nav>

    <!-- Statistik Ringkas -->
    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 mb-6">
        <div class="flex items-center mb-3">
            <svg class="h-5 w-5 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            <h3 class="text-lg font-semibold text-blue-800">Statistik Mahasiswa</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <div class="text-sm text-gray-600">Total Mahasiswa:</div>
                <div class="text-lg font-bold"><?= count($mahasiswa_list) ?> Mahasiswa</div>
            </div>
            <div>
                <button type="button" id="btnTambahMahasiswa" class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-md inline-flex items-center">
                    <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Tambah Mahasiswa
                </button>
            </div>
        </div>
    </div>

    <!-- Alert -->
    <div id="alertSuccess" class="hidden bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
        <div class="flex">
            <div class="py-1">
                <svg class="h-5 w-5 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p id="alertSuccessMessage">Berhasil melakukan perubahan</p>
            </div>
        </div>
    </div>

    <div id="alertError" class="hidden bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
        <div class="flex">
            <div class="py-1">
                <svg class="h-5 w-5 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p id="alertErrorMessage">Terjadi kesalahan</p>
            </div>
        </div>
    </div>

    <!-- Tabel Mahasiswa -->
    <div class="overflow-x-auto mb-6">
        <table class="min-w-full bg-white rounded-lg overflow-hidden">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="py-3 px-4 text-left">No</th>
                    <th class="py-3 px-4 text-left">NIM</th>
                    <th class="py-3 px-4 text-left">Nama</th>
                    <th class="py-3 px-4 text-left">Jurusan</th>
                    <th class="py-3 px-4 text-left">Semester</th>
                    <th class="py-3 px-4 text-left">Status</th>
                    <th class="py-3 px-4 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if (empty($mahasiswa_list)): ?>
                    <tr>
                        <td colspan="7" class="py-4 px-4 text-center">Belum ada mahasiswa di kelas ini</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1;
                    foreach ($mahasiswa_list as $mhs): ?>
                        <tr>
                            <td class="py-3 px-4"><?= $no++ ?></td>
                            <td class="py-3 px-4"><?= $mhs['nim'] ?></td>
                            <td class="py-3 px-4"><?= $mhs['nama'] ?></td>
                            <td class="py-3 px-4"><?= $mhs['jurusan'] ?></td>
                            <td class="py-3 px-4"><?= $mhs['semester'] ?></td>
                            <td class="py-3 px-4"><span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full"><?= $mhs['status'] ?></span></td>
                            <td class="py-3 px-4">
                                <button type="button" data-id="<?= $mhs['mahasiswa_id'] ?>" class="btnHapus text-red-600 hover:text-red-900">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Mahasiswa -->
<div id="modalTambahMahasiswa" class="hidden fixed z-10 inset-0 overflow-y-auto" aria-modal="true" role="dialog">
    <div class="flex items-center justify-center min-h-screen">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

        <!-- Modal Content -->
        <div class="relative bg-white rounded-lg shadow-lg max-w-lg w-full mx-4 z-20">
            <div class="bg-gray-100 p-4 rounded-t-lg border-b">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800">Tambah Mahasiswa ke Kelas</h3>
                    <button type="button" id="btnCloseModal" class="text-gray-500 hover:text-gray-800">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="p-6">
                <form id="formTambahMahasiswa">
                    <div class="mb-4">
                        <label for="mahasiswa_ids" class="block text-sm font-medium text-gray-700 mb-2">Pilih Mahasiswa</label>
                        <div id="mahasiswaSearch" class="relative">
                            <input type="text" id="searchMahasiswa" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" placeholder="Cari mahasiswa...">
                            <div id="searchResults" class="hidden absolute z-10 mt-1 w-full bg-white shadow-lg rounded-md py-1 text-sm"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div id="selectedMahasiswa" class="border border-gray-300 rounded-md p-2 min-h-[100px]">
                            <div class="text-sm text-gray-500">Belum ada mahasiswa yang dipilih</div>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-2">
                        <button type="button" id="btnCancelModal" class="px-4 py-2 bg-white border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 border border-transparent rounded-md text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div id="modalKonfirmasiHapus" class="hidden fixed z-10 inset-0 overflow-y-auto" aria-modal="true" role="dialog">
    <div class="flex items-center justify-center min-h-screen">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

        <!-- Modal Content -->
        <div class="relative bg-white rounded-lg shadow-lg max-w-md w-full mx-4 z-20">
            <div class="bg-red-50 p-4 rounded-t-lg border-b border-red-100">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-red-800">Konfirmasi Hapus</h3>
                    <button type="button" id="btnCloseModalHapus" class="text-gray-500 hover:text-gray-800">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="p-6">
                <p class="text-gray-700 mb-4">Apakah Anda yakin ingin menghapus mahasiswa ini dari kelas?</p>
                <input type="hidden" id="hapusMahasiswaId">
                <div class="flex justify-end space-x-2">
                    <button type="button" id="btnCancelModalHapus" class="px-4 py-2 bg-white border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Batal
                    </button>
                    <button type="button" id="btnKonfirmasiHapus" class="px-4 py-2 bg-red-600 border border-transparent rounded-md text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Modal Tambah Mahasiswa
        const modalTambahMahasiswa = document.getElementById('modalTambahMahasiswa');
        const btnTambahMahasiswa = document.getElementById('btnTambahMahasiswa');
        const btnCloseModal = document.getElementById('btnCloseModal');
        const btnCancelModal = document.getElementById('btnCancelModal');

        // Modal Konfirmasi Hapus
        const modalKonfirmasiHapus = document.getElementById('modalKonfirmasiHapus');
        const btnCloseModalHapus = document.getElementById('btnCloseModalHapus');
        const btnCancelModalHapus = document.getElementById('btnCancelModalHapus');
        const btnKonfirmasiHapus = document.getElementById('btnKonfirmasiHapus');
        const hapusMahasiswaId = document.getElementById('hapusMahasiswaId');

        // Alert
        const alertSuccess = document.getElementById('alertSuccess');
        const alertSuccessMessage = document.getElementById('alertSuccessMessage');
        const alertError = document.getElementById('alertError');
        const alertErrorMessage = document.getElementById('alertErrorMessage');

        // Fungsi untuk menampilkan modal tambah mahasiswa
        btnTambahMahasiswa.addEventListener('click', function() {
            modalTambahMahasiswa.classList.remove('hidden');
        });

        // Fungsi untuk menutup modal tambah mahasiswa
        function closeModalTambah() {
            modalTambahMahasiswa.classList.add('hidden');
        }

        btnCloseModal.addEventListener('click', closeModalTambah);
        btnCancelModal.addEventListener('click', closeModalTambah);

        // Fungsi untuk menampilkan modal konfirmasi hapus
        document.querySelectorAll('.btnHapus').forEach(btn => {
            btn.addEventListener('click', function() {
                const mhsId = this.getAttribute('data-id');
                hapusMahasiswaId.value = mhsId;
                modalKonfirmasiHapus.classList.remove('hidden');
            });
        });

        // Fungsi untuk menutup modal konfirmasi hapus
        function closeModalHapus() {
            modalKonfirmasiHapus.classList.add('hidden');
        }

        btnCloseModalHapus.addEventListener('click', closeModalHapus);
        btnCancelModalHapus.addEventListener('click', closeModalHapus);

        // Fungsi untuk konfirmasi hapus mahasiswa
        btnKonfirmasiHapus.addEventListener('click', function() {
            const mhsId = hapusMahasiswaId.value;

            fetch(`<?= base_url('dosen/list-kelas/' . $kelas_id . '/hapus-mahasiswa') ?>`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: `mahasiswa_id=${mhsId}`
                })
                .then(response => response.json())
                .then(data => {
                    closeModalHapus();

                    if (data.success) {
                        alertSuccessMessage.textContent = data.message;
                        alertSuccess.classList.remove('hidden');
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        alertErrorMessage.textContent = data.message;
                        alertError.classList.remove('hidden');
                        setTimeout(() => {
                            alertError.classList.add('hidden');
                        }, 3000);
                    }
                })
                .catch(error => {
                    closeModalHapus();
                    alertErrorMessage.textContent = 'Terjadi kesalahan saat menghapus data';
                    alertError.classList.remove('hidden');
                    setTimeout(() => {
                        alertError.classList.add('hidden');
                    }, 3000);
                });
        });

        // Fungsi pencarian mahasiswa (simulasi)
        const searchInput = document.getElementById('searchMahasiswa');
        const searchResults = document.getElementById('searchResults');
        const selectedMahasiswa = document.getElementById('selectedMahasiswa');
        const selectedMahasiswaIds = new Set();

        // Simulasi data mahasiswa
        const dummyMahasiswa = [{
                id: 1,
                nim: '2001001',
                nama: 'John Doe',
                jurusan: 'Sistem Informasi'
            },
            {
                id: 2,
                nim: '2001002',
                nama: 'Jane Smith',
                jurusan: 'Teknik Informatika'
            },
            {
                id: 3,
                nim: '2001003',
                nama: 'Bob Johnson',
                jurusan: 'Manajemen Informatika'
            },
            {
                id: 4,
                nim: '2001004',
                nama: 'Alice Williams',
                jurusan: 'Sistem Informasi'
            },
            {
                id: 5,
                nim: '2001005',
                nama: 'Charlie Brown',
                jurusan: 'Teknik Informatika'
            }
        ];

        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase();

            if (query.length < 3) {
                searchResults.classList.add('hidden');
                return;
            }

            // Filter mahasiswa berdasarkan query
            const filteredMahasiswa = dummyMahasiswa.filter(mhs =>
                mhs.nim.toLowerCase().includes(query) ||
                mhs.nama.toLowerCase().includes(query)
            );

            // Tampilkan hasil pencarian
            searchResults.innerHTML = '';

            if (filteredMahasiswa.length === 0) {
                searchResults.innerHTML = '<div class="py-2 px-3">Tidak ada hasil</div>';
            } else {
                filteredMahasiswa.forEach(mhs => {
                    if (!selectedMahasiswaIds.has(mhs.id)) {
                        const div = document.createElement('div');
                        div.className = 'py-2 px-3 hover:bg-gray-100 cursor-pointer';
                        div.innerHTML = `<strong>${mhs.nim}</strong> - ${mhs.nama} (${mhs.jurusan})`;
                        div.addEventListener('click', function() {
                            selectMahasiswa(mhs);
                            searchInput.value = '';
                            searchResults.classList.add('hidden');
                        });
                        searchResults.appendChild(div);
                    }
                });
            }

            searchResults.classList.remove('hidden');
        });

        // Fungsi untuk menambahkan mahasiswa ke daftar yang dipilih
        function selectMahasiswa(mhs) {
            if (selectedMahasiswaIds.has(mhs.id)) return;

            selectedMahasiswaIds.add(mhs.id);

            // Bersihkan placeholder jika ini adalah item pertama
            if (selectedMahasiswaIds.size === 1) {
                selectedMahasiswa.innerHTML = '';
            }

            const div = document.createElement('div');
            div.className = 'flex items-center justify-between bg-gray-50 p-2 mb-2 rounded border';
            div.innerHTML = `
            <div>
                <strong>${mhs.nim}</strong> - ${mhs.nama} (${mhs.jurusan})
                <input type="hidden" name="mahasiswa_ids[]" value="${mhs.id}">
            </div>
            <button type="button" class="btnRemove text-red-600 hover:text-red-800">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        `;

            // Tambahkan event listener untuk tombol remove
            div.querySelector('.btnRemove').addEventListener('click', function() {
                selectedMahasiswaIds.delete(mhs.id);
                div.remove();

                // Tampilkan placeholder jika tidak ada item yang dipilih
                if (selectedMahasiswaIds.size === 0) {
                    selectedMahasiswa.innerHTML = '<div class="text-sm text-gray-500">Belum ada mahasiswa yang dipilih</div>';
                }
            });

            selectedMahasiswa.appendChild(div);
        }

        // Submit form tambah mahasiswa
        document.getElementById('formTambahMahasiswa').addEventListener('submit', function(e) {
            e.preventDefault();

            if (selectedMahasiswaIds.size === 0) {
                alert('Pilih setidaknya satu mahasiswa');
                return;
            }

            const formData = new FormData(this);

            fetch(`<?= base_url('dosen/list-kelas/' . $kelas_id . '/tambah-mahasiswa') ?>`, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    closeModalTambah();

                    if (data.success) {
                        alertSuccessMessage.textContent = data.message;
                        alertSuccess.classList.remove('hidden');
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        alertErrorMessage.textContent = data.message;
                        alertError.classList.remove('hidden');
                        setTimeout(() => {
                            alertError.classList.add('hidden');
                        }, 3000);
                    }
                })
                .catch(error => {
                    closeModalTambah();
                    alertErrorMessage.textContent = 'Terjadi kesalahan saat menyimpan data';
                    alertError.classList.remove('hidden');
                    setTimeout(() => {
                        alertError.classList.add('hidden');
                    }, 3000);
                });
        });

        // Tutup hasil pencarian jika klik di luar
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.classList.add('hidden');
            }
        });
    });
</script>
<?= $this->endSection() ?>