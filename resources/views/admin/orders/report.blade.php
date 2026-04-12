<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pesanan Bulanan</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 6px;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 20px;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f3d9dc;
            padding: 8px;
            border: 1px solid #ccc;
        }

        td {
            padding: 8px;
            border: 1px solid #ccc;
        }

        .total {
            margin-top: 20px;
            text-align: right;
            font-size: 14px;
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>
<body>

    <h2>Laporan Pesanan Bulanan</h2>
    <div class="subtitle">
        Bulan {{ \Carbon\Carbon::create()->month($month)->translatedFormat('F') }}
        {{ $year }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Customer</th>
                <th>No HP</th>
                <th>Total</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $o)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $o->customer_name }}</td>
                <td>{{ $o->customer_phone }}</td>
                <td>Rp {{ number_format($o->total_price, 0, ',', '.') }}</td>
                <td>{{ ucfirst($o->status) }}</td>
                <td>{{ $o->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total Pendapatan:
        Rp {{ number_format($total, 0, ',', '.') }}
    </div>

    <div class="footer">
        Laporan ini dibuat otomatis oleh sistem Clayara
    </div>

</body>
</html>
