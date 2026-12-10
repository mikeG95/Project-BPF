@extends('layouts.pembeli')

@section('title', 'Detail Pesanan #' . $pesanan->id)

@section('content')

@php
    $statusMap = [
        'Menunggu' => ['class' => 'pending', 'label' => 'Menunggu', 'step' => 1],
        'Diproses' => ['class' => 'process', 'label' => 'Diproses', 'step' => 2],
        'Selesai'  => ['class' => 'done',    'label' => 'Selesai',  'step' => 3],
    ];
    $currentStatus = $statusMap[$pesanan->status] ?? ['class' => 'neutral', 'label' => $pesanan->status, 'step' => 0];
    $currentStep   = $currentStatus['step'];

    $payMap = [
        'Lunas' => ['class' => 'done',    'label' => 'Lunas'],
        'DP'    => ['class' => 'pending', 'label' => 'DP (Down Payment)'],
        'COD'   => ['class' => 'process', 'label' => 'Bayar Langsung di Toko'],
    ];
    $currentPay = $payMap[$pesanan->status_pembayaran] ?? ['class' => 'neutral', 'label' => $pesanan->status_pembayaran];

    $totalHarga = (float) $pesanan->total_harga;
    $dibayar    = (float) $totalDibayar;
    $sisa       = (float) $sisaPembayaran;
    $persen     = $totalHarga > 0 ? min(100, round(($dibayar / $totalHarga) * 100)) : 0;
    $lunas      = $sisa <= 0;

    $jumlahPembayaran = $pesanan->pembayarans->count();
@endphp

