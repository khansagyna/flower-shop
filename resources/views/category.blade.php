@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/category.css') }}">

<section class="category-page">

    <h1 class="category-title">{{ $category->name }}</h1>

    <div class="category-product-grid">
        @forelse($products as $p)
            <div class="product-card">
                <img src="{{ asset('products/' . $p->image) }}" class="product-img">
                <h4 class="product-title">{{ $p->name }}</h4>
                <p class="product-price">Rp {{ number_format($p->price, 0, ',', '.') }}</p>
            </div>
        @empty
            <p class="empty-text">Belum ada produk untuk kategori ini.</p>
        @endforelse
    </div>

</section>

@endsection
