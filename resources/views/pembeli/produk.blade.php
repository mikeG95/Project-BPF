
@extends('layouts.pembeli')

@section('content')

<div class="container py-4">

    {{-- Notifikasi --}}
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

    {{-- Judul halaman --}}
    <h3 class="mb-2">Katalog Produk</h3>
    <p class="text-muted">Temukan kebutuhan bangunan Anda.</p>

    {{-- Informasi mode belanja --}}
    @if(session('jenis_pembelian') === 'grosir')
        <div class="alert alert-info">
            <i class="bi bi-info-circle-fill me-2"></i>
            <strong>Mode Grosir Aktif</strong>
            <p class="mb-0">
                Pembelian setiap produk harus dalam kelipatan 5.
                Contoh: 5, 10, 15, dan seterusnya.
            </p>
        </div>
    @else
        <div class="alert alert-secondary">
            <i class="bi bi-bag me-2"></i>
            <strong>Mode Eceran Aktif</strong>
            <p class="mb-0">
                Anda bebas menentukan jumlah pembelian sesuai stok tersedia.
            </p>
        </div>
    @endif

    {{-- Daftar produk --}}
    <div class="row g-4 mt-2">

        @forelse($produks as $produk)

            <div class="col-md-4 col-lg-3">
                <div class="card h-100 shadow-sm">

                    <div class="card-body">

                        <span class="badge bg-secondary mb-2">
                            {{ $produk->kategori?->nama_kategori ?? 'Belum ada kategori' }}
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

                            @if(session('jenis_pembelian') === 'grosir' && $produk->stok < 5)

                                <button class="btn btn-secondary w-100" disabled>
                                    Stok Tidak Mencukupi untuk Grosir
                                </button>

                            @else

                                <form action="{{ route('pembeli.keranjang.add', $produk->id) }}"
                                      method="POST">

                                    @csrf

                                    <div class="mb-2">
                                        <label class="form-label small fw-bold">
                                            Jumlah Pembelian
                                        </label>

                                        <input type="number"
                                               name="jumlah"
                                               class="form-control"
                                               value="{{ session('jenis_pembelian') === 'grosir' ? 5 : 1 }}"
                                               min="{{ session('jenis_pembelian') === 'grosir' ? 5 : 1 }}"
                                               step="{{ session('jenis_pembelian') === 'grosir' ? 5 : 1 }}"
                                               max="{{ $produk->stok }}"
                                               required>
                                    </div>

                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-cart-plus"></i>
                                        Tambah ke Keranjang
                                    </button>

                                </form>

                            @endif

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
