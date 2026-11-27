
@extends('layouts.owner')

@section('content')
<div class="container-fluid">

    <h3 class="mb-4">Detail Transaksi #{{ $pesanan->id }}</h3>

    <div class="card mb-4">
        <div class="card-body">

            <h5>Informasi Pembeli</h5>

            <p>Nama: {{ $pesanan->nama_pembeli }}</p>
            <p>No HP: {{ $pesanan->no_hp }}</p>
            <p>Alamat: {{ $pesanan->alamat }}</p>
            <p>Status: {{ $pesanan->status }}</p>

            <hr>

            <h5>Daftar Produk</h5>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($pesanan->detailPesanan as $detail)
                            <tr>
                                <td>{{ $detail->nama_produk }}</td>
                                <td>Rp{{ number_format($detail->harga, 0, ',', '.') }}</td>
                                <td>{{ $detail->jumlah }}</td>
                                <td>Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <h5 class="text-end">
                Total: Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
            </h5>

            <hr>

            <form action="{{ route('owner.transaksi.status', $pesanan->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <label class="form-label">Ubah Status Pesanan</label>

                <select name="status" class="form-select mb-3">
                    @foreach(['Menunggu', 'Diproses', 'Selesai'] as $status)
                        <option value="{{ $status }}"
                            {{ $pesanan->status == $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>

                <button class="btn btn-success">
                    Simpan Status
                </button>

                <a href="{{ route('owner.transaksi.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </form>

        </div>
    </div>
</div>
@endsection
