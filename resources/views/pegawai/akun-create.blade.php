@extends('layouts.app')

@section('title', 'Daftar Akun Pegawai')
@section('navbar-title', 'Daftar Akun Pegawai')

@section('content')
<div class="card">
    <h3>Daftar Akun Pegawai Baru</h3>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <form action="{{ route('pegawai.akun.store') }}" method="POST">
        @csrf

        <!-- Pilih Pegawai -->
        {{-- <div class="form-group">
            <label>Pilih Pegawai</label>
            <select name="pegawai_id" required>
                <option value="">-- Pilih Pegawai --</option>
                @foreach($pegawai as $item)
                    <option value="{{ $item->id }}">{{ $item->nama }} ({{ $item->nip }})</option>
                @endforeach
            </select>
            @error('pegawai_id') <p style="color:red;">{{ $message }}</p> @enderror
        </div> --}}

        <!-- Pilih Role -->
        <div class="form-group">
            <label>Pilih Role</label>
            <select name="role_id" required>
                <option value="">-- Pilih Role --</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                @endforeach
            </select>
            @error('role_id') <p style="color:red;">{{ $message }}</p> @enderror
        </div>

        <!-- Username -->
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
            @error('username') <p style="color:red;">{{ $message }}</p> @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
            @error('password') <p style="color:red;">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn-submit">Daftar Akun</button>
    </form>
</div>
@endsection
