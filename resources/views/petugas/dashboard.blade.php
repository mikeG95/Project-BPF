
@extends('layouts.petugas')

@section('title', 'Dashboard Petugas')
@section('page-title', 'Dashboard Operasional')

@section('content')

{{-- Notifikasi Berhasil --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Notifikasi Gagal --}}
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        {{ session('error') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Validasi Form --}}
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Sambutan --}}
<div class="mb-4">
    <h4 class="fw-bold">Halo, Petugas!</h4>
    <p class="text-secondary">
        Kelola aktivitas operasional toko hari ini.
    </p>
</div>

{{-- Ringkasan Data --}}
<div class="row g-3 mb-4">

    {{-- Barang Tersedia --}}
    <div class="col-md-4">
        <div class="stat-card h-100">
            <i class="bi bi-box-seam fs-3 text-primary"></i>

            <p class="text-secondary mt-3 mb-1">
                Barang Tersedia
            </p>

            <div class="number">
                {{ $barangTersedia }}
            </div>
        </div>
    </div>

    {{-- Stok Menipis --}}
    <div class="col-md-4">
        <div class="stat-card h-100">
            <i class="bi bi-exclamation-triangle fs-3 text-warning"></i>

            <p class="text-secondary mt-3 mb-1">
                Stok Menipis
            </p>

            <div class="number">
                {{ $stokMenipis }}
            </div>
        </div>
    </div>

    {{-- Transaksi Hari Ini --}}
    <div class="col-md-4">
        <div class="stat-card h-100">
            <i class="bi bi-receipt fs-3 text-success"></i>

            <p class="text-secondary mt-3 mb-1">
                Transaksi Hari Ini
            </p>

            <div class="number">
                {{ $transaksiHariIni }}
            </div>
        </div>
    </div>

</div>

{{-- Daftar Stok Barang --}}
<div class="content-card" id="daftar-stok">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

        <div>
            <h5 class="fw-bold mb-1">
                <i class="bi bi-box-seam me-2"></i>
                Daftar Stok Barang
            </h5>

            <small class="text-secondary">
                Kelola dan tambahkan stok barang toko.
            </small>
        </div>

        <a href="{{ route('petugas.pesanan.index') }}"
           class="btn btn-orange btn-sm">

            <i class="bi bi-receipt me-1"></i>
            Kelola Pesanan
        </a>

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th style="min-width: 190px;">Tambah Stok</th>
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
                            {{ $produk->kategori?->nama_kategori ?? 'Belum ada kategori' }}
                        </td>

                        <td>
                            {{ $produk->stok }}
                        </td>

                        {{-- Status Stok --}}
                        <td>

                            @if($produk->stok == 0)

                                <span class="badge bg-danger">
                                    Habis
                                </span>

                            @elseif($produk->stok <= 10)

                                <span class="badge bg-warning text-dark">
                                    Menipis
                                </span>

                            @else

                                <span class="badge bg-success">
                                    Tersedia
                                </span>

                            @endif

                        </td>

                        {{-- Form Tambah Stok --}}
                        <td>

                            @if($produk->stok > 0 || $produk->stok == 0)

                                <form action="{{ route('petugas.stok.tambah', $produk->getKey()) }}"
                                      method="POST"
                                      class="d-flex gap-2">

                                    @csrf

                                    <input type="number"
                                           name="jumlah"
                                           class="form-control form-control-sm"
                                           placeholder="Jumlah"
                                           min="1"
                                           required>

                                    <button type="submit"
                                            class="btn btn-success btn-sm"
                                            title="Tambah Stok">

                                        <i class="bi bi-plus-lg"></i>

                                    </button>

                                </form>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6"
                            class="text-center text-secondary py-4">

                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>

                            Belum ada data barang.

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="text-secondary small mt-2">
        <i class="bi bi-info-circle me-1"></i>
        Gunakan kolom Tambah Stok untuk memperbarui persediaan barang.
    </div>

</div>

@endsection
