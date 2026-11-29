
@extends('layouts.owner')

@section('title', 'Dashboard Pemilik')
@section('page-title', 'Dashboard')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Selamat Datang, Pemilik!</h4>
    <p class="text-secondary">
        Berikut ringkasan aktivitas Toko Kulim Sejahtera.
    </p>
</div>

{{-- Statistik Dashboard --}}
<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="stat-card">
            <i class="bi bi-box-seam fs-3 text-primary"></i>
            <p class="text-secondary mt-3 mb-1">Total Barang</p>
            <div class="number">{{ $totalBarang }}</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <i class="bi bi-cart-check fs-3 text-success"></i>
            <p class="text-secondary mt-3 mb-1">Total Transaksi</p>
            <div class="number">{{ $totalTransaksi }}</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <i class="bi bi-people fs-3 text-warning"></i>
            <p class="text-secondary mt-3 mb-1">Total Pelanggan</p>
            <div class="number">{{ $totalPelanggan }}</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <i class="bi bi-cash-stack fs-3 text-danger"></i>
            <p class="text-secondary mt-3 mb-1">Pendapatan</p>
            <div class="number fs-5">
                Rp{{ number_format($pendapatan, 0, ',', '.') }}
            </div>
        </div>
    </div>

</div>


{{-- Transaksi Terbaru --}}
<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Transaksi Terbaru</h5>

        <a href="{{ route('owner.transaksi.index') }}"
           class="btn btn-outline-primary btn-sm">
            Lihat Semua
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($transaksiTerbaru as $transaksi)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $transaksi->nama_pembeli }}</td>

                        <td>
                            {{ $transaksi->created_at->format('d-m-Y H:i') }}
                        </td>

                        <td>
                            Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}
                        </td>

                        <td>
                            @if($transaksi->status == 'Menunggu')
                                <span class="badge bg-warning text-dark">
                                    Menunggu
                                </span>
                            @elseif($transaksi->status == 'Diproses')
                                <span class="badge bg-info text-dark">
                                    Diproses
                                </span>
                            @else
                                <span class="badge bg-success">
                                    Selesai
                                </span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('owner.transaksi.show', $transaksi->id) }}"
                               class="btn btn-primary btn-sm">
                                Detail
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada transaksi.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

</div>

@endsection
