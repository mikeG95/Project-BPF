@extends('layouts.pembeli')

@section('content')
<div class="container py-4">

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

