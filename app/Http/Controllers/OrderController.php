<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Flower;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderController extends Controller
{
    /* ======================
    | DAFTAR PESANAN
    ====================== */
    public function index()
    {
        // 🔒 Jika karyawan → hanya lihat pesanannya sendiri
        // 🔓 Jika admin → lihat semua
        $query = Order::with('user')->orderByDesc('id');

        if (auth()->user()->role == 0) {
            $query->where('users_id', auth()->id());
        }

        $orders = $query->get();

        return view('backend.v_pesanan.index', [
            'judul' => 'Pesanan',
            'orders' => $orders,
        ]);
    }

    /* ======================
    | FORM BUAT PESANAN
    ====================== */
    public function create()
    {
        $flowers = Flower::where('stock', '>', 0)->get();

        return view('backend.v_pesanan.create', [
            'judul' => 'Buat Pesanan',
            'flowers' => $flowers,
        ]);
    }

    /* ======================
    | SIMPAN PESANAN
    ====================== */
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
        ]);

        DB::transaction(function () use ($request) {
            $total = 0;
            $hasItem = false;

            // 1️⃣ BUAT ORDER
            $order = Order::create([
                'order_date' => Carbon::now(),
                'users_id' => auth()->id(),
                'status' => 'baru',
                'total_price' => 0,
            ]);

            // 2️⃣ SIMPAN ITEM
            foreach ($request->items as $flower_id => $qty) {
                if ($qty > 0) {
                    $hasItem = true;

                    $flower = Flower::lockForUpdate()->findOrFail($flower_id);

                    if ($qty > $flower->stock) {
                        throw new \Exception('Stok bunga tidak cukup');
                    }

                    OrderItem::create([
                        'order_id' => $order->id,
                        'flower_id' => $flower_id,
                        'quantity' => $qty,
                        'price' => $flower->price,
                    ]);

                    $flower->decrement('stock', $qty);

                    $total += $flower->price * $qty;
                }
            }

            if (!$hasItem) {
                throw new \Exception('Minimal pilih 1 produk');
            }

            // 3️⃣ UPDATE TOTAL
            $order->update([
                'total_price' => $total,
            ]);
        });

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibuat');
    }

    /* ======================
    | DETAIL PESANAN
    ====================== */
    public function show(Order $order)
    {
        $this->authorizeOrder($order);

        $order->load('items.flower', 'user');

        return view('backend.v_pesanan.show', [
            'judul' => 'Detail Pesanan',
            'order' => $order,
        ]);
    }

    /* ======================
    | EDIT PESANAN
    ====================== */
    public function edit(Order $order)
    {
        $this->authorizeOrder($order);

        return view('backend.v_pesanan.edit', [
            'order' => $order,
            'judul' => 'Edit Pesanan',
        ]);
    }

    /* ======================
    | UPDATE STATUS PESANAN
    ====================== */
    public function update(Request $request, Order $order)
    {
        $this->authorizeOrder($order);

        $request->validate([
            'status' => 'required|in:baru,lunas,diproses,selesai',
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return redirect()->route('orders.index')->with('success', 'Status pesanan berhasil diperbarui');
    }

    /* ======================
    | AUTHORIZATION HELPER
    ====================== */
    private function authorizeOrder(Order $order)
    {
        // Admin bebas
        if (auth()->user()->role == 1) {
            return;
        }

        // Karyawan hanya boleh akses pesanannya sendiri
        if ($order->users_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini');
        }
    }
    public function destroy(Order $order)
    {
        // 🔒 Cek akses (admin / pemilik)
        $this->authorizeOrder($order);

        // ❌ Pesanan selesai tidak boleh dihapus
        if ($order->status === 'selesai') {
            return back()->with('error', 'Pesanan selesai tidak dapat dihapus');
        }

        DB::transaction(function () use ($order) {
            // 🔁 Kembalikan stok
            foreach ($order->items as $item) {
                $item->flower->increment('stock', $item->quantity);
            }

            // Hapus order (order_items ikut terhapus karena cascade)
            $order->delete();
        });

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dihapus');
    }
}
