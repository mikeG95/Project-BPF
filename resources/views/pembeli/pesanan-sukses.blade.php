@extends('layouts.pembeli')

@section('title', 'Pesanan Berhasil')

@section('content')

@php
    $statusMap = [
        'Menunggu' => ['class' => 'pending', 'label' => 'Menunggu'],
        'Diproses' => ['class' => 'process', 'label' => 'Diproses'],
        'Selesai'  => ['class' => 'done',    'label' => 'Selesai'],
    ];
    $currentStatus = $statusMap[$pesanan->status] ?? ['class' => 'neutral', 'label' => $pesanan->status];
@endphp

<style>
    /* ============ PAGE WRAPPER ============ */
    .success-bg {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        background:
            radial-gradient(ellipse 900px 500px at 50% 0%, rgba(47,107,79,.07) 0%, transparent 55%),
            radial-gradient(ellipse 800px 400px at 95% 100%, rgba(184,115,51,.08) 0%, transparent 55%),
            radial-gradient(ellipse 700px 400px at 5% 100%, rgba(23,54,93,.06) 0%, transparent 55%),
            linear-gradient(180deg, #FAF8F3 0%, #F2EDE4 100%);
    }

    .success-bg::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(28,43,51,.04) 1px, transparent 1px);
        background-size: 24px 24px;
        pointer-events: none;
        z-index: 0;
    }

    .success-page {
        position: relative;
        z-index: 2;
        max-width: 760px;
        margin: 0 auto;
        padding: 56px 40px 80px;
    }

    /* ============ CELEBRATION HERO ============ */
    .success-hero {
        text-align: center;
        margin-bottom: 28px;
        position: relative;
    }

    /* ---- Animated success icon ---- */
    .success-icon-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 108px;
        height: 108px;
        margin-bottom: 24px;
    }

    .success-icon-ring {
        position: absolute;
        inset: 0;
        border-radius: 50%;
        border: 2px solid #2F6B4F;
        opacity: .25;
        animation: successPulse 2.5s cubic-bezier(.2,.8,.2,1) infinite;
    }

    .success-icon-ring--2 {
        animation-delay: 1.25s;
    }

    @keyframes successPulse {
        0%   { transform: scale(1);   opacity: .3; }
        80%  { transform: scale(1.6); opacity: 0; }
        100% { transform: scale(1.6); opacity: 0; }
    }

    .success-icon {
        position: relative;
        width: 96px;
        height: 96px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: linear-gradient(135deg, #2F6B4F 0%, #24563F 100%);
        color: #fff;
        box-shadow:
            0 0 0 8px rgba(47,107,79,.12),
            0 8px 28px rgba(47,107,79,.28);
        animation: successPop .6s cubic-bezier(.34,1.56,.64,1);
    }

    .success-icon svg {
        width: 44px;
        height: 44px;
        stroke-width: 3;
        animation: checkDraw .6s ease-out .15s both;
    }

    @keyframes successPop {
        from { transform: scale(.4); opacity: 0; }
        to   { transform: scale(1);  opacity: 1; }
    }

    @keyframes checkDraw {
        from { transform: scale(0); opacity: 0; }
        to   { transform: scale(1); opacity: 1; }
    }

    /* ---- Confetti (pure CSS) ---- */
    .success-confetti {
        position: absolute;
        top: 0;
        left: 50%;
        width: 0;
        height: 0;
        pointer-events: none;
        z-index: 1;
    }

    .success-confetti span {
        position: absolute;
        width: 8px;
        height: 8px;
        border-radius: 2px;
        opacity: 0;
        animation: confettiFall 2.4s ease-out forwards;
    }

    .success-confetti span:nth-child(1)  { background: #B87333; left: -90px;  animation-delay: .1s;  --tx: -40px; --r: 320deg; }
    .success-confetti span:nth-child(2)  { background: #17365D; left: -60px;  animation-delay: .25s; --tx: -20px; --r: -280deg; border-radius: 50%; }
    .success-confetti span:nth-child(3)  { background: #2F6B4F; left: -30px;  animation-delay: .4s;  --tx: -50px; --r: 400deg; }
    .success-confetti span:nth-child(4)  { background: #B87333; left: 0;      animation-delay: .15s; --tx: 20px;  --r: -340deg; }
    .success-confetti span:nth-child(5)  { background: #966C1B; left: 30px;   animation-delay: .35s; --tx: 50px;  --r: 260deg; border-radius: 50%; }
    .success-confetti span:nth-child(6)  { background: #2F6B4F; left: 60px;   animation-delay: .2s;  --tx: 40px;  --r: -300deg; }
    .success-confetti span:nth-child(7)  { background: #17365D; left: 90px;   animation-delay: .45s; --tx: 60px;  --r: 380deg; border-radius: 50%; }
    .success-confetti span:nth-child(8)  { background: #B87333; left: -45px;  animation-delay: .3s;  --tx: -30px; --r: -380deg; width: 6px; height: 6px; }
    .success-confetti span:nth-child(9)  { background: #2F6B4F; left: 45px;   animation-delay: .05s; --tx: 30px;  --r: 320deg; width: 6px; height: 6px; }
    .success-confetti span:nth-child(10) { background: #966C1B; left: -15px;  animation-delay: .5s;  --tx: -10px; --r: -260deg; width: 6px; height: 6px; }

    @keyframes confettiFall {
        0% {
            transform: translate(0, 0) rotate(0);
            opacity: 1;
        }
        100% {
            transform: translate(var(--tx), 140px) rotate(var(--r));
            opacity: 0;
        }
    }

    /* ---- Title & subtitle ---- */
    .success-title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 34px;
        letter-spacing: -.025em;
        color: var(--kura-ink);
        margin: 0 0 10px;
        line-height: 1.15;
    }

    .success-sub {
        font-size: 14.5px;
        color: var(--kura-ink-muted);
        margin: 0 auto;
        line-height: 1.6;
        max-width: 500px;
    }

    /* ============ STEP INDICATOR ============ */
    .success-steps {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin: 32px 0;
        padding: 14px 18px;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 12px;
        box-shadow: 0 1px 2px rgba(28,43,51,.03);
    }

    .success-step {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 600;
        color: #2F6B4F;
        white-space: nowrap;
    }

    .success-step__dot {
        width: 22px;
        height: 22px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #E7F2EC;
        color: #2F6B4F;
        font-size: 10.5px;
        font-weight: 700;
        flex-shrink: 0;
        line-height: 1;
    }

    .success-step__dot svg {
        width: 11px;
        height: 11px;
    }

    .success-step__connector {
        flex: 1;
        min-width: 18px;
        height: 1px;
        background: #2F6B4F;
        opacity: .3;
        margin: 0 2px;
    }

    /* ============ DETAIL CARD ============ */
    .success-card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(28,43,51,.03);
        margin-bottom: 24px;
    }

    .success-card__head {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 22px;
        border-bottom: 1px solid var(--kura-border);
    }

    .success-card__head-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .success-card__head-icon svg { width: 16px; height: 16px; }

    .success-card__head-text h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .success-card__head-text p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .success-card__code {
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
        margin-left: auto;
    }

    /* ---- Detail body ---- */
    .success-details {
        padding: 6px 22px;
    }

    .success-details__row {
        display: grid;
        grid-template-columns: 140px 1fr;
        gap: 16px;
        align-items: flex-start;
        padding: 14px 0;
        border-bottom: 1px dashed #EFEBE3;
    }

    .success-details__row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .success-details__row:first-child {
        padding-top: 0;
    }

    .success-details__label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
    }

    .success-details__label svg {
        width: 13px;
        height: 13px;
        opacity: .7;
        flex-shrink: 0;
    }

    .success-details__value {
        font-size: 14px;
        font-weight: 500;
        color: var(--kura-ink);
        margin: 0;
        line-height: 1.5;
        word-break: break-word;
    }

    /* ---- Status pill ---- */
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

    /* ---- Total highlight ---- */
    .success-total {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 16px;
        padding: 18px 22px;
        border-top: 1px solid var(--kura-border);
        background: #FAF8F3;
    }

    .success-total__label {
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0;
    }

    .success-total__value {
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

    /* ============ NOTICE ============ */
    .success-notice {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
        background: #E8EFF7;
        border: 1px solid rgba(23,54,93,.12);
        border-radius: 12px;
        font-size: 13px;
        color: #17365D;
        line-height: 1.55;
        margin-bottom: 24px;
    }

    .success-notice svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .success-notice strong {
        font-weight: 700;
    }

    /* ============ ACTIONS ============ */
    .success-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .success-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 13px 22px;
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

    .success-btn svg { width: 16px; height: 16px; }

    .success-btn--primary {
        background: var(--kura-accent);
        color: #fff;
        box-shadow: 0 4px 20px rgba(184,115,51,.32);
        flex: 1;
        min-width: 180px;
    }

    .success-btn--primary:hover {
        background: #9E5F28;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 8px 28px rgba(184,115,51,.4);
    }

    .success-btn--ghost {
        background: transparent;
        border-color: var(--kura-border);
        color: var(--kura-ink);
        flex: 1;
        min-width: 180px;
    }

    .success-btn--ghost:hover {
        background: #F2EFE8;
        border-color: #C9C2B4;
        color: var(--kura-ink);
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 640px) {
        .success-page { padding: 40px 18px 56px; }

        .success-icon-wrap { width: 88px; height: 88px; }
        .success-icon { width: 80px; height: 80px; box-shadow: 0 0 0 6px rgba(47,107,79,.12), 0 8px 24px rgba(47,107,79,.25); }
        .success-icon svg { width: 36px; height: 36px; }

        .success-title { font-size: 26px; }
        .success-sub { font-size: 13.5px; }

        .success-steps { padding: 12px 14px; gap: 8px; }
        .success-step { font-size: 11px; }
        .success-step__dot { width: 20px; height: 20px; }

        .success-card__head { padding: 16px; flex-wrap: wrap; }
        .success-card__code { margin-left: 0; width: 100%; justify-content: center; }

        .success-details { padding: 6px 18px; }
        .success-details__row {
            grid-template-columns: 1fr;
            gap: 6px;
            padding: 12px 0;
        }

        .success-total { padding: 16px 18px; }
        .success-total__value { font-size: 19px; }

        .success-actions { flex-direction: column; }
        .success-btn { min-width: 0; }
    }

    /* ============ ACCESSIBILITY ============ */
    @media (prefers-reduced-motion: reduce) {
        .success-icon-ring { animation: none; }
        .success-icon { animation: none; }
        .success-icon svg { animation: none; }
        .success-confetti { display: none; }
    }

    /* ============ PRINT ============ */
    @media print {
        .success-bg { background: #fff; }
        .success-bg::before { display: none; }
        .success-confetti,
        .success-icon-ring,
        .success-steps,
        .success-actions,
        .success-notice { display: none !important; }
        .success-page { padding: 20px; max-width: none; }
        .success-card { box-shadow: none; border-color: #ddd; }
    }
</style>

{{-- ============ WRAPPER ============ --}}
<div class="success-bg">
<div class="success-page">

    {{-- ============ CELEBRATION HERO ============ --}}
    <div class="success-hero">

        {{-- Confetti --}}
        <div class="success-confetti" aria-hidden="true">
            <span></span><span></span><span></span><span></span><span></span>
            <span></span><span></span><span></span><span></span><span></span>
        </div>

        {{-- Success icon with animated ring --}}
        <div class="success-icon-wrap">
            <span class="success-icon-ring" aria-hidden="true"></span>
            <span class="success-icon-ring success-icon-ring--2" aria-hidden="true"></span>

            <span class="success-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 13l4 4L19 7"/>
                </svg>
            </span>
        </div>

        <h1 class="success-title">Pesanan Berhasil Dibuat!</h1>
        <p class="success-sub">
            Terima kasih telah berbelanja di Kulim Sejahtera. Pesanan Anda sedang kami proses.
        </p>

    </div>

    {{-- ============ STEP INDICATOR ============ --}}
    <div class="success-steps" aria-label="Langkah pemesanan selesai">
        <span class="success-step">
            <span class="success-step__dot">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 13l4 4L19 7"/>
                </svg>
            </span>
            <span>Pesanan</span>
        </span>
        <span class="success-step__connector" aria-hidden="true"></span>
        <span class="success-step">
            <span class="success-step__dot">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 13l4 4L19 7"/>
                </svg>
            </span>
            <span>Pembayaran</span>
        </span>
        <span class="success-step__connector" aria-hidden="true"></span>
        <span class="success-step">
            <span class="success-step__dot">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 13l4 4L19 7"/>
                </svg>
            </span>
            <span>Selesai</span>
        </span>
    </div>

    {{-- ============ DETAIL CARD ============ --}}
    <div class="success-card">

        <div class="success-card__head">
            <span class="success-card__head-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                    <path d="M9 8h6"/>
                    <path d="M9 12h6"/>
                </svg>
            </span>
            <div class="success-card__head-text">
                <h2>Detail Pesanan</h2>
                <p>Informasi lengkap pesanan Anda.</p>
            </div>
            <span class="success-card__code">#{{ $pesanan->id }}</span>
        </div>

        <div class="success-details">

            {{-- Nama --}}
            <div class="success-details__row">
                <span class="success-details__label">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 20c0-4 4-7 8-7s8 3 8 7"/>
                    </svg>
                    Nama
                </span>
                <p class="success-details__value">{{ $pesanan->nama_pembeli }}</p>
            </div>

            {{-- No HP --}}
            <div class="success-details__row">
                <span class="success-details__label">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2z"/>
                    </svg>
                    Nomor HP
                </span>
                <p class="success-details__value">{{ $pesanan->no_hp }}</p>
            </div>

            {{-- Alamat --}}
            <div class="success-details__row">
                <span class="success-details__label">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 0 1 18 0z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                    Alamat
                </span>
                <p class="success-details__value">{{ $pesanan->alamat }}</p>
            </div>

            {{-- Status --}}
            <div class="success-details__row">
                <span class="success-details__label">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12a9 9 0 1 1-3-6.7"/>
                        <path d="M21 4v5h-5"/>
                    </svg>
                    Status
                </span>
                <p class="success-details__value">
                    <span class="status-pill status-pill--{{ $currentStatus['class'] }}">
                        {{ $currentStatus['label'] }}
                    </span>
                </p>
            </div>

        </div>

        {{-- Total --}}
        <div class="success-total">
            <p class="success-total__label">Total Pembayaran</p>
            <p class="success-total__value">Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>
        </div>

    </div>

    {{-- ============ NOTICE ============ --}}
    <div class="success-notice">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 16v-4"/>
            <circle cx="12" cy="8" r="0.6" fill="currentColor"/>
        </svg>
        <div>
            Simpan nomor pesanan <strong>#{{ $pesanan->id }}</strong> Anda. Pesanan akan segera diproses oleh petugas toko.
            @if($pesanan->status === 'Menunggu')
                Status akan diperbarui setelah pembayaran atau pengambilan dikonfirmasi.
            @endif
        </div>
    </div>

    {{-- ============ ACTIONS ============ --}}
    <div class="success-actions">

        <a href="{{ route('pembeli.produk') }}" class="success-btn success-btn--primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 3h2l2.5 12.5a2 2 0 0 0 2 1.5h7a2 2 0 0 0 2-1.6L20 8H6"/>
                <circle cx="9" cy="20" r="1.5"/>
                <circle cx="17" cy="20" r="1.5"/>
            </svg>
            Kembali Belanja
        </a>

        @if(Route::has('pembeli.riwayat'))
            <a href="{{ route('pembeli.riwayat') }}" class="success-btn success-btn--ghost">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                    <path d="M9 8h6"/>
                    <path d="M9 12h6"/>
                </svg>
                Lihat Pesanan Saya
            </a>
        @endif

    </div>

</div>
</div>

@endsection
