@extends('layouts.app')

@section('title','Detail Customer')

@section('subtitle','Informasi lengkap customer.')

@section('content')

<div class="row">

    {{-- INFORMASI CUSTOMER --}}
    <div class="col-lg-4">

        <div class="card">

            <div class="card-body text-center">

                <div
                    class="kk-avatar mx-auto mb-3"
                    style="width:80px;height:80px;font-size:28px;">

                    {{ strtoupper(substr($customer->name,0,1)) }}

                </div>

                <h4>

                    {{ $customer->name }}

                </h4>

                <p class="text-muted mb-4">

                    Customer Kataloku

                </p>

                <hr>

                <div class="text-start">

                    <div class="mb-3">

                        <strong>No. HP</strong>

                        <div class="text-muted">

                            {{ $customer->phone ?? '-' }}

                        </div>

                    </div>

                    <div class="mb-3">

                        <strong>Alamat</strong>

                        <div class="text-muted">

                            {{ $customer->address ?? '-' }}

                        </div>

                    </div>

                    <div class="mb-3">

                        <strong>Bergabung</strong>

                        <div class="text-muted">

                            {{ $customer->created_at->format('d M Y') }}

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- RIWAYAT ORDER --}}
    <div class="col-lg-8">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title mb-0">

                    Riwayat Pesanan

                </h3>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th>Invoice</th>

                            <th>Total</th>

                            <th>Status</th>

                            <th>Tanggal</th>

                        </tr>

                    </thead>

                    <tbody>

                    @forelse($customer->orders as $order)

                        <tr>

                            <td>

                                {{ $order->invoice }}

                            </td>

                            <td>

                                Rp {{ number_format($order->total,0,',','.') }}

                            </td>

                            <td>

                                @switch($order->status)

                                    @case(0)

                                        <span class="badge bg-warning">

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

                            <td>

                                {{ $order->created_at->format('d M Y') }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="4"
                                class="text-center py-5">

                                <i
                                    class="ti ti-shopping-cart-off"
                                    style="font-size:50px;color:#CBD5E1;">

                                </i>

                                <div class="mt-3 text-muted">

                                    Customer belum memiliki pesanan.

                                </div>

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <div class="mt-3">

            <a
                href="{{ route('customers.index') }}"
                class="btn btn-secondary">

                <i class="ti ti-arrow-left"></i>

                Kembali

            </a>

        </div>

    </div>

</div>

@endsection