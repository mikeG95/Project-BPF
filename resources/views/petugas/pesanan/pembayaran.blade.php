
@extends('layouts.petugas')

@section('title', 'Pembayaran Pesanan')
@section('page-title', 'Pembayaran Pesanan')

@section('content')

<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <h5>Informasi Pesanan</h5>

            <p>Nomor Pesanan: #{{ $pesanan->id }}</p>
            <p>Nama Pembeli: {{ $pesanan->nama_pembeli }}</p>
            <p>Total Belanja:
                Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
            </p>

            <p>Total Dibayar:
                Rp{{ number_format($totalDibayar, 0, ',', '.') }}
            </p>

            <p>Sisa Pembayaran:
                Rp{{ number_format($sisaPembayaran, 0, ',', '.') }}
            </p>

            <p>Status Pembayaran:
                <span class="badge bg-info">
                    {{ $pesanan->status_pembayaran }}
                </span>
            </p>
        </div>
    </div>

    @if($sisaPembayaran > 0)
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">

                <h5>Catat Pembayaran</h5>

                <form action="{{ route('petugas.pesanan.pembayaran.store', $pesanan->id) }}"
                      method="POST">

                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Jumlah Pembayaran</label>

                        <input
                            type="number"
                            name="jumlah_bayar"
                            class="form-control"
                            min="1"
                            max="{{ $sisaPembayaran }}"
                            step="0.01"
                            value="{{ old('jumlah_bayar') }}"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>

                        <select name="keterangan" class="form-select">
    <option value="DP" {{ old('keterangan') == 'DP' ? 'selected' : '' }}>
        DP
    </option>
    <option value="Pelunasan" {{ old('keterangan') == 'Pelunasan' ? 'selected' : '' }}>
        Pelunasan
    </option>
</select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan Pembayaran
                    </button>

                </form>
            </div>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5>Riwayat Pembayaran</h5>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Jumlah Pembayaran</th>
                            <th>Keterangan</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pesanan->pembayarans->sortBy('created_at') as $bayar)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    Rp{{ number_format($bayar->jumlah_bayar, 0, ',', '.') }}
                                </td>
                                <td>{{ $bayar->keterangan ?? '-' }}</td>
                                <td>
                                    {{ $bayar->created_at->format('d-m-Y H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">
                                    Belum ada pembayaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection
