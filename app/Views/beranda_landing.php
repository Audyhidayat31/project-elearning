<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiakadLMS - Platform Pembelajaran Dosen & Mahasiswa</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        /* Tambahan custom styles jika diperlukan */
        body {
            min-height: 100vh;
        }
    </style>
</head>

<body>
    <div class="flex flex-col min-h-screen">
        <!-- Header -->
        <header class="px-4 lg:px-6 h-16 flex items-center border-b bg-white sticky top-0 z-50">
            <a href="<?= base_url() ?>" class="flex items-center justify-center">
                <i data-lucide="graduation-cap" class="h-8 w-8 text-blue-600"></i>
                <span class="ml-2 text-xl font-bold text-gray-900">
                    SiakadLMS
                </span>
            </a>
            <nav class="ml-auto flex gap-4 sm:gap-6">
                <a
                    href="#features"
                    class="text-sm font-medium hover:text-blue-600 transition-colors">
                    Fitur
                </a>
                <a
                    href="#about"
                    class="text-sm font-medium hover:text-blue-600 transition-colors">
                    Tentang
                </a>
                <a
                    href="#contact"
                    class="text-sm font-medium hover:text-blue-600 transition-colors">
                    Kontak
                </a>
            </nav>
            <div class="ml-6 flex gap-2">
                <a href="<?= base_url('login') ?>" class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors h-9 px-4 py-2 hover:bg-slate-100">
                    Masuk
                </a>
            </div>
        </header>

        <main class="flex-1">
            <!-- Hero Section -->
            <section class="w-full py-16 md:py-24 bg-gradient-to-br from-blue-50 to-white">
                <div class="container px-4 md:px-6 mx-auto">
                    <div class="grid gap-8 lg:grid-cols-2 lg:gap-12 items-center">
                        <div class="flex flex-col justify-center space-y-6">
                            <div class="space-y-4">
                                <span class="inline-block bg-blue-100 text-blue-700 text-xs font-medium px-2.5 py-0.5 rounded">
                                    Sistem E-Learning Kampus
                                </span>
                                <h1 class="text-4xl font-bold tracking-tight sm:text-5xl xl:text-6xl">
                                    Platform Pembelajaran
                                    <span class="text-blue-600">Dosen & Mahasiswa</span>
                                </h1>
                                <p class="text-lg text-gray-600 max-w-[600px]">
                                    Kelola absensi, materi kuliah, tugas, dan pengumpulan tugas
                                    dalam satu platform terintegrasi untuk kampus Anda.
                                </p>
                            </div>
                            <div class="flex flex-col gap-3 sm:flex-row">
                                <a href="<?= base_url('login') ?>?type=dosen" class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors bg-blue-600 hover:bg-blue-700 text-white h-11 px-4 py-2">
                                    Masuk sebagai Dosen
                                    <i data-lucide="arrow-right" class="ml-2 h-4 w-4"></i>
                                </a>
                                <a href="<?= base_url('login') ?>?type=mahasiswa" class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors border border-gray-300 bg-white text-gray-800 hover:bg-slate-100 h-11 px-4 py-2">
                                    Masuk sebagai Mahasiswa
                                </a>
                            </div>
                        </div>
                        <div class="flex items-center justify-center">
                            <img
                                src="<?= base_url('image/campus-elearning-hero.png') ?>"
                                width="600"
                                height="400"
                                alt="Platform e-learning kampus"
                                class="rounded-xl shadow-2xl object-cover" />
                        </div>
                    </div>
                </div>
            </section>

            <!-- Simple Features -->
            <section id="features" class="w-full py-16 bg-white">
                <div class="container px-4 md:px-6 mx-auto">
                    <div class="text-center mb-12">
                        <h2 class="text-3xl font-bold mb-4">Fitur Utama</h2>
                        <p class="text-gray-600 max-w-2xl mx-auto">
                            Semua yang dibutuhkan untuk mengelola perkuliahan dalam satu
                            platform
                        </p>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                        <div class="text-center border-0 shadow-lg rounded-lg p-6">
                            <div class="p-4">
                                <i data-lucide="calendar" class="h-12 w-12 text-blue-600 mx-auto mb-4"></i>
                                <h3 class="text-lg font-medium">Absensi Digital</h3>
                                <p class="text-sm text-gray-500 mt-2">
                                    Sistem absensi online untuk mahasiswa dengan rekap otomatis
                                </p>
                            </div>
                        </div>

                        <div class="text-center border-0 shadow-lg rounded-lg p-6">
                            <div class="p-4">
                                <i data-lucide="book-open" class="h-12 w-12 text-green-600 mx-auto mb-4"></i>
                                <h3 class="text-lg font-medium">Materi Kuliah</h3>
                                <p class="text-sm text-gray-500 mt-2">
                                    Upload dan akses materi perkuliahan dalam berbagai format
                                </p>
                            </div>
                        </div>

                        <div class="text-center border-0 shadow-lg rounded-lg p-6">
                            <div class="p-4">
                                <i data-lucide="file-text" class="h-12 w-12 text-purple-600 mx-auto mb-4"></i>
                                <h3 class="text-lg font-medium">Tugas & Assignment</h3>
                                <p class="text-sm text-gray-500 mt-2">
                                    Buat dan kelola tugas dengan deadline dan instruksi jelas
                                </p>
                            </div>
                        </div>

                        <div class="text-center border-0 shadow-lg rounded-lg p-6">
                            <div class="p-4">
                                <i data-lucide="check-square" class="h-12 w-12 text-orange-600 mx-auto mb-4"></i>
                                <h3 class="text-lg font-medium">Submission & Penilaian</h3>
                                <p class="text-sm text-gray-500 mt-2">
                                    Pengumpulan tugas online dan sistem penilaian terintegrasi
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Benefits -->
            <section class="w-full py-16 bg-gray-50">
                <div class="container px-4 md:px-6 mx-auto">
                    <div class="grid gap-8 lg:grid-cols-2 items-center">
                        <div>
                            <img
                                src="<?= base_url('image/campus-benefits.png') ?>"
                                width="500"
                                height="400"
                                alt="Manfaat platform e-learning"
                                class="rounded-xl shadow-lg object-cover w-full" />
                        </div>
                        <div class="space-y-6">
                            <div>
                                <h2 class="text-3xl font-bold mb-4">
                                    Mengapa SiakadLMS?
                                </h2>
                                <p class="text-gray-600 mb-6">
                                    Platform yang dirancang khusus untuk kebutuhan kampus dengan
                                    fokus pada efisiensi dan kemudahan penggunaan.
                                </p>
                            </div>

                            <div class="space-y-4">
                                <div class="flex items-start gap-3">
                                    <div class="flex h-6 w-6 items-center justify-center rounded-full bg-blue-100 text-blue-600 mt-1">
                                        <i data-lucide="check-square" class="h-4 w-4"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold">Hemat Waktu</h3>
                                        <p class="text-gray-600 text-sm">
                                            Otomatisasi absensi dan pengumpulan tugas
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <div class="flex h-6 w-6 items-center justify-center rounded-full bg-green-100 text-green-600 mt-1">
                                        <i data-lucide="check-square" class="h-4 w-4"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold">Akses Mudah</h3>
                                        <p class="text-gray-600 text-sm">
                                            Materi dan tugas dapat diakses kapan saja
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <div class="flex h-6 w-6 items-center justify-center rounded-full bg-purple-100 text-purple-600 mt-1">
                                        <i data-lucide="check-square" class="h-4 w-4"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold">Terintegrasi</h3>
                                        <p class="text-gray-600 text-sm">
                                            Sinkronisasi dengan sistem akademik kampus
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <div class="flex h-6 w-6 items-center justify-center rounded-full bg-orange-100 text-orange-600 mt-1">
                                        <i data-lucide="check-square" class="h-4 w-4"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold">Paperless</h3>
                                        <p class="text-gray-600 text-sm">
                                            Mengurangi penggunaan kertas di kampus
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Simple About -->
            <section id="about" class="w-full py-16 bg-white">
                <div class="container px-4 md:px-6 mx-auto">
                    <div class="max-w-3xl mx-auto text-center space-y-6">
                        <h2 class="text-3xl font-bold">Tentang SiakadLMS</h2>
                        <p class="text-lg text-gray-600">
                            SiakadLMS adalah platform e-learning yang dirancang khusus untuk
                            lingkungan kampus. Kami memahami kebutuhan dosen dan mahasiswa
                            dalam proses pembelajaran modern yang efisien dan terintegrasi.
                        </p>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mt-12">
                            <div class="text-center">
                                <div class="text-3xl font-bold text-blue-600">500+</div>
                                <div class="text-sm text-gray-600">Dosen Aktif</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-green-600">10K+</div>
                                <div class="text-sm text-gray-600">Mahasiswa</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-purple-600">50+</div>
                                <div class="text-sm text-gray-600">Kampus</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-orange-600">99%</div>
                                <div class="text-sm text-gray-600">Uptime</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Contact Section -->
            <section id="contact" class="w-full py-16 bg-gray-50">
                <div class="container px-4 md:px-6 mx-auto">
                    <div class="max-w-md mx-auto text-center">
                        <h2 class="text-3xl font-bold mb-4">Hubungi Kami</h2>
                        <p class="text-gray-600 mb-8">
                            Jika Anda memiliki pertanyaan atau ingin informasi lebih lanjut tentang SiakadLMS
                        </p>
                        <div class="bg-white p-8 rounded-lg shadow-lg">
                            <div class="space-y-4">
                                <div class="flex items-center gap-3">
                                    <i data-lucide="mail" class="h-5 w-5 text-blue-600"></i>
                                    <span class="text-gray-700">info@siakadlms.ac.id</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <i data-lucide="phone" class="h-5 w-5 text-blue-600"></i>
                                    <span class="text-gray-700">+62 812 3456 7890</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <i data-lucide="map-pin" class="h-5 w-5 text-blue-600"></i>
                                    <span class="text-gray-700">Jl. Pendidikan No. 123, Jakarta</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="py-6 px-4 md:px-6 border-t bg-white">
            <div class="container mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <i data-lucide="graduation-cap" class="h-6 w-6 text-blue-600"></i>
                    <span class="font-bold">SiakadLMS</span>
                </div>
                <p class="text-sm text-gray-600">
                    © 2024 SiakadLMS. Semua hak dilindungi.
                </p>
                <nav class="flex gap-4">
                    <a
                        href="#"
                        class="text-sm text-gray-600 hover:text-blue-600">
                        Privasi
                    </a>
                    <a
                        href="#"
                        class="text-sm text-gray-600 hover:text-blue-600">
                        Syarat
                    </a>
                    <a
                        href="#"
                        class="text-sm text-gray-600 hover:text-blue-600">
                        Bantuan
                    </a>
                </nav>
            </div>
        </footer>
    </div>

    <!-- JavaScript -->
    <script>
        // Inisialisasi ikon Lucide
        lucide.createIcons();
    </script>
</body>

</html>