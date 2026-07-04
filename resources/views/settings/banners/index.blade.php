@extends('layouts.app')

@section('title','Pengaturan Banner')

@section('subtitle','Kelola banner yang tampil pada aplikasi Kataloku.')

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

    <div class="row g-3 align-items-end">

        <div class="col-lg-8">

            <label class="form-label">

                Cari Banner

            </label>

            <div class="input-group">

                <span class="input-group-text">

                    <i class="ti ti-search"></i>

                </span>

                <input
                    type="text"
                    class="form-control"
                    placeholder="Cari judul banner...">

            </div>

        </div>

        <div class="col-lg-4 d-grid">

            <button
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalBanner">

                <i class="ti ti-photo-plus"></i>

                Tambah Banner

            </button>

        </div>

    </div>

</div>

{{-- ==========================================================
    TABLE
========================================================== --}}

<div class="card">

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th width="90">

                        Banner

                    </th>

                    <th>

                        Judul

                    </th>

                    <th width="120">

                        Status

                    </th>

                    <th width="160">

                        Dibuat

                    </th>

                    <th width="140"
                        class="text-center">

                        Aksi

                    </th>

                </tr>

            </thead>

            <tbody>

@forelse($banners as $banner)

<tr>

    {{-- THUMBNAIL --}}
    <td>

        <img
            src="{{ asset('storage/'.$banner->image) }}"
            class="rounded border"
            style="width:80px;height:50px;object-fit:cover;"
            alt="Banner">

    </td>

    {{-- TITLE --}}
    <td>

        <div class="fw-semibold">

            {{ $banner->title ?: 'Tanpa Judul' }}

        </div>

        <small class="text-muted">

            Banner #{{ $banner->id }}

        </small>

    </td>

    {{-- STATUS --}}
    <td>

        @if($banner->is_active)

            <span class="badge bg-success">

                Aktif

            </span>

        @else

            <span class="badge bg-secondary">

                Nonaktif

            </span>

        @endif

    </td>

    {{-- CREATED --}}
    <td>

        {{ $banner->created_at->format('d M Y') }}

    </td>

    {{-- ACTION --}}
    <td>

        <div class="d-flex justify-content-center gap-2">

            {{-- TOGGLE --}}
            <form
                action="{{ route('settings.banners.toggle',$banner->id) }}"
                method="POST">

                @csrf

                <button
                    class="btn btn-sm btn-outline-warning"
                    title="Toggle Status">

                    <i class="ti ti-refresh"></i>

                </button>

            </form>

            {{-- DELETE --}}
            <form
                action="{{ route('settings.banners.destroy',$banner->id) }}"
                method="POST"
                onsubmit="return confirm('Hapus banner ini?')">

                @csrf

                @method('DELETE')

                <button
                    class="btn btn-sm btn-outline-danger"
                    title="Hapus">

                    <i class="ti ti-trash"></i>

                </button>

            </form>

        </div>

    </td>

</tr>

@empty

<tr>

    <td colspan="5">

        <div class="text-center py-5">

            <i
                class="ti ti-photo-off"
                style="font-size:60px;color:#cbd5e1;">

            </i>

            <h5 class="mt-3">

                Belum ada banner

            </h5>

            <div class="text-muted">

                Silakan upload banner pertama.

            </div>

        </div>

    </td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

{{-- ==========================================================
    MODAL TAMBAH BANNER
========================================================== --}}

<div
    class="modal fade"
    id="modalBanner"
    tabindex="-1"
    aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <form
                action="{{ route('settings.banners.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="modal-header">

                    <h5 class="modal-title">

                        <i class="ti ti-photo-plus me-2"></i>

                        Tambah Banner

                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="row g-4">

                        {{-- PREVIEW --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Preview Banner

                            </label>

                            <img
                                id="bannerPreview"
                                class="img-preview"
                                src=""
                                alt="Preview Banner"
                                style="display:none;">

                        </div>

                        {{-- FORM --}}
                        <div class="col-md-8">

                            <div class="mb-3">

                                <label class="form-label">

                                    Judul Banner

                                </label>

                                <input
                                    type="text"
                                    name="title"
                                    class="form-control"
                                    placeholder="Contoh : Promo Ramadhan">

                            </div>

                            <div class="mb-3">

                                <label class="form-label">

                                    Gambar Banner

                                </label>

                                <input
                                    type="file"
                                    name="image"
                                    class="form-control"
                                    accept="image/*"
                                    onchange="previewBannerImage(event)"
                                    required>

                            </div>

                            <div class="alert alert-info mb-0">

                                <i class="ti ti-info-circle me-2"></i>

                                Gunakan gambar dengan rasio
                                <strong>16:9</strong>
                                agar tampil optimal di aplikasi.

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

                        <i class="ti ti-upload me-1"></i>

                        Upload Banner

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@push('scripts')

<script>

function previewBannerImage(event)
{
    const file = event.target.files[0];

    if (!file) return;

    const preview = document.getElementById('bannerPreview');

    preview.src = URL.createObjectURL(file);

    preview.style.display = "block";

    preview.onload = function ()
    {
        URL.revokeObjectURL(preview.src);
    };
}

</script>

@endpush

@endsection