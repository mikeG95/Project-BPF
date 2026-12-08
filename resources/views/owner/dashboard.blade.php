@extends('layouts.owner')

@section('title', 'Dashboard Pemilik')
@section('page-title', 'Dashboard')

@section('content')

<style>
    /* ============ DASHBOARD ============ */
    .dash-welcome {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 28px;
    }

    .dash-welcome__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .16em;
        color: var(--kura-ink-muted);
        margin: 0 0 10px;
    }

    .dash-welcome__eyebrow::before {
        content: "";
        display: inline-block;
        width: 20px;
        height: 1px;
        background: var(--kura-accent);
    }

    .dash-welcome__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.2;
    }

    .dash-welcome__sub {
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.5;
    }

    .dash-date {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 999px;
        font-size: 12.5px;
        color: var(--kura-ink-muted);
        font-weight: 500;
        white-space: nowrap;
    }

    .dash-date svg {
        width: 14px;
        height: 14px;
        color: var(--kura-accent);
        flex-shrink: 0;
    }

    /* ---- Stat cards ---- */
    .dash-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 28px;
    }

    .stat-card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        padding: 22px 22px 18px;
        display: flex;
        flex-direction: column;
        transition: transform .2s cubic-bezier(.2,.8,.2,1),
                    box-shadow .2s cubic-bezier(.2,.8,.2,1),
                    border-color .2s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--kura-shadow);
        border-color: #d8d3c9;
    }

    .stat-card__head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .stat-card__label {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 8px;
    }

    .stat-card__value {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0;
        line-height: 1.15;
        font-feature-settings: "tnum", "lnum";
        word-break: break-word;
    }

    .stat-card__icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        flex-shrink: 0;
    }

    .stat-card__icon svg {
        width: 20px;
        height: 20px;
    }

    .stat-card--barang  .stat-card__icon { background: #E8EFF7; color: #17365D; }
    .stat-card--trx     .stat-card__icon { background: #E7F2EC; color: #2F6B4F; }
    .stat-card--customer .stat-card__icon { background: var(--kura-accent-soft); color: var(--kura-accent); }
    .stat-card--income  .stat-card__icon { background: #F6E3E0; color: #A83B2E; }

    .stat-card__footer {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: auto;
        padding-top: 14px;
        border-top: 1px solid var(--kura-border);
        font-size: 12px;
        color: var(--kura-ink-muted);
        line-height: 1.4;
    }

    .stat-card__footer svg {
        width: 13px;
        height: 13px;
        flex-shrink: 0;
        opacity: .8;
    }

    /* ---- Table card ---- */
    .dash-panel {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .dash-panel__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 20px 22px;
        border-bottom: 1px solid var(--kura-border);
    }

    .dash-panel__title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
    }

    .dash-panel__title-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .dash-panel__title-icon svg {
        width: 16px;
        height: 16px;
    }

    .dash-panel__title h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 17px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .dash-panel__title p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .dash-panel__cta {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 14px;
        background: transparent;
        border: 1px solid var(--kura-border);
        border-radius: 9px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--kura-ink);
        text-decoration: none;
        transition: all .18s ease;
        white-space: nowrap;
    }

    .dash-panel__cta svg {
        width: 14px;
        height: 14px;
        transition: transform .2s ease;
    }

    .dash-panel__cta:hover {
        background: var(--kura-primary);
        border-color: var(--kura-primary);
        color: #fff;
    }

    .dash-panel__cta:hover svg { transform: translateX(3px); }

    /* ---- Table ---- */
    .dash-table {
        width: 100%;
        border-collapse: collapse;
    }

    .dash-table thead th {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        padding: 14px 22px;
        text-align: left;
        background: #FAF8F3;
        border-bottom: 1px solid var(--kura-border);
        white-space: nowrap;
    }

    .dash-table tbody td {
        padding: 16px 22px;
        font-size: 13.5px;
        color: var(--kura-ink);
        border-bottom: 1px solid #EFEBE3;
        vertical-align: middle;
        line-height: 1.5;
    }

    .dash-table tbody tr:last-child td { border-bottom: none; }

    .dash-table tbody tr { transition: background .15s ease; }
    .dash-table tbody tr:hover { background: #FAF8F3; }

    .dash-table__num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 26px;
        height: 26px;
        padding: 0 7px;
        background: #F3EFE7;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
        color: var(--kura-ink-muted);
        font-feature-settings: "tnum";
    }

    .dash-table__customer {
        font-weight: 600;
        color: var(--kura-ink);
    }

    .dash-table__date {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        color: var(--kura-ink-muted);
        white-space: nowrap;
    }

    .dash-table__date svg {
        width: 12px;
        height: 12px;
        flex-shrink: 0;
        opacity: .7;
    }

    .dash-table__amount {
        font-weight: 600;
        color: var(--kura-ink);
        font-feature-settings: "tnum";
        white-space: nowrap;
    }

    /* ---- Status badge ---- */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px 5px 9px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: .01em;
        white-space: nowrap;
    }

    .status-pill::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    .status-pill--pending {
        background: #FBF1DE;
        color: #966C1B;
    }

    .status-pill--process {
        background: #E6EEF8;
        color: #2F5B91;
    }

    .status-pill--done {
        background: #E7F2EC;
        color: #2F6B4F;
    }

    .status-pill--neutral {
        background: #EDE9E1;
        color: #5D6C7B;
    }

    /* ---- Detail button ---- */
    .dash-detail-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        color: var(--kura-ink);
        text-decoration: none;
        transition: all .15s ease;
        white-space: nowrap;
    }

    .dash-detail-btn svg {
        width: 13px;
        height: 13px;
    }

    .dash-detail-btn:hover {
        background: var(--kura-primary);
        border-color: var(--kura-primary);
        color: #fff;
    }

    /* ---- Empty state ---- */
    .dash-empty {
        padding: 56px 24px;
        text-align: center;
    }

    .dash-empty__art {
        display: inline-block;
        margin-bottom: 18px;
        color: #CFC8B9;
    }

    .dash-empty__art svg {
        width: 72px;
        height: 72px;
    }

    .dash-empty h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 17px;
        color: var(--kura-ink);
        margin: 0 0 6px;
    }

    .dash-empty p {
        font-size: 13px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.55;
    }

    /* ---- Responsive ---- */
    @media (max-width: 1200px) {
        .dash-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 640px) {
        .dash-stats { grid-template-columns: 1fr; gap: 14px; }
        .dash-welcome__title { font-size: 21px; }
        .dash-panel__head { padding: 16px; }
        .dash-table thead th,
        .dash-table tbody td { padding: 12px 16px; }

        /* Hide some columns on mobile */
        .dash-table thead th:nth-child(3),
        .dash-table tbody td:nth-child(3) { display: none; }
    }

    /* ---- Print ---- */
    @media print {
        .dash-panel__cta,
        .dash-detail-btn { display: none !important; }
        .stat-card { box-shadow: none !important; transform: none !important; }
    }
