@extends('layouts.app')

@section('title', 'Kelola User')

@section('content')
<div class="card">
    <h2>Kelola User</h2>
    <a href="{{ route('admin.users.create') }}" class="btn-submit" style="width: auto; margin-bottom: 20px;">Tambah User Baru</a>
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f3f4f6;">
                <th style="padding: 10px; border: 1px solid #d1d5db;">Nama</th>
                <th style="padding: 10px; border: 1px solid #d1d5db;">Username</th>
                <th style="padding: 10px; border: 1px solid #d1d5db;">Email</th>
                <th style="padding: 10px; border: 1px solid #d1d5db;">Role</th>
                <th style="padding: 10px; border: 1px solid #d1d5db;">NIP</th>
                <th style="padding: 10px; border: 1px solid #d1d5db;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td style="padding: 10px; border: 1px solid #d1d5db;">{{ $user->name }}</td>
                <td style="padding: 10px; border: 1px solid #d1d5db;">{{ $user->username }}</td>
                <td style="padding: 10px; border: 1px solid #d1d5db;">{{ $user->email }}</td>
                <td style="padding: 10px; border: 1px solid #d1d5db;">{{ $user->userRole ? $user->userRole->name : 'N/A' }}</td>
                <td style="padding: 10px; border: 1px solid #d1d5db;">{{ $user->nip }}</td>
                <td style="padding: 10px; border: 1px solid #d1d5db;">
                    <a href="{{ route('admin.users.show', $user->id) }}" style="color: #2563eb; margin-right: 10px;">Lihat</a>
                    <a href="{{ route('admin.users.edit', $user->id) }}" style="color: #2563eb; margin-right: 10px;">Edit</a>
                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="color: red; border: none; background: none; cursor: pointer;" onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection