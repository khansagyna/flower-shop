@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">

<div class="admin-container">

    <aside class="sidebar">
        <h2 class="logo">Admin Panel</h2>

        <ul class="menu">
            <li><a href="{{ route('admin.dashboard') }}" class="active">Dashboard</a></li>
            <li><a href="{{ route('admin.products') }}">Produk</a></li>
            <li><a href="#">Pesanan</a></li>
            <li><a href="#">Laporan</a></li>
        </ul>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="logout-btn">Logout</button>
        </form>
    </aside>

    <main class="content">
        <h1 class="title">Dashboard Admin</h1>

        <div class="welcome-box">
            <h2>Selamat Datang, Admin!</h2>
        </div>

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

            <div class="box">
                <h3>Pendapatan</h3>
                <p>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
        </div>
    </main>

</div>
@endsection
