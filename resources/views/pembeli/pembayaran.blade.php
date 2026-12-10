@extends('layouts.pembeli')

@section('title', 'Pembayaran')

@section('content')

@php
    $totalHarga = (float) $pesanan->total_harga;
    $dibayar    = (float) $totalDibayar;
    $sisa       = (float) $sisaPembayaran;
    $persen     = $totalHarga > 0 ? min(100, round(($dibayar / $totalHarga) * 100)) : 0;
    $isGrosir   = $pesanan->jenis_pembelian === 'grosir';
    $isDp       = $isGrosir && $dibayar <= 0;
@endphp

<style>
    /* ============ PAGE WRAPPER ============ */
    .pay-bg {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        background:
            radial-gradient(ellipse 900px 500px at 92% 0%, rgba(184,115,51,.08) 0%, transparent 55%),
            radial-gradient(ellipse 700px 400px at 0% 100%, rgba(23,54,93,.06) 0%, transparent 55%),
            linear-gradient(180deg, #FAF8F3 0%, #F2EDE4 100%);
    }

    .pay-bg::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(28,43,51,.04) 1px, transparent 1px);
        background-size: 24px 24px;
        pointer-events: none;
        z-index: 0;
    }

    .pay-page {
        position: relative;
        z-index: 2;
        max-width: 1240px;
        margin: 0 auto;
        padding: 44px 40px 72px;
    }

    /* ============ PAGE HEADER ============ */
    .pay-header { margin-bottom: 24px; }

    .pay-header__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        font-size: 10.5px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .2em;
        color: var(--kura-accent);
        margin: 0 0 10px;
    }

    .pay-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 22px;
        height: 1px;
        background: var(--kura-accent);
    }

    .pay-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 34px;
        letter-spacing: -.025em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.15;
    }

    .pay-header__sub {
        font-size: 14px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.55;
        max-width: 620px;
    }

    /* ============ STEP INDICATOR ============ */
    .pay-steps {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin: 22px 0 32px;
        padding: 14px 18px;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 12px;
        box-shadow: 0 1px 2px rgba(28,43,51,.03);
    }

    .pay-step {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 600;
        color: var(--kura-ink-muted);
        white-space: nowrap;
    }

    .pay-step__dot {
        width: 22px;
        height: 22px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #F3EFE7;
        color: var(--kura-ink-muted);
        font-size: 10.5px;
        font-weight: 700;
        flex-shrink: 0;
        line-height: 1;
    }

    .pay-step.is-done .pay-step__dot {
        background: #E7F2EC;
        color: #2F6B4F;
    }

    .pay-step.is-active .pay-step__dot {
        background: var(--kura-accent);
        color: #fff;
    }

    .pay-step.is-active { color: var(--kura-ink); }

    .pay-step__connector {
        flex: 1;
        min-width: 18px;
        height: 1px;
        background: var(--kura-border);
        margin: 0 2px;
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

    /* ============ CARD BASE ============ */
    .pay-card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(28,43,51,.03);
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
        font-size: 16px;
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

    /* ============ SUMMARY (LEFT) ============ */
    .pay-summary { position: sticky; top: 88px; }

    /* ---- Order meta ---- */
    .pay-summary__meta {
        display: flex;
        flex-direction: column;
        gap: 0;
        padding: 4px 22px 12px;
    }

    .pay-summary__row {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px dashed #EFEBE3;
        font-size: 13px;
    }

    .pay-summary__row:last-child { border-bottom: none; }

    .pay-summary__row dt {
        color: var(--kura-ink-muted);
        font-weight: 500;
        margin: 0;
    }

    .pay-summary__row dd {
        color: var(--kura-ink);
        font-weight: 600;
        margin: 0;
        text-align: right;
        font-feature-settings: "tnum";
        word-break: break-word;
    }

    .pay-summary__code {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        background: #F3EFE7;
        border-radius: 6px;
        font-family: 'SFMono-Regular', Consolas, monospace;
        font-size: 12px;
        font-weight: 600;
        color: var(--kura-ink);
        letter-spacing: .02em;
    }

    .pay-summary__mode {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .pay-summary__mode::before {
        content: "";
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    .pay-summary__mode--grosir {
        background: var(--kura-accent-soft);
        color: #7E4E1B;
    }

    .pay-summary__mode--eceran {
        background: #E8EFF7;
        color: #17365D;
    }

    /* ---- Progress ---- */
    .pay-progress {
        padding: 14px 22px 8px;
        border-top: 1px solid var(--kura-border);
    }

    .pay-progress__head {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 12px;
        margin-bottom: 8px;
    }

    .pay-progress__label {
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0;
    }

    .pay-progress__percent {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 700;
        font-size: 15px;
        color: var(--kura-ink);
        font-feature-settings: "tnum";
        line-height: 1;
    }

    .pay-progress__track {
        height: 6px;
        background: #EFEBE3;
        border-radius: 999px;
        overflow: hidden;
    }

    .pay-progress__bar {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--kura-accent) 0%, #2F6B4F 100%);
        transition: width .6s cubic-bezier(.2,.8,.2,1);
    }

    .pay-progress__note {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-top: 8px;
        font-size: 11px;
        color: var(--kura-ink-muted);
        flex-wrap: wrap;
        font-feature-settings: "tnum";
    }

    .pay-progress__note strong {
        color: var(--kura-ink);
        font-weight: 700;
    }

    /* ---- Amount highlight ---- */
    .pay-amount {
        margin: 16px 22px 22px;
        padding: 20px;
        border-radius: 14px;
        background: linear-gradient(135deg, #17365D 0%, #12283F 100%);
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .pay-amount::before {
        content: "";
        position: absolute;
        top: -50%;
        right: -30%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(184,115,51,.35) 0%, transparent 60%);
        pointer-events: none;
    }

    .pay-amount > * { position: relative; z-index: 1; }

    .pay-amount__label {
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: rgba(255,255,255,.65);
        margin: 0 0 8px;
    }

    .pay-amount__value {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 700;
        font-size: 30px;
        letter-spacing: -.02em;
        color: #fff;
        margin: 0 0 10px;
        line-height: 1.1;
        font-feature-settings: "tnum";
        word-break: break-word;
    }

    .pay-amount__note {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .04em;
        color: #F0C99F;
    }

    .pay-amount__note svg {
        width: 11px;
        height: 11px;
        flex-shrink: 0;
    }

    /* ============ PAYMENT METHODS (RIGHT) ============ */
    .pay-methods { padding: 22px; }

    .pay-group {
        margin-bottom: 22px;
    }

    .pay-group:last-of-type { margin-bottom: 18px; }

    .pay-group__head {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--kura-border);
    }

    .pay-group__icon {
        width: 28px;
        height: 28px;
        display: grid;
        place-items: center;
        border-radius: 7px;
        flex-shrink: 0;
    }

    .pay-group__icon svg { width: 14px; height: 14px; }

    .pay-group__icon--ewallet {
        background: #E8EFF7;
        color: #17365D;
    }

    .pay-group__icon--bank {
        background: #E7F2EC;
        color: #2F6B4F;
    }

    .pay-group__icon--digital {
        background: var(--kura-accent-soft);
        color: var(--kura-accent);
    }

    .pay-group__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 14px;
        color: var(--kura-ink);
        margin: 0;
        letter-spacing: -.005em;
        line-height: 1.3;
    }

    /* ---- Grid of methods ---- */
    .pay-methods-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    /* ---- Individual method ---- */
    .payment-option {
        display: block;
        cursor: pointer;
        position: relative;
    }

    .payment-option input {
        display: none;
    }

    .payment-content {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 14px;
        border: 1.5px solid var(--kura-border);
        border-radius: 10px;
        background: var(--kura-surface);
        color: var(--kura-ink);
        transition: all .18s cubic-bezier(.2,.8,.2,1);
        position: relative;
        min-height: 52px;
    }

    .payment-content:hover {
        border-color: #C9C2B4;
        background: #FAF8F3;
    }

    .payment-content__icon {
        width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        border-radius: 7px;
        background: #F3EFE7;
        color: var(--kura-ink-muted);
        flex-shrink: 0;
        transition: all .18s ease;
    }

    .payment-content__icon svg { width: 15px; height: 15px; }

    .payment-content__label {
        font-size: 13px;
        font-weight: 600;
        color: var(--kura-ink);
        line-height: 1.3;
        flex: 1;
        min-width: 0;
    }

    /* Checkmark indicator */
    .payment-content__check {
        width: 18px;
        height: 18px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        border: 1.5px solid var(--kura-border);
        background: var(--kura-surface);
        flex-shrink: 0;
        transition: all .18s ease;
    }

    .payment-content__check svg {
        width: 10px;
        height: 10px;
        color: #fff;
        opacity: 0;
        transition: opacity .18s ease;
    }

    /* Selected state */
    .payment-option input:checked + .payment-content {
        border-color: var(--kura-primary);
        background: #E8EFF7;
        box-shadow: 0 2px 12px rgba(23,54,93,.08);
    }

    .payment-option input:checked + .payment-content .payment-content__icon {
        background: var(--kura-primary);
        color: #fff;
    }

    .payment-option input:checked + .payment-content .payment-content__check {
        background: var(--kura-primary);
        border-color: var(--kura-primary);
    }

    .payment-option input:checked + .payment-content .payment-content__check svg {
        opacity: 1;
    }

    /* ============ PAYMENT INFO PANEL (target JS) ============ */
    .pay-info {
        padding: 14px 16px;
        border-radius: 10px;
        margin-bottom: 16px;
        font-size: 13px;
        line-height: 1.55;
        border: 1px solid transparent;
    }

    .pay-info h6 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 14px;
        margin: 0 0 6px;
        line-height: 1.3;
    }

    .pay-info p { margin: 0 0 6px; }
    .pay-info p:last-child { margin-bottom: 0; }

    .payment-info-cod {
        background: #FBF1DE;
        border-color: rgba(150,108,27,.22);
        color: #7E4E1B;
    }

    .payment-info-cod h6,
    .payment-info-cod h4 { color: #7E4E1B; }

    .payment-info-cod h4 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 700;
        font-size: 22px;
        letter-spacing: -.015em;
        margin: 6px 0 8px;
        font-feature-settings: "tnum";
    }

    .payment-info-digital {
        background: #E8EFF7;
        border-color: rgba(23,54,93,.15);
        color: #17365D;
    }

    .payment-info-digital h6 { color: #17365D; }

    /* ============ INFO SIMULASI ============ */
    .pay-simulate-note {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        background: #FAF8F3;
        border: 1px solid var(--kura-border);
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 12px;
        color: var(--kura-ink-muted);
        line-height: 1.5;
    }

    .pay-simulate-note svg {
        width: 14px;
        height: 14px;
        color: var(--kura-accent);
        flex-shrink: 0;
        margin-top: 2px;
    }

    /* ============ ACTIONS ============ */
    .pay-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 16px;
        border-top: 1px solid var(--kura-border);
    }

    .pay-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 22px;
        border-radius: 10px;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid transparent;
        transition: all .18s ease;
        white-space: nowrap;
    }

    .pay-btn svg { width: 15px; height: 15px; }

    .pay-btn--primary {
        background: var(--kura-accent);
        color: #fff;
        box-shadow: 0 4px 20px rgba(184,115,51,.32);
        flex: 1;
        min-width: 200px;
    }

    .pay-btn--primary:hover {
        background: #9E5F28;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 8px 28px rgba(184,115,51,.4);
    }

    .pay-btn--ghost {
        background: transparent;
        border-color: var(--kura-border);
        color: var(--kura-ink);
    }

    .pay-btn--ghost:hover {
        background: #F2EFE8;
        border-color: #C9C2B4;
        color: var(--kura-ink);
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 1024px) {
        .pay-page { padding: 32px 24px 56px; }
        .pay-summary { position: static; }
    }

    @media (max-width: 640px) {
        .pay-page { padding: 24px 16px 48px; }
        .pay-header__title { font-size: 26px; }
        .pay-steps { padding: 12px 14px; gap: 8px; }
        .pay-card__head { padding: 16px; }
        .pay-card__body { padding: 18px; }
        .pay-methods { padding: 18px; }
        .pay-summary__meta { padding: 4px 18px 10px; }
        .pay-progress { padding: 14px 18px 8px; }
        .pay-amount { margin: 16px 18px 18px; padding: 18px; }
        .pay-amount__value { font-size: 24px; }

        .pay-methods-grid { grid-template-columns: 1fr; }

        .pay-actions { flex-direction: column; }
        .pay-btn--primary { min-width: 0; }
        .pay-btn--ghost { width: 100%; }
    }
