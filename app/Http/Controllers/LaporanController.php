<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrderItem;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function penjualan(Request $request)
    {
        // default tanggal
        $start = $request->start_date
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::now()->startOfMonth();

        $end = $request->end_date
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::now()->endOfDay();

        // QUERY LAPORAN
        $laporan = OrderItem::selectRaw('
                flowers.name as flower_name,
                SUM(order_items.quantity) as total_qty,
                SUM(order_items.quantity * order_items.price) as total_omzet
            ')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('flowers', 'flowers.id', '=', 'order_items.flower_id')
            ->whereIn('orders.status', ['lunas', 'selesai'])
            ->whereBetween('orders.order_date', [$start, $end])
            ->groupBy('flowers.name')
            ->orderByDesc('total_qty')
            ->get();

        $totalOmzet = $laporan->sum('total_omzet');
        $totalItem  = $laporan->sum('total_qty');

        return view('backend.v_laporan.penjualan', [
            'judul'       => 'Laporan Penjualan',
            'laporan'     => $laporan,
            'totalOmzet'  => $totalOmzet,
            'totalItem'   => $totalItem,
            'start'       => $start->toDateString(),
            'end'         => $end->toDateString(),
        ]);
    }
}
