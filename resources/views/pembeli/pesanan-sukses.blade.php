
@extends('layouts.pembeli')

@section('content')
<div class="container py-5">

    <div class="card shadow-sm mx-auto text-center"
         style="max-width: 650px">

        <div class="card-body p-5">

            <i class="bi bi-check-circle-fill text-success"
               style="font-size: 65px"></i>

            <h3 class="mt-3">Pesanan Berhasil Dibuat!</h3>

            <p class="text-muted">
                Terima kasih telah berbelanja di Kulim Sejahtera.
            </p>

            <hr>

            <div class="text-start">
                <p>
                    <strong>Nomor Pesanan:</strong>
                    #{{ $pesanan->id }}
                </p>

                <p>
                    <strong>Nama:</strong>
                    {{ $pesanan->nama_pembeli }}
                </p>

                <p>
                    <strong>Nomor HP:</strong>
                    {{ $pesanan->no_hp }}
                </p>

                <p>
                    <strong>Alamat:</strong>
                    {{ $pesanan->alamat }}
                </p>

                <p>
                    <strong>Status:</strong>
                    <span class="badge bg-warning text-dark">
                        {{ $pesanan->status }}
                    </span>
                </p>

                <p>
                    <strong>Total:</strong>
                    Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                </p>
            </div>

            <a href="{{ route('pembeli.produk') }}"
               class="btn btn-primary mt-3">
                Kembali Belanja
            </a>

        </div>
    </div>
</div>
@endsection
