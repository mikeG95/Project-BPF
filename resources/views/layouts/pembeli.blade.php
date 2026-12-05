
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
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark"
        style="background:#17365D;">

        <div class="container">

            <!-- Logo -->
            <a class="navbar-brand fw-bold" href="{{ route('pembeli.home') }}">
                <i class="bi bi-buildings"></i>
                BANGUN JAYA
            </a>

            <!-- Navbar Toggle -->
            <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarToko"
                aria-controls="navbarToko"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Menu -->
            <div class="collapse navbar-collapse" id="navbarToko">

                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                    <!-- Beranda -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pembeli.home') ? 'active fw-bold' : '' }}"
                            href="{{ route('pembeli.home') }}">
                            <i class="bi bi-house-door me-1"></i>
                            Beranda
                        </a>
                    </li>

                    <!-- Produk -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('pembeli/produk*') ? 'active fw-bold' : '' }}"
                            href="{{ url('/pembeli/produk') }}">
                            <i class="bi bi-box-seam me-1"></i>
                            Produk
                        </a>
                    </li>

                    <!-- Pesanan Saya -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pembeli.riwayat') ? 'active fw-bold' : '' }}"
                            href="{{ route('pembeli.riwayat') }}">
                            <i class="bi bi-receipt me-1"></i>
                            Pesanan Saya
                        </a>
                    </li>

                    <!-- Profil Saya dengan Foto Pengguna -->
                    <li class="nav-item">
                        <a href="{{ route('pembeli.profil') }}"
                            class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('pembeli.profil*') ? 'active fw-bold' : '' }}">

                            @if(auth()->check() && auth()->user()->foto_profil)

                                <img
                                    src="{{ asset('storage/' . auth()->user()->foto_profil) }}"
                                    alt="Foto Profil"
                                    class="rounded-circle border border-2 border-light"
                                    style="width: 34px; height: 34px; object-fit: cover;"
                                >

                            @else

                                <div class="rounded-circle bg-light text-primary d-flex align-items-center justify-content-center"
                                    style="width: 34px; height: 34px;">

                                    <i class="bi bi-person-fill fs-5"></i>

                                </div>

                            @endif

                            <span>Profil Saya</span>

                        </a>
                    </li>

                    <!-- Keranjang -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pembeli.keranjang') ? 'active fw-bold' : '' }}"
                            href="{{ route('pembeli.keranjang') }}">
                            <i class="bi bi-cart3 me-1"></i>
                            Keranjang
                        </a>
                    </li>

                    <!-- Logout -->
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-box-arrow-right me-1"></i>
                                Logout
                            </button>
                        </form>
                    </li>

                </ul>

            </div>
        </div>
    </nav>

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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
