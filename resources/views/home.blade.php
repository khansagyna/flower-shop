@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/home.css') }}">

<!-- NAVBAR -->
<header class="navbar-custom">
    <div class="navbar-container">
        <h1 class="logo">
            Clayara<span class="logo-accent">.</span>
        </h1>

        <nav class="nav-links">
            <a href="{{ url('/') }}" class="active">Home</a>
            <a href="#">Flowers</a>
            <a href="#">Occasions</a>
            <a href="#">Contact</a>

            <!-- LOGIN -->
            <a href="{{ route('login') }}" class="login-btn">Login</a>
        </nav>
    </div>
</header>

<!-- HERO -->
<section class="hero-section">
    <div class="hero-content">
        <h2 class="hero-title">
            Send Love Through
            <span class="hero-highlight">Every Flower</span>
        </h2>

        <p class="hero-desc">
            Explore our exclusive collections made with love, arranged carefully 
            to bring joy, elegance, and warmth to every special moment.
        </p>

        <div class="hero-buttons">
            <a href="#categories" class="btn-primary">Shop Now</a>
            <a href="#" class="btn-outline">Explore</a>
        </div>
    </div>

    <div class="flex-1"></div>
</section>

<!-- CATEGORIES -->
<section class="category-section" id="categories">
    <div class="category-container">
        <h3 class="section-title1">Shop by Category</h3>

        <div class="category-grid">

            <!-- HAND BOUQUET -->
            <a href="{{ route('category.view', 'hand-bouquet') }}" class="category-card">
                <div class="category-img-wrapper">
                    <img src="{{ asset('images/hand-bq.jpg') }}" alt="Hand Bouquet">
                </div>
                <h4 class="category-title">Hand Bouquet</h4>
            </a>

            <!-- GRADUATION -->
            <a href="{{ route('category.view', 'graduation') }}" class="category-card">
                <div class="category-img-wrapper">
                    <img src="{{ asset('images/gradu.jpg') }}" alt="Graduation Bouquet">
                </div>
                <h4 class="category-title">Graduation</h4>
            </a>

            <!-- WEDDING -->
            <a href="{{ route('category.view', 'wedding') }}" class="category-card">
                <div class="category-img-wrapper">
                    <img src="{{ asset('images/wedding.jpg') }}" alt="Wedding Bouquet">
                </div>
                <h4 class="category-title">Wedding</h4>
            </a>

        </div>
    </div>
</section>

<!-- BEST SELLER -->
<section class="best-seller-section">
    <h3 class="section-title">Best Seller Bouquets</h3>

    <div class="best-grid">

        <div class="best-img-wrapper">
            <img src="{{ asset('images/r-pink.jpg') }}" class="best-img">
            <h4 class="best-title">Rose Pink Bouquet</h4>
            <p class="best-price">Rp 150.000</p>
        </div>

        <div class="best-img-wrapper">
            <img src="{{ asset('images/w-lily.jpg') }}" class="best-img">
            <h4 class="best-title">Elegant White Lily</h4>
            <p class="best-price">Rp 180.000</p>
        </div>

        <div class="best-img-wrapper">
            <img src="{{ asset('images/sunshine.jpg') }}" class="best-img">
            <h4 class="best-title">Sunshine Mixed Bloom</h4>
            <p class="best-price">Rp 170.000</p>
        </div>

    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    © 2025 Clayara Flower Shop — crafted with love 🌸
</footer>

@endsection
