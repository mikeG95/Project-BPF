
@extends('layouts.owner')

@section('title', 'Riwayat Barang Masuk')
@section('page-title', 'Riwayat Barang Masuk')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <h5 class="mb-3">Riwayat Penambahan Stok</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Jumlah Stok Masuk</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($stokMasuks as $stok)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $stok->nama_produk }}</td>
                                <td>
                                    <span class="badge bg-success">
                                        +{{ $stok->jumlah }}
                                    </span>
                                </td>
                                <td>
                                    {{ $stok->created_at->format('d-m-Y H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">
                                    Belum ada riwayat barang masuk.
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
