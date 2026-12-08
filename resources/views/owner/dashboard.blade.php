
@extends('layouts.owner')

@section('title', 'Dashboard Pemilik')
@section('page-title', 'Dashboard')

@section('content')

{{-- HEADER --}}
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#172b4d;">
            Selamat Datang, {{ auth()->user()->name }}!
        </h4>
        <p class="text-secondary mb-0">
            Berikut ringkasan aktivitas Toko Kulim Sejahtera.
        </p>
    </div>

    <div class="text-secondary small">
        <i class="bi bi-calendar3 me-1"></i>
        {{ now()->translatedFormat('l, d F Y') }}
    </div>
</div>


{{-- STATISTIK --}}
<div class="row g-4 mb-4">

    {{-- TOTAL BARANG --}}
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary mb-2">Total Barang</p>
                        <h3 class="fw-bold mb-0" style="color:#172b4d;">
                            {{ number_format($totalBarang, 0, ',', '.') }}
                        </h3>
                    </div>

                    <div class="rounded-3 p-3"
                         style="background:#e8efff; color:#315caa;">
                        <i class="bi bi-box-seam fs-3"></i>
                    </div>
                </div>

                <hr class="my-3">

                <small class="text-secondary">
                    <i class="bi bi-box me-1"></i>
                    Jumlah produk terdaftar
                </small>
            </div>
        </div>
    </div>


    {{-- TOTAL TRANSAKSI --}}
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary mb-2">Total Transaksi</p>
                        <h3 class="fw-bold mb-0" style="color:#172b4d;">
                            {{ number_format($totalTransaksi, 0, ',', '.') }}
                        </h3>
                    </div>

                    <div class="rounded-3 p-3"
                         style="background:#e4f7ee; color:#198754;">
                        <i class="bi bi-cart-check fs-3"></i>
                    </div>
                </div>

                <hr class="my-3">

                <small class="text-secondary">
                    <i class="bi bi-receipt me-1"></i>
                    Jumlah pesanan tercatat
                </small>
            </div>
        </div>
    </div>


    {{-- TOTAL PELANGGAN --}}
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary mb-2">Total Pelanggan</p>
                        <h3 class="fw-bold mb-0" style="color:#172b4d;">
                            {{ number_format($totalPelanggan, 0, ',', '.') }}
                        </h3>
                    </div>

                    <div class="rounded-3 p-3"
                         style="background:#fff3dc; color:#d18a00;">
                        <i class="bi bi-people fs-3"></i>
                    </div>
                </div>

                <hr class="my-3">

                <small class="text-secondary">
                    <i class="bi bi-person-check me-1"></i>
                    Pelanggan yang pernah bertransaksi
                </small>
            </div>
        </div>
    </div>


    {{-- PENDAPATAN --}}
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary mb-2">Pendapatan</p>
                        <h4 class="fw-bold mb-0" style="color:#172b4d;">
                            Rp{{ number_format($pendapatan, 0, ',', '.') }}
                        </h4>
                    </div>

                    <div class="rounded-3 p-3"
                         style="background:#fde9e9; color:#dc3545;">
                        <i class="bi bi-cash-stack fs-3"></i>
                    </div>
                </div>

                <hr class="my-3">

                <small class="text-secondary">
                    <i class="bi bi-graph-up me-1"></i>
                    Total transaksi berstatus selesai
                </small>
            </div>
        </div>
    </div>

</div>


{{-- TRANSAKSI TERBARU --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h5 class="fw-bold mb-1" style="color:#172b4d;">
                    <i class="bi bi-receipt me-2"></i>
                    Transaksi Terbaru
                </h5>

                <small class="text-secondary">
                    Daftar transaksi yang baru masuk ke toko.
                </small>
            </div>

            <a href="{{ route('owner.transaksi.index') }}"
               class="btn btn-outline-primary btn-sm">
                Lihat Semua
                <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>


        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr class="table-light">
                        <th class="py-3">No</th>
                        <th class="py-3">Pelanggan</th>
                        <th class="py-3">Tanggal</th>
                        <th class="py-3">Total</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($transaksiTerbaru as $transaksi)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-semibold">
                                {{ $transaksi->nama_pembeli }}
                            </td>

                            <td class="text-secondary small">
                                {{ $transaksi->created_at->format('d-m-Y H:i') }}
                            </td>

                            <td class="fw-semibold">
                                Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($transaksi->status == 'Menunggu')
                                    <span class="badge rounded-pill bg-warning text-dark px-3 py-2">
                                        Menunggu
                                    </span>

                                @elseif($transaksi->status == 'Diproses')
                                    <span class="badge rounded-pill bg-info text-dark px-3 py-2">
                                        Diproses
                                    </span>

                                @elseif($transaksi->status == 'Selesai')
                                    <span class="badge rounded-pill bg-success px-3 py-2">
                                        Selesai
                                    </span>

                                @else
                                    <span class="badge rounded-pill bg-secondary px-3 py-2">
                                        {{ $transaksi->status }}
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <a href="{{ route('owner.transaksi.show', $transaksi->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-receipt text-secondary fs-1"></i>

                                <p class="text-secondary mt-2 mb-0">
                                    Belum ada transaksi.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection
