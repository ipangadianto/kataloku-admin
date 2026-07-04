{{-- =========================================================
    LOGO
========================================================= --}}

<div class="kk-brand">

    <img
        src="{{ asset('images/logo.png') }}"
        alt="Kataloku"
        class="kk-logo">

</div>

{{-- =========================================================
    MENU
========================================================= --}}

<nav class="kk-menu">

    {{-- DASHBOARD --}}
    <a href="{{ route('dashboard') }}"
       class="kk-menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">

        <i class="ti ti-home"></i>

        <span>Dashboard</span>

    </a>

    {{-- MASTER DATA --}}
    <div class="kk-menu-title">

        MASTER DATA

    </div>

    <a href="{{ route('products.index') }}"
       class="kk-menu-item {{ request()->routeIs('products.*') ? 'active' : '' }}">

        <i class="ti ti-package"></i>

        <span>Produk</span>

    </a>

    <a href="{{ route('settings.banners.index') }}"
       class="kk-menu-item {{ request()->routeIs('settings.banners.*') ? 'active' : '' }}">

        <i class="ti ti-photo"></i>

        <span>Banner</span>

    </a>

    <a
    href="{{ route('customers.index') }}"
    class="kk-menu-item {{ request()->routeIs('customers.*') ? 'active' : '' }}">

    <i class="ti ti-users"></i>

    <span>Customer</span>

    </a>

    {{-- TRANSAKSI --}}
    <div class="kk-menu-title">

        TRANSAKSI

    </div>

    <a
    href="{{ route('orders.index') }}"
    class="kk-menu-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">

    <i class="ti ti-shopping-cart"></i>

    <span>Pesanan</span>

</a>

    {{-- LAPORAN --}}
    <div class="kk-menu-title">

        LAPORAN

    </div>

    <a
    href="{{ route('reports.sales') }}"
    class="kk-menu-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">

    <i class="ti ti-chart-bar"></i>

    <span>Penjualan</span>

    </a>

    {{-- PENGATURAN --}}
    <div class="kk-menu-title">

        PENGATURAN

    </div>

    <a
    href="{{ route('settings.general') }}"
    class="kk-menu-item {{ request()->routeIs('settings.general') ? 'active' : '' }}">

    <i class="ti ti-settings"></i>

    <span>

        Pengaturan

    </span>

</a>

</nav>

{{-- =========================================================
    FOOTER
========================================================= --}}

<div class="kk-sidebar-footer">

    <div class="text-center mb-3">

        <small class="text-muted">

            Kataloku v1.0

        </small>

    </div>

    <form action="{{ route('logout') }}" method="POST">

        @csrf

        <button
            type="submit"
            class="btn btn-outline-danger w-100">

            <i class="ti ti-logout"></i>

            Logout

        </button>

    </form>

</div>