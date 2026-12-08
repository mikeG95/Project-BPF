
@extends('layouts.pembeli')

@section('title', 'Checkout Pesanan')
@section('page-title', 'Checkout Pesanan')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h3 class="fw-bold">Checkout Pesanan</h3>
        <p class="text-muted mb-0">
            Periksa pesanan sebelum melanjutkan ke pembayaran.
        </p>
    </div>

    {{-- NOTIFIKASI ERROR --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            Periksa kembali data yang kamu masukkan.

            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="row g-4">

        {{-- INFORMASI PEMBELI --}}
        <div class="col-md-7">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-person-circle me-2"></i>
                        Informasi Pembeli
                    </h5>

                    <div class="mb-3">
                        <label class="text-muted small">
                            Nama Pembeli
                        </label>

                        <div class="fw-semibold">
                            {{ Auth::user()->name }}
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="text-muted small">
                            Nomor Telepon
                        </label>

                        <div class="fw-semibold">
                            {{ Auth::user()->nomor_telepon ?? 'Belum diisi di profil' }}
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="text-muted small">
                            Jenis Pembelian
                        </label>

                        <div>
                            @if(($jenisPembelian ?? session('jenis_pembelian')) === 'grosir')
                                <span class="badge bg-primary">
                                    Grosir
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    Eceran
                                </span>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <div>
                        <label class="text-muted small">
                            Metode Pengambilan
                        </label>

                        <div class="fw-semibold">
                            <i class="bi bi-shop me-2 text-primary"></i>
                            Ambil Langsung di Toko
                        </div>

                        <small class="text-muted">
                            Pesanan dapat diambil langsung di toko
                            setelah diproses.
                        </small>
                    </div>

                </div>
            </div>

            {{-- TOMBOL BUAT PESANAN --}}
            <form action="{{ route('pembeli.checkout.store') }}"
                  method="POST">
                @csrf

                <button type="submit"
                        class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-bag-check me-2"></i>
                    Buat Pesanan
                </button>
            </form>

            <a href="{{ route('pembeli.keranjang') }}"
               class="btn btn-outline-secondary w-100 mt-2">
                Kembali ke Keranjang
            </a>

        </div>


        {{-- RINGKASAN BELANJA --}}
        <div class="col-md-5">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-cart3 me-2"></i>
                        Ringkasan Belanja
                    </h5>

                    @foreach($cart as $item)
                        @if($item->produk)

                            <div class="d-flex justify-content-between
                                        align-items-start mb-3">

                                <div class="pe-2">
                                    <strong>
                                        {{ $item->produk->nama_produk }}
                                    </strong>

                                    <div class="text-muted small">
                                        {{ $item->jumlah }} x
                                        Rp{{ number_format(
                                            $item->produk->harga,
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                    </div>

                                    <small class="text-muted">
                                        Kategori:
                                        {{ $item->produk->kategori?->nama_kategori ?? 'Belum ada kategori' }}
                                    </small>
                                </div>

                                <span class="fw-semibold text-nowrap">
                                    Rp{{ number_format(
                                        $item->produk->harga * $item->jumlah,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </span>

                            </div>

                            <hr>

                        @endif
                    @endforeach

                    <div class="d-flex justify-content-between
                                align-items-center">

                        <strong>Total Pembayaran</strong>

                        <h5 class="fw-bold text-primary mb-0">
                            Rp{{ number_format($total, 0, ',', '.') }}
                        </h5>

                    </div>

                    @if(($jenisPembelian ?? session('jenis_pembelian')) === 'grosir')
                        <div class="alert alert-info mt-3 mb-0">
                            <small>
                                <i class="bi bi-info-circle me-1"></i>
                                Pembelian grosir menggunakan pembayaran
                                DP 50% dan pelunasan 50%.
                            </small>
                        </div>
                    @endif

                </div>
            </div>

        </div>

    </div>
</div>
@endsection
