<?php

namespace App\Http\Controllers;

use App\Models\JenisRegistrasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JenisRegistrasiController extends Controller
{
    public function index()
    {
        $data = JenisRegistrasi::all();
        $user = Auth::user();
        $loggedInUser = ['name' => $user->name ?? 'User', 'role' => $user->role ?? 'Petugas'];
        return view('jenis_registrasi_web', compact('data', 'loggedInUser'));
    }

    public function create()
    {
        return view('jenis_registrasi_create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_jenis_registrasi' => 'required|string|unique:jenis_registrasis,id_jenis_registrasi',
            'jenis_registrasi'    => 'required|string|max:255',
            'urutan_tampil'       => 'required|integer',
            'keperluan_peradilan' => 'required|in:Ya,Tidak',
            'keterangan'          => 'nullable|string',
        ]);

        JenisRegistrasi::create([
            'user_id'             => Auth::id() ?? 1,
            'id_jenis_registrasi' => $request->id_jenis_registrasi,
            'jenis_registrasi'    => $request->jenis_registrasi,
            'urutan_tampil'       => $request->urutan_tampil,
            'keterangan'          => $request->keterangan,
            'keperluan_peradilan' => $request->keperluan_peradilan,
        ]);

        return redirect()->route('jenis-registrasi.index')->with('success', 'Data berhasil ditambahkan!');
    }

    // ==========================================================
    // BAGIAN DI BAWAH INI YANG DIGANTI (EDIT, UPDATE, DESTROY)
    // ==========================================================

    public function edit($id)
    {
        // KODE SAKTI: Cari berdasarkan ID bawaan ATAU id_jenis_registrasi
        $item = JenisRegistrasi::where('id', $id)->orWhere('id_jenis_registrasi', $id)->firstOrFail();
        return view('jenis_registrasi_edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        // KODE SAKTI: Cari berdasarkan ID bawaan ATAU id_jenis_registrasi
        $item = JenisRegistrasi::where('id', $id)->orWhere('id_jenis_registrasi', $id)->firstOrFail();

        $request->validate([
            'id_jenis_registrasi' => 'required|string',
            'jenis_registrasi'    => 'required|string|max:255',
            'urutan_tampil'       => 'required|integer',
            'keperluan_peradilan' => 'required|in:Ya,Tidak',
            'keterangan'          => 'nullable|string',
        ]);

        $item->update([
            'id_jenis_registrasi' => $request->id_jenis_registrasi,
            'jenis_registrasi'    => $request->jenis_registrasi,
            'urutan_tampil'       => $request->urutan_tampil,
            'keterangan'          => $request->keterangan,
            'keperluan_peradilan' => $request->keperluan_peradilan,
        ]);

        return redirect()->route('jenis-registrasi.index')->with('success', 'Data berhasil diubah!');
    }

    public function destroy($id)
    {
        // KODE SAKTI: Cari berdasarkan ID bawaan ATAU id_jenis_registrasi
        $item = JenisRegistrasi::where('id', $id)->orWhere('id_jenis_registrasi', $id)->firstOrFail();
        $item->delete();

        return redirect()->route('jenis-registrasi.index')->with('success', 'Data berhasil dihapus!');
    }
}
