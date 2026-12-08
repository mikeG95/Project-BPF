
@extends('layouts.pembeli')

@section('title', 'Riwayat Pesanan')
@section('page-title', 'Riwayat Pesanan')

@section('content')

<div class="container-fluid px-0">

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: #17365D;">
            Riwayat Pesanan
        </h4>

        <p class="text-muted mb-0">
            Lihat dan pantau seluruh pesanan yang pernah Anda buat.
        </p>
    </div>


    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif


    {{-- DAFTAR PESANAN --}}
    @forelse($pesanans as $pesanan)

        <div class="card border-0 shadow-sm rounded-4 mb-3">

            <div class="card-body p-4">

                {{-- HEADER KARTU --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                    <div>
                        <div class="fw-bold" style="color: #17365D;">
                            <i class="bi bi-calendar-event me-1"></i>
                            Waktu Pemesanan
                        </div>

                        <div class="text-muted small mt-1">
                            {{ $pesanan->created_at?->format('d F Y') ?? '-' }}
                            <span class="mx-1">•</span>
                            <i class="bi bi-clock me-1"></i>
                            {{ $pesanan->created_at?->format('H:i') ?? '-' }} WIB
                        </div>
                    </div>


                    {{-- STATUS PESANAN --}}
                    <div>
                        @if($pesanan->status === 'Selesai')
                            <span class="badge bg-success px-3 py-2">
                                Selesai
                            </span>
                        @elseif($pesanan->status === 'Diproses')
                            <span class="badge bg-primary px-3 py-2">
                                Diproses
                            </span>
                        @elseif($pesanan->status === 'Menunggu')
                            <span class="badge bg-warning text-dark px-3 py-2">
                                Menunggu
                            </span>
                        @else
                            <span class="badge bg-secondary px-3 py-2">
                                {{ $pesanan->status }}
                            </span>
                        @endif
                    </div>

                </div>

                <hr>


                {{-- INFORMASI PESANAN --}}
                <div class="row g-3">

                    <div class="col-md-6">

                        <small class="text-muted">
                            Nama Pembeli
                        </small>

                        <div class="fw-semibold">
                            {{ $pesanan->nama_pembeli }}
                        </div>

                    </div>


                    <div class="col-md-6">

                        <small class="text-muted">
                            Jenis Pembelian
                        </small>

                        <div class="fw-semibold">
                            {{ ucfirst($pesanan->jenis_pembelian ?? 'Retail') }}
                        </div>

                    </div>


                    <div class="col-md-6">

                        <small class="text-muted">
                            Total Pesanan
                        </small>

                        <div class="fw-bold" style="color: #17365D;">
                            Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                        </div>

                    </div>


                    <div class="col-md-6">

                        <small class="text-muted">
                            Status Pembayaran
                        </small>

                        <div>
                            @if($pesanan->status_pembayaran === 'Lunas')
                                <span class="badge bg-success">
                                    Lunas
                                </span>
                            @elseif($pesanan->status_pembayaran === 'DP')
                                <span class="badge bg-warning text-dark">
                                    DP
                                </span>
                            @elseif($pesanan->status_pembayaran === 'COD')
                                <span class="badge bg-info text-dark">
                                    Bayar Langsung di Toko
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    {{ $pesanan->status_pembayaran }}
                                </span>
                            @endif
                        </div>

                    </div>

                </div>


                {{-- TOMBOL DETAIL --}}
                <div class="d-flex justify-content-end mt-4">

                    <a href="{{ route('pembeli.riwayat.detail', $pesanan->id) }}"
                       class="btn btn-primary">

                        <i class="bi bi-eye me-1"></i>
                        Lihat Detail

                    </a>

                </div>

            </div>

        </div>

    @empty

        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-body text-center py-5">

                <i class="bi bi-receipt text-muted"
                   style="font-size: 55px;"></i>

                <h5 class="fw-bold mt-3">
                    Belum Ada Riwayat Pesanan
                </h5>

                <p class="text-muted">
                    Pesanan yang Anda buat akan muncul di halaman ini.
                </p>

                <a href="{{ route('pembeli.home') }}"
                   class="btn btn-primary">

                    <i class="bi bi-shop me-1"></i>
                    Mulai Belanja

                </a>

            </div>

        </div>

    @endforelse

</div>

@endsection
