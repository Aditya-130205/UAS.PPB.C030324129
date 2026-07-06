<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Petugas - SIM Registrasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
                <a href="/dashboard" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-xl font-medium transition-all duration-200">
                    <i class="fas fa-th-large w-6 mr-3 text-lg"></i> Dashboard
                </a>
                <a href="/dashboard/jenis-registrasi" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-xl font-medium transition-all duration-200">
                    <i class="fas fa-file-signature w-6 mr-3 text-lg"></i> Jenis Registrasi
                </a>
                <a href="/dashboard/data-petugas" class="flex items-center px-4 py-3 bg-[#3f51b5] text-white rounded-xl font-medium transition-all duration-200">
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
        <div class="flex justify-between items-center mb-8">
            <div>
                <h3 class="text-2xl font-bold text-[#3f51b5]">Manajemen Petugas</h3>
                <p class="text-gray-500 mt-1">Kelola data admin dan petugas sistem.</p>
            </div>

            {{-- TOMBOL TAMBAH HANYA UNTUK ADMIN --}}
            @if(auth()->user()->role === 'Admin')
            <a href="/dashboard/data-petugas/create" class="px-5 py-2.5 bg-[#3f51b5] text-white rounded-xl font-semibold shadow-md hover:bg-[#303f9f] transition-all flex items-center">
                <i class="fas fa-plus mr-2"></i> Tambah Petugas
            </a>
            @endif

        </div>

        @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-xl font-medium">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-xl font-medium">{{ session('error') }}</div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase">No</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase">Nama Lengkap</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase">Email</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase">No. Telp</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase">Role</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($data as $index => $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-700">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 font-bold text-gray-900">{{ $item->name }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $item->email }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $item->phone ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-xs font-bold rounded-full {{ $item->role == 'Admin' ? 'bg-orange-100 text-orange-700' : 'bg-green-100 text-green-700' }}">
                                {{ $item->role ?? 'Petugas' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right flex justify-end space-x-2">

                            {{-- AKSI EDIT DAN HAPUS HANYA UNTUK ADMIN --}}
                            @if(auth()->user()->role === 'Admin')
                                <a href="{{ route('data-petugas.edit', $item->id) }}" class="inline-flex items-center justify-center w-9 h-9 text-amber-600 bg-amber-50 rounded-lg hover:bg-amber-100">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('data-petugas.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center justify-center w-9 h-9 text-red-600 bg-red-50 rounded-lg hover:bg-red-100">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @else
                                {{-- Jika Petugas yang login, tampilkan garis strip aja --}}
                                <span class="text-gray-400 font-bold">-</span>
                            @endif

                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-gray-400 italic">Belum ada data petugas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
