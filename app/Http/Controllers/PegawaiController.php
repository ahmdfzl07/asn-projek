<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;

class PegawaiController extends Controller
{
    public function index(Request $request)
{
    $query = Pegawai::query();

    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where('nama', 'like', "%{$search}%")
              ->orWhere('nip', 'like', "%{$search}%")
              ->orWhere('jabatan', 'like', "%{$search}%");
    }

    $pegawai = $query->get();

    return view('pegawai.index', compact('pegawai'));
}

    public function create()
    {
        return view('pegawai');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'=>'required',
            'jabatan'=>'required',
            'nip'=>'required|unique:pegawai,nip',
            'ttl'=>'required',
            'pendidikan'=>'required',
            'pangkat'=>'required',
            'tmt_casn'=>'nullable|date',
            'tmt_asn'=>'nullable|date',
            'golongan'=>'required',
            'gaji'=>'required',
            'unit_kerja'=>'required',
            'instansi'=>'required',
            'kedudukan'=>'required',
        ]);

        Pegawai::create($request->all());

        return redirect()->route('pegawai.index')
            ->with('success','Data pegawai berhasil disimpan');
    }

    public function edit($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        return view('pegawai.edit', compact('pegawai'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'=>'required',
            'jabatan'=>'required',
            'nip'=>'required|unique:pegawai,nip,'.$id,
            'ttl'=>'required',
            'pendidikan'=>'required',
            'pangkat'=>'required',
            'tmt_casn'=>'nullable|date',
            'tmt_asn'=>'nullable|date',
            'golongan'=>'required',
            'gaji'=>'required',
            'unit_kerja'=>'required',
            'instansi'=>'required',
            'kedudukan'=>'required',
        ]);

        $pegawai = Pegawai::findOrFail($id);
        $pegawai->update($request->all());

        return redirect()->route('pegawai.index')
            ->with('success','Data pegawai berhasil diperbarui');
    }

    public function destroy($id)
    {
        Pegawai::findOrFail($id)->delete();

        return redirect()->route('pegawai.index')
            ->with('success','Data pegawai berhasil dihapus');
    }
}
