@extends('layouts.petugas')

@section('title', 'Kelola Pembayaran')
@section('page-title', 'Kelola Pembayaran')

@section('content')

<style>
    /* ============ ALERTS ============ */
    .kura-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
        border-radius: var(--kura-radius);
        margin-bottom: 18px;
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

    .kura-alert__body ul {
        margin: 0;
        padding-left: 18px;
        line-height: 1.55;
    }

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

    .kura-alert--danger {
        background: #FBEDEB;
        border: 1px solid rgba(180,69,58,.18);
        color: #B4453A;
    }

    .kura-alert--info {
        background: #E8EFF7;
        border: 1px solid rgba(23,54,93,.18);
        color: #17365D;
    }

    /* ============ WELCOME ============ */
    .pts-welcome {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 28px;
    }

    .pts-welcome__eyebrow {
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

    .pts-welcome__eyebrow::before {
        content: "";
        display: inline-block;
        width: 20px;
        height: 1px;
        background: var(--kura-accent);
    }

    .pts-welcome__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.2;
    }

    .pts-welcome__sub {
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.5;
    }

    .pts-date {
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

    .pts-date svg {
        width: 14px;
        height: 14px;
        color: var(--kura-accent);
        flex-shrink: 0;
    }

    /* ============ STATS ============ */
    .pts-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 22px;
    }

    .pts-stat {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        padding: 22px 22px 18px;
        display: flex;
        flex-direction: column;
        transition: transform .2s cubic-bezier(.2,.8,.2,1),
                    box-shadow .2s cubic-bezier(.2,.8,.2,1),
                    border-color .2s ease;
    }

    .pts-stat:hover {
        transform: translateY(-2px);
        box-shadow: var(--kura-shadow);
        border-color: #d8d3c9;
    }

    .pts-stat__head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .pts-stat__label {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 8px;
    }

    .pts-stat__value {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0;
        line-height: 1.15;
        font-feature-settings: "tnum";
        word-break: break-word;
    }

    .pts-stat__icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        flex-shrink: 0;
    }

    .pts-stat__icon svg { width: 20px; height: 20px; }

    .pts-stat--tagihan .pts-stat__icon { background: #E8EFF7; color: #17365D; }
    .pts-stat--cod     .pts-stat__icon { background: #FBF1DE; color: #966C1B; }
    .pts-stat--dp      .pts-stat__icon { background: #E7F2EC; color: #2F6B4F; }

    .pts-stat__footer {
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

    .pts-stat__footer svg {
        width: 13px;
        height: 13px;
        flex-shrink: 0;
        opacity: .8;
    }

    /* ============ PANEL ============ */
    .pts-panel {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .pts-panel__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 18px 22px;
        border-bottom: 1px solid var(--kura-border);
    }

    .pts-panel__title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
    }

    .pts-panel__title-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .pts-panel__title-icon svg { width: 16px; height: 16px; }

    .pts-panel__title h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .pts-panel__title p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    /* ============ TABLE ============ */
    .pts-table {
        width: 100%;
        border-collapse: collapse;
    }

    .pts-table thead th {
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

    .pts-table thead th.text-center { text-align: center; }
    .pts-table thead th.text-end    { text-align: right; }

    .pts-table tbody td {
        padding: 15px 18px;
        font-size: 13.5px;
        color: var(--kura-ink);
        border-bottom: 1px solid #EFEBE3;
        vertical-align: middle;
        line-height: 1.5;
    }

    .pts-table tbody tr:last-child td { border-bottom: none; }
    .pts-table tbody tr { transition: background .15s ease; }
    .pts-table tbody tr:hover { background: #FAF8F3; }

    .pts-table__sub {
        display: block;
        font-size: 11.5px;
        color: var(--kura-ink-muted);
        margin-top: 3px;
    }

    .pts-table__sub svg {
        width: 11px;
        height: 11px;
        margin-right: 3px;
        vertical-align: -1px;
        opacity: .7;
    }

    .pts-table__name {
        font-weight: 600;
        color: var(--kura-ink);
    }

    .pts-tag {
        display: inline-flex;
        align-items: center;
        padding: 5px 11px;
        background: #E8EFF7;
        color: #17365D;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .pts-tag--muted {
        background: #F3EFE7;
        color: var(--kura-ink-muted);
    }

    /* ============ AMOUNT ============ */
    .pts-amount {
        font-feature-settings: "tnum";
        white-space: nowrap;
        font-weight: 600;
        font-size: 13.5px;
    }

    .pts-amount--success { color: #2F6B4F; }
    .pts-amount--danger  { color: #B4453A; }

    /* ============ PROGRESS ============ */
    .pts-progress {
        width: 100%;
        height: 5px;
        background: #EFEBE3;
        border-radius: 999px;
        overflow: hidden;
        margin-top: 7px;
    }

    .pts-progress__bar {
        height: 100%;
        background: linear-gradient(90deg, #2F6B4F 0%, #3F8A66 100%);
        border-radius: 999px;
        transition: width .35s ease;
    }

    .pts-progress__label {
        font-size: 10.5px;
        color: var(--kura-ink-muted);
        margin-top: 5px;
        font-feature-settings: "tnum";
    }

    /* ============ STATUS PILLS ============ */
    .pts-status {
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

    .pts-status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    .pts-status--info  { background: #E8EFF7; color: #17365D; }
    .pts-status--low   { background: #FBF1DE; color: #966C1B; }
    .pts-status--muted { background: #F3EFE7; color: #6B7280; }

    /* ============ ACTION BUTTON ============ */
    .pts-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 13px;
        background: var(--kura-primary);
        color: #fff;
        border: 1px solid var(--kura-primary);
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: all .18s ease;
        white-space: nowrap;
    }

    .pts-btn svg { width: 13px; height: 13px; }

    .pts-btn:hover {
        background: var(--kura-primary-dark);
        border-color: var(--kura-primary-dark);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(23,54,93,.25);
    }

    .pts-btn:active { transform: translateY(0); }

    /* ============ FOOTER NOTE ============ */
    .pts-panel__note {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 14px 22px;
        border-top: 1px solid var(--kura-border);
        background: #FCFBF8;
        font-size: 12px;
        color: var(--kura-ink-muted);
        line-height: 1.4;
        justify-content: space-between;
        flex-wrap: wrap;
    }

    .pts-panel__note > span {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .pts-panel__note svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
        color: var(--kura-accent);
    }

    /* ============ EMPTY ============ */
    .pts-empty {
        padding: 56px 24px;
        text-align: center;
    }

    .pts-empty__art {
        display: inline-block;
        margin-bottom: 16px;
        color: #CFC8B9;
    }

    .pts-empty__art svg { width: 72px; height: 72px; }

    .pts-empty h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 17px;
        color: var(--kura-ink);
        margin: 0 0 6px;
    }

    .pts-empty p {
        font-size: 13px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.55;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 768px) {
        .pts-stats { grid-template-columns: 1fr; gap: 14px; }
        .pts-welcome__title { font-size: 21px; }
        .pts-panel__head { padding: 16px; }
        .pts-table thead th,
        .pts-table tbody td { padding: 12px 14px; }

        .pts-col-waktu,
        .pts-col-jenis { display: none; }
    }

    @media print {
        .pts-btn,
        .kura-alert__close { display: none !important; }
        .pts-stat { box-shadow: none !important; transform: none !important; }
    }
</style>

{{-- ============ ALERTS ============ --}}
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
                <path d="M18 6L6 18"/><path d="M6 6l12 12"/>
            </svg>
        </button>
    </div>
@endif

@if(session('error'))
    <div class="kura-alert kura-alert--danger" role="alert">
        <span class="kura-alert__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 4l10 16H2L12 4z"/>
                <path d="M12 10v4"/>
                <circle cx="12" cy="17.2" r="0.6" fill="currentColor"/>
            </svg>
        </span>
        <div class="kura-alert__body">{{ session('error') }}</div>
        <button type="button" class="kura-alert__close" aria-label="Tutup" onclick="this.closest('.kura-alert').remove()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 6L6 18"/><path d="M6 6l12 12"/>
            </svg>
        </button>
    </div>
@endif

@if($errors->any())
    <div class="kura-alert kura-alert--danger" role="alert">
        <span class="kura-alert__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 4l10 16H2L12 4z"/>
                <path d="M12 10v4"/>
                <circle cx="12" cy="17.2" r="0.6" fill="currentColor"/>
            </svg>
        </span>
        <div class="kura-alert__body">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="kura-alert__close" aria-label="Tutup" onclick="this.closest('.kura-alert').remove()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 6L6 18"/><path d="M6 6l12 12"/>
            </svg>
        </button>
    </div>
@endif

{{-- ============ WELCOME ============ --}}
<div class="pts-welcome">
    <div>
        <p class="pts-welcome__eyebrow">Ringkasan Pembayaran</p>
        <h2 class="pts-welcome__title">Kelola Pembayaran</h2>
        <p class="pts-welcome__sub">Catat dan kelola pembayaran pelanggan yang diterima langsung di toko.</p>
    </div>

    <div class="pts-date">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="5" width="18" height="16" rx="2.5"/>
            <path d="M3 10h18"/>
            <path d="M8 3v4"/>
            <path d="M16 3v4"/>
        </svg>
        {{ now()->translatedFormat('l, d F Y') }}
    </div>
</div>

{{-- ============ STATS ============ --}}
<div class="pts-stats">

    {{-- TAGIHAN BELUM LUNAS --}}
    <div class="pts-stat pts-stat--tagihan">
        <div class="pts-stat__head">
            <div>
                <p class="pts-stat__label">Tagihan Belum Lunas</p>
                <p class="pts-stat__value">{{ number_format($jumlahTagihan ?? 0, 0, ',', '.') }}</p>
            </div>
            <div class="pts-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                    <path d="M9 8h6"/>
                    <path d="M9 12h6"/>
                    <path d="M9 16h4"/>
                </svg>
            </div>
        </div>
        <div class="pts-stat__footer">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 8v4l3 2"/>
            </svg>
            Pesanan dengan sisa pembayaran
        </div>
    </div>

    {{-- COD --}}
    <div class="pts-stat pts-stat--cod">
        <div class="pts-stat__head">
            <div>
                <p class="pts-stat__label">Bayar di Toko</p>
                <p class="pts-stat__value">{{ number_format($jumlahCOD ?? 0, 0, ',', '.') }}</p>
            </div>
            <div class="pts-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l2-5h14l2 5"/>
                    <path d="M3 9h18v3a3 3 0 01-3 3h-1a3 3 0 01-3-3 3 3 0 01-3 3h-1a3 3 0 01-3-3 3 3 0 01-3 3H4a3 3 0 01-1-2V9z"/>
                    <path d="M5 15v6h14v-6"/>
                </svg>
            </div>
        </div>
        <div class="pts-stat__footer">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 8v4l3 2"/>
                <circle cx="12" cy="12" r="9"/>
            </svg>
            Pelanggan ambil langsung
        </div>
    </div>

    {{-- DP --}}
    <div class="pts-stat pts-stat--dp">
        <div class="pts-stat__head">
            <div>
                <p class="pts-stat__label">Pesanan DP</p>
                <p class="pts-stat__value">{{ number_format($jumlahDP ?? 0, 0, ',', '.') }}</p>
            </div>
            <div class="pts-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2.5" y="6" width="19" height="13" rx="2.5"/>
                    <path d="M2.5 10h19"/>
                    <circle cx="17" cy="14.5" r="1.2" fill="currentColor"/>
                </svg>
            </div>
        </div>
        <div class="pts-stat__footer">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 18l5-6 4 3 7-9"/>
                <path d="M15 6h5v5"/>
            </svg>
            Sudah bayar sebagian
        </div>
    </div>

</div>

{{-- ============ INFO ALERT ============ --}}
<div class="kura-alert kura-alert--info" role="note">
    <span class="kura-alert__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 16v-4"/>
            <circle cx="12" cy="8" r="0.7" fill="currentColor"/>
        </svg>
    </span>
    <div class="kura-alert__body">
        Halaman ini digunakan untuk mencatat pembayaran yang diterima langsung oleh petugas,
        termasuk pembayaran DP dan pelunasan.
        <strong>Laporan keuangan dikelola melalui akun Owner.</strong>
    </div>
    <button type="button" class="kura-alert__close" aria-label="Tutup" onclick="this.closest('.kura-alert').remove()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 6L6 18"/><path d="M6 6l12 12"/>
        </svg>
    </button>
</div>

{{-- ============ PANEL: DAFTAR TAGIHAN ============ --}}
<div class="pts-panel" id="daftar-tagihan">

    <div class="pts-panel__head">
        <div class="pts-panel__title">
            <span class="pts-panel__title-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                    <path d="M9 8h6"/>
                    <path d="M9 12h6"/>
                </svg>
            </span>
            <div>
                <h2>Daftar Tagihan Pelanggan</h2>
                <p>Pesanan yang masih memiliki sisa pembayaran.</p>
            </div>
        </div>

        <span class="pts-tag">
            <i class="bi bi-collection me-1"></i>
            {{ $pesanans->total() ?? 0 }} Pesanan
        </span>
    </div>

    <div class="table-responsive">
        <table class="pts-table">
            <thead>
                <tr>
                    <th class="pts-col-waktu">Waktu</th>
                    <th>Pelanggan</th>
                    <th class="pts-col-jenis text-center">Jenis</th>
                    <th class="text-end">Total Pesanan</th>
                    <th class="text-end">Sudah Dibayar</th>
                    <th class="text-end">Sisa Tagihan</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pesanans as $pesanan)
                    @php
                        $totalDibayar   = $pesanan->pembayarans_sum_jumlah_bayar ?? 0;
                        $totalHarga     = $pesanan->total_harga ?? 0;
                        $sisaPembayaran = max(0, $totalHarga - $totalDibayar);
                        $persen         = $totalHarga > 0
                            ? min(100, round(($totalDibayar / $totalHarga) * 100))
                            : 0;
                        $status         = $pesanan->status_pembayaran ?? 'BELUM';
                    @endphp

                    <tr>
                        {{-- WAKTU --}}
                        <td class="pts-col-waktu text-nowrap">
                            <div class="pts-table__name">
                                {{ optional($pesanan->created_at)->format('d-m-Y') ?? '-' }}
                            </div>
                            <small class="pts-table__sub">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 7v5l3 2"/>
                                </svg>
                                {{ optional($pesanan->created_at)->format('H:i') ?? '-' }} WIB
                            </small>
                        </td>

                        {{-- PELANGGAN --}}
                        <td>
                            <div class="pts-table__name">
                                {{ $pesanan->nama_pembeli ?? '-' }}
                            </div>
                            <small class="pts-table__sub">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.13.96.37 1.9.72 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.35 1.85.59 2.81.72A2 2 0 0122 16.92z"/>
                                </svg>
                                {{ $pesanan->no_hp ?? '-' }}
                            </small>
                        </td>

                        {{-- JENIS --}}
                        <td class="pts-col-jenis text-center">
                            @if($pesanan->jenis_pembelian === 'grosir')
                                <span class="pts-tag">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:11px;height:11px;margin-right:4px;" aria-hidden="true">
                                        <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                                        <path d="M3 7v10l9 4 9-4V7"/>
                                    </svg>
                                    Grosir
                                </span>
                            @else
                                <span class="pts-tag pts-tag--muted">
                                    Retail
                                </span>
                            @endif
                        </td>

                        {{-- TOTAL --}}
                        <td class="text-end">
                            <span class="pts-amount">
                                Rp{{ number_format($totalHarga, 0, ',', '.') }}
                            </span>
                        </td>

                        {{-- SUDAH DIBAYAR + PROGRESS --}}
                        <td class="text-end">
                            <span class="pts-amount pts-amount--success">
                                Rp{{ number_format($totalDibayar, 0, ',', '.') }}
                            </span>
                            <div class="pts-progress" title="{{ $persen }}% terbayar">
                                <div class="pts-progress__bar" style="width: {{ $persen }}%;"></div>
                            </div>
                            <div class="pts-progress__label">{{ $persen }}% terbayar</div>
                        </td>

                        {{-- SISA --}}
                        <td class="text-end">
                            <span class="pts-amount pts-amount--danger">
                                Rp{{ number_format($sisaPembayaran, 0, ',', '.') }}
                            </span>
                        </td>

                        {{-- STATUS --}}
                        <td class="text-center">
                            @if($status === 'COD')
                                <span class="pts-status pts-status--info">Bayar di Toko</span>
                            @elseif($status === 'DP')
                                <span class="pts-status pts-status--low">DP</span>
                            @else
                                <span class="pts-status pts-status--muted">Belum Bayar</span>
                            @endif
                        </td>

                        {{-- AKSI --}}
                        <td class="text-center">
                            <a href="{{ route('petugas.pesanan.pembayaran', $pesanan->id) }}"
                               class="pts-btn"
                               title="Kelola pembayaran pesanan ini">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="2.5" y="6" width="19" height="13" rx="2.5"/>
                                    <path d="M2.5 10h19"/>
                                    <circle cx="17" cy="14.5" r="1" fill="currentColor"/>
                                </svg>
                                Kelola
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <div class="pts-empty">
                                <div class="pts-empty__art" aria-hidden="true">
                                    <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="32" cy="32" r="24"/>
                                        <path d="M22 33l7 7 13-14"/>
                                    </svg>
                                </div>
                                <h3>Tidak Ada Tagihan</h3>
                                <p>Semua pesanan sudah lunas atau belum ada tagihan pelanggan.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- FOOTER: INFO PAGINASI --}}
    @if($pesanans->hasPages())
        <div class="pts-panel__note">
            <span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 16v-4"/>
                    <circle cx="12" cy="8" r="0.6" fill="currentColor"/>
                </svg>
                Menampilkan
                <strong>{{ $pesanans->firstItem() }}</strong>–<strong>{{ $pesanans->lastItem() }}</strong>
                dari <strong>{{ $pesanans->total() }}</strong> pesanan
            </span>
            {{ $pesanans->withQueryString()->links() }}
        </div>
    @endif

</div>

@endsection
