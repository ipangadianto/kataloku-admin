<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ==========================
        // CARD
        // ==========================

        $totalProduk = Product::count();

        $totalCustomer = Customer::count();

        $totalPesanan = Order::count();

        $totalOmzet = Order::sum('total');

        // ==========================
        // GRAFIK 7 HARI
        // ==========================

        $grafik = Order::select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('SUM(total) as omzet')
            )
            ->whereDate(
                'created_at',
                '>=',
                now()->subDays(6)
            )
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        // ==========================
        // PESANAN TERBARU
        // ==========================

        $pesananTerbaru = Order::with('customer')
            ->latest()
            ->take(5)
            ->get();

        // ==========================
        // PRODUK TERLARIS
        // ==========================

        $produkTerlaris = OrderItem::select(
                'product_id',
                DB::raw('SUM(qty) as total_terjual')
            )
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_terjual')
            ->take(5)
            ->get();

        // ==========================
        // STOK MENIPIS
        // ==========================

        $stokMenipis = Product::where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(5)
            ->get();

        return view(
            'dashboard',
            compact(

                'totalProduk',

                'totalCustomer',

                'totalPesanan',

                'totalOmzet',

                'grafik',

                'pesananTerbaru',

                'produkTerlaris',

                'stokMenipis'

            )
        );
    }
}