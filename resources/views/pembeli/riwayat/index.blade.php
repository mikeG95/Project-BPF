
@extends('layouts.pembeli')

@section('title', 'Riwayat Pesanan')
@section('page-title', 'Riwayat Pesanan')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h4>Riwayat Pesanan Saya</h4>
        <p class="text-muted">Lihat daftar transaksi yang pernah kamu lakukan.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            @forelse($pesanans as $pesanan)

                <div class="border rounded p-3 mb-3">

                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <div>
                            <h6 class="mb-1">
                                Pesanan #{{ $pesanan->id }}
                            </h6>

                            <small class="text-muted">
                                {{ $pesanan->created_at->format('d-m-Y H:i') }}
                            </small>
                        </div>

                        <div>
                            @if($pesanan->status == 'Menunggu')
    <span class="badge bg-warning text-dark">Menunggu</span>
@elseif($pesanan->status == 'Diproses')
    <span class="badge bg-info text-dark">Diproses</span>
@elseif($pesanan->status == 'Selesai')
    <span class="badge bg-success">Selesai</span>
@else
    <span class="badge bg-secondary">{{ $pesanan->status }}</span>
@endif
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <div>
                            <small class="text-muted">Total Pesanan</small>
                            <h6>
                                Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                            </h6>
                        </div>

                        <div>
                            <small class="text-muted">Pembayaran</small>
                            <h6>{{ $pesanan->status_pembayaran }}</h6>
                        </div>
                    </div>

                    <div class="text-end">
                        <a href="{{ route('pembeli.riwayat.detail', $pesanan->id) }}"
                           class="btn btn-primary btn-sm">
                            Lihat Detail
                        </a>
                    </div>

                </div>

            @empty

                <div class="text-center py-5">
                    <h5>Belum Ada Pesanan</h5>
                    <p class="text-muted">
                        Kamu belum memiliki riwayat transaksi.
                    </p>

                    <a href="{{ route('pembeli.produk') }}" class="btn btn-primary">
                    Belanja Sekarang
                    </a>
                </div>

            @endforelse

        </div>
    </div>

</div>

@endsection
