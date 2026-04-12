@extends('layouts.admin')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">

<h1 class="title">Dashboard Admin</h1>

<div class="welcome-box">
    <h2>Selamat Datang, Admin!</h2>
    <p>Ringkasan aktivitas toko Clayara</p>
</div>

<!-- INFO BOX -->
<div class="grid-box">
    <div class="box">
        <h3>Total User</h3>
        <p>{{ $totalUsers }}</p>
    </div>

    <div class="box">
        <h3>Total Produk</h3>
        <p>{{ $totalProducts }}</p>
    </div>

    <div class="box">
        <h3>Total Pesanan</h3>
        <p>{{ $totalOrders }}</p>
    </div>

    <div class="box highlight">
        <h3>Pendapatan</h3>
        <p>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
    </div>
</div>

<!-- CHART -->
<div class="chart-box">
    <h3>Pendapatan Bulanan</h3>
    <canvas id="orderChart"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('orderChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode(
            $monthlyRevenue->keys()->map(function($m){
                return \Carbon\Carbon::create()->month($m)->translatedFormat('F');
            })
        ) !!},
        datasets: [{
            label: 'Pendapatan',
            data: {!! json_encode($monthlyRevenue->values()) !!},
            borderWidth: 3,
            tension: 0.4,
            fill: true,
            backgroundColor: 'rgba(198,60,120,0.15)',
            borderColor: '#c63c78',
            pointRadius: 4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: true
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
@endsection
