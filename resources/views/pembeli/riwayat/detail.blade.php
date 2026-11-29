
@extends('layouts.pembeli')

@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan')

@section('content')

<div class="container-fluid">

    <div class="mb-3">
        <a href="{{ route('pembeli.riwayat') }}"
           class="btn btn-outline-secondary btn-sm">
            Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <h5>Pesanan #{{ $pesanan->id }}</h5>

            <p class="text-muted">
                {{ $pesanan->created_at->format('d-m-Y H:i') }}
            </p>

            <hr>

            <p><strong>Nama:</strong> {{ $pesanan->nama_pembeli }}</p>
            <p><strong>No. HP:</strong> {{ $pesanan->no_hp }}</p>
            <p><strong>Alamat:</strong> {{ $pesanan->alamat }}</p>
            <p><strong>Status Pesanan:</strong> {{ $pesanan->status }}</p>
            <p><strong>Status Pembayaran:</strong> {{ $pesanan->status_pembayaran }}</p>

        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5 class="mb-3">Produk yang Dipesan</h5>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($pesanan->detailPesanan as $detail)
                            <tr>
                                <td>{{ $detail->nama_produk }}</td>
                                <td>
                                    Rp{{ number_format($detail->harga, 0, ',', '.') }}
                                </td>
                                <td>{{ $detail->jumlah }}</td>
                                <td>
                                    Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total</th>
                            <th>
                                Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <h6 class="mt-4">Riwayat Pembayaran</h6>

            @forelse($pesanan->pembayarans as $pembayaran)
                <div class="border rounded p-3 mb-2">
                    <p class="mb-1">
                        <strong>Jumlah:</strong>
                        Rp{{ number_format($pembayaran->jumlah, 0, ',', '.') }}
                    </p>
                    <p class="mb-1">
                        <strong>Metode:</strong>
                        {{ $pembayaran->metode_pembayaran ?? '-' }}
                    </p>
                    <p class="mb-0">
                        <strong>Tanggal:</strong>
                        {{ $pembayaran->created_at->format('d-m-Y H:i') }}
                    </p>
                </div>
            @empty
                <p class="text-muted">Belum ada pembayaran.</p>
            @endforelse

        </div>
    </div>

</div>

@endsection
