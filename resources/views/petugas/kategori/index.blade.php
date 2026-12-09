@extends('layouts.petugas')

@section('title', 'Kategori Barang')
@section('page-title', 'Kategori Barang')

@section('content')

<style>
    /* ============ ALERTS ============ */
    .kura-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
        border-radius: var(--kura-radius);
        margin-bottom: 18px;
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
        width: 24px;
        height: 24px;
        display: grid;
        place-items: center;
        border: none;
        background: transparent;
        color: inherit;
        cursor: pointer;
        border-radius: 6px;
        opacity: .6;
        transition: opacity .15s ease, background .15s ease;
    }

    .kura-alert__close:hover { opacity: 1; background: rgba(0,0,0,.05); }
    .kura-alert__close svg { width: 14px; height: 14px; }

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

    /* ============ PAGE HEADER ============ */
    .ktg-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .ktg-header__eyebrow {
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

    .ktg-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 20px;
        height: 1px;
        background: var(--kura-accent);
    }

    .ktg-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.2;
    }

    .ktg-header__sub {
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.5;
        max-width: 560px;
    }

    .ktg-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 18px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 600;
        font-family: inherit;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid transparent;
        transition: all .18s ease;
        white-space: nowrap;
    }

    .ktg-btn svg { width: 15px; height: 15px; }

    .ktg-btn--accent {
        background: var(--kura-accent);
        color: #fff;
        box-shadow: var(--kura-shadow-sm);
    }

    .ktg-btn--accent:hover {
        background: #9E5F28;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: var(--kura-shadow);
    }

    /* ============ SUMMARY + SEARCH ============ */
    .ktg-summary {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        margin-bottom: 24px;
        overflow: hidden;
    }

    .ktg-summary__top {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 20px 22px;
        border-bottom: 1px solid var(--kura-border);
        flex-wrap: wrap;
    }

    .ktg-summary__icon {
        width: 46px;
        height: 46px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: #E8EFF7;
        color: #17365D;
        flex-shrink: 0;
    }

    .ktg-summary__icon svg { width: 22px; height: 22px; }

    .ktg-summary__text {
        flex: 1;
        min-width: 0;
    }

    .ktg-summary__label {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 4px;
    }

    .ktg-summary__value {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0;
        line-height: 1.15;
        font-feature-settings: "tnum";
    }

    .ktg-summary__note {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 13px;
        background: #FAF8F3;
        border: 1px solid var(--kura-border);
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 500;
        color: var(--kura-ink-muted);
        white-space: nowrap;
    }

    .ktg-summary__note svg {
        width: 13px;
        height: 13px;
        color: var(--kura-accent);
        flex-shrink: 0;
    }

    .ktg-summary__note strong {
        color: var(--kura-ink);
        font-weight: 600;
    }

    /* ---- Search form ---- */
    .ktg-search {
        display: flex;
        gap: 10px;
        padding: 16px 22px;
        align-items: center;
        flex-wrap: wrap;
    }

    .ktg-search__field {
        position: relative;
        flex: 1;
        min-width: 220px;
        max-width: 480px;
    }

    .ktg-search__field-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        color: var(--kura-ink-muted);
        pointer-events: none;
    }

    .ktg-search__input {
        width: 100%;
        padding: 10px 14px 10px 40px;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 10px;
        font-family: inherit;
        font-size: 13.5px;
        color: var(--kura-ink);
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .ktg-search__input::placeholder { color: #A8B0B8; }

    .ktg-search__input:focus {
        border-color: var(--kura-primary);
        box-shadow: 0 0 0 4px rgba(23,54,93,.08);
    }

    .ktg-search-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 16px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        font-family: inherit;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid transparent;
        transition: all .18s ease;
        white-space: nowrap;
    }

    .ktg-search-btn svg { width: 14px; height: 14px; }

    .ktg-search-btn--primary {
        background: var(--kura-primary);
        color: #fff;
    }

    .ktg-search-btn--primary:hover {
        background: var(--kura-primary-dark);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: var(--kura-shadow);
    }

    .ktg-search-btn--ghost {
        background: transparent;
        border-color: var(--kura-border);
        color: var(--kura-ink);
    }

    .ktg-search-btn--ghost:hover {
        background: #F2EFE8;
        border-color: #D8D3C9;
        color: var(--kura-ink);
    }

    /* ============ PANEL ============ */
    .ktg-panel {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .ktg-panel__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 18px 22px;
        border-bottom: 1px solid var(--kura-border);
    }

    .ktg-panel__title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
    }

    .ktg-panel__title-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .ktg-panel__title-icon svg { width: 16px; height: 16px; }

    .ktg-panel__title h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .ktg-panel__title p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .ktg-panel__count {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 14px;
        background: #F3EFE7;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        color: var(--kura-ink-muted);
        font-feature-settings: "tnum";
        white-space: nowrap;
    }

    .ktg-panel__count svg { width: 13px; height: 13px; opacity: .7; }

    /* ============ TABLE ============ */
    .ktg-table {
        width: 100%;
        border-collapse: collapse;
    }

    .ktg-table thead th {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        padding: 14px 18px;
        text-align: left;
        background: #FAF8F3;
        border-bottom: 1px solid var(--kura-border);
        white-space: nowrap;
    }

    .ktg-table thead th.text-center { text-align: center; }
    .ktg-table thead th.text-right  { text-align: right; }

    .ktg-table tbody td {
        padding: 14px 18px;
        font-size: 13.5px;
        color: var(--kura-ink);
        border-bottom: 1px solid #EFEBE3;
        vertical-align: middle;
        line-height: 1.5;
    }

    .ktg-table tbody tr:last-child td { border-bottom: none; }
    .ktg-table tbody tr { transition: background .15s ease; }
    .ktg-table tbody tr:hover { background: #FAF8F3; }

    .ktg-table__num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 26px;
        height: 26px;
        padding: 0 7px;
        background: #F3EFE7;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
        color: var(--kura-ink-muted);
        font-feature-settings: "tnum";
    }

    /* ---- Category name cell ---- */
    .ktg-name {
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .ktg-name__icon {
        width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        border-radius: 8px;
        background: #E8EFF7;
        color: #17365D;
        flex-shrink: 0;
    }

    .ktg-name__icon svg { width: 14px; height: 14px; }

    .ktg-name__text {
        font-weight: 600;
        color: var(--kura-ink);
        line-height: 1.35;
    }

    /* ---- Count pill ---- */
    .ktg-count {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px 5px 9px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
        font-feature-settings: "tnum";
    }

    .ktg-count::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    .ktg-count--active   { background: #E8EFF7; color: #17365D; }
    .ktg-count--inactive { background: #EDE9E1; color: var(--kura-ink-muted); }

    /* ---- Total stock ---- */
    .ktg-stock {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        color: var(--kura-ink);
        font-weight: 600;
        font-feature-settings: "tnum";
        white-space: nowrap;
    }

    .ktg-stock svg {
        width: 13px;
        height: 13px;
        color: var(--kura-ink-muted);
        opacity: .7;
        flex-shrink: 0;
    }

    /* ---- Actions ---- */
    .ktg-actions {
        display: inline-flex;
        gap: 6px;
        justify-content: flex-end;
    }

    .ktg-icon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        padding: 0;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 8px;
        color: var(--kura-ink-muted);
        cursor: pointer;
        transition: all .15s ease;
        text-decoration: none;
    }

    .ktg-icon-btn svg { width: 14px; height: 14px; }

    .ktg-icon-btn--detail:hover {
        background: #E8EFF7;
        border-color: rgba(23,54,93,.3);
        color: #17365D;
    }

    .ktg-icon-btn--edit:hover {
        background: var(--kura-primary);
        border-color: var(--kura-primary);
        color: #fff;
    }

    .ktg-icon-btn--danger:hover {
        background: #FBEDEB;
        border-color: rgba(180,69,58,.35);
        color: #B4453A;
    }

    /* ============ EMPTY ============ */
    .ktg-empty {
        padding: 56px 24px;
        text-align: center;
    }

    .ktg-empty__art {
        display: inline-block;
        margin-bottom: 18px;
        color: #CFC8B9;
    }

    .ktg-empty__art svg { width: 84px; height: 84px; }

    .ktg-empty h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 18px;
        color: var(--kura-ink);
        margin: 0 0 8px;
    }

    .ktg-empty p {
        font-size: 13px;
        color: var(--kura-ink-muted);
        margin: 0 0 20px;
        line-height: 1.55;
        max-width: 380px;
        margin-left: auto;
        margin-right: auto;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 768px) {
        .ktg-header__title { font-size: 21px; }
        .ktg-summary__top { padding: 16px; }
        .ktg-search { padding: 14px 16px; }
        .ktg-panel__head { padding: 16px; }
        .ktg-table thead th,
        .ktg-table tbody td { padding: 12px 14px; }

        /* Hide No + Total Stok */
        .ktg-table thead th:nth-child(1),
        .ktg-table tbody td:nth-child(1),
        .ktg-table thead th:nth-child(4),
        .ktg-table tbody td:nth-child(4) { display: none; }
    }

    @media (max-width: 480px) {
        .ktg-header { flex-direction: column; align-items: flex-start; }
        .ktg-btn { width: 100%; justify-content: center; }
    }

    @media print {
        .ktg-search,
        .ktg-actions { display: none !important; }
        .ktg-summary { box-shadow: none !important; }
    }
</style>

{{-- ============ ALERTS ============ --}}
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

{{-- ============ PAGE HEADER ============ --}}
<div class="ktg-header">
    <div>
        <p class="ktg-header__eyebrow">Katalog</p>
        <h2 class="ktg-header__title">Kategori Barang</h2>
        <p class="ktg-header__sub">
            Kelola kategori barang toko Kulim Sejahtera.
        </p>
    </div>

    <a href="{{ route('petugas.kategori.create') }}" class="ktg-btn ktg-btn--accent">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 5v14"/>
            <path d="M5 12h14"/>
        </svg>
        Tambah Kategori
    </a>
</div>

{{-- ============ SUMMARY + SEARCH ============ --}}
<div class="ktg-summary">

    <div class="ktg-summary__top">
        <div class="ktg-summary__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/>
                <circle cx="7.5" cy="7.5" r="1.3"/>
            </svg>
        </div>

        <div class="ktg-summary__text">
            <p class="ktg-summary__label">Total Kategori</p>
            <p class="ktg-summary__value">{{ number_format($kategoris->count(), 0, ',', '.') }}</p>
        </div>

        @if(request('search'))
            <span class="ktg-summary__note">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="M21 21l-4.3-4.3"/>
                </svg>
                Pencarian: <strong>"{{ request('search') }}"</strong>
            </span>
        @endif
    </div>

    <form action="{{ route('petugas.kategori.index') }}" method="GET" class="ktg-search" role="search">

        <div class="ktg-search__field">
            <svg class="ktg-search__field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/>
                <path d="M21 21l-4.3-4.3"/>
            </svg>
            <input type="text"
                   name="search"
                   class="ktg-search__input"
                   placeholder="Cari nama kategori..."
                   value="{{ request('search') }}">
        </div>

        <button type="submit" class="ktg-search-btn ktg-search-btn--primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/>
                <path d="M21 21l-4.3-4.3"/>
            </svg>
            Cari
        </button>

        @if(request('search'))
            <a href="{{ route('petugas.kategori.index') }}" class="ktg-search-btn ktg-search-btn--ghost">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6L6 18"/>
                    <path d="M6 6l12 12"/>
                </svg>
                Reset
            </a>
        @endif

    </form>

</div>

{{-- ============ PANEL ============ --}}
<div class="ktg-panel">

    <div class="ktg-panel__head">
        <div class="ktg-panel__title">
            <span class="ktg-panel__title-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/>
                    <circle cx="7.5" cy="7.5" r="1.3"/>
                </svg>
            </span>
            <div>
                <h2>Daftar Kategori</h2>
                <p>Informasi seluruh kategori yang tersedia.</p>
            </div>
        </div>

        <span class="ktg-panel__count">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            </svg>
            {{ number_format($kategoris->count(), 0, ',', '.') }} Kategori
        </span>
    </div>

    <div class="table-responsive">
        <table class="ktg-table">
            <thead>
                <tr>
                    <th style="width: 56px;">No</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah Produk</th>
                    <th>Total Stok</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($kategoris as $kategori)
                    <tr>
                        <td>
                            <span class="ktg-table__num">{{ $loop->iteration }}</span>
                        </td>

                        <td>
                            <span class="ktg-name">
                                <span class="ktg-name__icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/>
                                        <circle cx="7.5" cy="7.5" r="1.3"/>
                                    </svg>
                                </span>
                                <span class="ktg-name__text">{{ $kategori->nama_kategori }}</span>
                            </span>
                        </td>

                        <td>
                            @if($kategori->produks_count > 0)
                                <span class="ktg-count ktg-count--active">
                                    {{ number_format($kategori->produks_count, 0, ',', '.') }} produk
                                </span>
                            @else
                                <span class="ktg-count ktg-count--inactive">Belum ada produk</span>
                            @endif
                        </td>

                        <td>
                            <span class="ktg-stock">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                                    <path d="M3 7v10l9 4 9-4V7"/>
                                </svg>
                                {{ number_format($kategori->produks_sum_stok ?? 0, 0, ',', '.') }} unit
                            </span>
                        </td>

                        <td>
                            <div class="ktg-actions">

                                <a href="{{ route('petugas.kategori.detail', $kategori->id) }}"
                                   class="ktg-icon-btn ktg-icon-btn--detail"
                                   title="Detail Kategori"
                                   aria-label="Detail Kategori">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </a>

                                <a href="{{ route('petugas.kategori.edit', $kategori->id) }}"
                                   class="ktg-icon-btn ktg-icon-btn--edit"
                                   title="Edit Kategori"
                                   aria-label="Edit Kategori">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 20h4l10-10a3 3 0 0 0-4-4L4 16v4z"/>
                                        <path d="M13.5 6.5l4 4"/>
                                    </svg>
                                </a>

                                <form action="{{ route('petugas.kategori.destroy', $kategori->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="ktg-icon-btn ktg-icon-btn--danger"
                                            title="Hapus Kategori"
                                            aria-label="Hapus Kategori">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 6h18"/>
                                            <path d="M8 6V4h8v2"/>
                                            <path d="M19 6l-1 14H6L5 6"/>
                                            <path d="M10 11v5"/>
                                            <path d="M14 11v5"/>
                                        </svg>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="ktg-empty">
                                <div class="ktg-empty__art" aria-hidden="true">
                                    <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M32 6l24 11-24 11L8 17 32 6z"/>
                                        <path d="M8 17v20l24 11V28"/>
                                        <path d="M56 17v20L32 48V28"/>
                                        <circle cx="20" cy="22" r="1.5"/>
                                    </svg>
                                </div>

                                @if(request('search'))
                                    <h3>Kategori tidak ditemukan</h3>
                                    <p>Tidak ada kategori dengan nama "{{ request('search') }}". Coba kata kunci lain atau reset pencarian.</p>

                                    <a href="{{ route('petugas.kategori.index') }}" class="ktg-btn ktg-btn--accent">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M18 6L6 18"/>
                                            <path d="M6 6l12 12"/>
                                        </svg>
                                        Reset Pencarian
                                    </a>
                                @else
                                    <h3>Belum ada kategori barang</h3>
                                    <p>Tambahkan kategori pertama Anda untuk mulai mengelompokkan produk toko.</p>

                                    <a href="{{ route('petugas.kategori.create') }}" class="ktg-btn ktg-btn--accent">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 5v14"/>
                                            <path d="M5 12h14"/>
                                        </svg>
                                        Tambah Kategori
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
