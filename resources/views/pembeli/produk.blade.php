
@extends('layouts.pembeli')

@section('content')

<div class="container py-4">

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

untuk kode ini ditambahkan kemana

    <h3 class="mb-2">Katalog Produk</h3>
    <p class="text-muted">Temukan kebutuhan bangunan Anda.</p>

    <div class="row g-4 mt-2">

        @forelse($produks as $produk)
            <div class="col-md-4 col-lg-3">
                <div class="card h-100 shadow-sm">

                    <div class="card-body">

                        <span class="badge bg-secondary mb-2">
                            {{ $produk->kategori }}
                        </span>

                        <h5 class="card-title">
                            {{ $produk->nama_produk }}
                        </h5>

                        <h6 class="text-primary">
                            Rp{{ number_format($produk->harga, 0, ',', '.') }}
                        </h6>

                        <p class="text-muted small">
                            {{ $produk->deskripsi ?? 'Tidak ada deskripsi.' }}
                        </p>

                        <p class="small">
                            Stok tersedia: {{ $produk->stok }}
                        </p>

                        {{-- Tombol Tambah ke Keranjang --}}
                        @if($produk->stok > 0)

                            <form action="{{ route('pembeli.keranjang.add', $produk->id) }}"
                                  method="POST">
                                @csrf

                                <input type="hidden" name="jumlah" value="1">

                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-cart-plus"></i>
                                    Tambah ke Keranjang
                                </button>
                            </form>

                        @else

                            <button class="btn btn-secondary w-100" disabled>
                                Stok Habis
                            </button>

                        @endif

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info">
                    Belum ada produk yang tersedia.
                </div>
            </div>

        @endforelse

    </div>
</div>
@endsection
