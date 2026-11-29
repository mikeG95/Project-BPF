
@extends('layouts.owner')

@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')

@section('content')

<div class="container-fluid">

    {{-- Filter Tanggal --}}
    <div class="card shadow-sm mb-4 no-print">
        <div class="card-body">
            <form action="{{ route('owner.laporan.index') }}" method="GET">
                <div class="row align-items-end">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date"
                               name="tanggal_mulai"
                               class="form-control"
                               value="{{ request('tanggal_mulai') }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date"
                               name="tanggal_akhir"
                               class="form-control"
                               value="{{ request('tanggal_akhir') }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Filter
                        </button>

                        <a href="{{ route('owner.laporan.index') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Ringkasan Laporan --}}
    <div class="row mb-4">
        <div class="text-center mb-4">
    <h4><strong>TOKO BANGUNAN KULIM SEJAHTERA</strong></h4>
    <h5>LAPORAN PENJUALAN</h5>

    <p>
        Periode:
        {{ request('tanggal_mulai') ?? 'Semua tanggal' }}
        -
        {{ request('tanggal_akhir') ?? 'Semua tanggal' }}
    </p>
</div>

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Total Transaksi Selesai</h6>
                    <h3>{{ $totalTransaksi }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Total Pendapatan</h6>
                    <h3>
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel Laporan --}}
    <div class="card shadow-sm border-0">
        <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Riwayat Penjualan Selesai</h5>

    <button onclick="window.print()" class="btn btn-success no-print">
        <i class="bi bi-printer"></i> Cetak Laporan
    </button>
</div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Pembeli</th>
                            <th>Tanggal</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pesanans as $pesanan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $pesanan->nama_pembeli }}</td>
                                <td>
                                    {{ $pesanan->created_at->format('d-m-Y H:i') }}
                                </td>
                                <td>
                                    Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                                </td>
                                <td>
                                    <span class="badge bg-success">
                                        {{ $pesanan->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    Belum ada transaksi yang selesai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>

</div>
<style>
    @media print {

        @page {
            size: A4 portrait;
            margin: 10mm;
        }

        /* Sembunyikan sidebar dan header dashboard */
        .no-print,
        .sidebar,
        .topbar {
            display: none !important;
        }

        /* Gunakan seluruh lebar halaman */
        body {
            margin: 0 !important;
            padding: 0 !important;
            background: white !important;
        }

        .main-content {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            min-height: auto !important;
        }

        .container-fluid {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Hilangkan dekorasi kartu */
        .card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }

        /* Tabel laporan */
        table {
            width: 100% !important;
            border-collapse: collapse !important;
        }

        th, td {
            border: 1px solid black !important;
            padding: 8px !important;
        }

        /* Hindari pemisahan elemen */
        tr, .card {
            break-inside: avoid;
        }

        .badge {
            border: none !important;
        }
    }
</style>


@endsection
