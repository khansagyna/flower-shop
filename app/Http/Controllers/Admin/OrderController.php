<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    /**
     * Tampilkan semua pesanan
     */
    public function index()
    {
        $orders = Order::latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Form tambah pesanan (admin input)
     */
    public function create()
    {
        return view('admin.orders.create');
    }

    /**
     * Simpan pesanan baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name'  => 'required|string|max:100',
            'customer_phone' => 'required|string|max:20',
            'total_price'    => 'required|numeric|min:0',
        ]);

        Order::create([
            'customer_name'  => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'total_price'    => $request->total_price,
            'status'         => Order::STATUS_PENDING,
        ]);

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Pesanan berhasil ditambahkan');
    }

    /**
     * Detail pesanan
     */
    public function show(Order $order)
    {
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update status pesanan
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,process,done',
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status pesanan diperbarui');
    }

    /**
     * Export laporan bulanan ke PDF
     */
    public function reportPdf(Request $request)
    {
        $month = $request->get('month', Carbon::now()->month);
        $year  = $request->get('year', Carbon::now()->year);

        $orders = Order::whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->orderBy('created_at', 'asc')
            ->get();

        $total = $orders->sum('total_price');

        $pdf = Pdf::loadView('admin.orders.report', [
            'orders' => $orders,
            'month'  => $month,
            'year'   => $year,
            'total'  => $total,
        ])->setPaper('a4', 'portrait');

        return $pdf->download("laporan-order-{$month}-{$year}.pdf");
    }
}
