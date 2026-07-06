<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\JenisRegistrasi;

// 1. API UNTUK LOGIN
Route::post('/login', function (Request $request) {
    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json(['success' => false, 'message' => 'Email atau Password salah'], 401);
    }

    return response()->json([
        'success' => true,
        'user' => $user
    ]);
});

// =========================================================
// API MANAJEMEN PETUGAS / USERS
// =========================================================

Route::get('/users', function () {
    return response()->json([
        'success' => true,
        'data' => User::all()
    ]);
});

// CREATE: Menambah petugas baru (FIX BENTROK KOLOM PASSWORD)
// CREATE: Menambah petugas baru
Route::post('/users', function (Request $request) {
    try {
        // FILTER OTOMATIS: Kalau bukan Admin, paksa jadi 'Petugas Registrasi'
        $roleFinal = ($request->role === 'Admin') ? 'Admin' : 'Petugas Registrasi';

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone ?? '',
            'role'     => $roleFinal, // <-- Pake variabel filter
            'password' => Hash::make($request->password),
        ]);

        return response()->json(['success' => true, 'data' => $user], 201);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
});

// UPDATE: Mengubah data petugas
Route::put('/users/{id}', function (Request $request, $id) {
    try {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User tidak ditemukan'], 404);
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone ?? $user->phone ?? '';

        if ($request->has('role')) {
            // FILTER OTOMATIS JUGA DI SINI
            $user->role = ($request->role === 'Admin') ? 'Admin' : 'Petugas Registrasi';
        }

        if ($request->has('password') && !empty($request->password)) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return response()->json(['success' => true, 'data' => $user]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
});

// UPDATE: Mengubah data petugas
Route::put('/users/{id}', function (Request $request, $id) {
    try {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User tidak ditemukan'], 404);
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone ?? $user->phone ?? '';

        if ($request->has('role')) {
            $user->role = $request->role;
        }

        if ($request->has('password') && !empty($request->password)) {
            $user->pass = Hash::make($request->password);
        }

        $user->save();

        return response()->json(['success' => true, 'data' => $user]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
});

// DELETE: Menghapus petugas berdasarkan ID
Route::delete('/users/{id}', function ($id) {
    $user = User::find($id);
    if ($user) {
        $user->forceDelete();
        return response()->json(['success' => true]);
    }
    return response()->json(['success' => false, 'message' => 'User tidak ditemukan'], 404);
});

// =========================================================
// 2. API UNTUK CRUD DATA JENIS REGISTRASI
// =========================================================

Route::get('/jenis-registrasi', function () {
    return response()->json([
        'success' => true,
        'data' => JenisRegistrasi::orderBy('urutan_tampil', 'asc')->get()
    ]);
});

Route::post('/jenis-registrasi', function (Request $request) {
    $item = JenisRegistrasi::create($request->all());
    return response()->json(['success' => true, 'data' => $item]);
});

// UPDATE DATA
Route::put('/jenis-registrasi/{id}', function (Request $request, $id) {
    try {
        // Harus pakai where()->first() dan arahkan ke nama kolom ID yang benar
        $item = JenisRegistrasi::where('id_jenis_registrasi', $id)->first();

        if ($item) {
            $item->update($request->all());
            return response()->json(['success' => true, 'message' => 'Data berhasil diperbarui']);
        }

        return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
});

// DELETE DATA
Route::delete('/jenis-registrasi/{id}', function ($id) {
    try {
        // Harus arahkan ke nama kolom ID yang benar juga
        $item = JenisRegistrasi::where('id_jenis_registrasi', $id)->first();

        if ($item) {
            $item->forceDelete();
            return response()->json(['success' => true, 'message' => 'Data berhasil dihapus']);
        }

        return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
});

// 3. API DASHBOARD MOBILE
Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index']);
