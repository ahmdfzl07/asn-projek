@extends('layouts.app')

@section('title', 'Daftar Akun Pegawai')
@section('navbar-title', 'Daftar Akun Pegawai')

@section('content')
<div class="card">
    <h3>Daftar Akun Pegawai</h3>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    {{-- <a href="{{ route('pegawai.akun.create') }}" class="btn-submit" style="margin-bottom:15px;">Tambah Akun Baru</a> --}}

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0;">Kelola User</h2>

        <a href="{{ route('pegawai.akun.create') }}"
           class="btn-submit"
           style="width: auto; padding: 8px 16px;">
            + Tambah User Baru
        </a>
    </div>

    <table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse:collapse;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Pegawai</th>
                <th>NIP</th>
                <th>Status Akun</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pegawai as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->nip }}</td>
                <td>{{ $p->password ? 'Aktif' : 'Belum Aktif' }}</td>
                <td>
                    <a href="{{ route('pegawai.akun.show', $p->id) }}">Lihat</a> |
                    @if($p->password)
                    <a href="{{ route('pegawai.akun.edit', $p->id) }}">Ubah Password</a> |
                    <form action="{{ route('pegawai.akun.destroy', $p->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Reset password pegawai ini?')">Reset Password</button>
                    </form>
                    @else
                    <a href="{{ route('pegawai.akun.create') }}">Buat Password</a>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
