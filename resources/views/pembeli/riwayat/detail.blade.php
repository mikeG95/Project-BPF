
@extends('layouts.pembeli')

@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan')

@section('content')

<div class="container-fluid px-0">

    {{-- HEADER HALAMAN --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <h4 class="fw-bold mb-1" style="color: #17365D;">
                Detail Pesanan
            </h4>

            <p class="text-muted mb-0">
                Informasi lengkap pesanan dan riwayat pembayaran Anda.
            </p>
        </div>

        <a href="{{ route('pembeli.home') }}"
           class="btn btn-outline-primary">
            <i class="bi bi-house-door me-1"></i>
            Dashboard
        </a>

    </div>


    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif


    {{-- INFORMASI PESANAN --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                <h5 class="fw-bold mb-0">
                    <i class="bi bi-receipt me-2"></i>
                    Informasi Pesanan
                </h5>

                <span class="text-muted small">
                    <i class="bi bi-calendar-event me-1"></i>
                    {{ $pesanan->created_at?->format('d-m-Y') ?? '-' }}

                    <i class="bi bi-clock ms-2 me-1"></i>
                    {{ $pesanan->created_at?->format('H:i') ?? '-' }}
                </span>

            </div>

            <hr>

            <div class="row g-3">

                <div class="col-md-6">
                    <small class="text-muted">Nama Pembeli</small>
                    <div class="fw-semibold">
                        {{ $pesanan->nama_pembeli }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Nomor Telepon</small>
                    <div class="fw-semibold">
                        {{ $pesanan->no_hp }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Jenis Pembelian</small>
                    <div class="fw-semibold">
                        {{ ucfirst($pesanan->jenis_pembelian ?? 'Retail') }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Status Pesanan</small>
                    <div>
                        @if($pesanan->status === 'Selesai')
                            <span class="badge bg-success">
                                Selesai
                            </span>
                        @elseif($pesanan->status === 'Diproses')
                            <span class="badge bg-primary">
                                Diproses
                            </span>
                        @else
                            <span class="badge bg-info text-dark">
                                {{ $pesanan->status }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="col-12">
                    <small class="text-muted">Alamat</small>
                    <div class="fw-semibold">
                        {{ $pesanan->alamat }}
                    </div>
                </div>

            </div>

        </div>

    </div>


    {{-- RINCIAN BARANG --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-box-seam me-2"></i>
                Rincian Barang
            </h5>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Nama Barang</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($pesanan->detailPesanan as $detail)

                            @php
                                $jumlah = $detail->jumlah ?? 0;
                                $harga = $detail->harga ?? $detail->harga_satuan ?? 0;
                                $subtotal = $detail->subtotal ?? ($jumlah * $harga);
                            @endphp

                            <tr>

                                <td class="fw-semibold">
                                    {{ $detail->produk->nama_produk ?? 'Produk' }}
                                </td>

                                <td class="text-center">
                                    {{ $jumlah }}
                                </td>

                                <td class="text-end">
                                    Rp{{ number_format($harga, 0, ',', '.') }}
                                </td>

                                <td class="text-end fw-semibold">
                                    Rp{{ number_format($subtotal, 0, ',', '.') }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4"
                                    class="text-center text-muted py-4">
                                    Tidak ada rincian barang.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="d-flex justify-content-between align-items-center border-top pt-3">

                <h6 class="fw-bold mb-0">
                    Total Pesanan
                </h6>

                <h5 class="fw-bold mb-0" style="color: #17365D;">
                    Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                </h5>

            </div>

        </div>

    </div>


    {{-- STATUS PEMBAYARAN --}}
    <div class="row g-4 mb-4">

        <div class="col-md-6">

            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div class="card-body p-4">

                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-truck me-2"></i>
                        Status Pesanan
                    </h6>

                    @if($pesanan->status === 'Selesai')
                        <span class="badge bg-success px-3 py-2">
                            Selesai
                        </span>
                    @elseif($pesanan->status === 'Diproses')
                        <span class="badge bg-primary px-3 py-2">
                            Diproses
                        </span>
                    @else
                        <span class="badge bg-info text-dark px-3 py-2">
                            {{ $pesanan->status }}
                        </span>
                    @endif

                </div>

            </div>

        </div>


        <div class="col-md-6">

            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div class="card-body p-4">

                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-wallet2 me-2"></i>
                        Status Pembayaran
                    </h6>

                    @if($pesanan->status_pembayaran === 'Lunas')

                        <span class="badge bg-success px-3 py-2">
                            Lunas
                        </span>

                    @elseif($pesanan->status_pembayaran === 'DP')

                        <span class="badge bg-warning text-dark px-3 py-2">
                            DP
                        </span>

                    @elseif($pesanan->status_pembayaran === 'COD')

                        <span class="badge bg-info text-dark px-3 py-2">
                            Bayar Langsung di Toko
                        </span>

                    @else

                        <span class="badge bg-secondary px-3 py-2">
                            {{ $pesanan->status_pembayaran }}
                        </span>

                    @endif


                    <div class="mt-3">

                        <div class="d-flex justify-content-between mb-2">

                            <small class="text-muted">
                                Total Dibayar
                            </small>

                            <strong>
                                Rp{{ number_format($totalDibayar, 0, ',', '.') }}
                            </strong>

                        </div>

                        <div class="d-flex justify-content-between">

                            <small class="text-muted">
                                Sisa Pembayaran
                            </small>

                            <strong class="text-danger">
                                Rp{{ number_format($sisaPembayaran, 0, ',', '.') }}
                            </strong>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- RIWAYAT PEMBAYARAN --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                <h5 class="fw-bold mb-0">
                    <i class="bi bi-clock-history me-2"></i>
                    Riwayat Pembayaran
                </h5>

                <span class="badge bg-primary px-3 py-2">
                    {{ $pesanan->pembayarans->count() }} Transaksi
                </span>

            </div>

            <hr>

            @forelse($pesanan->pembayarans->sortBy('created_at') as $index => $pembayaran)

                <div class="border rounded-3 p-3 mb-3">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                        <div>

                            <small class="text-muted">
                                Pembayaran #{{ $index + 1 }}
                            </small>

                            <h5 class="fw-bold text-success mb-0">
                                Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                            </h5>

                        </div>

                        @if(str_starts_with($pembayaran->keterangan ?? '', 'SIMULASI'))
                            <span class="badge bg-success">
                                Berhasil (Simulasi)
                            </span>
                        @else
                            <span class="badge bg-success">
                                Berhasil Dicatat
                            </span>
                        @endif

                    </div>

                    <hr>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <small class="text-muted">
                                Metode Pembayaran
                            </small>

                            <div class="fw-semibold">
                                {{ str_replace('SIMULASI - ', '', strtoupper($pembayaran->keterangan ?? '-')) }}
                            </div>

                        </div>

                        <div class="col-md-6">

                            <small class="text-muted">
                                Tanggal Pembayaran
                            </small>

                            <div class="fw-semibold">
                                {{ $pembayaran->created_at?->format('d-m-Y H:i') ?? '-' }}
                            </div>

                        </div>

                        <div class="col-12">

                            <small class="text-muted">
                                Keterangan
                            </small>

                            <div>
                                {{ $pembayaran->keterangan ?? '-' }}
                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center py-4">

                    <i class="bi bi-receipt text-muted"
                       style="font-size: 45px;"></i>

                    <h6 class="fw-bold mt-3">
                        Belum Ada Pembayaran
                    </h6>

                    <p class="text-muted mb-0">
                        Riwayat pembayaran akan muncul setelah pembayaran dilakukan atau dicatat oleh petugas.
                    </p>

                </div>

            @endforelse

        </div>

    </div>


    {{-- TOMBOL NAVIGASI --}}
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-4">

        <a href="{{ url('/pembeli/riwayat') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Riwayat Pesanan

        </a>

        <a href="{{ route('pembeli.home') }}"
           class="btn btn-primary">

            <i class="bi bi-house-door me-1"></i>
            Kembali ke Dashboard

        </a>

    </div>

</div>

@endsection