</style>

{{-- ============ WELCOME HEADER ============ --}}
<div class="dash-welcome">
    <div>
        <p class="dash-welcome__eyebrow">Ringkasan Hari Ini</p>
        <h2 class="dash-welcome__title">
            Selamat datang, {{ auth()->user()->name }}.
        </h2>
        <p class="dash-welcome__sub">
            Berikut aktivitas terkini dari Toko Kulim Sejahtera.
        </p>
    </div>

    <div class="dash-date">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="5" width="18" height="16" rx="2.5"/>
            <path d="M3 10h18"/>
            <path d="M8 3v4"/>
            <path d="M16 3v4"/>
        </svg>
        {{ now()->translatedFormat('l, d F Y') }}
    </div>
</div>


{{-- ============ STATISTIK ============ --}}
<div class="dash-stats">

    {{-- TOTAL BARANG --}}
    <div class="stat-card stat-card--barang">
        <div class="stat-card__head">
            <div>
                <p class="stat-card__label">Total Barang</p>
                <p class="stat-card__value">{{ number_format($totalBarang, 0, ',', '.') }}</p>
            </div>
            <div class="stat-card__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                    <path d="M3 7v10l9 4 9-4V7"/>
                    <path d="M12 11v10"/>
                </svg>
            </div>
        </div>
        <div class="stat-card__footer">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 8v4l3 2"/>
            </svg>
            Jumlah produk terdaftar
        </div>
    </div>

    {{-- TOTAL TRANSAKSI --}}
    <div class="stat-card stat-card--trx">
        <div class="stat-card__head">
            <div>
                <p class="stat-card__label">Total Transaksi</p>
                <p class="stat-card__value">{{ number_format($totalTransaksi, 0, ',', '.') }}</p>
            </div>
            <div class="stat-card__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3h2l2.5 12.5a2 2 0 0 0 2 1.5h7a2 2 0 0 0 2-1.6L20 8H6"/>
                    <circle cx="9" cy="20" r="1.5"/>
                    <circle cx="17" cy="20" r="1.5"/>
                </svg>
            </div>
        </div>
        <div class="stat-card__footer">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
            </svg>
            Jumlah pesanan tercatat
        </div>
    </div>

    {{-- TOTAL PELANGGAN --}}
    <div class="stat-card stat-card--customer">
        <div class="stat-card__head">
            <div>
                <p class="stat-card__label">Total Pelanggan</p>
                <p class="stat-card__value">{{ number_format($totalPelanggan, 0, ',', '.') }}</p>
            </div>
            <div class="stat-card__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="8" r="3.5"/>
                    <path d="M2 20c0-3.5 3-6 7-6s7 2.5 7 6"/>
                    <path d="M17 5.5a3 3 0 0 1 0 6"/>
                    <path d="M22 20c0-2.5-1.5-4.5-4-5.5"/>
                </svg>
            </div>
        </div>
        <div class="stat-card__footer">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M9 12l2 2 4-4"/>
                <circle cx="12" cy="12" r="9"/>
            </svg>
            Pelanggan bertransaksi
        </div>
    </div>

    {{-- PENDAPATAN --}}
    <div class="stat-card stat-card--income">
        <div class="stat-card__head">
            <div>
                <p class="stat-card__label">Pendapatan</p>
                <p class="stat-card__value">Rp{{ number_format($pendapatan, 0, ',', '.') }}</p>
            </div>
            <div class="stat-card__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2v20"/>
                    <path d="M17 6.5a4 4 0 0 0-4-2.5H10a3.5 3.5 0 0 0 0 7h4a3.5 3.5 0 0 1 0 7h-3a4 4 0 0 1-4-2.5"/>
                </svg>
            </div>
        </div>
        <div class="stat-card__footer">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 18l5-6 4 3 7-9"/>
                <path d="M15 6h5v5"/>
            </svg>
            Total transaksi selesai
        </div>
    </div>

