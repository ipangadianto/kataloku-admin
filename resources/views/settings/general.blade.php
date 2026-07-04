@extends('layouts.app')

@section('title','Pengaturan')

@section('subtitle','Kelola informasi aplikasi Kataloku.')

@section('content')

@if(session('success'))

<div class="alert alert-success">

    <i class="ti ti-circle-check me-2"></i>

    {{ session('success') }}

</div>

@endif

<div class="card">

    <div class="card-body">

        <form
            action="{{ route('settings.general.update') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            @method('PUT')

            <div class="row">

                {{-- ==========================================================
                    LOGO
                ========================================================== --}}

                <div class="col-lg-3">

                    <label class="form-label">

                        Foto Profil

                    </label>

                    @if($setting->logo)

                        <img
                            src="{{ asset('storage/'.$setting->logo) }}"
                            id="logoPreview"
                            class="img-preview mb-3">

                    @else

                        <img
                            src="https://placehold.co/300x300?text=Logo"
                            id="logoPreview"
                            class="img-preview mb-3">

                    @endif

                    <input
                        type="file"
                        name="logo"
                        class="form-control"
                        accept="image/*"
                        onchange="previewLogo(event)">

                </div>

                {{-- ==========================================================
                    FORM
                ========================================================== --}}

                <div class="col-lg-9">

                    <div class="mb-3">

                        <label class="form-label">

                            Nama Pengguna

                        </label>

                        <input
                            type="text"
                            name="app_name"
                            class="form-control"
                            value="{{ old('app_name',$setting->app_name) }}">

                    </div>

                    <div class="row">

                        <div class="col-md-6">

                            <div class="mb-3">

                                <label class="form-label">

                                    Email

                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    value="{{ old('email',$setting->email) }}">

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="mb-3">

                                <label class="form-label">

                                    WhatsApp

                                </label>

                                <input
                                    type="text"
                                    name="phone"
                                    class="form-control"
                                    value="{{ old('phone',$setting->phone) }}">

                            </div>

                        </div>

                    </div>

                                        <div class="mb-3">

                        <label class="form-label">

                            Alamat

                        </label>

                        <textarea
                            name="address"
                            rows="3"
                            class="form-control">{{ old('address',$setting->address) }}</textarea>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">

                            Tentang 

                        </label>

                        <textarea
                            name="about"
                            rows="5"
                            class="form-control">{{ old('about',$setting->about) }}</textarea>

                    </div>

                    <hr>

                    <div class="d-flex justify-content-end">

                        <button
                            type="submit"
                            class="btn btn-primary">

                            <i class="ti ti-device-floppy me-1"></i>

                            Simpan Pengaturan

                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>

</div>

{{-- ==========================================================
    PREVIEW LOGO
========================================================== --}}

<script>

function previewLogo(event)
{
    const file = event.target.files[0];

    if(!file) return;

    const preview = document.getElementById('logoPreview');

    preview.src = URL.createObjectURL(file);

    preview.onload = function()
    {
        URL.revokeObjectURL(preview.src);
    };
}

</script>

@endsection