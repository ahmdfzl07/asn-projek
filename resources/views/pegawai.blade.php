@extends('layouts.app')

@section('title', 'Form Data Pegawai')
@section('navbar-title', 'Form Data Pegawai')

@section('content')
<div class="form-card">
  <form action="{{ route('pegawai.store') }}" method="POST">
    @csrf

    <div class="form-group">
      <label>Nama</label>
      <input type="text" name="nama" placeholder="Masukkan Nama" value="{{ old('nama') }}">
    </div>

    <div class="form-group">
      <label>Jabatan</label>
      <input type="text" name="jabatan" placeholder="Staf Perizinan" value="{{ old('jabatan') }}">
    </div>

    <div class="form-group">
      <label>NIP</label>
      <input type="text" name="nip" placeholder="199312142025022003" value="{{ old('nip') }}">
    </div>

    <div class="form-group">
      <label>Tempat/Tanggal Lahir</label>
      <input type="text" name="ttl" placeholder="Jakarta, 14 Desember 1993" value="{{ old('ttl') }}">
    </div>

    <div class="form-group">
      <label>Pendidikan Terakhir</label>
      <input type="text" name="pendidikan" placeholder="S-1 Ekonomi" value="{{ old('pendidikan') }}">
    </div>

    <div class="form-group">
      <label>Pangkat/Golongan</label>
      <input type="text" name="pangkat" placeholder="Penata Tingkat I / III/d" value="{{ old('pangkat') }}">
    </div>

    <div class="form-group">
      <label>TMT CASN</label>
      <input type="date" name="tmt_casn" value="{{ old('tmt_casn') }}">
    </div>

    <div class="form-group">
      <label>TMT ASN</label>
      <input type="date" name="tmt_asn" value="{{ old('tmt_asn') }}">
    </div>

    <div class="form-group">
      <label>Golongan</label>
      <input type="text" name="golongan" placeholder="III/d" value="{{ old('golongan') }}">
    </div>

    <div class="form-group">
      <label>Gaji Pokok</label>
      <input type="text" name="gaji" placeholder="12.370.000" value="{{ old('gaji') }}">
    </div>

    <div class="form-group">
      <label>Unit Kerja</label>
      <input type="text" name="unit_kerja" placeholder="DPMPTSP" value="{{ old('unit_kerja') }}">
    </div>

    <div class="form-group">
      <label>Instansi Kerja</label>
      <input type="text" name="instansi" placeholder="Pemerintah Kota Tangerang Selatan" value="{{ old('instansi') }}">
    </div>

    <div class="form-group">
      <label>Kedudukan ASN</label>
      <select name="kedudukan">
        <option value="Aktif" {{ old('kedudukan') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
        <option value="Cuti" {{ old('kedudukan') == 'Cuti' ? 'selected' : '' }}>Cuti</option>
        <option value="Pensiun" {{ old('kedudukan') == 'Pensiun' ? 'selected' : '' }}>Pensiun</option>
      </select>
    </div>

    <button type="submit" class="btn-submit">Simpan Data</button>
  </form>

  <p class="note">
    *Catatan: Jika data tidak sesuai, harap hubungi BKD atau Biro Kepegawaian.
  </p>
</div>
@endsection
