<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SiakadLMS</title>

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

<body class="min-h-screen bg-gradient-to-br from-blue-50 to-white flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Header -->
        <div class="text-center mb-8">
            <a href="<?= base_url() ?>" class="inline-flex items-center justify-center mb-4">
                <i data-lucide="graduation-cap" class="h-10 w-10 text-blue-600"></i>
                <span class="ml-2 text-2xl font-bold text-gray-900">
                    SiakadLMS
                </span>
            </a>
            <h1 class="text-2xl font-bold text-gray-900">
                Masuk ke Akun Anda
            </h1>
            <p class="text-gray-600 mt-2">
                Pilih jenis akun untuk melanjutkan
            </p>
        </div>

        <!-- Login Form -->
        <div class="shadow-lg border-0 bg-white rounded-lg overflow-hidden">
            <div class="p-6 pb-4">
                <h2 class="text-xl font-bold text-center">Login</h2>
                <p class="text-center text-gray-500 text-sm mt-1">
                    Masuk dengan akun dosen atau mahasiswa
                </p>
            </div>
            <div class="px-6 pb-6">
                <!-- Tabs -->
                <div class="mb-6">
                    <div class="grid w-full grid-cols-2 mb-1 border rounded-lg p-2">
                        <button id="tab-mahasiswa" class="flex items-center justify-center gap-2 py-3 px-4 border-b-2 border-blue-600 text-blue-600 font-medium cursor-pointer">
                            <i data-lucide="user" class="h-4 w-4"></i>
                            Mahasiswa
                        </button>
                        <button id="tab-dosen" class="flex items-center justify-center gap-2 py-3 px-4 border-b-2 border-transparent text-gray-500 font-medium cursor-pointer hover:text-gray-700">
                            <i data-lucide="book-open" class="h-4 w-4"></i>
                            Dosen
                        </button>
                    </div>
                </div>

                <!-- Form Mahasiswa -->
                <div id="form-mahasiswa" class="space-y-6">
                    <form id="mahasiswaLoginForm" action="<?= base_url('login') ?>" method="post" class="space-y-4">
                        <input type="hidden" name="user_type" value="mahasiswa">
                        <div class="space-y-2">
                            <label for="student-email" class="block font-medium text-sm text-gray-700">Email / NIM</label>
                            <input
                                id="student-email"
                                name="username"
                                type="text"
                                placeholder="Masukkan email atau NIM"
                                required
                                class="w-full h-11 px-3 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                        </div>
                        <div class="space-y-2">
                            <label for="student-password" class="block font-medium text-sm text-gray-700">Password</label>
                            <div class="relative">
                                <input
                                    id="student-password"
                                    name="password"
                                    type="password"
                                    placeholder="Masukkan password"
                                    required
                                    class="w-full h-11 px-3 pr-10 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                                <button
                                    type="button"
                                    class="toggle-password absolute right-0 top-0 h-full px-3 py-2 hover:bg-transparent text-gray-400 hover:text-gray-600">
                                    <i data-lucide="eye" class="eye-icon h-4 w-4"></i>
                                    <i data-lucide="eye-off" class="eye-off-icon h-4 w-4 hidden"></i>
                                </button>
                            </div>
                        </div>

                        <?php if (session()->has('error')): ?>
                            <div class="error-container bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                                <span class="error-message"><?= session('error') ?></span>
                            </div>
                        <?php endif; ?>

                        <button
                            type="submit"
                            class="login-button w-full h-11 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md">
                            Masuk sebagai Mahasiswa
                        </button>
                    </form>

                    <div class="text-center space-y-2">
                        <a
                            href="<?= base_url('forgot-password') ?>"
                            class="text-sm text-blue-600 hover:underline block">
                            Lupa password?
                        </a>
                        <p class="text-sm text-gray-600">
                            Belum punya akun?
                            <a
                                href="<?= base_url('register') ?>"
                                class="text-blue-600 hover:underline ml-1">
                                Daftar di sini
                            </a>
                        </p>
                    </div>
                </div>

                <!-- Form Dosen -->
                <div id="form-dosen" class="space-y-6 hidden">
                    <form id="dosenLoginForm" action="<?= base_url('login') ?>" method="post" class="space-y-4">
                        <input type="hidden" name="user_type" value="dosen">
                        <div class="space-y-2">
                            <label for="lecturer-email" class="block font-medium text-sm text-gray-700">Email / NIDN</label>
                            <input
                                id="lecturer-email"
                                name="username"
                                type="text"
                                placeholder="Masukkan email atau NIDN"
                                required
                                class="w-full h-11 px-3 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                        </div>
                        <div class="space-y-2">
                            <label for="lecturer-password" class="block font-medium text-sm text-gray-700">Password</label>
                            <div class="relative">
                                <input
                                    id="lecturer-password"
                                    name="password"
                                    type="password"
                                    placeholder="Masukkan password"
                                    required
                                    class="w-full h-11 px-3 pr-10 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                                <button
                                    type="button"
                                    class="toggle-password absolute right-0 top-0 h-full px-3 py-2 hover:bg-transparent text-gray-400 hover:text-gray-600">
                                    <i data-lucide="eye" class="eye-icon h-4 w-4"></i>
                                    <i data-lucide="eye-off" class="eye-off-icon h-4 w-4 hidden"></i>
                                </button>
                            </div>
                        </div>

                        <?php if (session()->has('error')): ?>
                            <div class="error-container bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                                <span class="error-message"><?= session('error') ?></span>
                            </div>
                        <?php endif; ?>

                        <button
                            type="submit"
                            class="login-button w-full h-11 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md">
                            Masuk sebagai Dosen
                        </button>
                    </form>

                    <div class="text-center space-y-2">
                        <a
                            href="<?= base_url('forgot-password') ?>"
                            class="text-sm text-blue-600 hover:underline block">
                            Lupa password?
                        </a>
                        <p class="text-sm text-gray-600">
                            Butuh bantuan?
                            <a
                                href="<?= base_url('contact') ?>"
                                class="text-blue-600 hover:underline ml-1">
                                Hubungi admin
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Back to Home -->
        <div class="text-center mt-6">
            <a href="<?= base_url() ?>" class="text-sm text-gray-600 hover:text-blue-600">
                ← Kembali ke beranda
            </a>
        </div>

    </div>

    <!-- JavaScript -->
    <script>
        // Inisialisasi ikon Lucide
        lucide.createIcons();

        // Tab switching logic
        document.getElementById('tab-mahasiswa').addEventListener('click', function() {
            this.classList.add('border-blue-600', 'text-blue-600');
            document.getElementById('tab-dosen').classList.remove('border-blue-600', 'text-blue-600');
            document.getElementById('tab-dosen').classList.add('border-transparent', 'text-gray-500');

            document.getElementById('form-mahasiswa').classList.remove('hidden');
            document.getElementById('form-dosen').classList.add('hidden');
        });

        document.getElementById('tab-dosen').addEventListener('click', function() {
            this.classList.add('border-blue-600', 'text-blue-600');
            document.getElementById('tab-mahasiswa').classList.remove('border-blue-600', 'text-blue-600');
            document.getElementById('tab-mahasiswa').classList.add('border-transparent', 'text-gray-500');

            document.getElementById('form-dosen').classList.remove('hidden');
            document.getElementById('form-mahasiswa').classList.add('hidden');
        });

        // Toggle password visibility
        document.querySelectorAll('.toggle-password').forEach(function(button) {
            button.addEventListener('click', function() {
                const passwordInput = this.parentNode.querySelector('input');
                const eyeIcon = this.querySelector('.eye-icon');
                const eyeOffIcon = this.querySelector('.eye-off-icon');

                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    eyeIcon.classList.add('hidden');
                    eyeOffIcon.classList.remove('hidden');
                } else {
                    passwordInput.type = 'password';
                    eyeIcon.classList.remove('hidden');
                    eyeOffIcon.classList.add('hidden');
                }
            });
        });
    </script>

    <script>
        const tabMahasiswa = document.getElementById('tab-mahasiswa');
        const tabDosen = document.getElementById('tab-dosen');

        tabMahasiswa.addEventListener('click', () => {
            tabMahasiswa.classList.add('border-blue-600', 'text-blue-600');
            tabMahasiswa.classList.remove('border-transparent', 'text-gray-500');

            tabDosen.classList.remove('border-blue-600', 'text-blue-600');
            tabDosen.classList.add('border-transparent', 'text-gray-500');
        });

        tabDosen.addEventListener('click', () => {
            tabDosen.classList.add('border-blue-600', 'text-blue-600');
            tabDosen.classList.remove('border-transparent', 'text-gray-500');

            tabMahasiswa.classList.remove('border-blue-600', 'text-blue-600');
            tabMahasiswa.classList.add('border-transparent', 'text-gray-500');
        });
    </script>
</body>

</html>