@extends('layouts.app')

@section('title','Manajemen Produk')

@section('subtitle','Kelola seluruh produk yang tampil di aplikasi Kataloku.')

@section('content')

{{-- ==========================================================
    ALERT
========================================================== --}}

@if(session('success'))

<div class="alert alert-success">

    <i class="ti ti-circle-check me-2"></i>

    {{ session('success') }}

</div>

@endif

@if($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

{{-- ==========================================================
    TOOLBAR
========================================================== --}}

<div class="kk-toolbar">

    <form
        method="GET"
        action="{{ route('products.index') }}">

        <div class="row g-3 align-items-end">

            {{-- SEARCH --}}
            <div class="col-lg-4">

                <label class="form-label">

                    Cari Produk

                </label>

                <div class="input-group">

                    <span class="input-group-text">

                        <i class="ti ti-search"></i>

                    </span>

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama produk..."
                        value="{{ request('search') }}">

                </div>

            </div>

            {{-- KATEGORI --}}
            <div class="col-lg-2">

                <label class="form-label">

                    Kategori

                </label>

                <select
    name="category"
    class="form-select">

    <option value="">
        Semua Kategori
    </option>

    @foreach($categories as $category)

        <option
            value="{{ $category }}"
            {{ request('category') == $category ? 'selected' : '' }}>

            {{ $category }}

        </option>

    @endforeach

</select>

            </div>

            {{-- STATUS --}}
            <div class="col-lg-2">

                <label class="form-label">

                    Status

                </label>

                <select
    name="status"
    class="form-select">

    <option value=""
        {{ request('status') == '' ? 'selected' : '' }}>

        Semua

    </option>

    <option
        value="promo"
        {{ request('status') == 'promo' ? 'selected' : '' }}>

        Promo

    </option>

    <option
        value="new"
        {{ request('status') == 'new' ? 'selected' : '' }}>

        Baru

    </option>

    <option
        value="favorite"
        {{ request('status') == 'favorite' ? 'selected' : '' }}>

        Favorite

    </option>

</select>

            </div>

            {{-- FILTER --}}
            <div class="col-lg-2 d-grid">

                <button
                    type="submit"
                    class="btn btn-outline-primary">

                    <i class="ti ti-filter"></i>

                    Filter

                </button>

            </div>

            {{-- TAMBAH PRODUK --}}
            <div class="col-lg-2 d-grid">

                <button
                    type="button"
                    class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#modalAdd">

                    <i class="ti ti-plus"></i>

                    Tambah

                </button>

            </div>

        </div>

    </form>

</div>

{{-- ==========================================================
    TABLE
========================================================== --}}

<div class="card">

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th width="80">

                        Foto

                    </th>

                    <th>

                        Produk

                    </th>

                    <th width="160">

                        Harga

                    </th>

                    <th width="90">

                        Stock

                    </th>

                    <th width="160">

                        Status

                    </th>

                    <th width="130" class="text-center">

                        Aksi

                    </th>

                </tr>

            </thead>

            <tbody>

            @forelse($products as $product)

<tr>

    {{-- FOTO --}}
    <td>

        @if($product->image)

            <img
                src="{{ asset('storage/'.$product->image) }}"
                alt="{{ $product->name }}"
                class="rounded border"
                style="width:60px;height:60px;object-fit:cover;">

        @else

            <div
                class="d-flex justify-content-center align-items-center rounded border bg-light"
                style="width:60px;height:60px;">

                <i class="ti ti-photo text-muted"></i>

            </div>

        @endif

    </td>

    {{-- PRODUK --}}
    <td>

        <div class="fw-semibold">

            {{ $product->name }}

        </div>

        <small class="text-muted">

            {{ $product->category ?? 'Tanpa Kategori' }}

        </small>

        @if($product->description)

            <div class="small text-muted mt-1">

                {{ Str::limit($product->description,60) }}

            </div>

        @endif

    </td>

    {{-- HARGA --}}
    <td>

        @if($product->promo_price)

            <div class="text-decoration-line-through text-muted small">

                Rp {{ number_format($product->price,0,',','.') }}

            </div>

            <div class="fw-bold text-danger">

                Rp {{ number_format($product->promo_price,0,',','.') }}

            </div>

        @else

            <div class="fw-bold">

                Rp {{ number_format($product->price,0,',','.') }}

            </div>

        @endif

    </td>

    {{-- STOCK --}}
    <td>

        @if($product->stock>0)

            <span class="badge bg-success">

                {{ $product->stock }}

            </span>

        @else

            <span class="badge bg-danger">

                Habis

            </span>

        @endif

    </td>

    {{-- STATUS --}}
    <td>

        @if($product->is_promo)

            <span class="badge bg-danger text-white me-1">

                Promo

            </span>

        @endif

        @if($product->is_new)

            <span class="badge bg-success text-white me-1">

                New

            </span>

        @endif

        @if($product->is_favorite)

            <span class="badge bg-warning text-dark">

                Favorite

            </span>

        @endif

    </td>

    {{-- AKSI --}}
    <td>

        <div class="d-flex justify-content-center gap-2">

            <a
                href="{{ route('products.show',$product->id) }}"
                class="btn btn-sm btn-outline-primary"
                title="Detail">

                <i class="ti ti-eye"></i>

            </a>

            <a
                href="{{ route('products.edit',$product->id) }}"
                class="btn btn-sm btn-outline-warning"
                title="Edit">

                <i class="ti ti-edit"></i>

            </a>

            <form
                action="{{ route('products.destroy',$product->id) }}"
                method="POST"
                onsubmit="return confirm('Hapus produk ini?')">

                @csrf
                @method('DELETE')

                <button
                    class="btn btn-sm btn-outline-danger">

                    <i class="ti ti-trash"></i>

                </button>

            </form>

        </div>

    </td>

</tr>

@empty

<tr>

    <td colspan="6">

        <div class="text-center py-5">

            <i
                class="ti ti-package-off"
                style="font-size:60px;color:#cbd5e1;">

            </i>

            <h5 class="mt-3">

                Belum ada produk

            </h5>

            <div class="text-muted">

                Silakan tambahkan produk pertama Anda.

            </div>

        </div>

    </td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="card-footer">

    {{ $products->links() }}

</div>

</div>

{{-- ==========================================================
    MODAL TAMBAH PRODUK
========================================================== --}}

<div
    class="modal fade"
    id="modalAdd"
    tabindex="-1"
    aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <form
                action="{{ route('products.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="modal-header">

                    <h5 class="modal-title">

                        <i class="ti ti-package me-2"></i>

                        Tambah Produk

                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">

                    </button>

                </div>

                <div class="modal-body">

                    <div class="row g-3">

                        {{-- FOTO --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Foto Produk

                            </label>

                            <input
                                type="file"
                                class="form-control"
                                name="image"
                                onchange="previewImage(event)">

                            <img
                                id="preview"
                                class="img-preview mt-3"
                                style="display:none;">

                        </div>

                        {{-- FORM --}}
                        <div class="col-md-8">

                            <div class="mb-3">

                                <label class="form-label">

                                    Nama Produk

                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    name="name"
                                    required>

                            </div>

                            <div class="row">

                                <div class="col-md-6">

                                    <label class="form-label">

                                        Harga

                                    </label>

                                    <input
                                        type="number"
                                        class="form-control"
                                        name="price"
                                        required>

                                </div>

                                <div class="col-md-6">

                                    <label class="form-label">

                                        Harga Promo

                                    </label>

                                    <input
                                        type="number"
                                        class="form-control"
                                        name="promo_price">

                                </div>

                            </div>

                            <div class="row mt-3">

                                <div class="col-md-6">

                                    <label class="form-label">

                                        Stock

                                    </label>

                                    <input
                                        type="number"
                                        class="form-control"
                                        name="stock"
                                        required>

                                </div>

                                <div class="col-md-6">

                                    <label class="form-label">

                                        Kondisi

                                    </label>

                                    <select
                                        class="form-select"
                                        name="condition">

                                        <option value="baru">

                                            Baru

                                        </option>

                                        <option value="bekas">

                                            Bekas

                                        </option>

                                    </select>

                                </div>

                            </div>

                            <div class="mt-3">

                                <label class="form-label">

                                    Kategori

                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    name="category">

                            </div>

                            <div class="mt-3">

                                <label class="form-label">

                                    Deskripsi

                                </label>

                                <textarea
                                    class="form-control"
                                    rows="5"
                                    name="description"></textarea>

                            </div>

                            <hr class="mt-4">

<h6 class="fw-bold text-danger">

    🔥 Flash Sale

</h6>

<div class="form-check form-switch mb-3">

    <input
        class="form-check-input"
        type="checkbox"
        id="flashSaleAdd"
        name="is_flash_sale"
        value="1">

    <label
        class="form-check-label"
        for="flashSaleAdd">

        Aktifkan Flash Sale

    </label>

</div>

<div id="flashSaleAreaAdd">

    <div class="row">

        <div class="col-md-4">

            <label class="form-label">

                Harga Flash Sale

            </label>

            <input
                type="number"
                name="flash_price"
                class="form-control">

        </div>

        <div class="col-md-4">

            <label class="form-label">

                Mulai

            </label>

            <input
                type="datetime-local"
                name="flash_start_at"
                class="form-control">

        </div>

        <div class="col-md-4">

            <label class="form-label">

                Berakhir

            </label>

            <input
                type="datetime-local"
                name="flash_end_at"
                class="form-control">

        </div>

    </div>

</div>

                            <div class="row mt-4">

                                <div class="col">

                                    <div class="form-check">

                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="is_promo"
                                            value="1">

                                        <label class="form-check-label">

                                            Produk Promo

                                        </label>

                                    </div>

                                </div>

                                <div class="col">

                                    <div class="form-check">

                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="is_new"
                                            value="1">

                                        <label class="form-check-label">

                                            Produk Baru

                                        </label>

                                    </div>

                                </div>

                                <div class="col">

                                    <div class="form-check">

                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="is_favorite"
                                            value="1">

                                        <label class="form-check-label">

                                            Favorite

                                        </label>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="ti ti-device-floppy"></i>

                        Simpan Produk

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>

function previewImage(event){

    const flashAdd =
document.getElementById("flashSaleAdd");

const flashAreaAdd =
document.getElementById("flashSaleAreaAdd");

function toggleFlashAdd(){

    flashAreaAdd.style.display =
        flashAdd.checked
            ? "block"
            : "none";

}

flashAdd.addEventListener(
    "change",
    toggleFlashAdd
);

toggleFlashAdd();

    const file = event.target.files[0];

    if(!file) return;

    const reader = new FileReader();

    reader.onload=function(e){

        const preview=document.getElementById('preview');

        preview.src=e.target.result;

        preview.style.display='block';

    }

    reader.readAsDataURL(file);

}

</script>

@endsection