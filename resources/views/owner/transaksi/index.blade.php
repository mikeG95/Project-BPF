@extends('layouts.owner')

@section('title', 'Data Transaksi')
@section('page-title', 'Data Transaksi')

@section('content')

@php
    $totalTrx      = $pesanans->count();
    $totalMenunggu = $pesanans->where('status', 'Menunggu')->count();
    $totalDiproses = $pesanans->where('status', 'Diproses')->count();
    $totalSelesai  = $pesanans->where('status', 'Selesai')->count();
@endphp

<style>
    /* ============ PAGE HEADER ============ */
    .trx-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .trx-header__eyebrow {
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

    .trx-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 20px;
        height: 1px;
        background: var(--kura-accent);
    }

    .trx-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.2;
    }

    .trx-header__sub {
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.5;
        max-width: 560px;
    }

    /* ============ ALERT ============ */
    .kura-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
        border-radius: var(--kura-radius);
        margin-bottom: 20px;
        font-size: 13.5px;
        line-height: 1.5;
    }

    .kura-alert__icon {
        flex-shrink: 0;
        width: 20px;
        height: 20px;
        margin-top: 1px;
    }

    .kura-alert__icon svg { width: 20px; height: 20px; }

    .kura-alert__body { flex: 1; }

    .kura-alert__close {
        flex-shrink: 0;
        width: 24px;
        height: 24px;
        display: grid;
        place-items: center;
        border: none;
        background: transparent;
        color: inherit;
        cursor: pointer;
        border-radius: 6px;
        opacity: .6;
        transition: opacity .15s ease, background .15s ease;
    }

    .kura-alert__close:hover { opacity: 1; background: rgba(0,0,0,.05); }
    .kura-alert__close svg { width: 14px; height: 14px; }

    .kura-alert--success {
        background: #E7F2EC;
        border: 1px solid rgba(47,107,79,.18);
        color: #2F6B4F;
    }

    /* ============ STATS ============ */
    .trx-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .trx-stat {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: transform .2s cubic-bezier(.2,.8,.2,1),
                    box-shadow .2s cubic-bezier(.2,.8,.2,1);
    }

    .trx-stat:hover {
        transform: translateY(-2px);
        box-shadow: var(--kura-shadow);
    }

    .trx-stat__icon {
        width: 40px;
        height: 40px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        flex-shrink: 0;
    }

    .trx-stat__icon svg { width: 19px; height: 19px; }

    .trx-stat--total    .trx-stat__icon { background: #E8EFF7; color: #17365D; }
    .trx-stat--pending  .trx-stat__icon { background: #FBF1DE; color: #966C1B; }
    .trx-stat--process  .trx-stat__icon { background: #E6EEF8; color: #2F5B91; }
    .trx-stat--done     .trx-stat__icon { background: #E7F2EC; color: #2F6B4F; }

    .trx-stat__label {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 5px;
    }

    .trx-stat__value {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 22px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0;
        line-height: 1.15;
        font-feature-settings: "tnum";
    }

    /* ============ PANEL ============ */
    .trx-panel {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .trx-panel__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 18px 22px;
        border-bottom: 1px solid var(--kura-border);
    }

    .trx-panel__title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
    }

    .trx-panel__title-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .trx-panel__title-icon svg { width: 16px; height: 16px; }

    .trx-panel__title h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .trx-panel__title p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .trx-panel__count {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 14px;
        background: #F3EFE7;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        color: var(--kura-ink-muted);
        font-feature-settings: "tnum";
        white-space: nowrap;
    }

    .trx-panel__count svg { width: 13px; height: 13px; opacity: .7; }

    /* ============ TABLE ============ */
    .trx-table {
        width: 100%;
        border-collapse: collapse;
    }

    .trx-table thead th {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        padding: 14px 18px;
        text-align: left;
        background: #FAF8F3;
        border-bottom: 1px solid var(--kura-border);
        white-space: nowrap;
    }

    .trx-table thead th.text-right { text-align: right; }

    .trx-table tbody td {
        padding: 14px 18px;
        font-size: 13.5px;
        color: var(--kura-ink);
        border-bottom: 1px solid #EFEBE3;
        vertical-align: middle;
        line-height: 1.5;
    }

    .trx-table tbody tr:last-child td { border-bottom: none; }
    .trx-table tbody tr { transition: background .15s ease; }
    .trx-table tbody tr:hover { background: #FAF8F3; }

    .trx-table__num {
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

    .trx-table__code {
        display: inline-flex;
        align-items: center;
        padding: 4px 9px;
        background: #F3EFE7;
        border-radius: 6px;
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-size: 11.5px;
        font-weight: 600;
        color: var(--kura-ink);
        letter-spacing: .02em;
        white-space: nowrap;
    }

    /* ---- Customer cell ---- */
    .trx-customer {
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .trx-customer__avatar {
        width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #E8EFF7;
        color: #17365D;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        flex-shrink: 0;
        letter-spacing: .02em;
    }

    .trx-customer__name {
        font-weight: 600;
        color: var(--kura-ink);
    }

    .trx-table__phone {
        font-size: 12.5px;
        color: var(--kura-ink-muted);
        font-feature-settings: "tnum";
        white-space: nowrap;
    }

    .trx-table__amount {
        font-weight: 600;
        color: var(--kura-ink);
        font-feature-settings: "tnum";
        white-space: nowrap;
        text-align: right;
    }

    /* ---- Status pills ---- */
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
    .trx-detail-btn {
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

    .trx-detail-btn svg { width: 13px; height: 13px; }

    .trx-detail-btn:hover {
        background: var(--kura-primary);
        border-color: var(--kura-primary);
        color: #fff;
    }

    /* ============ EMPTY ============ */
    .trx-empty {
        padding: 56px 24px;
        text-align: center;
    }

    .trx-empty__art {
        display: inline-block;
        margin-bottom: 18px;
        color: #CFC8B9;
    }

    .trx-empty__art svg { width: 84px; height: 84px; }

    .trx-empty h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 18px;
        color: var(--kura-ink);
        margin: 0 0 8px;
    }

    .trx-empty p {
        font-size: 13px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.55;
        max-width: 380px;
        margin-left: auto;
        margin-right: auto;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 1100px) {
        .trx-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 768px) {
        .trx-header__title { font-size: 21px; }
        .trx-stats { grid-template-columns: 1fr 1fr; gap: 12px; }
        .trx-panel__head { padding: 16px; }
        .trx-table thead th,
        .trx-table tbody td { padding: 12px 14px; }

        /* Hide No + No HP on mobile */
        .trx-table thead th:nth-child(1),
        .trx-table tbody td:nth-child(1),
        .trx-table thead th:nth-child(4),
        .trx-table tbody td:nth-child(4) { display: none; }
    }

    @media (max-width: 480px) {
        .trx-stats { grid-template-columns: 1fr; }
    }

    @media print {
        .trx-detail-btn { display: none !important; }
        .trx-stat { box-shadow: none !important; transform: none !important; }
    }
</style>

{{-- ============ ALERT ============ --}}
@if(session('success'))
    <div class="kura-alert kura-alert--success" role="status">
        <span class="kura-alert__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <path d="M8.5 12.5l2.5 2.5 4.5-5"/>
            </svg>
        </span>
        <div class="kura-alert__body">{{ session('success') }}</div>
        <button type="button" class="kura-alert__close" aria-label="Tutup" onclick="this.closest('.kura-alert').remove()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 6L6 18"/>
                <path d="M6 6l12 12"/>
            </svg>
        </button>
    </div>
@endif

{{-- ============ PAGE HEADER ============ --}}
<div class="trx-header">
    <div>
        <p class="trx-header__eyebrow">Penjualan</p>
        <h2 class="trx-header__title">Data Transaksi</h2>
        <p class="trx-header__sub">
            Pantau dan kelola seluruh pesanan yang masuk ke toko.
        </p>
    </div>
</div>

{{-- ============ STATS ============ --}}
@if($totalTrx > 0)
    <div class="trx-stats">

        <div class="trx-stat trx-stat--total">
            <div class="trx-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                    <path d="M9 8h6"/>
                    <path d="M9 12h6"/>
                    <path d="M9 16h4"/>
                </svg>
            </div>
            <div>
                <p class="trx-stat__label">Total Pesanan</p>
                <p class="trx-stat__value">{{ number_format($totalTrx, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="trx-stat trx-stat--pending">
            <div class="trx-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 8v4l3 2"/>
                </svg>
            </div>
            <div>
                <p class="trx-stat__label">Menunggu</p>
                <p class="trx-stat__value">{{ number_format($totalMenunggu, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="trx-stat trx-stat--process">
            <div class="trx-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3v10"/>
                    <path d="M8 9l4 4 4-4"/>
                    <path d="M4 15v4a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-4"/>
                </svg>
            </div>
            <div>
                <p class="trx-stat__label">Diproses</p>
                <p class="trx-stat__value">{{ number_format($totalDiproses, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="trx-stat trx-stat--done">
            <div class="trx-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M8.5 12.5l2.5 2.5 4.5-5"/>
                </svg>
            </div>
            <div>
                <p class="trx-stat__label">Selesai</p>
                <p class="trx-stat__value">{{ number_format($totalSelesai, 0, ',', '.') }}</p>
            </div>
        </div>

    </div>
@endif

{{-- ============ PANEL ============ --}}
<div class="trx-panel">

    <div class="trx-panel__head">
        <div class="trx-panel__title">
            <span class="trx-panel__title-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                    <path d="M9 8h6"/>
                    <path d="M9 12h6"/>
                    <path d="M9 16h4"/>
                </svg>
            </span>
            <div>
                <h2>Daftar Transaksi</h2>
                <p>Informasi seluruh pesanan yang tercatat di toko.</p>
            </div>
        </div>

        <span class="trx-panel__count">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            </svg>
            {{ number_format($totalTrx, 0, ',', '.') }} Pesanan
        </span>
    </div>

    <div class="table-responsive">
        <table class="trx-table">
            <thead>
                <tr>
                    <th style="width: 56px;">No</th>
                    <th>No Pesanan</th>
                    <th>Nama Pembeli</th>
                    <th>No HP</th>
                    <th class="text-right">Total</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pesanans as $pesanan)
                    <tr>
                        <td>
                            <span class="trx-table__num">{{ $loop->iteration }}</span>
                        </td>

                        <td>
                            <span class="trx-table__code">#{{ $pesanan->id }}</span>
                        </td>

                        <td>
                            <span class="trx-customer">
                                <span class="trx-customer__avatar" aria-hidden="true">
                                    {{ mb_substr($pesanan->nama_pembeli, 0, 1) }}
                                </span>
                                <span class="trx-customer__name">{{ $pesanan->nama_pembeli }}</span>
                            </span>
                        </td>

                        <td>
                            <span class="trx-table__phone">{{ $pesanan->no_hp }}</span>
                        </td>

                        <td>
                            <div class="trx-table__amount">
                                Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                            </div>
                        </td>

                        <td>
                            @if($pesanan->status == 'Menunggu')
                                <span class="status-pill status-pill--pending">Menunggu</span>
                            @elseif($pesanan->status == 'Diproses')
                                <span class="status-pill status-pill--process">Diproses</span>
                            @elseif($pesanan->status == 'Selesai')
                                <span class="status-pill status-pill--done">Selesai</span>
                            @else
                                <span class="status-pill status-pill--neutral">{{ $pesanan->status }}</span>
                            @endif
                        </td>

                        <td style="text-align: right;">
                            <a href="{{ route('owner.transaksi.show', $pesanan->id) }}"
                               class="trx-detail-btn">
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
                        <td colspan="7">
                            <div class="trx-empty">
                                <div class="trx-empty__art" aria-hidden="true">
                                    <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14 8h28l10 10v38H14V8z"/>
                                        <path d="M42 8v10h10"/>
                                        <path d="M22 30h20"/>
                                        <path d="M22 38h20"/>
                                        <path d="M22 46h12"/>
                                    </svg>
                                </div>
                                <h3>Belum ada transaksi</h3>
                                <p>Transaksi akan muncul di sini setelah pelanggan melakukan pemesanan.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
