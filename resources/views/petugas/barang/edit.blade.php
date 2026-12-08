
@extends('layouts.petugas')

@section('title', 'Edit Barang')
@section('page-title', 'Edit Barang')

@section('content')

<div class="container-fluid py-3">

    <div class="mb-4">
        <h4 class="fw-bold">Edit Data Barang</h4>
        <p class="text-secondary">
            Perbarui informasi barang Bangun Jaya.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('petugas.barang.update', $produk->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                {{-- Nama Barang --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Barang
                    </label>

                    <input type="text"
                           name="nama_produk"
                           class="form-control @error('nama_produk') is-invalid @enderror"
                           value="{{ old('nama_produk', $produk->nama_produk) }}"
                           required>

                    @error('nama_produk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Kategori Barang
                    </label>

                    <select name="kategori_id"
                            class="form-select @error('kategori_id') is-invalid @enderror"
                            required>

                        <option value="">-- Pilih Kategori --</option>

                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}"
                                {{ old('kategori_id', $produk->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach

                    </select>

                    @error('kategori_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Harga --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Harga Barang (Rp)
                    </label>

                    <input type="number"
                           name="harga"
                           class="form-control @error('harga') is-invalid @enderror"
                           value="{{ old('harga', $produk->harga) }}"
                           min="0"
                           step="0.01"
                           required>

                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Stok --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Stok Saat Ini
                    </label>

                    <input type="number"
                           class="form-control"
                           value="{{ $produk->stok }}"
                           disabled>

                    <div class="form-text">
                        Untuk mengubah stok, gunakan fitur Tambah Stok
                        pada halaman Data Barang.
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Deskripsi Barang
                    </label>

                    <textarea name="deskripsi"
                              rows="4"
                              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $produk->deskripsi) }}</textarea>

                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('petugas.barang.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