<style>
    /* ============ PAGE WRAPPER ============ */
    .dt-bg {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        background:
            radial-gradient(ellipse 900px 500px at 92% 0%, rgba(184,115,51,.08) 0%, transparent 55%),
            radial-gradient(ellipse 700px 400px at 0% 100%, rgba(23,54,93,.06) 0%, transparent 55%),
            linear-gradient(180deg, #FAF8F3 0%, #F2EDE4 100%);
    }

    .dt-bg::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(28,43,51,.04) 1px, transparent 1px);
        background-size: 24px 24px;
        pointer-events: none;
        z-index: 0;
    }

    .dt-page {
        position: relative;
        z-index: 2;
        max-width: 1240px;
        margin: 0 auto;
        padding: 40px 40px 72px;
    }

    /* ============ HEADER ============ */
    .dt-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .dt-header__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        font-size: 10.5px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .2em;
        color: var(--kura-accent);
        margin: 0 0 8px;
    }

    .dt-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 22px;
        height: 1px;
        background: var(--kura-accent);
    }

    .dt-header__title-row {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin: 0 0 6px;
    }

    .dt-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 30px;
        letter-spacing: -.025em;
        color: var(--kura-ink);
        margin: 0;
        line-height: 1.15;
    }

    .dt-header__code {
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

    .dt-header__sub {
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.55;
    }

    .dt-header__actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        flex-shrink: 0;
    }

    .dt-header__btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 16px;
        background: transparent;
        border: 1px solid var(--kura-border);
        border-radius: 10px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        color: var(--kura-ink);
        text-decoration: none;
        transition: all .18s ease;
        white-space: nowrap;
    }

    .dt-header__btn svg { width: 14px; height: 14px; }

    .dt-header__btn:hover {
        background: #F2EFE8;
        border-color: #C9C2B4;
        color: var(--kura-ink);
    }

    .dt-header__btn--primary {
        background: var(--kura-primary);
        border-color: var(--kura-primary);
        color: #fff;
    }

    .dt-header__btn--primary:hover {
        background: var(--kura-accent);
        border-color: var(--kura-accent);
        color: #fff;
    }

    /* ============ ALERTS ============ */
    .kura-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 13px 16px;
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
        width: 22px;
        height: 22px;
        display: grid;
        place-items: center;
        border: none;
        background: transparent;
        color: inherit;
        cursor: pointer;
        border-radius: 5px;
        opacity: .6;
        transition: opacity .15s ease, background .15s ease;
    }

    .kura-alert__close:hover { opacity: 1; background: rgba(0,0,0,.05); }
    .kura-alert__close svg { width: 13px; height: 13px; }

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

    /* ============ STATUS PILL ============ */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px 5px 10px;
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

    /* ============ TIMELINE ============ */
    .dt-timeline {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        margin-bottom: 20px;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        padding: 22px 22px 18px;
        box-shadow: 0 1px 2px rgba(28,43,51,.03);
    }

    .dt-timeline__step {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 0 8px;
    }

    .dt-timeline__step::after {
        content: "";
        position: absolute;
        top: 18px;
        left: calc(50% + 20px);
        right: calc(-50% + 20px);
        height: 2px;
        background: #E8E4DB;
        z-index: 0;
    }

    .dt-timeline__step:last-child::after { display: none; }
    .dt-timeline__step.is-done::after { background: #2F6B4F; }
    .dt-timeline__step.is-active::after { background: linear-gradient(90deg, var(--kura-accent) 0%, #E8E4DB 100%); }

    .dt-timeline__dot {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: #F3EFE7;
        color: #A8B0B8;
        font-size: 13px;
        font-weight: 700;
        position: relative;
        z-index: 1;
        border: 3px solid var(--kura-surface);
        box-shadow: 0 0 0 1px var(--kura-border);
        flex-shrink: 0;
        transition: all .3s ease;
        font-feature-settings: "tnum";
    }

    .dt-timeline__dot svg { width: 16px; height: 16px; }

    .dt-timeline__step.is-done .dt-timeline__dot {
        background: #2F6B4F;
        color: #fff;
        box-shadow: 0 0 0 1px #2F6B4F;
    }

    .dt-timeline__step.is-active .dt-timeline__dot {
        background: var(--kura-accent);
        color: #fff;
        box-shadow: 0 0 0 1px var(--kura-accent), 0 0 0 5px rgba(184,115,51,.16);
    }

    .dt-timeline__label {
        font-size: 12.5px;
        font-weight: 600;
        color: #A8B0B8;
        margin: 10px 0 2px;
        line-height: 1.3;
    }

    .dt-timeline__step.is-done .dt-timeline__label { color: #2F6B4F; }
    .dt-timeline__step.is-active .dt-timeline__label { color: var(--kura-ink); }

    .dt-timeline__hint {
        font-size: 10.5px;
        color: #A8B0B8;
        margin: 0;
        line-height: 1.3;
    }

    /* ============ CARD BASE ============ */
    .dt-card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(28,43,51,.03);
        margin-bottom: 20px;
    }

    .dt-card:last-child { margin-bottom: 0; }

    .dt-card__head {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 20px;
        border-bottom: 1px solid var(--kura-border);
    }

    .dt-card__head-icon {
        width: 32px;
        height: 32px;
        display: grid;
        place-items: center;
        border-radius: 8px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .dt-card__head-icon svg { width: 15px; height: 15px; }

    .dt-card__head-text h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 15px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .dt-card__head-text p {
        font-size: 11.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .dt-card__head-meta {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        background: #FAF8F3;
        border: 1px solid var(--kura-border);
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        color: var(--kura-ink-muted);
        font-feature-settings: "tnum";
        white-space: nowrap;
        margin-left: auto;
    }

    .dt-card__head-meta svg {
        width: 11px;
        height: 11px;
        opacity: .7;
    }

    /* ============ INFO PESANAN ============ */
    .dt-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0;
        padding: 4px 20px;
    }

    .dt-info {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        padding: 14px 0;
        border-bottom: 1px dashed #EFEBE3;
        min-width: 0;
    }

    .dt-info--full {
        grid-column: 1 / -1;
    }

    .dt-info:nth-last-child(1),
    .dt-info:nth-last-child(2) {
        border-bottom: none;
        padding-bottom: 4px;
    }

    .dt-info__icon {
        flex-shrink: 0;
        width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        border-radius: 7px;
        background: #F3EFE7;
        color: var(--kura-ink-muted);
    }

    .dt-info__icon svg { width: 13px; height: 13px; }

    .dt-info__body { flex: 1; min-width: 0; }

    .dt-info__label {
        font-size: 9.5px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 4px;
    }

    .dt-info__value {
        font-size: 13px;
        font-weight: 500;
        color: var(--kura-ink);
        margin: 0;
        line-height: 1.45;
        word-break: break-word;
    }

    /* ============ RINCIAN BARANG ============ */
    .dt-items {
        width: 100%;
        border-collapse: collapse;
    }

    .dt-items thead th {
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        padding: 12px 20px;
        text-align: left;
        background: #FAF8F3;
        border-bottom: 1px solid var(--kura-border);
        white-space: nowrap;
    }

    .dt-items thead th.text-center { text-align: center; }
    .dt-items thead th.text-right  { text-align: right; }

    .dt-items tbody td {
        padding: 13px 20px;
        font-size: 13px;
        color: var(--kura-ink);
        border-bottom: 1px solid #EFEBE3;
        vertical-align: middle;
        line-height: 1.45;
    }

    .dt-items tbody tr:last-child td { border-bottom: none; }
    .dt-items tbody tr { transition: background .15s ease; }
    .dt-items tbody tr:hover { background: #FAF8F3; }

    .dt-items__name {
        font-weight: 600;
        color: var(--kura-ink);
    }

    .dt-items__qty {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        height: 26px;
        padding: 0 8px;
        background: #F3EFE7;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 700;
        color: var(--kura-ink);
        font-feature-settings: "tnum";
    }

    .dt-items__price,
    .dt-items__subtotal {
        font-feature-settings: "tnum";
        white-space: nowrap;
    }

    .dt-items__price { color: var(--kura-ink-muted); font-size: 12.5px; }

    .dt-items__subtotal {
        font-weight: 700;
        color: var(--kura-ink);
    }

    /* Empty */
    .dt-items-empty {
        padding: 40px 20px;
        text-align: center;
        color: var(--kura-ink-muted);
        font-size: 13px;
    }

    .dt-items-empty svg {
        width: 36px;
        height: 36px;
        color: #CFC8B9;
        display: block;
        margin: 0 auto 8px;
    }

    /* Total footer */
    .dt-items-total {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 16px;
        padding: 16px 20px;
        border-top: 1px solid var(--kura-border);
        background: #FAF8F3;
    }

    .dt-items-total__label {
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0;
    }

    .dt-items-total__value {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 700;
        font-size: 22px;
        letter-spacing: -.015em;
        color: var(--kura-accent);
        margin: 0;
        font-feature-settings: "tnum";
        line-height: 1.15;
        text-align: right;
    }

    /* ============ 2 STATUS CARDS ============ */
    .dt-status-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    .dt-status-card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        padding: 18px 20px;
        box-shadow: 0 1px 2px rgba(28,43,51,.03);
        display: flex;
        flex-direction: column;
    }

    .dt-status-card__head {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .dt-status-card__icon {
        width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        border-radius: 8px;
        flex-shrink: 0;
    }

    .dt-status-card__icon svg { width: 14px; height: 14px; }

    .dt-status-card__icon--truck {
        background: #E6EEF8;
        color: #2F5B91;
    }

    .dt-status-card__icon--wallet {
        background: var(--kura-accent-soft);
        color: var(--kura-accent);
    }

    .dt-status-card__title {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0;
    }

    .dt-status-card__value {
        margin: 0 0 12px;
    }

    .dt-status-card__hint {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0 0 14px;
        line-height: 1.5;
    }

    /* Breakdown */
    .dt-breakdown {
        display: flex;
        flex-direction: column;
        gap: 8px;
        padding-top: 12px;
        border-top: 1px dashed #EFEBE3;
        margin-top: auto;
    }

    .dt-breakdown__row {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 12px;
        font-size: 12.5px;
    }

    .dt-breakdown__row dt {
        color: var(--kura-ink-muted);
        font-weight: 500;
        margin: 0;
    }

    .dt-breakdown__row dd {
        margin: 0;
        color: var(--kura-ink);
        font-weight: 700;
        font-feature-settings: "tnum";
        text-align: right;
    }

    .dt-breakdown__row--paid dd { color: #2F6B4F; }
    .dt-breakdown__row--due dd  { color: #B4453A; }

    /* Progress */
    .dt-progress {
        margin-top: 12px;
    }

    .dt-progress__head {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 8px;
        margin-bottom: 6px;
    }

    .dt-progress__label {
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0;
    }

    .dt-progress__percent {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 700;
        font-size: 13px;
        color: var(--kura-ink);
        font-feature-settings: "tnum";
        line-height: 1;
    }

    .dt-progress__track {
        height: 5px;
        background: #EFEBE3;
        border-radius: 999px;
        overflow: hidden;
    }

    .dt-progress__bar {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--kura-accent) 0%, #2F6B4F 100%);
        transition: width .6s cubic-bezier(.2,.8,.2,1);
    }

    /* ============ RIWAYAT PEMBAYARAN ============ */
    .dt-payments {
        display: flex;
        flex-direction: column;
    }

    .dt-payment {
        padding: 16px 20px;
        border-bottom: 1px dashed #EFEBE3;
        transition: background .15s ease;
    }

    .dt-payment:last-child { border-bottom: none; }
    .dt-payment:hover { background: #FAF8F3; }

    .dt-payment__head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 10px;
        flex-wrap: wrap;
    }

    .dt-payment__info {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .dt-payment__icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: #E7F2EC;
        color: #2F6B4F;
        flex-shrink: 0;
    }

    .dt-payment__icon svg { width: 15px; height: 15px; }

    .dt-payment__label {
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 2px;
    }

    .dt-payment__amount {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 700;
        font-size: 16px;
        letter-spacing: -.01em;
        color: #2F6B4F;
        margin: 0;
        font-feature-settings: "tnum";
        line-height: 1.2;
    }

    .dt-payment__badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        background: #E7F2EC;
        color: #2F6B4F;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .dt-payment__badge::before {
        content: "";
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: currentColor;
    }

    .dt-payment__meta {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        padding-top: 10px;
        border-top: 1px solid var(--kura-border);
    }

    .dt-payment__meta-item {
        min-width: 0;
    }

    .dt-payment__meta-label {
        font-size: 9.5px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 3px;
    }

    .dt-payment__meta-value {
        font-size: 12px;
        font-weight: 600;
        color: var(--kura-ink);
        margin: 0;
        line-height: 1.4;
        word-break: break-word;
    }

    /* Empty */
    .dt-payment-empty {
        padding: 48px 20px;
        text-align: center;
    }

    .dt-payment-empty svg {
        width: 48px;
        height: 48px;
        color: #CFC8B9;
        display: block;
        margin: 0 auto 12px;
    }

    .dt-payment-empty h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 16px;
        color: var(--kura-ink);
        margin: 0 0 6px;
    }

    .dt-payment-empty p {
        font-size: 12.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.55;
        max-width: 380px;
        margin-left: auto;
        margin-right: auto;
    }

    /* ============ BOTTOM ACTIONS ============ */
    .dt-actions {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 20px;
    }

    .dt-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 20px;
        border-radius: 10px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid transparent;
        transition: all .18s ease;
        white-space: nowrap;
    }

    .dt-btn svg { width: 14px; height: 14px; }

    .dt-btn--primary {
        background: var(--kura-accent);
        color: #fff;
        box-shadow: 0 3px 14px rgba(184,115,51,.28);
    }

    .dt-btn--primary:hover {
        background: #9E5F28;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(184,115,51,.35);
    }

    .dt-btn--ghost {
        background: transparent;
        border-color: var(--kura-border);
        color: var(--kura-ink);
    }

    .dt-btn--ghost:hover {
        background: #F2EFE8;
        border-color: #C9C2B4;
        color: var(--kura-ink);
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 1024px) {
        .dt-page { padding: 32px 24px 56px; }
    }

    @media (max-width: 768px) {
        .dt-header { flex-direction: column; align-items: flex-start; }
        .dt-header__title { font-size: 24px; }

        .dt-info-grid { grid-template-columns: 1fr; }
        .dt-info:nth-last-child(1),
        .dt-info:nth-last-child(2) {
            border-bottom: 1px dashed #EFEBE3;
            padding-bottom: 14px;
        }
        .dt-info:last-child {
            border-bottom: none;
            padding-bottom: 4px;
        }

        .dt-status-grid { grid-template-columns: 1fr; gap: 14px; }

        .dt-timeline { padding: 18px 14px 14px; }
        .dt-timeline__dot { width: 32px; height: 32px; font-size: 12px; }
        .dt-timeline__dot svg { width: 14px; height: 14px; }
        .dt-timeline__label { font-size: 11px; }
        .dt-timeline__hint { display: none; }
        .dt-timeline__step::after { top: 15px; left: calc(50% + 16px); right: calc(-50% + 16px); }

        .dt-payment__meta { grid-template-columns: 1fr 1fr; }
    }

    @media (max-width: 640px) {
        .dt-page { padding: 24px 16px 48px; }

        .dt-card__head { padding: 14px 16px; }
        .dt-info-grid { padding: 4px 16px; }
        .dt-items thead th,
        .dt-items tbody td { padding: 10px 14px; font-size: 12.5px; }
        .dt-items-total { padding: 14px 16px; }
        .dt-items-total__value { font-size: 18px; }

        .dt-status-card { padding: 16px; }
        .dt-payment { padding: 14px 16px; }
        .dt-payment__meta { grid-template-columns: 1fr; gap: 8px; }
        .dt-payment__meta-item { display: flex; justify-content: space-between; gap: 8px; align-items: baseline; }
        .dt-payment__meta-label { margin: 0; }
        .dt-payment__meta-value { text-align: right; }

        .dt-items thead th:nth-child(3),
        .dt-items tbody td:nth-child(3) { display: none; }

        .dt-actions { flex-direction: column; }
        .dt-btn { width: 100%; justify-content: center; }
    }

    @media print {
        .dt-bg { background: #fff; }
        .dt-bg::before { display: none; }
        .dt-header__actions,
        .dt-actions,
        .dt-timeline { display: none !important; }
        .dt-page { padding: 20px; max-width: none; }
        .dt-card { box-shadow: none; border-color: #ddd; break-inside: avoid; }
    }
</style>

{{-- ============ WRAPPER ============ --}}
<div class="dt-bg">
<div class="dt-page">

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
                    <path d="M18 6L6 18"/>
                    <path d="M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif

    {{-- ============ HEADER ============ --}}
    <div class="dt-header">
        <div>
            <p class="dt-header__eyebrow">Detail Pesanan</p>
            <div class="dt-header__title-row">
                <h1 class="dt-header__title">Pesanan Anda</h1>
                <span class="dt-header__code">#{{ $pesanan->id }}</span>
                <span class="status-pill status-pill--{{ $currentStatus['class'] }}">
                    {{ $currentStatus['label'] }}
                </span>
            </div>
            <p class="dt-header__sub">
                Dibuat pada {{ $pesanan->created_at?->format('d M Y, H:i') ?? '-' }} WIB
            </p>
        </div>

        <div class="dt-header__actions">
            <a href="{{ url('/pembeli/riwayat') }}" class="dt-header__btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 12H5"/>
                    <path d="M12 19l-7-7 7-7"/>
                </svg>
                Kembali
            </a>

            <a href="{{ route('pembeli.home') }}" class="dt-header__btn dt-header__btn--primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 11l9-8 9 8"/>
                    <path d="M5 9.5V21h14V9.5"/>
                    <path d="M10 21v-6h4v6"/>
                </svg>
                Dashboard
            </a>
        </div>
    </div>

    {{-- ============ TIMELINE ============ --}}
    <div class="dt-timeline" aria-label="Status pesanan">

        {{-- Menunggu --}}
        <div class="dt-timeline__step {{ $currentStep > 1 ? 'is-done' : ($currentStep === 1 ? 'is-active' : '') }}">
            <span class="dt-timeline__dot" aria-hidden="true">
                @if($currentStep > 1)
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 13l4 4L19 7"/>
                    </svg>
                @else
                    1
                @endif
            </span>
            <p class="dt-timeline__label">Menunggu</p>
            <p class="dt-timeline__hint">Pesanan diterima</p>
        </div>

        {{-- Diproses --}}
        <div class="dt-timeline__step {{ $currentStep > 2 ? 'is-done' : ($currentStep === 2 ? 'is-active' : '') }}">
            <span class="dt-timeline__dot" aria-hidden="true">
                @if($currentStep > 2)
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 13l4 4L19 7"/>
                    </svg>
                @else
                    2
                @endif
            </span>
            <p class="dt-timeline__label">Diproses</p>
            <p class="dt-timeline__hint">Sedang disiapkan</p>
        </div>

        {{-- Selesai --}}
        <div class="dt-timeline__step {{ $currentStep === 3 ? 'is-active' : '' }}">
            <span class="dt-timeline__dot" aria-hidden="true">3</span>
            <p class="dt-timeline__label">Selesai</p>
            <p class="dt-timeline__hint">Pesanan siap</p>
        </div>

    </div>

    {{-- ============ INFO PESANAN ============ --}}
    <div class="dt-card">

        <div class="dt-card__head">
            <span class="dt-card__head-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                    <path d="M9 8h6"/>
                    <path d="M9 12h6"/>
                </svg>
            </span>
            <div class="dt-card__head-text">
                <h2>Informasi Pesanan</h2>
                <p>Data pemesanan dan detail pengiriman.</p>
            </div>
            <span class="dt-card__head-meta">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 8v4l3 2"/>
                </svg>
                {{ $pesanan->created_at?->format('d M Y · H:i') ?? '-' }} WIB
            </span>
        </div>

        <div class="dt-info-grid">

            {{-- Nama --}}
            <div class="dt-info">
                <span class="dt-info__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 20c0-4 4-7 8-7s8 3 8 7"/>
                    </svg>
                </span>
                <div class="dt-info__body">
                    <p class="dt-info__label">Nama Pembeli</p>
                    <p class="dt-info__value">{{ $pesanan->nama_pembeli }}</p>
                </div>
            </div>

            {{-- No HP --}}
            <div class="dt-info">
                <span class="dt-info__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2z"/>
                    </svg>
                </span>
                <div class="dt-info__body">
                    <p class="dt-info__label">Nomor Telepon</p>
                    <p class="dt-info__value">{{ $pesanan->no_hp }}</p>
                </div>
            </div>

            {{-- Jenis --}}
            <div class="dt-info">
                <span class="dt-info__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                        <path d="M3 7v10l9 4 9-4V7"/>
                        <path d="M12 11v10"/>
                    </svg>
                </span>
                <div class="dt-info__body">
                    <p class="dt-info__label">Jenis Pembelian</p>
                    <p class="dt-info__value">{{ ucfirst($pesanan->jenis_pembelian ?? 'Retail') }}</p>
                </div>
            </div>

            {{-- Status --}}
            <div class="dt-info">
                <span class="dt-info__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12a9 9 0 1 1-3-6.7"/>
                        <path d="M21 4v5h-5"/>
                    </svg>
                </span>
                <div class="dt-info__body">
                    <p class="dt-info__label">Status Pesanan</p>
                    <p class="dt-info__value">
                        <span class="status-pill status-pill--{{ $currentStatus['class'] }}">
                            {{ $currentStatus['label'] }}
                        </span>
                    </p>
                </div>
            </div>

            {{-- Alamat --}}
            <div class="dt-info dt-info--full">
                <span class="dt-info__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 0 1 18 0z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                </span>
                <div class="dt-info__body">
                    <p class="dt-info__label">Alamat</p>
                    <p class="dt-info__value">{{ $pesanan->alamat }}</p>
                </div>
            </div>

        </div>
    </div>

    {{-- ============ RINCIAN BARANG ============ --}}
    <div class="dt-card">

        <div class="dt-card__head">
            <span class="dt-card__head-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                    <path d="M3 7v10l9 4 9-4V7"/>
                    <path d="M12 11v10"/>
                </svg>
            </span>
            <div class="dt-card__head-text">
                <h2>Rincian Barang</h2>
                <p>Produk yang dipesan pada pesanan ini.</p>
            </div>
            <span class="dt-card__head-meta">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                </svg>
                {{ $pesanan->detailPesanan->count() }} produk
            </span>
        </div>

        <div class="table-responsive">
            <table class="dt-items">
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-right">Harga</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesanan->detailPesanan as $detail)

                        @php
                            $jumlah   = $detail->jumlah ?? 0;
                            $harga    = $detail->harga ?? $detail->harga_satuan ?? 0;
                            $subtotal = $detail->subtotal ?? ($jumlah * $harga);
                        @endphp

                        <tr>
                            <td>
                                <span class="dt-items__name">
                                    {{ $detail->produk->nama_produk ?? 'Produk' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="dt-items__qty">{{ $jumlah }}</span>
                            </td>
                            <td class="text-right">
                                <span class="dt-items__price">Rp{{ number_format($harga, 0, ',', '.') }}</span>
                            </td>
                            <td class="text-right">
                                <span class="dt-items__subtotal">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4">
                                <div class="dt-items-empty">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                                        <path d="M3 7v10l9 4 9-4V7"/>
                                    </svg>
                                    Tidak ada rincian barang.
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="dt-items-total">
            <p class="dt-items-total__label">Total Pesanan</p>
            <p class="dt-items-total__value">Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- ============ 2 STATUS CARDS ============ --}}
    <div class="dt-status-grid">

        {{-- Status Pesanan --}}
        <div class="dt-status-card">
            <div class="dt-status-card__head">
                <span class="dt-status-card__icon dt-status-card__icon--truck" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 7h11v10H3z"/>
                        <path d="M14 10h4l3 4v3h-7"/>
                        <circle cx="7.5" cy="17.5" r="1.8"/>
                        <circle cx="17.5" cy="17.5" r="1.8"/>
                    </svg>
                </span>
                <p class="dt-status-card__title">Status Pesanan</p>
            </div>

            <div class="dt-status-card__value">
                <span class="status-pill status-pill--{{ $currentStatus['class'] }}">
                    {{ $currentStatus['label'] }}
                </span>
            </div>

            <p class="dt-status-card__hint">
                @if($pesanan->status === 'Selesai')
                    Pesanan telah selesai dan siap diambil.
                @elseif($pesanan->status === 'Diproses')
                    Pesanan Anda sedang diproses oleh petugas toko.
                @else
                    Pesanan Anda telah diterima dan menunggu untuk diproses.
                @endif
            </p>
        </div>

        {{-- Status Pembayaran --}}
        <div class="dt-status-card">
            <div class="dt-status-card__head">
                <span class="dt-status-card__icon dt-status-card__icon--wallet" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2.5" y="6" width="19" height="13" rx="2.5"/>
                        <path d="M2.5 10h19"/>
                        <path d="M17 15h1.5"/>
                    </svg>
                </span>
                <p class="dt-status-card__title">Status Pembayaran</p>
            </div>

            <div class="dt-status-card__value">
                <span class="status-pill status-pill--{{ $currentPay['class'] }}">
                    {{ $currentPay['label'] }}
                </span>
            </div>

            <div class="dt-breakdown">
                <div class="dt-breakdown__row">
                    <dt>Total Tagihan</dt>
                    <dd>Rp{{ number_format($totalHarga, 0, ',', '.') }}</dd>
                </div>
                <div class="dt-breakdown__row dt-breakdown__row--paid">
                    <dt>Total Dibayar</dt>
                    <dd>Rp{{ number_format($dibayar, 0, ',', '.') }}</dd>
                </div>
                <div class="dt-breakdown__row dt-breakdown__row--due">
                    <dt>Sisa Pembayaran</dt>
                    <dd>Rp{{ number_format($sisa, 0, ',', '.') }}</dd>
                </div>

                <div class="dt-progress">
                    <div class="dt-progress__head">
                        <p class="dt-progress__label">Progres</p>
                        <span class="dt-progress__percent">{{ $persen }}%</span>
                    </div>
                    <div class="dt-progress__track">
                        <div class="dt-progress__bar" style="width: {{ $persen }}%;"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ============ RIWAYAT PEMBAYARAN ============ --}}
    <div class="dt-card">

        <div class="dt-card__head">
            <span class="dt-card__head-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 8v4l3 2"/>
                </svg>
            </span>
            <div class="dt-card__head-text">
                <h2>Riwayat Pembayaran</h2>
                <p>Semua pembayaran yang tercatat.</p>
            </div>
            <span class="dt-card__head-meta">
                {{ $jumlahPembayaran }} transaksi
            </span>
        </div>

        <div class="dt-payments">

            @forelse($pesanan->pembayarans->sortBy('created_at') as $index => $pembayaran)

                @php
                    $isSimulasi = str_starts_with($pembayaran->keterangan ?? '', 'SIMULASI');
                    $metodeTampil = str_replace('SIMULASI - ', '', strtoupper($pembayaran->keterangan ?? '-'));
                @endphp

                <div class="dt-payment">

                    <div class="dt-payment__head">

                        <div class="dt-payment__info">
                            <span class="dt-payment__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            <div>
                                <p class="dt-payment__label">Pembayaran #{{ $index + 1 }}</p>
                                <p class="dt-payment__amount">
                                    Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        @if($isSimulasi)
                            <span class="dt-payment__badge">Berhasil · Simulasi</span>
                        @else
                            <span class="dt-payment__badge">Berhasil Dicatat</span>
                        @endif

                    </div>

                    <div class="dt-payment__meta">

                        <div class="dt-payment__meta-item">
                            <p class="dt-payment__meta-label">Metode</p>
                            <p class="dt-payment__meta-value">{{ $metodeTampil }}</p>
                        </div>

                        <div class="dt-payment__meta-item">
                            <p class="dt-payment__meta-label">Tanggal</p>
                            <p class="dt-payment__meta-value">{{ $pembayaran->created_at?->format('d-m-Y H:i') ?? '-' }}</p>
                        </div>

                        <div class="dt-payment__meta-item">
                            <p class="dt-payment__meta-label">Keterangan</p>
                            <p class="dt-payment__meta-value">{{ $pembayaran->keterangan ?? '-' }}</p>
                        </div>

                    </div>

                </div>

            @empty

                <div class="dt-payment-empty">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2.5" y="6" width="19" height="13" rx="2.5"/>
                        <path d="M2.5 10h19"/>
                    </svg>
                    <h3>Belum ada pembayaran</h3>
                    <p>Riwayat pembayaran akan muncul setelah pembayaran dilakukan atau dicatat oleh petugas.</p>
                </div>

            @endforelse

        </div>
    </div>

    {{-- ============ BOTTOM ACTIONS ============ --}}
    <div class="dt-actions">

        <a href="{{ url('/pembeli/riwayat') }}" class="dt-btn dt-btn--ghost">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5"/>
                <path d="M12 19l-7-7 7-7"/>
            </svg>
            Kembali ke Riwayat
        </a>

        <a href="{{ route('pembeli.home') }}" class="dt-btn dt-btn--primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 11l9-8 9 8"/>
                <path d="M5 9.5V21h14V9.5"/>
                <path d="M10 21v-6h4v6"/>
            </svg>
            Kembali ke Dashboard
        </a>

    </div>

</div>
</div>

@endsection
