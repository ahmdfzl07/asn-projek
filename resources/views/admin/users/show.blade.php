@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="card">
    <h2>Detail User</h2>
    <p><strong>Nama:</strong> {{ $user->name }}</p>
    <p><strong>Username:</strong> {{ $user->username }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>
    <p><strong>Role:</strong> {{ $user->userRole ? $user->userRole->name : 'N/A' }}</p>
    <p><strong>NIP:</strong> {{ $user->nip ?: 'N/A' }}</p>
    <p><strong>Dibuat pada:</strong> {{ $user->created_at->format('d-m-Y H:i') }}</p>
    <p><strong>Diupdate pada:</strong> {{ $user->updated_at->format('d-m-Y H:i') }}</p>
    <a href="{{ route('admin.users.edit', $user->id) }}" style="color: #2563eb; margin-right: 10px;">Edit</a>
    <a href="{{ route('admin.users.index') }}" style="color: #2563eb;">Kembali ke Daftar</a>
</div>
@endsection