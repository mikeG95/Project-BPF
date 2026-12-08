
@extends('layouts.owner')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')

@section('content')

<div class="container-fluid px-0">

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: #172b4d;">
            Edit Produk
        </h4>
        <p class="text-muted mb-0">
            Perbarui informasi produk yang tersedia di toko.
        </p>
    </div>

    {{-- FORM EDIT PRODUK --}}
    <div class="card border-0 shadow-sm"
         style="border-radius: 12px; max-width: 850px;">

        <div class="card-header bg-white border-0 px-4 pt-4">
            <h5 class="fw-bold mb-1" style="color: #172b4d;">
                <i class="bi bi-pencil-square me-2"></i>
                Informasi Produk
            </h5>

            <small class="text-muted">
                Silakan ubah informasi produk sesuai kebutuhan.
            </small>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('owner.produk.update', $produk->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                {{-- NAMA PRODUK --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Produk
                    </label>

                    <input type="text"
                           name="nama_produk"
                           class="form-control @error('nama_produk') is-invalid @enderror"
                           value="{{ old('nama_produk', $produk->nama_produk) }}"
                           placeholder="Masukkan nama produk"
                           required>

                    @error('nama_produk')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- KATEGORI --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Kategori
                    </label>

                    <select name="kategori_id"
                            class="form-select @error('kategori_id') is-invalid @enderror"
                            required>

                        <option value="">Pilih Kategori</option>

                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}"
                                {{ old('kategori_id', $produk->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach

                    </select>

                    @error('kategori_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- HARGA DAN STOK --}}
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Harga (Rp)
                        </label>

                        <input type="number"
                               name="harga"
                               class="form-control @error('harga') is-invalid @enderror"
                               value="{{ old('harga', $produk->harga) }}"
                               min="1"
                               required>

                        @error('harga')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Stok Produk
                        </label>

                        <input type="number"
                               class="form-control"
                               value="{{ $produk->stok }}"
                               disabled>

                        <small class="text-muted">
                            Untuk mengubah stok, gunakan fitur Tambah Stok pada Data Barang.
                        </small>
                    </div>

                </div>

                {{-- DESKRIPSI --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Deskripsi Produk
                    </label>

                    <textarea name="deskripsi"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              rows="4"
                              placeholder="Tuliskan keterangan atau spesifikasi produk...">{{ old('deskripsi', $produk->deskripsi) }}</textarea>

                    @error('deskripsi')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- TOMBOL --}}
                <div class="d-flex flex-wrap gap-2 pt-3 border-top">

                    <button type="submit"
                            class="btn text-white px-4"
                            style="background: #f59e0b; border-radius: 8px;">
                        <i class="bi bi-save me-2"></i>
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('owner.produk.index') }}"
                       class="btn btn-light px-4"
                       style="border-radius: 8px;">
                        <i class="bi bi-arrow-left me-2"></i>
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
