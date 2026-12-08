<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — Kura · Kulim Sejahtera</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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
            --kura-danger-soft:   #FBEDEB;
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

        body {
            background: var(--kura-canvas);
            min-height: 100vh;
            line-height: 1.6;
        }

        /* ============ LAYOUT ============ */
        .kura-auth {
            display: grid;
            grid-template-columns: minmax(380px, 44%) 1fr;
            min-height: 100vh;
        }

        /* ============ BRAND PANEL ============ */
        .kura-auth__brand {
            position: relative;
            background: linear-gradient(160deg, #1A3B63 0%, var(--kura-primary) 42%, var(--kura-primary-dark) 100%);
            color: #fff;
            padding: 44px 52px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .kura-auth__brand::before {
            content: "";
            position: absolute;
            top: -25%;
            right: -20%;
            width: 65%;
            height: 65%;
            background: radial-gradient(circle, rgba(184,115,51,.28), transparent 65%);
            pointer-events: none;
        }

        .kura-auth__brand::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M0 20H40M20 0V40' stroke='white' stroke-opacity='0.045' stroke-width='1'/></svg>");
            pointer-events: none;
        }

        .kura-auth__brand > * { position: relative; z-index: 1; }

        /* ---- Logo ---- */
        .kura-logo {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
            color: #fff;
        }

        .kura-logo__mark {
            display: grid;
            place-items: center;
            width: 46px;
            height: 46px;
            border-radius: 10px;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.14);
            color: #fff;
            flex-shrink: 0;
        }

        .kura-logo__mark svg {
            width: 26px;
            height: 26px;
        }

        .kura-logo__text {
            display: flex;
            flex-direction: column;
            line-height: 1;
        }

        .kura-logo__name {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: 22px;
            letter-spacing: -.02em;
            color: #fff;
        }

        .kura-logo__sub {
            font-size: 10.5px;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: rgba(255,255,255,.7);
            margin-top: 6px;
            font-weight: 500;
        }

        /* ---- Body ---- */
        .kura-brand__body {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            margin: 56px 0;
            max-width: 460px;
        }

        .kura-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .16em;
            color: rgba(255,255,255,.75);
            margin: 0 0 22px;
        }

        .kura-eyebrow::before {
            content: "";
            display: inline-block;
            width: 24px;
            height: 1px;
            background: var(--kura-accent);
        }

        .kura-brand__title {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 500;
            font-size: clamp(2rem, 2.8vw, 2.65rem);
            line-height: 1.1;
            letter-spacing: -.03em;
            margin: 0 0 20px;
            color: #fff;
        }

        .kura-brand__desc {
            font-size: 15px;
            line-height: 1.7;
            color: rgba(255,255,255,.72);
            margin: 0 0 40px;
            max-width: 400px;
        }

        .kura-features {
            list-style: none;
            padding: 32px 0 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 18px;
            border-top: 1px solid rgba(255,255,255,.1);
        }

        .kura-features li {
            display: flex;
            gap: 14px;
            align-items: flex-start;
        }

        .kura-features__icon {
            flex-shrink: 0;
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.1);
            color: var(--kura-accent);
        }

        .kura-features__icon svg {
            width: 18px;
            height: 18px;
        }

        .kura-features strong {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 2px;
        }

        .kura-features span {
            font-size: 13px;
            color: rgba(255,255,255,.65);
            line-height: 1.5;
        }

        .kura-brand__footer {
            display: flex;
            justify-content: space-between;
            font-size: 10.5px;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: rgba(255,255,255,.42);
            padding-top: 22px;
            border-top: 1px solid rgba(255,255,255,.08);
            gap: 16px;
            flex-wrap: wrap;
            font-weight: 500;
        }

        /* ============ FORM PANEL ============ */
        .kura-auth__panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 56px 32px;
            background: var(--kura-canvas);
        }

        .kura-panel__inner {
            width: 100%;
            max-width: 440px;
        }

        .kura-mobile-logo {
            display: none;
            justify-content: center;
            margin-bottom: 36px;
        }

        .kura-mobile-logo .kura-logo__mark {
            background: var(--kura-primary);
            border-color: var(--kura-primary);
        }

        .kura-mobile-logo .kura-logo__name { color: var(--kura-ink); }
        .kura-mobile-logo .kura-logo__sub  { color: var(--kura-ink-muted); }

        .kura-panel__header { margin-bottom: 32px; }

        .kura-panel__header h2 {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: 32px;
            letter-spacing: -.02em;
            margin: 0 0 8px;
            color: var(--kura-ink);
        }

        .kura-panel__header p {
            font-size: 14.5px;
            color: var(--kura-ink-muted);
            margin: 0;
            line-height: 1.6;
        }

        /* ---- Alert ---- */
        .kura-alert {
            display: flex;
            gap: 12px;
            padding: 14px 16px;
            background: var(--kura-danger-soft);
            border: 1px solid rgba(180,69,58,.18);
            border-radius: var(--kura-radius);
            margin-bottom: 24px;
            color: var(--kura-danger);
        }

        .kura-alert__icon {
            flex-shrink: 0;
            width: 20px;
            height: 20px;
            margin-top: 2px;
        }

        .kura-alert__icon svg { width: 20px; height: 20px; }

        .kura-alert__body strong {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--kura-danger);
        }

        .kura-alert__body ul {
            margin: 0;
            padding-left: 18px;
            font-size: 13px;
            line-height: 1.55;
        }

        /* ---- Form fields ---- */
        .kura-form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .kura-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .kura-field label {
            font-size: 11.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: var(--kura-ink);
        }

        .kura-input {
            position: relative;
            display: flex;
            align-items: center;
            background: var(--kura-surface);
            border: 1px solid var(--kura-border);
            border-radius: var(--kura-radius);
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .kura-input:focus-within {
            border-color: var(--kura-primary);
            box-shadow: 0 0 0 4px rgba(23,54,93,.08);
        }

        .kura-input__icon {
            display: grid;
            place-items: center;
            width: 46px;
            color: var(--kura-ink-muted);
            flex-shrink: 0;
        }

        .kura-input__icon svg { width: 18px; height: 18px; }

        .kura-input input {
            flex: 1;
            border: none;
            background: transparent;
            padding: 14px 14px 14px 0;
            font-size: 15px;
            color: var(--kura-ink);
            outline: none;
            font-family: inherit;
            min-width: 0;
        }

        .kura-input input::placeholder { color: #A8B0B8; }

        .kura-input__toggle {
            border: none;
            background: transparent;
            color: var(--kura-ink-muted);
            padding: 0 14px;
            height: 44px;
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: color .15s ease;
            border-radius: 0 var(--kura-radius) var(--kura-radius) 0;
        }

        .kura-input__toggle:hover { color: var(--kura-ink); }
        .kura-input__toggle svg { width: 18px; height: 18px; }

        .kura-input__toggle .eye-slash {
            transition: opacity .15s ease;
            opacity: 1;
        }

        .kura-input__toggle.is-visible .eye-slash { opacity: 0; }
        .kura-input__toggle.is-visible { color: var(--kura-accent); }

        .kura-hint {
            font-size: 12px;
            color: var(--kura-ink-muted);
            margin: 0;
            padding-left: 2px;
        }

        /* ---- Submit ---- */
        .kura-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 8px;
            padding: 14px 20px;
            background: var(--kura-primary);
            color: #fff;
            border: none;
            border-radius: var(--kura-radius);
            font-size: 15px;
            font-weight: 600;
            font-family: inherit;
            letter-spacing: .01em;
            cursor: pointer;
            transition: background .18s ease, transform .12s ease, box-shadow .18s ease;
            box-shadow: var(--kura-shadow-sm);
        }

        .kura-submit:hover {
            background: var(--kura-primary-dark);
            transform: translateY(-1px);
            box-shadow: var(--kura-shadow);
        }

        .kura-submit:active { transform: translateY(0); }

        .kura-submit svg {
            width: 16px;
            height: 16px;
            transition: transform .2s ease;
        }

        .kura-submit:hover svg { transform: translateX(3px); }

        /* ---- Divider & footnote ---- */
        .kura-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 26px 0 20px;
            color: var(--kura-ink-muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .14em;
            font-weight: 500;
        }

        .kura-divider::before,
        .kura-divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: var(--kura-border);
        }

        .kura-footnote {
            text-align: center;
            font-size: 14px;
            color: var(--kura-ink-muted);
            margin: 0;
        }

        .kura-footnote a {
            color: var(--kura-primary);
            font-weight: 600;
            text-decoration: none;
            border-bottom: 1px solid rgba(23,54,93,.25);
            padding-bottom: 1px;
            transition: color .15s ease, border-color .15s ease;
        }

        .kura-footnote a:hover {
            color: var(--kura-accent);
            border-color: var(--kura-accent);
        }

        /* ============ RESPONSIVE ============ */
        @media (max-width: 992px) {
            .kura-auth { grid-template-columns: 1fr; }
            .kura-auth__brand { display: none; }
            .kura-mobile-logo { display: flex; }
            .kura-auth__panel { padding: 32px 20px; }
        }

        @media (max-width: 480px) {
            .kura-panel__header h2 { font-size: 26px; }
            .kura-auth__panel { padding: 24px 16px; }
            .kura-mobile-logo { margin-bottom: 28px; }
        }
    </style>
