@extends('layouts.app')

@section('content')

<div class="row">

    <!-- FOTO -->
    <div class="col-md-5">

        <div class="card">

            <div class="card-body text-center">

                @if($product->image)

                    <img
                        src="{{ asset('storage/'.$product->image) }}"
                        class="img-fluid rounded"
                        style="max-height:400px; object-fit:cover;">

                @else

                    <div class="text-muted py-5">
                        No Image
                    </div>

                @endif

            </div>

        </div>

    </div>

    <!-- DETAIL -->
    <div class="col-md-7">

        <div class="card">

            <div class="card-body">

                <!-- KATEGORI -->
                <div class="text-muted mb-2">
                    {{ $product->category ?? 'Tanpa Kategori' }}
                </div>

                <!-- NAMA -->
                <h2 class="mb-3">
                    {{ $product->name }}
                </h2>

                <!-- HARGA -->
                @if($product->promo_price)

                    @php
                    $discount = round(
                        (($product->price - $product->promo_price)
                        / $product->price) * 100
                    );
                    @endphp

                    <div>

                        <small class="text-muted text-decoration-line-through">
                            Rp {{ number_format($product->price) }}
                        </small>

                        <span class="badge bg-danger ms-2">
                            -{{ $discount }}%
                        </span>

                    </div>

                    <h2 class="text-danger">
                        Rp {{ number_format($product->promo_price) }}
                    </h2>

                @else

                    <h2 class="text-primary">
                        Rp {{ number_format($product->price) }}
                    </h2>

                @endif

                <hr>

                <!-- KONDISI -->
                <div class="mb-3">

                    <strong>Kondisi :</strong>

                    @if($product->condition == 'baru')

                        <span class="badge bg-success">
                            Baru
                        </span>

                    @else

                        <span class="badge bg-warning">
                            Bekas
                        </span>

                    @endif

                </div>

                <!-- STOK -->
                <div class="mb-3">

                    <strong>Stok :</strong>

                    @if($product->stock > 0)

                        <span class="badge bg-success-lt">
                            {{ $product->stock }} tersedia
                        </span>

                    @else

                        <span class="badge bg-danger">
                            Stok Habis
                        </span>

                    @endif

                </div>

                <hr>

                <!-- DESKRIPSI -->
                <h4>Deskripsi Produk</h4>

                <div class="text-muted">
                    {{ $product->description ?: 'Belum ada deskripsi.' }}
                </div>

                <!-- ACTION -->
                <div class="mt-4 d-flex gap-2">

                    <a href="{{ route('products.edit', $product->id) }}"
                       class="btn btn-warning">
                        Edit Produk
                    </a>

                    <a href="{{ route('products.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection