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
            <a href="#">Catalog</a>
            <a href="#">Occasions</a>
            <a href="#">Contact</a>

            <!-- LOGIN -->
           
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

<!-- ABOUT CLAYARA -->
<section class="about-section">
    <div class="about-container">

        <div class="about-text">
            <span class="about-eyebrow">About Clayara</span>
            <h3 class="about-title">
                More Than Flowers, <br>
                It’s a Language of Love
            </h3>

            <p class="about-desc">
                Clayara Flower Shop was created with one purpose —  
                to help people express emotions that words often cannot.
                From joyful celebrations to heartfelt moments,  
                every arrangement is crafted with care, balance, and elegance.
            </p>

            <p class="about-desc">
                We believe flowers are not just gifts,  
                but memories wrapped in beauty.
            </p>
        </div>

        <div class="about-image">
            <img src="{{ asset('images/store.jpg') }}" alt="About Clayara">
        </div>

    </div>
</section>


<!-- CATEGORIES (REVAMP) -->
<section class="category-section" id="categories">
    <div class="category-container">

        <span class="category-subtitle">Curated Collections</span>
        <h3 class="section-title1">Shop by Category</h3>

        <div class="category-grid">

            <a href="{{ route('category.show', 'hand-bouquet') }}" class="category-card">
                <img src="{{ asset('images/hand-bq.jpg') }}">
                <div class="category-overlay">
                    <h4>Hand Bouquet</h4>
                    <span>Explore Collection</span>
                </div>
            </a>

            <a href="{{ route('category.show', 'graduation') }}" class="category-card">
                <img src="{{ asset('images/gradu.jpg') }}">
                <div class="category-overlay">
                    <h4>Graduation</h4>
                    <span>Celebrate Success</span>
                </div>
            </a>

            <a href="{{ route('category.show', 'wedding') }}" class="category-card">
                <img src="{{ asset('images/wedding.jpg') }}">
                <div class="category-overlay">
                    <h4>Wedding</h4>
                    <span>Timeless Romance</span>
                </div>
            </a>

        </div>
    </div>
</section>

<!-- BEST SELLER -->
<section class="best-seller-section">

    <div class="best-header">
        <span class="best-eyebrow">Most Loved</span>
        <h3 class="best-section-title">Best Seller Bouquets</h3>
        <p class="best-desc">
            Our most popular flower arrangements, carefully crafted to deliver
            elegance, beauty, and heartfelt emotions.
        </p>
    </div>

    <div class="best-grid">

        <!-- ITEM 1 -->
        <div class="best-card">
            <div class="best-img-wrapper">
                <span class="best-badge">Best Seller</span>
                <img src="{{ asset('images/r-pink.jpg') }}" alt="Rose Pink Bouquet">
            </div>
            <h4 class="best-title">Rose Pink Bouquet</h4>
            <p class="best-price">Rp 150.000</p>
        </div>

        <!-- ITEM 2 -->
        <div class="best-card">
            <div class="best-img-wrapper">
                <span class="best-badge">Best Seller</span>
                <img src="{{ asset('images/w-lily.jpg') }}" alt="Elegant White Lily">
            </div>
            <h4 class="best-title">Elegant White Lily</h4>
            <p class="best-price">Rp 180.000</p>
        </div>

        <!-- ITEM 3 -->
        <div class="best-card">
            <div class="best-img-wrapper">
                <span class="best-badge">Best Seller</span>
                <img src="{{ asset('images/sunshine.jpg') }}" alt="Sunshine Mixed Bloom">
            </div>
            <h4 class="best-title">Sunshine Mixed Bloom</h4>
            <p class="best-price">Rp 170.000</p>
        </div>

    </div>

</section>


<!-- OCCASIONS -->
<section class="occasion-section">
    <div class="occasion-container">
        <h3 class="section-title1">Flowers for Every Occasion</h3>

        <div class="occasion-grid">
            <div class="occasion-card">
                <img src="{{ asset('images/birthday-bq.jpg') }}">
                <h4>Birthday</h4>
                <p>Bright blooms to celebrate joyful moments.</p>
            </div>

            <div class="occasion-card">
                <img src="{{ asset('images/anniv2.jpg') }}">
                <h4>Anniversary</h4>
                <p>Romantic flowers for everlasting love.</p>
            </div>

            <div class="occasion-card">
                <img src="{{ asset('images/gradu-oc.jpg') }}">
                <h4>Graduation</h4>
                <p>Proud arrangements for big achievements.</p>
            </div>

            <div class="occasion-card">
                <img src="{{ asset('images/sympt.jpg') }}">
                <h4>Sympathy</h4>
                <p>Soft flowers to express sincere condolences.</p>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section class="contact-section" id="contact">
    <div class="contact-container">

        <div class="contact-info">
            <h3>Get in Touch</h3>
            <p>
                Clayara Flower Shop brings love and elegance  
                through every floral arrangement.
            </p>

            <span>📍 Bandung, Indonesia</span>
            <span>✉️ support@clayara.com</span>
            <span>📞 +62 896 2612 6111</span>
        </div>

        <form class="contact-form">
            <h4>Send Us a Message</h4>

            <input type="text" placeholder="Your Name">
            <input type="email" placeholder="Your Email">
            <textarea rows="4" placeholder="Your Message"></textarea>

            <button type="submit">Send Message</button>
        </form>

    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    © 2025 Clayara Flower Shop — crafted with love 🌸
</footer>

@endsection
