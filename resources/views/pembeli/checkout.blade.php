@extends('layouts.pembeli')

@section('title', 'Checkout Pesanan')

@section('content')

@php
    $mode         = $jenisPembelian ?? session('jenis_pembelian');
    $isGrosir     = $mode === 'grosir';
    $totalItem    = $cart->sum('jumlah');
    $totalProduk  = $cart->count();
    $user         = Auth::user();
    $userInitial  = mb_substr($user->name ?? '?', 0, 1);
@endphp

<style>
    /* ============ PAGE WRAPPER ============ */
    .checkout-bg {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        background:
            radial-gradient(ellipse 900px 500px at 92% 0%, rgba(184,115,51,.08) 0%, transparent 55%),
            radial-gradient(ellipse 700px 400px at 0% 100%, rgba(23,54,93,.06) 0%, transparent 55%),
            linear-gradient(180deg, #FAF8F3 0%, #F2EDE4 100%);
    }

    .checkout-bg::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(28,43,51,.04) 1px, transparent 1px);
        background-size: 24px 24px;
        pointer-events: none;
        z-index: 0;
    }

    .checkout-page {
        position: relative;
        z-index: 2;
        max-width: 1240px;
        margin: 0 auto;
        padding: 44px 40px 72px;
    }

    /* ============ PAGE HEADER ============ */
    .checkout-header { margin-bottom: 24px; }

    .checkout-header__eyebrow {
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

    .checkout-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 22px;
        height: 1px;
        background: var(--kura-accent);
    }

    .checkout-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 34px;
        letter-spacing: -.025em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.15;
    }

    .checkout-header__sub {
        font-size: 14px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.55;
        max-width: 620px;
    }

    /* ============ STEP INDICATOR ============ */
    .checkout-steps {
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

    .checkout-step {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 600;
        color: var(--kura-ink-muted);
        white-space: nowrap;
    }

    .checkout-step__dot {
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

    .checkout-step.is-done .checkout-step__dot {
        background: #E7F2EC;
        color: #2F6B4F;
    }

    .checkout-step.is-active .checkout-step__dot {
        background: var(--kura-accent);
        color: #fff;
    }

    .checkout-step.is-active { color: var(--kura-ink); }

    .checkout-step__connector {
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

    .kura-alert__body ul {
        margin: 8px 0 0;
        padding-left: 18px;
        line-height: 1.55;
    }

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
    .checkout-card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(28,43,51,.03);
    }

    .checkout-card__head {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 22px;
        border-bottom: 1px solid var(--kura-border);
    }

    .checkout-card__head-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .checkout-card__head-icon svg { width: 16px; height: 16px; }

    .checkout-card__head-text h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .checkout-card__head-text p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .checkout-card__body { padding: 22px; }

    /* ============ BUYER INFO ============ */
    .buyer-info {
        display: flex;
        flex-direction: column;
        gap: 0;
    }

    .buyer-info__row {
        display: flex;
        gap: 14px;
        align-items: flex-start;
        padding: 14px 0;
        border-bottom: 1px dashed #EFEBE3;
    }

    .buyer-info__row:first-child { padding-top: 0; }
    .buyer-info__row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .buyer-info__icon {
        flex-shrink: 0;
        width: 36px;
        height: 36px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: #F3EFE7;
        color: var(--kura-ink-muted);
    }

    .buyer-info__icon svg { width: 16px; height: 16px; }

    .buyer-info__icon--avatar {
        background: linear-gradient(135deg, #E8EFF7 0%, #D4E0F0 100%);
        color: #17365D;
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 15px;
        text-transform: uppercase;
        letter-spacing: -.02em;
    }

    .buyer-info__content {
        flex: 1;
        min-width: 0;
    }

    .buyer-info__label {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 4px;
    }

    .buyer-info__value {
        font-size: 14px;
        font-weight: 600;
        color: var(--kura-ink);
        margin: 0;
        line-height: 1.45;
        word-break: break-word;
    }

    .buyer-info__value--muted {
        color: #A8B0B8;
        font-weight: 500;
        font-style: italic;
    }

    .buyer-info__hint {
        font-size: 11.5px;
        color: var(--kura-ink-muted);
        margin: 4px 0 0;
        line-height: 1.5;
    }

    /* ---- Mode pill ---- */
    .mode-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .mode-pill::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    .mode-pill--grosir {
        background: var(--kura-accent-soft);
        color: #7E4E1B;
    }

    .mode-pill--eceran {
        background: #E8EFF7;
        color: #17365D;
    }

    /* ============ ACTIONS ============ */
    .checkout-actions {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-top: 20px;
    }

    .checkout-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 14px 22px;
        border-radius: 11px;
        font-family: inherit;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid transparent;
        transition: all .2s cubic-bezier(.2,.8,.2,1);
        white-space: nowrap;
        letter-spacing: .01em;
    }

    .checkout-btn svg { width: 16px; height: 16px; }

    .checkout-btn--primary {
        background: var(--kura-accent);
        color: #fff;
        box-shadow: 0 4px 20px rgba(184,115,51,.32);
    }

    .checkout-btn--primary:hover {
        background: #9E5F28;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 8px 28px rgba(184,115,51,.4);
    }

    .checkout-btn--primary:active { transform: translateY(0); }

    .checkout-btn--ghost {
        background: transparent;
        border-color: var(--kura-border);
        color: var(--kura-ink);
    }

    .checkout-btn--ghost:hover {
        background: #F2EFE8;
        border-color: #C9C2B4;
        color: var(--kura-ink);
    }

    /* ============ ORDER SUMMARY ============ */
    .checkout-summary {
        position: sticky;
        top: 88px;
    }

    .checkout-summary__items {
        display: flex;
        flex-direction: column;
        padding: 6px 22px;
        max-height: 400px;
        overflow-y: auto;
    }

    .checkout-summary__items::-webkit-scrollbar { width: 4px; }
    .checkout-summary__items::-webkit-scrollbar-thumb {
        background: var(--kura-border);
        border-radius: 2px;
    }

    .checkout-summary__item {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 0;
        border-bottom: 1px dashed #EFEBE3;
    }

    .checkout-summary__item:last-child {
        border-bottom: none;
    }

    .checkout-summary__item-info {
        flex: 1;
        min-width: 0;
    }

    .checkout-summary__item-name {
        font-size: 13px;
        font-weight: 600;
        color: var(--kura-ink);
        margin: 0 0 3px;
        line-height: 1.35;
        word-break: break-word;
    }

    .checkout-summary__item-meta {
        font-size: 11.5px;
        color: var(--kura-ink-muted);
        margin: 0 0 3px;
        line-height: 1.4;
        font-feature-settings: "tnum";
    }

    .checkout-summary__item-cat {
        display: inline-block;
        padding: 2px 8px;
        background: #FAF8F3;
        border: 1px solid var(--kura-border);
        border-radius: 999px;
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin-top: 3px;
    }

    .checkout-summary__item-subtotal {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--kura-ink);
        font-feature-settings: "tnum";
        white-space: nowrap;
        padding-top: 2px;
    }

    /* ---- Footer summary ---- */
    .checkout-summary__foot {
        padding: 18px 22px;
        border-top: 1px solid var(--kura-border);
        background: #FAF8F3;
    }

    .checkout-summary__row {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 12px;
        font-size: 12.5px;
        color: var(--kura-ink-muted);
        padding: 4px 0;
    }

    .checkout-summary__row dt {
        margin: 0;
        font-weight: 500;
    }

    .checkout-summary__row dd {
        margin: 0;
        color: var(--kura-ink);
        font-weight: 600;
        font-feature-settings: "tnum";
    }

    .checkout-summary__divider {
        height: 1px;
        background: var(--kura-border);
        margin: 10px 0;
    }

    .checkout-summary__total {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 12px;
        padding-top: 4px;
    }

    .checkout-summary__total dt {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0;
    }

    .checkout-summary__total dd {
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

    /* ---- Grosir notice ---- */
    .checkout-notice {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        background: var(--kura-accent-soft);
        border: 1px solid rgba(184,115,51,.22);
        border-radius: 10px;
        margin: 16px 22px 22px;
        font-size: 12px;
        color: #7E4E1B;
        line-height: 1.5;
    }

    .checkout-notice svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .checkout-notice strong {
        font-weight: 700;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 1024px) {
        .checkout-page { padding: 32px 24px 56px; }
        .checkout-summary { position: static; }
    }

    @media (max-width: 640px) {
        .checkout-page { padding: 24px 16px 48px; }
        .checkout-header__title { font-size: 26px; }
        .checkout-steps { padding: 12px 14px; gap: 8px; }

        .checkout-card__head { padding: 16px; }
        .checkout-card__body { padding: 18px; }

        .checkout-summary__items { padding: 6px 18px; }
        .checkout-summary__foot { padding: 16px 18px; }
        .checkout-notice { margin: 14px 18px 18px; }

        .checkout-summary__total dd { font-size: 19px; }
        .checkout-btn { padding: 13px 18px; }
    }
</style>

{{-- ============ WRAPPER ============ --}}
<div class="checkout-bg">
<div class="checkout-page">

    {{-- ============ PAGE HEADER ============ --}}
    <div class="checkout-header">
        <p class="checkout-header__eyebrow">Pesanan</p>
        <h1 class="checkout-header__title">Checkout Pesanan</h1>
        <p class="checkout-header__sub">
            Periksa kembali pesanan Anda sebelum melanjutkan ke pembuatan pesanan.
        </p>
    </div>

    {{-- ============ STEP INDICATOR ============ --}}
    <div class="checkout-steps" aria-label="Langkah pemesanan">
        <span class="checkout-step is-done">
            <span class="checkout-step__dot">✓</span>
            <span>Keranjang</span>
        </span>
        <span class="checkout-step__connector" aria-hidden="true"></span>
        <span class="checkout-step is-active">
            <span class="checkout-step__dot">2</span>
            <span>Checkout</span>
        </span>
        <span class="checkout-step__connector" aria-hidden="true"></span>
        <span class="checkout-step">
            <span class="checkout-step__dot">3</span>
            <span>Selesai</span>
        </span>
    </div>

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
            <div class="kura-alert__body">
                <strong>Periksa kembali data yang Anda masukkan.</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="kura-alert__close" aria-label="Tutup" onclick="this.closest('.kura-alert').remove()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6L6 18"/>
                    <path d="M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif

    {{-- ============ MAIN GRID ============ --}}
    <div class="row g-4">

        {{-- ============ LEFT: INFO + ACTIONS ============ --}}
        <div class="col-lg-7">

            <div class="checkout-card">

                <div class="checkout-card__head">
                    <span class="checkout-card__head-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 20c0-4 4-7 8-7s8 3 8 7"/>
                        </svg>
                    </span>
                    <div class="checkout-card__head-text">
                        <h2>Informasi Pembeli</h2>
                        <p>Data yang akan digunakan untuk pesanan ini.</p>
                    </div>
                </div>

                <div class="checkout-card__body">

                    <div class="buyer-info">

                        {{-- Nama --}}
                        <div class="buyer-info__row">
                            <span class="buyer-info__icon buyer-info__icon--avatar" aria-hidden="true">
                                {{ $userInitial }}
                            </span>
                            <div class="buyer-info__content">
                                <p class="buyer-info__label">Nama Pembeli</p>
                                <p class="buyer-info__value">{{ $user->name }}</p>
                            </div>
                        </div>

                        {{-- No HP --}}
                        <div class="buyer-info__row">
                            <span class="buyer-info__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2z"/>
                                </svg>
                            </span>
                            <div class="buyer-info__content">
                                <p class="buyer-info__label">Nomor Telepon</p>
                                <p class="buyer-info__value {{ !$user->nomor_telepon ? 'buyer-info__value--muted' : '' }}">
                                    {{ $user->nomor_telepon ?? 'Belum diisi di profil' }}
                                </p>
                            </div>
                        </div>

                        {{-- Jenis Pembelian --}}
                        <div class="buyer-info__row">
                            <span class="buyer-info__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                                    <path d="M3 7v10l9 4 9-4V7"/>
                                    <path d="M12 11v10"/>
                                </svg>
                            </span>
                            <div class="buyer-info__content">
                                <p class="buyer-info__label">Jenis Pembelian</p>
                                <p class="buyer-info__value">
                                    @if($isGrosir)
                                        <span class="mode-pill mode-pill--grosir">Grosir</span>
                                    @else
                                        <span class="mode-pill mode-pill--eceran">Eceran</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        {{-- Metode Pengambilan --}}
                        <div class="buyer-info__row">
                            <span class="buyer-info__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 9l1-5h16l1 5"/>
                                    <path d="M4 9v11a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1V9"/>
                                    <path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/>
                                </svg>
                            </span>
                            <div class="buyer-info__content">
                                <p class="buyer-info__label">Metode Pengambilan</p>
                                <p class="buyer-info__value">Ambil Langsung di Toko</p>
                                <p class="buyer-info__hint">
                                    Pesanan dapat diambil langsung di toko setelah diproses.
                                </p>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            {{-- ============ ACTIONS ============ --}}
            <div class="checkout-actions">

                <form action="{{ route('pembeli.checkout.store') }}" method="POST">
                    @csrf
                    <button type="submit" class="checkout-btn checkout-btn--primary" style="width:100%">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"/>
                            <path d="M13 6l6 6-6 6"/>
                        </svg>
                        Buat Pesanan
                    </button>
                </form>

                <a href="{{ route('pembeli.keranjang') }}" class="checkout-btn checkout-btn--ghost">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 12H5"/>
                        <path d="M12 19l-7-7 7-7"/>
                    </svg>
                    Kembali ke Keranjang
                </a>

            </div>

        </div>

        {{-- ============ RIGHT: ORDER SUMMARY ============ --}}
        <div class="col-lg-5">

            <div class="checkout-card checkout-summary">

                <div class="checkout-card__head">
                    <span class="checkout-card__head-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                            <path d="M9 8h6"/>
                            <path d="M9 12h6"/>
                        </svg>
                    </span>
                    <div class="checkout-card__head-text">
                        <h2>Ringkasan Belanja</h2>
                        <p>{{ $totalProduk }} produk · {{ $totalItem }} unit</p>
                    </div>
                </div>

                <div class="checkout-summary__items">

                    @foreach($cart as $item)
                        @if($item->produk)

                            <div class="checkout-summary__item">
                                <div class="checkout-summary__item-info">
                                    <p class="checkout-summary__item-name">
                                        {{ $item->produk->nama_produk }}
                                    </p>
                                    <p class="checkout-summary__item-meta">
                                        {{ $item->jumlah }} × Rp{{ number_format($item->produk->harga, 0, ',', '.') }}
                                    </p>
                                    <span class="checkout-summary__item-cat">
                                        {{ $item->produk->kategori?->nama_kategori ?? 'Belum ada kategori' }}
                                    </span>
                                </div>
                                <span class="checkout-summary__item-subtotal">
                                    Rp{{ number_format($item->produk->harga * $item->jumlah, 0, ',', '.') }}
                                </span>
                            </div>

                        @endif
                    @endforeach

                </div>

                <div class="checkout-summary__foot">

                    <dl style="margin:0">
                        <div class="checkout-summary__row">
                            <dt>Total Produk</dt>
                            <dd>{{ $totalProduk }} produk</dd>
                        </div>
                        <div class="checkout-summary__row">
                            <dt>Total Item</dt>
                            <dd>{{ $totalItem }} unit</dd>
                        </div>
                        <div class="checkout-summary__divider"></div>
                        <div class="checkout-summary__total">
                            <dt>Total Pembayaran</dt>
                            <dd>Rp{{ number_format($total, 0, ',', '.') }}</dd>
                        </div>
                    </dl>

                </div>

                @if($isGrosir)
                    <div class="checkout-notice">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 16v-4"/>
                            <circle cx="12" cy="8" r="0.6" fill="currentColor"/>
                        </svg>
                        <div>
                            Pembelian <strong>grosir</strong> menggunakan pembayaran <strong>DP 50%</strong> di awal dan <strong>pelunasan 50%</strong> setelah pesanan siap.
                        </div>
                    </div>
                @endif

            </div>

        </div>

    </div>

</div>
</div>

@endsection
