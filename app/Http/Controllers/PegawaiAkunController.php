<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class PegawaiAkunController extends Controller
{
    // Tampilkan daftar akun pegawai
    public function index()
    {
        $users = User::with('role')->get(); // semua user dengan role
        return view('pegawai.akun-index', compact('users'));
    }

    // Form buat akun baru
    public function create()
    {
        $pegawai = Pegawai::all();
        $roles = Role::all();
        return view('pegawai.akun-create', compact('pegawai', 'roles'));
    }

    // Simpan akun baru
    public function store(Request $request)
    {
        $request->validate([
            'pegawai_id' => 'required|exists:pegawai,id',
            'username' => 'required|unique:users,username',
            'password' => 'required|min:6',
            'role_id' => 'required|exists:roles,id'
        ]);

        $pegawai = Pegawai::findOrFail($request->pegawai_id);

        User::create([
            'name' => $pegawai->nama,
            'username' => $request->username,
            'nip' => $pegawai->nip,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id
        ]);

        return redirect()->route('pegawai.akun.index')
                         ->with('success','Akun pegawai berhasil dibuat');
    }
}
