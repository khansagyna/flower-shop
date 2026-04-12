@extends('layouts.admin')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin-orders.css') }}">

<div class="orders-page">

    <div class="page-header">
        <h1>Data Pesanan</h1>

        <div class="header-action">
            <a href="{{ route('admin.orders.create') }}" class="btn-primary">
                + Tambah Pesanan
            </a>

            <a href="{{ route('admin.orders.report') }}" class="btn-secondary">
                Export PDF
            </a>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- TABLE --}}
    <div class="table-wrapper">
        <table class="order-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>No HP</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->customer_phone }}</td>
                        <td>
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </td>

                        {{-- STATUS --}}
                        <td>
                            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <select name="status" class="status-select {{ $order->status }}" onchange="this.form.submit()">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="process" {{ $order->status == 'process' ? 'selected' : '' }}>Diproses</option>
                                    <option value="done" {{ $order->status == 'done' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </form>
                        </td>

                        <td>
                            {{ $order->created_at->format('d M Y') }}
                        </td>

                        <td class="action">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn-detail">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            Belum ada data pesanan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
