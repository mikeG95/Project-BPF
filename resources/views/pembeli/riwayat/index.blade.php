@extends('layouts.pembeli')

@section('title', 'Riwayat Pesanan')

@section('content')

<style>
    /* ============ PAGE WRAPPER ============ */
    .riwayat-bg {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        background:
            radial-gradient(ellipse 900px 500px at 92% 0%, rgba(184,115,51,.08) 0%, transparent 55%),
            radial-gradient(ellipse 700px 400px at 0% 100%, rgba(23,54,93,.06) 0%, transparent 55%),
            linear-gradient(180deg, #FAF8F3 0%, #F2EDE4 100%);
    }

    .riwayat-bg::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(28,43,51,.04) 1px, transparent 1px);
        background-size: 24px 24px;
        pointer-events: none;
        z-index: 0;
    }

    .riwayat-page {
        position: relative;
        z-index: 2;
        max-width: 1240px;
        margin: 0 auto;
        padding: 44px 40px 72px;
    }

    /* ============ PAGE HEADER ============ */
    .riwayat-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 28px;
    }

    .riwayat-header__eyebrow {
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

    .riwayat-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 22px;
        height: 1px;
        background: var(--kura-accent);
    }

    .riwayat-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 34px;
        letter-spacing: -.025em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.15;
    }

    .riwayat-header__sub {
        font-size: 14px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.55;
        max-width: 620px;
    }

    .riwayat-header__count {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        color: var(--kura-ink-muted);
        white-space: nowrap;
        box-shadow: 0 1px 2px rgba(28,43,51,.03);
        font-feature-settings: "tnum";
    }

    .riwayat-header__count strong {
        color: var(--kura-ink);
        font-weight: 700;
    }

    .riwayat-header__count svg {
        width: 13px;
        height: 13px;
        color: var(--kura-accent);
        flex-shrink: 0;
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

    /* ============ ORDER LIST ============ */
    .riwayat-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    /* ============ ORDER CARD ============ */
    .order-card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
        transition: all .22s cubic-bezier(.2,.8,.2,1);
        box-shadow: 0 1px 2px rgba(28,43,51,.03);
    }

    .order-card:hover {
        border-color: #C9C2B4;
        box-shadow:
            0 2px 4px rgba(28,43,51,.04),
            0 12px 32px rgba(28,43,51,.08);
    }

    /* ---- Head ---- */
    .order-card__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 16px 20px;
        border-bottom: 1px solid var(--kura-border);
        background: linear-gradient(90deg, #FAF8F3 0%, #FCFBF8 100%);
    }

    .order-card__head-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .order-card__icon {
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .order-card__icon svg { width: 17px; height: 17px; }

    .order-card__meta h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 15px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 3px;
        line-height: 1.25;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .order-card__code {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        background: #F3EFE7;
        border-radius: 6px;
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-size: 11px;
        font-weight: 700;
        color: var(--kura-ink);
        letter-spacing: .02em;
        margin-left: 2px;
    }

    .order-card__date {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
        flex-wrap: wrap;
        font-feature-settings: "tnum";
    }

    .order-card__date svg {
        width: 12px;
        height: 12px;
        opacity: .7;
        flex-shrink: 0;
    }

    .order-card__date span {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .order-card__date-divider {
        width: 3px;
        height: 3px;
        border-radius: 50%;
        background: #C9C2B4;
        display: inline-block;
    }

    /* ---- Status row ---- */
    .order-card__status {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        flex-shrink: 0;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px 5px 9px;
        border-radius: 999px;
        font-size: 11px;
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

    /* ---- Body ---- */
    .order-card__body {
        padding: 18px 20px;
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
    }

    .order-card__field {
        min-width: 0;
    }

    .order-card__label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 9.5px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 6px;
    }

    .order-card__label svg {
        width: 11px;
        height: 11px;
        opacity: .7;
        flex-shrink: 0;
    }

    .order-card__value {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--kura-ink);
        margin: 0;
        line-height: 1.45;
        word-break: break-word;
    }

    .order-card__value--amount {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 700;
        font-size: 15px;
        letter-spacing: -.01em;
        color: var(--kura-accent);
        font-feature-settings: "tnum";
        line-height: 1.2;
    }

    /* ---- Mode pill ---- */
    .mode-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .mode-pill::before {
        content: "";
        width: 5px;
        height: 5px;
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

    /* ---- Footer ---- */
    .order-card__foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 14px 20px;
        border-top: 1px solid var(--kura-border);
        background: #FAF8F3;
    }

    .order-card__foot-note {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 11.5px;
        color: var(--kura-ink-muted);
        line-height: 1.4;
    }

    .order-card__foot-note svg {
        width: 13px;
        height: 13px;
        color: var(--kura-accent);
        flex-shrink: 0;
    }

    .order-card__detail-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 16px;
        background: var(--kura-primary);
        color: #fff;
        border: none;
        border-radius: 9px;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        transition: all .18s ease;
        white-space: nowrap;
    }

    .order-card__detail-btn svg {
        width: 14px;
        height: 14px;
        transition: transform .18s ease;
    }

    .order-card__detail-btn:hover {
        background: var(--kura-accent);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(184,115,51,.3);
    }

    .order-card__detail-btn:hover svg {
        transform: translateX(2px);
    }

    /* ============ EMPTY STATE ============ */
    .riwayat-empty {
        padding: 88px 32px;
        text-align: center;
        background: var(--kura-surface);
        border: 1px dashed var(--kura-border);
        border-radius: 18px;
        box-shadow: 0 1px 2px rgba(28,43,51,.03);
    }

    .riwayat-empty__art {
        display: inline-block;
        margin-bottom: 22px;
        color: #CFC8B9;
    }

    .riwayat-empty__art svg { width: 96px; height: 96px; }

    .riwayat-empty h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 22px;
        color: var(--kura-ink);
        margin: 0 0 8px;
    }

    .riwayat-empty p {
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0 0 24px;
        line-height: 1.55;
        max-width: 380px;
        margin-left: auto;
        margin-right: auto;
    }

    .riwayat-empty__cta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 22px;
        background: var(--kura-accent);
        color: #fff;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        transition: all .18s ease;
        box-shadow: 0 4px 20px rgba(184,115,51,.3);
    }

    .riwayat-empty__cta svg { width: 15px; height: 15px; }

    .riwayat-empty__cta:hover {
        background: #9E5F28;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 8px 28px rgba(184,115,51,.4);
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 1024px) {
        .riwayat-page { padding: 32px 24px 56px; }
        .order-card__body { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
    }

    @media (max-width: 768px) {
        .riwayat-header { flex-direction: column; align-items: flex-start; }
        .riwayat-header__title { font-size: 26px; }

        .order-card__head {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .order-card__status { width: 100%; }
    }

    @media (max-width: 560px) {
        .riwayat-page { padding: 24px 16px 48px; }
        .riwayat-header__title { font-size: 24px; }

        .order-card__head { padding: 14px 16px; }
        .order-card__body { padding: 16px; grid-template-columns: 1fr; gap: 14px; }
        .order-card__foot { padding: 12px 16px; flex-direction: column; align-items: stretch; }
        .order-card__detail-btn { width: 100%; justify-content: center; }

        .order-card__icon { width: 34px; height: 34px; }
        .order-card__icon svg { width: 15px; height: 15px; }
        .order-card__meta h3 { font-size: 14px; }

        .riwayat-empty { padding: 56px 20px; }
        .riwayat-empty h3 { font-size: 19px; }
    }
</style>

{{-- ============ WRAPPER ============ --}}
<div class="riwayat-bg">
<div class="riwayat-page">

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
    <div class="riwayat-header">
        <div>
            <p class="riwayat-header__eyebrow">Pesanan</p>
            <h1 class="riwayat-header__title">Riwayat Pesanan</h1>
            <p class="riwayat-header__sub">
                Lihat dan pantau seluruh pesanan yang pernah Anda buat.
            </p>
        </div>

        @if($pesanans->count() > 0)
            <div class="riwayat-header__count">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                    <path d="M9 8h6"/>
                    <path d="M9 12h6"/>
                </svg>
                <strong>{{ number_format($pesanans->count(), 0, ',', '.') }}</strong> pesanan
            </div>
        @endif
    </div>

    {{-- ============ ORDER LIST ============ --}}
    @if($pesanans->count() > 0)

        <div class="riwayat-list">

            @foreach($pesanans as $pesanan)

                @php
                    /* Status pesanan */
                    $statusMap = [
                        'Menunggu' => ['class' => 'pending', 'label' => 'Menunggu'],
                        'Diproses' => ['class' => 'process', 'label' => 'Diproses'],
                        'Selesai'  => ['class' => 'done',    'label' => 'Selesai'],
                    ];
                    $currentStatus = $statusMap[$pesanan->status] ?? ['class' => 'neutral', 'label' => $pesanan->status];

                    /* Status pembayaran */
                    $payMap = [
                        'Lunas' => ['class' => 'done',    'label' => 'Lunas'],
                        'DP'    => ['class' => 'pending', 'label' => 'DP'],
                        'COD'   => ['class' => 'process', 'label' => 'Bayar di Toko'],
                    ];
                    $currentPay = $payMap[$pesanan->status_pembayaran] ?? ['class' => 'neutral', 'label' => $pesanan->status_pembayaran];

                    /* Mode */
                    $isGrosir = ($pesanan->jenis_pembelian ?? 'eceran') === 'grosir';
                    $modeLabel = ucfirst($pesanan->jenis_pembelian ?? 'Retail');
                @endphp

                <article class="order-card">

                    {{-- ============ HEAD ============ --}}
                    <div class="order-card__head">

                        <div class="order-card__head-left">

                            <span class="order-card__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                                    <path d="M9 8h6"/>
                                    <path d="M9 12h6"/>
                                </svg>
                            </span>

                            <div class="order-card__meta">
                                <h3>
                                    Pesanan
                                    <span class="order-card__code">#{{ $pesanan->id }}</span>
                                </h3>

                                <p class="order-card__date">
                                    <span>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="3" y="5" width="18" height="16" rx="2.5"/>
                                            <path d="M3 10h18"/>
                                            <path d="M8 3v4"/>
                                            <path d="M16 3v4"/>
                                        </svg>
                                        {{ $pesanan->created_at?->format('d F Y') ?? '-' }}
                                    </span>
                                    <span class="order-card__date-divider" aria-hidden="true"></span>
                                    <span>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path d="M12 8v4l3 2"/>
                                        </svg>
                                        {{ $pesanan->created_at?->format('H:i') ?? '-' }} WIB
                                    </span>
                                </p>
                            </div>

                        </div>

                        <div class="order-card__status">
                            <span class="status-pill status-pill--{{ $currentStatus['class'] }}">
                                {{ $currentStatus['label'] }}
                            </span>
                            <span class="status-pill status-pill--{{ $currentPay['class'] }}">
                                {{ $currentPay['label'] }}
                            </span>
                        </div>

                    </div>

                    {{-- ============ BODY ============ --}}
                    <div class="order-card__body">

                        {{-- Nama --}}
                        <div class="order-card__field">
                            <p class="order-card__label">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M4 20c0-4 4-7 8-7s8 3 8 7"/>
                                </svg>
                                Nama Pembeli
                            </p>
                            <p class="order-card__value">{{ $pesanan->nama_pembeli }}</p>
                        </div>

                        {{-- Jenis Pembelian --}}
                        <div class="order-card__field">
                            <p class="order-card__label">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                                    <path d="M3 7v10l9 4 9-4V7"/>
                                    <path d="M12 11v10"/>
                                </svg>
                                Jenis Pembelian
                            </p>
                            <p class="order-card__value">
                                <span class="mode-pill mode-pill--{{ $isGrosir ? 'grosir' : 'eceran' }}">
                                    {{ $modeLabel }}
                                </span>
                            </p>
                        </div>

                        {{-- Total --}}
                        <div class="order-card__field">
                            <p class="order-card__label">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 2v20"/>
                                    <path d="M17 6.5a4 4 0 0 0-4-2.5H10a3.5 3.5 0 0 0 0 7h4a3.5 3.5 0 0 1 0 7h-3a4 4 0 0 1-4-2.5"/>
                                </svg>
                                Total Pesanan
                            </p>
                            <p class="order-card__value order-card__value--amount">
                                Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                            </p>
                        </div>

                        {{-- Status Pembayaran --}}
                        <div class="order-card__field">
                            <p class="order-card__label">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="2.5" y="6" width="19" height="13" rx="2.5"/>
                                    <path d="M2.5 10h19"/>
                                </svg>
                                Status Pembayaran
                            </p>
                            <p class="order-card__value">
                                <span class="status-pill status-pill--{{ $currentPay['class'] }}">
                                    {{ $currentPay['label'] }}
                                </span>
                            </p>
                        </div>

                    </div>

                    {{-- ============ FOOT ============ --}}
                    <div class="order-card__foot">

                        <span class="order-card__foot-note">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 16v-4"/>
                                <circle cx="12" cy="8" r="0.6" fill="currentColor"/>
                            </svg>
                            Klik "Lihat Detail" untuk melihat rincian lengkap pesanan.
                        </span>

                        <a href="{{ route('pembeli.riwayat.detail', $pesanan->id) }}"
                           class="order-card__detail-btn">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            Lihat Detail
                        </a>

                    </div>

                </article>

            @endforeach

        </div>

    @else

        <div class="riwayat-empty">
            <div class="riwayat-empty__art" aria-hidden="true">
                <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 8h28l10 10v38H14V8z"/>
                    <path d="M42 8v10h10"/>
                    <path d="M22 30h20"/>
                    <path d="M22 38h20"/>
                    <path d="M22 46h12"/>
                </svg>
            </div>
            <h3>Belum ada riwayat pesanan</h3>
            <p>Pesanan yang Anda buat akan muncul di halaman ini. Mulai jelajahi katalog untuk menemukan material yang dibutuhkan.</p>
            <a href="{{ route('pembeli.home') }}" class="riwayat-empty__cta">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 11l9-8 9 8"/>
                    <path d="M5 9.5V21h14V9.5"/>
                    <path d="M10 21v-6h4v6"/>
                </svg>
                Mulai Belanja
            </a>
        </div>

    @endif

</div>
</div>

@endsection
