@extends('layouts.app')

@section('title', 'Kelola User')

@section('content')
<div class="card" style="padding: 20px;">

    {{-- Header --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0;">Kelola User</h2>

        <a href="{{ route('admin.users.create') }}"
           class="btn-submit"
           style="width: auto; padding: 8px 16px;">
            <i class="fas fa-plus"></i> Tambah User Baru
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <p style="color: green; margin-bottom: 15px;">
            {{ session('success') }}
        </p>
    @endif

    {{-- Table --}}
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f3f4f6;">
                <th style="padding: 10px; border: 1px solid #d1d5db;">Nama</th>
                <th style="padding: 10px; border: 1px solid #d1d5db;">Username</th>
                <th style="padding: 10px; border: 1px solid #d1d5db;">Email</th>
                <th style="padding: 10px; border: 1px solid #d1d5db;">Role</th>
                <th style="padding: 10px; border: 1px solid #d1d5db;">NIP</th>
                <th style="padding: 10px; border: 1px solid #d1d5db; text-align:center;">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($users as $user)
            <tr>
                <td style="padding: 10px; border: 1px solid #d1d5db;">
                    {{ $user->name }}
                </td>
                <td style="padding: 10px; border: 1px solid #d1d5db;">
                    {{ $user->username }}
                </td>
                <td style="padding: 10px; border: 1px solid #d1d5db;">
                    {{ $user->email }}
                </td>
                <td style="padding: 10px; border: 1px solid #d1d5db;">
                    {{ $user->userRole ? $user->userRole->name : 'N/A' }}
                </td>
                <td style="padding: 10px; border: 1px solid #d1d5db;">
                    {{ $user->nip }}
                </td>

                {{-- ICON ACTION --}}
                <td style="padding: 10px; border: 1px solid #d1d5db; text-align:center;">

                    {{-- Lihat --}}
                    <a href="{{ route('admin.users.show', $user->id) }}"
                       title="Lihat"
                       style="color:#2563eb; margin-right:10px;">
                        <i class="fas fa-eye"></i>
                    </a>

                    {{-- Edit --}}
                    <a href="{{ route('admin.users.edit', $user->id) }}"
                       title="Edit"
                       style="color:#16a34a; margin-right:10px;">
                        <i class="fas fa-pen-to-square"></i>
                    </a>

                    {{-- Hapus --}}
                    <form action="{{ route('admin.users.destroy', $user->id) }}"
                          method="POST"
                          style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                title="Hapus"
                                style="color:#dc2626; border:none; background:none; cursor:pointer;"
                                onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>

                </td>
            </tr>
            @endforeach

            @if($users->isEmpty())
            <tr>
                <td colspan="6"
                    style="padding:15px; text-align:center; border:1px solid #d1d5db;">
                    Data user belum tersedia.
                </td>
            </tr>
            @endif
        </tbody>
    </table>

</div>
@endsection
