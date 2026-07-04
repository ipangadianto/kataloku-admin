<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | LIST ORDER
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
{
    $orders = Order::with([
        'customer',
        'items.product'
    ])
    ->where('customer_id', $request->user()->id)
    ->latest()
    ->get();

    return response()->json([
        'success' => true,
        'message' => 'Order list',
        'data' => $orders
    ]);
}
    /*
    |--------------------------------------------------------------------------
    | DETAIL ORDER
    |--------------------------------------------------------------------------
    */

    public function show(Request $request, $invoice)
    {
        $order = Order::with([
            'customer',
            'items.product'
     ])
           ->where('invoice', $invoice)
           ->where('customer_id', $request->user()->id)
           ->first();
        

        if (!$order) {

            return response()->json([

                'success' => false,

                'message' => 'Order tidak ditemukan'

            ],404);

        }

        return response()->json([

            'success' => true,

            'message' => 'Detail order',

            'data' => $order

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | STORE ORDER
    |--------------------------------------------------------------------------
    */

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
            $customer = $request->user();

            $customer->update([
              'name' => $request->customer_name,
              'phone' => $request->phone,
              'address' => $request->address,
              'last_order_at' => now(),

              ]);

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

            foreach ($request->items as $item) {
                $product = Product::findOrFail(
                    $item['product_id']
                );

                                // ==========================
                // CEK STOK
                // ==========================

                if ($product->stock < $item['qty']) {

                    throw new \Exception(
                        "Stok {$product->name} tidak mencukupi."
                    );

                }

                // ==========================
                // SIMPAN ITEM
                // ==========================

                OrderItem::create([

                    'order_id' => $order->id,

                    'product_id' => $product->id,

                    'price' => $item['price'],

                    'qty' => $item['qty'],

                    'subtotal' => $item['subtotal']

                ]);

                // ==========================
                // KURANGI STOK
                // ==========================

                $product->decrement(

                    'stock',

                    $item['qty']

                );

            }

            DB::commit();

            return response()->json([

                'success' => true,

                'message' => 'Pesanan berhasil dibuat.',

                'invoice' => $order->invoice,

                'data' => $order

            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([

                'success' => false,

                'message' => $e->getMessage()

            ], 500);

        }

    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE STATUS
    |--------------------------------------------------------------------------
    */

    public function updateStatus(Request $request, Order $order)
    {

        $request->validate([

            'status' => 'required|integer|min:0|max:4'

        ]);

        $order->update([

            'status' => $request->status

        ]);

        return response()->json([

            'success' => true,

            'message' => 'Status berhasil diperbarui',

            'data' => $order

        ]);

    }

}