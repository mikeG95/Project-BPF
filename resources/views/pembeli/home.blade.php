@extends('layouts.pembeli')

@section('title', 'Beranda')

@section('content')

    @php
        $modeBelanja = session('jenis_pembelian');

        /* ============ USER & GREETING ============ */
        $user = auth()->user();
        $userName = $user->name ?? 'Pelanggan';
        $userInitial = mb_substr($userName, 0, 1);
        $userPhoto = $user->foto_profil ?? null;

        $jam = (int) now()->format('H');
        if ($jam < 11) {
            $sapaan = 'pagi';
        } elseif ($jam < 15) {
            $sapaan = 'siang';
        } elseif ($jam < 18) {
            $sapaan = 'sore';
        } else {
            $sapaan = 'malam';
        }

        /* ============ KATEGORI ============ */
        if (!isset($kategoris)) {
            try {
                $kategoris = \App\Models\Kategori::withCount('produks')->get();
            } catch (\Throwable $e) {
                try {
                    $kategoris = \App\Models\Kategori::get();
                } catch (\Throwable $e2) {
                    $kategoris = collect();
                }
            }
        }
        $kategoris = collect($kategoris);

        /* ============ PRODUK ============ */
        if (!isset($produkUnggulan)) {
            try {
                $produkUnggulan = \App\Models\Produk::with('kategori')->latest()->take(12)->get();
            } catch (\Throwable $e) {
                try {
                    $produkUnggulan = \App\Models\Product::latest()->take(12)->get();
                } catch (\Throwable $e2) {
                    $produkUnggulan = collect();
                }
            }
        }
        $produkUnggulan = collect($produkUnggulan);

        if ($produkUnggulan->isEmpty()) {
            $produkUnggulan = collect([
                [
                    'nama' => 'Semen Portland',
                    'harga' => 'Rp65.000',
                    'satuan' => 'Sak',
                    'gambar' => 'photo-1513467655676-561b7d489a88',
                    'kategori' => 'Semen',
                    'stok' => 48,
                ],
                [
                    'nama' => 'Cat Tembok',
                    'harga' => 'Rp125.000',
                    'satuan' => 'Kaleng',
                    'gambar' => 'photo-1562259949-e8e7689d7828',
                    'kategori' => 'Cat',
                    'stok' => 12,
                ],
                [
                    'nama' => 'Besi Beton',
                    'harga' => 'Rp85.000',
                    'satuan' => 'Batang',
                    'gambar' => 'photo-1504917595217-d4dc5ebe6122',
                    'kategori' => 'Besi',
                    'stok' => 5,
                ],
                [
                    'nama' => 'Kayu Bangunan',
                    'harga' => 'Rp45.000',
                    'satuan' => 'Batang',
                    'gambar' => 'photo-1513467655676-561b7d489a88',
                    'kategori' => 'Kayu',
                    'stok' => 0,
                ],
            ]);
        } else {
            $produkUnggulan = $produkUnggulan->map(function ($p) {
                if (is_array($p)) {
                    return $p;
                }
                return [
                    'nama' => $p->nama_produk ?? 'Produk',
                    'harga' => $p->harga ?? 0,
                    'satuan' => $p->satuan ?? 'Pcs',
                    'gambar' => $p->foto_produk ?? ($p->gambar ?? null),
                    'kategori' => optional($p->kategori)->nama_kategori ?? 'Material',
                    'stok' => $p->stok ?? null,
                ];
            });
        }

        /* ============ MARQUEE ============ */
        $catColors = ['navy', 'copper', 'green', 'blue', 'amber', 'rose'];
        $catRepeat = max(2, (int) ceil(12 / max(1, $kategoris->count())));
        $prodRepeat = max(2, (int) ceil(9 / max(1, $produkUnggulan->count())));
        $catDuration = 48;
        $prodDuration = 58;
    @endphp

    <style>
        /* =============================================
           SHARED
        ============================================= */
        .home-container {
            max-width: 1320px;
            margin: 0 auto;
            padding: 0 32px;
        }

        .home-section {
            padding: 96px 0;
            position: relative;
            overflow: hidden;
        }

        /* =============================================
       SECTION BACKGROUNDS — IMAGE + OVERLAY
    ============================================= */

        /* KATEGORI — light construction image + cream overlay */
        .bg-kategori {
            position: relative;
            overflow: hidden;
            background-color: #FAF8F3;
        }

        .bg-kategori::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(180deg,
                    rgba(250, 248, 243, .98) 0%,
                    rgba(250, 248, 243, .80) 16%,
                    rgba(250, 248, 243, .78) 84%,
                    rgba(244, 239, 229, .98) 100%),
                url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=1600&q=80&auto=format&fit=crop') center/cover no-repeat;
            pointer-events: none;
            z-index: 0;
        }

        /* PRODUK — dramatic building image + warm tan overlay */
        .bg-produk {
            position: relative;
            overflow: hidden;
            background-color: #EFE8DA;
        }

        .bg-produk::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(180deg,
                    rgba(239, 232, 218, .98) 0%,
                    rgba(239, 232, 218, .82) 16%,
                    rgba(229, 220, 201, .84) 84%,
                    rgba(229, 220, 201, .98) 100%),
                url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1600&q=80&auto=format&fit=crop') center/cover no-repeat;
            pointer-events: none;
            z-index: 0;
        }

        .home-section>.home-container {
            position: relative;
            z-index: 1;
        }

        .home-section__head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: wrap;
            margin-bottom: 48px;
        }

        .home-section__title-block {
            position: relative;
            padding-left: 20px;
        }

        .home-section__title-block::before {
            content: "";
            position: absolute;
            left: 0;
            top: 6px;
            bottom: 6px;
            width: 3px;
            border-radius: 3px;
            background: linear-gradient(180deg, var(--kura-primary) 0%, var(--kura-accent) 100%);
        }

        .home-section__eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .2em;
            color: var(--kura-accent);
            margin: 0 0 8px;
        }

        .home-section__title {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: 36px;
            letter-spacing: -.025em;
            color: var(--kura-ink);
            margin: 0 0 8px;
            line-height: 1.15;
        }

        .home-section__desc {
            font-size: 14px;
            color: var(--kura-ink-muted);
            margin: 0;
            line-height: 1.55;
            max-width: 480px;
        }

        .home-section__cta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: var(--kura-ink);
            text-decoration: none;
            padding: 11px 20px;
            border: 1px solid var(--kura-border);
            border-radius: 10px;
            background: var(--kura-surface);
            transition: all .22s cubic-bezier(.2, .8, .2, 1);
            white-space: nowrap;
        }

        .home-section__cta svg {
            width: 14px;
            height: 14px;
            transition: transform .22s ease;
        }

        .home-section__cta:hover {
            background: var(--kura-primary);
            border-color: var(--kura-primary);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: var(--kura-shadow);
        }

        .home-section__cta:hover svg {
            transform: translateX(4px);
        }

        /* =============================================
           HERO
        ============================================= */
        .home-hero {
            position: relative;
            min-height: 720px;
            display: flex;
            align-items: center;
            overflow: hidden;
            isolation: isolate;
            background: #12283F;
        }

        .home-hero__bg {
            position: absolute;
            inset: -4%;
            background-image: url('https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=2000&q=85&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            animation: heroSlowZoom 40s ease-in-out infinite alternate;
            will-change: transform;
            z-index: 0;
        }

        @keyframes heroSlowZoom {
            from {
                transform: scale(1);
            }

            to {
                transform: scale(1.08);
            }
        }

        .home-hero__overlay {
            position: absolute;
            inset: 0;
            z-index: 1;
            background:
                linear-gradient(135deg,
                    rgba(18, 40, 63, .95) 0%,
                    rgba(23, 54, 93, .82) 38%,
                    rgba(63, 74, 88, .55) 62%,
                    rgba(184, 115, 51, .42) 100%);
            pointer-events: none;
        }

        .home-hero__vignette {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 220px;
            z-index: 1;
            background: linear-gradient(180deg, transparent 0%, #FAF8F3 100%);
            pointer-events: none;
        }

        .home-hero__mark {
            position: absolute;
            z-index: 1;
            width: 32px;
            height: 32px;
            border-color: rgba(255, 255, 255, .25);
            border-style: solid;
            border-width: 0;
            pointer-events: none;
        }

        .home-hero__mark--tl {
            top: 32px;
            left: 32px;
            border-top-width: 1px;
            border-left-width: 1px;
        }

        .home-hero__mark--br {
            bottom: 32px;
            right: 32px;
            border-bottom-width: 1px;
            border-right-width: 1px;
        }

        .home-hero__inner {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1320px;
            margin: 0 auto;
            padding: 100px 32px 140px;
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 80px;
            align-items: center;
        }

        .home-hero__copy {
            max-width: 640px;
        }

        /* ---- Mode badge ---- */
        .home-mode-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 15px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            margin-bottom: 18px;
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .18);
            color: #fff;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .home-mode-badge svg {
            width: 12px;
            height: 12px;
        }

        .home-mode-badge--grosir {
            background: rgba(184, 115, 51, .25);
            border-color: rgba(184, 115, 51, .45);
            color: #F0C99F;
        }

        /* ---- HERO GREETING (personalized) ---- */
        .home-hero__greeting {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            padding: 10px 18px 10px 14px;
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .14);
            border-radius: 999px;
            backdrop-filter: blur(14px) saturate(180%);
            -webkit-backdrop-filter: blur(14px) saturate(180%);
            margin: 0 0 26px;
            font-size: 13.5px;
            color: rgba(255, 255, 255, .85);
            line-height: 1.2;
        }

        .home-hero__greeting-icon {
            display: grid;
            place-items: center;
            width: 22px;
            height: 22px;
            color: #F0C99F;
            flex-shrink: 0;
        }

        .home-hero__greeting-icon svg {
            width: 16px;
            height: 16px;
        }

        .home-hero__greeting-text {
            display: inline-flex;
            align-items: baseline;
            gap: 4px;
            flex-wrap: wrap;
        }

        .home-hero__greeting-name {
            font-family: 'Fraunces', Georgia, serif;
            font-style: italic;
            font-weight: 500;
            color: #F0C99F;
            font-size: 15.5px;
            letter-spacing: -.01em;
        }

        .home-hero__greeting-date {
            display: inline-flex;
            align-items: center;
            padding-left: 14px;
            margin-left: 4px;
            border-left: 1px solid rgba(255, 255, 255, .18);
            font-size: 10.5px;
            color: rgba(255, 255, 255, .55);
            text-transform: uppercase;
            letter-spacing: .14em;
            font-weight: 600;
            white-space: nowrap;
        }

        /* ---- Eyebrow ---- */
        .home-hero__eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .24em;
            color: rgba(255, 255, 255, .68);
            margin: 0 0 22px;
        }

        .home-hero__eyebrow::before {
            content: "";
            display: inline-block;
            width: 32px;
            height: 1px;
            background: var(--kura-accent);
        }

        .home-hero__title {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 500;
            font-size: clamp(2.4rem, 4.5vw, 4rem);
            line-height: 1.02;
            letter-spacing: -.035em;
            color: #fff;
            margin: 0 0 26px;
            text-shadow: 0 2px 32px rgba(0, 0, 0, .28);
        }

        .home-hero__title em {
            font-style: italic;
            color: #F0C99F;
            font-weight: 400;
        }

        .home-hero__sub {
            font-size: 17px;
            line-height: 1.7;
            color: rgba(255, 255, 255, .78);
            margin: 0 0 38px;
            max-width: 520px;
            text-shadow: 0 1px 8px rgba(0, 0, 0, .18);
        }

        .home-hero__actions {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 44px;
        }

        .home-hero__btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 16px 28px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all .22s cubic-bezier(.2, .8, .2, 1);
            white-space: nowrap;
            border: 1px solid transparent;
            letter-spacing: .01em;
        }

        .home-hero__btn svg {
            width: 16px;
            height: 16px;
            transition: transform .22s ease;
        }

        .home-hero__btn--primary {
            background: var(--kura-accent);
            color: #fff;
            box-shadow: 0 4px 24px rgba(184, 115, 51, .4);
        }

        .home-hero__btn--primary:hover {
            background: #A4612A;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 10px 36px rgba(184, 115, 51, .5);
        }

        .home-hero__btn--primary:hover svg {
            transform: translateX(4px);
        }

        .home-hero__btn--ghost {
            background: rgba(255, 255, 255, .08);
            border-color: rgba(255, 255, 255, .24);
            color: #fff;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .home-hero__btn--ghost:hover {
            background: rgba(255, 255, 255, .16);
            border-color: rgba(255, 255, 255, .42);
            color: #fff;
            transform: translateY(-2px);
        }

        .home-hero__trust {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .14);
            border-radius: 14px;
            backdrop-filter: blur(16px) saturate(180%);
            -webkit-backdrop-filter: blur(16px) saturate(180%);
            max-width: 560px;
            overflow: hidden;
        }

        .home-hero__trust-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12.5px;
            font-weight: 500;
            color: rgba(255, 255, 255, .88);
            padding: 16px 22px;
            flex: 1;
            min-width: 160px;
            position: relative;
        }

        .home-hero__trust-item:not(:last-child)::after {
            content: "";
            position: absolute;
            right: 0;
            top: 20%;
            bottom: 20%;
            width: 1px;
            background: rgba(255, 255, 255, .12);
        }

        .home-hero__trust-item svg {
            width: 15px;
            height: 15px;
            color: var(--kura-accent);
            flex-shrink: 0;
        }

        .home-hero__aside {
            position: relative;
            display: flex;
            flex-direction: column;
            gap: 14px;
            max-width: 360px;
            margin-left: auto;
        }

        .hero-stat-card {
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .16);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border-radius: 18px;
            padding: 22px 24px;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, .18);
            transition: all .28s cubic-bezier(.2, .8, .2, 1);
        }

        .hero-stat-card:hover {
            transform: translateY(-4px);
            background: rgba(255, 255, 255, .12);
            border-color: rgba(255, 255, 255, .24);
        }

        .hero-stat-card--primary {
            background: linear-gradient(135deg, rgba(184, 115, 51, .22) 0%, rgba(184, 115, 51, .1) 100%);
            border-color: rgba(184, 115, 51, .4);
            padding: 26px 26px;
        }

        .hero-stat-card--primary:hover {
            border-color: rgba(184, 115, 51, .6);
            background: linear-gradient(135deg, rgba(184, 115, 51, .28) 0%, rgba(184, 115, 51, .14) 100%);
        }

        .hero-stat-card__icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: rgba(255, 255, 255, .14);
            color: var(--kura-accent);
            flex-shrink: 0;
        }

        .hero-stat-card--primary .hero-stat-card__icon {
            background: rgba(255, 255, 255, .2);
            width: 52px;
            height: 52px;
            border-radius: 14px;
        }

        .hero-stat-card__icon svg {
            width: 22px;
            height: 22px;
        }

        .hero-stat-card--primary .hero-stat-card__icon svg {
            width: 24px;
            height: 24px;
        }

        .hero-stat-card__content {
            flex: 1;
            min-width: 0;
        }

        .hero-stat-card__label {
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .55);
            margin: 0 0 6px;
        }

        .hero-stat-card--primary .hero-stat-card__label {
            color: rgba(240, 201, 159, .75);
        }

        .hero-stat-card__value {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: 21px;
            letter-spacing: -.015em;
            color: #fff;
            margin: 0;
            line-height: 1.15;
            font-feature-settings: "tnum";
        }

        .hero-stat-card--primary .hero-stat-card__value {
            font-size: 24px;
        }

        /* =============================================
           MARQUEE
        ============================================= */
        .marquee {
            position: relative;
            overflow: hidden;
            padding: 12px 0 24px;
            -webkit-mask-image: linear-gradient(90deg, transparent 0, #000 64px, #000 calc(100% - 64px), transparent 100%);
            mask-image: linear-gradient(90deg, transparent 0, #000 64px, #000 calc(100% - 64px), transparent 100%);
        }

        .marquee__track {
            display: flex;
            width: max-content;
            animation-name: marquee-scroll;
            animation-timing-function: linear;
            animation-iteration-count: infinite;
            will-change: transform;
        }

        .marquee:hover .marquee__track {
            animation-play-state: paused;
        }

        @keyframes marquee-scroll {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-50%);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .marquee__track {
                animation: none;
            }

            .marquee {
                -webkit-mask-image: none;
                mask-image: none;
                overflow-x: auto;
            }

            .home-hero__bg {
                animation: none;
            }
        }

        /* =============================================
           CATEGORY CARD
        ============================================= */
        .home-cat-marquee .marquee__item {
            width: 200px;
            flex-shrink: 0;
            margin-right: 18px;
        }

        .home-category {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 32px 20px 26px;
            background: var(--kura-surface);
            border: 1px solid var(--kura-border);
            border-radius: 18px;
            text-decoration: none;
            color: var(--kura-ink);
            transition: all .28s cubic-bezier(.2, .8, .2, 1);
            position: relative;
            overflow: hidden;
            height: 100%;
            min-height: 200px;
            box-shadow: 0 1px 2px rgba(28, 43, 51, .03);
        }

        .home-category::before {
            content: "";
            position: absolute;
            top: 0;
            left: 20%;
            right: 20%;
            height: 2px;
            background: currentColor;
            border-radius: 0 0 3px 3px;
            opacity: 0;
            transition: all .3s cubic-bezier(.2, .8, .2, 1);
        }

        .home-category:hover {
            transform: translateY(-4px);
            box-shadow:
                0 2px 4px rgba(28, 43, 51, .04),
                0 20px 48px rgba(28, 43, 51, .12);
            border-color: #C9C2B4;
        }

        .home-category:hover::before {
            left: 0;
            right: 0;
            opacity: 1;
        }

        .home-category__icon {
            display: grid;
            place-items: center;
            width: 64px;
            height: 64px;
            border-radius: 16px;
            margin-bottom: 18px;
            transition: transform .28s cubic-bezier(.2, .8, .2, 1);
            position: relative;
        }

        .home-category__icon::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: radial-gradient(circle at 30% 30%, rgba(255, 255, 255, .5), transparent 70%);
            opacity: 0;
            transition: opacity .28s ease;
        }

        .home-category:hover .home-category__icon {
            transform: scale(1.06) rotate(-3deg);
        }

        .home-category:hover .home-category__icon::after {
            opacity: 1;
        }

        .home-category__icon svg {
            width: 28px;
            height: 28px;
            position: relative;
            z-index: 1;
        }

        .home-category__name {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: 15.5px;
            letter-spacing: -.015em;
            color: var(--kura-ink);
            line-height: 1.3;
            margin: 0 0 10px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 40px;
        }

        .home-category__count {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            background: #FAF8F3;
            border-radius: 999px;
            font-size: 11px;
            color: var(--kura-ink-muted);
            font-weight: 500;
            font-feature-settings: "tnum";
            transition: all .28s ease;
        }

        .home-category__count::before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--kura-accent);
            flex-shrink: 0;
        }

        .home-category:hover .home-category__count {
            background: #F3EFE7;
            color: var(--kura-ink);
        }

        .home-category__arrow {
            position: absolute;
            bottom: 14px;
            right: 14px;
            width: 24px;
            height: 24px;
            display: grid;
            place-items: center;
            border-radius: 6px;
            background: currentColor;
            opacity: 0;
            transform: translateX(-4px);
            transition: all .28s cubic-bezier(.2, .8, .2, 1);
        }

        .home-category__arrow svg {
            width: 12px;
            height: 12px;
            stroke: var(--kura-surface);
        }

        .home-category:hover .home-category__arrow {
            opacity: .85;
            transform: translateX(0);
        }

        .home-category--navy {
            color: #17365D;
        }

        .home-category--navy .home-category__icon {
            background: #E8EFF7;
            color: #17365D;
        }

        .home-category--copper {
            color: var(--kura-accent);
        }

        .home-category--copper .home-category__icon {
            background: var(--kura-accent-soft);
            color: var(--kura-accent);
        }

        .home-category--green {
            color: #2F6B4F;
        }

        .home-category--green .home-category__icon {
            background: #E7F2EC;
            color: #2F6B4F;
        }

        .home-category--blue {
            color: #2F5B91;
        }

        .home-category--blue .home-category__icon {
            background: #E6EEF8;
            color: #2F5B91;
        }

        .home-category--amber {
            color: #966C1B;
        }

        .home-category--amber .home-category__icon {
            background: #FBF1DE;
            color: #966C1B;
        }

        .home-category--rose {
            color: #9B3960;
        }

        .home-category--rose .home-category__icon {
            background: #F5E1E7;
            color: #9B3960;
        }

        /* =============================================
           PRODUCT CARD
        ============================================= */
        .home-prod-marquee .marquee__item {
            width: 280px;
            flex-shrink: 0;
            margin-right: 22px;
        }

        .home-product {
            background: var(--kura-surface);
            border: 1px solid var(--kura-border);
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: all .28s cubic-bezier(.2, .8, .2, 1);
            text-decoration: none;
            color: inherit;
            height: 100%;
            box-shadow: 0 1px 2px rgba(28, 43, 51, .03);
        }

        .home-product:hover {
            transform: translateY(-4px);
            box-shadow:
                0 2px 4px rgba(28, 43, 51, .04),
                0 20px 44px rgba(28, 43, 51, .14);
            border-color: #C9C2B4;
        }

        .home-product__media {
            position: relative;
            overflow: hidden;
            background: #F3EFE7;
            aspect-ratio: 4 / 3;
        }

        .home-product__media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .5s cubic-bezier(.2, .8, .2, 1);
        }

        .home-product:hover .home-product__media img {
            transform: scale(1.06);
        }

        .home-product__placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #E8EFF7 0%, #D4E0F0 100%);
            color: #17365D;
            gap: 10px;
        }

        .home-product__placeholder svg {
            width: 40px;
            height: 40px;
            opacity: .5;
        }

        .home-product__placeholder span {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: 11px;
            letter-spacing: .1em;
            text-transform: uppercase;
            opacity: .6;
        }

        .home-product__badge {
            position: absolute;
            top: 14px;
            left: 14px;
            display: inline-flex;
            align-items: center;
            padding: 5px 11px;
            background: rgba(255, 255, 255, .95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--kura-ink);
            z-index: 2;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .06);
        }

        .home-product__stock {
            position: absolute;
            top: 14px;
            right: 14px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px 5px 8px;
            background: rgba(255, 255, 255, .95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 700;
            z-index: 2;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .06);
            font-feature-settings: "tnum";
        }

        .home-product__stock::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            flex-shrink: 0;
        }

        .home-product__stock--ok {
            color: #2F6B4F;
        }

        .home-product__stock--low {
            color: #966C1B;
        }

        .home-product__stock--out {
            color: #B4453A;
        }

        .home-product__quickview {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(18, 40, 63, .35);
            opacity: 0;
            transition: opacity .28s ease;
            z-index: 1;
        }

        .home-product__quickview-inner {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 20px;
            background: rgba(255, 255, 255, .96);
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--kura-ink);
            transform: translateY(8px);
            transition: transform .28s cubic-bezier(.2, .8, .2, 1);
            box-shadow: 0 8px 24px rgba(0, 0, 0, .15);
        }

        .home-product__quickview-inner svg {
            width: 14px;
            height: 14px;
        }

        .home-product:hover .home-product__quickview {
            opacity: 1;
        }

        .home-product:hover .home-product__quickview-inner {
            transform: translateY(0);
        }

        .home-product__body {
            padding: 18px 20px 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .home-product__name {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: 15.5px;
            letter-spacing: -.015em;
            color: var(--kura-ink);
            margin: 0 0 5px;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 40px;
        }

        .home-product__unit {
            font-size: 12px;
            color: var(--kura-ink-muted);
            margin: 0 0 16px;
            letter-spacing: .01em;
        }

        .home-product__footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid #EFEBE3;
        }

        .home-product__price {
            display: inline-flex;
            align-items: baseline;
            gap: 3px;
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 700;
            font-size: 18px;
            letter-spacing: -.015em;
            color: var(--kura-ink);
            font-feature-settings: "tnum";
            line-height: 1.2;
        }

        .home-product__price-currency {
            font-size: 11px;
            font-weight: 600;
            color: var(--kura-ink-muted);
            letter-spacing: .04em;
        }

        .home-product__cta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background: var(--kura-primary);
            color: #fff;
            border-radius: 10px;
            transition: all .22s cubic-bezier(.2, .8, .2, 1);
            flex-shrink: 0;
        }

        .home-product__cta svg {
            width: 16px;
            height: 16px;
        }

        .home-product:hover .home-product__cta {
            background: var(--kura-accent);
            transform: translateX(3px);
        }

        /* =============================================
           EMPTY
        ============================================= */
        .home-empty {
            padding: 72px 24px;
            text-align: center;
            background: var(--kura-surface);
            border: 1px dashed var(--kura-border);
            border-radius: 18px;
        }

        .home-empty__art {
            display: inline-block;
            margin-bottom: 20px;
            color: #CFC8B9;
        }

        .home-empty__art svg {
            width: 72px;
            height: 72px;
        }

        .home-empty h3 {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: 18px;
            color: var(--kura-ink);
            margin: 0 0 8px;
        }

        .home-empty p {
            font-size: 13.5px;
            color: var(--kura-ink-muted);
            margin: 0;
            line-height: 1.55;
        }

        /* =============================================
           MODAL
        ============================================= */
        .mode-modal .modal-content {
            border: 1px solid var(--kura-border);
            border-radius: 22px;
            box-shadow: 0 32px 96px rgba(28, 43, 51, .22);
            overflow: hidden;
        }

        .mode-modal .modal-body {
            padding: 40px 36px 36px;
        }

        .mode-modal__eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-size: 10.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .2em;
            color: var(--kura-accent);
            margin: 0 0 14px;
        }

        .mode-modal__eyebrow::before {
            content: "";
            display: inline-block;
            width: 20px;
            height: 1px;
            background: var(--kura-accent);
        }

        .mode-modal__title {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: 28px;
            letter-spacing: -.025em;
            color: var(--kura-ink);
            margin: 0 0 10px;
            line-height: 1.15;
        }

        .mode-modal__sub {
            font-size: 14px;
            color: var(--kura-ink-muted);
            margin: 0 0 32px;
            line-height: 1.65;
        }

        .mode-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 28px;
        }

        .mode-option {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            text-align: left;
            padding: 26px 22px;
            background: var(--kura-surface);
            border: 1.5px solid var(--kura-border);
            border-radius: 16px;
            cursor: pointer;
            transition: all .22s cubic-bezier(.2, .8, .2, 1);
            font-family: inherit;
            width: 100%;
            text-decoration: none;
            color: var(--kura-ink);
        }

        .mode-option:hover {
            transform: translateY(-3px);
            box-shadow: var(--kura-shadow);
        }

        .mode-option--eceran:hover {
            border-color: #17365D;
            background: #FAFCFF;
        }

        .mode-option--grosir:hover {
            border-color: var(--kura-accent);
            background: #FEFCFA;
        }

        .mode-option__icon {
            display: grid;
            place-items: center;
            width: 50px;
            height: 50px;
            border-radius: 13px;
            margin-bottom: 18px;
        }

        .mode-option__icon svg {
            width: 24px;
            height: 24px;
        }

        .mode-option--eceran .mode-option__icon {
            background: #E8EFF7;
            color: #17365D;
        }

        .mode-option--grosir .mode-option__icon {
            background: var(--kura-accent-soft);
            color: var(--kura-accent);
        }

        .mode-option__title {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: 19px;
            letter-spacing: -.015em;
            color: var(--kura-ink);
            margin: 0 0 6px;
            line-height: 1.2;
        }

        .mode-option__desc {
            font-size: 12.5px;
            color: var(--kura-ink-muted);
            margin: 0 0 14px;
            line-height: 1.55;
        }

        .mode-option__badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .mode-option--eceran .mode-option__badge {
            background: #E7F2EC;
            color: #2F6B4F;
        }

        .mode-option--grosir .mode-option__badge {
            background: #FBF1DE;
            color: #966C1B;
        }

        .mode-modal__footnote {
            text-align: center;
            font-size: 11.5px;
            color: var(--kura-ink-muted);
            margin: 0;
            line-height: 1.55;
        }

        /* =============================================
           RESPONSIVE
        ============================================= */
        @media (max-width: 1200px) {
            .home-hero__inner {
                grid-template-columns: 1.15fr 1fr;
                gap: 56px;
            }
        }

        @media (max-width: 1024px) {
            .home-container {
                padding: 0 24px;
            }

            .home-hero {
                min-height: 600px;
            }

            .home-hero__inner {
                padding: 80px 24px 120px;
                grid-template-columns: 1fr;
                gap: 44px;
            }

            .home-hero__aside {
                margin-left: 0;
                max-width: 100%;
                flex-direction: row;
                flex-wrap: wrap;
            }

            .hero-stat-card {
                flex: 1 1 200px;
            }

            .home-section {
                padding: 64px 0;
            }

            .home-section__title {
                font-size: 30px;
            }

            .home-cat-marquee .marquee__item {
                width: 170px;
                margin-right: 14px;
            }

            .home-prod-marquee .marquee__item {
                width: 240px;
                margin-right: 18px;
            }
        }

        @media (max-width: 640px) {
            .home-container {
                padding: 0 18px;
            }

            .home-hero {
                min-height: 560px;
            }

            .home-hero__inner {
                padding: 64px 18px 100px;
            }

            .home-hero__mark {
                display: none;
            }

            .home-hero__title {
                font-size: 2.15rem;
            }

            .home-hero__sub {
                font-size: 15px;
            }

            .home-hero__greeting {
                padding: 8px 14px;
                gap: 10px;
                font-size: 12.5px;
            }

            .home-hero__greeting-name {
                font-size: 14px;
            }

            .home-hero__greeting-date {
                padding-left: 0;
                margin-left: 0;
                border-left: none;
                flex-basis: 100%;
                font-size: 10px;
            }

            .home-hero__actions {
                flex-direction: column;
            }

            .home-hero__btn {
                width: 100%;
                justify-content: center;
            }

            .home-hero__trust {
                flex-direction: column;
                align-items: stretch;
                max-width: 100%;
            }

            .home-hero__trust-item {
                padding: 14px 20px;
            }

            .home-hero__trust-item:not(:last-child)::after {
                content: "";
                left: 20px;
                right: 20px;
                top: auto;
                bottom: 0;
                height: 1px;
                width: auto;
            }

            .hero-stat-card {
                flex: 1 1 100%;
            }

            .home-section {
                padding: 52px 0;
            }

            .home-section__head {
                flex-direction: column;
                align-items: flex-start;
                margin-bottom: 32px;
            }

            .home-section__title {
                font-size: 24px;
            }

            .home-section__title-block {
                padding-left: 16px;
            }

            .home-cat-marquee .marquee__item {
                width: 148px;
                margin-right: 12px;
            }

            .home-prod-marquee .marquee__item {
                width: 216px;
                margin-right: 12px;
            }

            .home-category {
                padding: 24px 14px 20px;
                min-height: 176px;
                border-radius: 14px;
            }

            .home-category__icon {
                width: 52px;
                height: 52px;
                border-radius: 13px;
                margin-bottom: 14px;
            }

            .home-category__icon svg {
                width: 24px;
                height: 24px;
            }

            .home-category__name {
                font-size: 14px;
                min-height: 36px;
            }

            .home-category__arrow {
                display: none;
            }

            .home-product__body {
                padding: 14px 16px 16px;
            }

            .home-product__name {
                font-size: 14px;
                min-height: 36px;
            }

            .home-product__price {
                font-size: 16px;
            }

            .home-product__cta {
                width: 32px;
                height: 32px;
            }

            .home-product__quickview {
                display: none;
            }

            .mode-modal .modal-body {
                padding: 32px 24px 28px;
            }

            .mode-modal__title {
                font-size: 22px;
            }

            .mode-options {
                grid-template-columns: 1fr;
            }
        }
    </style>

    {{-- =============================================
     HERO
============================================= --}}
    <section class="home-hero">
        <div class="home-hero__bg" aria-hidden="true"></div>
        <div class="home-hero__overlay" aria-hidden="true"></div>
        <div class="home-hero__vignette" aria-hidden="true"></div>
        <span class="home-hero__mark home-hero__mark--tl" aria-hidden="true"></span>
        <span class="home-hero__mark home-hero__mark--br" aria-hidden="true"></span>

        <div class="home-hero__inner">

            <div class="home-hero__copy">

                {{-- 1. Mode badge --}}
                @if ($modeBelanja)
                    <span class="home-mode-badge home-mode-badge--{{ $modeBelanja }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            @if ($modeBelanja === 'grosir')
                                <path d="M3 7l9-4 9 4-9 4-9-4z" />
                                <path d="M3 7v10l9 4 9-4V7" />
                            @else
                                <path d="M3 3h2l2.5 12.5a2 2 0 0 0 2 1.5h7a2 2 0 0 0 2-1.6L20 8H6" />
                                <circle cx="9" cy="20" r="1.5" />
                                <circle cx="17" cy="20" r="1.5" />
                            @endif
                        </svg>
                        Mode {{ strtoupper($modeBelanja) }}
                    </span>
                @endif

                {{-- 2. GREETING PERSONAL --}}
                <p class="home-hero__greeting">
                    <span class="home-hero__greeting-icon" aria-hidden="true">
                        @if ($sapaan === 'pagi' || $sapaan === 'siang')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="4" />
                                <path d="M12 2v2" />
                                <path d="M12 20v2" />
                                <path d="M4.93 4.93l1.41 1.41" />
                                <path d="M17.66 17.66l1.41 1.41" />
                                <path d="M2 12h2" />
                                <path d="M20 12h2" />
                                <path d="M6.34 17.66l-1.41 1.41" />
                                <path d="M19.07 4.93l-1.41 1.41" />
                            </svg>
                        @elseif($sapaan === 'sore')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 18a5 5 0 0 0-10 0" />
                                <path d="M12 9V2" />
                                <path d="M4.22 10.22l1.42 1.42" />
                                <path d="M1 18h2" />
                                <path d="M21 18h2" />
                                <path d="M18.36 11.64l1.42-1.42" />
                                <path d="M23 22H1" />
                                <path d="M16 5l-4 4-4-4" />
                            </svg>
                        @else
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
                            </svg>
                        @endif
                    </span>
                    <span class="home-hero__greeting-text">
                        Selamat {{ $sapaan }},
                        <em class="home-hero__greeting-name">{{ $userName }}</em>.
                    </span>
                    <span class="home-hero__greeting-date">{{ now()->translatedFormat('l, d F Y') }}</span>
                </p>

                {{-- 3. Eyebrow --}}
                <p class="home-hero__eyebrow">Material Bangunan Terkurasi</p>

                {{-- 4. Title --}}
                <h1 class="home-hero__title">
                    Bangun setiap <em>detail</em> dengan material pilihan.
                </h1>

                {{-- 5. Subtitle --}}
                <p class="home-hero__sub">
                    Dari semen dan besi hingga finishing premium — Kura menyediakan material yang tepat untuk proyek yang
                    serius.
                </p>

                {{-- 6. Actions --}}
                <div class="home-hero__actions">
                    <a href="{{ url('/pembeli/produk') }}" class="home-hero__btn home-hero__btn--primary">
                        Belanja Sekarang
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14" />
                            <path d="M13 6l6 6-6 6" />
                        </svg>
                    </a>
                    <a href="{{ route('pembeli.riwayat') }}" class="home-hero__btn home-hero__btn--ghost">
                        Pesanan Saya
                    </a>
                </div>

                {{-- 7. Trust --}}
                <div class="home-hero__trust">
                    <span class="home-hero__trust-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M8.5 12.5l2.5 2.5 4.5-5" />
                        </svg>
                        Kualitas terkurasi
                    </span>
                    <span class="home-hero__trust-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 7h11v10H3z" />
                            <path d="M14 10h4l3 4v3h-7" />
                            <circle cx="7.5" cy="17.5" r="1.8" />
                            <circle cx="17.5" cy="17.5" r="1.8" />
                        </svg>
                        Antar ke proyek
                    </span>
                    <span class="home-hero__trust-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 3l8 3v5c0 5-4 8.5-8 10-4-1.5-8-5-8-10V6l8-3z" />
                        </svg>
                        Harga transparan
                    </span>
                </div>

            </div>

            <div class="home-hero__aside">

                <div class="hero-stat-card hero-stat-card--primary">
                    <span class="hero-stat-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z" />
                            <circle cx="7.5" cy="7.5" r="1.3" />
                        </svg>
                    </span>
                    <div class="hero-stat-card__content">
                        <p class="hero-stat-card__label">Kategori Tersedia</p>
                        <p class="hero-stat-card__value">{{ number_format($kategoris->count(), 0, ',', '.') }} Jenis
                            Material</p>
                    </div>
                </div>

                <div class="hero-stat-card">
                    <span class="hero-stat-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 7l9-4 9 4-9 4-9-4z" />
                            <path d="M3 7v10l9 4 9-4V7" />
                            <path d="M12 11v10" />
                        </svg>
                    </span>
                    <div class="hero-stat-card__content">
                        <p class="hero-stat-card__label">Produk Pilihan</p>
                        <p class="hero-stat-card__value">{{ $produkUnggulan->count() }}+ Pilihan</p>
                    </div>
                </div>

                <div class="hero-stat-card">
                    <span class="hero-stat-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3l8 3v5c0 5-4 8.5-8 10-4-1.5-8-5-8-10V6l8-3z" />
                            <path d="M9 12.5l2 2 4-4" />
                        </svg>
                    </span>
                    <div class="hero-stat-card__content">
                        <p class="hero-stat-card__label">Garansi</p>
                        <p class="hero-stat-card__value">Kualitas Terjamin</p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    {{-- =============================================
     KATEGORI MARQUEE
============================================= --}}
    <section class="home-section bg-kategori">
        <div class="home-container">

            <div class="home-section__head">
                <div class="home-section__title-block">
                    <p class="home-section__eyebrow">Katalog</p>
                    <h2 class="home-section__title">Kategori Produk</h2>
                    <p class="home-section__desc">
                        Telusuri material berdasarkan jenisnya — dari bahan struktural hingga finishing.
                    </p>
                </div>

                <a href="{{ url('/pembeli/produk') }}" class="home-section__cta">
                    Lihat Semua
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="M13 6l6 6-6 6" />
                    </svg>
                </a>
            </div>

            @if ($kategoris->count() > 0)

                <div class="marquee home-cat-marquee">
                    <div class="marquee__track" style="animation-duration: {{ $catDuration }}s;">
                        @for ($r = 0; $r < $catRepeat; $r++)
                            @foreach ($kategoris as $index => $kategori)
                                @php
                                    $colorClass = $catColors[$index % count($catColors)];
                                    $namaKategori = $kategori->nama_kategori ?? ($kategori->name ?? 'Tanpa Nama');
                                @endphp

                                <a href="{{ url('/pembeli/produk?kategori=' . $kategori->id) }}"
                                    class="marquee__item home-category home-category--{{ $colorClass }}"
                                    aria-label="Kategori {{ $namaKategori }}">
                                    <span class="home-category__icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path
                                                d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z" />
                                            <circle cx="7.5" cy="7.5" r="1.3" />
                                        </svg>
                                    </span>

                                    <h3 class="home-category__name">{{ $namaKategori }}</h3>

                                    @if (isset($kategori->produks_count))
                                        <span class="home-category__count">
                                            {{ number_format($kategori->produks_count, 0, ',', '.') }} produk
                                        </span>
                                    @else
                                        <span class="home-category__count">Lihat produk</span>
                                    @endif

                                    <span class="home-category__arrow" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M5 12h14" />
                                            <path d="M13 6l6 6-6 6" />
                                        </svg>
                                    </span>
                                </a>
                            @endforeach
                        @endfor
                    </div>
                </div>
            @else
                <div class="home-empty">
                    <div class="home-empty__art" aria-hidden="true">
                        <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M32 6l24 11-24 11L8 17 32 6z" />
                            <path d="M8 17v20l24 11V28" />
                            <path d="M56 17v20L32 48V28" />
                        </svg>
                    </div>
                    <h3>Belum ada kategori</h3>
                    <p>Kategori produk akan tampil di sini setelah ditambahkan oleh admin.</p>
                </div>
            @endif

        </div>
    </section>

    {{-- =============================================
     PRODUK MARQUEE
============================================= --}}
    <section class="home-section bg-produk">
        <div class="home-container">

            <div class="home-section__head">
                <div class="home-section__title-block">
                    <p class="home-section__eyebrow">Pilihan</p>
                    <h2 class="home-section__title">Produk Pilihan</h2>
                    <p class="home-section__desc">
                        Material terbaik yang dipilih untuk kebutuhan proyek Anda.
                    </p>
                </div>

                <a href="{{ url('/pembeli/produk') }}" class="home-section__cta">
                    Lihat Semua
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="M13 6l6 6-6 6" />
                    </svg>
                </a>
            </div>

            @if ($produkUnggulan->count() > 0)

                <div class="marquee home-prod-marquee">
                    <div class="marquee__track" style="animation-duration: {{ $prodDuration }}s;">
                        @for ($r = 0; $r < $prodRepeat; $r++)
                            @foreach ($produkUnggulan as $item)
                                @php
                                    $imgUrl = null;
                                    if (!empty($item['gambar'])) {
                                        if (str_starts_with((string) $item['gambar'], 'photo-')) {
                                            $imgUrl = 'https://images.unsplash.com/' . $item['gambar'] . '?w=600&q=80';
                                        } else {
                                            $imgUrl = asset('storage/' . $item['gambar']);
                                        }
                                    }

                                    $hargaNum = is_numeric($item['harga']) ? (float) $item['harga'] : null;
                                    $hargaDisplay =
                                        $hargaNum !== null
                                            ? number_format($hargaNum, 0, ',', '.')
                                            : preg_replace('/^Rp\s*/i', '', $item['harga']);

                                    $stok = $item['stok'] ?? null;
                                    $stockClass = null;
                                    $stockLabel = null;
                                    if ($stok !== null) {
                                        if ($stok <= 0) {
                                            $stockClass = 'out';
                                            $stockLabel = 'Habis';
                                        } elseif ($stok <= 10) {
                                            $stockClass = 'low';
                                            $stockLabel = 'Menipis';
                                        } else {
                                            $stockClass = 'ok';
                                            $stockLabel = 'Tersedia';
                                        }
                                    }
                                @endphp

                                <a href="{{ url('/pembeli/produk') }}" class="marquee__item home-product">
                                    <div class="home-product__media">
                                        <span class="home-product__badge">{{ $item['kategori'] ?? 'Material' }}</span>

                                        @if ($stockLabel)
                                            <span class="home-product__stock home-product__stock--{{ $stockClass }}">
                                                {{ $stockLabel }}
                                            </span>
                                        @endif

                                        @if ($imgUrl)
                                            <img src="{{ $imgUrl }}" alt="{{ $item['nama'] }}" loading="lazy">
                                        @else
                                            <div class="home-product__placeholder" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3 7l9-4 9 4-9 4-9-4z" />
                                                    <path d="M3 7v10l9 4 9-4V7" />
                                                    <path d="M12 11v10" />
                                                </svg>
                                                <span>{{ $item['kategori'] ?? 'Material' }}</span>
                                            </div>
                                        @endif

                                        <div class="home-product__quickview" aria-hidden="true">
                                            <span class="home-product__quickview-inner">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                                Lihat Detail
                                            </span>
                                        </div>
                                    </div>

                                    <div class="home-product__body">
                                        <h3 class="home-product__name">{{ $item['nama'] }}</h3>
                                        <p class="home-product__unit">Per {{ $item['satuan'] }}</p>
                                        <div class="home-product__footer">
                                            <span class="home-product__price">
                                                <span class="home-product__price-currency">Rp</span>
                                                {{ $hargaDisplay }}
                                            </span>
                                            <span class="home-product__cta" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M5 12h14" />
                                                    <path d="M13 6l6 6-6 6" />
                                                </svg>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        @endfor
                    </div>
                </div>
            @else
                <div class="home-empty">
                    <div class="home-empty__art" aria-hidden="true">
                        <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M8 22l24-11 24 11-24 11L8 22z" />
                            <path d="M8 22v22l24 11V33" />
                            <path d="M56 22v22L32 55V33" />
                        </svg>
                    </div>
                    <h3>Belum ada produk</h3>
                    <p>Produk akan tampil di sini setelah ditambahkan oleh petugas.</p>
                </div>
            @endif

        </div>
    </section>

    {{-- =============================================
     MODAL PILIH MODE
============================================= --}}
    @if (!$modeBelanja)
        <div class="modal fade mode-modal" id="modalJenisPembelian" tabindex="-1" data-bs-backdrop="static"
            data-bs-keyboard="false" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body">

                        <p class="mode-modal__eyebrow">Selamat Datang di Kura</p>
                        <h3 class="mode-modal__title">Pilih mode belanja Anda</h3>
                        <p class="mode-modal__sub">
                            Sebelum mulai berbelanja, tentukan jenis pembelian yang sesuai. Anda dapat mengganti mode kapan
                            saja melalui header.
                        </p>

                        <div class="mode-options">

                            <form action="{{ route('pembeli.pilih-jenis-pembelian') }}" method="POST">
                                @csrf
                                <input type="hidden" name="jenis_pembelian" value="eceran">
                                <button type="submit" class="mode-option mode-option--eceran">
                                    <span class="mode-option__icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 3h2l2.5 12.5a2 2 0 0 0 2 1.5h7a2 2 0 0 0 2-1.6L20 8H6" />
                                            <circle cx="9" cy="20" r="1.5" />
                                            <circle cx="17" cy="20" r="1.5" />
                                        </svg>
                                    </span>
                                    <h4 class="mode-option__title">Eceran</h4>
                                    <p class="mode-option__desc">
                                        Pembelian satuan atau jumlah kecil. Cocok untuk kebutuhan rumah tangga.
                                    </p>
                                    <span class="mode-option__badge">Bayar 100%</span>
                                </button>
                            </form>

                            <form action="{{ route('pembeli.pilih-jenis-pembelian') }}" method="POST">
                                @csrf
                                <input type="hidden" name="jenis_pembelian" value="grosir">
                                <button type="submit" class="mode-option mode-option--grosir">
                                    <span class="mode-option__icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 7l9-4 9 4-9 4-9-4z" />
                                            <path d="M3 7v10l9 4 9-4V7" />
                                            <path d="M12 11v10" />
                                        </svg>
                                    </span>
                                    <h4 class="mode-option__title">Grosir</h4>
                                    <p class="mode-option__desc">
                                        Pembelian dalam jumlah besar untuk kebutuhan proyek skala besar.
                                    </p>
                                    <span class="mode-option__badge">DP 50%</span>
                                </button>
                            </form>

                        </div>

                        <p class="mode-modal__footnote">
                            Mode yang dipilih akan mempengaruhi harga dan ketentuan pembayaran.
                        </p>

                    </div>
                </div>
            </div>

        </div>
    @endif

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var modalElement = document.getElementById('modalJenisPembelian');

            if (modalElement && typeof bootstrap !== 'undefined') {
                new bootstrap.Modal(modalElement).show();
            }
        });
    </script>
@endpush
