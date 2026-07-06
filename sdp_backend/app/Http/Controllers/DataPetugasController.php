<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DataPetugasController extends Controller
{
    public function index()
    {
        $data = User::all();
        $user = Auth::user();
        $loggedInUser = ['name' => $user->name ?? 'User', 'role' => $user->role ?? 'Petugas'];

        return view('data_petugas_web', compact('data', 'loggedInUser'));
    }

    public function create()
    {
        return view('data_petugas_create');
    }

   public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'phone'    => 'nullable|string|max:20',
            // Hapus validasi strict role biar gak ditolak duluan
            'password' => 'required|string|min:6',
        ]);

        $roleFinal = ($request->role === 'Admin') ? 'Admin' : 'Petugas Registrasi';

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone ?? '',
            'role'     => $roleFinal,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('data-petugas.index')->with('success', 'Petugas berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $item = User::findOrFail($id);
        $user = Auth::user();
        $loggedInUser = ['name' => $user->name ?? 'User', 'role' => $user->role ?? 'Petugas'];

        // Mengarah ke file form edit petugas kamu
        return view('data_petugas_edit', compact('item', 'loggedInUser'));
    }

    public function update(Request $request, $id)
    {
        $item = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$id,
            'phone' => 'nullable|string|max:20',
        ]);

        $item->name = $request->name;
        $item->email = $request->email;
        $item->phone = $request->phone;

        if ($request->has('role')) {
            $item->role = ($request->role === 'Admin') ? 'Admin' : 'Petugas Registrasi';
        }

        if ($request->filled('password')) {
            $item->password = Hash::make($request->password);
        }

        $item->save();

        return redirect()->route('data-petugas.index')->with('success', 'Data petugas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        if (Auth::id() == $id) {
            return redirect()->route('data-petugas.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri!');
        }

        $item = User::findOrFail($id);
        $item->forceDelete();

        return redirect()->route('data-petugas.index')->with('success', 'Petugas berhasil dihapus permanen!');
    }
}
