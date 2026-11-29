
@extends('layouts.petugas')

@section('content')
<div class="container py-4">

    <h3 class="mb-2">Daftar Pesanan</h3>
    <p class="text-muted">Kelola pesanan pelanggan Toko Kulim Sejahtera.</p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Pembeli</th>
                            <th>No. HP</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pesanans as $pesanan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $pesanan->nama_pembeli }}</td>

                                <td>{{ $pesanan->no_hp }}</td>

                                <td>
                                    Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if($pesanan->status == 'Menunggu')
                                        <span class="badge bg-warning text-dark">
                                            Menunggu
                                        </span>
                                    @elseif($pesanan->status == 'Diproses')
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
                                    {{ $pesanan->created_at->format('d-m-Y H:i') }}
                                </td>

                                <td>
                                    <a href="{{ route('petugas.pesanan.show', $pesanan->id) }}"
                                       class="btn btn-sm btn-primary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada pesanan masuk.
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
