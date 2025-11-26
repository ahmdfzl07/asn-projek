@extends('layouts.app')

@section('title', 'Dashboard Pegawai')
@section('navbar-title', 'Dashboard Pegawai')

@section('content')
<div class="card">
    <h3>Selamat Datang, {{ Auth::guard('pegawai')->user()->nama }}</h3>
    <p>Ini adalah halaman dashboard pegawai.</p>
</div>
@endsection
