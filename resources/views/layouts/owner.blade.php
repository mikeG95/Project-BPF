<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - Kulim Sejahtera</title>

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
            --owner-sidebar-w:    264px;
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

        body.owner-layout {
            min-height: 100vh;
            background: var(--kura-canvas);
            line-height: 1.55;
        }

        /* ============ SIDEBAR ============ */
        .owner-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--owner-sidebar-w);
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

        .owner-sidebar::-webkit-scrollbar { width: 6px; }
        .owner-sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,.12);
            border-radius: 3px;
        }

        /* ---- Brand ---- */
        .owner-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px;
            margin-bottom: 22px;
        }

        .owner-brand__mark {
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

        .owner-brand__mark svg { width: 24px; height: 24px; }

        .owner-brand__text {
            display: flex;
            flex-direction: column;
            line-height: 1;
            min-width: 0;
        }

        .owner-brand__name {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: 21px;
            letter-spacing: -.02em;
            color: #fff;
        }

        .owner-brand__sub {
            font-size: 10px;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: rgba(255,255,255,.55);
            margin-top: 6px;
            font-weight: 500;
        }

        /* ---- Role pill ---- */
        .owner-role {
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

        .owner-role svg { width: 13px; height: 13px; }

        /* ---- Menu ---- */
        .owner-menu {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .owner-menu__label {
            display: block;
            padding: 0 14px;
            margin: 14px 0 10px;
            font-size: 10.5px;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: rgba(255,255,255,.42);
            font-weight: 600;
        }

        .owner-nav-item {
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

        .owner-nav-item svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            stroke-width: 1.7;
        }

        .owner-nav-item:hover {
            background: rgba(255,255,255,.06);
            color: #fff;
        }

        .owner-nav-item.active {
            background: rgba(184,115,51,.14);
            color: #fff;
            font-weight: 600;
        }

        .owner-nav-item.active::before {
            content: "";
            position: absolute;
            left: -18px;
            top: 10px;
            bottom: 10px;
            width: 3px;
            border-radius: 0 3px 3px 0;
            background: var(--kura-accent);
        }

        /* ---- User card ---- */
        .owner-user {
            margin-top: auto;
            padding-top: 18px;
            border-top: 1px solid rgba(255,255,255,.08);
        }

        .owner-user__card {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 12px;
            margin: 0 2px 10px;
            border-radius: 10px;
            background: rgba(255,255,255,.04);
        }

        .owner-user__avatar {
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: rgba(184,115,51,.16);
            color: var(--kura-accent);
            flex-shrink: 0;
        }

        .owner-user__avatar svg { width: 18px; height: 18px; }

        .owner-user__info {
            display: flex;
            flex-direction: column;
            min-width: 0;
            line-height: 1.25;
        }

        .owner-user__name {
            color: #fff;
            font-size: 13.5px;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .owner-user__role {
            color: rgba(255,255,255,.5);
            font-size: 11.5px;
            margin-top: 2px;
        }

        .owner-logout {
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

        .owner-logout svg { width: 16px; height: 16px; }

        .owner-logout:hover {
            background: rgba(180,69,58,.18);
            border-color: rgba(180,69,58,.45);
            color: #fff;
        }

        /* ============ MAIN ============ */
        .owner-main {
            margin-left: var(--owner-sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ---- Topbar ---- */
        .owner-topbar {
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

        .owner-topbar__heading {
            flex: 1;
            min-width: 0;
        }

        .owner-topbar__heading h1 {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: 21px;
            letter-spacing: -.01em;
            margin: 0 0 3px;
            color: var(--kura-ink);
            line-height: 1.2;
        }

        .owner-topbar__heading p {
            font-size: 12.5px;
            color: var(--kura-ink-muted);
            margin: 0;
            line-height: 1.4;
        }

        .owner-topbar__user {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 5px 5px 16px;
            border-radius: 999px;
            background: var(--kura-surface);
            border: 1px solid var(--kura-border);
            flex-shrink: 0;
        }

        .owner-topbar__userinfo {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
            max-width: 160px;
        }

        .owner-topbar__name {
            font-size: 13px;
            font-weight: 600;
            color: var(--kura-ink);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .owner-topbar__role {
            font-size: 11px;
            color: var(--kura-ink-muted);
            margin-top: 1px;
        }

        .owner-topbar__avatar {
            display: grid;
            place-items: center;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--kura-primary);
            color: #fff;
            flex-shrink: 0;
        }

        .owner-topbar__avatar svg { width: 18px; height: 18px; }

        /* ---- Content ---- */
        .owner-content {
            flex: 1;
            padding: 28px 32px 40px;
        }

        /* ---- Menu toggle (mobile only) ---- */
        .owner-menu-toggle {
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

        .owner-menu-toggle:hover { background: #f2efe8; }
        .owner-menu-toggle svg { width: 20px; height: 20px; }

        /* ---- Backdrop ---- */
        .owner-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(28,43,51,.45);
            z-index: 1035;
            opacity: 0;
            pointer-events: none;
            transition: opacity .2s ease;
        }

        body.sidebar-open .owner-backdrop {
            opacity: 1;
            pointer-events: auto;
        }

        /* ============ RESPONSIVE ============ */
        @media (max-width: 992px) {
            .owner-sidebar {
                transform: translateX(-100%);
                box-shadow: 0 10px 40px rgba(0,0,0,.28);
            }
            body.sidebar-open .owner-sidebar { transform: translateX(0); }
            body.sidebar-open { overflow: hidden; }

            .owner-main { margin-left: 0; }
            .owner-menu-toggle { display: inline-flex; }
            .owner-topbar { padding: 14px 20px; }
            .owner-content { padding: 20px 20px 32px; }
        }

        @media (max-width: 640px) {
            .owner-topbar__userinfo { display: none; }
            .owner-topbar__user { padding: 4px; }
            .owner-topbar__heading h1 { font-size: 18px; }
            .owner-topbar__heading p { display: none; }
            .owner-content { padding: 16px 16px 28px; }
        }

        /* ============ PRINT ============ */
        @media print {
            .owner-sidebar,
            .owner-topbar,
            .owner-menu-toggle,
            .owner-backdrop { display: none !important; }

            .owner-main { margin-left: 0 !important; }
            .owner-content { padding: 0 !important; }
        }
    </style>
</head>

<body class="owner-layout">

{{-- Backdrop mobile --}}
<div class="owner-backdrop" id="ownerBackdrop" aria-hidden="true"></div>

{{-- ============ SIDEBAR ============ --}}
<aside class="owner-sidebar no-print" id="ownerSidebar">

    <a href="{{ url('/owner') }}" class="owner-brand" style="text-decoration:none">
        <span class="owner-brand__mark" aria-hidden="true">
            {{-- Brick-pattern logo --}}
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
        <span class="owner-brand__text">
            <span class="owner-brand__name">Kura</span>
            <span class="owner-brand__sub">Kulim Sejahtera</span>
        </span>
    </a>

    <span class="owner-role">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 3l8 3v5c0 5-4 8.5-8 10-4-1.5-8-5-8-10V6l8-3z"/>
            <path d="M9 12.5l2 2 4-4"/>
        </svg>
        Owner Panel
    </span>

    <nav class="owner-menu">
        <small class="owner-menu__label">Menu Utama</small>

        <a href="{{ url('/owner') }}"
           class="owner-nav-item {{ request()->is('owner') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            </svg>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('owner.produk.index') }}"
           class="owner-nav-item {{ request()->routeIs('owner.produk.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                <path d="M3 7v10l9 4 9-4V7"/>
                <path d="M12 11v10"/>
            </svg>
            <span>Data Barang</span>
        </a>

        <a href="{{ route('owner.transaksi.index') }}"
           class="owner-nav-item {{ request()->routeIs('owner.transaksi.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                <path d="M9 8h6"/>
                <path d="M9 12h6"/>
                <path d="M9 16h4"/>
            </svg>
            <span>Transaksi</span>
        </a>

        <a href="{{ route('owner.stok-masuk.index') }}"
           class="owner-nav-item {{ request()->routeIs('owner.stok-masuk.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 3v10"/>
                <path d="M8 9l4 4 4-4"/>
                <path d="M4 15v4a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-4"/>
            </svg>
            <span>Riwayat Barang Masuk</span>
        </a>

        <a href="{{ route('owner.laporan.index') }}"
           class="owner-nav-item {{ request()->routeIs('owner.laporan.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 3h10l4 4v14H5V3z"/>
                <path d="M15 3v4h4"/>
                <path d="M9 17v-3"/>
                <path d="M12 17v-5"/>
                <path d="M15 17v-2"/>
            </svg>
            <span>Laporan Penjualan</span>
        </a>
    </nav>

    <div class="owner-user">
        <small class="owner-menu__label">Akun</small>

        <div class="owner-user__card">
            <div class="owner-user__avatar" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 20c0-4 4-7 8-7s8 3 8 7"/>
                </svg>
            </div>
            <div class="owner-user__info">
                <span class="owner-user__name">{{ auth()->user()->name ?? 'Pemilik' }}</span>
                <span class="owner-user__role">Pemilik Toko</span>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="owner-logout">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h4"/>
                    <path d="M16 8l4 4-4 4"/>
                    <path d="M20 12H9"/>
                </svg>
                <span>Logout</span>
            </button>
        </form>
    </div>

</aside>

{{-- ============ MAIN ============ --}}
<div class="owner-main">

    <header class="owner-topbar no-print">

        <button type="button"
                class="owner-menu-toggle"
                id="ownerMenuToggle"
                aria-label="Buka menu"
                aria-controls="ownerSidebar">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="3" y1="6"  x2="21" y2="6"/>
                <line x1="3" y1="12" x2="21" y2="12"/>
                <line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
        </button>

        <div class="owner-topbar__heading">
            <h1>@yield('page-title', 'Dashboard')</h1>
            <p>Panel Pengelolaan Toko Bangunan Kulim Sejahtera</p>
        </div>

        <div class="owner-topbar__user">
            <div class="owner-topbar__userinfo">
                <span class="owner-topbar__name">{{ auth()->user()->name ?? 'Pemilik' }}</span>
                <span class="owner-topbar__role">Pemilik</span>
            </div>
            <div class="owner-topbar__avatar" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 20c0-4 4-7 8-7s8 3 8 7"/>
                </svg>
            </div>
        </div>

    </header>

    <main class="owner-content">
        @yield('content')
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

<script>
    (function () {
        var toggle   = document.getElementById('ownerMenuToggle');
        var sidebar  = document.getElementById('ownerSidebar');
        var backdrop = document.getElementById('ownerBackdrop');

        if (!toggle || !sidebar) return;

        function openSidebar()  { document.body.classList.add('sidebar-open'); }
        function closeSidebar() { document.body.classList.remove('sidebar-open'); }

        toggle.addEventListener('click', function () {
            document.body.classList.toggle('sidebar-open');
        });

        if (backdrop) {
            backdrop.addEventListener('click', closeSidebar);
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeSidebar();
        });

        // Tutup drawer otomatis saat link diklik (navigasi internal)
        sidebar.querySelectorAll('a.owner-nav-item').forEach(function (link) {
            link.addEventListener('click', closeSidebar);
        });
    })();
</script>

</body>
</html>
