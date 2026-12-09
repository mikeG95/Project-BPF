@extends('layouts.pembeli')

@section('title', 'Katalog Produk')

@section('content')

@php
    $mode     = session('jenis_pembelian');
    $isGrosir = $mode === 'grosir';
    $totalProduk = $produks->count();
@endphp

<style>
    /* ============ PREMIUM BACKGROUND WRAPPER ============ */
    .katalog-bg {
        position: relative;
        overflow: hidden;
        isolation: isolate;
        background:
            radial-gradient(ellipse 900px 600px at 92% 2%, rgba(184,115,51,.09) 0%, transparent 55%),
            radial-gradient(ellipse 800px 500px at 5% 98%, rgba(23,54,93,.08) 0%, transparent 55%),
            linear-gradient(180deg, #FAF8F3 0%, #F2EDE4 100%);
    }

    .katalog-bg::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(28,43,51,.045) 1px, transparent 1px);
        background-size: 24px 24px;
        pointer-events: none;
        z-index: 0;
    }

    .katalog-bg::after {
        content: "";
        position: absolute;
        top: 0;
        right: 0;
        width: 320px;
        height: 320px;
        background: radial-gradient(circle at top right, rgba(184,115,51,.13) 0%, transparent 70%);
        pointer-events: none;
        z-index: 0;
    }

    /* ============ PAGE WRAPPER ============ */
    .katalog-page {
        position: relative;
        z-index: 2;
        max-width: 1320px;
        margin: 0 auto;
        padding: 44px 40px 72px;
    }

    /* ============ PAGE HEADER ============ */
    .katalog-header { margin-bottom: 28px; }

    .katalog-header__eyebrow {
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

    .katalog-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 22px;
        height: 1px;
        background: var(--kura-accent);
    }

    .katalog-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 34px;
        letter-spacing: -.025em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.15;
    }

    .katalog-header__sub {
        font-size: 14px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.55;
        max-width: 620px;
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

    .kura-alert--danger {
        background: #FBEDEB;
        border: 1px solid rgba(180,69,58,.18);
        color: #B4453A;
    }

    /* ============ MODE BANNER ============ */
    .mode-banner {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 18px;
        border-radius: 12px;
        margin-bottom: 28px;
        font-size: 13px;
        line-height: 1.5;
    }

    .mode-banner--eceran {
        background: #E8EFF7;
        border: 1px solid rgba(23,54,93,.12);
        color: #17365D;
    }

    .mode-banner--grosir {
        background: var(--kura-accent-soft);
        border: 1px solid rgba(184,115,51,.22);
        color: #7E4E1B;
    }

    .mode-banner__icon {
        flex-shrink: 0;
        width: 36px;
        height: 36px;
        display: grid;
        place-items: center;
        border-radius: 9px;
    }

    .mode-banner--eceran .mode-banner__icon {
        background: rgba(23,54,93,.1);
        color: #17365D;
    }

    .mode-banner--grosir .mode-banner__icon {
        background: rgba(184,115,51,.16);
        color: var(--kura-accent);
    }

    .mode-banner__icon svg { width: 17px; height: 17px; }

    .mode-banner__text { flex: 1; min-width: 0; }

    .mode-banner__label {
        font-weight: 700;
        font-size: 13px;
        margin: 0 0 2px;
        letter-spacing: .01em;
    }

    .mode-banner__desc {
        font-size: 12.5px;
        opacity: .82;
        margin: 0;
    }

    .mode-banner__badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 11px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .mode-banner--eceran .mode-banner__badge {
        background: #17365D;
        color: #fff;
    }

    .mode-banner--grosir .mode-banner__badge {
        background: var(--kura-accent);
        color: #fff;
    }

    /* ============ RESULT COUNT ============ */
    .katalog-count {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        color: var(--kura-ink-muted);
        margin-bottom: 18px;
        padding: 6px 13px;
        background: #FAF8F3;
        border: 1px solid var(--kura-border);
        border-radius: 999px;
    }

    .katalog-count strong {
        color: var(--kura-ink);
        font-weight: 700;
        font-feature-settings: "tnum";
    }

    .katalog-count svg {
        width: 12px;
        height: 12px;
        color: var(--kura-accent);
        flex-shrink: 0;
    }

    /* ============ GRID ============ */
    .katalog-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 22px;
    }

    /* ============ PRODUCT CARD ============ */
    .kat-card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: all .28s cubic-bezier(.2,.8,.2,1);
        box-shadow: 0 1px 2px rgba(28,43,51,.03);
    }

    .kat-card:hover {
        transform: translateY(-4px);
        box-shadow:
            0 2px 4px rgba(28,43,51,.04),
            0 20px 44px rgba(28,43,51,.12);
        border-color: #C9C2B4;
    }

    /* ---- Media ---- */
    .kat-card__media {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #E8EFF7 0%, #D4E0F0 100%);
        aspect-ratio: 4 / 3;
    }

    .kat-card__img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform .5s cubic-bezier(.2,.8,.2,1);
    }

    .kat-card:hover .kat-card__img { transform: scale(1.06); }

    .kat-card__placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        color: #17365D;
        padding: 20px;
    }

    .kat-card__placeholder svg {
        width: 42px;
        height: 42px;
        opacity: .45;
    }

    .kat-card__placeholder span {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 11px;
        letter-spacing: .1em;
        text-transform: uppercase;
        opacity: .6;
        text-align: center;
        line-height: 1.3;
    }

    /* ---- Floating badges ---- */
    .kat-card__badge {
        position: absolute;
        top: 12px;
        left: 12px;
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        background: rgba(255,255,255,.95);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-radius: 999px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: var(--kura-ink);
        z-index: 2;
        box-shadow: 0 2px 8px rgba(0,0,0,.06);
        max-width: calc(100% - 100px);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .kat-card__stock {
        position: absolute;
        top: 12px;
        right: 12px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 9px 4px 8px;
        background: rgba(255,255,255,.95);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-radius: 999px;
        font-size: 10px;
        font-weight: 700;
        z-index: 2;
        box-shadow: 0 2px 8px rgba(0,0,0,.06);
        font-feature-settings: "tnum";
        white-space: nowrap;
    }

    .kat-card__stock::before {
        content: "";
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    .kat-card__stock--ok  { color: #2F6B4F; }
    .kat-card__stock--low { color: #966C1B; }
    .kat-card__stock--out { color: #B4453A; }

    /* ---- Out of stock overlay ---- */
    .kat-card__out-overlay {
        position: absolute;
        inset: 0;
        background: rgba(18,40,63,.4);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 3;
    }

    .kat-card__out-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        background: rgba(255,255,255,.96);
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        color: #B4453A;
        letter-spacing: .02em;
        box-shadow: 0 4px 16px rgba(0,0,0,.15);
    }

    .kat-card__out-label svg { width: 13px; height: 13px; }

    /* ---- Body ---- */
    .kat-card__body {
        padding: 16px 18px 18px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .kat-card__name {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 15px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 40px;
    }

    .kat-card__desc {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0 0 12px;
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 36px;
    }

    .kat-card__meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-top: 12px;
        margin-top: auto;
        border-top: 1px solid #EFEBE3;
        margin-bottom: 12px;
    }

    .kat-card__stock-info {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        color: var(--kura-ink-muted);
        font-feature-settings: "tnum";
        white-space: nowrap;
    }

    .kat-card__stock-info svg {
        width: 12px;
        height: 12px;
        opacity: .7;
        flex-shrink: 0;
    }

    .kat-card__stock-info strong {
        color: var(--kura-ink);
        font-weight: 700;
    }

    .kat-card__price {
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

    .kat-card__price-currency {
        font-size: 10.5px;
        font-weight: 600;
        color: var(--kura-ink-muted);
        letter-spacing: .04em;
    }

    /* ---- Form ---- */
    .kat-form {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .kat-form__label {
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0;
    }

    .kat-form__row {
        display: flex;
        gap: 6px;
        align-items: stretch;
    }

    .kat-form__input {
        width: 64px;
        flex-shrink: 0;
        padding: 9px 8px;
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

    .kat-form__input:focus {
        border-color: var(--kura-primary);
        box-shadow: 0 0 0 3px rgba(23,54,93,.08);
    }

    .kat-form__input::-webkit-inner-spin-button,
    .kat-form__input::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .kat-form__input[type="number"] { -moz-appearance: textfield; }

    .kat-form__btn {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 14px;
        background: var(--kura-primary);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all .18s ease;
        white-space: nowrap;
        letter-spacing: .01em;
    }

    .kat-form__btn svg { width: 13px; height: 13px; }

    .kat-form__btn:hover {
        background: var(--kura-accent);
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(184,115,51,.3);
    }

    .kat-form__btn:active { transform: translateY(0); }

    /* ---- Disabled state ---- */
    .kat-form__btn--disabled,
    .kat-form__btn--disabled:hover {
        background: #E8E4DB;
        color: #A8B0B8;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .kat-form__hint {
        font-size: 10.5px;
        color: #A8B0B8;
        margin: 0;
        line-height: 1.4;
        text-align: center;
    }

    /* ============ EMPTY ============ */
    .katalog-empty {
        padding: 80px 24px;
        text-align: center;
        background: var(--kura-surface);
        border: 1px dashed var(--kura-border);
        border-radius: 16px;
        grid-column: 1 / -1;
    }

    .katalog-empty__art {
        display: inline-block;
        margin-bottom: 20px;
        color: #CFC8B9;
    }

    .katalog-empty__art svg { width: 80px; height: 80px; }

    .katalog-empty h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 19px;
        color: var(--kura-ink);
        margin: 0 0 8px;
    }

    .katalog-empty p {
        font-size: 13px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.55;
        max-width: 380px;
        margin-left: auto;
        margin-right: auto;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 1200px) {
        .katalog-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
    }

    @media (max-width: 900px) {
        .katalog-page { padding: 32px 24px 56px; }
        .katalog-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .katalog-header__title { font-size: 28px; }

        .mode-banner {
            padding: 12px 14px;
            gap: 10px;
        }
        .mode-banner__icon { width: 32px; height: 32px; }
        .mode-banner__icon svg { width: 15px; height: 15px; }
        .mode-banner__badge { display: none; }
    }

    @media (max-width: 560px) {
        .katalog-page { padding: 24px 16px 48px; }
        .katalog-grid { grid-template-columns: 1fr; gap: 14px; }
        .katalog-header__title { font-size: 24px; }

        .kat-card__body { padding: 14px 14px 16px; }
        .kat-card__name { font-size: 14px; min-height: 38px; }
        .kat-card__price { font-size: 16px; }

        .mode-banner {
            flex-wrap: wrap;
        }
        .mode-banner__text { flex: 1 1 100%; order: 2; }
        .mode-banner__icon { order: 1; }
    }
</style>

{{-- ============ PREMIUM BACKGROUND WRAPPER ============ --}}
<div class="katalog-bg">
<div class="katalog-page">

    {{-- Error notification only (success handled by layout toast) --}}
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
    <div class="katalog-header">
        <p class="katalog-header__eyebrow">Katalog</p>
        <h1 class="katalog-header__title">Katalog Produk</h1>
        <p class="katalog-header__sub">
            Temukan kebutuhan material bangunan Anda — dari bahan struktural hingga finishing.
        </p>
    </div>

    {{-- ============ MODE BANNER ============ --}}
    @if($isGrosir)
        <div class="mode-banner mode-banner--grosir">
            <span class="mode-banner__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                    <path d="M3 7v10l9 4 9-4V7"/>
                    <path d="M12 11v10"/>
                </svg>
            </span>
            <div class="mode-banner__text">
                <p class="mode-banner__label">Mode Grosir Aktif</p>
                <p class="mode-banner__desc">
                    Pembelian setiap produk harus dalam kelipatan 5 (5, 10, 15, dst).
                </p>
            </div>
            <span class="mode-banner__badge">Grosir</span>
        </div>
    @else
        <div class="mode-banner mode-banner--eceran">
            <span class="mode-banner__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3h2l2.5 12.5a2 2 0 0 0 2 1.5h7a2 2 0 0 0 2-1.6L20 8H6"/>
                    <circle cx="9" cy="20" r="1.5"/>
                    <circle cx="17" cy="20" r="1.5"/>
                </svg>
            </span>
            <div class="mode-banner__text">
                <p class="mode-banner__label">Mode Eceran Aktif</p>
                <p class="mode-banner__desc">
                    Anda bebas menentukan jumlah pembelian sesuai stok yang tersedia.
                </p>
            </div>
            <span class="mode-banner__badge">Eceran</span>
        </div>
    @endif

    {{-- ============ RESULT COUNT ============ --}}
    @if($totalProduk > 0)
        <div class="katalog-count">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                <path d="M3 7v10l9 4 9-4V7"/>
            </svg>
            Menampilkan <strong>{{ number_format($totalProduk, 0, ',', '.') }}</strong> produk
        </div>
    @endif

    {{-- ============ GRID ============ --}}
    <div class="katalog-grid">

        @forelse($produks as $produk)

            @php
                /* === Gambar produk === */
                $foto = $produk->foto_produk ?? ($produk->gambar ?? null);
                $imgUrl = null;
                if (!empty($foto)) {
                    if (str_starts_with((string) $foto, 'photo-')) {
                        $imgUrl = 'https://images.unsplash.com/' . $foto . '?w=600&q=80';
                    } else {
                        $imgUrl = asset('storage/' . $foto);
                    }
                }

                /* === Nama kategori === */
                $namaKategori = $produk->kategori?->nama_kategori ?? 'Belum ada kategori';

                /* === Status stok === */
                $stok = (int) $produk->stok;
                $stockClass = $stok <= 0 ? 'out' : ($stok <= 10 ? 'low' : 'ok');
                $stockLabel = $stok <= 0 ? 'Habis' : ($stok <= 10 ? 'Menipis' : 'Tersedia');
            @endphp

            <article class="kat-card">

                {{-- MEDIA --}}
                <div class="kat-card__media">
                    <span class="kat-card__badge">{{ $namaKategori }}</span>
                    <span class="kat-card__stock kat-card__stock--{{ $stockClass }}">{{ $stockLabel }}</span>

                    @if($imgUrl)
                        <img src="{{ $imgUrl }}"
                             alt="{{ $produk->nama_produk }}"
                             class="kat-card__img"
                             loading="lazy">
                    @else
                        <div class="kat-card__placeholder" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                                <path d="M3 7v10l9 4 9-4V7"/>
                                <path d="M12 11v10"/>
                            </svg>
                            <span>{{ $namaKategori }}</span>
                        </div>
                    @endif

                    @if($stok <= 0)
                        <div class="kat-card__out-overlay" aria-hidden="true">
                            <span class="kat-card__out-label">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M18 6L6 18"/>
                                </svg>
                                Stok Habis
                            </span>
                        </div>
                    @endif
                </div>

                {{-- BODY --}}
                <div class="kat-card__body">

                    <h2 class="kat-card__name">{{ $produk->nama_produk }}</h2>

                    <p class="kat-card__desc">
                        {{ $produk->deskripsi ?? 'Tidak ada deskripsi.' }}
                    </p>

                    <div class="kat-card__meta">
                        <span class="kat-card__stock-info">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 6h18v12H3z"/>
                                <path d="M3 10h18"/>
                            </svg>
                            Stok <strong>{{ number_format($stok, 0, ',', '.') }}</strong>
                        </span>

                        <span class="kat-card__price">
                            <span class="kat-card__price-currency">Rp</span>
                            {{ number_format($produk->harga, 0, ',', '.') }}
                        </span>
                    </div>

                    {{-- FORM / BUTTONS --}}
                    @if($stok > 0)

                        @if($isGrosir && $stok < 5)

                            <button type="button" class="kat-form__btn kat-form__btn--disabled" disabled>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 4l10 16H2L12 4z"/>
                                    <path d="M12 10v4"/>
                                    <circle cx="12" cy="17.2" r="0.6" fill="currentColor"/>
                                </svg>
                                Stok Kurang untuk Grosir
                            </button>

                        @else

                            <form action="{{ route('pembeli.keranjang.add', $produk->id) }}"
                                  method="POST"
                                  class="kat-form">
                                @csrf

                                <label for="jumlah-{{ $produk->id }}" class="kat-form__label">
                                    Jumlah Pembelian{{ $isGrosir ? ' (kelipatan 5)' : '' }}
                                </label>

                                <div class="kat-form__row">
                                    <input type="number"
                                           id="jumlah-{{ $produk->id }}"
                                           name="jumlah"
                                           class="kat-form__input"
                                           value="{{ $isGrosir ? 5 : 1 }}"
                                           min="{{ $isGrosir ? 5 : 1 }}"
                                           step="{{ $isGrosir ? 5 : 1 }}"
                                           max="{{ $produk->stok }}"
                                           required>

                                    <button type="submit" class="kat-form__btn">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 3h2l2.5 12.5a2 2 0 0 0 2 1.5h7a2 2 0 0 0 2-1.6L20 8H6"/>
                                            <circle cx="9" cy="20" r="1.5"/>
                                            <circle cx="17" cy="20" r="1.5"/>
                                            <path d="M9 10h6"/>
                                        </svg>
                                        Tambah
                                    </button>
                                </div>
                            </form>

                        @endif

                    @else

                        <button type="button" class="kat-form__btn kat-form__btn--disabled" disabled>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M18 6L6 18"/>
                            </svg>
                            Stok Habis
                        </button>

                    @endif

                </div>

            </article>

        @empty

            <div class="katalog-empty">
                <div class="katalog-empty__art" aria-hidden="true">
                    <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8 22l24-11 24 11-24 11L8 22z"/>
                        <path d="M8 22v22l24 11V33"/>
                        <path d="M56 22v22L32 55V33"/>
                        <path d="M20 28v8"/>
                    </svg>
                </div>
                <h3>Belum ada produk tersedia</h3>
                <p>Produk akan tampil di sini setelah ditambahkan oleh petugas.</p>
            </div>

        @endforelse

    </div>

</div>
</div>

@endsection
