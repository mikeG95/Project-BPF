
@extends('layouts.petugas')

@section('title', 'Dashboard Petugas')
@section('page-title', 'Dashboard Operasional')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

<div class="mb-4">
    <h4 class="fw-bold">Halo, Petugas!</h4>
    <p class="text-secondary">Kelola aktivitas operasional toko hari ini.</p>
</div>

{{-- Ringkasan Data --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="stat-card">
            <i class="bi bi-box-seam fs-3 text-primary"></i>
            <p class="text-secondary mt-3 mb-1">Barang Tersedia</p>
            <div class="number">{{ $barangTersedia }}</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <i class="bi bi-exclamation-triangle fs-3 text-warning"></i>
            <p class="text-secondary mt-3 mb-1">Stok Menipis</p>
            <div class="number">{{ $stokMenipis }}</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <i class="bi bi-receipt fs-3 text-success"></i>
            <p class="text-secondary mt-3 mb-1">Transaksi Hari Ini</p>
            <div class="number">{{ $transaksiHariIni }}</div>
        </div>
    </div>

</div>

{{-- Daftar Stok Barang --}}
<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Daftar Stok Barang</h5>

        <a href="{{ route('petugas.pesanan.index') }}"
           class="btn btn-orange btn-sm">
            <i class="bi bi-receipt"></i> Kelola Pesanan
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
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
    @forelse($produks as $produk)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $produk->nama_produk }}</td>
            <td>{{ $produk->kategori }}</td>
            <td>{{ $produk->stok }}</td>

            <td>
                @if($produk->stok == 0)
                    <span class="badge bg-danger">Habis</span>
                @elseif($produk->stok <= 10)
                    <span class="badge bg-warning text-dark">Menipis</span>
                @else
                    <span class="badge bg-success">Tersedia</span>
                @endif
            </td>

            <td>
                <form action="{{ route('petugas.stok.tambah', $produk->id) }}"
                      method="POST"
                      class="d-flex gap-2">
                    @csrf

                    <input type="number"
                           name="jumlah"
                           class="form-control form-control-sm"
                           placeholder="Jumlah"
                           min="1"
                           required
                           style="width: 90px;">

                    <button type="submit"
                            class="btn btn-success btn-sm">
                        <i class="bi bi-plus-lg"></i>
                    </button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center text-secondary">
                Belum ada data barang.
            </td>
        </tr>
    @endforelse
</tbody>

        </table>
    </div>

</div>

@endsection
