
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

        <!-- Logo / Brand -->
        <a class="navbar-brand fw-bold" href="{{ url('/pembeli') }}">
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
                    <a class="nav-link" href="{{ url('/pembeli') }}">
                        <i class="bi bi-house-door"></i>
                        Beranda
                    </a>
                </li>

                <!-- Produk -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/pembeli/produk') }}">
                        <i class="bi bi-box-seam"></i>
                        Produk
                    </a>
                </li>

                <!-- Pesanan Saya -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('pembeli.riwayat') }}">
                        <i class="bi bi-receipt"></i>
                        Pesanan Saya
                    </a>
                </li>

                <!-- Keranjang -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('pembeli.keranjang') }}">
                        <i class="bi bi-cart3"></i>
                        Keranjang
                    </a>
                </li>

                <!-- Logout -->
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-box-arrow-right"></i>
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
            © 2026 Bangun Jaya. All Rights Reserved.
        </small>

    </div>

</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
