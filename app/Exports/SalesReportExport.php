<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SalesReportExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Order::with([
                'customer',
                'items.product'
            ])
            ->latest()
            ->get()
            ->map(function ($order) {

                $produk = $order->items
                    ->map(function ($item) {

                        return $item->product->name .
                            ' (x'.$item->qty.')';

                    })
                    ->implode(', ');

                return [

                    'Invoice' => $order->invoice,

                    'Customer' => $order->customer->name ?? '-',

                    'Produk' => $produk,

                    'Total' => $order->total,

                    'Tanggal' => $order->created_at
                        ->format('d-m-Y H:i'),

                ];

            });
    }

    public function headings(): array
    {
        return [

            'Invoice',

            'Customer',

            'Produk Dibeli',

            'Total',

            'Tanggal',

        ];
    }
}