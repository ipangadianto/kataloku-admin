@extends('layouts.app')

@section('title','Manajemen Pesanan')

@section('subtitle','Kelola seluruh transaksi pelanggan.')

@section('content')

@if(session('success'))

<div class="alert alert-success">

    <i class="ti ti-circle-check me-2"></i>

    {{ session('success') }}

</div>

@endif

{{-- ==========================================================
    TOOLBAR
========================================================== --}}

<div class="kk-toolbar">

    <form
        method="GET"
        action="{{ route('orders.index') }}">

        <div class="row g-3 align-items-end">

            {{-- SEARCH --}}
            <div class="col-lg-8">

                <label class="form-label">

                    Cari Pesanan

                </label>

                <div class="input-group">

                    <span class="input-group-text">

                        <i class="ti ti-search"></i>

                    </span>

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari Invoice atau Customer..."
                        value="{{ request('search') }}">

                </div>

            </div>

            {{-- STATUS --}}
            <div class="col-lg-2">

                <label class="form-label">

                    Status

                </label>

                <select
    name="status"
    class="form-select">

    <option value="" {{ request('status')=='' ? 'selected' : '' }}>
        Semua
    </option>

    <option value="0" {{ request('status')=='0' ? 'selected' : '' }}>
        Menunggu
    </option>

    <option value="1" {{ request('status')=='1' ? 'selected' : '' }}>
        Diproses
    </option>

    <option value="2" {{ request('status')=='2' ? 'selected' : '' }}>
        Dikirim
    </option>

    <option value="3" {{ request('status')=='3' ? 'selected' : '' }}>
        Selesai
    </option>

    <option value="4" {{ request('status')=='4' ? 'selected' : '' }}>
        Dibatalkan
    </option>

</select>

            </div>

            {{-- BUTTON --}}
            <div class="col-lg-2 d-grid">

                <button
                    class="btn btn-outline-primary">

                    <i class="ti ti-filter"></i>

                    Cari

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

                    <th width="170">

                        Invoice

                    </th>

                    <th>

                        Customer

                    </th>

                    <th width="150">

                        Total

                    </th>

                    <th width="130">

                        Status

                    </th>

                    <th width="130">

                        Tanggal

                    </th>

                    <th width="100"
                        class="text-center">

                        Aksi

                    </th>

                </tr>

            </thead>

            <tbody>

            

           @forelse($orders as $order)

<tr>

    {{-- INVOICE --}}
    <td>

        <div class="fw-semibold">

            {{ $order->invoice }}

        </div>

    </td>

    {{-- CUSTOMER --}}
    <td>

        {{ $order->customer->name ?? '-' }}

    </td>

    {{-- TOTAL --}}
    <td>

        <strong>

            Rp {{ number_format($order->total,0,',','.') }}

        </strong>

    </td>

    {{-- STATUS --}}
    <td>

        @switch($order->status)

            @case(0)

                <span class="badge bg-warning text-dark">

                    Menunggu

                </span>

            @break

            @case(1)

                <span class="badge bg-info">

                    Diproses

                </span>

            @break

            @case(2)

                <span class="badge bg-primary">

                    Dikirim

                </span>

            @break

            @case(3)

                <span class="badge bg-success">

                    Selesai

                </span>

            @break

            @default

                <span class="badge bg-danger">

                    Dibatalkan

                </span>

        @endswitch

    </td>

    {{-- TANGGAL --}}
    <td>

        {{ $order->created_at->format('d M Y') }}

    </td>

    {{-- AKSI --}}
    <td class="text-center">

    <div class="btn-group">

        {{-- DETAIL --}}
        <a
            href="{{ route('orders.show',$order) }}"
            class="btn btn-sm btn-outline-primary"
            title="Detail">

            <i class="ti ti-eye"></i>

        </a>

        {{-- STATUS --}}
        <button
            class="btn btn-sm btn-outline-success"
            data-bs-toggle="modal"
            data-bs-target="#statusModal{{ $order->id }}"
            title="Ubah Status">

            <i class="ti ti-settings"></i>

        </button>

    </div>

</td>

</tr>

<div
    class="modal fade"
    id="statusModal{{ $order->id }}"
    tabindex="-1">

    <div class="modal-dialog">

        <form
            action="{{ route('orders.status', $order) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">

                        Update Status

                    </h5>

                    <button
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <p>

                        Invoice:

                        <strong>

                            {{ $order->invoice }}

                        </strong>

                    </p>

                    <select
                        name="status"
                        class="form-select">

                        <option value="0" {{ $order->status==0?'selected':'' }}>
                            Menunggu
                        </option>

                        <option value="1" {{ $order->status==1?'selected':'' }}>
                            Diproses
                        </option>

                        <option value="2" {{ $order->status==2?'selected':'' }}>
                            Dikirim
                        </option>

                        <option value="3" {{ $order->status==3?'selected':'' }}>
                            Selesai
                        </option>

                        <option value="4" {{ $order->status==4?'selected':'' }}>
                            Dibatalkan
                        </option>

                    </select>

                </div>

                <div class="modal-footer">

                    <button
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button
                        class="btn btn-success">

                        Simpan

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@empty

<tr>

    <td colspan="6">

        <div class="text-center py-5">

            <i
                class="ti ti-shopping-cart-off"
                style="font-size:60px;color:#CBD5E1;">

            </i>

            <h5 class="mt-3">

                Belum ada pesanan

            </h5>

            <div class="text-muted">

                Pesanan dari aplikasi akan muncul di sini.

            </div>

        </div>

    </td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="card-footer">

    {{ $orders->links() }}

</div>

</div>


@endsection