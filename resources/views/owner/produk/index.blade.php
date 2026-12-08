
@extends('layouts.owner')

@section('title', 'Data Produk')
@section('page-title', 'Data Produk')

@section('content')

<div class="container-fluid px-0">

    {{-- HEADER HALAMAN --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #172b4d;">
                Data Produk
            </h4>
            <p class="text-muted mb-0">
                Kelola informasi produk, harga, dan stok toko bangunan.
            </p>
        </div>

        <a href="{{ route('owner.produk.create') }}"
           class="btn text-white px-4 py-2"
           style="background: #f59e0b; border-radius: 8px; font-weight: 600;">
            <i class="bi bi-plus-lg me-2"></i>
            Tambah Produk
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm"
             role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm"
             role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- KARTU DATA PRODUK --}}
    <div class="card border-0 shadow-sm"
         style="border-radius: 12px; overflow: hidden;">

        <div class="card-header bg-white border-0 px-4 pt-4 pb-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #172b4d;">
                        <i class="bi bi-box-seam me-2"></i>
                        Daftar Produk
                    </h5>
                    <small class="text-muted">
                        Informasi seluruh produk yang tersedia.
                    </small>
                </div>

                <span class="badge rounded-pill px-3 py-2"
                      style="background: #eaf0f8; color: #172b4d;">
                    {{ $produks->count() }} Produk
                </span>
            </div>
        </div>

        <div class="card-body px-4 pb-4">
            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0">

                    <thead>
                        <tr style="background: #f3f5f8;">
                            <th class="py-3 text-center" style="width: 65px;">No</th>
                            <th class="py-3">Nama Produk</th>
                            <th class="py-3">Kategori</th>
                            <th class="py-3">Harga</th>
                            <th class="py-3 text-center">Stok</th>
                            <th class="py-3 text-center" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($produks as $produk)
                            <tr>
                                <td class="text-center text-muted">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <div class="fw-semibold" style="color: #172b4d;">
                                        {{ $produk->nama_produk }}
                                    </div>
                                </td>

                                <td>
                                    <span class="badge rounded-pill px-3 py-2"
                                          style="background: #eaf0f8; color: #345;">
                                        {{ $produk->kategori?->nama_kategori ?? 'Belum ada kategori' }}
                                    </span>
                                </td>

                                <td class="fw-semibold">
                                    Rp{{ number_format($produk->harga, 0, ',', '.') }}
                                </td>

                                <td class="text-center">
                                    @if($produk->stok <= 5)
                                        <span class="badge rounded-pill px-3 py-2 bg-danger">
                                            {{ $produk->stok }} Unit
                                        </span>
                                    @else
                                        <span class="badge rounded-pill px-3 py-2 bg-success">
                                            {{ $produk->stok }} Unit
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="{{ route('owner.produk.edit', $produk->id) }}"
                                           class="btn btn-sm btn-warning"
                                           title="Edit Produk">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('owner.produk.destroy', $produk->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Hapus Produk">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>

                                    <h6 class="fw-semibold mt-3">
                                        Belum Ada Data Produk
                                    </h6>

                                    <p class="text-muted mb-3">
                                        Silakan tambahkan produk terlebih dahulu.
                                    </p>

                                    <a href="{{ route('owner.produk.create') }}"
                                       class="btn btn-sm text-white"
                                       style="background: #f59e0b;">
                                        <i class="bi bi-plus-lg me-1"></i>
                                        Tambah Produk
                                    </a>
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
