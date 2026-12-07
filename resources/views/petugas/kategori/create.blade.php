
@extends('layouts.petugas')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')

@section('content')

<div class="container-fluid py-3">

    <div class="mb-4">
        <h4 class="fw-bold">Tambah Kategori</h4>
        <p class="text-secondary">
            Tambahkan kategori baru untuk mengelompokkan produk.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('petugas.kategori.store') }}"
                  method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Kategori
                    </label>

                    <input type="text"
                           name="nama_kategori"
                           class="form-control @error('nama_kategori') is-invalid @enderror"
                           placeholder="Contoh: Bahan Bangunan"
                           value="{{ old('nama_kategori') }}">

                    @error('nama_kategori')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Kategori
                    </button>

                    <a href="{{ route('petugas.kategori.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
