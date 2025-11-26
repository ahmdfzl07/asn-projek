<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::all();
       return view('pegawai', compact('pegawai'));
    }

   public function createAkun()
{
    $pegawai = Pegawai::all(); 
    return view('pegawai.akun-create', compact('pegawai'));
}

public function storeAkun(Request $request)
{
    $request->validate([
        'pegawai_id' => 'required|exists:pegawai,id',
        'username' => 'required|unique:users,username',
        'password' => 'required|min:6',
    ]);

    $pegawai = Pegawai::find($request->pegawai_id);

    User::create([
        'name' => $pegawai->nama,
        'username' => $request->username,
        'nip' => $pegawai->nip,
        'password' => Hash::make($request->password),
        'role' => 'pegawai',
    ]);

    return redirect()->route('pegawai.index')->with('success','Akun pegawai berhasil dibuat');
}

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'nip' => 'required|unique:pegawai,nip',
            'ttl' => 'required',
            'pendidikan' => 'required',
            'pangkat' => 'required',
            'tmt_casn' => 'nullable|date',
            'tmt_asn' => 'nullable|date',
            'golongan' => 'required',
            'gaji' => 'required',
            'unit_kerja' => 'required',
            'instansi' => 'required',
            'kedudukan' => 'required',
        ]);

        Pegawai::create($request->all());

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil disimpan.');
    }

    public function login(Request $request)
{
    $credentials = $request->validate([
        'nip' => 'required|string',
        'password' => 'required|string'
    ]);

    if(Auth::attempt($credentials)){ 
        $request->session()->regenerate();
        return redirect()->intended('/pegawai/dashboard');
    }

    return back()->withErrors(['nip'=>'NIP atau password salah']);
}
}
