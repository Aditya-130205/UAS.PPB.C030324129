<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Petugas - SIM Registrasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="flex bg-[#f4f6f9] font-sans antialiased">
    <aside class="w-72 min-h-screen bg-white border-r border-gray-200 p-5 fixed"><div class="mb-6"><h5 class="text-lg font-bold text-[#1a237e]">⚖️ SIM REGISTRASI</h5></div><nav class="space-y-2"><a href="/dashboard" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-xl font-medium"><i class="fas fa-th-large w-6 mr-3"></i> Dashboard</a><a href="/dashboard/data-petugas" class="flex items-center px-4 py-3 bg-[#3f51b5] text-white rounded-xl font-medium"><i class="fas fa-users w-6 mr-3"></i> Data Petugas</a></nav></aside>

    <main class="flex-1 ml-72 p-10 min-h-screen">
        <div class="mb-8"><h3 class="text-2xl font-bold text-[#3f51b5]">Tambah Petugas Baru</h3></div>
        <div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
            <form action="{{ route('data-petugas.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Nama Lengkap</label>
                    <input type="text" name="name" required class="w-full px-4 py-3 rounded-xl border border-gray-300 outline-none focus:ring-[#3f51b5] focus:ring-2">
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Email Login</label>
                        <input type="email" name="email" required class="w-full px-4 py-3 rounded-xl border border-gray-300 outline-none focus:ring-[#3f51b5] focus:ring-2">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-2">No. Telp</label>
                        <input type="text" name="phone" class="w-full px-4 py-3 rounded-xl border border-gray-300 outline-none focus:ring-[#3f51b5] focus:ring-2">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Akses Hak (Role)</label>
                        <select name="role" required class="w-full px-4 py-3 rounded-xl border border-gray-300 outline-none focus:ring-[#3f51b5] focus:ring-2 bg-white">
                            <option value="Petugas">Petugas</option>
                            <option value="Admin">Admin</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Password</label>
                        <input type="password" name="password" required class="w-full px-4 py-3 rounded-xl border border-gray-300 outline-none focus:ring-[#3f51b5] focus:ring-2">
                    </div>
                </div>
                <div class="flex justify-end space-x-3 pt-4 border-t">
                    <a href="/dashboard/data-petugas" class="px-5 py-2.5 bg-gray-100 text-gray-600 rounded-xl font-semibold">Batal</a>
                    <button type="submit" class="px-5 py-2.5 bg-[#3f51b5] text-white rounded-xl font-semibold shadow-md"><i class="fas fa-save mr-2"></i> Simpan Petugas</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
