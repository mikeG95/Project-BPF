@extends('layouts.pembeli')

@section('title', 'Keranjang Belanja')

@section('content')

@php
    $totalItem = $cart->sum('jumlah');
    $isGrosir  = session('jenis_pembelian') === 'grosir';
@endphp

<style>
    /* ============ PAGE WRAPPER ============ */
    .cart-bg {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        background:
            radial-gradient(ellipse 900px 500px at 92% 0%, rgba(184,115,51,.08) 0%, transparent 55%),
            radial-gradient(ellipse 700px 400px at 0% 100%, rgba(23,54,93,.06) 0%, transparent 55%),
            linear-gradient(180deg, #FAF8F3 0%, #F2EDE4 100%);
    }

    .cart-bg::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(28,43,51,.04) 1px, transparent 1px);
        background-size: 24px 24px;
        pointer-events: none;
        z-index: 0;
    }

    .cart-page {
        position: relative;
        z-index: 2;
        max-width: 1240px;
        margin: 0 auto;
        padding: 44px 40px 72px;
    }

    /* ============ PAGE HEADER ============ */
    .cart-header { margin-bottom: 24px; }

    .cart-header__eyebrow {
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

    .cart-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 22px;
        height: 1px;
        background: var(--kura-accent);
    }

    .cart-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 34px;
        letter-spacing: -.025em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.15;
    }

    .cart-header__sub {
        font-size: 14px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.55;
        max-width: 620px;
    }

    /* ============ STEP INDICATOR ============ */
    .cart-steps {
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

    .cart-step {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 600;
        color: var(--kura-ink-muted);
        white-space: nowrap;
    }

    .cart-step__dot {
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

    .cart-step.is-active .cart-step__dot {
        background: var(--kura-accent);
        color: #fff;
    }

    .cart-step.is-active { color: var(--kura-ink); }

    .cart-step__label {
        display: inline-flex;
        align-items: baseline;
        gap: 4px;
    }

    .cart-step__label small {
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        display: none;
    }

    .cart-step.is-active .cart-step__label small {
        color: var(--kura-accent);
        display: inline;
    }

    .cart-step__connector {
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
    .cart-card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(28,43,51,.03);
    }

    .cart-card__head {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 22px;
        border-bottom: 1px solid var(--kura-border);
    }

    .cart-card__head-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .cart-card__head-icon svg { width: 16px; height: 16px; }

    .cart-card__head-text h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .cart-card__head-text p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .cart-card__count {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        background: #F3EFE7;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        color: var(--kura-ink-muted);
        font-feature-settings: "tnum";
        white-space: nowrap;
        margin-left: auto;
    }

    .cart-card__count svg {
        width: 12px;
        height: 12px;
        opacity: .7;
    }

    /* ============ CART ITEM ============ */
    .cart-items {
        display: flex;
        flex-direction: column;
    }

    .cart-item {
        display: grid;
        grid-template-columns: 88px minmax(0, 1fr) auto auto;
        gap: 18px;
        align-items: center;
        padding: 20px 22px;
        border-bottom: 1px solid #EFEBE3;
        transition: background .15s ease;
    }

    .cart-item:last-child { border-bottom: none; }
    .cart-item:hover { background: #FAF8F3; }

    /* ---- Thumbnail ---- */
    .cart-item__media {
        width: 88px;
        height: 88px;
        border-radius: 10px;
        overflow: hidden;
        background: linear-gradient(135deg, #E8EFF7 0%, #D4E0F0 100%);
        display: grid;
        place-items: center;
        color: #17365D;
        flex-shrink: 0;
        position: relative;
    }

    .cart-item__media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .cart-item__media-icon {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        padding: 8px;
    }

    .cart-item__media-icon svg {
        width: 26px;
        height: 26px;
        opacity: .55;
    }

    .cart-item__media-icon span {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 9px;
        letter-spacing: .06em;
        text-transform: uppercase;
        opacity: .65;
        text-align: center;
        line-height: 1.2;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    /* ---- Info ---- */
    .cart-item__info { min-width: 0; }

    .cart-item__cat {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        background: #FAF8F3;
        border: 1px solid var(--kura-border);
        border-radius: 999px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin-bottom: 6px;
        white-space: nowrap;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cart-item__name {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 15px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 4px;
        line-height: 1.35;
    }

    .cart-item__price {
        font-size: 12.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        font-feature-settings: "tnum";
    }

    .cart-item__price strong {
        color: var(--kura-ink);
        font-weight: 600;
    }

    /* ---- Quantity ---- */
    .cart-item__qty {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 156px;
    }

    .cart-item__qty-label {
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
    }

    .cart-item__qty-form {
        display: flex;
        gap: 6px;
        align-items: stretch;
    }

    .cart-item__qty-input {
        width: 66px;
        flex-shrink: 0;
        padding: 8px 8px;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 8px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        color: var(--kura-ink);
        text-align: center;
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
        font-feature-settings: "tnum";
    }

    .cart-item__qty-input:focus {
        border-color: var(--kura-primary);
        box-shadow: 0 0 0 3px rgba(23,54,93,.08);
    }

    .cart-item__qty-input::-webkit-inner-spin-button,
    .cart-item__qty-input::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .cart-item__qty-input[type="number"] { -moz-appearance: textfield; }

    .cart-item__qty-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 8px 14px;
        background: transparent;
        color: var(--kura-ink);
        border: 1px solid var(--kura-border);
        border-radius: 8px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all .15s ease;
        white-space: nowrap;
    }

    .cart-item__qty-btn svg { width: 12px; height: 12px; }

    .cart-item__qty-btn:hover {
        background: var(--kura-primary);
        border-color: var(--kura-primary);
        color: #fff;
    }

    .cart-item__stock {
        font-size: 10.5px;
        color: #A8B0B8;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-feature-settings: "tnum";
    }

    .cart-item__stock::before {
        content: "";
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: var(--kura-accent);
        flex-shrink: 0;
    }

    /* ---- Subtotal & Remove ---- */
    .cart-item__end {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 8px;
        min-width: 130px;
    }

    .cart-item__subtotal {
        display: inline-flex;
        align-items: baseline;
        gap: 3px;
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 700;
        font-size: 17px;
        letter-spacing: -.015em;
        color: var(--kura-ink);
        font-feature-settings: "tnum";
        line-height: 1.15;
        white-space: nowrap;
    }

    .cart-item__subtotal-currency {
        font-size: 10.5px;
        font-weight: 600;
        color: var(--kura-ink-muted);
        letter-spacing: .04em;
    }

    .cart-item__remove {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        padding: 0;
        background: transparent;
        color: var(--kura-ink-muted);
        border: 1px solid var(--kura-border);
        border-radius: 8px;
        cursor: pointer;
        transition: all .15s ease;
        flex-shrink: 0;
    }

    .cart-item__remove svg { width: 14px; height: 14px; }

    .cart-item__remove:hover {
        background: #FBEDEB;
        border-color: rgba(180,69,58,.35);
        color: #B4453A;
    }

    /* ============ SUMMARY ============ */
    .cart-summary {
        position: sticky;
        top: 88px;
    }

    .cart-summary__body { padding: 22px; }

    .cart-summary__row {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 12px;
        font-size: 13px;
        color: var(--kura-ink-muted);
        padding: 10px 0;
    }

    .cart-summary__row dt {
        margin: 0;
        font-weight: 500;
    }

    .cart-summary__row dd {
        margin: 0;
        color: var(--kura-ink);
        font-weight: 600;
        font-feature-settings: "tnum";
    }

    .cart-summary__divider {
        height: 1px;
        background: var(--kura-border);
        margin: 8px 0;
    }

    .cart-summary__total {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 12px;
        padding: 14px 0 18px;
    }

    .cart-summary__total dt {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0;
    }

    .cart-summary__total dd {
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

    .cart-summary__mode-hint {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        background: #FAF8F3;
        border: 1px solid var(--kura-border);
        border-radius: 10px;
        margin-bottom: 16px;
        font-size: 12px;
        color: var(--kura-ink-muted);
        line-height: 1.45;
    }

    .cart-summary__mode-hint svg {
        width: 14px;
        height: 14px;
        color: var(--kura-accent);
        flex-shrink: 0;
        margin-top: 2px;
    }

    .cart-summary__mode-hint strong {
        color: var(--kura-ink);
        font-weight: 600;
    }

    .cart-summary__actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .cart-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 20px;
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

    .cart-btn svg { width: 15px; height: 15px; }

    .cart-btn--primary {
        background: var(--kura-accent);
        color: #fff;
        box-shadow: var(--kura-shadow-sm);
    }

    .cart-btn--primary:hover {
        background: #9E5F28;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: var(--kura-shadow);
    }

    .cart-btn--ghost {
        background: transparent;
        border-color: var(--kura-border);
        color: var(--kura-ink);
    }

    .cart-btn--ghost:hover {
        background: #F2EFE8;
        border-color: #C9C2B4;
        color: var(--kura-ink);
    }

    /* ============ EMPTY ============ */
    .cart-empty {
        padding: 80px 32px;
        text-align: center;
        background: var(--kura-surface);
        border: 1px dashed var(--kura-border);
        border-radius: 18px;
        box-shadow: 0 1px 2px rgba(28,43,51,.03);
    }

    .cart-empty__art {
        display: inline-block;
        margin-bottom: 22px;
        color: #CFC8B9;
    }

    .cart-empty__art svg { width: 88px; height: 88px; }

    .cart-empty h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 22px;
        color: var(--kura-ink);
        margin: 0 0 8px;
    }

    .cart-empty p {
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0 0 24px;
        line-height: 1.55;
        max-width: 380px;
        margin-left: auto;
        margin-right: auto;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 1024px) {
        .cart-page { padding: 32px 24px 56px; }
        .cart-summary { position: static; }
    }

    @media (max-width: 900px) {
        .cart-item {
            grid-template-columns: 72px minmax(0, 1fr);
            gap: 14px;
            padding: 16px 18px;
        }

        .cart-item__media { width: 72px; height: 72px; }

        .cart-item__qty,
        .cart-item__end {
            grid-column: 2;
        }

        .cart-item__qty {
            flex-direction: row;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .cart-item__qty-label { display: none; }

        .cart-item__end {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            min-width: 0;
        }
    }

    @media (max-width: 560px) {
        .cart-page { padding: 24px 16px 48px; }
        .cart-header__title { font-size: 26px; }
        .cart-steps { padding: 12px 14px; gap: 8px; }

        .cart-item {
            padding: 14px 16px;
            gap: 12px;
        }

        .cart-item__name { font-size: 14px; }
        .cart-item__subtotal { font-size: 15px; }
        .cart-summary__total dd { font-size: 19px; }

        .cart-empty { padding: 56px 20px; }
        .cart-empty h3 { font-size: 19px; }
    }
</style>

{{-- ============ WRAPPER ============ --}}
<div class="cart-bg">
<div class="cart-page">

    {{-- ============ PAGE HEADER ============ --}}
    <div class="cart-header">
        <p class="cart-header__eyebrow">Pesanan</p>
        <h1 class="cart-header__title">Keranjang Belanja</h1>
        <p class="cart-header__sub">
            Periksa kembali produk yang ingin Anda beli sebelum melanjutkan ke checkout.
        </p>
    </div>

    {{-- ============ STEP INDICATOR ============ --}}
    <div class="cart-steps" aria-label="Langkah pemesanan">
        <span class="cart-step is-active">
            <span class="cart-step__dot">1</span>
            <span class="cart-step__label">Keranjang</span>
        </span>
        <span class="cart-step__connector" aria-hidden="true"></span>
        <span class="cart-step">
            <span class="cart-step__dot">2</span>
            <span class="cart-step__label">Checkout</span>
        </span>
        <span class="cart-step__connector" aria-hidden="true"></span>
        <span class="cart-step">
            <span class="cart-step__dot">3</span>
            <span class="cart-step__label">Selesai</span>
        </span>
    </div>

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

    {{-- ============ EMPTY STATE ============ --}}
    @if($cart->isEmpty())

        <div class="cart-empty">
            <div class="cart-empty__art" aria-hidden="true">
                <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M8 12h6l6 32h28l6-24H20"/>
                    <circle cx="26" cy="52" r="3.5"/>
                    <circle cx="46" cy="52" r="3.5"/>
                    <path d="M28 22h16"/>
                    <path d="M28 30h16"/>
                </svg>
            </div>
            <h3>Keranjang Anda masih kosong</h3>
            <p>Yuk, mulai jelajahi katalog dan temukan material yang Anda butuhkan.</p>
            <a href="{{ route('pembeli.produk') }}" class="cart-btn cart-btn--primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 3h2l2.5 12.5a2 2 0 0 0 2 1.5h7a2 2 0 0 0 2-1.6L20 8H6"/>
                    <circle cx="9" cy="20" r="1.5"/>
                    <circle cx="17" cy="20" r="1.5"/>
                </svg>
                Mulai Belanja
            </a>
        </div>

    @else

        <div class="row g-4">

            {{-- ============ CART ITEMS ============ --}}
            <div class="col-lg-8">
                <div class="cart-card">

                    <div class="cart-card__head">
                        <span class="cart-card__head-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 3h2l2.5 12.5a2 2 0 0 0 2 1.5h7a2 2 0 0 0 2-1.6L20 8H6"/>
                                <circle cx="9" cy="20" r="1.5"/>
                                <circle cx="17" cy="20" r="1.5"/>
                            </svg>
                        </span>
                        <div class="cart-card__head-text">
                            <h2>Daftar Produk</h2>
                            <p>Periksa jumlah dan subtotal setiap produk.</p>
                        </div>
                        <span class="cart-card__count">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                                <path d="M3 7v10l9 4 9-4V7"/>
                            </svg>
                            {{ $cart->count() }} produk
                        </span>
                    </div>

                    <div class="cart-items">

                        @foreach($cart as $item)

                            @if($item->produk)

                                @php
                                    /* Thumbnail */
                                    $foto = $item->produk->foto_produk ?? ($item->produk->gambar ?? null);
                                    $imgUrl = null;
                                    if (!empty($foto)) {
                                        if (str_starts_with((string) $foto, 'photo-')) {
                                            $imgUrl = 'https://images.unsplash.com/' . $foto . '?w=200&q=80';
                                        } else {
                                            $imgUrl = asset('storage/' . $foto);
                                        }
                                    }

                                    $namaKategori = $item->produk->kategori?->nama_kategori ?? 'Tanpa kategori';
                                    $subtotal     = $item->produk->harga * $item->jumlah;
                                @endphp

                                <div class="cart-item">

                                    {{-- Thumbnail --}}
                                    <div class="cart-item__media" aria-hidden="true">
                                        @if($imgUrl)
                                            <img src="{{ $imgUrl }}" alt="{{ $item->produk->nama_produk }}">
                                        @else
                                            <div class="cart-item__media-icon">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                                                    <path d="M3 7v10l9 4 9-4V7"/>
                                                    <path d="M12 11v10"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Info --}}
                                    <div class="cart-item__info">
                                        <span class="cart-item__cat">{{ $namaKategori }}</span>
                                        <h3 class="cart-item__name">{{ $item->produk->nama_produk }}</h3>
                                        <p class="cart-item__price">
                                            Harga satuan: <strong>Rp{{ number_format($item->produk->harga, 0, ',', '.') }}</strong>
                                        </p>
                                    </div>

                                    {{-- Quantity --}}
                                    <div class="cart-item__qty">
                                        <span class="cart-item__qty-label">Jumlah</span>

                                        <form action="{{ route('pembeli.keranjang.update', $item->produk_id) }}"
                                              method="POST"
                                              class="cart-item__qty-form">
                                            @csrf
                                            @method('PUT')

                                            <input type="number"
                                                   name="jumlah"
                                                   value="{{ $item->jumlah }}"
                                                   min="1"
                                                   max="{{ $item->produk->stok }}"
                                                   class="cart-item__qty-input"
                                                   required>

                                            <button type="submit" class="cart-item__qty-btn">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M20 12a8 8 0 1 1-2.3-5.7"/>
                                                    <path d="M20 4v5h-5"/>
                                                </svg>
                                                Update
                                            </button>
                                        </form>

                                        <span class="cart-item__stock">Stok tersedia: {{ $item->produk->stok }}</span>
                                    </div>

                                    {{-- Subtotal & Remove --}}
                                    <div class="cart-item__end">
                                        <span class="cart-item__subtotal">
                                            <span class="cart-item__subtotal-currency">Rp</span>
                                            {{ number_format($subtotal, 0, ',', '.') }}
                                        </span>

                                        <form action="{{ route('pembeli.keranjang.remove', $item->produk_id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="cart-item__remove"
                                                    title="Hapus produk dari keranjang"
                                                    aria-label="Hapus produk">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3 6h18"/>
                                                    <path d="M8 6V4h8v2"/>
                                                    <path d="M19 6l-1 14H6L5 6"/>
                                                    <path d="M10 11v5"/>
                                                    <path d="M14 11v5"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>

                                </div>

                            @endif

                        @endforeach

                    </div>
                </div>
            </div>

            {{-- ============ SUMMARY ============ --}}
            <div class="col-lg-4">
                <div class="cart-card cart-summary">

                    <div class="cart-card__head">
                        <span class="cart-card__head-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                                <path d="M9 8h6"/>
                                <path d="M9 12h6"/>
                            </svg>
                        </span>
                        <div class="cart-card__head-text">
                            <h2>Ringkasan Belanja</h2>
                            <p>Detail total pembayaran Anda.</p>
                        </div>
                    </div>

                    <div class="cart-summary__body">

                        <dl style="margin:0">
                            <div class="cart-summary__row">
                                <dt>Total Produk</dt>
                                <dd>{{ $cart->count() }} produk</dd>
                            </div>
                            <div class="cart-summary__row">
                                <dt>Total Item</dt>
                                <dd>{{ $cart->sum('jumlah') }} unit</dd>
                            </div>
                            <div class="cart-summary__divider"></div>
                            <div class="cart-summary__total">
                                <dt>Total Harga</dt>
                                <dd>Rp{{ number_format($total, 0, ',', '.') }}</dd>
                            </div>
                        </dl>

                        <div class="cart-summary__mode-hint">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 16v-4"/>
                                <circle cx="12" cy="8" r="0.6" fill="currentColor"/>
                            </svg>
                            <div>
                                Mode <strong>{{ $isGrosir ? 'Grosir' : 'Eceran' }}</strong> aktif.
                                @if($isGrosir)
                                    Pembayaran DP 50% berlaku pada mode grosir.
                                @else
                                    Pembayaran penuh 100% berlaku pada mode eceran.
                                @endif
                            </div>
                        </div>

                        <div class="cart-summary__actions">
                            <a href="{{ route('pembeli.checkout') }}" class="cart-btn cart-btn--primary">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14"/>
                                    <path d="M13 6l6 6-6 6"/>
                                </svg>
                                Lanjut Checkout
                            </a>

                            <a href="{{ route('pembeli.produk') }}" class="cart-btn cart-btn--ghost">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M19 12H5"/>
                                    <path d="M12 19l-7-7 7-7"/>
                                </svg>
                                Lanjut Belanja
                            </a>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    @endif

</div>
</div>

@endsection
