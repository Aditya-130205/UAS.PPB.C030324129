<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JenisRegistrasi;
use Illuminate\Http\Request;

class JenisRegistrasiController extends Controller
{
    // 1. TAMPILKAN SEMUA DATA (READ)
    public function index()
    {
        $data = JenisRegistrasi::all();
        return response()->json([
            'success' => true,
            'message' => 'Daftar Jenis Registrasi Berhasil Diambil',
            'data'    => $data
        ], 200);
    }

    // 2. TAMBAH DATA BARU (CREATE)
    public function store(Request $request)
    {
        // Validasi inputan dari Flutter nanti
        $request->validate([
            'id_jenis_registrasi' => 'required|unique:jenis_registrasis',
            'jenis_registrasi'    => 'required',
            'urutan_tampil'       => 'required|integer',
            'keperluan_peradilan' => 'required|in:Ya,Tidak',
        ]);

        $data = JenisRegistrasi::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data Berhasil Ditambahkan!',
            'data'    => $data
        ], 201);
    }

    // 3. UBAH DATA (UPDATE)
    public function update(Request $request, $id)
    {
        $data = JenisRegistrasi::findOrFail($id);
        $data->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data Berhasil Diperbarui!',
            'data'    => $data
        ], 200);
    }

    // 4. HAPUS DATA (DELETE)
    public function destroy($id)
    {
        $data = JenisRegistrasi::findOrFail($id);
        $data->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data Berhasil Dihapus!'
        ], 200);
    }
}
