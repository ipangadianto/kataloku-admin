<?php

namespace App\Http\Controllers;

use App\Exports\SalesReportExport;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        $query = Order::with('customer');

        // ==========================
        // FILTER TANGGAL
        // ==========================
        if ($request->filled('start_date')) {

            $query->whereDate(
                'created_at',
                '>=',
                $request->start_date
            );

        }

        if ($request->filled('end_date')) {

            $query->whereDate(
                'created_at',
                '<=',
                $request->end_date
            );

        }

        // ==========================
        // FILTER STATUS
        // ==========================
        if ($request->filled('status')) {

            $query->where(
                'status',
                $request->status
            );

        }

        $orders = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $summary = (clone $query)->get();

        $totalTransaksi = $summary->count();

        $totalPendapatan = $summary->sum('total');

        $itemTerjual = OrderItem::whereIn(
                'order_id',
                $summary->pluck('id')
            )
            ->sum('qty');

        $produkTerlaris = OrderItem::select(
                'product_id',
                DB::raw('SUM(qty) as total_terjual')
            )
            ->with('product')
            ->whereIn(
                'order_id',
                $summary->pluck('id')
            )
            ->groupBy('product_id')
            ->orderByDesc('total_terjual')
            ->take(10)
            ->get();

        return view(
            'reports.sales',
            compact(
                'orders',
                'totalTransaksi',
                'totalPendapatan',
                'itemTerjual',
                'produkTerlaris'
            )
        );
    }

    public function export()
    {
        return Excel::download(

            new SalesReportExport,

            'Laporan-Penjualan-'.date('Y-m-d').'.xlsx'

        );
    }
}