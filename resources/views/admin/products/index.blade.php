@extends('layouts.admin')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin-product.css') }}">

<h1 class="title">Daftar Produk</h1>

<button class="add-btn" onclick="openAddModal()">+ Tambah Produk</button>

<div class="product-grid">

    @forelse($products as $p)
    <div class="product-card">
        
        <img src="{{ asset('product-images/' . $p->image) }}" class="product-img">

        <h3 class="product-name">{{ $p->name }}</h3>

        <p class="product-category">{{ $p->category->name }}</p>

        <p class="product-price">Rp {{ number_format($p->price, 0, ',', '.') }}</p>

        <div class="card-actions">
            <button class="edit-btn" onclick="openEditModal({{ $p->id }})">Edit</button>

            <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="delete-btn" onclick="return confirm('Hapus produk ini?')">Hapus</button>
            </form>
        </div>
    </div>

    {{-- MODAL EDIT --}}
    <div class="modal" id="modal-edit-{{ $p->id }}">
        <div class="modal-content">
            <h2>Edit Produk</h2>

            <form action="{{ route('admin.products.update', $p->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <input type="text" name="name" value="{{ $p->name }}" class="input-box">

                <select name="category_id" class="input-box">
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ $p->category_id == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>

                <input type="number" name="price" value="{{ $p->price }}" class="input-box">

                <input type="file" name="image" class="input-box">

                <div class="modal-actions">
                    <button type="button" class="cancel-btn" onclick="closeEditModal({{ $p->id }})">Batal</button>
                    <button class="add-btn">Update</button>
                </div>

            </form>
        </div>
    </div>
    @empty

    <p class="empty-row">Tidak ada produk.</p>

    @endforelse

</div>

{{-- MODAL ADD --}}
<div class="modal" id="modal-add">
    <div class="modal-content">
        <h2>Tambah Produk</h2>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="text" name="name" placeholder="Nama Produk" class="input-box">

            <select name="category_id" class="input-box">
                @foreach($categories as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>

            <input type="number" name="price" placeholder="Harga" class="input-box">

            <input type="file" name="image" class="input-box">

            <div class="modal-actions">
                <button type="button" class="cancel-btn" onclick="closeAddModal()">Batal</button>
                <button class="add-btn">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddModal() {
    document.getElementById('modal-add').style.display = 'flex';
}
function closeAddModal() {
    document.getElementById('modal-add').style.display = 'none';
}

function openEditModal(id) {
    document.getElementById('modal-edit-' + id).style.display = 'flex';
}
function closeEditModal(id) {
    document.getElementById('modal-edit-' + id).style.display = 'none';
}
</script>

@endsection
