
@extends('layouts.pembeli')

@section('title', 'Beranda')

@section('content')

@php
    $modeBelanja = session('jenis_pembelian');
@endphp

<!-- HERO SECTION -->
<section class="py-5" style="background:#EAF0F7;">

    <div class="container">
        <div class="row align-items-center g-4">

            <div class="col-md-6">

                <span class="badge bg-warning text-dark mb-3">
                    Toko Bangunan Terpercaya
                </span>

                <h1 class="fw-bold display-5"
                    style="color:#17365D;">
                    Bangun Rumah Impian Bersama Kami
                </h1>

                <p class="text-secondary mt-3">
                    Temukan berbagai kebutuhan bahan bangunan
                    dengan harga terbaik dan kualitas terpercaya.
                </p>

                <a href="{{ url('/pembeli/produk') }}"
                   class="btn btn-orange btn-lg mt-3">
                    Belanja Sekarang
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

            <div class="col-md-6 text-center">

                <img
                    src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=900"
                    class="img-fluid rounded-4 shadow"
                    alt="Material dan konstruksi bangunan"
                    style="max-height:350px; object-fit:cover;">

            </div>

        </div>
    </div>

</section>


<!-- STATUS MODE BELANJA -->
<section class="container mt-4">

    @if($modeBelanja)

        <div class="alert {{ $modeBelanja == 'grosir' ? 'alert-warning' : 'alert-primary' }} d-flex align-items-center justify-content-between flex-wrap gap-2">

            <div>
                <i class="bi {{ $modeBelanja == 'grosir' ? 'bi-box-seam' : 'bi-cart3' }} fs-4 me-2"></i>

                <strong>
                    Kamu sedang berbelanja dengan mode
                    {{ strtoupper($modeBelanja) }}
                </strong>

                <div class="small mt-1">
                    @if($modeBelanja == 'grosir')
                        Mode grosir dipilih. Ketentuan minimum pembelian akan diterapkan saat fitur grosir diaktifkan.
                    @else
                        Mode eceran dipilih. Pembayaran penuh 100% berlaku pada ketentuan eceran.
                    @endif
                </div>
            </div>

            <span class="badge {{ $modeBelanja == 'grosir' ? 'bg-warning text-dark' : 'bg-primary' }} px-3 py-2">
                MODE {{ strtoupper($modeBelanja) }}
            </span>

        </div>

    @endif

</section>


<!-- KATEGORI -->
<section class="container py-5">

    <div class="d-flex justify-content-between mb-4">
        <h3 class="fw-bold">Kategori Produk</h3>
    </div>

    <div class="row g-3">

        @foreach ([
            ['Semen', 'bi-bricks'],
            ['Cat', 'bi-paint-bucket'],
            ['Besi', 'bi-tools'],
            ['Kayu', 'bi-tree'],
            ['Pipa', 'bi-water'],
            ['Peralatan', 'bi-hammer']
        ] as $kategori)

        <div class="col-6 col-md-2">

            <div class="content-card text-center py-4">

                <i class="bi {{ $kategori[1] }} fs-1"
                   style="color:#F59E0B;"></i>

                <h6 class="fw-bold mt-3 mb-0">
                    {{ $kategori[0] }}
                </h6>

            </div>

        </div>

        @endforeach

    </div>

</section>


<!-- PRODUK -->
<section class="container pb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold">Produk Pilihan</h3>

        <a href="{{ url('/pembeli/produk') }}"
           class="text-decoration-none">
            Lihat Semua
        </a>

    </div>

    <div class="row g-4">

        @php
            $produk = [
                [
                    'nama' => 'Semen Portland',
                    'harga' => 'Rp65.000',
                    'satuan' => 'Sak',
                    'gambar' => 'photo-1513467655676-561b7d489a88'
                ],
                [
                    'nama' => 'Cat Tembok',
                    'harga' => 'Rp125.000',
                    'satuan' => 'Kaleng',
                    'gambar' => 'photo-1562259949-e8e7689d7828'
                ],
                [
                    'nama' => 'Besi Beton',
                    'harga' => 'Rp85.000',
                    'satuan' => 'Batang',
                    'gambar' => 'photo-1504917595217-d4dc5ebe6122'
                ],
                [
                    'nama' => 'Kayu Bangunan',
                    'harga' => 'Rp45.000',
                    'satuan' => 'Batang',
                    'gambar' => 'photo-1513467655676-561b7d489a88'
                ]
            ];
        @endphp

        @foreach ($produk as $item)

        <div class="col-6 col-md-3">

            <div class="card product-card shadow-sm">

                <img
                    src="https://images.unsplash.com/{{ $item['gambar'] }}?w=500"
                    class="card-img-top"
                    alt="{{ $item['nama'] }}">

                <div class="card-body">

                    <h6 class="fw-bold">
                        {{ $item['nama'] }}
                    </h6>

                    <p class="text-secondary small mb-2">
                        Per {{ $item['satuan'] }}
                    </p>

                    <h5 class="fw-bold"
                        style="color:#F59E0B;">
                        {{ $item['harga'] }}
                    </h5>

                    <a href="{{ route('pembeli.produk') }}"
                       class="btn btn-outline-primary w-100 btn-sm mt-2">
                        Lihat Detail
                    </a>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</section>


