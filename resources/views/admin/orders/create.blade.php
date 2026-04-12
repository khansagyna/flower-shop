@extends('layouts.admin')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin-order.css') }}">

<h1 class="title">Tambah Pesanan</h1>

<form action="{{ route('admin.orders.store') }}" method="POST" class="order-form">
@csrf

<label>Nama Customer</label>
<input type="text" name="customer_name" required>

<label>No HP</label>
<input type="text" name="customer_phone" required>

<label>Total Harga</label>
<input type="number" name="total_price" required>

<label>Status</label>
<select name="status">
    @foreach(\App\Models\Order::statuses() as $key => $label)
        <option value="{{ $key }}">{{ $label }}</option>
    @endforeach
</select>

<button class="btn-save">Simpan Pesanan</button>
</form>
@endsection
