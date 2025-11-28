@extends('layouts.app')

@section('title', 'Ubah Password Pegawai')

@section('content')
<div class="form-card">
    <h3>Ubah Password Pegawai: {{ $pegawai->nama }}</h3>
    <form action="{{ route('pegawai.akun.update', $pegawai->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="password">Password Baru</label>
            <input type="password" id="password" name="password" required>
            @error('password') <span class="note">{{ $message }}</span> @enderror
        </div>
        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>
        <button type="submit" class="btn-submit">Update Password</button>
    </form>
    <a href="{{ route('pegawai.akun.index') }}" style="display: block; text-align: center; margin-top: 10px;">Kembali</a>
</div>
@endsection