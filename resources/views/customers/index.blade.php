@extends('layouts.app')

@section('title','Data Customer')

@section('subtitle','Kelola data pelanggan aplikasi Kataloku.')

@section('content')

@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

<div class="kk-toolbar">

    <form
        method="GET"
        action="{{ route('customers.index') }}">

        <div class="row g-3 align-items-end">

            <div class="col-lg-9">

                <label class="form-label">

                    Cari Customer

                </label>

                <div class="input-group">

                    <span class="input-group-text">

                        <i class="ti ti-search"></i>

                    </span>

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama customer..."
                        value="{{ request('search') }}">

                </div>

            </div>

            <div class="col-lg-3 d-grid">

                <button
                    class="btn btn-outline-primary">

                    <i class="ti ti-filter"></i>

                    Cari

                </button>

            </div>

        </div>

    </form>

</div>

<div class="card">

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th width="70">

                        No

                    </th>

                    <th>

                        Nama

                    </th>

                    <th>

                        No HP

                    </th>

                    <th>

                        Alamat

                    </th>

                    <th width="140">

                        Total Order

                    </th>

                    <th width="100">

                        Aksi

                    </th>

                </tr>

            </thead>

            <tbody>

            @forelse($customers as $customer)

<tr>

    {{-- NO --}}
    <td>

        {{ $loop->iteration + ($customers->currentPage() - 1) * $customers->perPage() }}

    </td>

    {{-- NAMA --}}
    <td>

        <div class="fw-semibold">

            {{ $customer->name }}

        </div>

    </td>

    {{-- NO HP --}}
    <td>

        {{ $customer->phone ?? '-' }}

    </td>

    {{-- ALAMAT --}}
    <td>

        @if($customer->address)

            {{ Str::limit($customer->address,40) }}

        @else

            <span class="text-muted">

                -

            </span>

        @endif

    </td>

    {{-- TOTAL ORDER --}}
    <td>

        <span class="badge bg-primary">

            {{ $customer->orders_count }}

        </span>

    </td>

    {{-- AKSI --}}
    <td>

        <a
            href="{{ route('customers.show',$customer->id) }}"
            class="btn btn-sm btn-outline-primary"
            title="Detail">

            <i class="ti ti-eye"></i>

        </a>

    </td>

</tr>

@empty

<tr>

    <td colspan="6">

        <div class="text-center py-5">

            <i
                class="ti ti-users"
                style="font-size:60px;color:#CBD5E1;">

            </i>

            <h5 class="mt-3">

                Belum ada customer

            </h5>

            <div class="text-muted">

                Customer akan muncul setelah melakukan registrasi melalui aplikasi.

            </div>

        </div>

    </td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="card-footer">

    {{ $customers->links() }}

</div>

</div>

@endsection