</div>


{{-- ============ TRANSAKSI TERBARU ============ --}}
<div class="dash-panel">

    <div class="dash-panel__head">
        <div class="dash-panel__title">
            <span class="dash-panel__title-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                    <path d="M9 8h6"/>
                    <path d="M9 12h6"/>
                    <path d="M9 16h4"/>
                </svg>
            </span>
            <div>
                <h2>Transaksi Terbaru</h2>
                <p>Daftar transaksi yang baru masuk ke toko.</p>
            </div>
        </div>

        <a href="{{ route('owner.transaksi.index') }}" class="dash-panel__cta">
            Lihat Semua
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14"/>
                <path d="M13 6l6 6-6 6"/>
            </svg>
        </a>
    </div>

    <div class="table-responsive">
        <table class="dash-table">
            <thead>
                <tr>
                    <th style="width: 56px;">No</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transaksiTerbaru as $transaksi)
                    <tr>
                        <td>
                            <span class="dash-table__num">{{ $loop->iteration }}</span>
                        </td>

                        <td>
                            <span class="dash-table__customer">{{ $transaksi->nama_pembeli }}</span>
                        </td>

                        <td>
                            <span class="dash-table__date">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 8v4l3 2"/>
                                </svg>
                                {{ $transaksi->created_at->format('d M Y, H:i') }}
                            </span>
                        </td>

                        <td>
                            <span class="dash-table__amount">
                                Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}
                            </span>
                        </td>

                        <td>
                            @if($transaksi->status == 'Menunggu')
                                <span class="status-pill status-pill--pending">Menunggu</span>
                            @elseif($transaksi->status == 'Diproses')
                                <span class="status-pill status-pill--process">Diproses</span>
                            @elseif($transaksi->status == 'Selesai')
                                <span class="status-pill status-pill--done">Selesai</span>
                            @else
                                <span class="status-pill status-pill--neutral">{{ $transaksi->status }}</span>
                            @endif
                        </td>

                        <td style="text-align: right;">
                            <a href="{{ route('owner.transaksi.show', $transaksi->id) }}"
                               class="dash-detail-btn">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="dash-empty">
                                <div class="dash-empty__art" aria-hidden="true">
                                    <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14 8h28l10 10v38H14V8z"/>
                                        <path d="M42 8v10h10"/>
                                        <path d="M22 30h20"/>
                                        <path d="M22 38h20"/>
                                        <path d="M22 46h12"/>
                                    </svg>
                                </div>
                                <h3>Belum ada transaksi</h3>
                                <p>Transaksi baru akan muncul di sini setelah pelanggan melakukan pemesanan.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
