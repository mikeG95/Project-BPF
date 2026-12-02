<h6 class="mt-4">Riwayat Pembayaran</h6>

@forelse($pesanan->pembayarans as $pembayaran)
    <div class="border rounded p-3 mb-2">
        <p class="mb-1">
            <strong>Jumlah:</strong>
            Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
        </p>

        <p class="mb-1">
            <strong>Keterangan:</strong>
            {{ $pembayaran->keterangan ?? '-' }}
        </p>

        <p class="mb-0">
            <strong>Tanggal:</strong>
            {{ $pembayaran->created_at->format('d-m-Y H:i') }}
        </p>
    </div>
@empty
    <p class="text-muted">Belum ada pembayaran.</p>
@endforelse