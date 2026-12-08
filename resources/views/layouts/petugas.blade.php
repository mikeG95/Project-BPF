```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Petugas') - Kura · Kulim Sejahtera</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/toko.css') }}" rel="stylesheet">

    <style>
        :root {
            --kura-ink: #1C2B33;
            --kura-ink-muted: #5D6C7B;
            --kura-canvas: #F7F5F1;
            --kura-surface: #FFFFFF;
            --kura-border: #E4E0D9;
            --kura-primary: #17365D;
            --kura-primary-dark: #12283F;
            --kura-accent: #B87333;
            --kura-accent-soft: #F3E6DA;
            --kura-danger: #B4453A;
            --kura-radius: 12px;
            --kura-shadow-sm: 0 1px 2px rgba(28,43,51,.05);
            --kura-shadow: 0 1px 2px rgba(28,43,51,.04), 0 8px 24px rgba(28,43,51,.06);
            --petugas-sidebar-w: 264px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: var(--kura-ink);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body.petugas-layout {
            min-height: 100vh;
            background: var(--kura-canvas);
            line-height: 1.55;
        }

        /* SIDEBAR */
        .petugas-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--petugas-sidebar-w);
            height: 100vh;
            padding: 26px 18px 20px;
            background: linear-gradient(180deg, #142D4D 0%, var(--kura-primary-dark) 100%);
            color: rgba(255,255,255,.85);
            overflow-y: auto;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform .25s cubic-bezier(.2,.8,.2,1);
        }

        .petugas-sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .petugas-sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,.12);
            border-radius: 3px;
        }

        /* BRAND */
        .petugas-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px;
            margin-bottom: 22px;
            text-decoration: none;
        }

        .petugas-brand__mark {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.14);
            color: var(--kura-accent);
            flex-shrink: 0;
        }

        .petugas-brand__mark svg {
            width: 24px;
            height: 24px;
        }

        .petugas-brand__text {
            display: flex;
            flex-direction: column;
            line-height: 1;
            min-width: 0;
        }

        .petugas-brand__name {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: 21px;
            letter-spacing: -.02em;
            color: #fff;
        }

        .petugas-brand__sub {
            font-size: 10px;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: rgba(255,255,255,.55);
            margin-top: 6px;
            font-weight: 500;
        }

        /* ROLE */
        .petugas-role {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 12px 6px 10px;
            margin: 0 8px 22px;
            background: rgba(184,115,51,.14);
            border: 1px solid rgba(184,115,51,.28);
            border-radius: 999px;
            color: var(--kura-accent);
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: .12em;
            text-transform: uppercase;
            align-self: flex-start;
        }

        .petugas-role svg {
            width: 13px;
            height: 13px;
        }

        /* MENU */
        .petugas-menu {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .petugas-menu__label {
            display: block;
            padding: 0 14px;
            margin: 14px 0 10px;
            font-size: 10.5px;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: rgba(255,255,255,.42);
            font-weight: 600;
        }

        .petugas-nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            color: rgba(255,255,255,.72);
            text-decoration: none;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 500;
            letter-spacing: .005em;
            transition: background .18s ease, color .18s ease;
            position: relative;
            white-space: nowrap;
        }

        .petugas-nav-item svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            stroke-width: 1.7;
        }

        .petugas-nav-item:hover {
            background: rgba(255,255,255,.06);
            color: #fff;
        }

        .petugas-nav-item.active {
            background: rgba(184,115,51,.14);
            color: #fff;
            font-weight: 600;
        }

        .petugas-nav-item.active::before {
            content: "";
            position: absolute;
            left: -18px;
            top: 10px;
            bottom: 10px;
            width: 3px;
            border-radius: 0 3px 3px 0;
            background: var(--kura-accent);
        }

        /* USER CARD */
        .petugas-user {
            margin-top: auto;
            padding-top: 18px;
            border-top: 1px solid rgba(255,255,255,.08);
        }

        .petugas-user__card {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 12px;
            margin: 0 2px 10px;
            border-radius: 10px;
            background: rgba(255,255,255,.04);
        }

        .petugas-user__avatar {
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: rgba(184,115,51,.16);
            color: var(--kura-accent);
            flex-shrink: 0;
        }

        .petugas-user__avatar svg {
            width: 18px;
            height: 18px;
        }

        .petugas-user__info {
            display: flex;
            flex-direction: column;
            min-width: 0;
            line-height: 1.25;
        }

        .petugas-user__name {
            color: #fff;
            font-size: 13.5px;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .petugas-user__role {
            color: rgba(255,255,255,.5);
            font-size: 11.5px;
            margin-top: 2px;
        }

        .petugas-logout {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px;
            background: transparent;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 9px;
            color: rgba(255,255,255,.82);
            font-size: 13px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: all .18s ease;
        }

        .petugas-logout svg {
            width: 16px;
            height: 16px;
        }

        .petugas-logout:hover {
            background: rgba(180,69,58,.18);
            border-color: rgba(180,69,58,.45);
            color: #fff;
        }

        /* MAIN */
        .petugas-main {
            margin-left: var(--petugas-sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* TOPBAR */
        .petugas-topbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(247,245,241,.92);
            backdrop-filter: saturate(180%) blur(12px);
            -webkit-backdrop-filter: saturate(180%) blur(12px);
            border-bottom: 1px solid var(--kura-border);
            padding: 16px 32px;
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .petugas-topbar__heading {
            flex: 1;
            min-width: 0;
        }

        .petugas-topbar__heading h1 {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: 21px;
            letter-spacing: -.01em;
            margin: 0 0 3px;
            color: var(--kura-ink);
            line-height: 1.2;
        }

        .petugas-topbar__heading p {
            font-size: 12.5px;
            color: var(--kura-ink-muted);
            margin: 0;
            line-height: 1.4;
        }

        .petugas-topbar__user {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 5px 5px 16px;
            border-radius: 999px;
            background: var(--kura-surface);
            border: 1px solid var(--kura-border);
            flex-shrink: 0;
        }

        .petugas-topbar__userinfo {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
            max-width: 160px;
        }

        .petugas-topbar__name {
            font-size: 13px;
            font-weight: 600;
            color: var(--kura-ink);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .petugas-topbar__role {
            font-size: 11px;
            color: var(--kura-ink-muted);
            margin-top: 1px;
        }

        .petugas-topbar__avatar {
            display: grid;
            place-items: center;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--kura-primary);
            color: #fff;
            flex-shrink: 0;
        }

        .petugas-topbar__avatar svg {
            width: 18px;
            height: 18px;
        }

        /* CONTENT */
        .petugas-content {
            flex: 1;
            padding: 28px 32px 40px;
        }

        /* MOBILE MENU */
        .petugas-menu-toggle {
            display: none;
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
            transition: background .15s ease;
        }

        .petugas-menu-toggle:hover {
            background: #f2efe8;
        }

        .petugas-menu-toggle svg {
            width: 20px;
            height: 20px;
        }

        /* BACKDROP */
        .petugas-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(28,43,51,.45);
            z-index: 1035;
            opacity: 0;
            pointer-events: none;
            transition: opacity .2s ease;
        }

        body.sidebar-open .petugas-backdrop {
            opacity: 1;
            pointer-events: auto;
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .petugas-sidebar {
                transform: translateX(-100%);
                box-shadow: 0 10px 40px rgba(0,0,0,.28);
            }

            body.sidebar-open .petugas-sidebar {
                transform: translateX(0);
            }

            body.sidebar-open {
                overflow: hidden;
            }

            .petugas-main {
                margin-left: 0;
            }

            .petugas-menu-toggle {
                display: inline-flex;
            }

            .petugas-topbar {
                padding: 14px 20px;
            }

            .petugas-content {
                padding: 20px 20px 32px;
            }
        }

        @media (max-width: 640px) {
            .petugas-topbar__userinfo {
                display: none;
            }

            .petugas-topbar__user {
                padding: 4px;
            }

            .petugas-topbar__heading h1 {
                font-size: 18px;
            }

            .petugas-topbar__heading p {
                display: none;
            }

            .petugas-content {
                padding: 16px 16px 28px;
            }
        }

        /* PRINT */
        @media print {
            .petugas-sidebar,
            .petugas-topbar,
            .petugas-menu-toggle,
            .petugas-backdrop {
                display: none !important;
            }

            .petugas-main {
                margin-left: 0 !important;
            }

            .petugas-content {
                padding: 0 !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="petugas-layout">

{{-- BACKDROP MOBILE --}}
<div class="petugas-backdrop" id="petugasBackdrop" aria-hidden="true"></div>

{{-- SIDEBAR --}}
<aside class="petugas-sidebar no-print" id="petugasSidebar">

    {{-- BRAND --}}
    <a href="{{ route('petugas.dashboard') }}" class="petugas-brand">
        <span class="petugas-brand__mark" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="currentColor">
                <rect x="1.5" y="4" width="6.5" height="4.5" rx="0.8"/>
                <rect x="8.75" y="4" width="6.5" height="4.5" rx="0.8"/>
                <rect x="16" y="4" width="6.5" height="4.5" rx="0.8"/>
                <rect x="5" y="9.5" width="6.5" height="4.5" rx="0.8"/>
                <rect x="12.25" y="9.5" width="6.5" height="4.5" rx="0.8"/>
                <rect x="1.5" y="15" width="6.5" height="4.5" rx="0.8"/>
                <rect x="8.75" y="15" width="6.5" height="4.5" rx="0.8"/>
                <rect x="16" y="15" width="6.5" height="4.5" rx="0.8"/>
            </svg>
        </span>

        <span class="petugas-brand__text">
            <span class="petugas-brand__name">Kura</span>
            <span class="petugas-brand__sub">Kulim Sejahtera</span>
        </span>
    </a>

    {{-- ROLE --}}
    <span class="petugas-role">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
             aria-hidden="true">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
        Petugas Panel
    </span>

    {{-- NAVIGATION --}}
    <nav class="petugas-menu">

        <small class="petugas-menu__label">Menu Utama</small>

        {{-- DASHBOARD --}}
        <a href="{{ route('petugas.dashboard') }}"
           class="petugas-nav-item {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            </svg>
            <span>Dashboard</span>
        </a>

        {{-- DATA BARANG --}}
        <a href="{{ route('petugas.barang.index') }}"
           class="petugas-nav-item {{ request()->routeIs('petugas.barang.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                <path d="M3 7v10l9 4 9-4V7"/>
                <path d="M12 11v10"/>
            </svg>
            <span>Data Barang</span>
        </a>

        {{-- KATEGORI BARANG --}}
        <a href="{{ route('petugas.kategori.index') }}"
           class="petugas-nav-item {{ request()->routeIs('petugas.kategori.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/>
                <circle cx="7.5" cy="7.5" r="1.3"/>
            </svg>
            <span>Kategori Barang</span>
        </a>

        {{-- DATA PELANGGAN --}}
        <a href="{{ route('petugas.pelanggan.index') }}"
           class="petugas-nav-item {{ request()->routeIs('petugas.pelanggan.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="9" cy="8" r="3.5"/>
                <path d="M2 20c0-3.5 3-6 7-6s7 2.5 7 6"/>
                <path d="M17 5.5a3 3 0 0 1 0 6"/>
                <path d="M22 20c0-2.5-1.5-4.5-4-5.5"/>
            </svg>
            <span>Data Pelanggan</span>
        </a>

        {{-- TRANSAKSI --}}
        <a href="{{ route('petugas.pesanan.index') }}"
           class="petugas-nav-item {{ request()->routeIs('petugas.pesanan.index', 'petugas.pesanan.show', 'petugas.pesanan.status') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                <path d="M9 8h6"/>
                <path d="M9 12h6"/>
                <path d="M9 16h4"/>
            </svg>
            <span>Transaksi</span>
        </a>

        {{-- PEMBAYARAN --}}
        <a href="{{ route('petugas.pembayaran.index') }}"
           class="petugas-nav-item {{ request()->routeIs('petugas.pembayaran.*') || request()->routeIs('petugas.pesanan.pembayaran') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="2.5" y="6" width="19" height="13" rx="2.5"/>
                <path d="M2.5 10h19"/>
                <path d="M17 15h1.5"/>
                <path d="M5 6V4.5A1.5 1.5 0 0 1 6.5 3H18"/>
            </svg>
            <span>Pembayaran</span>
        </a>

    </nav>

    {{-- USER --}}
    <div class="petugas-user">

        <small class="petugas-menu__label">Akun</small>

        <div class="petugas-user__card">
            <div class="petugas-user__avatar" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 20c0-4 4-7 8-7s8 3 8 7"/>
                </svg>
            </div>

            <div class="petugas-user__info">
                <span class="petugas-user__name">
                    {{ auth()->user()->name ?? 'Petugas' }}
                </span>
                <span class="petugas-user__role">Petugas Toko</span>
            </div>
        </div>

        {{-- LOGOUT --}}
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="petugas-logout">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                     aria-hidden="true">
                    <path d="M9 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h4"/>
                    <path d="M16 8l4 4-4 4"/>
                    <path d="M20 12H9"/>
                </svg>
                <span>Logout</span>
            </button>
        </form>

    </div>

</aside>

{{-- MAIN --}}
<div class="petugas-main">

    {{-- TOPBAR --}}
    <header class="petugas-topbar no-print">

        <button type="button"
                class="petugas-menu-toggle"
                id="petugasMenuToggle"
                aria-label="Buka menu"
                aria-controls="petugasSidebar">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"
                 aria-hidden="true">
                <line x1="3" y1="6" x2="21" y2="6"/>
                <line x1="3" y1="12" x2="21" y2="12"/>
                <line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
        </button>

        <div class="petugas-topbar__heading">
            <h1>@yield('page-title', 'Dashboard Petugas')</h1>
            <p>Panel Operasional Petugas — Kulim Sejahtera</p>
        </div>

        <div class="petugas-topbar__user">

            <div class="petugas-topbar__userinfo">
                <span class="petugas-topbar__name">
                    {{ auth()->user()->name ?? 'Petugas' }}
                </span>
                <span class="petugas-topbar__role">Petugas</span>
            </div>

            <div class="petugas-topbar__avatar" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 20c0-4 4-7 8-7s8 3 8 7"/>
                </svg>
            </div>

        </div>

    </header>

    {{-- PAGE CONTENT --}}
    <main class="petugas-content">
        @yield('content')
    </main>

</div>

{{-- BOOTSTRAP --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

{{-- SIDEBAR SCRIPT --}}
<script>
    (function () {
        var toggle = document.getElementById('petugasMenuToggle');
        var sidebar = document.getElementById('petugasSidebar');
        var backdrop = document.getElementById('petugasBackdrop');

        if (!toggle || !sidebar) return;

        function closeSidebar() {
            document.body.classList.remove('sidebar-open');
        }

        toggle.addEventListener('click', function () {
            document.body.classList.toggle('sidebar-open');
        });

        if (backdrop) {
            backdrop.addEventListener('click', closeSidebar);
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeSidebar();
            }
        });

        sidebar.querySelectorAll('a.petugas-nav-item').forEach(function (link) {
            link.addEventListener('click', closeSidebar);
        });
    })();
</script>

</body>
</html>
```