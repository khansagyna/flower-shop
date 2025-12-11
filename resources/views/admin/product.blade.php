@extends('layouts.app')

@section('content')
<div class="admin-container">

    <main class="content">
        <h1 class="title">Tambah Produk Baru</h1>

        <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data" class="form-box">
            @csrf

            <label>Nama Produk</label>
            <input type="text" name="name" required>

            <label>Harga</label>
            <input type="number" name="price" required>

            <label>Deskripsi</label>
            <textarea name="description"></textarea>

            <label>Foto Produk</label>
            <input type="file" name="image">

            <button class="save-btn">Simpan</button>
        </form>
    </main>

</div>
@endsection
