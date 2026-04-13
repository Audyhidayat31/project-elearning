<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal - SiakadLMS</title>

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

<body class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center mb-4">
                <div class="p-3 bg-red-100 rounded-full">
                    <i data-lucide="shield" class="h-8 w-8 text-red-600"></i>
                </div>
            </div>
            <h1 class="text-2xl font-bold text-white mb-2">Admin Portal</h1>
            <p class="text-slate-300">SiakadLMS Administration</p>

        </div>

        <!-- Admin Login Form -->
        <div class="shadow-2xl border-slate-700 bg-slate-800/50 backdrop-blur rounded-lg overflow-hidden">
            <div class="p-6 pb-4">
                <div class="flex items-center justify-center mb-4">
                    <div class="p-2 bg-red-100 rounded-full">
                        <i data-lucide="lock" class="h-6 w-6 text-red-600"></i>
                    </div>
                </div>
                <h2 class="text-xl font-bold text-white text-center">Administrator Login</h2>
                <p class="text-center text-slate-300 mt-1">Masuk dengan kredensial administrator</p>
            </div>

            <div class="p-6 pt-0">
                <form id="adminLoginForm" action="<?= base_url('login-admin') ?>" method="post" class="space-y-6">
                    <div class="space-y-2">
                        <label for="username" class="block text-slate-200">Username Administrator</label>
                        <div class="relative">
                            <i data-lucide="user" class="absolute left-3 top-1/2 transform -translate-y-1/2 h-4 w-4 text-slate-400"></i>
                            <input
                                id="username"
                                name="username"
                                type="text"
                                placeholder="Masukkan username admin"
                                required
                                class="w-full h-12 pl-10 bg-slate-700/50 border-slate-600 text-white placeholder:text-slate-400 focus:border-red-500 focus:ring-red-500 rounded-md" />
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="password" class="block text-slate-200">Password</label>
                        <div class="relative">
                            <i data-lucide="lock" class="absolute left-3 top-1/2 transform -translate-y-1/2 h-4 w-4 text-slate-400"></i>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                placeholder="Masukkan password"
                                required
                                class="w-full h-12 pl-10 pr-12 bg-slate-700/50 border-slate-600 text-white placeholder:text-slate-400 focus:border-red-500 focus:ring-red-500 rounded-md" />
                            <button
                                type="button"
                                id="togglePassword"
                                class="absolute right-0 top-0 h-full px-3 py-2 hover:bg-transparent text-slate-400 hover:text-slate-200">
                                <i data-lucide="eye" id="eyeIcon" class="h-4 w-4"></i>
                                <i data-lucide="eye-off" id="eyeOffIcon" class="h-4 w-4 hidden"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Security Notice -->
                    <div class="bg-amber-900/20 border border-amber-700/50 rounded-lg p-3">
                        <div class="flex items-start gap-2">
                            <i data-lucide="shield" class="h-4 w-4 text-amber-400 mt-0.5 flex-shrink-0"></i>
                            <div class="text-xs text-amber-200">
                                <p class="font-medium mb-1">Akses Terbatas</p>
                                <p>
                                    Halaman ini hanya untuk administrator sistem. Semua
                                    aktivitas login akan dicatat.
                                </p>
                            </div>
                        </div>
                    </div>

                    <?php if (session()->has('error')): ?>
                        <div id="errorContainer" class="bg-red-900/20 border border-red-700/50 rounded-md p-3 text-red-200">
                            <span id="errorMessage"><?= session('error') ?></span>
                        </div>
                    <?php endif; ?>

                    <button
                        type="submit"
                        id="loginButton"
                        class="w-full h-12 bg-red-600 hover:bg-red-700 text-white font-medium rounded-md flex items-center justify-center gap-2">
                        <i data-lucide="shield" class="h-4 w-4"></i>
                        <span>Masuk sebagai Admin</span>
                    </button>
                </form>


            </div>
        </div>

        <!-- System Info -->
        <div class="mt-6 text-center">
            <div class="inline-flex items-center gap-2 text-xs text-slate-400 bg-slate-800/30 px-3 py-2 rounded-full">
                <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                System Status: Online
            </div>
        </div>

        <!-- Navigation -->
        <div class="text-center mt-6 space-y-2">
            <a href="<?= base_url('login') ?>" class="text-sm text-slate-400 hover:text-slate-300 block">
                ← Login Dosen/Mahasiswa
            </a>
            <a href="<?= base_url() ?>" class="text-sm text-slate-500 hover:text-slate-400 block">
                Kembali ke beranda
            </a>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        // Inisialisasi ikon Lucide
        lucide.createIcons();

        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            const eyeOffIcon = document.getElementById('eyeOffIcon');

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
    </script>
</body>

</html>