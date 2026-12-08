
@extends('layouts.petugas')

@section('title', 'Tambah Barang')
@section('page-title', 'Tambah Barang')

@section('content')

<div class="container-fluid py-3">

    <div class="mb-4">
        <h4 class="fw-bold">Tambah Barang Baru</h4>
        <p class="text-secondary">
            Masukkan informasi barang yang akan ditambahkan ke inventaris.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('petugas.barang.store') }}"
                  method="POST">

                @csrf

                {{-- Nama Barang --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Barang
                    </label>

                    <input type="text"
                           name="nama_produk"
                           class="form-control @error('nama_produk') is-invalid @enderror"
                           placeholder="Contoh: Semen Tiga Roda"
                           value="{{ old('nama_produk') }}"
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
                                {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach

                    </select>

                    @error('kategori_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if($kategoris->isEmpty())
                        <div class="form-text text-danger">
                            Belum ada kategori. Tambahkan kategori terlebih dahulu
                            melalui menu Kategori Barang.
                        </div>
                    @endif
                </div>

                {{-- Harga --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Harga Barang (Rp)
                    </label>

                    <input type="number"
                           name="harga"
                           class="form-control @error('harga') is-invalid @enderror"
                           placeholder="Contoh: 65000"
                           min="0"
                           step="0.01"
                           value="{{ old('harga') }}"
                           required>

                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Stok --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Stok Awal
                    </label>

                    <input type="number"
                           name="stok"
                           class="form-control @error('stok') is-invalid @enderror"
                           placeholder="Contoh: 50"
                           min="0"
                           value="{{ old('stok', 0) }}"
                           required>

                    @error('stok')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Stok awal akan otomatis dicatat dalam riwayat stok masuk.
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Deskripsi Barang
                    </label>

                    <textarea name="deskripsi"
                              rows="4"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              placeholder="Masukkan deskripsi barang...">{{ old('deskripsi') }}</textarea>

                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="d-flex gap-2">

                    <button type="submit"
                            class="btn btn-primary"
                            {{ $kategoris->isEmpty() ? 'disabled' : '' }}>
                        <i class="bi bi-save me-1"></i>
                        Simpan Barang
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
