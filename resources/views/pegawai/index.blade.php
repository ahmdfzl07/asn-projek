@extends('layouts.app')

@section('title', 'Data Pegawai')
@section('navbar-title', 'Data Pegawai')

@section('content')
<div class="card">
    <h3>Daftar Pegawai</h3>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <a href="{{ route('pegawai.create') }}" class="btn-submit">Tambah Pegawai</a>

    <table style="width:100%; margin-top:15px; border-collapse: collapse;">
        <thead>
            <tr style="background:#f3f4f6; text-align:left;">
                <th style="padding:8px; border:1px solid #ddd;">No</th>
                <th style="padding:8px; border:1px solid #ddd;">Nama</th>
                <th style="padding:8px; border:1px solid #ddd;">NIP</th>
                <th style="padding:8px; border:1px solid #ddd;">Jabatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pegawai as $p)
            <tr>
                <td style="padding:8px; border:1px solid #ddd;">{{ $loop->iteration }}</td>
                <td style="padding:8px; border:1px solid #ddd;">{{ $p->nama }}</td>
                <td style="padding:8px; border:1px solid #ddd;">{{ $p->nip }}</td>
                <td style="padding:8px; border:1px solid #ddd;">{{ $p->jabatan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
