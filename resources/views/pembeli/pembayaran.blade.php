
@extends('layouts.pembeli')

@section('title', 'Pembayaran')
@section('page-title', 'Pembayaran Pesanan')

@section('content')

<div class="container-fluid px-0">

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: #17365D;">
            Pembayaran Pesanan
        </h4>
        <p class="text-muted mb-0">
            Pilih metode pembayaran untuk menyelesaikan pesanan Anda.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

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

    <div class="row g-4">

        {{-- INFORMASI PESANAN --}}
        <div class="col-lg-5">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">
                        Ringkasan Pesanan
                    </h5>

                    <div class="mb-3">
                        <small class="text-muted">Nomor Pesanan</small>
                        <div class="fw-semibold">
                            #{{ $pesanan->id }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Nama Pembeli</small>
                        <div class="fw-semibold">
                            {{ $pesanan->nama_pembeli }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Jenis Pembelian</small>
                        <div>
                            <span class="badge bg-primary">
                                {{ strtoupper($pesanan->jenis_pembelian) }}
                            </span>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Pesanan</span>
                        <span class="fw-semibold">
                            Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Sudah Dibayar</span>
                        <span class="text-success fw-semibold">
                            Rp{{ number_format($totalDibayar, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Sisa Tagihan</span>
                        <span class="text-danger fw-semibold">
                            Rp{{ number_format($sisaPembayaran, 0, ',', '.') }}
                        </span>
                    </div>

                    <hr>

                    <div class="rounded-3 p-3" style="background: #edf3fa;">

                        <small class="text-muted">
                            Nominal Pembayaran Saat Ini
                        </small>

                        <h3 class="fw-bold mb-0 mt-1" style="color: #17365D;">
                            Rp{{ number_format($jumlahBayar, 0, ',', '.') }}
                        </h3>

                        @if($pesanan->jenis_pembelian === 'grosir' && $totalDibayar <= 0)
                            <small class="text-muted">
                                Pembayaran awal DP 50%.
                            </small>
                        @else
                            <small class="text-muted">
                                Pelunasan sisa tagihan.
                            </small>
                        @endif

                    </div>

                </div>
            </div>

        </div>

        {{-- METODE PEMBAYARAN --}}
        <div class="col-lg-7">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-2">
                        Pilih Metode Pembayaran
                    </h5>

                    <p class="text-muted small mb-4">
                        Pilih salah satu metode pembayaran berikut.
                    </p>

                    <form action="{{ route('pembeli.pembayaran.proses', $pesanan->id) }}"
                        method="POST">

                        @csrf

                        {{-- E-WALLET --}}
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-wallet2 me-2"></i>
                            E-Wallet
                        </h6>

                        <div class="row g-2 mb-4">

                            @foreach([
                                'gopay' => 'GoPay',
                                'ovo' => 'OVO',
                                'dana' => 'DANA',
                                'shopeepay' => 'ShopeePay'
                            ] as $value => $label)

                                <div class="col-md-6">
                                    <label class="payment-option w-100">
                                        <input type="radio"
                                            name="metode_pembayaran"
                                            value="{{ $value }}"
                                            required>

                                        <span class="payment-content">
                                            <i class="bi bi-phone fs-4"></i>
                                            <span class="fw-semibold">
                                                {{ $label }}
                                            </span>
                                        </span>
                                    </label>
                                </div>

                            @endforeach

                        </div>

                        {{-- TRANSFER BANK --}}
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-bank me-2"></i>
                            Transfer Bank
                        </h6>

                        <div class="row g-2 mb-4">

                            @foreach([
                                'bca' => 'BCA',
                                'bri' => 'BRI',
                                'bni' => 'BNI',
                                'mandiri' => 'Mandiri'
                            ] as $value => $label)

                                <div class="col-md-6">
                                    <label class="payment-option w-100">
                                        <input type="radio"
                                            name="metode_pembayaran"
                                            value="{{ $value }}"
                                            required>

                                        <span class="payment-content">
                                            <i class="bi bi-bank fs-4"></i>
                                            <span class="fw-semibold">
                                                {{ $label }}
                                            </span>
                                        </span>
                                    </label>
                                </div>

                            @endforeach

                        </div>

                        {{-- PEMBAYARAN DIGITAL --}}
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-qr-code me-2"></i>
                            Pembayaran Digital
                        </h6>

                        <div class="row g-2 mb-4">

                            <div class="col-md-6">
                                <label class="payment-option w-100">
                                    <input type="radio"
                                        name="metode_pembayaran"
                                        value="qris"
                                        required>

                                    <span class="payment-content">
                                        <i class="bi bi-qr-code fs-4"></i>
                                        <span class="fw-semibold">
                                            QRIS Simulasi
                                        </span>
                                    </span>
                                </label>
                            </div>

                            <div class="col-md-6">
                                <label class="payment-option w-100">
                                    <input type="radio"
                                        name="metode_pembayaran"
                                        value="cod"
                                        required>

                                    <span class="payment-content">
                                        <i class="bi bi-shop fs-4"></i>
                                        <span class="fw-semibold">
                                            Bayar Langsung di Toko
                                        </span>
                                    </span>
                                </label>
                            </div>

                        </div>

                        {{-- INFORMASI METODE PEMBAYARAN --}}
                        <div id="payment-info"
                            class="alert alert-secondary d-none">

                            <h6 class="fw-bold mb-2" id="payment-title"></h6>

                            <div id="payment-description"></div>

                        </div>

                        {{-- INFORMASI SIMULASI --}}
                        <div class="alert alert-info small">
                            <i class="bi bi-info-circle me-1"></i>
                            Ini adalah sistem pembayaran simulasi untuk keperluan demonstrasi.
                            Tidak ada transaksi uang sungguhan.
                        </div>

                        {{-- TOMBOL --}}
                        <div class="d-flex flex-wrap gap-2">

                            <a href="{{ route('pembeli.riwayat') }}"
                                class="btn btn-light border px-4">
                                Kembali
                            </a>

                            <button type="submit"
                                class="btn btn-primary px-4"
                                id="payment-submit"
                                style="background: #17365D; border-color: #17365D;">

                                <i class="bi bi-check-circle me-1"></i>
                                Konfirmasi Pembayaran

                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

<style>
    .payment-option {
        display: block;
        cursor: pointer;
    }

    .payment-option input {
        display: none;
    }

    .payment-content {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px;
        border: 1px solid #dee2e6;
        border-radius: 10px;
        transition: .2s;
        color: #17365D;
        background: #fff;
    }

    .payment-option input:checked + .payment-content {
        border: 2px solid #17365D;
        background: #edf3fa;
    }

    .payment-content:hover {
        border-color: #17365D;
    }

    .payment-info-cod {
        background: #fff3cd;
        border-color: #ffecb5;
    }

    .payment-info-digital {
        background: #e7f1ff;
        border-color: #b6d4fe;
    }
</style>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const paymentRadios = document.querySelectorAll(
        'input[name="metode_pembayaran"]'
    );

    const paymentInfo = document.getElementById('payment-info');
    const paymentTitle = document.getElementById('payment-title');
    const paymentDescription = document.getElementById('payment-description');
    const paymentSubmit = document.getElementById('payment-submit');

    // Nominal pembayaran dari Laravel
    const nominal = "{{ number_format($jumlahBayar, 0, ',', '.') }}";

    // Informasi setiap metode pembayaran
    const paymentMethods = {

        gopay: {
            title: 'Pembayaran GoPay',
            description: 'Metode GoPay dipilih. Sistem ini masih berupa simulasi dan belum terhubung dengan aplikasi GoPay.',
            type: 'digital'
        },

        ovo: {
            title: 'Pembayaran OVO',
            description: 'Metode OVO dipilih. Sistem ini masih berupa simulasi dan belum terhubung dengan aplikasi OVO.',
            type: 'digital'
        },

        dana: {
            title: 'Pembayaran DANA',
            description: 'Metode DANA dipilih. Sistem ini masih berupa simulasi dan belum terhubung dengan aplikasi DANA.',
            type: 'digital'
        },

        shopeepay: {
            title: 'Pembayaran ShopeePay',
            description: 'Metode ShopeePay dipilih. Sistem ini masih berupa simulasi dan belum terhubung dengan aplikasi ShopeePay.',
            type: 'digital'
        },

        bca: {
            title: 'Transfer Bank BCA',
            description: 'Metode transfer BCA dipilih. Sistem ini masih berupa simulasi dan belum menyediakan nomor rekening pembayaran sungguhan.',
            type: 'digital'
        },

        bri: {
            title: 'Transfer Bank BRI',
            description: 'Metode transfer BRI dipilih. Sistem ini masih berupa simulasi dan belum menyediakan nomor rekening pembayaran sungguhan.',
            type: 'digital'
        },

        bni: {
            title: 'Transfer Bank BNI',
            description: 'Metode transfer BNI dipilih. Sistem ini masih berupa simulasi dan belum menyediakan nomor rekening pembayaran sungguhan.',
            type: 'digital'
        },

        mandiri: {
            title: 'Transfer Bank Mandiri',
            description: 'Metode transfer Mandiri dipilih. Sistem ini masih berupa simulasi dan belum menyediakan nomor rekening pembayaran sungguhan.',
            type: 'digital'
        },

        qris: {
            title: 'Pembayaran QRIS',
            description: 'QRIS simulasi dipilih. Belum tersedia kode QR aktif. Konfirmasi hanya akan menjalankan proses simulasi pada aplikasi.',
            type: 'digital'
        },

        cod: {
            title: 'Bayar Langsung di Toko',
            description: `
                <p class="mb-2">
                    Silakan siapkan uang sebesar:
                </p>

                <h4 class="fw-bold mb-2">
                    Rp${nominal}
                </h4>

                <p class="mb-0">
                    Pembayaran dilakukan langsung kepada petugas toko.
                    Pesanan akan tetap berstatus Menunggu sampai petugas
                    mencatat pembayaran Anda.
                </p>
            `,
            type: 'cod'
        }

    };

    // Fungsi menampilkan informasi metode pembayaran
    function updatePaymentInfo() {

        const selected = document.querySelector(
            'input[name="metode_pembayaran"]:checked'
        );

        if (!selected) {
            paymentInfo.classList.add('d-none');
            return;
        }

        const method = paymentMethods[selected.value];

        if (!method) {
            paymentInfo.classList.add('d-none');
            return;
        }

        paymentInfo.classList.remove(
            'd-none',
            'payment-info-cod',
            'payment-info-digital'
        );

        paymentTitle.textContent = method.title;
        paymentDescription.innerHTML = method.description;

        if (method.type === 'cod') {

            paymentInfo.classList.add('payment-info-cod');

            paymentSubmit.innerHTML =
                '<i class="bi bi-check-circle me-1"></i> Konfirmasi Pesanan';

        } else {

            paymentInfo.classList.add('payment-info-digital');

            paymentSubmit.innerHTML =
                '<i class="bi bi-check-circle me-1"></i> Konfirmasi Pembayaran';

        }

    }

    // Jalankan ketika metode pembayaran dipilih
    paymentRadios.forEach(function (radio) {

        radio.addEventListener('change', updatePaymentInfo);

    });

    // Periksa pilihan awal
    updatePaymentInfo();

});
</script>


@endsection
