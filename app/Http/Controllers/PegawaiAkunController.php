<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserPegawai;
use Illuminate\Support\Facades\Hash;

class PegawaiAkunController extends Controller
{
    public function index()
    {
        $pegawai = UserPegawai::all();
        return view('pegawai.akun-index', compact('pegawai'));
    }

    public function create()
    {
        $pegawai = UserPegawai::whereNull('password')->get();
        return view('pegawai.akun-create', compact('pegawai'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pegawai_id' => 'required|exists:pegawai,id',
            'password' => 'required|min:6|confirmed'
        ]);

        $pegawai = UserPegawai::findOrFail($request->pegawai_id);
        $pegawai->update([
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('pegawai.akun.index')
                         ->with('success','Password pegawai berhasil dibuat');
    }

    public function show($id)
    {
        $pegawai = UserPegawai::findOrFail($id);
        return view('pegawai.akun-show', compact('pegawai'));
    }

    public function edit($id)
    {
        $pegawai = UserPegawai::findOrFail($id);
        return view('pegawai.akun-edit', compact('pegawai'));
    }

    public function update(Request $request, $id)
    {
        $pegawai = UserPegawai::findOrFail($id);

        $request->validate([
            'password' => 'required|min:6|confirmed'
        ]);

        $pegawai->update([
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('pegawai.akun.index')
                         ->with('success','Password pegawai berhasil diupdate');
    }

    public function destroy($id)
    {
        $pegawai = UserPegawai::findOrFail($id);
        $pegawai->update(['password' => null]);

        return redirect()->route('pegawai.akun.index')
                         ->with('success','Password pegawai berhasil direset');
    }
}
