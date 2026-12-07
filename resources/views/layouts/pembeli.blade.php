
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - Bangun Jaya</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('css/toko.css') }}" rel="stylesheet">

    <style>
        /* TOMBOL MODE BELANJA */
        .btn-mode-belanja {
            border: none;
            border-radius: 50px;
            padding: 7px 14px;
            font-size: 12px;
            font-weight: 700;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .btn-mode-belanja:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        .mode-eceran {
            background: #dbeafe;
            color: #17365D;
        }

        .mode-grosir {
            background: #fbbf24;
            color: #78350f;
        }

        .mode-icon {
            font-size: 20px;
        }

        /* STATUS MODE */
        .status-mode {
            font-size: 11px;
            font-weight: 700;
            border-radius: 20px;
            padding: 5px 10px;
        }

        @media (max-width: 991px) {
            .navbar-nav .nav-item {
                margin-top: 5px;
                margin-bottom: 5px;
            }

            .btn-mode-belanja {
                width: fit-content;
            }
        }
    </style>

</head>

<body>

    @php
        $modeBelanja = session('jenis_pembelian');
    @endphp

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm"
        style="background:#17365D;">

        <div class="container">

            <!-- LOGO -->
            <a class="navbar-brand fw-bold" href="{{ route('pembeli.home') }}">
                <i class="bi bi-buildings"></i>
                BANGUN JAYA
            </a>

            <!-- NAVBAR TOGGLE -->
            <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarToko"
                aria-controls="navbarToko"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <!-- NAVBAR MENU -->
            <div class="collapse navbar-collapse" id="navbarToko">

                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                    <!-- BERANDA -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pembeli.home') ? 'active fw-bold' : '' }}"
                            href="{{ route('pembeli.home') }}">

                            <i class="bi bi-house-door me-1"></i>
                            Beranda

                        </a>
                    </li>


                    <!-- PRODUK -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('pembeli/produk*') ? 'active fw-bold' : '' }}"
                            href="{{ url('/pembeli/produk') }}">

                            <i class="bi bi-box-seam me-1"></i>
                            Produk

                        </a>
                    </li>


                    <!-- PESANAN SAYA -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pembeli.riwayat*') ? 'active fw-bold' : '' }}"
                            href="{{ route('pembeli.riwayat') }}">

                            <i class="bi bi-receipt me-1"></i>
                            Pesanan Saya

                        </a>
                    </li>


                    <!-- TOGGLE MODE ECERAN / GROSIR -->
                    <li class="nav-item">

                        @if($modeBelanja)

                            <form action="{{ route('pembeli.pilih-jenis-pembelian') }}"
                                method="POST"
                                onsubmit="return confirm('Apakah kamu yakin ingin mengganti mode belanja?')">

                                @csrf

                                <input type="hidden"
                                    name="jenis_pembelian"
                                    value="{{ $modeBelanja == 'grosir' ? 'eceran' : 'grosir' }}">

                                <button type="submit"
                                    class="btn-mode-belanja {{ $modeBelanja == 'grosir' ? 'mode-grosir' : 'mode-eceran' }}">

                                    <i class="bi {{ $modeBelanja == 'grosir' ? 'bi-toggle-on' : 'bi-toggle-off' }} mode-icon"></i>

                                    <span>
                                        MODE {{ strtoupper($modeBelanja) }}
                                    </span>

                                </button>

                            </form>

                        @else

                            <a href="{{ route('pembeli.home') }}"
                                class="btn btn-sm btn-light rounded-pill fw-bold">

                                <i class="bi bi-toggles me-1"></i>
                                PILIH MODE

                            </a>

                        @endif

                    </li>


                    <!-- PROFIL SAYA DENGAN FOTO PENGGUNA -->
                    <li class="nav-item">

                        <a href="{{ route('pembeli.profil') }}"
                            class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('pembeli.profil*') ? 'active fw-bold' : '' }}">

                            @if(auth()->check() && auth()->user()->foto_profil)

                                <img
                                    src="{{ asset('storage/' . auth()->user()->foto_profil) }}"
                                    alt="Foto Profil"
                                    class="rounded-circle border border-2 border-light"
                                    style="width:34px;height:34px;object-fit:cover;">

                            @else

                                <div class="rounded-circle bg-light text-primary d-flex align-items-center justify-content-center"
                                    style="width:34px;height:34px;">

                                    <i class="bi bi-person-fill fs-5"></i>

                                </div>

                            @endif

                            <span>Profil Saya</span>

                        </a>

                    </li>


                    <!-- KERANJANG -->
                    <li class="nav-item">

                        <a class="nav-link {{ request()->routeIs('pembeli.keranjang') ? 'active fw-bold' : '' }}"
                            href="{{ route('pembeli.keranjang') }}">

                            <i class="bi bi-cart3 me-1"></i>
                            Keranjang

                        </a>

                    </li>


                    <!-- LOGOUT -->
                    <li class="nav-item">

                        <form action="{{ route('logout') }}" method="POST">

                            @csrf

                            <button type="submit" class="btn btn-danger btn-sm">

                                <i class="bi bi-box-arrow-right me-1"></i>
                                Logout

                            </button>

                        </form>

                    </li>

                </ul>

            </div>

        </div>

    </nav>


    <!-- NOTIFIKASI PERUBAHAN MODE -->
    @if(session('success'))

        <div class="container mt-3">

            <div class="alert alert-success alert-dismissible fade show shadow-sm"
                role="alert">

                <i class="bi bi-check-circle-fill me-2"></i>

                {{ session('success') }}

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
                </button>

            </div>

        </div>

    @endif


    <!-- STATUS MODE BELANJA -->
    @if($modeBelanja)

        <div class="container mt-3">

            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2
                p-3 rounded-3
                {{ $modeBelanja == 'grosir' ? 'bg-warning-subtle' : 'bg-primary-subtle' }}">

                <div class="d-flex align-items-center gap-2">

                    <i class="bi {{ $modeBelanja == 'grosir' ? 'bi-box-seam' : 'bi-cart-check' }} fs-4
                        {{ $modeBelanja == 'grosir' ? 'text-warning-emphasis' : 'text-primary' }}"></i>

                    <div>

                        <div class="fw-bold">
                            Mode Belanja: {{ strtoupper($modeBelanja) }}
                        </div>

                        <small class="text-secondary">

                            @if($modeBelanja == 'grosir')
                                Kamu sedang menggunakan mode pembelian grosir.
                            @else
                                Kamu sedang menggunakan mode pembelian eceran.
                            @endif

                        </small>

                    </div>

                </div>

                <span class="status-mode
                    {{ $modeBelanja == 'grosir' ? 'bg-warning text-dark' : 'bg-primary text-white' }}">

                    MODE {{ strtoupper($modeBelanja) }}

                </span>

            </div>

        </div>

    @endif


    <!-- CONTENT -->
    <main>

        @yield('content')

    </main>


    <!-- FOOTER -->
    <footer class="text-white mt-5 py-4"
        style="background:#17365D;">

        <div class="container text-center">

            <h5 class="fw-bold">
                BANGUN JAYA
            </h5>

            <p class="mb-1">
                Solusi kebutuhan bahan bangunan Anda.
            </p>

            <small>
                © {{ date('Y') }} Bangun Jaya. All Rights Reserved.
            </small>

        </div>

    </footer>


    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
