<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SIM Registrasi</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="flex bg-[#f4f6f9] font-sans antialiased">

    <aside class="w-72 min-h-screen bg-white border-r border-gray-200 p-5 flex flex-col justify-between fixed">
        <div>
            <div class="px-2 py-3 mb-6">
                <h5 class="text-lg font-bold text-[#1a237e] tracking-wide m-0">⚖️ SIM REGISTRASI</h5>
                <small class="text-xs text-gray-400 font-semibold uppercase tracking-wider">PERKARA</small>
            </div>

            <nav class="space-y-2">
                <a href="/dashboard" class="flex items-center px-4 py-3 bg-[#3f51b5] text-white rounded-xl font-medium transition-all duration-200">
                    <i class="fas fa-th-large w-6 mr-3 text-lg"></i> Dashboard
                </a>
                <a href="/dashboard/jenis-registrasi" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-xl font-medium transition-all duration-200">
                    <i class="fas fa-file-signature w-6 mr-3 text-lg"></i> Jenis Registrasi
                </a>
                <a href="/dashboard/data-petugas" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-xl font-medium transition-all duration-200">
                    <i class="fas fa-users w-6 mr-3 text-lg"></i> Data Petugas
                </a>
            </nav>
        </div>

        <div class="border-t border-gray-100 pt-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center px-4 py-3 text-red-600 hover:bg-red-50 rounded-xl font-medium transition-all duration-200 text-left">
                    <i class="fas fa-sign-out-alt w-6 mr-3 text-lg"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 ml-72 p-10 min-h-screen">
        <div class="mb-8">
            <h3 class="text-2xl font-bold text-[#3f51b5]">
                Halo, {{ $loggedInUser['name'] ?? 'User' }}
            </h3>
            <p class="text-gray-500 mt-1">Berikut ringkasan data SIM Registrasi Perkara saat ini.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">

            <div class="relative bg-[#e8eaf6] border border-[#c5cae9] rounded-2xl p-6 shadow-sm">
                <div>
                    <h3 class="text-4xl font-extrabold text-[#1a237e] m-0">
                        {{ $totalJenisRegistrasi ?? 0 }} <span class="text-lg font-semibold ml-1">Item</span>
                    </h3>
                    <p class="text-sm font-semibold text-[#5c6bc0] mt-2">Data Registrasi</p>
                </div>
                <div class="absolute right-6 top-6 text-5xl text-[#1a237e]/15">
                    <i class="fas fa-file-signature"></i>
                </div>
            </div>

            <div class="relative bg-[#e8f5e9] border border-[#c8e6c9] rounded-2xl p-6 shadow-sm">
                <div>
                    <h3 class="text-4xl font-extrabold text-[#1b5e20] m-0">
                        {{ $totalDataPetugas ?? 0 }} <span class="text-lg font-semibold ml-1">Orang</span>
                    </h3>
                    <p class="text-sm font-semibold text-[#4caf50] mt-2">Jumlah Petugas</p>
                </div>
                <div class="absolute right-6 top-6 text-5xl text-[#1b5e20]/15">
                    <i class="fas fa-users"></i>
                </div>
            </div>

            <div class="relative bg-[#fff3e0] border border-[#ffe0b2] rounded-2xl p-6 shadow-sm">
                <div>
                    <h3 class="text-4xl font-extrabold text-[#e65100] m-0">
                        {{ $loggedInUser['role'] ?? 'Petugas' }}
                    </h3>
                    <p class="text-sm font-semibold text-[#fb8c00] mt-2">Akses Hak</p>
                </div>
                <div class="absolute right-6 top-6 text-5xl text-[#e65100]/15">
                    <i class="fas fa-shield-alt"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border-t-4 border-[#3f51b5] p-6">
            <h5 class="text-lg font-bold text-gray-800">Selamat datang di Sistem Informasi Manajemen Registrasi Perkara.</h5>
            <p class="text-gray-500 mt-1 mb-0">Halaman ini adalah ringkasan data dari aplikasi.</p>
        </div>
    </main>

</body>
</html>
