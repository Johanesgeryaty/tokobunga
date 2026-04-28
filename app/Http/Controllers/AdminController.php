<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Flower;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        // ===================== RINGKASAN =====================
        $totalKaryawan = User::where('role', '0')->count();
        $totalBunga = Flower::count();
        $totalPesanan = Order::count();
        $totalOmset = Order::whereIn('status', ['lunas', 'selesai'])->sum('total_price');

        // ===================== STATUS PESANAN =====================
        $statusPesanan = Order::select('status', DB::raw('COUNT(*) as total'))->groupBy('status')->pluck('total', 'status');

        // ===================== PESANAN TERBARU =====================
        $pesananTerbaru = Order::with('user')->orderByDesc('order_date')->limit(5)->get();

        // ===================== BUNGA TERLARIS =====================
        $bungaTerlaris = OrderItem::select('flower_id', DB::raw('SUM(quantity) as total_terjual'))
            ->with('flower')
            ->groupBy('flower_id')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return (object) [
                    'name' => optional($item->flower)->name ?? '-',
                    'total_terjual' => $item->total_terjual,
                ];
            });

        // ===================== GRAFIK OMSET (HARIAN - 7 HARI TERAKHIR) =====================
        $startDate = Carbon::now()->subDays(6)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        $chartQuery = Order::select(DB::raw('DATE(order_date) as tanggal'), DB::raw('SUM(total_price) as total'))
            ->whereBetween('order_date', [$startDate, $endDate])
            ->whereIn('status', ['lunas', 'selesai'])
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get()
            ->keyBy('tanggal');

        $chartBulan = [];
        $chartOmset = [];

        // isi 7 hari penuh (biar grafik tidak bolong)
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');

            $chartBulan[] = Carbon::parse($date)->format('d M');
            $chartOmset[] = $chartQuery[$date]->total ?? 0;
        }

        // ===================== KIRIM KE VIEW =====================
        return view('backend.v_beranda.admin', [
            'judul' => 'Beranda Admin',
            'totalKaryawan' => $totalKaryawan,
            'totalBunga' => $totalBunga,
            'totalPesanan' => $totalPesanan,
            'totalOmset' => $totalOmset,
            'statusPesanan' => $statusPesanan,
            'pesananTerbaru' => $pesananTerbaru,
            'bungaTerlaris' => $bungaTerlaris,
            'chartBulan' => $chartBulan,
            'chartOmset' => $chartOmset,
        ]);
    }
}
