@extends('layouts.app')

@section('title', 'Data Pegawai')
@section('navbar-title', 'Data Pegawai')

@section('content')
<div class="card">
    <h3>Daftar Pegawai</h3>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <form action="{{ route('pegawai.index') }}" method="GET" style="flex:1; margin-right:10px;">
            <input type="text" name="search" placeholder="Cari Nama, NIP, atau Jabatan..."
                   value="{{ request('search') }}" style="width:20%; padding:8px; border-radius:6px; border:1px solid #d1d5db;">
        </form>

        <a href="{{ route('pegawai.create') }}"
           class="btn-submit"
           style="width: auto; padding: 8px 16px;">
            + Tambah Pegawai
        </a>
    </div>

    <table style="width:100%; margin-top:15px; border-collapse: collapse;">
        <thead>
            <tr style="background:#f3f4f6; text-align:left;">
                <th style="padding:8px; border:1px solid #ddd;">No</th>
                <th style="padding:8px; border:1px solid #ddd;">Nama</th>
                <th style="padding:8px; border:1px solid #ddd;">NIP</th>
                <th style="padding:8px; border:1px solid #ddd;">Jabatan</th>
                <th style="padding:8px; border:1px solid #ddd; text-align:center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pegawai as $p)
            <tr>
                <td style="padding:8px; border:1px solid #ddd;">{{ $loop->iteration }}</td>
                <td style="padding:8px; border:1px solid #ddd;">{{ $p->nama }}</td>
                <td style="padding:8px; border:1px solid #ddd;">{{ $p->nip }}</td>
                <td style="padding:8px; border:1px solid #ddd;">{{ $p->jabatan }}</td>
                <td style="text-align:center; padding:8px; border:1px solid #ddd;">
                    <a href="{{ route('pegawai.edit', $p->id) }}"
                       style="background:#2563eb;color:white;padding:6px 10px;border-radius:6px;text-decoration:none;margin-right:5px;">
                        <i class="fas fa-pen"></i>
                    </a>

                    <form action="{{ route('pegawai.destroy', $p->id) }}"
                          method="POST"
                          style="display:inline;"
                          onsubmit="return confirm('Hapus data pegawai ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                style="background:#dc2626;color:white;border:none;padding:6px 10px;border-radius:6px;cursor:pointer;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; padding:8px;">Data tidak ditemukan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
