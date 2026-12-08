
@extends('layouts.owner')

@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk')

@section('content')

<div class="container-fluid px-0">

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: #172b4d;">
            Tambah Produk
        </h4>
        <p class="text-muted mb-0">
            Masukkan informasi produk baru ke dalam data toko.
        </p>
    </div>

    {{-- FORM TAMBAH PRODUK --}}
    <div class="card border-0 shadow-sm"
         style="border-radius: 12px; max-width: 850px;">

        <div class="card-header bg-white border-0 px-4 pt-4">
            <h5 class="fw-bold mb-1" style="color: #172b4d;">
                <i class="bi bi-box-seam me-2"></i>
                Informasi Produk
            </h5>
            <small class="text-muted">
                Lengkapi seluruh informasi produk di bawah ini.
            </small>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('owner.produk.store') }}" method="POST">
                @csrf

                {{-- NAMA PRODUK --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Produk
                    </label>

                    <input type="text"
                           name="nama_produk"
                           class="form-control @error('nama_produk') is-invalid @enderror"
                           value="{{ old('nama_produk') }}"
                           placeholder="Contoh: Semen Tiga Roda 50kg"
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
                                {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach

                    </select>

                    @error('kategori_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    @if($kategoris->isEmpty())
                        <small class="text-danger">
                            Belum ada kategori. Silakan tambahkan kategori terlebih dahulu.
                        </small>
                    @endif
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
                               value="{{ old('harga') }}"
                               placeholder="Contoh: 75000"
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
                               name="stok"
                               class="form-control @error('stok') is-invalid @enderror"
                               value="{{ old('stok', 0) }}"
                               placeholder="Masukkan jumlah stok"
                               min="0"
                               required>

                        @error('stok')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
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
                              placeholder="Tuliskan keterangan atau spesifikasi produk...">{{ old('deskripsi') }}</textarea>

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
                            style="background: #f59e0b; border-radius: 8px;"
                            {{ $kategoris->isEmpty() ? 'disabled' : '' }}>
                        <i class="bi bi-save me-2"></i>
                        Simpan Produk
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
