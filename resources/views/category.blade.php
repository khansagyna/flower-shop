@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/category.css') }}">
<link rel="stylesheet" href="{{ asset('css/home.css') }}">

<!-- NAVBAR -->
<header class="navbar-custom">
    <div class="navbar-container">
        <h1 class="logo">
            Clayara<span class="logo-accent">.</span>
        </h1>

        <nav class="nav-links">
            <a href="{{ url('/') }}" class="active">Home</a>
            <a href="#">Catalog</a>
            <a href="#">Occasions</a>
            <a href="#">Contact</a>

            <!-- LOGIN -->
            
        </nav>
    </div>
</header>
<section class="category-bg">
    <div class="category-page">

        <span class="category-eyebrow">Collection</span>
        <h1 class="category-title">{{ $category->name }}</h1>

        <div class="category-product-grid">
            @forelse($products as $p)
                <div class="product-card">

                    <div class="product-img-wrapper">
                        <img src="{{ asset('product-images/' . $p->image) }}" class="product-img">

                    </div>

                    <h4 class="product-title">{{ $p->name }}</h4>
                    <p class="product-price">
                        Rp {{ number_format($p->price, 0, ',', '.') }}
                    </p>

                </div>
            @empty
                <p class="empty-text">Belum ada produk untuk kategori ini.</p>
            @endforelse
        </div>

    </div>
</section>

@endsection
