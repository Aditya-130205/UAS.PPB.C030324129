<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jenis Registrasi - SIM Registrasi</title>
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
                <a href="/dashboard"
                    class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-xl font-medium transition-all duration-200">
                    <i class="fas fa-th-large w-6 mr-3 text-lg"></i> Dashboard
                </a>
                <a href="/dashboard/jenis-registrasi"
                    class="flex items-center px-4 py-3 bg-[#3f51b5] text-white rounded-xl font-medium transition-all duration-200">
                    <i class="fas fa-file-signature w-6 mr-3 text-lg"></i> Jenis Registrasi
                </a>
                <a href="/dashboard/data-petugas"
                    class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-xl font-medium transition-all duration-200">
                    <i class="fas fa-users w-6 mr-3 text-lg"></i> Data Petugas
                </a>
            </nav>
        </div>
    </aside>

    <main class="flex-1 ml-72 p-10 min-h-screen">
        <div class="mb-8">
            <h3 class="text-2xl font-bold text-[#3f51b5]">Edit Jenis Registrasi</h3>
            <p class="text-gray-500 mt-1">Ubah data sesuai parameter sistem mobile.</p>
        </div>

        <div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
            <form action="{{ route('jenis-registrasi.update', $item->id_jenis_registrasi) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-2">ID Registrasi
                            (Unique)</label>
                        <input type="text" name="id_jenis_registrasi" value="{{ $item->id_jenis_registrasi }}"
                            required
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 outline-none focus:ring-2 focus:ring-[#3f51b5]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Urutan Tampil
                            (Angka)</label>
                        <input type="number" name="urutan_tampil" value="{{ $item->urutan_tampil }}" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 outline-none focus:ring-2 focus:ring-[#3f51b5]">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Nama Jenis Registrasi</label>
                    <input type="text" name="jenis_registrasi" value="{{ $item->jenis_registrasi }}" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 outline-none focus:ring-2 focus:ring-[#3f51b5]">
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Keperluan Peradilan</label>
                    <div class="flex items-center space-x-6 mt-2">
                        <label class="flex items-center space-x-2 text-gray-700 cursor-pointer">
                            <input type="radio" name="keperluan_peradilan" value="Ya"
                                {{ $item->keperluan_peradilan == 'Ya' ? 'checked' : '' }}
                                class="w-4 h-4 text-[#3f51b5]">
                            <span>Ya</span>
                        </label>
                        <label class="flex items-center space-x-2 text-gray-700 cursor-pointer">
                            <input type="radio" name="keperluan_peradilan" value="Tidak"
                                {{ $item->keperluan_peradilan == 'Tidak' ? 'checked' : '' }}
                                class="w-4 h-4 text-[#3f51b5]">
                            <span>Tidak</span>
                        </label>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Keterangan</label>
                    <textarea name="keterangan" rows="3"
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 outline-none focus:ring-2 focus:ring-[#3f51b5]">{{ $item->keterangan }}</textarea>
                </div>

                <div class="flex items-center justify-end space-x-3 border-t border-gray-100 pt-4">
                    <a href="/dashboard/jenis-registrasi"
                        class="px-5 py-2.5 bg-gray-100 text-gray-600 rounded-xl font-semibold hover:bg-gray-200 transition-all">Batal</a>
                    <button type="submit"
                        class="px-5 py-2.5 bg-[#3f51b5] text-white rounded-xl font-semibold shadow-md hover:bg-[#303f9f] transition-all">
                        <i class="fas fa-save mr-2"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </main>

</body>

</html>
