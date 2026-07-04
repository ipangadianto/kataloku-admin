@extends('layouts.app')

@section('title','Detail Pesanan')

@section('subtitle','Informasi lengkap transaksi pelanggan.')

@section('content')

<div class="row">

    {{-- ==========================================
        DETAIL
    ========================================== --}}
    <div class="col-lg-8">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">

                    Detail Pesanan

                </h3>

            </div>

            <div class="card-body">

                <table class="table table-borderless align-middle">

                    <tr>

                        <th width="180">

                            Invoice

                        </th>

                        <td>

                            {{ $order->invoice }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Customer

                        </th>

                        <td>

                            {{ $order->customer->name }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            No. HP

                        </th>

                        <td>

                            {{ $order->customer->phone }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Alamat

                        </th>

                        <td>

                            {{ $order->customer->address }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Metode Pembayaran

                        </th>

                        <td>

                            {{ $order->payment_method }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Tanggal

                        </th>

                        <td>

                            {{ $order->created_at->format('d M Y H:i') }}

                        </td>

                    </tr>
                    

                </table>

            </div>

        </div>

        {{-- ==========================================
            PRODUK
        ========================================== --}}

        <div class="card mt-3">

            <div class="card-header">

                <h3 class="card-title">

                    Produk Dibeli

                </h3>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th>

                                Produk

                            </th>

                            <th class="text-center">

                                Qty

                            </th>

                            <th class="text-end">

                                Harga

                            </th>

                            <th class="text-end">

                                Subtotal

                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($order->items as $item)

                        <tr>

                            <td>

                                {{ $item->product->name }}

                            </td>

                            <td class="text-center">

                                {{ $item->qty }}

                            </td>

                            <td class="text-end">

                                Rp {{ number_format($item->price,0,',','.') }}

                            </td>

                            <td class="text-end fw-semibold">

                                Rp {{ number_format($item->subtotal,0,',','.') }}

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- ==========================================
        SIDEBAR
    ========================================== --}}

    <div class="col-lg-4">

            {{-- ==========================================
            RINGKASAN
        ========================================== --}}

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">

                    Ringkasan Pembayaran

                </h3>

            </div>

            <div class="card-body">

                <table class="table table-borderless">

                    <tr>

                        <td>Subtotal</td>

                        <td class="text-end">

                            Rp {{ number_format($order->subtotal,0,',','.') }}

                        </td>

                    </tr>

                    <tr>

                        <td>Ongkir</td>

                        <td class="text-end">

                            Rp {{ number_format($order->shipping_cost,0,',','.') }}

                        </td>

                    </tr>

                    <tr>

                        <th>Total</th>

                        <th class="text-end text-primary fs-5">

                            Rp {{ number_format($order->total,0,',','.') }}

                        </th>

                    </tr>

                </table>

            </div>

        </div>

        {{-- ==========================================
            STATUS PESANAN
        ========================================== --}}

        <div class="card mt-3">

            <div class="card-header">

                <h3 class="card-title">

                    Status Pesanan

                </h3>

            </div>

            <div class="card-body">

                <form
                    method="POST"
                    action="{{ route('orders.status', $order) }}">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label class="form-label">

                            Status

                        </label>

                        <select
                            name="status"
                            class="form-select">

                            <option value="0" {{ $order->status==0?'selected':'' }}>
                                Menunggu Konfirmasi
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

                    <div class="d-grid gap-2">

                        <button
                            class="btn btn-primary">

                            <i class="ti ti-device-floppy me-1"></i>

                            Simpan Status

                        </button>

                        <a
                            href="{{ route('orders.index') }}"
                            class="btn btn-outline-secondary">

                            <i class="ti ti-arrow-left me-1"></i>

                            Kembali

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection