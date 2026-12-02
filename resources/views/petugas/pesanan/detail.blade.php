
@extends('layouts.petugas')

@section('content')
<div class="container py-4">

    <h3 class="mb-3">Detail Pesanan</h3>
    <a href="{{ route('petugas.pesanan.pembayaran', $pesanan->id) }}"
   class="btn btn-primary">
    <i class="bi bi-cash-stack"></i>
    Kelola Pembayaran
</a>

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

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <h5>Informasi Pembeli</h5>

            <p><strong>Nama:</strong> {{ $pesanan->nama_pembeli }}</p>

            <p><strong>No. HP:</strong> {{ $pesanan->no_hp }}</p>

            <p><strong>Alamat:</strong> {{ $pesanan->alamat }}</p>

            <p>
                <strong>Status:</strong>
                {{ $pesanan->status }}
            </p>

        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <h5>Produk yang Dipesan</h5>

            <div class="table-responsive">
                <table class="table table-bordered">

                    <thead class="table-light">
                        <tr>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($pesanan->detailPesanan as $detail)
                            <tr>
                                <td>{{ $detail->nama_produk }}</td>

                                <td>
                                    Rp{{ number_format($detail->harga, 0, ',', '.') }}
                                </td>

                                <td>{{ $detail->jumlah }}</td>

                                <td>
                                    Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            <h5 class="text-end mt-3">
                Total:
                Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
            </h5>

        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <h5>Update Status Pesanan</h5>

            <form action="{{ route('petugas.pesanan.status', $pesanan->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <select name="status" class="form-select mb-3" required>
                    <option value="Menunggu"
                        {{ $pesanan->status == 'Menunggu' ? 'selected' : '' }}>
                        Menunggu
                    </option>

                    <option value="Diproses"
                        {{ $pesanan->status == 'Diproses' ? 'selected' : '' }}>
                        Diproses
                    </option>

                    <option value="Selesai"
                        {{ $pesanan->status == 'Selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>
                </select>

                <button type="submit" class="btn btn-success">
                    Simpan Status
                </button>

                <a href="{{ route('petugas.pesanan.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>
@endsection
