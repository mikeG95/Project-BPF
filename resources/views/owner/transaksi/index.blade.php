
@extends('layouts.owner')

@section('content')
<div class="container-fluid">

    <h3 class="mb-4">Data Transaksi</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No Pesanan</th>
                        <th>Nama Pembeli</th>
                        <th>No HP</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pesanans as $pesanan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>#{{ $pesanan->id }}</td>
                            <td>{{ $pesanan->nama_pembeli }}</td>
                            <td>{{ $pesanan->no_hp }}</td>
                            <td>
                                Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    {{ $pesanan->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('owner.transaksi.show', $pesanan->id) }}"
                                   class="btn btn-primary btn-sm">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
