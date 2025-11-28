@extends('layouts.app')

@section('title', 'Dashboard ASN')
@section('navbar-title', 'Dashboard ASN')

@section('content')

{{-- RINGKASAN --}}
<div class="card" style="margin-bottom: 20px;">
    <h3>Total Pegawai</h3>
    <h1 style="font-size:36px;color:#2563eb;margin:0;">
        {{ $totalPegawai }}
    </h1>
    <p>Jumlah keseluruhan pegawai terdaftar</p>
</div>

{{-- CHART --}}
<div class="card">
    <h3>Grafik Jumlah Pegawai</h3>
    <canvas id="pegawaiChart" height="120"></canvas>
</div>

{{-- CHART JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('pegawaiChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Pegawai Terdaftar'],
            datasets: [{
                label: 'Jumlah Pegawai',
                data: [{{ $totalPegawai }}],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>

@endsection
