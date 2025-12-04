@extends('layouts.app')

@section('title', 'Edit Pegawai')
@section('navbar-title', 'Edit Pegawai')

@section('content')
<div class="form-card">
  <h3>Edit Data Pegawai</h3>

  <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
      <label>Nama</label>
      <input type="text" name="nama" placeholder="Masukkan Nama" value="{{ old('nama', $pegawai->nama) }}" required>
    </div>

    <div class="form-group">
      <label>Jabatan</label>
      <input type="text" name="jabatan" placeholder="Staf Perizinan" value="{{ old('jabatan', $pegawai->jabatan) }}" required>
    </div>

    <div class="form-group">
      <label>NIP</label>
      <input type="text" name="nip" placeholder="199312142025022003" value="{{ old('nip', $pegawai->nip) }}" required>
    </div>

    <div class="form-group">
      <label>Tempat/Tanggal Lahir</label>
      <input type="text" name="ttl" placeholder="Jakarta, 14 Desember 1993" value="{{ old('ttl', $pegawai->ttl) }}" required>
    </div>

    <div class="form-group">
      <label>Pendidikan Terakhir</label>
      <input type="text" name="pendidikan" placeholder="S-1 Ekonomi" value="{{ old('pendidikan', $pegawai->pendidikan) }}" required>
    </div>

    <div class="form-group">
      <label>Pangkat/Golongan</label>
      <input type="text" name="pangkat" placeholder="Penata Tingkat I / III/d" value="{{ old('pangkat', $pegawai->pangkat) }}" required>
    </div>

    <div class="form-group">
      <label>TMT CASN</label>
      <input type="date" name="tmt_casn" value="{{ old('tmt_casn', $pegawai->tmt_casn) }}">
    </div>

    <div class="form-group">
      <label>TMT ASN</label>
      <input type="date" name="tmt_asn" value="{{ old('tmt_asn', $pegawai->tmt_asn) }}">
    </div>

    <div class="form-group">
      <label>Golongan</label>
      <input type="text" name="golongan" placeholder="III/d" value="{{ old('golongan', $pegawai->golongan) }}" required>
    </div>

    <div class="form-group">
      <label>Gaji Pokok</label>
      <input type="text" name="gaji" placeholder="12.370.000" value="{{ old('gaji', $pegawai->gaji) }}" required>
    </div>

    <div class="form-group">
      <label>Unit Kerja</label>
      <input type="text" name="unit_kerja" placeholder="DPMPTSP" value="{{ old('unit_kerja', $pegawai->unit_kerja) }}" required>
    </div>

    <div class="form-group">
      <label>Instansi Kerja</label>
      <input type="text" name="instansi" placeholder="Pemerintah Kota Tangerang Selatan" value="{{ old('instansi', $pegawai->instansi) }}" required>
    </div>

    <div class="form-group">
      <label>Kedudukan ASN</label>
      <select name="kedudukan" required>
        <option value="Aktif" {{ old('kedudukan', $pegawai->kedudukan) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
        <option value="Cuti" {{ old('kedudukan', $pegawai->kedudukan) == 'Cuti' ? 'selected' : '' }}>Cuti</option>
        <option value="Pensiun" {{ old('kedudukan', $pegawai->kedudukan) == 'Pensiun' ? 'selected' : '' }}>Pensiun</option>
      </select>
    </div>

   <div style="margin-top:10px; display:flex; gap:10px;">
    <button type="submit" class="btn-submit">Update Data</button>
    <a href="{{ route('pegawai.index') }}" class="btn-submit" style="background:#6b7280;">Batal</a>
</div>
  </form>

  <p class="note">
    *Catatan: Jika data tidak sesuai, harap hubungi BKD atau Biro Kepegawaian.
  </p>
</div>
@endsection
