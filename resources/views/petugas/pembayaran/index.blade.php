
@extends('layouts.petugas')

@section('title', 'Kelola Pembayaran')
@section('page-title', 'Kelola Pembayaran')

@section('content')

<div class="container-fluid px-0">

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: #17365D;">
            Kelola Pembayaran
        </h4>

        <p class="text-muted mb-0">
            Kelola tagihan dan catat pembayaran pelanggan yang diterima di toko.
        </p>
    </div>


    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <small class="text-muted">
                                Tagihan Belum Lunas
                            </small>

                            <h3 class="fw-bold mt-2 mb-0">
                                {{ $jumlahTagihan }}
                            </h3>
                        </div>

                        <div class="rounded-3 p-3"
                             style="background: #e8f0fe; color: #2457a6;">
                            <i class="bi bi-receipt fs-3"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>


        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <small class="text-muted">
                                Bayar Langsung di Toko
                            </small>

                            <h3 class="fw-bold mt-2 mb-0">
                                {{ $jumlahCOD }}
                            </h3>
                        </div>

                        <div class="rounded-3 p-3"
                             style="background: #fff4df; color: #bd7900;">
                            <i class="bi bi-shop fs-3"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>


        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <small class="text-muted">
                                Pesanan DP
                            </small>

                            <h3 class="fw-bold mt-2 mb-0">
                                {{ $jumlahDP }}
                            </h3>
                        </div>

                        <div class="rounded-3 p-3"
                             style="background: #e5f7ee; color: #198754;">
                            <i class="bi bi-wallet2 fs-3"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>


    {{-- INFORMASI --}}
    <div class="alert alert-info border-0 rounded-3 mb-4">

        <i class="bi bi-info-circle me-2"></i>

        Halaman ini digunakan untuk mencatat pembayaran yang diterima
        langsung oleh petugas, termasuk pembayaran DP dan pelunasan.
        Laporan keuangan dikelola melalui akun Owner.

    </div>


    {{-- DAFTAR TAGIHAN --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

                <div>
                    <h5 class="fw-bold mb-1">
                        Daftar Tagihan Pelanggan
                    </h5>

                    <small class="text-muted">
                        Pesanan yang masih memiliki sisa pembayaran.
                    </small>
                </div>

                <span class="badge bg-primary px-3 py-2">
                    {{ $pesanans->total() }} Pesanan
                </span>

            </div>


            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Waktu Pemesanan</th>
                            <th>Pelanggan</th>
                            <th>Jenis</th>
                            <th>Total Pesanan</th>
                            <th>Sudah Dibayar</th>
                            <th>Sisa Tagihan</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($pesanans as $pesanan)

                            @php
                                $totalDibayar = $pesanan->pembayarans_sum_jumlah_bayar ?? 0;

                                $sisaPembayaran = max(
                                    0,
                                    $pesanan->total_harga - $totalDibayar
                                );
                            @endphp

                            <tr>

                                {{-- WAKTU --}}
                                <td>
                                    <div class="fw-semibold">
                                        {{ $pesanan->created_at?->format('d-m-Y') ?? '-' }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $pesanan->created_at?->format('H:i') ?? '-' }} WIB
                                    </small>
                                </td>


                                {{-- PELANGGAN --}}
                                <td>
                                    <div class="fw-semibold">
                                        {{ $pesanan->nama_pembeli }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $pesanan->no_hp }}
                                    </small>
                                </td>


                                {{-- JENIS PEMBELIAN --}}
                                <td>
                                    @if($pesanan->jenis_pembelian === 'grosir')
                                        <span class="badge bg-primary">
                                            Grosir
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Retail
                                        </span>
                                    @endif
                                </td>


                                {{-- TOTAL --}}
                                <td class="fw-semibold">
                                    Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                                </td>


                                {{-- SUDAH DIBAYAR --}}
                                <td class="text-success fw-semibold">
                                    Rp{{ number_format($totalDibayar, 0, ',', '.') }}
                                </td>


                                {{-- SISA --}}
                                <td class="text-danger fw-semibold">
                                    Rp{{ number_format($sisaPembayaran, 0, ',', '.') }}
                                </td>


                                {{-- STATUS --}}
                                <td>

                                    @if($pesanan->status_pembayaran === 'COD')

                                        <span class="badge bg-info text-dark">
                                            Bayar di Toko
                                        </span>

                                    @elseif($pesanan->status_pembayaran === 'DP')

                                        <span class="badge bg-warning text-dark">
                                            DP
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            Belum Bayar
                                        </span>

                                    @endif

                                </td>


                                {{-- AKSI --}}
                                <td class="text-center">

                                    <a href="{{ route('petugas.pesanan.pembayaran', $pesanan->id) }}"
                                       class="btn btn-sm btn-primary">

                                        <i class="bi bi-wallet2 me-1"></i>
                                        Kelola

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-5">

                                    <i class="bi bi-check-circle text-success"
                                       style="font-size: 45px;"></i>

                                    <h6 class="fw-bold mt-3">
                                        Tidak Ada Tagihan
                                    </h6>

                                    <p class="text-muted mb-0">
                                        Semua pesanan sudah lunas atau belum ada tagihan pelanggan.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $pesanans->links() }}
            </div>

        </div>

    </div>

</div>

@endsection
