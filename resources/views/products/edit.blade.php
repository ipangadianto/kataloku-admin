@extends('layouts.app')

@section('title', 'Edit Produk')

@section('subtitle', 'Perbarui informasi produk.')

@section('content')

<div class="container-fluid">

    <form
        action="{{ route('products.update',$product->id) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="row">

            {{-- =========================================
                FOTO PRODUK
            ========================================= --}}

            <div class="col-lg-4">

                <div class="card shadow-sm border-0">

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="ti ti-photo me-2"></i>

                            Foto Produk

                        </h3>

                    </div>

                    <div class="card-body text-center">

                        @if($product->image)

                            <img
                                src="{{ asset('storage/'.$product->image) }}"
                                id="previewEdit"
                                class="img-fluid rounded shadow-sm mb-3"
                                style="
                                    width:220px;
                                    height:220px;
                                    object-fit:cover;
                                ">

                        @else

                            <img
                                id="previewEdit"
                                src="https://placehold.co/220x220?text=No+Image"
                                class="img-fluid rounded shadow-sm mb-3">

                        @endif

                        <input
                            type="file"
                            name="image"
                            class="form-control"
                            onchange="previewEditImage(event)">

                        <small class="text-muted">

                            JPG, PNG maksimal 2MB.

                        </small>

                    </div>

                </div>

            </div>

            {{-- =========================================
                INFORMASI PRODUK
            ========================================= --}}

            <div class="col-lg-8">

                <div class="card shadow-sm border-0">

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="ti ti-package me-2"></i>

                            Informasi Produk

                        </h3>

                    </div>

                    <div class="card-body">

                        <div class="row">

                            {{-- Nama Produk --}}

                            <div class="col-md-12 mb-3">

                                <label class="form-label">

                                    Nama Produk

                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    value="{{ $product->name }}"
                                    class="form-control"
                                    required>

                            </div>

                            {{-- Kategori --}}

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    Kategori

                                </label>

                                <input
                                    type="text"
                                    name="category"
                                    value="{{ $product->category }}"
                                    class="form-control"
                                    placeholder="Contoh : Elektronik">

                            </div>

                            {{-- Kondisi --}}

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    Kondisi

                                </label>

                                <select
                                    name="condition"
                                    class="form-select">

                                    <option
                                        value="baru"
                                        {{ $product->condition=='baru'?'selected':'' }}>

                                        Baru

                                    </option>

                                    <option
                                        value="bekas"
                                        {{ $product->condition=='bekas'?'selected':'' }}>

                                        Bekas

                                    </option>

                                </select>

                            </div>

                        </div>

                    </div>

                </div>

                                {{-- =========================================
                    HARGA
                ========================================= --}}

                <div class="card shadow-sm border-0 mt-4">

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="ti ti-cash me-2"></i>

                            Harga Produk

                        </h3>

                    </div>

                    <div class="card-body">

                        <div class="row">

                            {{-- Harga Normal --}}
                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    Harga Normal

                                </label>

                                <input
                                    type="number"
                                    name="price"
                                    value="{{ $product->price }}"
                                    class="form-control"
                                    required>

                            </div>

                            {{-- Harga Promo --}}
                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    Harga Promo

                                </label>

                                <input
                                    type="number"
                                    name="promo_price"
                                    value="{{ $product->promo_price }}"
                                    class="form-control"
                                    placeholder="Kosongkan jika tidak promo">

                            </div>

                        </div>

                    </div>

                </div>

                {{-- =========================================
                    FLASH SALE
                ========================================= --}}

                <div class="card shadow-sm border-0 mt-4">

                    <div class="card-header d-flex justify-content-between align-items-center">

                        <h3 class="card-title mb-0">

                            <i class="ti ti-bolt me-2 text-danger"></i>

                            Flash Sale

                        </h3>

                        <div class="form-check form-switch">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                id="flashSale"
                                name="is_flash_sale"
                                value="1"
                                {{ $product->is_flash_sale ? 'checked' : '' }}>

                        </div>

                    </div>

                    <div
                        class="card-body"
                        id="flashArea">

                        <div class="alert alert-warning mb-4">

                            <i class="ti ti-info-circle me-2"></i>

                            Flash Sale hanya aktif
                            pada rentang waktu yang ditentukan.

                        </div>

                        <div class="row">

                            {{-- Harga Flash --}}
                            <div class="col-md-4 mb-3">

                                <label class="form-label">

                                    Harga Flash

                                </label>

                                <input
                                    type="number"
                                    name="flash_price"
                                    value="{{ $product->flash_price }}"
                                    class="form-control">

                            </div>

                            {{-- Mulai --}}
                            <div class="col-md-4 mb-3">

                                <label class="form-label">

                                    Mulai

                                </label>

                                <input
                                    type="datetime-local"
                                    name="flash_start_at"
                                    value="{{ optional($product->flash_start_at)->format('Y-m-d\TH:i') }}"
                                    class="form-control">

                            </div>

                            {{-- Berakhir --}}
                            <div class="col-md-4 mb-3">

                                <label class="form-label">

                                    Berakhir

                                </label>

                                <input
                                    type="datetime-local"
                                    name="flash_end_at"
                                    value="{{ optional($product->flash_end_at)->format('Y-m-d\TH:i') }}"
                                    class="form-control">

                            </div>

                        </div>

                    </div>

                </div>

                {{-- =========================================
                    STOK
                ========================================= --}}

                <div class="card shadow-sm border-0 mt-4">

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="ti ti-package me-2"></i>

                            Persediaan

                        </h3>

                    </div>

                    <div class="card-body">

                        <div class="row">

                            <div class="col-md-4">

                                <label class="form-label">

                                    Stock

                                </label>

                                <input
                                    type="number"
                                    name="stock"
                                    value="{{ $product->stock }}"
                                    class="form-control"
                                    required>

                            </div>

                        </div>

                    </div>

                </div>

                                {{-- =========================================
                    DESKRIPSI
                ========================================= --}}

                <div class="card shadow-sm border-0 mt-4">

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="ti ti-file-text me-2"></i>

                            Deskripsi Produk

                        </h3>

                    </div>

                    <div class="card-body">

                        <textarea
                            name="description"
                            rows="6"
                            class="form-control"
                            placeholder="Masukkan deskripsi produk...">{{ $product->description }}</textarea>

                    </div>

                </div>

                {{-- =========================================
                    BUTTON
                ========================================= --}}

                <div class="d-flex justify-content-end gap-2 mt-4 mb-5">

                    <a
                        href="{{ route('products.index') }}"
                        class="btn btn-light">

                        <i class="ti ti-arrow-left me-1"></i>

                        Kembali

                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="ti ti-device-floppy me-1"></i>

                        Update Produk

                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

<script>

function previewEditImage(event)
{
    const reader = new FileReader();

    reader.onload = function(e)
    {
        document
            .getElementById("previewEdit")
            .src = e.target.result;
    };

    reader.readAsDataURL(
        event.target.files[0]
    );
}

// ======================================
// FLASH SALE SHOW / HIDE
// ======================================

const flashCheckbox =
document.getElementById("flashSale");

const flashArea =
document.getElementById("flashArea");

function toggleFlashSale()
{
    if(flashCheckbox.checked)
    {
        flashArea.style.display = "block";
    }
    else
    {
        flashArea.style.display = "none";
    }
}

flashCheckbox.addEventListener(
    "change",
    toggleFlashSale
);

toggleFlashSale();

</script>

@endsection