</head>
<body>

<div class="kura-auth">

    {{-- ============ BRAND PANEL ============ --}}
    <aside class="kura-auth__brand">

        <a href="{{ url('/') }}" class="kura-logo">
            <span class="kura-logo__mark" aria-hidden="true">
                {{-- Brick-pattern logo --}}
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <rect x="1.5"  y="4"    width="6.5" height="4.5" rx="0.8"/>
                    <rect x="8.75" y="4"    width="6.5" height="4.5" rx="0.8"/>
                    <rect x="16"   y="4"    width="6.5" height="4.5" rx="0.8"/>
                    <rect x="5"    y="9.5"  width="6.5" height="4.5" rx="0.8"/>
                    <rect x="12.25" y="9.5" width="6.5" height="4.5" rx="0.8"/>
                    <rect x="1.5"  y="15"   width="6.5" height="4.5" rx="0.8"/>
                    <rect x="8.75" y="15"   width="6.5" height="4.5" rx="0.8"/>
                    <rect x="16"   y="15"   width="6.5" height="4.5" rx="0.8"/>
                </svg>
            </span>
            <span class="kura-logo__text">
                <span class="kura-logo__name">Kura</span>
                <span class="kura-logo__sub">Kulim Sejahtera</span>
            </span>
        </a>

        <div class="kura-brand__body">
            <p class="kura-eyebrow">Material Bangunan Terkurasi</p>
            <h1 class="kura-brand__title">Bangun setiap detail dengan material pilihan.</h1>
            <p class="kura-brand__desc">
                Dari semen dan besi hingga finishing premium — Kura menyediakan material yang tepat untuk proyek yang serius.
            </p>

            <ul class="kura-features">
                <li>
                    <span class="kura-features__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3l9 5-9 5-9-5 9-5z"/>
                            <path d="M3 12l9 5 9-5"/>
                            <path d="M3 16l9 5 9-5"/>
                        </svg>
                    </span>
                    <div>
                        <strong>Material terkurasi</strong>
                        <span>Standar kualitas untuk setiap kategori</span>
                    </div>
                </li>
                <li>
                    <span class="kura-features__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 7h11v10H3z"/>
                            <path d="M14 10h4l3 4v3h-7"/>
                            <circle cx="7.5"  cy="17.5" r="1.8"/>
                            <circle cx="17.5" cy="17.5" r="1.8"/>
                        </svg>
                    </span>
                    <div>
                        <strong>Pengiriman terjadwal</strong>
                        <span>Antar ke lokasi proyek, tepat waktu</span>
                    </div>
                </li>
                <li>
                    <span class="kura-features__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 12V4h8l10 10-8 8L3 12z"/>
                            <circle cx="8" cy="8" r="1.5"/>
                        </svg>
                    </span>
                    <div>
                        <strong>Harga transparan</strong>
                        <span>Tanpa biaya tersembunyi</span>
                    </div>
                </li>
            </ul>
        </div>

        <div class="kura-brand__footer">
            <span>© {{ date('Y') }} Kulim Sejahtera</span>
            <span>Dipercaya kontraktor &amp; pemilik rumah</span>
        </div>
    </aside>

    {{-- ============ FORM PANEL ============ --}}
    <main class="kura-auth__panel">
        <div class="kura-panel__inner">

            {{-- Mobile logo --}}
            <div class="kura-mobile-logo">
                <a href="{{ url('/') }}" class="kura-logo">
                    <span class="kura-logo__mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <rect x="1.5"  y="4"    width="6.5" height="4.5" rx="0.8"/>
                            <rect x="8.75" y="4"    width="6.5" height="4.5" rx="0.8"/>
                            <rect x="16"   y="4"    width="6.5" height="4.5" rx="0.8"/>
                            <rect x="5"    y="9.5"  width="6.5" height="4.5" rx="0.8"/>
                            <rect x="12.25" y="9.5" width="6.5" height="4.5" rx="0.8"/>
                            <rect x="1.5"  y="15"   width="6.5" height="4.5" rx="0.8"/>
                            <rect x="8.75" y="15"   width="6.5" height="4.5" rx="0.8"/>
                            <rect x="16"   y="15"   width="6.5" height="4.5" rx="0.8"/>
                        </svg>
                    </span>
                    <span class="kura-logo__text">
                        <span class="kura-logo__name">Kura</span>
                        <span class="kura-logo__sub">Kulim Sejahtera</span>
                    </span>
                </a>
            </div>

            <header class="kura-panel__header">
                <h2>Buat Akun</h2>
                <p>Daftar sebagai pelanggan untuk mulai memesan material.</p>
            </header>

            {{-- Pesan Error --}}
            @if ($errors->any())
                <div class="kura-alert" role="alert">
                    <span class="kura-alert__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 4l10 16H2L12 4z"/>
                            <path d="M12 10v4"/>
                            <circle cx="12" cy="17.2" r="0.6" fill="currentColor"/>
                        </svg>
                    </span>
                    <div class="kura-alert__body">
                        <strong>Periksa kembali isian Anda</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('register.process') }}" method="POST" class="kura-form">
                @csrf

                {{-- Nama --}}
                <div class="kura-field">
                    <label for="name">Nama Lengkap</label>
                    <div class="kura-input">
                        <span class="kura-input__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M4 20c0-4 4-7 8-7s8 3 8 7"/>
                            </svg>
                        </span>
                        <input type="text"
                               id="name"
                               name="name"
                               placeholder="Mis. Budi Santoso"
                               value="{{ old('name') }}"
                               autocomplete="name"
                               required>
                    </div>
                </div>

                {{-- Email --}}
                <div class="kura-field">
                    <label for="email">Email</label>
                    <div class="kura-input">
                        <span class="kura-input__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2.5"/>
                                <path d="M3 8l9 6 9-6"/>
                            </svg>
                        </span>
                        <input type="email"
                               id="email"
                               name="email"
                               placeholder="nama@email.com"
                               value="{{ old('email') }}"
                               autocomplete="email"
                               required>
                    </div>
                </div>

                {{-- Password --}}
                <div class="kura-field">
                    <label for="password">Password</label>
                    <div class="kura-input">
                        <span class="kura-input__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="11" width="16" height="10" rx="2.5"/>
                                <path d="M8 11V8a4 4 0 0 1 8 0v3"/>
                            </svg>
                        </span>
                        <input type="password"
                               id="password"
                               name="password"
                               placeholder="Minimal 8 karakter"
                               autocomplete="new-password"
                               required>
                        <button type="button"
                                class="kura-input__toggle"
                                data-toggle-password
                                aria-label="Tampilkan password">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                                <line class="eye-slash" x1="3" y1="3" x2="21" y2="21"/>
                            </svg>
                        </button>
                    </div>
                    <p class="kura-hint">Gunakan kombinasi huruf, angka, dan simbol.</p>
                </div>

                {{-- Konfirmasi Password --}}
                <div class="kura-field">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <div class="kura-input">
                        <span class="kura-input__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3l8 3v5c0 5-4 8.5-8 10-4-1.5-8-5-8-10V6l8-3z"/>
                                <path d="M9 12.5l2 2 4-4"/>
                            </svg>
                        </span>
                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               placeholder="Ulangi password"
                               autocomplete="new-password"
                               required>
                        <button type="button"
                                class="kura-input__toggle"
                                data-toggle-password
                                aria-label="Tampilkan password">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                                <line class="eye-slash" x1="3" y1="3" x2="21" y2="21"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="kura-submit">
                    <span>Daftar Sekarang</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14"/>
                        <path d="M13 6l6 6-6 6"/>
                    </svg>
                </button>
            </form>

            <div class="kura-divider"><span>atau</span></div>

            <p class="kura-footnote">
                Sudah memiliki akun?
                <a href="{{ route('login') }}">Login di sini</a>
            </p>

        </div>
    </main>

</div>

<script>
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = btn.parentElement.querySelector('input');
            var show  = input.type === 'password';

            input.type = show ? 'text' : 'password';
            btn.classList.toggle('is-visible', show);
            btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });
</script>

</body>
</html>
