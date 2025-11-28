@extends('layouts.app')

@section('title', 'Detail Pegawai')

@section('content')
<div class="card">
    <h3>Detail Pegawai</h3>
    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="padding: 8px; border: 1px solid #d1d5db; font-weight: bold;">ID</td>
            <td style="padding: 8px; border: 1px solid #d1d5db;">{{ $pegawai->id }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #d1d5db; font-weight: bold;">Nama</td>
            <td style="padding: 8px; border: 1px solid #d1d5db;">{{ $pegawai->nama }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #d1d5db; font-weight: bold;">NIP</td>
            <td style="padding: 8px; border: 1px solid #d1d5db;">{{ $pegawai->nip }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #d1d5db; font-weight: bold;">Jabatan</td>
            <td style="padding: 8px; border: 1px solid #d1d5db;">{{ $pegawai->jabatan }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #d1d5db; font-weight: bold;">TTL</td>
            <td style="padding: 8px; border: 1px solid #d1d5db;">{{ $pegawai->ttl }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #d1d5db; font-weight: bold;">Pendidikan</td>
            <td style="padding: 8px; border: 1px solid #d1d5db;">{{ $pegawai->pendidikan }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #d1d5db; font-weight: bold;">Pangkat</td>
            <td style="padding: 8px; border: 1px solid #d1d5db;">{{ $pegawai->pangkat }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #d1d5db; font-weight: bold;">TMT CASN</td>
            <td style="padding: 8px; border: 1px solid #d1d5db;">{{ $pegawai->tmt_casn ? $pegawai->tmt_casn->format('d-m-Y') : '-' }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #d1d5db; font-weight: bold;">TMT ASN</td>
            <td style="padding: 8px; border: 1px solid #d1d5db;">{{ $pegawai->tmt_asn ? $pegawai->tmt_asn->format('d-m-Y') : '-' }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #d1d5db; font-weight: bold;">Golongan</td>
            <td style="padding: 8px; border: 1px solid #d1d5db;">{{ $pegawai->golongan }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #d1d5db; font-weight: bold;">Gaji</td>
            <td style="padding: 8px; border: 1px solid #d1d5db;">{{ $pegawai->gaji }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #d1d5db; font-weight: bold;">Unit Kerja</td>
            <td style="padding: 8px; border: 1px solid #d1d5db;">{{ $pegawai->unit_kerja }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #d1d5db; font-weight: bold;">Instansi</td>
            <td style="padding: 8px; border: 1px solid #d1d5db;">{{ $pegawai->instansi }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #d1d5db; font-weight: bold;">Kedudukan</td>
            <td style="padding: 8px; border: 1px solid #d1d5db;">{{ $pegawai->kedudukan }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border: 1px solid #d1d5db; font-weight: bold;">Status Akun</td>
            <td style="padding: 8px; border: 1px solid #d1d5db;">{{ $pegawai->password ? 'Aktif' : 'Belum Aktif' }}</td>
        </tr>
    </table>
    <br>
    @if($pegawai->password)
    <a href="{{ route('pegawai.akun.edit', $pegawai->id) }}" style="color: #2563eb;">Ubah Password</a> |
    @endif
    <a href="{{ route('pegawai.akun.index') }}" style="color: #2563eb;">Kembali</a>
</div>
@endsection