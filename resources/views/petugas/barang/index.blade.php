
@extends('layouts.petugas')

@section('title', 'Data Barang')
@section('page-title', 'Data Barang')

@section('content')

<div class="container-fluid py-3">

    {{-- NOTIFIKASI --}}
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

    {{-- JUDUL --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Barang</h4>
            <p class="text-secondary mb-0">
                Lihat dan kelola persediaan barang Bangun Jaya.
            </p>
        </div>

        <a href="{{ route('petugas.barang.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Barang
        </a>
    </div>

    {{-- PENCARIAN --}}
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

    {{-- TABEL BARANG --}}
    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-1">Daftar Inventaris</h5>
                <small class="text-secondary">
                    Menampilkan {{ $produks->count() }} barang.
                </small>
            </div>

            <span class="badge bg-primary">
                Total: {{ $produks->count() }} Barang
            </span>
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
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($produks as $produk)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-semibold">
                                {{ $produk->nama_produk }}
                            </td>

                            {{-- NAMA KATEGORI --}}
                            <td>
                                {{ $produk->kategori?->nama_kategori ?? 'Belum ada kategori' }}
                            </td>

                            <td>
                                Rp{{ number_format($produk->harga, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ number_format($produk->stok, 0, ',', '.') }}
                            </td>

                            {{-- STATUS STOK --}}
                            <td>
                                @if($produk->stok <= 0)
                                    <span class="badge bg-danger">Habis</span>
                                @elseif($produk->stok <= 10)
                                    <span class="badge bg-warning text-dark">Menipis</span>
                                @else
                                    <span class="badge bg-success">Tersedia</span>
                                @endif
                            </td>

                            {{-- TAMBAH STOK --}}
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
                                           required>

                                    <button type="submit"
                                            class="btn btn-success btn-sm"
                                            title="Tambah Stok">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </form>
                            </td>

                            {{-- EDIT BARANG --}}
                            <td>
                                <a href="{{ route('petugas.barang.edit', $produk->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                    Edit
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-secondary">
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
