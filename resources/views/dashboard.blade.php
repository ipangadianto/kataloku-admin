@extends('layouts.app')

@section('title','Dashboard')

@section('subtitle','Ringkasan aktivitas Kataloku Admin.')

@section('content')

{{-- ==========================================================
    CARD SUMMARY
========================================================== --}}

<div class="row">

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card shadow-sm">

            <div class="card-body">

                <div class="text-muted mb-2">

                    Total Produk

                </div>

                <h2>

                    {{ $totalProduk }}

                </h2>

                <small class="text-muted">

                    Produk aktif di katalog

                </small>

            </div>

        </div>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card shadow-sm">

            <div class="card-body">

                <div class="text-muted mb-2">

                    Total Customer

                </div>

                <h2>

                    {{ $totalCustomer }}

                </h2>

                <small class="text-muted">

                    Pelanggan terdaftar

                </small>

            </div>

        </div>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card shadow-sm">

            <div class="card-body">

                <div class="text-muted mb-2">

                    Total Pesanan

                </div>

                <h2>

                    {{ $totalPesanan }}

                </h2>

                <small class="text-muted">

                    Seluruh transaksi

                </small>

            </div>

        </div>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card shadow-sm">

            <div class="card-body">

                <div class="text-muted mb-2">

                    Total Omzet

                </div>

                <h2>

                    Rp {{ number_format($totalOmzet,0,',','.') }}

                </h2>

                <small class="text-muted">

                    Akumulasi penjualan

                </small>

            </div>

        </div>

    </div>

</div>

{{-- ==========================================================
    GRAFIK & PESANAN TERBARU
========================================================== --}}

<div class="row">

    {{-- GRAFIK --}}
    <div class="col-lg-8 mb-4">

        <div class="card h-100">

            <div class="card-header">

                <h3 class="card-title">

                    📈 Grafik Penjualan 7 Hari Terakhir

                </h3>

            </div>

            <div class="card-body">

                <canvas
                    id="salesChart"
                    height="120">

                </canvas>

            </div>

        </div>

    </div>

    {{-- PESANAN TERBARU --}}
    <div class="col-lg-4 mb-4">

        <div class="card h-100">

            <div class="card-header">

                <h3 class="card-title">

                    🕒 Pesanan Terbaru

                </h3>

            </div>

            <div class="card-body p-0">

                <table class="table table-hover mb-0">

                    <tbody>

                    @forelse($pesananTerbaru as $order)

                        <tr>

                            <td>

                                <div class="fw-semibold">

                                    {{ $order->invoice }}

                                </div>

                                <small class="text-muted">

                                    {{ $order->customer->name ?? '-' }}

                                </small>

                            </td>

                            <td class="text-end">

                                <strong>

                                    Rp {{ number_format($order->total,0,',','.') }}

                                </strong>

                                <br>

                                <small class="text-muted">

                                    {{ $order->created_at->diffForHumans() }}

                                </small>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td class="text-center py-5">

                                Belum ada pesanan.

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

{{-- ==========================================================
    TOP PRODUK TERLARIS
========================================================== --}}

<div class="card mb-4">

    <div class="card-header">

        <h3 class="card-title">

            🏆 Top 5 Produk Terlaris

        </h3>

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead>

                <tr>

                    <th width="70">

                        Rank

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

                    <td
                        colspan="3"
                        class="text-center py-5">

                        Belum ada data penjualan.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

{{-- ==========================================================
    STOK MENIPIS
========================================================== --}}

<div class="card mb-4">

    <div class="card-header">

        <h3 class="card-title">

            ⚠ Produk Stok Menipis

        </h3>

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead>

                <tr>

                    <th>

                        Produk

                    </th>

                    <th width="120">

                        Stok

                    </th>

                </tr>

            </thead>

            <tbody>

            @forelse($stokMenipis as $produk)

                <tr>

                    <td>

                        {{ $produk->name }}

                    </td>

                    <td>

                        @if($produk->stock <= 2)

                            <span class="badge bg-danger">

                                {{ $produk->stock }}

                            </span>

                        @elseif($produk->stock <= 5)

                            <span class="badge bg-warning text-dark">

                                {{ $produk->stock }}

                            </span>

                        @else

                            <span class="badge bg-success">

                                {{ $produk->stock }}

                            </span>

                        @endif

                    </td>

                </tr>

            @empty

                <tr>

                    <td
                        colspan="2"
                        class="text-center py-5">

                        Semua stok masih aman.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

{{-- ==========================================================
    CHART.JS
========================================================== --}}

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const chartData = @json($grafik);

const labels = chartData.map(item => item.tanggal);

const omzet = chartData.map(item => item.omzet);

new Chart(

    document.getElementById('salesChart'),

    {

        type: 'line',

        data: {

            labels: labels,

            datasets: [

                {

                    label: 'Omzet',

                    data: omzet,

                    borderWidth: 3,

                    tension: 0.35,

                    fill: false

                }

            ]

        },

        options: {

            responsive: true,

            plugins: {

                legend: {

                    display: false

                }

            },

            scales: {

                y: {

                    beginAtZero: true

                }

            }

        }

    }

);

</script>

@endsection