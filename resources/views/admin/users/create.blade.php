@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<div class="form-card">
    <h2>Tambah User Baru</h2>
    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name') <span class="note">{{ $message }}</span> @enderror
        </div>
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}" required>
            @error('username') <span class="note">{{ $message }}</span> @enderror
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email') <span class="note">{{ $message }}</span> @enderror
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            @error('password') <span class="note">{{ $message }}</span> @enderror
        </div>
        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>
        <div class="form-group">
            <label for="role_id">Role</label>
            <select id="role_id" name="role_id" required>
                <option value="">Pilih Role</option>
                @foreach($roles as $role)
                <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                @endforeach
            </select>
            @error('role_id') <span class="note">{{ $message }}</span> @enderror
        </div>
        <div class="form-group">
            <label for="nip">NIP</label>
            <input type="text" id="nip" name="nip" value="{{ old('nip') }}">
            @error('nip') <span class="note">{{ $message }}</span> @enderror
        </div>
        <button type="submit" class="btn-submit">Simpan</button>
    </form>
    <a href="{{ route('admin.users.index') }}" style="display: block; text-align: center; margin-top: 10px; color: #2563eb;">Kembali</a>
</div>
@endsection