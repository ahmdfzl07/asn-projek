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
        <div class="form-group">
            <label>Pilih Pegawai</label>
            <select name="pegawai_id" required>
                <option value="">-- Pilih Pegawai --</option>
                @foreach($pegawai as $item)
                    <option value="{{ $item->id }}">{{ $item->nama }} ({{ $item->nip }})</option>
                @endforeach
            </select>
            @error('pegawai_id') <p style="color:red;">{{ $message }}</p> @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
            @error('password') <p style="color:red;">{{ $message }}</p> @enderror
        </div>

        <!-- Konfirmasi Password -->
        <div class="form-group">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required>
        </div>

        <button type="submit" class="btn-submit">Buat Password</button>
    </form>
</div>
@endsection