<!-- MODAL PILIH JENIS PEMBELIAN -->
@if(!$modeBelanja)

<div class="modal fade"
     id="modalJenisPembelian"
     tabindex="-1"
     data-bs-backdrop="static"
     data-bs-keyboard="false">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow rounded-4">

            <div class="modal-header border-0 pb-0">

                <div>
                    <h4 class="fw-bold mb-1">
                        Selamat Datang di Bangun Jaya!
                    </h4>

                    <p class="text-secondary mb-0">
                        Pilih jenis pembelian sebelum mulai berbelanja.
                    </p>
                </div>

            </div>

            <div class="modal-body pt-4">

                <div class="row g-3">

                    <!-- ECERAN -->
                    <div class="col-6">

                        <form action="{{ route('pembeli.pilih-jenis-pembelian') }}"
                              method="POST">

                            @csrf

                            <input type="hidden"
                                   name="jenis_pembelian"
                                   value="eceran">

                            <button type="submit"
                                    class="btn btn-outline-primary w-100 p-3 rounded-4 h-100">

                                <i class="bi bi-cart3 fs-1"></i>

                                <h5 class="fw-bold mt-3">
                                    Eceran
                                </h5>

                                <p class="small mb-2">
                                    Pembelian satuan atau jumlah kecil.
                                </p>

                                <span class="badge bg-success">
                                    Bayar 100%
                                </span>

                            </button>

                        </form>

                    </div>


                    <!-- GROSIR -->
                    <div class="col-6">

                        <form action="{{ route('pembeli.pilih-jenis-pembelian') }}"
                              method="POST">

                            @csrf

                            <input type="hidden"
                                   name="jenis_pembelian"
                                   value="grosir">

                            <button type="submit"
                                    class="btn btn-outline-warning w-100 p-3 rounded-4 h-100">

                                <i class="bi bi-box-seam fs-1"></i>

                                <h5 class="fw-bold mt-3">
                                    Grosir
                                </h5>

                                <p class="small mb-2">
                                    Pembelian dalam jumlah besar.
                                </p>

                                <span class="badge bg-warning text-dark">
                                    DP 50%
                                </span>

                            </button>

                        </form>

                    </div>

                </div>

                <p class="text-secondary text-center small mt-3 mb-0">
                    Kamu dapat mengganti mode belanja melalui header.
                </p>

            </div>

        </div>

    </div>

</div>

@endif


<!-- NOTIFIKASI -->
@if(session('success'))

<div class="toast-container position-fixed bottom-0 end-0 p-3"
     style="z-index:1100;">

    <div id="notifikasiMode"
         class="toast align-items-center text-bg-success border-0"
         role="alert">

        <div class="d-flex">

            <div class="toast-body">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
            </div>

            <button type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast">
            </button>

        </div>

    </div>

</div>

@endif


<!-- SCRIPT MODAL DAN NOTIFIKASI -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Modal pilihan pembelian
    const modalElement = document.getElementById('modalJenisPembelian');

    if (modalElement && typeof bootstrap !== 'undefined') {

        const modal = new bootstrap.Modal(modalElement);

        modal.show();

    }

    // Toast notifikasi
    const toastElement = document.getElementById('notifikasiMode');

    if (toastElement && typeof bootstrap !== 'undefined') {

        const toast = new bootstrap.Toast(toastElement);

        toast.show();

    }

});
</script>

@endsection
