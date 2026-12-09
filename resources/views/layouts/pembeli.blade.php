<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Beranda') — Kura · Kulim Sejahtera</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/toko.css') }}" rel="stylesheet">

    <style>
        :root {
            --kura-ink:           #1C2B33;
            --kura-ink-muted:     #5D6C7B;
            --kura-canvas:        #F7F5F1;
            --kura-surface:       #FFFFFF;
            --kura-border:        #E4E0D9;
            --kura-primary:       #17365D;
            --kura-primary-dark:  #12283F;
            --kura-accent:        #B87333;
            --kura-accent-soft:   #F3E6DA;
            --kura-danger:        #B4453A;
            --kura-radius:        12px;
            --kura-shadow-sm:     0 1px 2px rgba(28,43,51,.05);
            --kura-shadow:        0 1px 2px rgba(28,43,51,.04), 0 8px 24px rgba(28,43,51,.06);
        }

        *, *::before, *::after { box-sizing: border-box; }

        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: var(--kura-ink);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body.buyer-layout {
            min-height: 100vh;
            background: var(--kura-canvas);
            line-height: 1.6;
            display: flex;
            flex-direction: column;
        }

        /* ============ NAVBAR ============ */
        .buyer-nav {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: rgba(247,245,241,.92);
            backdrop-filter: saturate(180%) blur(14px);
            -webkit-backdrop-filter: saturate(180%) blur(14px);
            border-bottom: 1px solid var(--kura-border);
        }

        .buyer-nav__inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            gap: 24px;
            min-height: 68px;
        }

        /* ---- Logo ---- */
        .buyer-logo {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: var(--kura-ink);
            flex-shrink: 0;
        }

        .buyer-logo__mark {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--kura-primary);
            color: var(--kura-accent);
            flex-shrink: 0;
            transition: transform .2s cubic-bezier(.2,.8,.2,1);
        }

        .buyer-logo:hover .buyer-logo__mark { transform: translateY(-1px); }

        .buyer-logo__mark svg { width: 22px; height: 22px; }

        .buyer-logo__text {
            display: flex;
            flex-direction: column;
            line-height: 1;
        }

        .buyer-logo__name {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: 20px;
            letter-spacing: -.02em;
            color: var(--kura-ink);
        }

        .buyer-logo__sub {
            font-size: 9.5px;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: var(--kura-ink-muted);
            margin-top: 5px;
            font-weight: 500;
        }

        /* ---- Mobile toggle ---- */
        .buyer-nav__toggle {
            display: none;
            margin-left: auto;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--kura-surface);
            border: 1px solid var(--kura-border);
            color: var(--kura-ink);
            cursor: pointer;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .buyer-nav__toggle:hover { background: #F2EFE8; }
        .buyer-nav__toggle svg { width: 20px; height: 20px; }

        /* ---- Menu ---- */
        .buyer-nav__menu {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-left: auto;
        }

        .buyer-nav__link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 500;
            color: var(--kura-ink-muted);
            text-decoration: none;
            transition: all .18s ease;
            white-space: nowrap;
        }

        .buyer-nav__link svg {
            width: 16px;
            height: 16px;
            stroke-width: 1.7;
        }

        .buyer-nav__link:hover {
            background: rgba(28,43,51,.05);
            color: var(--kura-ink);
        }

        .buyer-nav__link.is-active {
            color: var(--kura-ink);
            font-weight: 600;
            background: rgba(184,115,51,.08);
        }

        .buyer-nav__link.is-active svg { color: var(--kura-accent); }

        /* ---- Divider ---- */
        .buyer-nav__divider {
            width: 1px;
            height: 24px;
            background: var(--kura-border);
            margin: 0 8px;
        }

        /* ---- Mode toggle ---- */
        .buyer-nav__mode-form { display: inline-flex; }

        .buyer-mode-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px 7px 12px;
            border: 1px solid transparent;
            border-radius: 999px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all .18s ease;
            white-space: nowrap;
            line-height: 1;
        }

        .buyer-mode-btn svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }

        .buyer-mode-btn__label {
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            opacity: .7;
        }

        .buyer-mode-btn__value {
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: .08em;
        }

        .buyer-mode-btn--eceran {
            background: #E8EFF7;
            border-color: rgba(23,54,93,.15);
            color: #17365D;
        }

        .buyer-mode-btn--eceran:hover {
            background: #D9E5F3;
            border-color: rgba(23,54,93,.25);
        }

        .buyer-mode-btn--grosir {
            background: var(--kura-accent-soft);
            border-color: rgba(184,115,51,.25);
            color: #7E4E1B;
        }

        .buyer-mode-btn--grosir:hover {
            background: #EBD9C5;
            border-color: rgba(184,115,51,.4);
        }

        /* ---- Profile avatar ---- */
        .buyer-nav__profile {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 3px;
            border-radius: 50%;
            background: var(--kura-surface);
            border: 1px solid var(--kura-border);
            transition: all .18s ease;
            margin: 0 4px;
            text-decoration: none;
        }

        .buyer-nav__profile:hover {
            border-color: var(--kura-accent);
            box-shadow: 0 0 0 3px rgba(184,115,51,.12);
        }

        .buyer-nav__profile.is-active {
            border-color: var(--kura-accent);
        }

        .buyer-nav__avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            overflow: hidden;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #E8EFF7 0%, #D4E0F0 100%);
            color: #17365D;
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: -.02em;
            flex-shrink: 0;
        }

        .buyer-nav__avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* ---- Icon buttons ---- */
        .buyer-nav__icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            padding: 0;
            background: transparent;
            border: 1px solid transparent;
            border-radius: 10px;
            color: var(--kura-ink-muted);
            cursor: pointer;
            text-decoration: none;
            transition: all .18s ease;
            flex-shrink: 0;
            position: relative;
        }

        .buyer-nav__icon-btn svg { width: 18px; height: 18px; }

        .buyer-nav__icon-btn:hover {
            background: rgba(28,43,51,.05);
            color: var(--kura-ink);
        }

        .buyer-nav__icon-btn.is-active {
            background: rgba(184,115,51,.1);
            color: var(--kura-accent);
        }

        .buyer-nav__icon-btn--danger:hover {
            background: #FBEDEB;
            color: #B4453A;
        }

        /* ---- Cart badge (opsional, aktif jika ada $cartCount global) ---- */
        .buyer-nav__cart-badge {
            position: absolute;
            top: 5px;
            right: 5px;
            min-width: 16px;
            height: 16px;
            padding: 0 4px;
            background: var(--kura-accent);
            color: #fff;
            border-radius: 999px;
            font-size: 9.5px;
            font-weight: 700;
            display: grid;
            place-items: center;
            line-height: 1;
            font-feature-settings: "tnum";
            box-shadow: 0 0 0 2px rgba(247,245,241,.92);
        }

        /* ============ MODE STRIP ============ */
        .buyer-mode-strip {
            border-bottom: 1px solid var(--kura-border);
            position: relative;
            overflow: hidden;
        }

        .buyer-mode-strip--eceran {
            background: linear-gradient(90deg, rgba(232,239,247,.6) 0%, rgba(232,239,247,.2) 100%);
        }

        .buyer-mode-strip--grosir {
            background: linear-gradient(90deg, rgba(243,230,218,.7) 0%, rgba(243,230,218,.25) 100%);
        }

        .buyer-mode-strip__inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 10px 28px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12.5px;
            color: var(--kura-ink-muted);
            flex-wrap: wrap;
        }

        .buyer-mode-strip__icon {
            display: grid;
            place-items: center;
            width: 22px;
            height: 22px;
            border-radius: 6px;
            flex-shrink: 0;
        }

        .buyer-mode-strip--eceran .buyer-mode-strip__icon {
            background: rgba(23,54,93,.12);
            color: #17365D;
        }

        .buyer-mode-strip--grosir .buyer-mode-strip__icon {
            background: rgba(184,115,51,.18);
            color: #7E4E1B;
        }

        .buyer-mode-strip__icon svg { width: 12px; height: 12px; }

        .buyer-mode-strip__label {
            font-weight: 700;
            color: var(--kura-ink);
            letter-spacing: .01em;
        }

        .buyer-mode-strip--grosir .buyer-mode-strip__label { color: #7E4E1B; }
        .buyer-mode-strip--eceran .buyer-mode-strip__label { color: #17365D; }

        .buyer-mode-strip__desc {
            color: var(--kura-ink-muted);
        }

        /* ============ MAIN CONTENT ============ */
        .buyer-main {
            flex: 1;
            padding: 0;
        }

        /* ============ TOAST NOTIFICATION ============ */
        .buyer-toast {
            position: fixed;
            top: 88px;
            right: 24px;
            z-index: 1040;
            max-width: 400px;
            background: var(--kura-surface);
            border: 1px solid var(--kura-border);
            border-left: 3px solid #2F6B4F;
            border-radius: 12px;
            padding: 14px 16px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            box-shadow: 0 4px 16px rgba(28,43,51,.1), 0 12px 40px rgba(28,43,51,.08);
            animation: slideIn .35s cubic-bezier(.2,.8,.2,1);
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(20px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        .buyer-toast__icon {
            flex-shrink: 0;
            width: 20px;
            height: 20px;
            margin-top: 1px;
            color: #2F6B4F;
        }

        .buyer-toast__icon svg { width: 20px; height: 20px; }

        .buyer-toast__body {
            flex: 1;
            font-size: 13.5px;
            color: var(--kura-ink);
            line-height: 1.5;
        }

        .buyer-toast__close {
            flex-shrink: 0;
            width: 22px;
            height: 22px;
            display: grid;
            place-items: center;
            background: transparent;
            border: none;
            color: var(--kura-ink-muted);
            cursor: pointer;
            border-radius: 5px;
            opacity: .6;
            transition: opacity .15s ease;
        }

        .buyer-toast__close:hover { opacity: 1; }
        .buyer-toast__close svg { width: 13px; height: 13px; }

        /* ============ BACKDROP (mobile) ============ */
        .buyer-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(28,43,51,.45);
            z-index: 1025;
            opacity: 0;
            pointer-events: none;
            transition: opacity .2s ease;
        }

        body.nav-open .buyer-backdrop {
            opacity: 1;
            pointer-events: auto;
        }

        /* ============ FOOTER ============ */
        .buyer-footer {
            margin-top: 64px;
            background: linear-gradient(180deg, var(--kura-primary) 0%, var(--kura-primary-dark) 100%);
            color: rgba(255,255,255,.78);
            border-top: 1px solid rgba(255,255,255,.06);
        }

        .buyer-footer__inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 48px 28px 28px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 40px;
        }

        .buyer-footer__brand {
            max-width: 360px;
        }

        .buyer-footer__logo {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: #fff;
            margin-bottom: 14px;
        }

        .buyer-footer__logo .buyer-logo__mark {
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.12);
        }

        .buyer-footer__logo .buyer-logo__name { color: #fff; }
        .buyer-footer__logo .buyer-logo__sub  { color: rgba(255,255,255,.55); }

        .buyer-footer__desc {
            font-size: 13.5px;
            color: rgba(255,255,255,.6);
            line-height: 1.65;
            margin: 0;
        }

        .buyer-footer__col h4 {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: 13px;
            letter-spacing: .02em;
            color: #fff;
            margin: 0 0 14px;
            text-transform: uppercase;
            letter-spacing: .12em;
        }

        .buyer-footer__col ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .buyer-footer__col a {
            color: rgba(255,255,255,.65);
            text-decoration: none;
            font-size: 13px;
            transition: color .15s ease;
        }

        .buyer-footer__col a:hover { color: var(--kura-accent); }

        .buyer-footer__bottom {
            border-top: 1px solid rgba(255,255,255,.08);
            padding-top: 20px;
            margin-top: 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            font-size: 12px;
            color: rgba(255,255,255,.4);
            letter-spacing: .01em;
        }

        /* ============ RESPONSIVE ============ */
        @media (max-width: 1024px) {
            .buyer-nav__inner { padding: 12px 20px; }
            .buyer-nav__link { padding: 8px 10px; font-size: 13px; }
            .buyer-mode-strip__inner { padding: 10px 20px; }
            .buyer-footer__inner { padding: 40px 20px 24px; gap: 32px; grid-template-columns: 1fr 1fr; }
            .buyer-footer__brand { grid-column: 1 / -1; max-width: 100%; }
        }

        @media (max-width: 992px) {
            .buyer-nav__toggle { display: inline-flex; }

            .buyer-nav__menu {
                position: fixed;
                top: 0;
                right: 0;
                bottom: 0;
                width: 320px;
                max-width: 88vw;
                background: var(--kura-surface);
                border-left: 1px solid var(--kura-border);
                flex-direction: column;
                align-items: stretch;
                gap: 4px;
                padding: 88px 20px 24px;
                margin: 0;
                z-index: 1026;
                overflow-y: auto;
                transform: translateX(100%);
                transition: transform .25s cubic-bezier(.2,.8,.2,1);
                box-shadow: -10px 0 40px rgba(0,0,0,.15);
            }

            body.nav-open .buyer-nav__menu {
                transform: translateX(0);
            }

            body.nav-open { overflow: hidden; }

            .buyer-nav__link {
                padding: 12px 14px;
                font-size: 14px;
            }

            .buyer-nav__divider {
                width: 100%;
                height: 1px;
                margin: 12px 0;
            }

            .buyer-nav__mode-form { margin: 4px 0; }

            .buyer-mode-btn {
                width: 100%;
                justify-content: flex-start;
                padding: 12px 16px;
            }

            .buyer-nav__profile {
                align-self: flex-start;
            }

            .buyer-nav__icon-btn {
                width: 100%;
                justify-content: flex-start;
                padding: 10px 14px;
                height: auto;
                gap: 10px;
            }

            .buyer-nav__icon-btn svg { width: 18px; height: 18px; }

            /* Tambahkan label di mobile */
            .buyer-nav__icon-btn::after {
                content: attr(data-label);
                font-size: 14px;
                font-weight: 500;
            }
        }

        @media (max-width: 640px) {
            .buyer-logo__sub { display: none; }
            .buyer-logo__name { font-size: 18px; }
            .buyer-nav__inner { padding: 10px 16px; min-height: 60px; }
            .buyer-mode-strip__inner { padding: 10px 16px; font-size: 11.5px; }
            .buyer-mode-strip__desc { display: none; }
            .buyer-toast { top: 76px; right: 12px; left: 12px; max-width: none; }
            .buyer-footer__inner { padding: 32px 16px 20px; grid-template-columns: 1fr; gap: 28px; }
            .buyer-footer__bottom { font-size: 11px; }
        }

        @media print {
            .buyer-nav,
            .buyer-mode-strip,
            .buyer-footer,
            .buyer-toast,
            .buyer-backdrop { display: none !important; }
            body.buyer-layout { background: #fff; }
        }
    </style>

    @stack('styles')
</head>

<body class="buyer-layout">

    @php
        $modeBelanja = session('jenis_pembelian');
        $userName    = auth()->check() ? auth()->user()->name : null;
        $userInitial = $userName ? mb_substr($userName, 0, 1) : '?';
    @endphp

    {{-- Backdrop mobile --}}
    <div class="buyer-backdrop" id="buyerBackdrop" aria-hidden="true"></div>

    {{-- ============ MODE STRIP (announcement) ============ --}}
    @if($modeBelanja)
        <div class="buyer-mode-strip buyer-mode-strip--{{ $modeBelanja }}">
            <div class="buyer-mode-strip__inner">
                <span class="buyer-mode-strip__icon" aria-hidden="true">
                    @if($modeBelanja === 'grosir')
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                            <path d="M3 7v10l9 4 9-4V7"/>
                        </svg>
                    @else
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3h2l2.5 12.5a2 2 0 0 0 2 1.5h7a2 2 0 0 0 2-1.6L20 8H6"/>
                            <circle cx="9" cy="20" r="1.5"/>
                            <circle cx="17" cy="20" r="1.5"/>
                        </svg>
                    @endif
                </span>
                <span class="buyer-mode-strip__label">
                    Mode {{ strtoupper($modeBelanja) }} aktif
                </span>
                <span class="buyer-mode-strip__desc">
                    @if($modeBelanja === 'grosir')
                        — Harga khusus pembelian dalam jumlah besar
                    @else
                        — Harga eceran berlaku untuk pembelian satuan
                    @endif
                </span>
            </div>
        </div>
    @endif

    {{-- ============ NAVBAR ============ --}}
    <nav class="buyer-nav" id="buyerNav">
        <div class="buyer-nav__inner">

            {{-- Logo --}}
            <a href="{{ route('pembeli.home') }}" class="buyer-logo">
                <span class="buyer-logo__mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <rect x="1.5"   y="4"    width="6.5" height="4.5" rx="0.8"/>
                        <rect x="8.75"  y="4"    width="6.5" height="4.5" rx="0.8"/>
                        <rect x="16"    y="4"    width="6.5" height="4.5" rx="0.8"/>
                        <rect x="5"     y="9.5"  width="6.5" height="4.5" rx="0.8"/>
                        <rect x="12.25" y="9.5"  width="6.5" height="4.5" rx="0.8"/>
                        <rect x="1.5"   y="15"   width="6.5" height="4.5" rx="0.8"/>
                        <rect x="8.75"  y="15"   width="6.5" height="4.5" rx="0.8"/>
                        <rect x="16"    y="15"   width="6.5" height="4.5" rx="0.8"/>
                    </svg>
                </span>
                <span class="buyer-logo__text">
                    <span class="buyer-logo__name">Kura</span>
                    <span class="buyer-logo__sub">Kulim Sejahtera</span>
                </span>
            </a>

            {{-- Mobile toggle --}}
            <button type="button"
                    class="buyer-nav__toggle"
                    id="buyerToggle"
                    aria-label="Buka menu"
                    aria-controls="buyerMenu">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="3" y1="6"  x2="21" y2="6"/>
                    <line x1="3" y1="12" x2="21" y2="12"/>
                    <line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>

            {{-- Menu --}}
            <div class="buyer-nav__menu" id="buyerMenu">

                {{-- Beranda --}}
                <a href="{{ route('pembeli.home') }}"
                   class="buyer-nav__link {{ request()->routeIs('pembeli.home') ? 'is-active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 11l9-8 9 8"/>
                        <path d="M5 9.5V21h14V9.5"/>
                        <path d="M10 21v-6h4v6"/>
                    </svg>
                    Beranda
                </a>

                {{-- Produk --}}
                <a href="{{ url('/pembeli/produk') }}"
                   class="buyer-nav__link {{ request()->is('pembeli/produk*') ? 'is-active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                        <path d="M3 7v10l9 4 9-4V7"/>
                        <path d="M12 11v10"/>
                    </svg>
                    Produk
                </a>

                {{-- Pesanan Saya --}}
                <a href="{{ route('pembeli.riwayat') }}"
                   class="buyer-nav__link {{ request()->routeIs('pembeli.riwayat*') ? 'is-active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                        <path d="M9 8h6"/>
                        <path d="M9 12h6"/>
                        <path d="M9 16h4"/>
                    </svg>
                    Pesanan Saya
                </a>

                <span class="buyer-nav__divider"></span>

                {{-- Mode toggle --}}
                @if($modeBelanja)
                    <form action="{{ route('pembeli.pilih-jenis-pembelian') }}"
                          method="POST"
                          class="buyer-nav__mode-form"
                          onsubmit="return confirm('Apakah kamu yakin ingin mengganti mode belanja?')">
                        @csrf
                        <input type="hidden" name="jenis_pembelian"
                               value="{{ $modeBelanja === 'grosir' ? 'eceran' : 'grosir' }}">

                        <button type="submit" class="buyer-mode-btn buyer-mode-btn--{{ $modeBelanja }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                @if($modeBelanja === 'grosir')
                                    <rect x="3" y="8" width="18" height="8" rx="4" fill="currentColor"/>
                                    <circle cx="15" cy="12" r="3" fill="#fff"/>
                                @else
                                    <rect x="3" y="8" width="18" height="8" rx="4" stroke-width="2"/>
                                    <circle cx="9" cy="12" r="3" fill="currentColor"/>
                                @endif
                            </svg>
                            <span class="buyer-mode-btn__label">Mode</span>
                            <span class="buyer-mode-btn__value">{{ strtoupper($modeBelanja) }}</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('pembeli.home') }}" class="buyer-mode-btn buyer-mode-btn--eceran" style="text-decoration:none">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 8v4l3 2"/>
                        </svg>
                        <span class="buyer-mode-btn__label">Pilih</span>
                        <span class="buyer-mode-btn__value">MODE</span>
                    </a>
                @endif

                {{-- Profile --}}
                <a href="{{ route('pembeli.profil') }}"
                   class="buyer-nav__profile {{ request()->routeIs('pembeli.profil*') ? 'is-active' : '' }}"
                   aria-label="Profil Saya">
                    <span class="buyer-nav__avatar" aria-hidden="true">
                        @if(auth()->check() && auth()->user()->foto_profil)
                            <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" alt="Foto {{ $userName }}">
                        @else
                            {{ $userInitial }}
                        @endif
                    </span>
                </a>

                {{-- Cart --}}
                <a href="{{ route('pembeli.keranjang') }}"
                   class="buyer-nav__icon-btn {{ request()->routeIs('pembeli.keranjang') ? 'is-active' : '' }}"
                   data-label="Keranjang"
                   aria-label="Keranjang">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 3h2l2.5 12.5a2 2 0 0 0 2 1.5h7a2 2 0 0 0 2-1.6L20 8H6"/>
                        <circle cx="9" cy="20" r="1.5"/>
                        <circle cx="17" cy="20" r="1.5"/>
                    </svg>
                    {{-- @if(isset($cartCount) && $cartCount > 0)
                        <span class="buyer-nav__cart-badge">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
                    @endif --}}
                </a>

                {{-- Logout --}}
                <form action="{{ route('logout') }}" method="POST" style="display:contents">
                    @csrf
                    <button type="submit"
                            class="buyer-nav__icon-btn buyer-nav__icon-btn--danger"
                            data-label="Logout"
                            aria-label="Logout">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h4"/>
                            <path d="M16 8l4 4-4 4"/>
                            <path d="M20 12H9"/>
                        </svg>
                    </button>
                </form>

            </div>
        </div>
    </nav>

    {{-- ============ TOAST SUCCESS ============ --}}
    @if(session('success'))
        <div class="buyer-toast" id="buyerToast" role="status">
            <span class="buyer-toast__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M8.5 12.5l2.5 2.5 4.5-5"/>
                </svg>
            </span>
            <div class="buyer-toast__body">{{ session('success') }}</div>
            <button type="button" class="buyer-toast__close" aria-label="Tutup" onclick="document.getElementById('buyerToast')?.remove()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6L6 18"/>
                    <path d="M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif

    {{-- ============ CONTENT ============ --}}
    <main class="buyer-main">
        @yield('content')
    </main>

    {{-- ============ FOOTER ============ --}}
    <footer class="buyer-footer">
        <div class="buyer-footer__inner">

            <div class="buyer-footer__brand">
                <a href="{{ route('pembeli.home') }}" class="buyer-footer__logo">
                    <span class="buyer-logo__mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <rect x="1.5"   y="4"    width="6.5" height="4.5" rx="0.8"/>
                            <rect x="8.75"  y="4"    width="6.5" height="4.5" rx="0.8"/>
                            <rect x="16"    y="4"    width="6.5" height="4.5" rx="0.8"/>
                            <rect x="5"     y="9.5"  width="6.5" height="4.5" rx="0.8"/>
                            <rect x="12.25" y="9.5"  width="6.5" height="4.5" rx="0.8"/>
                            <rect x="1.5"   y="15"   width="6.5" height="4.5" rx="0.8"/>
                            <rect x="8.75"  y="15"   width="6.5" height="4.5" rx="0.8"/>
                            <rect x="16"    y="15"   width="6.5" height="4.5" rx="0.8"/>
                        </svg>
                    </span>
                    <span class="buyer-logo__text">
                        <span class="buyer-logo__name">Kura</span>
                        <span class="buyer-logo__sub">Kulim Sejahtera</span>
                    </span>
                </a>
                <p class="buyer-footer__desc">
                    Material bangunan terkurasi untuk proyek yang serius. Melayani kontraktor dan pemilik rumah dengan standar kualitas terbaik.
                </p>
            </div>

            <div class="buyer-footer__col">
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="{{ route('pembeli.home') }}">Beranda</a></li>
                    <li><a href="{{ url('/pembeli/produk') }}">Katalog Produk</a></li>
                    <li><a href="{{ route('pembeli.riwayat') }}">Pesanan Saya</a></li>
                    <li><a href="{{ route('pembeli.keranjang') }}">Keranjang</a></li>
                </ul>
            </div>

            <div class="buyer-footer__col">
                <h4>Akun</h4>
                <ul>
                    <li><a href="{{ route('pembeli.profil') }}">Profil Saya</a></li>
                    <li><a href="{{ route('pembeli.riwayat') }}">Riwayat Pesanan</a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" style="display:inline">
                            @csrf
                            <a href="#" onclick="this.closest('form').submit(); return false;">Logout</a>
                        </form>
                    </li>
                </ul>
            </div>

        </div>

        <div class="buyer-footer__inner" style="padding-top:0; padding-bottom:24px; grid-template-columns:1fr; gap:0;">
            <div class="buyer-footer__bottom">
                <span>© {{ date('Y') }} Kulim Sejahtera. All rights reserved.</span>
                <span>Material bangunan terkurasi · Sejak 2020</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

    <script>
        (function () {
            var toggle   = document.getElementById('buyerToggle');
            var menu     = document.getElementById('buyerMenu');
            var backdrop = document.getElementById('buyerBackdrop');

            if (!toggle || !menu) return;

            function closeNav() { document.body.classList.remove('nav-open'); }

            toggle.addEventListener('click', function () {
                document.body.classList.toggle('nav-open');
            });

            if (backdrop) {
                backdrop.addEventListener('click', closeNav);
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeNav();
            });

            menu.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', closeNav);
            });
        })();

        // Auto-dismiss toast after 5 detik
        (function () {
            var toast = document.getElementById('buyerToast');
            if (!toast) return;
            setTimeout(function () {
                toast.style.transition = 'opacity .3s ease, transform .3s ease';
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(20px)';
                setTimeout(function () { toast.remove(); }, 300);
            }, 5000);
        })();
    </script>

</body>
</html>
