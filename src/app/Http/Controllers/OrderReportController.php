<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderReportController extends Controller
{
    public function export()
    {
        $month = (int) request('month');
        $year = (int) request('year');

        $query = Order::with([
            'user',
            'cat',
        ]);

        if ($month > 0) {
            $query->whereMonth('created_at', $month);
        }

        if ($year > 0) {
            $query->whereYear('created_at', $year);
        }

        $orders = $query->latest()->get();

        $totalOrders = $orders->count();
        $pending = $orders->where('status', 'pending')->count();
        $completed = $orders->where('status', 'completed')->count();
        $cancelled = $orders->where('status', 'cancelled')->count();
        $totalRevenue = $orders->sum('total_amount');

        $pdf = Pdf::loadView('pdf.orders', [
            'orders' => $orders,
            'month' => $month,
            'year' => $year,
            'totalOrders' => $totalOrders,
            'pending' => $pending,
            'completed' => $completed,
            'cancelled' => $cancelled,
            'totalRevenue' => $totalRevenue,
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download("laporan-pesanan-{$month}-{$year}.pdf");
    }
}