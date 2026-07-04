<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // =========================
    // LIST PRODUK (WEB ADMIN)
    // =========================
    public function index(Request $request)
{
    $query = Product::query();

    // =========================
    // SEARCH
    // =========================
    if ($request->filled('search')) {

        $query->where('name', 'like', '%' . $request->search . '%');

    }

    // =========================
    // FILTER KATEGORI
    // =========================
    if ($request->filled('category')) {

        $query->where('category', $request->category);

    }

    // =========================
    // FILTER STATUS
    // =========================
    if ($request->filled('status')) {

        switch ($request->status) {

            case 'promo':
                $query->where('is_promo', 1);
                break;

            case 'new':
                $query->where('is_new', 1);
                break;

            case 'favorite':
                $query->where('is_favorite', 1);
                break;

        }

    }

    $products = $query
        ->latest()
        ->paginate(10)
        ->withQueryString();

    // Ambil daftar kategori unik
    $categories = Product::whereNotNull('category')
        ->where('category', '!=', '')
        ->distinct()
        ->orderBy('category')
        ->pluck('category');

    return view(
        'products.index',
        compact('products', 'categories')
    );
}

    // =========================
    // SIMPAN PRODUK
    // =========================
    public function store(Request $request)
    {
        $request->validate([

    'name' => 'required',

    'price' => 'required|integer|min:0',

    'promo_price' => 'nullable|integer|lt:price',

    // FLASH SALE
    'flash_price' => 'nullable|integer|lt:price',

    'flash_start_at' => 'nullable|date',

    'flash_end_at' => 'nullable|date|after:flash_start_at',

    'stock' => 'required|integer|min:0',

    'image' => 'nullable|image',

]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request
                ->file('image')
                ->store('products', 'public');
        }

        Product::create([
            'name' => $request->name,
            'category' => $request->category,
            'condition' => $request->condition,
            'price' => $request->price,
            'promo_price' => $request->promo_price,

            // FLASH SALE
            'is_flash_sale' => $request->has('is_flash_sale'),

            'flash_price' => $request->flash_price,

            'flash_start_at' => $request->flash_start_at,

            'flash_end_at' => $request->flash_end_at,
            'stock' => $request->stock,
            'description' => $request->description,
            'image' => $imagePath,

            'is_promo' => $request->promo_price ? 1 : 0,
            'is_favorite' => 0,
            'is_new' => 1,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        return view('products.edit', compact('product'));
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|integer',
            'promo_price' => 'nullable|integer',
            'stock' => 'required|integer',
            'condition' => 'required',
            'category' => 'nullable|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'flash_price' => 'nullable|integer|lt:price',

            'flash_start_at' => 'nullable|date',

            'flash_end_at' => 'nullable|date|after:flash_start_at',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request
                ->file('image')
                ->store('products', 'public');
        }

        $data['is_promo'] =
            !empty($data['promo_price']);

        $data['is_flash_sale'] =
            $request->has('is_flash_sale');

        $data['flash_price'] =
            $request->flash_price;

        $data['flash_start_at'] =
            $request->flash_start_at;

        $data['flash_end_at'] =
            $request->flash_end_at;    

        
        $product->update($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil diupdate');
    }

    // =========================
    // HAPUS
    // =========================
    public function destroy($id)
    {
        Product::findOrFail($id)->delete();

        return redirect()
            ->back()
            ->with('success', 'Produk berhasil dihapus');
    }

    // =========================
    // DETAIL
    // =========================
    public function show($id)
    {
        $product = Product::findOrFail($id);

        return view('products.show', compact('product'));
    }
}