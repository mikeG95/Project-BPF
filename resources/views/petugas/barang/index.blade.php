@extends('layouts.petugas')

@section('title', 'Data Barang')
@section('page-title', 'Data Barang')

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

    .kura-alert__body ul {
        margin: 0;
        padding-left: 18px;
        line-height: 1.55;
    }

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
    .brg-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .brg-header__eyebrow {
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

    .brg-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 20px;
        height: 1px;
        background: var(--kura-accent);
    }

    .brg-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.2;
    }

    .brg-header__sub {
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.5;
        max-width: 560px;
    }

    .brg-btn {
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

    .brg-btn svg { width: 15px; height: 15px; }

    .brg-btn--accent {
        background: var(--kura-accent);
        color: #fff;
        box-shadow: var(--kura-shadow-sm);
    }

    .brg-btn--accent:hover {
        background: #9E5F28;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: var(--kura-shadow);
    }

    /* ============ SUMMARY + SEARCH ============ */
    .brg-summary {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        margin-bottom: 24px;
        overflow: hidden;
    }

    .brg-summary__top {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 20px 22px;
        border-bottom: 1px solid var(--kura-border);
        flex-wrap: wrap;
    }

    .brg-summary__icon {
        width: 46px;
        height: 46px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: #E8EFF7;
        color: #17365D;
        flex-shrink: 0;
    }

    .brg-summary__icon svg { width: 22px; height: 22px; }

    .brg-summary__text {
        flex: 1;
        min-width: 0;
    }

    .brg-summary__label {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 4px;
    }

    .brg-summary__value {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0;
        line-height: 1.15;
        font-feature-settings: "tnum";
    }

    .brg-summary__note {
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

    .brg-summary__note svg {
        width: 13px;
        height: 13px;
        color: var(--kura-accent);
        flex-shrink: 0;
    }

    .brg-summary__note strong {
        color: var(--kura-ink);
        font-weight: 600;
    }

    /* ---- Search form ---- */
    .brg-search {
        display: flex;
        gap: 10px;
        padding: 16px 22px;
        align-items: center;
        flex-wrap: wrap;
    }

    .brg-search__field {
        position: relative;
        flex: 1;
        min-width: 220px;
        max-width: 480px;
    }

    .brg-search__field-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        color: var(--kura-ink-muted);
        pointer-events: none;
    }

    .brg-search__input {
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

    .brg-search__input::placeholder { color: #A8B0B8; }

    .brg-search__input:focus {
        border-color: var(--kura-primary);
        box-shadow: 0 0 0 4px rgba(23,54,93,.08);
    }

    .brg-search-btn {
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

    .brg-search-btn svg { width: 14px; height: 14px; }

    .brg-search-btn--primary {
        background: var(--kura-primary);
        color: #fff;
    }

    .brg-search-btn--primary:hover {
        background: var(--kura-primary-dark);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: var(--kura-shadow);
    }

    .brg-search-btn--ghost {
        background: transparent;
        border-color: var(--kura-border);
        color: var(--kura-ink);
    }

    .brg-search-btn--ghost:hover {
        background: #F2EFE8;
        border-color: #D8D3C9;
        color: var(--kura-ink);
    }

    /* ============ PANEL ============ */
    .brg-panel {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .brg-panel__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 18px 22px;
        border-bottom: 1px solid var(--kura-border);
    }

    .brg-panel__title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
    }

    .brg-panel__title-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .brg-panel__title-icon svg { width: 16px; height: 16px; }

    .brg-panel__title h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .brg-panel__title p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .brg-panel__count {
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

    .brg-panel__count svg { width: 13px; height: 13px; opacity: .7; }

    /* ============ TABLE ============ */
    .brg-table {
        width: 100%;
        border-collapse: collapse;
    }

    .brg-table thead th {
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

    .brg-table thead th.text-center { text-align: center; }
    .brg-table thead th.text-right  { text-align: right; }

    .brg-table tbody td {
        padding: 14px 18px;
        font-size: 13.5px;
        color: var(--kura-ink);
        border-bottom: 1px solid #EFEBE3;
        vertical-align: middle;
        line-height: 1.5;
    }

    .brg-table tbody tr:last-child td { border-bottom: none; }
    .brg-table tbody tr { transition: background .15s ease; }
    .brg-table tbody tr:hover { background: #FAF8F3; }

    .brg-table__num {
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

    .brg-table__name {
        font-weight: 600;
        color: var(--kura-ink);
        line-height: 1.35;
    }

    .brg-tag {
        display: inline-flex;
        align-items: center;
        padding: 5px 11px;
        background: #E8EFF7;
        color: #17365D;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .brg-tag--muted {
        background: #F3EFE7;
        color: var(--kura-ink-muted);
    }

    .brg-table__price,
    .brg-table__stock {
        font-weight: 600;
        color: var(--kura-ink);
        font-feature-settings: "tnum";
        white-space: nowrap;
    }

    /* ---- Status pill ---- */
    .brg-status {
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

    .brg-status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    .brg-status--out { background: #FBEDEB; color: #B4453A; }
    .brg-status--low { background: #FBF1DE; color: #966C1B; }
    .brg-status--ok  { background: #E7F2EC; color: #2F6B4F; }

    /* ---- Inline stock form ---- */
    .brg-stock-form {
        display: flex;
        gap: 6px;
        align-items: stretch;
    }

    .brg-stock-input {
        flex: 1;
        min-width: 70px;
        max-width: 100px;
        padding: 8px 10px;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 8px;
        font-size: 13px;
        font-family: inherit;
        color: var(--kura-ink);
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
        font-feature-settings: "tnum";
    }

    .brg-stock-input::placeholder {
        color: #A8B0B8;
        font-size: 12px;
    }

    .brg-stock-input:focus {
        border-color: var(--kura-primary);
        box-shadow: 0 0 0 3px rgba(23,54,93,.08);
    }

    .brg-stock-input::-webkit-inner-spin-button,
    .brg-stock-input::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .brg-stock-input[type="number"] { -moz-appearance: textfield; }

    .brg-stock-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        padding: 0;
        background: #2F6B4F;
        border: 1px solid #2F6B4F;
        border-radius: 8px;
        color: #fff;
        cursor: pointer;
        transition: all .18s ease;
        flex-shrink: 0;
    }

    .brg-stock-btn svg { width: 15px; height: 15px; }

    .brg-stock-btn:hover {
        background: #24563F;
        border-color: #24563F;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(47,107,79,.25);
    }

    /* ---- Edit button ---- */
    .brg-edit-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        color: var(--kura-ink);
        text-decoration: none;
        transition: all .15s ease;
        white-space: nowrap;
    }

    .brg-edit-btn svg { width: 13px; height: 13px; }

    .brg-edit-btn:hover {
        background: var(--kura-primary);
        border-color: var(--kura-primary);
        color: #fff;
    }

    /* ============ EMPTY ============ */
    .brg-empty {
        padding: 56px 24px;
        text-align: center;
    }

    .brg-empty__art {
        display: inline-block;
        margin-bottom: 18px;
        color: #CFC8B9;
    }

    .brg-empty__art svg { width: 84px; height: 84px; }

    .brg-empty h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 18px;
        color: var(--kura-ink);
        margin: 0 0 8px;
    }

    .brg-empty p {
        font-size: 13px;
        color: var(--kura-ink-muted);
        margin: 0 0 20px;
        line-height: 1.55;
        max-width: 380px;
        margin-left: auto;
        margin-right: auto;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 1200px) {
        /* Hide Kategori di layar sedang */
        .brg-table thead th:nth-child(3),
        .brg-table tbody td:nth-child(3) { display: none; }
    }

    @media (max-width: 1024px) {
        /* Hide Harga */
        .brg-table thead th:nth-child(4),
        .brg-table tbody td:nth-child(4) { display: none; }
    }

    @media (max-width: 768px) {
        .brg-header__title { font-size: 21px; }
        .brg-summary__top { padding: 16px; }
        .brg-search { padding: 14px 16px; }
        .brg-panel__head { padding: 16px; }
        .brg-table thead th,
        .brg-table tbody td { padding: 12px 14px; }

        /* Hide No + Status */
        .brg-table thead th:nth-child(1),
        .brg-table tbody td:nth-child(1),
        .brg-table thead th:nth-child(6),
        .brg-table tbody td:nth-child(6) { display: none; }
    }

    @media print {
        .brg-search,
        .brg-stock-form,
        .brg-edit-btn { display: none !important; }
        .brg-summary { box-shadow: none !important; }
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

@if($errors->any())
    <div class="kura-alert kura-alert--danger" role="alert">
        <span class="kura-alert__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 4l10 16H2L12 4z"/>
                <path d="M12 10v4"/>
                <circle cx="12" cy="17.2" r="0.6" fill="currentColor"/>
            </svg>
        </span>
        <div class="kura-alert__body">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="kura-alert__close" aria-label="Tutup" onclick="this.closest('.kura-alert').remove()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 6L6 18"/>
                <path d="M6 6l12 12"/>
            </svg>
        </button>
    </div>
@endif

{{-- ============ PAGE HEADER ============ --}}
<div class="brg-header">
    <div>
        <p class="brg-header__eyebrow">Inventaris</p>
        <h2 class="brg-header__title">Data Barang</h2>
        <p class="brg-header__sub">
            Lihat dan kelola persediaan barang toko Kulim Sejahtera.
        </p>
    </div>

    <a href="{{ route('petugas.barang.create') }}" class="brg-btn brg-btn--accent">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 5v14"/>
            <path d="M5 12h14"/>
        </svg>
        Tambah Barang
    </a>
</div>

{{-- ============ SUMMARY + SEARCH ============ --}}
<div class="brg-summary">

    <div class="brg-summary__top">
        <div class="brg-summary__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                <path d="M3 7v10l9 4 9-4V7"/>
                <path d="M12 11v10"/>
            </svg>
        </div>

        <div class="brg-summary__text">
            <p class="brg-summary__label">Total Barang</p>
            <p class="brg-summary__value">{{ number_format($produks->count(), 0, ',', '.') }}</p>
        </div>

        @if(request('search'))
            <span class="brg-summary__note">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="M21 21l-4.3-4.3"/>
                </svg>
                Pencarian: <strong>"{{ request('search') }}"</strong>
            </span>
        @endif
    </div>

    <form action="{{ route('petugas.barang.index') }}" method="GET" class="brg-search" role="search">

        <div class="brg-search__field">
            <svg class="brg-search__field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/>
                <path d="M21 21l-4.3-4.3"/>
            </svg>
            <input type="text"
                   name="search"
                   class="brg-search__input"
                   placeholder="Cari nama barang..."
                   value="{{ request('search') }}">
        </div>

        <button type="submit" class="brg-search-btn brg-search-btn--primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/>
                <path d="M21 21l-4.3-4.3"/>
            </svg>
            Cari
        </button>

        @if(request('search'))
            <a href="{{ route('petugas.barang.index') }}" class="brg-search-btn brg-search-btn--ghost">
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
<div class="brg-panel">

    <div class="brg-panel__head">
        <div class="brg-panel__title">
            <span class="brg-panel__title-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                    <path d="M3 7v10l9 4 9-4V7"/>
                    <path d="M12 11v10"/>
                </svg>
            </span>
            <div>
                <h2>Daftar Inventaris</h2>
                <p>Kelola stok dan informasi barang toko.</p>
            </div>
        </div>

        <span class="brg-panel__count">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            </svg>
            {{ $produks->count() }} Barang
        </span>
    </div>

    <div class="table-responsive">
        <table class="brg-table">
            <thead>
                <tr>
                    <th style="width: 56px;">No</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th class="text-right">Harga</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Status</th>
                    <th style="min-width: 180px;">Tambah Stok</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($produks as $produk)
                    <tr>
                        <td>
                            <span class="brg-table__num">{{ $loop->iteration }}</span>
                        </td>

                        <td>
                            <span class="brg-table__name">{{ $produk->nama_produk }}</span>
                        </td>

                        <td>
                            @if($produk->kategori?->nama_kategori)
                                <span class="brg-tag">{{ $produk->kategori->nama_kategori }}</span>
                            @else
                                <span class="brg-tag brg-tag--muted">Belum ada kategori</span>
                            @endif
                        </td>

                        <td class="text-right">
                            <span class="brg-table__price">
                                Rp{{ number_format($produk->harga, 0, ',', '.') }}
                            </span>
                        </td>

                        <td class="text-center">
                            <span class="brg-table__stock">
                                {{ number_format($produk->stok, 0, ',', '.') }}
                            </span>
                        </td>

                        <td class="text-center">
                            @if($produk->stok <= 0)
                                <span class="brg-status brg-status--out">Habis</span>
                            @elseif($produk->stok <= 10)
                                <span class="brg-status brg-status--low">Menipis</span>
                            @else
                                <span class="brg-status brg-status--ok">Tersedia</span>
                            @endif
                        </td>

                        <td>
                            <form action="{{ route('petugas.stok.tambah', $produk->id) }}"
                                  method="POST"
                                  class="brg-stock-form">
                                @csrf

                                <input type="number"
                                       name="jumlah"
                                       class="brg-stock-input"
                                       placeholder="Jumlah"
                                       min="1"
                                       required>

                                <button type="submit"
                                        class="brg-stock-btn"
                                        title="Tambah Stok"
                                        aria-label="Tambah Stok">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 5v14"/>
                                        <path d="M5 12h14"/>
                                    </svg>
                                </button>
                            </form>
                        </td>

                        <td style="text-align: right;">
                            <a href="{{ route('petugas.barang.edit', $produk->id) }}"
                               class="brg-edit-btn">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 20h4l10-10a3 3 0 0 0-4-4L4 16v4z"/>
                                    <path d="M13.5 6.5l4 4"/>
                                </svg>
                                Edit
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <div class="brg-empty">
                                <div class="brg-empty__art" aria-hidden="true">
                                    <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M8 22l24-11 24 11-24 11L8 22z"/>
                                        <path d="M8 22v22l24 11V33"/>
                                        <path d="M56 22v22L32 55V33"/>
                                        <path d="M20 28v8"/>
                                    </svg>
                                </div>

                                @if(request('search'))
                                    <h3>Barang tidak ditemukan</h3>
                                    <p>Tidak ada barang yang cocok dengan kata kunci "{{ request('search') }}". Coba kata kunci lain atau reset pencarian.</p>

                                    <a href="{{ route('petugas.barang.index') }}" class="brg-btn brg-btn--accent">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M18 6L6 18"/>
                                            <path d="M6 6l12 12"/>
                                        </svg>
                                        Reset Pencarian
                                    </a>
                                @else
                                    <h3>Belum ada data barang</h3>
                                    <p>Tambahkan barang pertama Anda untuk mulai mengelola inventaris toko.</p>

                                    <a href="{{ route('petugas.barang.create') }}" class="brg-btn brg-btn--accent">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 5v14"/>
                                            <path d="M5 12h14"/>
                                        </svg>
                                        Tambah Barang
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
