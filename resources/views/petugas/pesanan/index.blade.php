@extends('layouts.petugas')

@section('title', 'Data Pesanan')
@section('page-title', 'Data Pesanan')

@section('content')

@php
    $totalTrx      = $pesanans->count();
    $totalMenunggu = $pesanans->where('status', 'Menunggu')->count();
    $totalDiproses = $pesanans->where('status', 'Diproses')->count();
    $totalSelesai  = $pesanans->where('status', 'Selesai')->count();
@endphp

<style>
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

    /* ============ PAGE HEADER ============ */
    .psn-header {
        margin-bottom: 24px;
    }

    .psn-header__eyebrow {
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

    .psn-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 20px;
        height: 1px;
        background: var(--kura-accent);
    }

    .psn-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.2;
    }

    .psn-header__sub {
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.5;
        max-width: 560px;
    }

    /* ============ STATS ============ */
    .psn-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .psn-stat {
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

    .psn-stat:hover {
        transform: translateY(-2px);
        box-shadow: var(--kura-shadow);
    }

    .psn-stat__icon {
        width: 40px;
        height: 40px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        flex-shrink: 0;
    }

    .psn-stat__icon svg { width: 19px; height: 19px; }

    .psn-stat--total   .psn-stat__icon { background: #E8EFF7; color: #17365D; }
    .psn-stat--pending .psn-stat__icon { background: #FBF1DE; color: #966C1B; }
    .psn-stat--process .psn-stat__icon { background: #E6EEF8; color: #2F5B91; }
    .psn-stat--done    .psn-stat__icon { background: #E7F2EC; color: #2F6B4F; }

    .psn-stat__label {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 5px;
    }

    .psn-stat__value {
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
    .psn-panel {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .psn-panel__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 18px 22px;
        border-bottom: 1px solid var(--kura-border);
    }

    .psn-panel__title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
    }

    .psn-panel__title-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .psn-panel__title-icon svg { width: 16px; height: 16px; }

    .psn-panel__title h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .psn-panel__title p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .psn-panel__count {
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

    .psn-panel__count svg { width: 13px; height: 13px; opacity: .7; }

    /* ============ TABLE ============ */
    .psn-table {
        width: 100%;
        border-collapse: collapse;
    }

    .psn-table thead th {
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

    .psn-table thead th.text-right { text-align: right; }

    .psn-table tbody td {
        padding: 14px 18px;
        font-size: 13.5px;
        color: var(--kura-ink);
        border-bottom: 1px solid #EFEBE3;
        vertical-align: middle;
        line-height: 1.5;
    }

    .psn-table tbody tr:last-child td { border-bottom: none; }
    .psn-table tbody tr { transition: background .15s ease; }
    .psn-table tbody tr:hover { background: #FAF8F3; }

    .psn-table__num {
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

    /* ---- Customer cell ---- */
    .psn-customer {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .psn-customer__avatar {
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

    .psn-customer__name {
        font-weight: 600;
        color: var(--kura-ink);
    }

    .psn-table__phone {
        font-size: 12.5px;
        color: var(--kura-ink-muted);
        font-feature-settings: "tnum";
        white-space: nowrap;
    }

    .psn-table__amount {
        font-weight: 600;
        color: var(--kura-ink);
        font-feature-settings: "tnum";
        white-space: nowrap;
        text-align: right;
    }

    .psn-table__date {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        color: var(--kura-ink-muted);
        white-space: nowrap;
    }

    .psn-table__date svg {
        width: 12px;
        height: 12px;
        opacity: .7;
        flex-shrink: 0;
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

    .status-pill--pending { background: #FBF1DE; color: #966C1B; }
    .status-pill--process { background: #E6EEF8; color: #2F5B91; }
    .status-pill--done    { background: #E7F2EC; color: #2F6B4F; }
    .status-pill--neutral { background: #EDE9E1; color: #5D6C7B; }

    /* ---- Detail button ---- */
    .psn-detail-btn {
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

    .psn-detail-btn svg { width: 13px; height: 13px; }

    .psn-detail-btn:hover {
        background: var(--kura-primary);
        border-color: var(--kura-primary);
        color: #fff;
    }

    /* ============ EMPTY ============ */
    .psn-empty {
        padding: 56px 24px;
        text-align: center;
    }

    .psn-empty__art {
        display: inline-block;
        margin-bottom: 18px;
        color: #CFC8B9;
    }

    .psn-empty__art svg { width: 84px; height: 84px; }

    .psn-empty h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 18px;
        color: var(--kura-ink);
        margin: 0 0 8px;
    }

    .psn-empty p {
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
        .psn-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 768px) {
        .psn-header__title { font-size: 21px; }
        .psn-stats { grid-template-columns: 1fr 1fr; gap: 12px; }
        .psn-panel__head { padding: 16px; }
        .psn-table thead th,
        .psn-table tbody td { padding: 12px 14px; }

        /* Hide No + No HP + Tanggal di mobile */
        .psn-table thead th:nth-child(1),
        .psn-table tbody td:nth-child(1),
        .psn-table thead th:nth-child(3),
        .psn-table tbody td:nth-child(3),
        .psn-table thead th:nth-child(6),
        .psn-table tbody td:nth-child(6) { display: none; }
    }

    @media (max-width: 480px) {
        .psn-stats { grid-template-columns: 1fr; }
    }

    @media print {
        .psn-detail-btn { display: none !important; }
        .psn-stat { box-shadow: none !important; transform: none !important; }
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
<div class="psn-header">
    <p class="psn-header__eyebrow">Operasional</p>
    <h2 class="psn-header__title">Daftar Pesanan</h2>
    <p class="psn-header__sub">
        Kelola pesanan pelanggan toko Kulim Sejahtera.
    </p>
</div>

{{-- ============ STATS ============ --}}
@if($totalTrx > 0)
    <div class="psn-stats">

        <div class="psn-stat psn-stat--total">
            <div class="psn-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                    <path d="M9 8h6"/>
                    <path d="M9 12h6"/>
                    <path d="M9 16h4"/>
                </svg>
            </div>
            <div>
                <p class="psn-stat__label">Total Pesanan</p>
                <p class="psn-stat__value">{{ number_format($totalTrx, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="psn-stat psn-stat--pending">
            <div class="psn-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 8v4l3 2"/>
                </svg>
            </div>
            <div>
                <p class="psn-stat__label">Menunggu</p>
                <p class="psn-stat__value">{{ number_format($totalMenunggu, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="psn-stat psn-stat--process">
            <div class="psn-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3v10"/>
                    <path d="M8 9l4 4 4-4"/>
                    <path d="M4 15v4a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-4"/>
                </svg>
            </div>
            <div>
                <p class="psn-stat__label">Diproses</p>
                <p class="psn-stat__value">{{ number_format($totalDiproses, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="psn-stat psn-stat--done">
            <div class="psn-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M8.5 12.5l2.5 2.5 4.5-5"/>
                </svg>
            </div>
            <div>
                <p class="psn-stat__label">Selesai</p>
                <p class="psn-stat__value">{{ number_format($totalSelesai, 0, ',', '.') }}</p>
            </div>
        </div>

    </div>
@endif

{{-- ============ PANEL ============ --}}
<div class="psn-panel">

    <div class="psn-panel__head">
        <div class="psn-panel__title">
            <span class="psn-panel__title-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                    <path d="M9 8h6"/>
                    <path d="M9 12h6"/>
                    <path d="M9 16h4"/>
                </svg>
            </span>
            <div>
                <h2>Daftar Pesanan</h2>
                <p>Informasi seluruh pesanan yang masuk ke toko.</p>
            </div>
        </div>

        <span class="psn-panel__count">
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
        <table class="psn-table">
            <thead>
                <tr>
                    <th style="width: 56px;">No</th>
                    <th>Nama Pembeli</th>
                    <th>No. HP</th>
                    <th class="text-right">Total Harga</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pesanans as $pesanan)
                    <tr>
                        <td>
                            <span class="psn-table__num">{{ $loop->iteration }}</span>
                        </td>

                        <td>
                            <span class="psn-customer">
                                <span class="psn-customer__avatar" aria-hidden="true">
                                    {{ mb_substr($pesanan->nama_pembeli, 0, 1) }}
                                </span>
                                <span class="psn-customer__name">{{ $pesanan->nama_pembeli }}</span>
                            </span>
                        </td>

                        <td>
                            <span class="psn-table__phone">{{ $pesanan->no_hp }}</span>
                        </td>

                        <td>
                            <div class="psn-table__amount">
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

                        <td>
                            <span class="psn-table__date">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 8v4l3 2"/>
                                </svg>
                                {{ $pesanan->created_at->format('d M Y, H:i') }}
                            </span>
                        </td>

                        <td style="text-align: right;">
                            <a href="{{ route('petugas.pesanan.show', $pesanan->id) }}"
                               class="psn-detail-btn">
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
                            <div class="psn-empty">
                                <div class="psn-empty__art" aria-hidden="true">
                                    <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14 8h28l10 10v38H14V8z"/>
                                        <path d="M42 8v10h10"/>
                                        <path d="M22 30h20"/>
                                        <path d="M22 38h20"/>
                                        <path d="M22 46h12"/>
                                    </svg>
                                </div>
                                <h3>Belum ada pesanan masuk</h3>
                                <p>Pesanan dari pelanggan akan muncul di sini setelah mereka melakukan pemesanan.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
