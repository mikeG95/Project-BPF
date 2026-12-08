@extends('layouts.owner')

@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')

@section('content')

@php
    $mulai = request('tanggal_mulai');
    $akhir = request('tanggal_akhir');

    $periode = 'Seluruh periode';
    if ($mulai && $akhir) {
        $periode = \Carbon\Carbon::parse($mulai)->translatedFormat('d M Y')
                 . ' — '
                 . \Carbon\Carbon::parse($akhir)->translatedFormat('d M Y');
    } elseif ($mulai) {
        $periode = 'Mulai ' . \Carbon\Carbon::parse($mulai)->translatedFormat('d M Y');
    } elseif ($akhir) {
        $periode = 'Hingga ' . \Carbon\Carbon::parse($akhir)->translatedFormat('d M Y');
    }

    /* ---- Siapkan data chart dari $pesanans ---- */
    $chartRows = $pesanans
        ->groupBy(fn($p) => $p->created_at->format('Y-m-d'))
        ->sortKeys();

    if ($chartRows->count() > 60) {
        // Aggregate per bulan kalau rentang terlalu panjang
        $chartPoints = $pesanans
            ->groupBy(fn($p) => $p->created_at->format('Y-m'))
            ->sortKeys()
            ->map(fn($g, $key) => [
                'label'   => \Carbon\Carbon::createFromFormat('Y-m', $key)->translatedFormat('M Y'),
                'revenue' => (float) $g->sum('total_harga'),
            ])
            ->values();
    } else {
        $chartPoints = $chartRows
            ->map(fn($g, $date) => [
                'label'   => \Carbon\Carbon::parse($date)->translatedFormat('d M'),
                'revenue' => (float) $g->sum('total_harga'),
            ])
            ->values();
    }

    $chartAvg  = $chartPoints->count() > 0 ? (float) $chartPoints->avg('revenue') : 0;
    $chartPeak = $chartPoints->sortByDesc('revenue')->first();
@endphp

