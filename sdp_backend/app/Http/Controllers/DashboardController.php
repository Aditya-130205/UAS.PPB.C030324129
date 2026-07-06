<?php

namespace App\Http\Controllers;

use App\Models\JenisRegistrasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // 👈 1. FIX: Diubah jadi App (Bukan APP kapital)

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. Deteksi user (Bisa lewat API Mobile maupun Web Browser)
        $user = Auth::guard('sanctum')->user() ?? Auth::user();

        // Backup data user agar formatnya sama seperti Flutter
        $loggedInUser = [
            'name' => $user->name ?? 'User',
            'role' => $user->role ?? 'Petugas'
        ];

        // 2. Hitung jumlah murni data registrasi perkara
        $totalJenisRegistrasi = JenisRegistrasi::count();

        // 👈 2. FIX: Nama variabel disamakan dengan file Blade yaitu $totalPetugas
        $totalDataPetugas = User::count();

        // 3. JIKA YANG MEMANGGIL ADALAH APLIKASI MOBILE (MOBILE FLUTTER)
        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'loggedInUser' => $loggedInUser,
                'totalJenisRegistrasi' => $totalJenisRegistrasi
            ], 200);
        }

        // 4. JIKA YANG MEMANGGIL ADALAH WEBSITE (WEB BROWSER)
        $currentMenu = $request->query('menu', 'dashboard');

        $jenisRegistrasiList = [];
        if ($currentMenu === 'jenis-registrasi') {
            $jenisRegistrasiList = JenisRegistrasi::all();
        }

        // 👈 3. FIX: Ikut sertakan 'totalPetugas' ke dalam compact
        return view('dashboard', compact(
            'loggedInUser',
            'currentMenu',
            'totalJenisRegistrasi',
            'jenisRegistrasiList',
            'totalDataPetugas'
        ));
    }
}
