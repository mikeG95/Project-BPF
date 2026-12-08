@extends('layouts.petugas')

@section('title', 'Detail Pelanggan - ' . $pelanggan->name)
@section('page-title', 'Detail Pelanggan')

@section('content')

@php
    $genderLabel = '-';
    $genderClass = 'muted';

    if ($pelanggan->jenis_kelamin == 'Laki-laki' || $pelanggan->jenis_kelamin == 'L') {
        $genderLabel = 'Laki-laki';
        $genderClass = 'male';
    } elseif ($pelanggan->jenis_kelamin == 'Perempuan' || $pelanggan->jenis_kelamin == 'P') {
        $genderLabel = 'Perempuan';
        $genderClass = 'female';
    } elseif ($pelanggan->jenis_kelamin) {
        $genderLabel = $pelanggan->jenis_kelamin;
    }

    $initial = mb_substr($pelanggan->name ?? '?', 0, 1);
@endphp

<style>
    /* ============ PAGE HEADER ============ */
    .pd-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .pd-header__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .16em;
        color: var(--kura-ink-muted);
        margin: 0 0 10px;
    }

    .pd-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 20px;
        height: 1px;
        background: var(--kura-accent);
    }

    .pd-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.2;
    }

    .pd-header__sub {
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.5;
        max-width: 560px;
    }

    .pd-header__back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 16px;
        background: transparent;
        border: 1px solid var(--kura-border);
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        color: var(--kura-ink);
        text-decoration: none;
        transition: all .18s ease;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .pd-header__back svg { width: 14px; height: 14px; }

    .pd-header__back:hover {
        background: #F2EFE8;
        border-color: #D8D3C9;
        color: var(--kura-ink);
    }

    /* ============ HERO PROFILE CARD ============ */
    .pd-hero {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        padding: 28px;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
    }

    .pd-hero::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--kura-primary) 0%, var(--kura-accent) 100%);
    }

    .pd-hero__inner {
        display: flex;
        align-items: center;
        gap: 24px;
        flex-wrap: wrap;
    }

    /* ---- Avatar ---- */
    .pd-avatar {
        flex-shrink: 0;
        width: 96px;
        height: 96px;
        border-radius: 50%;
        overflow: hidden;
        position: relative;
        background: linear-gradient(135deg, #E8EFF7 0%, #D4E0F0 100%);
        color: #17365D;
        display: grid;
        place-items: center;
        box-shadow: 0 0 0 4px var(--kura-surface), 0 0 0 5px var(--kura-border);
    }

    .pd-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .pd-avatar__initial {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 40px;
        text-transform: uppercase;
        letter-spacing: -.02em;
        line-height: 1;
    }

    /* ---- Info ---- */
    .pd-hero__info {
        flex: 1;
        min-width: 0;
    }

    .pd-hero__name {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 24px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0 0 8px;
        line-height: 1.2;
        word-break: break-word;
    }

    .pd-hero__email {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0 0 14px;
        line-height: 1.5;
        word-break: break-word;
    }

    .pd-hero__email svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
        opacity: .7;
    }

    .pd-hero__tags {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .pd-role-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        background: #E8EFF7;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        color: #17365D;
        letter-spacing: .02em;
    }

    .pd-role-badge svg {
        width: 12px;
        height: 12px;
    }

    .pd-member-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        background: #FAF8F3;
        border: 1px solid var(--kura-border);
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 500;
        color: var(--kura-ink-muted);
        letter-spacing: .01em;
    }

    .pd-member-badge svg {
        width: 12px;
        height: 12px;
        color: var(--kura-accent);
        flex-shrink: 0;
    }

    .pd-member-badge strong {
        color: var(--kura-ink);
        font-weight: 600;
    }

    /* ============ CONTENT GRID ============ */
    .pd-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 20px;
        align-items: start;
    }

    /* ============ CARD BASE ============ */
    .pd-card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .pd-card__head {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 22px;
        border-bottom: 1px solid var(--kura-border);
    }

    .pd-card__head-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .pd-card__head-icon svg { width: 16px; height: 16px; }

    .pd-card__head-text h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 15px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .pd-card__head-text p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .pd-card__body {
        padding: 22px;
    }

    /* ============ INFO ITEMS ============ */
    .pd-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .pd-info {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        min-width: 0;
    }

    .pd-info--full {
        grid-column: 1 / -1;
    }

    .pd-info__icon {
        flex-shrink: 0;
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: #F3EFE7;
        color: var(--kura-ink-muted);
    }

    .pd-info__icon svg { width: 16px; height: 16px; }

    .pd-info__body {
        flex: 1;
        min-width: 0;
    }

    .pd-info__label {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 4px;
    }

    .pd-info__value {
        font-size: 13.5px;
        font-weight: 500;
        color: var(--kura-ink);
        margin: 0;
        line-height: 1.5;
        word-break: break-word;
    }

    .pd-info__value--muted {
        color: #A8B0B8;
        font-style: italic;
    }

    /* ---- Gender pill ---- */
    .pd-gender {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 11px 4px 9px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .pd-gender::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    .pd-gender--male   { background: #E6EEF8; color: #2F5B91; }
    .pd-gender--female { background: #F5E1E7; color: #9B3960; }
    .pd-gender--muted  { background: #EDE9E1; color: var(--kura-ink-muted); }

    /* ============ BIO SECTION ============ */
    .pd-bio {
        margin-top: 22px;
        padding: 18px 20px;
        background: #FAF8F3;
        border: 1px solid var(--kura-border);
        border-left: 3px solid var(--kura-accent);
        border-radius: 10px;
        position: relative;
    }

    .pd-bio__label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 8px;
    }

    .pd-bio__label svg {
        width: 13px;
        height: 13px;
        color: var(--kura-accent);
    }

    .pd-bio__text {
        font-size: 13.5px;
        color: var(--kura-ink);
        margin: 0;
        line-height: 1.65;
        white-space: pre-line;
        word-break: break-word;
    }

    .pd-bio__text--empty {
        color: #A8B0B8;
        font-style: italic;
    }

    /* ============ SIDE INFO (aside) ============ */
    .pd-aside-card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        padding: 22px;
    }

    .pd-aside-card__title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 16px;
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 14px;
        color: var(--kura-ink);
        line-height: 1.3;
    }

    .pd-aside-card__title svg {
        width: 15px;
        height: 15px;
        color: var(--kura-accent);
        flex-shrink: 0;
    }

    .pd-aside-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .pd-aside-list li {
        display: flex;
        flex-direction: column;
        gap: 2px;
        padding-bottom: 14px;
        border-bottom: 1px solid #EFEBE3;
    }

    .pd-aside-list li:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .pd-aside-list dt {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0;
    }

    .pd-aside-list dd {
        font-size: 13px;
        font-weight: 500;
        color: var(--kura-ink);
        margin: 0;
        line-height: 1.5;
        word-break: break-word;
        font-feature-settings: "tnum";
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 1024px) {
        .pd-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 768px) {
        .pd-header { flex-direction: column; align-items: flex-start; }
        .pd-header__title { font-size: 21px; }
        .pd-hero { padding: 22px 20px; }
        .pd-hero__inner { gap: 18px; }
        .pd-avatar { width: 80px; height: 80px; }
        .pd-avatar__initial { font-size: 32px; }
        .pd-hero__name { font-size: 20px; }
        .pd-info-grid { grid-template-columns: 1fr; }
        .pd-card__head { padding: 16px; }
        .pd-card__body { padding: 18px; }
    }

    @media print {
        .pd-header__back { display: none !important; }
        .pd-hero,
        .pd-card,
        .pd-aside-card { box-shadow: none !important; border-color: #ddd !important; }
    }
</style>

{{-- ============ PAGE HEADER ============ --}}
<div class="pd-header">
    <div>
        <p class="pd-header__eyebrow">Pelanggan</p>
        <h2 class="pd-header__title">Detail Pelanggan</h2>
        <p class="pd-header__sub">
            Informasi lengkap akun pelanggan toko Kulim Sejahtera.
        </p>
    </div>

    <a href="{{ route('petugas.pelanggan.index') }}" class="pd-header__back">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M19 12H5"/>
            <path d="M12 19l-7-7 7-7"/>
        </svg>
        Kembali
    </a>
</div>

{{-- ============ HERO PROFILE ============ --}}
<div class="pd-hero">
    <div class="pd-hero__inner">

        {{-- Avatar --}}
        <div class="pd-avatar">
            @if($pelanggan->foto_profil)
                <img src="{{ asset('storage/' . $pelanggan->foto_profil) }}"
                     alt="Foto {{ $pelanggan->name }}">
            @else
                <span class="pd-avatar__initial" aria-hidden="true">{{ $initial }}</span>
            @endif
        </div>

        {{-- Info --}}
        <div class="pd-hero__info">
            <h1 class="pd-hero__name">{{ $pelanggan->name }}</h1>

            <p class="pd-hero__email">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="14" rx="2.5"/>
                    <path d="M3 8l9 6 9-6"/>
                </svg>
                {{ $pelanggan->email }}
            </p>

            <div class="pd-hero__tags">
                <span class="pd-role-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 20c0-4 4-7 8-7s8 3 8 7"/>
                    </svg>
                    Pelanggan
                </span>

                @if($pelanggan->created_at)
                    <span class="pd-member-badge">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="2.5"/>
                            <path d="M3 10h18"/>
                            <path d="M8 3v4"/>
                            <path d="M16 3v4"/>
                        </svg>
                        Member sejak
                        <strong>{{ $pelanggan->created_at->translatedFormat('M Y') }}</strong>
                    </span>
                @endif
            </div>
        </div>

    </div>
</div>

{{-- ============ CONTENT GRID ============ --}}
<div class="pd-grid">

    {{-- ===== MAIN: INFORMASI PRIBADI ===== --}}
    <div class="pd-card">

        <div class="pd-card__head">
            <span class="pd-card__head-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 20c0-4 4-7 8-7s8 3 8 7"/>
                </svg>
            </span>
            <div class="pd-card__head-text">
                <h2>Informasi Pribadi</h2>
                <p>Data profil dan kontak pelanggan.</p>
            </div>
        </div>

        <div class="pd-card__body">

            <div class="pd-info-grid">

                {{-- Nama Lengkap --}}
                <div class="pd-info">
                    <span class="pd-info__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 20c0-4 4-7 8-7s8 3 8 7"/>
                        </svg>
                    </span>
                    <div class="pd-info__body">
                        <p class="pd-info__label">Nama Lengkap</p>
                        <p class="pd-info__value">{{ $pelanggan->name }}</p>
                    </div>
                </div>

                {{-- Email --}}
                <div class="pd-info">
                    <span class="pd-info__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="5" width="18" height="14" rx="2.5"/>
                            <path d="M3 8l9 6 9-6"/>
                        </svg>
                    </span>
                    <div class="pd-info__body">
                        <p class="pd-info__label">Email</p>
                        <p class="pd-info__value">{{ $pelanggan->email }}</p>
                    </div>
                </div>

                {{-- Nomor Telepon --}}
                <div class="pd-info">
                    <span class="pd-info__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2z"/>
                        </svg>
                    </span>
                    <div class="pd-info__body">
                        <p class="pd-info__label">Nomor Telepon</p>
                        <p class="pd-info__value {{ !$pelanggan->nomor_telepon ? 'pd-info__value--muted' : '' }}">
                            {{ $pelanggan->nomor_telepon ?? 'Belum diisi' }}
                        </p>
                    </div>
                </div>

                {{-- Jenis Kelamin --}}
                <div class="pd-info">
                    <span class="pd-info__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="10" cy="14" r="5"/>
                            <path d="M19 5l-5.5 5.5"/>
                            <path d="M15 5h4v4"/>
                        </svg>
                    </span>
                    <div class="pd-info__body">
                        <p class="pd-info__label">Jenis Kelamin</p>
                        @if($genderLabel !== '-')
                            <p class="pd-info__value">
                                <span class="pd-gender pd-gender--{{ $genderClass }}">
                                    {{ $genderLabel }}
                                </span>
                            </p>
                        @else
                            <p class="pd-info__value pd-info__value--muted">Belum diisi</p>
                        @endif
                    </div>
                </div>

                {{-- Tanggal Lahir --}}
                <div class="pd-info">
                    <span class="pd-info__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 8v4l3 2"/>
                            <circle cx="12" cy="12" r="9"/>
                        </svg>
                    </span>
                    <div class="pd-info__body">
                        <p class="pd-info__label">Tanggal Lahir</p>
                        <p class="pd-info__value {{ !$pelanggan->tanggal_lahir ? 'pd-info__value--muted' : '' }}">
                            {{ $pelanggan->tanggal_lahir
                                ? \Carbon\Carbon::parse($pelanggan->tanggal_lahir)->format('d M Y')
                                : 'Belum diisi' }}
                        </p>
                    </div>
                </div>

                {{-- Tanggal Bergabung --}}
                <div class="pd-info">
                    <span class="pd-info__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="5" width="18" height="16" rx="2.5"/>
                            <path d="M3 10h18"/>
                            <path d="M8 3v4"/>
                            <path d="M16 3v4"/>
                        </svg>
                    </span>
                    <div class="pd-info__body">
                        <p class="pd-info__label">Tanggal Bergabung</p>
                        <p class="pd-info__value {{ !$pelanggan->created_at ? 'pd-info__value--muted' : '' }}">
                            {{ $pelanggan->created_at
                                ? $pelanggan->created_at->format('d M Y')
                                : 'Belum diketahui' }}
                        </p>
                    </div>
                </div>

                {{-- Alamat (full width) --}}
                <div class="pd-info pd-info--full">
                    <span class="pd-info__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                    </span>
                    <div class="pd-info__body">
                        <p class="pd-info__label">Alamat</p>
                        <p class="pd-info__value {{ !$pelanggan->alamat ? 'pd-info__value--muted' : '' }}">
                            {{ $pelanggan->alamat ?? 'Belum diisi' }}
                        </p>
                    </div>
                </div>

            </div>

            {{-- Bio --}}
            <div class="pd-bio">
                <p class="pd-bio__label">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 21v-4a4 4 0 0 1 4-4h.5"/>
                        <path d="M21 21v-4a4 4 0 0 0-4-4h-.5"/>
                        <path d="M8 3v4a4 4 0 0 0 4 4 4 4 0 0 0 4-4V3"/>
                    </svg>
                    Bio
                </p>
                <p class="pd-bio__text {{ !$pelanggan->bio ? 'pd-bio__text--empty' : '' }}">
                    {{ $pelanggan->bio ?? 'Pelanggan belum mengisi bio.' }}
                </p>
            </div>

        </div>

    </div>

    {{-- ===== ASIDE: RINGKASAN ===== --}}
    <aside>

        <div class="pd-aside-card">
            <h3 class="pd-aside-card__title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 16v-4"/>
                    <circle cx="12" cy="8" r="0.6" fill="currentColor"/>
                </svg>
                Ringkasan Akun
            </h3>

            <dl class="pd-aside-list">
                <li>
                    <dt>Status Akun</dt>
                    <dd>Aktif</dd>
                </li>
                <li>
                    <dt>Peran</dt>
                    <dd>Pelanggan</dd>
                </li>
                @if($pelanggan->created_at)
                    <li>
                        <dt>Bergabung Sejak</dt>
                        <dd>{{ $pelanggan->created_at->translatedFormat('d F Y') }}</dd>
                    </li>
                @endif
                @if($pelanggan->nomor_telepon)
                    <li>
                        <dt>Kontak Utama</dt>
                        <dd>{{ $pelanggan->nomor_telepon }}</dd>
                    </li>
                @endif
            </dl>
        </div>

    </aside>

</div>

@endsection
