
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

<div class="sidebar no-print">
    <div class="brand">
        <i class="bi bi-buildings"></i> BANGUN JAYA
    </div>

    <small class="text-white-50 px-3">MENU PEMILIK</small>

    <a href="{{ url('/owner') }}" class="active">
        <i class="bi bi-grid me-2"></i> Dashboard
    </a>

    <a href="#">
        <i class="bi bi-box-seam me-2"></i> Data Barang
    </a>

    <a href="#">
        <i class="bi bi-people me-2"></i> Data Pengguna
    </a>

    <a href="#">
        <i class="bi bi-cart me-2"></i> Transaksi
    </a>

    <a href="#">
        <i class="bi bi-wallet2 me-2"></i> Pembayaran
    </a>

    <a href="{{ route('owner.stok-masuk.index') }}">
        <i class="bi bi-box-seam"></i> Riwayat Barang Masuk
    </a>

    <a href="{{ route('owner.laporan.index') }}">
        <i class="bi bi-file-earmark-bar-graph"></i>
        <span>Laporan Penjualan</span>
    </a>

    <hr class="border-light">

    <form action="{{ route('logout') }}" method="POST">
    @csrf

    <button type="submit" class="btn btn-danger">
        Logout
    </button>
</form>
</div>

<div class="main-content">
<div class="topbar no-print d-flex justify-content-between align-items-center">        <div>
            <h5 class="fw-bold mb-0">@yield('page-title')</h5>
            <small class="text-secondary">Panel Pemilik Toko</small>
        </div>

        <div>
            <i class="bi bi-person-circle fs-4 me-2"></i>
            <span class="fw-semibold">Pemilik</span>
        </div>
    </div>

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
