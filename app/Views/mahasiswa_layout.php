<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Learning - Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-gray-100 min-h-screen">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="bg-purple-800 text-white w-64 flex-shrink-0 hidden md:block">
            <div class="p-4 border-b border-purple-700">
                <h2 class="text-2xl font-bold">E-Learning</h2>
                <p class="text-sm text-purple-300">Sistem Pembelajaran Online</p>
            </div>
            <nav class="mt-4">
                <ul>
                    <li class="mb-1">
                        <a href="/mahasiswa" class="block px-4 py-2 hover:bg-purple-700 rounded transition-colors <?= current_url() == site_url('mahasiswa') ? 'bg-purple-700' : '' ?>">
                            <i class="fas fa-home mr-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="mb-1">
                        <a href="/mahasiswa/absensi" class="block px-4 py-2 hover:bg-purple-700 rounded transition-colors <?= current_url() == site_url('mahasiswa/absensi') ? 'bg-purple-700' : '' ?>">
                            <i class="fas fa-clipboard-check mr-2"></i> Absensi
                        </a>
                    </li>
                    <li class="mb-1">
                        <a href="/mahasiswa/absensi/semua" class="block px-4 py-2 hover:bg-purple-700 rounded transition-colors <?= current_url() == site_url('mahasiswa/absensi/semua-absensi') ? 'bg-purple-700' : '' ?>">
                            <i class="fas fa-clipboard-check mr-2"></i> Semua Absensi
                        </a>
                    </li>
                    <li class="mb-1">
                        <a href="/mahasiswa/materi" class="block px-4 py-2 hover:bg-purple-700 rounded transition-colors <?= current_url() == site_url('mahasiswa/materi') ? 'bg-purple-700' : '' ?>">
                            <i class="fas fa-book mr-2"></i> Materi
                        </a>
                    </li>

                    <li class="mb-1">
                        <a href="/mahasiswa/assignments" class="block px-4 py-2 hover:bg-purple-700 rounded transition-colors <?= current_url() == site_url('mahasiswa/assignments') ? 'bg-purple-700' : '' ?>">
                            <i class="fas fa-clipboard-list mr-2"></i> Daftar Tugas
                        </a>
                    </li>
                    <li class="mb-1">
                        <a href="/mahasiswa/submissions" class="block px-4 py-2 hover:bg-purple-700 rounded transition-colors <?= current_url() == site_url('mahasiswa/submissions') ? 'bg-purple-700' : '' ?>">
                            <i class="fas fa-file-upload mr-2"></i> Tugas Terkumpul
                        </a>
                    </li>
                    <li class="mb-1">
                        <a href="/mahasiswa/nilai" class="block px-4 py-2 hover:bg-purple-700 rounded transition-colors <?= current_url() == site_url('mahasiswa/nilai') ? 'bg-purple-700' : '' ?>">
                            <i class="fas fa-chart-bar mr-2"></i> Nilai
                        </a>
                    </li>
                </ul>
            </nav>
            <div class="absolute bottom-0 w-64 p-4 border-t border-purple-700">
                <a href="/logout" class="block py-2 text-center text-sm text-purple-300 hover:text-white">
                    <i class="fas fa-sign-out-alt mr-1"></i> Keluar
                </a>
            </div>
        </div>

        <!-- Mobile sidebar toggle -->
        <div class="md:hidden fixed bottom-0 left-0 right-0 z-10 bg-purple-800 text-white p-2">
            <div class="flex justify-around">
                <a href="/mahasiswa" class="text-center px-2">
                    <i class="fas fa-home text-xl"></i>
                    <div class="text-xs">Dashboard</div>
                </a>
                <a href="/mahasiswa/absensi" class="text-center px-2">
                    <i class="fas fa-clipboard-check text-xl"></i>
                    <div class="text-xs">Absensi</div>
                </a>
                <a href="/mahasiswa/materi" class="text-center px-2">
                    <i class="fas fa-book text-xl"></i>
                    <div class="text-xs">Materi</div>
                </a>
                <a href="/mahasiswa/assignments" class="text-center px-2">
                    <i class="fas fa-clipboard-list text-xl"></i>
                    <div class="text-xs">Tugas</div>
                </a>
                <a href="/mahasiswa/submissions" class="text-center px-2">
                    <i class="fas fa-file-upload text-xl"></i>
                    <div class="text-xs">Terkumpul</div>
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow">
                <div class="flex items-center justify-end p-4">

                    <div class="flex items-center px-8">
                        <div class="relative">
                            <button class="flex items-center text-gray-700 focus:outline-none">
                                <img class="h-8 w-8 rounded-full object-cover" src="https://ui-avatars.com/api/?name=Mahasiswa&background=6D28D9&color=fff" alt="Profile">
                                <span class="mx-2">Mahasiswa</span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-4 md:p-6 pb-16 md:pb-6">
                <?= $this->renderSection('content') ?>
            </main>
        </div>
    </div>
</body>

</html>