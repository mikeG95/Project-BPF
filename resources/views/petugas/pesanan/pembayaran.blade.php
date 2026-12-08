@extends('layouts.petugas')

@section('title', 'Pembayaran Pesanan #' . $pesanan->id)
@section('page-title', 'Pembayaran Pesanan')

@section('content')

@php
    $totalHarga = (float) $pesanan->total_harga;
    $dibayar    = (float) $totalDibayar;
    $sisa       = (float) $sisaPembayaran;
    $persen     = $totalHarga > 0 ? min(100, round(($dibayar / $totalHarga) * 100)) : 0;

    // Tentukan visual status pembayaran
    $statusPembayaran = $pesanan->status_pembayaran ?? 'Belum Lunas';
    $statusKey = 'pending';
    if ($sisa <= 0 || strtolower($statusPembayaran) === 'lunas' || strtolower($statusPembayaran) === 'paid') {
        $statusKey = 'done';
    } elseif ($dibayar > 0 || strtolower($statusPembayaran) === 'dp') {
        $statusKey = 'partial';
    }

    $riwayat = $pesanan->pembayarans->sortBy('created_at');
@endphp

<style>
    /* ============ PAGE HEADER ============ */
    .pay-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .pay-header__eyebrow {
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

    .pay-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 20px;
        height: 1px;
        background: var(--kura-accent);
    }

    .pay-header__title-row {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin: 0 0 6px;
    }

    .pay-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0;
        line-height: 1.2;
    }

    .pay-header__code {
        display: inline-flex;
        align-items: center;
        padding: 5px 11px;
        background: #F3EFE7;
        border-radius: 7px;
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-size: 13px;
        font-weight: 600;
        color: var(--kura-ink);
        letter-spacing: .02em;
    }

    .pay-header__sub {
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.5;
    }

    .pay-header__back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 16px;
        background: transparent;
        border: 1px solid var(--kura-border);
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        color: var(--kura-ink);
        text-decoration: none;
        transition: all .18s ease;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .pay-header__back svg { width: 14px; height: 14px; }

    .pay-header__back:hover {
        background: #F2EFE8;
        border-color: #D8D3C9;
        color: var(--kura-ink);
    }

    /* ============ ALERTS ============ */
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

    .kura-alert--danger {
        background: #FBEDEB;
        border: 1px solid rgba(180,69,58,.18);
        color: #B4453A;
    }

    /* ============ STATS ============ */
    .pay-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }

    .pay-stat {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        padding: 18px 20px;
        display: flex;
        flex-direction: column;
        transition: transform .2s cubic-bezier(.2,.8,.2,1),
                    box-shadow .2s cubic-bezier(.2,.8,.2,1);
    }

    .pay-stat:hover {
        transform: translateY(-2px);
        box-shadow: var(--kura-shadow);
    }

    .pay-stat__label {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 8px;
    }

    .pay-stat__value {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 20px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0;
        line-height: 1.2;
        font-feature-settings: "tnum";
        word-break: break-word;
    }

    .pay-stat--total  .pay-stat__value { color: var(--kura-ink); }
    .pay-stat--paid   .pay-stat__value { color: #2F6B4F; }
    .pay-stat--due    .pay-stat__value { color: #B4453A; }
    .pay-stat--status .pay-stat__value { font-size: 15px; }

    /* ============ STATUS PILLS ============ */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 13px 6px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .01em;
        white-space: nowrap;
    }

    .status-pill::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    .status-pill--pending { background: #FBEDEB; color: #B4453A; }
    .status-pill--partial { background: #FBF1DE; color: #966C1B; }
    .status-pill--done    { background: #E7F2EC; color: #2F6B4F; }

    /* ============ PROGRESS BAR ============ */
    .pay-progress {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        padding: 20px 22px;
        margin-bottom: 24px;
    }

    .pay-progress__head {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 12px;
        flex-wrap: wrap;
    }

    .pay-progress__label {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0;
    }

    .pay-progress__percent {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 18px;
        color: var(--kura-ink);
        font-feature-settings: "tnum";
        line-height: 1;
    }

    .pay-progress__track {
        height: 8px;
        background: #EFEBE3;
        border-radius: 999px;
        overflow: hidden;
        position: relative;
    }

    .pay-progress__bar {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #B87333 0%, #2F6B4F 100%);
        transition: width .6s cubic-bezier(.2,.8,.2,1);
        width: 0;
    }

    .pay-progress__note {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-top: 10px;
        font-size: 11.5px;
        color: var(--kura-ink-muted);
        flex-wrap: wrap;
    }

    .pay-progress__note strong {
        color: var(--kura-ink);
        font-weight: 600;
        font-feature-settings: "tnum";
    }

    /* ============ GRID ============ */
    .pay-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 20px;
        align-items: start;
        margin-bottom: 24px;
    }

    /* ============ CARD BASE ============ */
    .pay-card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .pay-card__head {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 22px;
        border-bottom: 1px solid var(--kura-border);
    }

    .pay-card__head-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .pay-card__head-icon svg { width: 16px; height: 16px; }

    .pay-card__head-text h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 15px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .pay-card__head-text p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .pay-card__body { padding: 22px; }

    /* ============ FORM ============ */
    .pay-form {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .pay-field { display: flex; flex-direction: column; gap: 8px; }

    .pay-label {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
    }

    /* ---- Currency input ---- */
    .pay-currency {
        position: relative;
        display: flex;
        align-items: stretch;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 10px;
        transition: border-color .18s ease, box-shadow .18s ease;
        overflow: hidden;
    }

    .pay-currency:focus-within {
        border-color: var(--kura-primary);
        box-shadow: 0 0 0 4px rgba(23,54,93,.08);
    }

    .pay-currency__prefix {
        display: flex;
        align-items: center;
        padding: 0 12px 0 14px;
        font-size: 13px;
        font-weight: 600;
        color: var(--kura-ink-muted);
        background: #FAF8F3;
        border-right: 1px solid var(--kura-border);
    }

    .pay-input {
        flex: 1;
        min-width: 0;
        border: none;
        background: transparent;
        padding: 12px 14px;
        font-family: inherit;
        font-size: 14px;
        color: var(--kura-ink);
        outline: none;
        font-feature-settings: "tnum";
    }

    .pay-input::placeholder { color: #A8B0B8; }

    .pay-input::-webkit-inner-spin-button,
    .pay-input::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .pay-input[type="number"] { -moz-appearance: textfield; }

    /* ---- Quick amounts ---- */
    .pay-quick {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 4px;
    }

    .pay-quick__btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        background: #FAF8F3;
        border: 1px solid var(--kura-border);
        border-radius: 8px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        color: var(--kura-ink-muted);
        cursor: pointer;
        transition: all .15s ease;
        white-space: nowrap;
    }

    .pay-quick__btn:hover {
        background: var(--kura-primary);
        border-color: var(--kura-primary);
        color: #fff;
    }

    .pay-quick__btn svg { width: 12px; height: 12px; }

    /* ---- Select ---- */
    .pay-select {
        width: 100%;
        padding: 12px 42px 12px 14px;
        background-color: var(--kura-surface);
        background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%235D6C7B' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'/></svg>");
        background-repeat: no-repeat;
        background-position: right 14px center;
        border: 1px solid var(--kura-border);
        border-radius: 10px;
        font-family: inherit;
        font-size: 14px;
        color: var(--kura-ink);
        cursor: pointer;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .pay-select:focus {
        border-color: var(--kura-primary);
        box-shadow: 0 0 0 4px rgba(23,54,93,.08);
    }

    .pay-hint {
        font-size: 11.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .pay-hint strong {
        color: var(--kura-ink);
        font-weight: 600;
        font-feature-settings: "tnum";
    }

    .pay-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 20px;
        background: var(--kura-accent);
        color: #fff;
        border: none;
        border-radius: 10px;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all .18s ease;
        box-shadow: var(--kura-shadow-sm);
    }

    .pay-submit svg { width: 15px; height: 15px; }

    .pay-submit:hover {
        background: #9E5F28;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: var(--kura-shadow);
    }

    /* ============ SIDE INFO ============ */
    .pay-info {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .pay-info__row {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid #EFEBE3;
    }

    .pay-info__row:last-child {
        padding-bottom: 0;
        border-bottom: none;
    }

    .pay-info__label {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0;
    }

    .pay-info__value {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--kura-ink);
        margin: 0;
        font-feature-settings: "tnum";
        text-align: right;
        word-break: break-word;
    }

    /* ============ LUNAS NOTICE ============ */
    .pay-complete {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 20px;
        background: #E7F2EC;
        border: 1px solid rgba(47,107,79,.22);
        border-radius: 14px;
        margin-bottom: 24px;
    }

    .pay-complete__icon {
        flex-shrink: 0;
        width: 40px;
        height: 40px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: rgba(47,107,79,.12);
        color: #2F6B4F;
    }

    .pay-complete__icon svg { width: 20px; height: 20px; }

    .pay-complete__body h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 16px;
        color: #24563F;
        margin: 0 0 4px;
        line-height: 1.3;
    }

    .pay-complete__body p {
        font-size: 13px;
        color: #2F6B4F;
        margin: 0;
        line-height: 1.5;
    }

    /* ============ RIWAYAT TABLE ============ */
    .pay-history {
        width: 100%;
        border-collapse: collapse;
    }

    .pay-history thead th {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        padding: 12px 22px;
        text-align: left;
        background: #FAF8F3;
        border-bottom: 1px solid var(--kura-border);
        white-space: nowrap;
    }

    .pay-history thead th.text-right { text-align: right; }

    .pay-history tbody td {
        padding: 14px 22px;
        font-size: 13.5px;
        color: var(--kura-ink);
        border-bottom: 1px solid #EFEBE3;
        vertical-align: middle;
        line-height: 1.5;
    }

    .pay-history tbody tr:last-child td { border-bottom: none; }
    .pay-history tbody tr:hover { background: #FAF8F3; transition: background .15s ease; }

    .pay-history__num {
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

    .pay-history__amount {
        font-weight: 700;
        color: #2F6B4F;
        font-feature-settings: "tnum";
        white-space: nowrap;
    }

    .pay-history__tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 11px;
        background: #E8EFF7;
        color: #17365D;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .pay-history__tag--dp {
        background: #FBF1DE;
        color: #966C1B;
    }

    .pay-history__tag--muted {
        background: #F3EFE7;
        color: var(--kura-ink-muted);
    }

    .pay-history__date {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        color: var(--kura-ink-muted);
        white-space: nowrap;
    }

    .pay-history__date svg {
        width: 12px;
        height: 12px;
        opacity: .7;
        flex-shrink: 0;
    }

    /* ============ EMPTY ============ */
    .pay-empty {
        padding: 48px 24px;
        text-align: center;
    }

    .pay-empty__art {
        display: inline-block;
        margin-bottom: 14px;
        color: #CFC8B9;
    }

    .pay-empty__art svg { width: 72px; height: 72px; }

    .pay-empty h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 17px;
        color: var(--kura-ink);
        margin: 0 0 6px;
    }

    .pay-empty p {
        font-size: 13px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.55;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 1024px) {
        .pay-grid { grid-template-columns: 1fr; }
        .pay-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 640px) {
        .pay-header { flex-direction: column; align-items: flex-start; }
        .pay-header__title { font-size: 21px; }
        .pay-stats { grid-template-columns: 1fr; gap: 12px; }
        .pay-card__head { padding: 16px; }
        .pay-card__body { padding: 16px; }
        .pay-history thead th,
        .pay-history tbody td { padding: 12px 16px; }

        /* Hide kolom No + Tanggal jam di mobile */
        .pay-history thead th:nth-child(1),
        .pay-history tbody td:nth-child(1),
        .pay-history thead th:nth-child(4),
        .pay-history tbody td:nth-child(4) { display: none; }
    }

    @media print {
        .pay-header__back,
        .pay-form,
        .pay-quick { display: none !important; }
        .pay-stat { box-shadow: none !important; transform: none !important; }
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
                <path d="M18 6L6 18"/>
                <path d="M6 6l12 12"/>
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
        <div class="kura-alert__body">{{ $errors->first() }}</div>
        <button type="button" class="kura-alert__close" aria-label="Tutup" onclick="this.closest('.kura-alert').remove()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 6L6 18"/>
                <path d="M6 6l12 12"/>
            </svg>
        </button>
    </div>
@endif

{{-- ============ PAGE HEADER ============ --}}
<div class="pay-header">
    <div>
        <p class="pay-header__eyebrow">Pembayaran</p>
        <div class="pay-header__title-row">
            <h2 class="pay-header__title">Pembayaran Pesanan</h2>
            <span class="pay-header__code">#{{ $pesanan->id }}</span>
        </div>
        <p class="pay-header__sub">
            Kelola pembayaran dari {{ $pesanan->nama_pembeli }}.
        </p>
    </div>

    <a href="{{ route('petugas.pesanan.show', $pesanan->id) }}" class="pay-header__back">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M19 12H5"/>
            <path d="M12 19l-7-7 7-7"/>
        </svg>
        Kembali ke Detail
    </a>
</div>

{{-- ============ STATS ============ --}}
<div class="pay-stats">

    <div class="pay-stat pay-stat--total">
        <p class="pay-stat__label">Total Belanja</p>
        <p class="pay-stat__value">Rp{{ number_format($totalHarga, 0, ',', '.') }}</p>
    </div>

    <div class="pay-stat pay-stat--paid">
        <p class="pay-stat__label">Total Dibayar</p>
        <p class="pay-stat__value">Rp{{ number_format($dibayar, 0, ',', '.') }}</p>
    </div>

    <div class="pay-stat pay-stat--due">
        <p class="pay-stat__label">Sisa Pembayaran</p>
        <p class="pay-stat__value">Rp{{ number_format($sisa, 0, ',', '.') }}</p>
    </div>

    <div class="pay-stat pay-stat--status">
        <p class="pay-stat__label">Status Pembayaran</p>
        <p class="pay-stat__value">
            <span class="status-pill status-pill--{{ $statusKey }}">
                {{ $statusPembayaran }}
            </span>
        </p>
    </div>

</div>

{{-- ============ PROGRESS BAR ============ --}}
<div class="pay-progress">
    <div class="pay-progress__head">
        <p class="pay-progress__label">Progres Pembayaran</p>
        <span class="pay-progress__percent">{{ $persen }}%</span>
    </div>

    <div class="pay-progress__track">
        <div class="pay-progress__bar" style="width: {{ $persen }}%"></div>
    </div>

    <div class="pay-progress__note">
        <span>Dibayar: <strong>Rp{{ number_format($dibayar, 0, ',', '.') }}</strong></span>
        <span>Dari total <strong>Rp{{ number_format($totalHarga, 0, ',', '.') }}</strong></span>
    </div>
</div>

{{-- ============ GRID: FORM + INFO ============ --}}
@if($sisaPembayaran > 0)

    <div class="pay-grid">

        {{-- ===== FORM CATAT PEMBAYARAN ===== --}}
        <div class="pay-card">
            <div class="pay-card__head">
                <span class="pay-card__head-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2.5" y="6" width="19" height="13" rx="2.5"/>
                        <path d="M2.5 10h19"/>
                        <path d="M17 15h1.5"/>
                    </svg>
                </span>
                <div class="pay-card__head-text">
                    <h2>Catat Pembayaran</h2>
                    <p>Masukkan jumlah yang dibayarkan pelanggan.</p>
                </div>
            </div>

            <div class="pay-card__body">
                <form action="{{ route('petugas.pesanan.pembayaran.store', $pesanan->id) }}"
                      method="POST"
                      class="pay-form">
                    @csrf

                    {{-- JUMLAH --}}
                    <div class="pay-field">
                        <label for="jumlah_bayar" class="pay-label">Jumlah Pembayaran</label>

                        <div class="pay-currency">
                            <span class="pay-currency__prefix">Rp</span>
                            <input type="number"
                                   id="jumlah_bayar"
                                   name="jumlah_bayar"
                                   class="pay-input"
                                   placeholder="0"
                                   min="1"
                                   max="{{ $sisaPembayaran }}"
                                   step="0.01"
                                   value="{{ old('jumlah_bayar') }}"
                                   required>
                        </div>

                        <div class="pay-quick">
                            <button type="button" class="pay-quick__btn" data-fill="50">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 3v18"/>
                                    <path d="M5 12h14"/>
                                </svg>
                                50%
                            </button>
                            <button type="button" class="pay-quick__btn" data-fill="100">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M8.5 12.5l2.5 2.5 4.5-5"/>
                                </svg>
                                Lunas
                            </button>
                        </div>

                        <p class="pay-hint">Maksimal: <strong>Rp{{ number_format($sisa, 0, ',', '.') }}</strong></p>
                    </div>

                    {{-- KETERANGAN --}}
                    <div class="pay-field">
                        <label for="keterangan" class="pay-label">Keterangan</label>

                        <select name="keterangan" id="keterangan" class="pay-select">
                            <option value="DP" {{ old('keterangan') == 'DP' ? 'selected' : '' }}>DP</option>
                            <option value="Pelunasan" {{ old('keterangan') == 'Pelunasan' ? 'selected' : '' }}>Pelunasan</option>
                        </select>
                    </div>

                    <button type="submit" class="pay-submit">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <path d="M17 21v-8H7v8"/>
                            <path d="M7 3v5h8"/>
                        </svg>
                        Simpan Pembayaran
                    </button>

                </form>
            </div>
        </div>

        {{-- ===== INFO PESANAN ===== --}}
        <aside class="pay-card">
            <div class="pay-card__head">
                <span class="pay-card__head-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                        <path d="M9 8h6"/>
                        <path d="M9 12h6"/>
                    </svg>
                </span>
                <div class="pay-card__head-text">
                    <h2>Informasi Pesanan</h2>
                    <p>Data singkat pesanan.</p>
                </div>
            </div>

            <div class="pay-card__body">
                <div class="pay-info">
                    <div class="pay-info__row">
                        <p class="pay-info__label">Nomor Pesanan</p>
                        <p class="pay-info__value">#{{ $pesanan->id }}</p>
                    </div>
                    <div class="pay-info__row">
                        <p class="pay-info__label">Nama Pembeli</p>
                        <p class="pay-info__value">{{ $pesanan->nama_pembeli }}</p>
                    </div>
                    <div class="pay-info__row">
                        <p class="pay-info__label">Total Belanja</p>
                        <p class="pay-info__value">Rp{{ number_format($totalHarga, 0, ',', '.') }}</p>
                    </div>
                    <div class="pay-info__row">
                        <p class="pay-info__label">Total Dibayar</p>
                        <p class="pay-info__value">Rp{{ number_format($dibayar, 0, ',', '.') }}</p>
                    </div>
                    <div class="pay-info__row">
                        <p class="pay-info__label">Sisa</p>
                        <p class="pay-info__value">Rp{{ number_format($sisa, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </aside>

    </div>

@else

    {{-- ===== LUNAS NOTICE ===== --}}
    <div class="pay-complete">
        <span class="pay-complete__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <path d="M8.5 12.5l2.5 2.5 4.5-5"/>
            </svg>
        </span>
        <div class="pay-complete__body">
            <h3>Pembayaran Lunas</h3>
            <p>Seluruh pembayaran untuk pesanan ini sudah diterima. Tidak ada sisa yang perlu ditagih.</p>
        </div>
    </div>

@endif

{{-- ============ RIWAYAT ============ --}}
<div class="pay-card">

    <div class="pay-card__head">
        <span class="pay-card__head-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 8v4l3 2"/>
            </svg>
        </span>
        <div class="pay-card__head-text">
            <h2>Riwayat Pembayaran</h2>
            <p>Semua pembayaran yang tercatat untuk pesanan ini.</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="pay-history">
            <thead>
                <tr>
                    <th style="width: 56px;">No</th>
                    <th>Jumlah Pembayaran</th>
                    <th>Keterangan</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($riwayat as $bayar)
                    <tr>
                        <td>
                            <span class="pay-history__num">{{ $loop->iteration }}</span>
                        </td>

                        <td>
                            <span class="pay-history__amount">
                                Rp{{ number_format($bayar->jumlah_bayar, 0, ',', '.') }}
                            </span>
                        </td>

                        <td>
                            @if($bayar->keterangan == 'DP')
                                <span class="pay-history__tag pay-history__tag--dp">{{ $bayar->keterangan }}</span>
                            @elseif($bayar->keterangan)
                                <span class="pay-history__tag">{{ $bayar->keterangan }}</span>
                            @else
                                <span class="pay-history__tag pay-history__tag--muted">-</span>
                            @endif
                        </td>

                        <td>
                            <span class="pay-history__date">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 8v4l3 2"/>
                                </svg>
                                {{ $bayar->created_at->format('d M Y, H:i') }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            <div class="pay-empty">
                                <div class="pay-empty__art" aria-hidden="true">
                                    <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="10" y="18" width="44" height="30" rx="3"/>
                                        <path d="M10 26h44"/>
                                        <path d="M38 36h6"/>
                                    </svg>
                                </div>
                                <h3>Belum ada pembayaran</h3>
                                <p>Pembayaran yang dicatat akan muncul di sini.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<script>
    (function () {
        var input   = document.getElementById('jumlah_bayar');
        var buttons = document.querySelectorAll('[data-fill]');
        var sisa    = {{ (float) $sisaPembayaran }};

        if (!input || !buttons.length || sisa <= 0) return;

        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var pct = parseFloat(btn.dataset.fill) || 0;
                var value = Math.round((sisa * pct / 100) * 100) / 100;

                if (pct >= 100) value = sisa;
                if (value < 1) value = 1;

                input.value = value;
                input.focus();
            });
        });
    })();
</script>

@endsection
