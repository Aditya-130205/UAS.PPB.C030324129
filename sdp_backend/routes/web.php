<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JenisRegistrasiController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DataPetugasController;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        $totalJenisRegistrasi = \App\Models\JenisRegistrasi::count();
        $user = Auth::user();
        $loggedInUser = ['name' => $user->name ?? 'User', 'role' => $user->role ?? 'Petugas'];
        return view('dashboard', compact('totalJenisRegistrasi', 'loggedInUser'));
    })->name('dashboard');

    // ======== BAGIAN INI YANG SUDAH DILENGKAPI ========
    Route::get('/dashboard/jenis-registrasi', [JenisRegistrasiController::class, 'index'])->name('jenis-registrasi.index');
    Route::get('/dashboard/jenis-registrasi/create', [JenisRegistrasiController::class, 'create'])->name('jenis-registrasi.create');
    Route::post('/dashboard/jenis-registrasi', [JenisRegistrasiController::class, 'store'])->name('jenis-registrasi.store');
    Route::get('/dashboard/jenis-registrasi/{id}/edit', [JenisRegistrasiController::class, 'edit'])->name('jenis-registrasi.edit');
    Route::put('/dashboard/jenis-registrasi/{id}', [JenisRegistrasiController::class, 'update'])->name('jenis-registrasi.update');
    Route::delete('/dashboard/jenis-registrasi/{id}', [JenisRegistrasiController::class, 'destroy'])->name('jenis-registrasi.destroy');
    // ==================================================

    // CRUD Data Petugas
    Route::get('/dashboard/data-petugas', [DataPetugasController::class, 'index'])->name('data-petugas.index');
    Route::get('/dashboard/data-petugas/create', [DataPetugasController::class, 'create'])->name('data-petugas.create');
    Route::post('/dashboard/data-petugas', [DataPetugasController::class, 'store'])->name('data-petugas.store');
    Route::get('/dashboard/data-petugas/{id}/edit', [DataPetugasController::class, 'edit'])->name('data-petugas.edit');
    Route::put('/dashboard/data-petugas/{id}', [DataPetugasController::class, 'update'])->name('data-petugas.update');
    Route::delete('/dashboard/data-petugas/{id}', [DataPetugasController::class, 'destroy'])->name('data-petugas.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
