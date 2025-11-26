@extends('layouts.app')

@section('title', 'Daftar Akun Pegawai')
@section('navbar-title', 'Daftar Akun Pegawai')

@section('content')
<div class="card">
    <h3>Daftar Akun Pegawai</h3>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <a href="{{ route('pegawai.akun.create') }}" class="btn-submit" style="margin-bottom:15px;">Tambah Akun Baru</a>

    <table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse:collapse;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Pegawai</th>
                <th>Username</th>
                <th>NIP</th>
                <th>Role</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->username }}</td>
                <td>{{ $user->nip }}</td>
                <td>{{ $user->role->name ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
