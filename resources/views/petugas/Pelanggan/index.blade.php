@extends('layouts.petugas')

@section('title', 'Data Pelanggan')
@section('page-title', 'Data Pelanggan')

@section('content')

<style>
    /* ============ ALERT ============ */
    .kura-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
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

    /* ============ PAGE HEADER ============ */
    .plg-header {
        margin-bottom: 24px;
    }

    .plg-header__eyebrow {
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

    .plg-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 20px;
        height: 1px;
        background: var(--kura-accent);
    }

    .plg-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.2;
    }

    .plg-header__sub {
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.5;
        max-width: 560px;
    }

    /* ============ SUMMARY + SEARCH ============ */
    .plg-summary {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        margin-bottom: 24px;
        overflow: hidden;
    }

    .plg-summary__top {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 20px 22px;
        border-bottom: 1px solid var(--kura-border);
        flex-wrap: wrap;
    }

    .plg-summary__icon {
        width: 46px;
        height: 46px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: #E8EFF7;
        color: #17365D;
        flex-shrink: 0;
    }

    .plg-summary__icon svg { width: 22px; height: 22px; }

    .plg-summary__text {
        flex: 1;
        min-width: 0;
    }

    .plg-summary__label {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 4px;
    }

    .plg-summary__value {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0;
        line-height: 1.15;
        font-feature-settings: "tnum";
    }

    .plg-summary__note {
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

    .plg-summary__note svg {
        width: 13px;
        height: 13px;
        color: var(--kura-accent);
        flex-shrink: 0;
    }

    .plg-summary__note strong {
        color: var(--kura-ink);
        font-weight: 600;
    }

    /* ---- Search form ---- */
    .plg-search {
        display: flex;
        gap: 10px;
        padding: 16px 22px;
        align-items: center;
        flex-wrap: wrap;
    }

    .plg-search__field {
        position: relative;
        flex: 1;
        min-width: 220px;
        max-width: 480px;
    }

    .plg-search__field-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        color: var(--kura-ink-muted);
        pointer-events: none;
    }

    .plg-search__input {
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

    .plg-search__input::placeholder { color: #A8B0B8; }

    .plg-search__input:focus {
        border-color: var(--kura-primary);
        box-shadow: 0 0 0 4px rgba(23,54,93,.08);
    }

    .plg-btn {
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

    .plg-btn svg { width: 14px; height: 14px; }

    .plg-btn--primary {
        background: var(--kura-primary);
        color: #fff;
    }

    .plg-btn--primary:hover {
        background: var(--kura-primary-dark);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: var(--kura-shadow);
    }

    .plg-btn--ghost {
        background: transparent;
        border-color: var(--kura-border);
        color: var(--kura-ink);
    }

    .plg-btn--ghost:hover {
        background: #F2EFE8;
        border-color: #D8D3C9;
        color: var(--kura-ink);
    }

    /* ============ PANEL ============ */
    .plg-panel {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .plg-panel__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 18px 22px;
        border-bottom: 1px solid var(--kura-border);
    }

    .plg-panel__title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
    }

    .plg-panel__title-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .plg-panel__title-icon svg { width: 16px; height: 16px; }

    .plg-panel__title h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .plg-panel__title p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .plg-panel__count {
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

    .plg-panel__count svg { width: 13px; height: 13px; opacity: .7; }

    /* ============ TABLE ============ */
    .plg-table {
        width: 100%;
        border-collapse: collapse;
    }

    .plg-table thead th {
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

    .plg-table thead th.text-center { text-align: center; }
    .plg-table thead th.text-right { text-align: right; }

    .plg-table tbody td {
        padding: 14px 18px;
        font-size: 13.5px;
        color: var(--kura-ink);
        border-bottom: 1px solid #EFEBE3;
        vertical-align: middle;
        line-height: 1.5;
    }

    .plg-table tbody tr:last-child td { border-bottom: none; }
    .plg-table tbody tr { transition: background .15s ease; }
    .plg-table tbody tr:hover { background: #FAF8F3; }

    .plg-table__num {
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

    /* ---- Customer cell ---- */
    .plg-customer {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .plg-customer__avatar {
        width: 32px;
        height: 32px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #E8EFF7;
        color: #17365D;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        flex-shrink: 0;
        letter-spacing: .02em;
    }

    .plg-customer__name {
        font-weight: 600;
        color: var(--kura-ink);
        line-height: 1.35;
    }

    .plg-table__email {
        color: var(--kura-primary);
        font-weight: 500;
        font-size: 13px;
        text-decoration: none;
        border-bottom: 1px solid transparent;
        transition: border-color .15s ease, color .15s ease;
        word-break: break-word;
    }

    .plg-table__email:hover {
        color: var(--kura-accent);
        border-bottom-color: var(--kura-accent);
    }

    .plg-table__phone {
        font-size: 12.5px;
        color: var(--kura-ink-muted);
        font-feature-settings: "tnum";
        white-space: nowrap;
    }

    /* ---- Gender pill ---- */
    .plg-gender {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 11px 4px 9px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .plg-gender::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    .plg-gender--male   { background: #E6EEF8; color: #2F5B91; }
    .plg-gender--female { background: #F5E1E7; color: #9B3960; }
    .plg-gender--muted  { background: #EDE9E1; color: var(--kura-ink-muted); }

    /* ---- Address ---- */
    .plg-address {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        font-size: 12.5px;
        color: var(--kura-ink-muted);
        line-height: 1.45;
        max-width: 260px;
    }

    /* ---- Date ---- */
    .plg-date {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        color: var(--kura-ink-muted);
        white-space: nowrap;
        font-feature-settings: "tnum";
    }

    .plg-date svg { width: 12px; height: 12px; opacity: .7; flex-shrink: 0; }

    /* ---- Detail button ---- */
    .plg-detail-btn {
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

    .plg-detail-btn svg { width: 13px; height: 13px; }

    .plg-detail-btn:hover {
        background: var(--kura-primary);
        border-color: var(--kura-primary);
        color: #fff;
    }

    /* ============ EMPTY ============ */
    .plg-empty {
        padding: 56px 24px;
        text-align: center;
    }

    .plg-empty__art {
        display: inline-block;
        margin-bottom: 18px;
        color: #CFC8B9;
    }

    .plg-empty__art svg { width: 84px; height: 84px; }

    .plg-empty h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 18px;
        color: var(--kura-ink);
        margin: 0 0 8px;
    }

    .plg-empty p {
        font-size: 13px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.55;
        max-width: 380px;
        margin-left: auto;
        margin-right: auto;
    }

    /* ============ PAGINATION ============ */
    .plg-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 16px 22px;
        border-top: 1px solid var(--kura-border);
        background: #FCFBF8;
    }

    .plg-pagination__info {
        font-size: 12.5px;
        color: var(--kura-ink-muted);
        line-height: 1.5;
    }

    .plg-pagination__info strong {
        color: var(--kura-ink);
        font-weight: 600;
        font-feature-settings: "tnum";
    }

    /* Style default Laravel pagination */
    .plg-pagination .pagination {
        margin: 0;
        gap: 4px;
        flex-wrap: wrap;
    }

    .plg-pagination .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        height: 32px;
        padding: 0 10px;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--kura-ink);
        text-decoration: none;
        transition: all .15s ease;
        font-feature-settings: "tnum";
    }

    .plg-pagination .page-link:hover {
        background: #F2EFE8;
        border-color: #D8D3C9;
        color: var(--kura-ink);
    }

    .plg-pagination .page-item.active .page-link {
        background: var(--kura-primary);
        border-color: var(--kura-primary);
        color: #fff;
    }

    .plg-pagination .page-item.disabled .page-link {
        background: #FAF8F3;
        color: #C0BBAE;
        cursor: not-allowed;
        border-color: var(--kura-border);
    }

    /* Hide "Showing X to Y of Z" text yang dibawa paginator */
    .plg-pagination .pagination + *,
    .plg-pagination nav > div:first-child:not(:only-child) {
        display: none;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 1024px) {
        /* Hide address di tablet */
        .plg-table thead th:nth-child(6),
        .plg-table tbody td:nth-child(6) { display: none; }
    }

    @media (max-width: 768px) {
        .plg-header__title { font-size: 21px; }
        .plg-summary__top { padding: 16px; }
        .plg-search { padding: 14px 16px; }
        .plg-panel__head { padding: 16px; }
        .plg-table thead th,
        .plg-table tbody td { padding: 12px 14px; }

        /* Hide No + Jenis Kelamin di mobile */
        .plg-table thead th:nth-child(1),
        .plg-table tbody td:nth-child(1),
        .plg-table thead th:nth-child(5),
        .plg-table tbody td:nth-child(5) { display: none; }

        .plg-pagination { padding: 14px 16px; }
    }

    @media print {
        .plg-search,
        .plg-detail-btn { display: none !important; }
        .plg-summary { box-shadow: none !important; }
    }
</style>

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
<div class="plg-header">
    <p class="plg-header__eyebrow">Pelanggan</p>
    <h2 class="plg-header__title">Data Pelanggan</h2>
    <p class="plg-header__sub">
        Kelola dan lihat informasi pelanggan toko Kulim Sejahtera.
    </p>
</div>

{{-- ============ SUMMARY + SEARCH ============ --}}
<div class="plg-summary">

    <div class="plg-summary__top">
        <div class="plg-summary__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="8" r="3.5"/>
                <path d="M2 20c0-3.5 3-6 7-6s7 2.5 7 6"/>
                <path d="M17 5.5a3 3 0 0 1 0 6"/>
                <path d="M22 20c0-2.5-1.5-4.5-4-5.5"/>
            </svg>
        </div>

        <div class="plg-summary__text">
            <p class="plg-summary__label">Total Pelanggan</p>
            <p class="plg-summary__value">{{ number_format($totalPelanggan, 0, ',', '.') }}</p>
        </div>

        @if(request('search'))
            <span class="plg-summary__note">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="M21 21l-4.3-4.3"/>
                </svg>
                Pencarian: <strong>"{{ request('search') }}"</strong>
            </span>
        @endif
    </div>

    <form action="{{ route('petugas.pelanggan.index') }}" method="GET" class="plg-search" role="search">

        <div class="plg-search__field">
            <svg class="plg-search__field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/>
                <path d="M21 21l-4.3-4.3"/>
            </svg>
            <input type="text"
                   name="search"
                   class="plg-search__input"
                   placeholder="Cari pelanggan berdasarkan nama, email, atau telepon..."
                   value="{{ request('search') }}">
        </div>

        <button type="submit" class="plg-btn plg-btn--primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/>
                <path d="M21 21l-4.3-4.3"/>
            </svg>
            Cari
        </button>

        @if(request('search'))
            <a href="{{ route('petugas.pelanggan.index') }}" class="plg-btn plg-btn--ghost">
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
<div class="plg-panel">

    <div class="plg-panel__head">
        <div class="plg-panel__title">
            <span class="plg-panel__title-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="8" r="3.5"/>
                    <path d="M2 20c0-3.5 3-6 7-6s7 2.5 7 6"/>
                    <path d="M17 5.5a3 3 0 0 1 0 6"/>
                    <path d="M22 20c0-2.5-1.5-4.5-4-5.5"/>
                </svg>
            </span>
            <div>
                <h2>Daftar Pelanggan</h2>
                <p>Informasi seluruh pelanggan terdaftar.</p>
            </div>
        </div>

        <span class="plg-panel__count">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            </svg>
            {{ $pelanggans->count() }} / {{ number_format($pelanggans->total(), 0, ',', '.') }} pelanggan
        </span>
    </div>

    <div class="table-responsive">
        <table class="plg-table">
            <thead>
                <tr>
                    <th style="width: 56px;">No</th>
                    <th>Nama Pelanggan</th>
                    <th>Email</th>
                    <th>Nomor Telepon</th>
                    <th>Jenis Kelamin</th>
                    <th>Alamat</th>
                    <th>Bergabung</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pelanggans as $index => $pelanggan)
                    <tr>
                        <td>
                            <span class="plg-table__num">
                                {{ $pelanggans->firstItem() + $index }}
                            </span>
                        </td>

                        <td>
                            <span class="plg-customer">
                                <span class="plg-customer__avatar" aria-hidden="true">
                                    {{ mb_substr($pelanggan->name ?? '?', 0, 1) }}
                                </span>
                                <span class="plg-customer__name">{{ $pelanggan->name }}</span>
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('petugas.pelanggan.show', $pelanggan->id) }}"
                               class="plg-table__email">
                                {{ $pelanggan->email }}
                            </a>
                        </td>

                        <td>
                            <span class="plg-table__phone">{{ $pelanggan->nomor_telepon ?? '-' }}</span>
                        </td>

                        <td>
                            @if($pelanggan->jenis_kelamin == 'Laki-laki' || $pelanggan->jenis_kelamin == 'L')
                                <span class="plg-gender plg-gender--male">Laki-laki</span>
                            @elseif($pelanggan->jenis_kelamin == 'Perempuan' || $pelanggan->jenis_kelamin == 'P')
                                <span class="plg-gender plg-gender--female">Perempuan</span>
                            @elseif($pelanggan->jenis_kelamin)
                                <span class="plg-gender plg-gender--muted">{{ $pelanggan->jenis_kelamin }}</span>
                            @else
                                <span class="plg-gender plg-gender--muted">-</span>
                            @endif
                        </td>

                        <td>
                            <div class="plg-address">{{ $pelanggan->alamat ?? '-' }}</div>
                        </td>

                        <td>
                            <span class="plg-date">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="5" width="18" height="16" rx="2.5"/>
                                    <path d="M3 10h18"/>
                                    <path d="M8 3v4"/>
                                    <path d="M16 3v4"/>
                                </svg>
                                {{ $pelanggan->created_at ? $pelanggan->created_at->format('d M Y') : '-' }}
                            </span>
                        </td>

                        <td style="text-align: right;">
                            <a href="{{ route('petugas.pelanggan.show', $pelanggan->id) }}"
                               class="plg-detail-btn">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <div class="plg-empty">
                                <div class="plg-empty__art" aria-hidden="true">
                                    <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="26" cy="22" r="10"/>
                                        <path d="M8 56c0-10 8-18 18-18s18 8 18 18"/>
                                        <circle cx="48" cy="26" r="6"/>
                                        <path d="M42 50c0-7 4-12 10-12s10 5 10 12"/>
                                    </svg>
                                </div>
                                @if(request('search'))
                                    <h3>Tidak ada pelanggan yang cocok</h3>
                                    <p>Tidak ditemukan pelanggan dengan kata kunci "{{ request('search') }}". Coba kata kunci lain atau reset pencarian.</p>
                                @else
                                    <h3>Belum ada data pelanggan</h3>
                                    <p>Data pelanggan akan muncul di sini setelah pengguna mendaftar sebagai pembeli.</p>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- ============ PAGINATION ============ --}}
    @if($pelanggans->total() > 0)
        <div class="plg-pagination">
            <div class="plg-pagination__info">
                Menampilkan
                <strong>{{ $pelanggans->firstItem() ?? 0 }}</strong>
                –
                <strong>{{ $pelanggans->lastItem() ?? 0 }}</strong>
                dari
                <strong>{{ $pelanggans->total() }}</strong>
                pelanggan
            </div>

            {{ $pelanggans->links() }}
        </div>
    @endif

</div>

@endsection