</style>

{{-- ============ WRAPPER ============ --}}
<div class="pay-bg">
<div class="pay-page">

    {{-- ============ ALERTS ============ --}}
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
        <p class="pay-header__eyebrow">Pembayaran</p>
        <h1 class="pay-header__title">Pembayaran Pesanan</h1>
        <p class="pay-header__sub">
            Pilih metode pembayaran untuk menyelesaikan pesanan Anda.
        </p>
    </div>

    {{-- ============ STEP INDICATOR ============ --}}
    <div class="pay-steps" aria-label="Langkah pemesanan">
        <span class="pay-step is-done">
            <span class="pay-step__dot">✓</span>
            <span>Pesanan Dibuat</span>
        </span>
        <span class="pay-step__connector" aria-hidden="true"></span>
        <span class="pay-step is-active">
            <span class="pay-step__dot">2</span>
            <span>Pembayaran</span>
        </span>
        <span class="pay-step__connector" aria-hidden="true"></span>
        <span class="pay-step">
            <span class="pay-step__dot">3</span>
            <span>Selesai</span>
        </span>
    </div>

    {{-- ============ MAIN GRID ============ --}}
    <div class="row g-4">

        {{-- ============ LEFT: SUMMARY ============ --}}
        <div class="col-lg-5">

            <div class="pay-card pay-summary">

                <div class="pay-card__head">
                    <span class="pay-card__head-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                            <path d="M9 8h6"/>
                            <path d="M9 12h6"/>
                        </svg>
                    </span>
                    <div class="pay-card__head-text">
                        <h2>Ringkasan Pesanan</h2>
                        <p>Detail pesanan dan status pembayaran.</p>
                    </div>
                </div>

                {{-- Order meta --}}
                <dl class="pay-summary__meta" style="margin:0">

                    <div class="pay-summary__row">
                        <dt>Nomor Pesanan</dt>
                        <dd><span class="pay-summary__code">#{{ $pesanan->id }}</span></dd>
                    </div>

                    <div class="pay-summary__row">
                        <dt>Nama Pembeli</dt>
                        <dd>{{ $pesanan->nama_pembeli }}</dd>
                    </div>

                    <div class="pay-summary__row">
                        <dt>Jenis Pembelian</dt>
                        <dd>
                            <span class="pay-summary__mode pay-summary__mode--{{ $isGrosir ? 'grosir' : 'eceran' }}">
                                {{ strtoupper($pesanan->jenis_pembelian) }}
                            </span>
                        </dd>
                    </div>

                    <div class="pay-summary__row">
                        <dt>Total Pesanan</dt>
                        <dd>Rp{{ number_format($totalHarga, 0, ',', '.') }}</dd>
                    </div>

                    <div class="pay-summary__row">
                        <dt>Sudah Dibayar</dt>
                        <dd style="color: #2F6B4F;">Rp{{ number_format($dibayar, 0, ',', '.') }}</dd>
                    </div>

                    <div class="pay-summary__row">
                        <dt>Sisa Tagihan</dt>
                        <dd style="color: #B4453A;">Rp{{ number_format($sisa, 0, ',', '.') }}</dd>
                    </div>

                </dl>

                {{-- Progress --}}
                <div class="pay-progress">
                    <div class="pay-progress__head">
                        <p class="pay-progress__label">Progres Pembayaran</p>
                        <span class="pay-progress__percent">{{ $persen }}%</span>
                    </div>
                    <div class="pay-progress__track">
                        <div class="pay-progress__bar" style="width: {{ $persen }}%;"></div>
                    </div>
                    <div class="pay-progress__note">
                        <span>Dibayar: <strong>Rp{{ number_format($dibayar, 0, ',', '.') }}</strong></span>
                        <span>Total: <strong>Rp{{ number_format($totalHarga, 0, ',', '.') }}</strong></span>
                    </div>
                </div>

                {{-- Nominal saat ini --}}
                <div class="pay-amount">
                    <p class="pay-amount__label">Nominal Pembayaran Saat Ini</p>
                    <p class="pay-amount__value">Rp{{ number_format($jumlahBayar, 0, ',', '.') }}</p>

                    @if($isDp)
                        <span class="pay-amount__note">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 16v-4"/>
                                <circle cx="12" cy="8" r="0.6" fill="currentColor"/>
                            </svg>
                            Pembayaran awal DP 50%
                        </span>
                    @else
                        <span class="pay-amount__note">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 16v-4"/>
                                <circle cx="12" cy="8" r="0.6" fill="currentColor"/>
                            </svg>
                            Pelunasan sisa tagihan
                        </span>
                    @endif
                </div>

            </div>

        </div>

        {{-- ============ RIGHT: PAYMENT METHODS ============ --}}
        <div class="col-lg-7">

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
                        <h2>Pilih Metode Pembayaran</h2>
                        <p>Pilih salah satu metode pembayaran berikut.</p>
                    </div>
                </div>

                <div class="pay-methods">

                    <form action="{{ route('pembeli.pembayaran.proses', $pesanan->id) }}"
                          method="POST">
                        @csrf

                        {{-- ============ E-WALLET ============ --}}
                        <div class="pay-group">
                            <div class="pay-group__head">
                                <span class="pay-group__icon pay-group__icon--ewallet" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="6" y="2.5" width="12" height="19" rx="2.5"/>
                                        <path d="M12 18h.01"/>
                                    </svg>
                                </span>
                                <h3 class="pay-group__title">E-Wallet</h3>
                            </div>

                            <div class="pay-methods-grid">
                                @foreach([
                                    'gopay'     => 'GoPay',
                                    'ovo'       => 'OVO',
                                    'dana'      => 'DANA',
                                    'shopeepay' => 'ShopeePay'
                                ] as $value => $label)
                                    <label class="payment-option">
                                        <input type="radio"
                                               name="metode_pembayaran"
                                               value="{{ $value }}"
                                               required>

                                        <span class="payment-content">
                                            <span class="payment-content__icon" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="6" y="2.5" width="12" height="19" rx="2.5"/>
                                                    <path d="M12 18h.01"/>
                                                </svg>
                                            </span>
                                            <span class="payment-content__label">{{ $label }}</span>
                                            <span class="payment-content__check" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M5 12l5 5L20 7"/>
                                                </svg>
                                            </span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- ============ BANK TRANSFER ============ --}}
                        <div class="pay-group">
                            <div class="pay-group__head">
                                <span class="pay-group__icon pay-group__icon--bank" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 21h18"/>
                                        <path d="M5 21V10l7-6 7 6v11"/>
                                        <path d="M9 21v-6h6v6"/>
                                    </svg>
                                </span>
                                <h3 class="pay-group__title">Transfer Bank</h3>
                            </div>

                            <div class="pay-methods-grid">
                                @foreach([
                                    'bca'     => 'BCA',
                                    'bri'     => 'BRI',
                                    'bni'     => 'BNI',
                                    'mandiri' => 'Mandiri'
                                ] as $value => $label)
                                    <label class="payment-option">
                                        <input type="radio"
                                               name="metode_pembayaran"
                                               value="{{ $value }}"
                                               required>

                                        <span class="payment-content">
                                            <span class="payment-content__icon" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3 21h18"/>
                                                    <path d="M5 21V10l7-6 7 6v11"/>
                                                    <path d="M9 21v-6h6v6"/>
                                                </svg>
                                            </span>
                                            <span class="payment-content__label">{{ $label }}</span>
                                            <span class="payment-content__check" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M5 12l5 5L20 7"/>
                                                </svg>
                                            </span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- ============ DIGITAL ============ --}}
                        <div class="pay-group">
                            <div class="pay-group__head">
                                <span class="pay-group__icon pay-group__icon--digital" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                                        <path d="M14 14h3v3"/>
                                        <path d="M14 21h7v-7"/>
                                    </svg>
                                </span>
                                <h3 class="pay-group__title">Pembayaran Digital</h3>
                            </div>

                            <div class="pay-methods-grid">
                                <label class="payment-option">
                                    <input type="radio"
                                           name="metode_pembayaran"
                                           value="qris"
                                           required>

                                    <span class="payment-content">
                                        <span class="payment-content__icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="3" width="7" height="7" rx="1"/>
                                                <rect x="14" y="3" width="7" height="7" rx="1"/>
                                                <rect x="3" y="14" width="7" height="7" rx="1"/>
                                                <path d="M14 14h3v3"/>
                                                <path d="M14 21h7v-7"/>
                                            </svg>
                                        </span>
                                        <span class="payment-content__label">QRIS Simulasi</span>
                                        <span class="payment-content__check" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M5 12l5 5L20 7"/>
                                            </svg>
                                        </span>
                                    </span>
                                </label>

                                <label class="payment-option">
                                    <input type="radio"
                                           name="metode_pembayaran"
                                           value="cod"
                                           required>

                                    <span class="payment-content">
                                        <span class="payment-content__icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 9l1-5h16l1 5"/>
                                                <path d="M4 9v11a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1V9"/>
                                                <path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/>
                                            </svg>
                                        </span>
                                        <span class="payment-content__label">Bayar di Toko</span>
                                        <span class="payment-content__check" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M5 12l5 5L20 7"/>
                                            </svg>
                                        </span>
                                    </span>
                                </label>
                            </div>
                        </div>

                        {{-- ============ INFO PANEL (diisi JS) ============ --}}
                        <div id="payment-info" class="pay-info d-none">
                            <h6 id="payment-title"></h6>
                            <div id="payment-description"></div>
                        </div>

                        {{-- ============ INFO SIMULASI ============ --}}
                        <div class="pay-simulate-note">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 16v-4"/>
                                <circle cx="12" cy="8" r="0.6" fill="currentColor"/>
                            </svg>
                            <div>
                                Ini adalah sistem pembayaran <strong>simulasi</strong> untuk keperluan demonstrasi. Tidak ada transaksi uang sungguhan.
                            </div>
                        </div>

                        {{-- ============ ACTIONS ============ --}}
                        <div class="pay-actions">

                            <a href="{{ route('pembeli.riwayat') }}" class="pay-btn pay-btn--ghost">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M19 12H5"/>
                                    <path d="M12 19l-7-7 7-7"/>
                                </svg>
                                Kembali
                            </a>

                            <button type="submit"
                                    id="payment-submit"
                                    class="pay-btn pay-btn--primary">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M8.5 12.5l2.5 2.5 4.5-5"/>
                                </svg>
                                Konfirmasi Pembayaran
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>
</div>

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
