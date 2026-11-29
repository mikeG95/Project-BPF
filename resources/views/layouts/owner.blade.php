
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - Kulim Sejahtera</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/toko.css') }}" rel="stylesheet">

    <style>
        .owner-layout {
            min-height: 100vh;
            background: #f3f5f8;
        }

        .owner-layout .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: #172b4d;
            padding: 24px 16px;
            overflow-y: auto;
            z-index: 1000;
            color: white;
        }

        .owner-layout .brand {
            font-size: 19px;
            font-weight: 800;
            letter-spacing: .5px;
            padding: 0 12px;
            margin-bottom: 35px;
        }

        .owner-layout .brand i {
            color: #f59e0b;
            margin-right: 8px;
        }

        .owner-layout .menu-label {
            display: block;
            padding: 0 12px;
            margin-bottom: 12px;
            font-size: 11px;
            letter-spacing: 1.2px;
            color: #aab8cc;
        }

        .owner-layout .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 6px;
            color: #d5deeb;
            text-decoration: none;
            border-radius: 9px;
            transition: .2s;
            font-size: 14px;
        }

        .owner-layout .sidebar a i {
            font-size: 18px;
        }

        .owner-layout .sidebar a:hover,
        .owner-layout .sidebar a.active {
            background: #29466f;
            color: #ffffff;
        }

        .owner-layout .sidebar a.active {
            border-left: 4px solid #f59e0b;
            font-weight: 600;
        }

        .owner-layout .sidebar hr {
            border-color: #536780;
            margin: 24px 8px;
        }

        .owner-layout .logout-btn {
            width: 100%;
            padding: 11px;
            border: none;
            border-radius: 9px;
            font-weight: 600;
        }

        .owner-layout .main-content {
            margin-left: 260px;
            min-height: 100vh;
            padding: 0 28px 30px;
        }

        .owner-layout .topbar {
            min-height: 85px;
            background: #ffffff;
            margin: 0 -28px 28px;
            padding: 16px 28px;
            border-bottom: 1px solid #e8edf3;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .owner-layout .topbar h5 {
            color: #172b4d;
        }

        .owner-layout .profile-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e9eff8;
            color: #172b4d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        @media (max-width: 768px) {
            .owner-layout .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .owner-layout .brand {
                margin-bottom: 20px;
            }

            .owner-layout .main-content {
                margin-left: 0;
                padding: 0 15px 25px;
            }

            .owner-layout .topbar {
                margin: 0 -15px 20px;
                padding: 15px;
            }
        }
    </style>
</head>

<body class="owner-layout">

<div class="sidebar no-print">

    <div class="brand">
        <i class="bi bi-buildings"></i>
        KULIM SEJAHTERA
    </div>

    <small class="menu-label">MENU UTAMA</small>

    <a href="{{ url('/owner') }}"
       class="{{ request()->is('owner') ? 'active' : '' }}">
        <i class="bi bi-grid"></i>
        Dashboard
    </a>

    <a href="{{ route('owner.produk.index') }}"
       class="{{ request()->routeIs('owner.produk.*') ? 'active' : '' }}">
        <i class="bi bi-box-seam"></i>
        Data Barang
    </a>

    <a href="{{ route('owner.transaksi.index') }}"
       class="{{ request()->routeIs('owner.transaksi.*') ? 'active' : '' }}">
        <i class="bi bi-receipt"></i>
        Transaksi
    </a>

    <a href="{{ route('owner.stok-masuk.index') }}"
       class="{{ request()->routeIs('owner.stok-masuk.*') ? 'active' : '' }}">
        <i class="bi bi-box-arrow-in-down"></i>
        Riwayat Barang Masuk
    </a>

    <a href="{{ route('owner.laporan.index') }}"
       class="{{ request()->routeIs('owner.laporan.*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-bar-graph"></i>
        Laporan Penjualan
    </a>

    <hr>

    <small class="menu-label">AKUN</small>

    <div class="px-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <div class="profile-icon">
                <i class="bi bi-person"></i>
            </div>

            <div>
                <div class="fw-semibold">
                    {{ auth()->user()->name ?? 'Pemilik' }}
                </div>
                <small class="text-white-50">Pemilik Toko</small>
            </div>
        </div>
    </div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger logout-btn">
            <i class="bi bi-box-arrow-right me-2"></i>
            Logout
        </button>
    </form>

</div>

<div class="main-content">

    <div class="topbar no-print">
        <div>
            <h5 class="fw-bold mb-1">
                @yield('page-title', 'Dashboard')
            </h5>
            <small class="text-secondary">
                Panel Pengelolaan Toko Bangunan Kulim Sejahtera
            </small>
        </div>

        <div class="d-flex align-items-center gap-2">
            <div class="profile-icon">
                <i class="bi bi-person-circle"></i>
            </div>
            <span class="fw-semibold">
                {{ auth()->user()->name ?? 'Pemilik' }}
            </span>
        </div>
    </div>

    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
