
@extends('layouts.petugas')

@section('title', 'Data Barang')
@section('page-title', 'Data Barang')

@section('content')

<div class="container-fluid py-3">

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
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

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Judul --}}
    <div class="mb-4">
        <h4 class="fw-bold">Data Barang</h4>
        <p class="text-secondary">
            Lihat dan kelola persediaan barang Bangun Jaya.
        </p>
    </div>

    {{-- Pencarian --}}
    <div class="content-card mb-4">

        <form action="{{ route('petugas.barang.index') }}"
              method="GET"
              class="row g-2">

            <div class="col-md-9">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari nama barang..."
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i>
                    Cari
                </button>

                <a href="{{ route('petugas.barang.index') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>

        </form>

    </div>

    {{-- Tabel Barang --}}
    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-1">Daftar Inventaris</h5>
                <small class="text-secondary">
                    Total {{ $produks->count() }} barang ditampilkan.
                </small>
            </div>
        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Harga</th>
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
                                {{ $produk->kategori }}
                            </td>

                            <td>
                                Rp{{ number_format($produk->harga, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $produk->stok }}
                            </td>

                            {{-- Status Stok --}}
                            <td>
                                @if($produk->stok <= 0)
                                    <span class="badge bg-danger">Habis</span>
                                @elseif($produk->stok <= 10)
                                    <span class="badge bg-warning text-dark">Menipis</span>
                                @else
                                    <span class="badge bg-success">Tersedia</span>
                                @endif
                            </td>

                            {{-- Form Tambah Stok --}}
                            <td>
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
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-4 text-secondary">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                @if(request('search'))
                                    Barang dengan nama tersebut tidak ditemukan.
                                @else
                                    Belum ada data barang.
                                @endif
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
