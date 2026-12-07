<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - Bangun Jaya</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/toko.css') }}" rel="stylesheet">
</head>

<body>

    <div class="sidebar">

        {{-- BRAND --}}
        <div class="brand">
            <i class="bi bi-buildings"></i> BANGUN JAYA
        </div>

        <small class="text-white-50 px-3">MENU PETUGAS</small>

        {{-- DASHBOARD --}}
        <a href="{{ route('petugas.dashboard') }}"
           class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid me-2"></i>
            Dashboard
        </a>

        {{-- DATA BARANG --}}
        <a href="{{ route('petugas.barang.index') }}"
           class="{{ request()->routeIs('petugas.barang.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam me-2"></i>
            Data Barang
        </a>

        {{-- KATEGORI BARANG --}}
        <a href="{{ route('petugas.kategori.index') }}"
           class="{{ request()->routeIs('petugas.kategori.*') ? 'active' : '' }}">
            <i class="bi bi-tags me-2"></i>
            Kategori Barang
        </a>

        {{-- DATA PELANGGAN --}}
        <a href="{{ route('petugas.dashboard') }}"
           class="{{ request()->routeIs('petugas.pelanggan.*') ? 'active' : '' }}">
            <i class="bi bi-people me-2"></i>
            Data Pelanggan
        </a>

        {{-- TRANSAKSI --}}
        <a href="{{ route('petugas.pesanan.index') }}"
           class="{{ request()->routeIs('petugas.pesanan.index') || request()->routeIs('petugas.pesanan.show') ? 'active' : '' }}">
            <i class="bi bi-cart-check me-2"></i>
            Transaksi
        </a>

        {{-- PEMBAYARAN --}}
        <a href="{{ route('petugas.pesanan.index') }}"
           class="{{ request()->routeIs('petugas.pesanan.pembayaran*') ? 'active' : '' }}">
            <i class="bi bi-wallet2 me-2"></i>
            Pembayaran
        </a>

        <hr class="border-light">

        {{-- LOGOUT --}}
        <form action="{{ route('logout') }}" method="POST" class="px-3">
            @csrf

            <button type="submit" class="btn btn-danger w-100">
                <i class="bi bi-box-arrow-right me-2"></i>
                Logout
            </button>
        </form>

    </div>

    <div class="main-content">

        <div class="topbar d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">@yield('page-title')</h5>

            <div>
                <i class="bi bi-person-circle fs-4 me-2"></i>
                <span>Petugas Toko</span>
            </div>
        </div>

        @yield('content')

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