<style>
    /* ============ FILTER CARD ============ */
    .rpt-filter {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 24px;
    }

    .rpt-filter__head {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
    }

    .rpt-filter__head svg {
        width: 16px;
        height: 16px;
        color: var(--kura-accent);
    }

    .rpt-filter__head h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 15px;
        color: var(--kura-ink);
        margin: 0;
        letter-spacing: -.01em;
    }

    .rpt-filter__form {
        display: grid;
        grid-template-columns: 1fr 1fr auto;
        gap: 16px;
        align-items: end;
    }

    .rpt-field { display: flex; flex-direction: column; gap: 7px; }

    .rpt-field label {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
    }

    .rpt-input {
        width: 100%;
        padding: 11px 14px;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 10px;
        font-size: 13.5px;
        font-family: inherit;
        color: var(--kura-ink);
        transition: border-color .18s ease, box-shadow .18s ease;
        outline: none;
    }

    .rpt-input:focus {
        border-color: var(--kura-primary);
        box-shadow: 0 0 0 4px rgba(23,54,93,.08);
    }

    .rpt-btn-group { display: flex; gap: 8px; }

    .rpt-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 11px 18px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 600;
        font-family: inherit;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid transparent;
        transition: all .18s ease;
        white-space: nowrap;
    }

    .rpt-btn svg { width: 15px; height: 15px; }

    .rpt-btn--primary { background: var(--kura-primary); color: #fff; }
    .rpt-btn--primary:hover {
        background: var(--kura-primary-dark);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: var(--kura-shadow);
    }

    .rpt-btn--ghost {
        background: transparent;
        border-color: var(--kura-border);
        color: var(--kura-ink);
    }
    .rpt-btn--ghost:hover {
        background: #F2EFE8;
        color: var(--kura-ink);
        border-color: #D8D3C9;
    }

    /* ============ REPORT HEADER ============ */
    .rpt-header {
        text-align: center;
        padding: 24px 20px 28px;
        margin-bottom: 24px;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        position: relative;
        overflow: hidden;
    }

    .rpt-header::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--kura-primary) 0%, var(--kura-accent) 100%);
    }

    .rpt-header__company {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 700;
        font-size: 19px;
        letter-spacing: .04em;
        color: var(--kura-ink);
        margin: 0 0 4px;
        text-transform: uppercase;
    }

    .rpt-header__title {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .28em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 14px;
    }

    .rpt-header__period {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 16px;
        background: #FAF8F3;
        border: 1px dashed var(--kura-border);
        border-radius: 999px;
        font-size: 12.5px;
        color: var(--kura-ink);
        font-weight: 500;
    }

    .rpt-header__period svg {
        width: 13px;
        height: 13px;
        color: var(--kura-accent);
    }

    .rpt-header__period strong { font-weight: 600; }

    /* ============ SUMMARY ============ */
    .rpt-summary {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
        margin-bottom: 24px;
    }

    .rpt-summary__card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        padding: 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        transition: transform .2s cubic-bezier(.2,.8,.2,1),
                    box-shadow .2s cubic-bezier(.2,.8,.2,1);
    }

    .rpt-summary__card:hover {
        transform: translateY(-2px);
        box-shadow: var(--kura-shadow);
    }

    .rpt-summary__label {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 8px;
    }

    .rpt-summary__value {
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

    .rpt-summary__icon {
        width: 46px;
        height: 46px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        flex-shrink: 0;
    }

    .rpt-summary__icon svg { width: 22px; height: 22px; }

    .rpt-summary__card--trx .rpt-summary__icon { background: #E7F2EC; color: #2F6B4F; }
    .rpt-summary__card--income .rpt-summary__icon { background: var(--kura-accent-soft); color: var(--kura-accent); }

    /* ============ CHART CARD ============ */
    .rpt-chart {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 24px;
    }

    .rpt-chart__head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .rpt-chart__title h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 17px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 4px;
        line-height: 1.25;
    }

    .rpt-chart__title p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
    }

    .rpt-chart__chips {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .rpt-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 12px 7px 10px;
        background: #FAF8F3;
        border: 1px solid var(--kura-border);
        border-radius: 10px;
        font-size: 11.5px;
        line-height: 1.3;
        white-space: nowrap;
    }

    .rpt-chip__label {
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        display: block;
    }

    .rpt-chip__value {
        font-size: 13px;
        font-weight: 700;
        color: var(--kura-ink);
        font-feature-settings: "tnum";
        display: block;
        margin-top: 1px;
    }

    .rpt-chip__dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .rpt-chip__dot--copper { background: var(--kura-accent); }
    .rpt-chip__dot--navy   { background: var(--kura-primary); }

    .rpt-chart__canvas {
        position: relative;
        height: 280px;
        width: 100%;
    }

    @media (max-width: 640px) {
        .rpt-chart__canvas { height: 240px; }
        .rpt-chart__head { flex-direction: column; align-items: stretch; }
    }

    /* ============ TABLE CARD ============ */
    .rpt-panel {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .rpt-panel__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 18px 22px;
        border-bottom: 1px solid var(--kura-border);
    }

    .rpt-panel__head h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
    }

    .rpt-panel__head p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
    }

    .rpt-print-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 15px;
        background: var(--kura-ink);
        color: #fff;
        border: none;
        border-radius: 9px;
        font-size: 12.5px;
        font-weight: 600;
        font-family: inherit;
        cursor: pointer;
        transition: all .18s ease;
        white-space: nowrap;
    }

    .rpt-print-btn svg { width: 14px; height: 14px; }

    .rpt-print-btn:hover {
        background: var(--kura-primary);
        transform: translateY(-1px);
        box-shadow: var(--kura-shadow);
    }

    /* ============ TABLE ============ */
    .rpt-table { width: 100%; border-collapse: collapse; }

    .rpt-table thead th {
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

    .rpt-table tbody td {
        padding: 15px 22px;
        font-size: 13.5px;
        color: var(--kura-ink);
        border-bottom: 1px solid #EFEBE3;
        vertical-align: middle;
        line-height: 1.5;
    }

    .rpt-table tbody tr:last-child td { border-bottom: none; }
    .rpt-table tbody tr { transition: background .15s ease; }
    .rpt-table tbody tr:hover { background: #FAF8F3; }

    .rpt-table__num {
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

    .rpt-table__customer { font-weight: 600; color: var(--kura-ink); }

    .rpt-table__date {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        color: var(--kura-ink-muted);
        white-space: nowrap;
    }

    .rpt-table__date svg { width: 12px; height: 12px; opacity: .7; flex-shrink: 0; }

    .rpt-table__amount {
        font-weight: 600;
        color: var(--kura-ink);
        font-feature-settings: "tnum";
        white-space: nowrap;
    }

    .rpt-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px 5px 9px;
        background: #E7F2EC;
        color: #2F6B4F;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .rpt-pill::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    /* ============ EMPTY ============ */
    .rpt-empty {
        padding: 56px 24px;
        text-align: center;
    }

    .rpt-empty__art {
        display: inline-block;
        margin-bottom: 16px;
        color: #CFC8B9;
    }

    .rpt-empty__art svg { width: 72px; height: 72px; }

    .rpt-empty h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 17px;
        color: var(--kura-ink);
        margin: 0 0 6px;
    }

    .rpt-empty p {
        font-size: 13px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.55;
    }

    .rpt-print-footer { display: none; }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 768px) {
        .rpt-filter__form { grid-template-columns: 1fr; }
        .rpt-btn-group { width: 100%; }
        .rpt-btn { flex: 1; }
        .rpt-summary { grid-template-columns: 1fr; }
        .rpt-header__company { font-size: 16px; }
        .rpt-header__title { font-size: 11px; letter-spacing: .22em; }
        .rpt-table thead th,
        .rpt-table tbody td { padding: 12px 14px; }
        .rpt-table thead th:nth-child(5),
        .rpt-table tbody td:nth-child(5) { display: none; }
    }

    /* ============ PRINT ============ */
    @media print {
        @page { size: A4 portrait; margin: 12mm; }

        .no-print,
        .owner-sidebar,
        .owner-topbar,
        .owner-menu-toggle,
        .owner-backdrop { display: none !important; }

        .owner-main { margin-left: 0 !important; width: 100% !important; }
        .owner-content { padding: 0 !important; }

        body {
            background: #fff !important;
            margin: 0 !important;
            padding: 0 !important;
            font-size: 11.5px;
        }

        .rpt-header {
            border: none;
            background: transparent;
            padding: 0 0 16px;
            margin-bottom: 18px;
            border-bottom: 2px solid #000;
            border-radius: 0;
        }

        .rpt-header::before { display: none; }
        .rpt-header__company { font-size: 15px; }
        .rpt-header__title { font-size: 11px; color: #333; }

        .rpt-header__period {
            background: transparent;
            border: none;
            padding: 0;
            font-size: 11px;
            color: #333;
        }

        .rpt-header__period svg { display: none; }

        .rpt-summary { gap: 10px; margin-bottom: 16px; }

        .rpt-summary__card {
            border: 1px solid #999 !important;
            padding: 12px !important;
            box-shadow: none !important;
            transform: none !important;
            border-radius: 0;
            break-inside: avoid;
        }

        .rpt-summary__value { font-size: 17px; }
        .rpt-summary__label { font-size: 10px; color: #555; }
        .rpt-summary__icon { display: none; }

        /* Chart saat cetak */
        .rpt-chart {
            border: 1px solid #999 !important;
            border-radius: 0;
            padding: 12px !important;
            box-shadow: none !important;
            break-inside: avoid;
            margin-bottom: 16px;
        }

        .rpt-chart__head { margin-bottom: 10px; }
        .rpt-chart__title h3 { font-size: 13px; }
        .rpt-chart__title p { font-size: 10px; color: #555; }
        .rpt-chart__chips { display: none; }
        .rpt-chart__canvas { height: 220px !important; }

        .rpt-panel { border: none; border-radius: 0; }

        .rpt-panel__head {
            padding: 0 0 8px;
            border-bottom: 1px solid #000;
            margin-bottom: 0;
        }

        .rpt-panel__head h3 { font-size: 13px; }
        .rpt-panel__head p { display: none; }

        .rpt-table thead th {
            background: #eee !important;
            color: #000;
            padding: 8px 10px;
            border: 1px solid #000 !important;
            font-size: 10px;
        }

        .rpt-table tbody td {
            border: 1px solid #000 !important;
            padding: 7px 10px;
            font-size: 11px;
        }

        .rpt-table__num {
            background: transparent;
            padding: 0;
            min-width: 0;
            height: auto;
            color: inherit;
        }

        .rpt-table__date svg { display: none; }

        .rpt-pill {
            border: none !important;
            background: transparent !important;
            padding: 0;
            color: #000;
        }

        .rpt-pill::before { display: none; }

        tr, .rpt-summary__card, .rpt-chart { break-inside: avoid; }

        .rpt-print-footer {
            display: block;
            margin-top: 22px;
            font-size: 10px;
            color: #555;
            text-align: right;
            border-top: 1px solid #ccc;
            padding-top: 8px;
        }
    }
</style>

{{-- ============ FILTER ============ --}}
<div class="rpt-filter no-print">
    <div class="rpt-filter__head">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 5h18l-7 8v5l-4 2v-7L3 5z"/>
        </svg>
        <h3>Filter Periode Laporan</h3>
    </div>

    <form action="{{ route('owner.laporan.index') }}" method="GET" class="rpt-filter__form">

        <div class="rpt-field">
            <label for="tanggal_mulai">Tanggal Mulai</label>
            <input type="date"
                   id="tanggal_mulai"
                   name="tanggal_mulai"
                   class="rpt-input"
                   value="{{ request('tanggal_mulai') }}">
        </div>

        <div class="rpt-field">
            <label for="tanggal_akhir">Tanggal Akhir</label>
            <input type="date"
                   id="tanggal_akhir"
                   name="tanggal_akhir"
                   class="rpt-input"
                   value="{{ request('tanggal_akhir') }}">
        </div>

        <div class="rpt-btn-group">
            <button type="submit" class="rpt-btn rpt-btn--primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="M21 21l-4.3-4.3"/>
                </svg>
                Terapkan
            </button>

            <a href="{{ route('owner.laporan.index') }}" class="rpt-btn rpt-btn--ghost">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 3-6.7"/>
                    <path d="M3 4v5h5"/>
                </svg>
                Reset
            </a>
        </div>

    </form>
</div>

{{-- ============ REPORT HEADER ============ --}}
<div class="rpt-header">
    <h1 class="rpt-header__company">Toko Bangunan Kulim Sejahtera</h1>
    <p class="rpt-header__title">Laporan Penjualan</p>
    <span class="rpt-header__period">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="5" width="18" height="16" rx="2.5"/>
            <path d="M3 10h18"/>
            <path d="M8 3v4"/>
            <path d="M16 3v4"/>
        </svg>
        Periode: <strong>{{ $periode }}</strong>
    </span>
</div>

{{-- ============ SUMMARY ============ --}}
<div class="rpt-summary">

    <div class="rpt-summary__card rpt-summary__card--trx">
        <div>
            <p class="rpt-summary__label">Total Transaksi Selesai</p>
            <p class="rpt-summary__value">{{ number_format($totalTransaksi, 0, ',', '.') }}</p>
        </div>
        <div class="rpt-summary__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                <path d="M9 8l2 2 4-4"/>
                <path d="M9 15h6"/>
            </svg>
        </div>
    </div>

    <div class="rpt-summary__card rpt-summary__card--income">
        <div>
            <p class="rpt-summary__label">Total Pendapatan</p>
            <p class="rpt-summary__value">Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        </div>
        <div class="rpt-summary__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 2v20"/>
                <path d="M17 6.5a4 4 0 0 0-4-2.5H10a3.5 3.5 0 0 0 0 7h4a3.5 3.5 0 0 1 0 7h-3a4 4 0 0 1-4-2.5"/>
            </svg>
        </div>
    </div>

</div>

{{-- ============ CHART ============ --}}
@if($chartPoints->count() > 0)
<div class="rpt-chart">
    <div class="rpt-chart__head">
        <div class="rpt-chart__title">
            <h3>Tren Penjualan</h3>
            <p>Pendapatan dari transaksi selesai sepanjang periode.</p>
        </div>

        <div class="rpt-chart__chips">
            <span class="rpt-chip">
                <span class="rpt-chip__dot rpt-chip__dot--copper"></span>
                <div>
                    <span class="rpt-chip__label">Rata-rata</span>
                    <span class="rpt-chip__value">Rp{{ number_format($chartAvg, 0, ',', '.') }}</span>
                </div>
            </span>

            @if($chartPeak)
            <span class="rpt-chip">
                <span class="rpt-chip__dot rpt-chip__dot--navy"></span>
                <div>
                    <span class="rpt-chip__label">Puncak · {{ $chartPeak['label'] }}</span>
                    <span class="rpt-chip__value">Rp{{ number_format($chartPeak['revenue'], 0, ',', '.') }}</span>
                </div>
            </span>
            @endif
        </div>
    </div>

    <div class="rpt-chart__canvas">
        <canvas id="salesChart"></canvas>
    </div>
</div>
@endif

{{-- ============ TABLE ============ --}}
<div class="rpt-panel">

    <div class="rpt-panel__head">
        <div>
            <h3>Riwayat Penjualan Selesai</h3>
            <p>Daftar transaksi dengan status selesai pada periode ini.</p>
        </div>

        <button type="button" onclick="window.print()" class="rpt-print-btn no-print">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M6 9V3h12v6"/>
                <rect x="3" y="9" width="18" height="10" rx="2"/>
                <path d="M6 15h12v6H6z"/>
            </svg>
            Cetak Laporan
        </button>
    </div>

    <div class="table-responsive">
        <table class="rpt-table">
            <thead>
                <tr>
                    <th style="width: 56px;">No</th>
                    <th>Nama Pembeli</th>
                    <th>Tanggal</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pesanans as $pesanan)
                    <tr>
                        <td>
                            <span class="rpt-table__num">{{ $loop->iteration }}</span>
                        </td>

                        <td>
                            <span class="rpt-table__customer">{{ $pesanan->nama_pembeli }}</span>
                        </td>

                        <td>
                            <span class="rpt-table__date">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 8v4l3 2"/>
                                </svg>
                                {{ $pesanan->created_at->format('d M Y, H:i') }}
                            </span>
                        </td>

                        <td>
                            <span class="rpt-table__amount">
                                Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                            </span>
                        </td>

                        <td>
                            <span class="rpt-pill">{{ $pesanan->status }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="rpt-empty">
                                <div class="rpt-empty__art" aria-hidden="true">
                                    <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14 8h28l10 10v38H14V8z"/>
                                        <path d="M42 8v10h10"/>
                                        <path d="M22 30h20"/>
                                        <path d="M22 38h20"/>
                                        <path d="M22 46h12"/>
                                    </svg>
                                </div>
                                <h3>Belum ada transaksi selesai</h3>
                                <p>Tidak ada transaksi berstatus “Selesai” pada periode yang dipilih.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

{{-- ============ PRINT FOOTER ============ --}}
<div class="rpt-print-footer">
    Dicetak pada {{ now()->translatedFormat('d F Y, H:i') }} WIB — Kulim Sejahtera
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

@if($chartPoints->count() > 0)
<script>
(function () {
    var canvas = document.getElementById('salesChart');
    if (!canvas || typeof Chart === 'undefined') return;

    var ctx = canvas.getContext('2d');

    var gradient = ctx.createLinearGradient(0, 0, 0, 320);
    gradient.addColorStop(0, 'rgba(184,115,51,.28)');
    gradient.addColorStop(0.6, 'rgba(184,115,51,.08)');
    gradient.addColorStop(1, 'rgba(184,115,51,0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! $chartPoints->pluck('label')->toJson() !!},
            datasets: [{
                label: 'Pendapatan',
                data: {!! $chartPoints->pluck('revenue')->toJson() !!},
                borderColor: '#B87333',
                backgroundColor: gradient,
                borderWidth: 2.5,
                fill: true,
                tension: 0.35,
                pointBackgroundColor: '#FFFFFF',
                pointBorderColor: '#B87333',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 7,
                pointHoverBackgroundColor: '#B87333',
                pointHoverBorderColor: '#FFFFFF',
                pointHoverBorderWidth: 3,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: { duration: 700, easing: 'easeOutCubic' },
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1C2B33',
                    padding: 12,
                    cornerRadius: 10,
                    displayColors: false,
                    titleColor: '#F7F5F1',
                    bodyColor: '#F7F5F1',
                    titleFont: { family: 'Inter', size: 12, weight: '600' },
                    bodyFont:  { family: 'Inter', size: 13, weight: '500' },
                    callbacks: {
                        label: function (item) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(item.parsed.y);
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: {
                        color: '#5D6C7B',
                        font: { family: 'Inter', size: 11 },
                        maxRotation: 0,
                        autoSkip: true,
                        maxTicksLimit: 8,
                    }
                },
                y: {
                    beginAtZero: true,
                    border: { display: false },
                    grid: { color: '#EFEBE3', drawTicks: false },
                    ticks: {
                        color: '#5D6C7B',
                        font: { family: 'Inter', size: 11 },
                        padding: 8,
                        maxTicksLimit: 6,
                        callback: function (v) {
                            if (v >= 1e9) return 'Rp ' + (v / 1e9).toFixed(1) + 'M';
                            if (v >= 1e6) return 'Rp ' + (v / 1e6).toFixed(1) + 'jt';
                            if (v >= 1e3) return 'Rp ' + Math.round(v / 1e3) + 'rb';
                            return 'Rp ' + v;
                        }
                    }
                }
            }
        }
    });
})();
</script>
@endif
@endpush
