
@extends('layouts.petugas')

@section('title', 'Detail Kategori')
@section('page-title', 'Detail Kategori')

@section('content')

<div class="container-fluid py-3">

    <div class="mb-3">
        <a href="{{ route('petugas.kategori.index') }}"
           class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    <div class="mb-4">
        <h4 class="fw-bold">
            {{ $kategori->nama_kategori }}
        </h4>

        <p class="text-secondary">
            Daftar barang dalam kategori ini.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Daftar Barang</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($produks as $produk)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    {{ $produk->nama_produk }}
                                </td>

                                <td>
                                    Rp{{ number_format($produk->harga, 0, ',', '.') }}
                                </td>

                                <td>{{ $produk->stok }}</td>

                                <td>
                                    @if($produk->stok <= 0)
                                        <span class="badge bg-danger">Habis</span>
                                    @elseif($produk->stok <= 10)
                                        <span class="badge bg-warning text-dark">Menipis</span>
                                    @else
                                        <span class="badge bg-success">Tersedia</span>
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5"
                                    class="text-center py-4 text-secondary">
                                    Belum ada barang dalam kategori ini.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection
