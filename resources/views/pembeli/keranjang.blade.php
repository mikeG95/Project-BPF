@extends('layouts.pembeli')

@section('content')

<div class="container py-4">

    {{-- Judul halaman --}}
    <div class="mb-4">
        <h3 class="fw-bold">Keranjang Belanja</h3>
        <p class="text-muted">Periksa kembali produk yang ingin kamu beli.</p>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($cart->isEmpty())

        {{-- Keranjang kosong --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-cart-x text-muted"
                   style="font-size: 60px;"></i>

                <h5 class="mt-3 fw-bold">Keranjang Kamu Masih Kosong</h5>

                <p class="text-muted">
                    Yuk, cari produk yang kamu butuhkan!
                </p>

                <a href="{{ route('pembeli.produk') }}"
                   class="btn btn-primary">
                    Mulai Belanja
                </a>
            </div>
        </div>

    @else

        <div class="row g-4">

            {{-- Daftar produk --}}
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">
                            Daftar Produk ({{ $cart->count() }})
                        </h5>
                    </div>

                    <div class="card-body">

                        @foreach($cart as $item)

                            @if($item->produk)

                                <div class="row align-items-center py-3 border-bottom">

                                    {{-- Informasi produk --}}
                                    <div class="col-md-5 mb-3 mb-md-0">

                                        <h6 class="fw-bold mb-1">
                                            {{ $item->produk->nama_produk }}
                                        </h6>

                                        <small class="text-muted">
                                            {{ $item->produk->kategori?->nama_kategori ?? 'Belum ada kategori' }}
                                        </small>

                                        <div class="text-primary fw-bold mt-2">
                                            Rp{{ number_format($item->produk->harga, 0, ',', '.') }}
                                        </div>

                                    </div>

                                    {{-- Form jumlah --}}
                                    <div class="col-md-4 mb-3 mb-md-0">

                                        <form action="{{ route('pembeli.keranjang.update', $item->produk_id) }}"
                                              method="POST"
                                              class="d-flex align-items-center gap-2">

                                            @csrf
                                            @method('PUT')

                                            <input type="number"
                                                   name="jumlah"
                                                   value="{{ $item->jumlah }}"
                                                   min="1"
                                                   max="{{ $item->produk->stok }}"
                                                   class="form-control"
                                                   style="width: 85px;"
                                                   required>

                                            <button type="submit"
                                                    class="btn btn-outline-primary btn-sm">
                                                Update
                                            </button>

                                        </form>

                                        <small class="text-muted">
                                            Stok: {{ $item->produk->stok }}
                                        </small>

                                    </div>

                                    {{-- Subtotal dan hapus --}}
                                    <div class="col-md-3 text-md-end">

                                        <div class="fw-bold mb-2">
                                            Rp{{ number_format($item->produk->harga * $item->jumlah, 0, ',', '.') }}
                                        </div>

                                        <form action="{{ route('pembeli.keranjang.remove', $item->produk_id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-outline-danger btn-sm">
                                                <i class="bi bi-trash"></i>
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </div>

                            @endif

                        @endforeach

                    </div>

                </div>

            </div>

            {{-- Ringkasan belanja --}}
            <div class="col-lg-4">

                <div class="card border-0 shadow-sm">

                    <div class="card-body">

                        <h5 class="fw-bold mb-3">
                            Ringkasan Belanja
                        </h5>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Total Produk</span>
                            <span>{{ $cart->sum('jumlah') }} item</span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold">Total Harga</span>

                            <h5 class="text-primary fw-bold">
                                Rp{{ number_format($total, 0, ',', '.') }}
                            </h5>
                        </div>

                        <a href="{{ route('pembeli.checkout') }}"
                           class="btn btn-success w-100">
                            <i class="bi bi-bag-check"></i>
                            Lanjut Checkout
                        </a>

                        <a href="{{ route('pembeli.produk') }}"
                           class="btn btn-outline-primary w-100 mt-2">
                            Lanjut Belanja
                        </a>

                    </div>

                </div>

            </div>

        </div>

    @endif

</div>

@endsection
