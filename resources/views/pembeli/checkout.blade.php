
@extends('layouts.pembeli')

@section('content')
<div class="container py-4">

    <h3 class="mb-4">Checkout Pesanan</h3>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            Periksa kembali data yang kamu masukkan.
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="row g-4">

        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-body">

                    <h5 class="mb-3">Informasi Pembeli</h5>

                    <form action="{{ route('pembeli.checkout.store') }}"
                          method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Pembeli</label>
                            <input type="text"
                                   name="nama_pembeli"
                                   class="form-control"
                                   value="{{ old('nama_pembeli') }}"
                                   required>
                            @error('nama_pembeli')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor HP</label>
                            <input type="text"
                                   name="no_hp"
                                   class="form-control"
                                   value="{{ old('no_hp') }}"
                                   maxlength="20"
                                   required>
                            @error('no_hp')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat"
                                      class="form-control"
                                      rows="3"
                                      required>{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Buat Pesanan
                        </button>

                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body">

                    <h5 class="mb-3">Ringkasan Belanja</h5>

                    @foreach($cart as $item)
                        @if($item->produk)
                            <div class="d-flex justify-content-between mb-3">
                                <div>
                                    <strong>{{ $item->produk->nama_produk }}</strong>
                                    <div class="text-muted small">
                                        {{ $item->jumlah }} x
                                        Rp{{ number_format($item->produk->harga, 0, ',', '.') }}
                                    </div>
                                </div>

                                <span>
                                    Rp{{ number_format($item->produk->harga * $item->jumlah, 0, ',', '.') }}
                                </span>
                            </div>
                        @endif
                    @endforeach

                    <hr>

                    <div class="d-flex justify-content-between">
                        <strong>Total Pembayaran</strong>
                        <strong class="text-primary">
                            Rp{{ number_format($total, 0, ',', '.') }}
                        </strong>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection
