<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    // =========================
    // LIST PRODUCT
    // =========================
    public function index(Request $request)
    {
        $query = Product::query();

        // SEARCH
        if ($request->filled('search')) {

            $query->where(
                'name',
                'like',
                '%' . $request->search . '%'
            );

        }

        // PROMO
        if ($request->promo == '1') {

            $query->whereNotNull('promo_price');

        }

        // NEW
        if ($request->new == '1') {

            $query->where('is_new', true);

        }

        // FAVORITE
        if ($request->favorite == '1') {

            $query->where('is_favorite', true);

        }

        $perPage = $request->per_page ?? 10;

        $products = $query
            ->latest()
            ->paginate($perPage);

        return response()->json([
            'status' => true,
            'message' => 'Product list',

            'data' => $products->items(),

            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ]
        ]);
    }

    // =========================
    // DETAIL PRODUCT
    // =========================
    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {

            return response()->json([
                'status' => false,
                'message' => 'Product not found'
            ], 404);

        }

        return response()->json([
            'status' => true,
            'message' => 'Product detail',
            'data' => $product
        ]);
    }
}