<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class OrderController extends Controller
{
    public function store(Request $request)
    {

    $request->validate([
    'invoice' => 'required|string',
    'customer_name' => 'required|string|max:100',
    'phone' => 'required|string|max:20',
    'address' => 'required|string',
    'subtotal' => 'required|integer',
    'shipping_cost' => 'required|integer',
    'total' => 'required|integer',
    'payment_method' => 'required|string',
    'items' => 'required|array|min:1',
    ]);

        DB::beginTransaction();

        try {

            // ==========================
            // CUSTOMER
            // ==========================

            $customer = Customer::updateOrCreate(

    [
        'phone' => $request->phone
    ],

    [
        'name' => $request->customer_name,
        'address' => $request->address,
        'last_order_at' => now()
    ]

);

            // ==========================
            // ORDER
            // ==========================

            $order = Order::create([

                'customer_id' => $customer->id,

                'invoice' => $request->invoice,

                'subtotal' => $request->subtotal,

                'shipping_cost' => $request->shipping_cost,

                'total' => $request->total,

                'payment_method' => $request->payment_method,

                'status' => 0,

                'notes' => $request->notes

            ]);

            // ==========================
// ITEMS
// ==========================

foreach ($request->items as $item) {

    // Cari produk
    $product = \App\Models\Product::findOrFail(
        $item['product_id']
    );

    // Cek stok
    if ($product->stock < $item['qty']) {

        throw new \Exception(
            "Stok {$product->name} tidak mencukupi."
        );

    }

    // Simpan item
    OrderItem::create([

        'order_id' => $order->id,

        'product_id' => $product->id,

        'price' => $item['price'],

        'qty' => $item['qty'],

        'subtotal' => $item['subtotal']

    ]);

    // Kurangi stok
    $product->decrement(
        'stock',
        $item['qty']
    );

}

            DB::commit();

            return response()->json([

                'success' => true,

                'message' => 'Pesanan berhasil dibuat.',

                'invoice' => $order->invoice

            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([

                'success' => false,

                'message' => $e->getMessage()

            ],500);

        }

    }

    public function index(Request $request)
{
    $query = Order::with('customer');

    // =========================
    // SEARCH
    // =========================
    if ($request->filled('search')) {

        $search = $request->search;

        $query->where(function ($q) use ($search) {

            $q->where('invoice', 'like', "%{$search}%")
              ->orWhereHas('customer', function ($customer) use ($search) {

                    $customer->where('name', 'like', "%{$search}%");

              });

        });

    }

    // =========================
    // FILTER STATUS
    // =========================
    if ($request->filled('status')) {

        $query->where('status', $request->status);

    }

    $orders = $query
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('orders.index', compact('orders'));
}

    public function show(Order $order)
{
    $order->load([
        'customer',
        'items.product'
    ]);

    return view(
        'orders.show',
        compact('order')
    );
}

    public function updateStatus(Request $request, Order $order)
{
    $request->validate([
        'status' => 'required|integer|between:0,4',
    ]);

    $order->update([
        'status' => $request->status,
    ]);

    return redirect()
        ->route('orders.index')
        ->with(
            'success',
            'Status pesanan berhasil diperbarui.'
        );
}

}