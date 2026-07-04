@extends('layouts.app')

@section('title','Laporan Penjualan')

@section('subtitle','Analisis transaksi dan performa penjualan.')

@section('content')

{{-- ==========================================================
    FILTER
========================================================== --}}

<div class="kk-toolbar">

    <form
        method="GET"
        action="{{ route('reports.sales') }}">

        <div class="row g-3 align-items-end">

            {{-- TANGGAL AWAL --}}
            <div class="col-lg-3">

                <label class="form-label">

                    Tanggal Awal

                </label>

                <input
                    type="date"
                    name="start_date"
                    class="form-control"
                    value="{{ request('start_date') }}">

            </div>

            {{-- TANGGAL AKHIR --}}
            <div class="col-lg-3">

                <label class="form-label">

                    Tanggal Akhir

                </label>

                <input
                    type="date"
                    name="end_date"
                    class="form-control"
                    value="{{ request('end_date') }}">

            </div>

            {{-- STATUS --}}
            <div class="col-lg-2">

                <label class="form-label">

                    Status

                </label>

                <select
                    name="status"
                    class="form-select">

                    <option value="">Semua</option>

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

            {{-- FILTER --}}
            <div class="col-lg-2 d-grid">

                <button
                    type="submit"
                    class="btn btn-primary">

                    <i class="ti ti-filter me-1"></i>

                    Filter

                </button>

            </div>

            {{-- EXPORT --}}
            <div class="col-lg-2 d-grid">

                <a
                    href="{{ route('reports.sales.export') }}"
                    class="btn btn-success">

                    <i class="ti ti-file-spreadsheet me-1"></i>

                    Export

                </a>

            </div>

        </div>

    </form>

</div>

{{-- ==========================================================
    RINGKASAN
========================================================== --}}

<div class="row">

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card shadow-sm">

            <div class="card-body">

                <div class="text-muted">

                    Total Transaksi

                </div>

                <h2>

                    {{ $totalTransaksi }}

                </h2>

            </div>

        </div>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card shadow-sm">

            <div class="card-body">

                <div class="text-muted">

                    Total Pendapatan

                </div>

                <h2>

                    Rp {{ number_format($totalPendapatan,0,',','.') }}

                </h2>

            </div>

        </div>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card shadow-sm">

            <div class="card-body">

                <div class="text-muted">

                    Item Terjual

                </div>

                <h2>

                    {{ $itemTerjual }}

                </h2>

            </div>

        </div>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card shadow-sm">

            <div class="card-body">

                <div class="text-muted">

                    Produk Terlaris

                </div>

                <h5 class="mt-2">

                    {{ $produkTerlaris->first()->product->name ?? '-' }}

                </h5>

            </div>

        </div>

    </div>

</div>

{{-- ==========================================================
    PRODUK TERLARIS
========================================================== --}}

<div class="card mb-4">

    <div class="card-header">

        <h3 class="card-title">

            🏆 Ranking Produk Terlaris

        </h3>

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th width="80">

                        Ranking

                    </th>

                    <th>

                        Produk

                    </th>

                    <th width="150">

                        Terjual

                    </th>

                </tr>

            </thead>

            <tbody>

            @forelse($produkTerlaris as $index => $item)

                <tr>

                    <td>

                        @if($index==0)

                            🥇

                        @elseif($index==1)

                            🥈

                        @elseif($index==2)

                            🥉

                        @else

                            {{ $index+1 }}

                        @endif

                    </td>

                    <td>

                        {{ $item->product->name ?? '-' }}

                    </td>

                    <td>

                        <span class="badge bg-success">

                            {{ $item->total_terjual }} pcs

                        </span>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="3"
                        class="text-center py-4">

                        Belum ada data penjualan.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

{{-- ==========================================================
    DETAIL TRANSAKSI
========================================================== --}}

<div class="card">

    <div class="card-header">

        <h3 class="card-title">

            Detail Transaksi

        </h3>

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th>Invoice</th>

                    <th>Customer</th>

                    <th>Total</th>

                    <th>Status</th>

                    <th>Tanggal</th>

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

</tr>

@empty

<tr>

    <td
        colspan="5"
        class="text-center py-5">

        <i
            class="ti ti-report-money"
            style="font-size:60px;color:#CBD5E1;">

        </i>

        <h5 class="mt-3">

            Belum ada data penjualan

        </h5>

        <p class="text-muted mb-0">

            Data transaksi akan muncul setelah ada pesanan dari aplikasi.

        </p>

    </td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="card-footer d-flex justify-content-between align-items-center">

    <small class="text-muted">

        Menampilkan

        {{ $orders->firstItem() ?? 0 }}

        -

        {{ $orders->lastItem() ?? 0 }}

        dari

        {{ $orders->total() }}

        transaksi

    </small>

    {{ $orders->links() }}

</div>

</div>

@endsection