<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KaryawanController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // ================= INFO CARD =================
        $pesananHariIni = Order::whereDate('order_date', $today)->count();

        $pesananDiproses = Order::where('status', 'diproses')->count();

        $transaksiHariIni = Order::whereDate('order_date', $today)
            ->whereIn('status', ['lunas', 'selesai'])
            ->sum('total_price');

        $produkTerjual = OrderItem::whereDate('created_at', $today)->sum('quantity');

        // ================= PESANAN PERLU DIPROSES =================
        $pesananPerluDiproses = Order::whereIn('status', ['baru', 'diproses'])
            ->whereHas('user', function ($q) {
                $q->where('role', '0');
            })
            ->orderBy('order_date', 'asc')
            ->limit(5)
            ->get();

        // ================= PRODUK TERLARIS =================
        $produkTerlaris = OrderItem::select('flower_id', DB::raw('SUM(quantity) as total'))->with('flower')->groupBy('flower_id')->orderByDesc('total')->limit(3)->get();

        // ================= GRAFIK 7 HARI (FIX) =================
        $chartTanggal = [];
        $chartTotal = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::now()->subDays($i)->format('Y-m-d');

            $total = Order::whereDate('order_date', $tanggal)
                ->whereIn('status', ['lunas', 'selesai'])
                ->sum('total_price');

            $chartTanggal[] = Carbon::parse($tanggal)->format('d M');
            $chartTotal[] = $total; // bisa 0
        }

        return view('backend.v_beranda.karyawan', [
            'judul' => 'Beranda',
            'pesananHariIni' => $pesananHariIni,
            'pesananDiproses' => $pesananDiproses,
            'transaksiHariIni' => $transaksiHariIni,
            'produkTerjual' => $produkTerjual,
            'pesananPerluDiproses' => $pesananPerluDiproses,
            'produkTerlaris' => $produkTerlaris,
            'chartTanggal' => $chartTanggal,
            'chartTotal' => $chartTotal,
        ]);
    }
}
