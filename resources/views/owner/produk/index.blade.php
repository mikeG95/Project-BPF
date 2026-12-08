@extends('layouts.owner')

@section('title', 'Data Produk')
@section('page-title', 'Data Produk')

@section('content')

@php
    $totalProduk = $produks->count();
    $totalStok   = $produks->sum('stok');
    $stokMenipis = $produks->filter(fn ($p) => $p->stok <= 5)->count();
@endphp

<style>
    /* ============ PAGE HEADER ============ */
    .prd-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .prd-header__eyebrow {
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

    .prd-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 20px;
        height: 1px;
        background: var(--kura-accent);
    }

    .prd-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.2;
    }

    .prd-header__sub {
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.5;
    }

    .prd-btn {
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

    .prd-btn svg { width: 15px; height: 15px; }

    .prd-btn--accent {
        background: var(--kura-accent);
        color: #fff;
        box-shadow: var(--kura-shadow-sm);
    }

    .prd-btn--accent:hover {
        background: #9E5F28;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: var(--kura-shadow);
    }

    /* ============ ALERTS ============ */
    .kura-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
        border-radius: var(--kura-radius);
        margin-bottom: 20px;
        font-size: 13.5px;
        line-height: 1.5;
        position: relative;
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

    /* ============ STATS ============ */
    .prd-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .prd-stat {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: transform .2s cubic-bezier(.2,.8,.2,1),
                    box-shadow .2s cubic-bezier(.2,.8,.2,1);
    }

    .prd-stat:hover {
        transform: translateY(-2px);
        box-shadow: var(--kura-shadow);
    }

    .prd-stat__icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        flex-shrink: 0;
    }

    .prd-stat__icon svg { width: 20px; height: 20px; }

    .prd-stat--total .prd-stat__icon {
        background: #E8EFF7;
        color: #17365D;
    }

    .prd-stat--stock .prd-stat__icon {
        background: #E7F2EC;
        color: #2F6B4F;
    }

    .prd-stat--low .prd-stat__icon {
        background: #F6E3E0;
        color: #A83B2E;
    }

    .prd-stat__label {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 6px;
    }

    .prd-stat__value {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 22px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0;
        line-height: 1.15;
        font-feature-settings: "tnum";
    }

    /* ============ PANEL ============ */
    .prd-panel {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .prd-panel__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 18px 22px;
        border-bottom: 1px solid var(--kura-border);
    }

    .prd-panel__title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
    }

    .prd-panel__title-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .prd-panel__title-icon svg { width: 16px; height: 16px; }

    .prd-panel__title h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .prd-panel__title p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .prd-panel__count {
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

    .prd-panel__count svg {
        width: 13px;
        height: 13px;
        opacity: .7;
    }

    /* ============ TABLE ============ */
    .prd-table {
        width: 100%;
        border-collapse: collapse;
    }

    .prd-table thead th {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        padding: 14px 22px;
        text-align: left;
        background: #FAF8F3;
        border-bottom: 1px solid var(--kura-border);
        white-space: nowrap;
    }

    .prd-table thead th.text-center { text-align: center; }
    .prd-table thead th.text-right  { text-align: right; }

    .prd-table tbody td {
        padding: 15px 22px;
        font-size: 13.5px;
        color: var(--kura-ink);
        border-bottom: 1px solid #EFEBE3;
        vertical-align: middle;
        line-height: 1.5;
    }

    .prd-table tbody tr:last-child td { border-bottom: none; }
    .prd-table tbody tr { transition: background .15s ease; }
    .prd-table tbody tr:hover { background: #FAF8F3; }

    .prd-table__num {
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

    .prd-table__name {
        font-weight: 600;
        color: var(--kura-ink);
    }

    .prd-tag {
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

    .prd-tag--muted {
        background: #F3EFE7;
        color: var(--kura-ink-muted);
    }

    .prd-table__price {
        font-weight: 600;
        color: var(--kura-ink);
        font-feature-settings: "tnum";
        white-space: nowrap;
    }

    /* ---- Stock pills ---- */
    .prd-stock {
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

    .prd-stock::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    .prd-stock--ok {
        background: #E7F2EC;
        color: #2F6B4F;
    }

    .prd-stock--low {
        background: #FBEDEB;
        color: #B4453A;
    }

    /* ---- Action buttons ---- */
    .prd-actions {
        display: inline-flex;
        gap: 6px;
        justify-content: flex-end;
    }

    .prd-icon-btn {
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

    .prd-icon-btn svg { width: 15px; height: 15px; }

    .prd-icon-btn--edit:hover {
        background: var(--kura-primary);
        border-color: var(--kura-primary);
        color: #fff;
    }

    .prd-icon-btn--danger:hover {
        background: #FBEDEB;
        border-color: rgba(180,69,58,.35);
        color: #B4453A;
    }

    /* ============ EMPTY STATE ============ */
    .prd-empty {
        padding: 56px 24px;
        text-align: center;
    }

    .prd-empty__art {
        display: inline-block;
        margin-bottom: 18px;
        color: #CFC8B9;
    }

    .prd-empty__art svg { width: 84px; height: 84px; }

    .prd-empty h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 18px;
        color: var(--kura-ink);
        margin: 0 0 8px;
    }

    .prd-empty p {
        font-size: 13px;
        color: var(--kura-ink-muted);
        margin: 0 0 20px;
        line-height: 1.55;
        max-width: 360px;
        margin-left: auto;
        margin-right: auto;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 900px) {
        .prd-stats { grid-template-columns: 1fr 1fr; }
        .prd-stat--low { grid-column: 1 / -1; }
    }

    @media (max-width: 768px) {
        .prd-stats { grid-template-columns: 1fr; gap: 12px; }
        .prd-stat--low { grid-column: auto; }

        .prd-header__title { font-size: 21px; }
        .prd-panel__head { padding: 16px; }
        .prd-table thead th,
        .prd-table tbody td { padding: 12px 14px; }

        /* Hide Kategori + Stok on mobile */
        .prd-table thead th:nth-child(3),
        .prd-table tbody td:nth-child(3),
        .prd-table thead th:nth-child(5),
        .prd-table tbody td:nth-child(5) { display: none; }
    }

    @media print {
        .prd-header__cta,
        .prd-icon-btn { display: none !important; }
        .prd-stat { box-shadow: none !important; transform: none !important; }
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

{{-- ============ HEADER ============ --}}
<div class="prd-header">
    <div>
        <p class="prd-header__eyebrow">Katalog Produk</p>
        <h2 class="prd-header__title">Data Produk</h2>
        <p class="prd-header__sub">
            Kelola informasi produk, harga, dan stok toko bangunan.
        </p>
    </div>

    <a href="{{ route('owner.produk.create') }}" class="prd-btn prd-btn--accent prd-header__cta">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 5v14"/>
            <path d="M5 12h14"/>
        </svg>
        Tambah Produk
    </a>
</div>

{{-- ============ STATS ============ --}}
@if($totalProduk > 0)
    <div class="prd-stats">

        <div class="prd-stat prd-stat--total">
            <div class="prd-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                    <path d="M3 7v10l9 4 9-4V7"/>
                    <path d="M12 11v10"/>
                </svg>
            </div>
            <div>
                <p class="prd-stat__label">Total Produk</p>
                <p class="prd-stat__value">{{ number_format($totalProduk, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="prd-stat prd-stat--stock">
            <div class="prd-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 6h18v12H3z"/>
                    <path d="M3 10h18"/>
                    <path d="M8 6v12"/>
                </svg>
            </div>
            <div>
                <p class="prd-stat__label">Total Stok</p>
                <p class="prd-stat__value">{{ number_format($totalStok, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="prd-stat prd-stat--low">
            <div class="prd-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 4l10 16H2L12 4z"/>
                    <path d="M12 10v4"/>
                    <circle cx="12" cy="17.2" r="0.6" fill="currentColor"/>
                </svg>
            </div>
            <div>
                <p class="prd-stat__label">Stok Menipis</p>
                <p class="prd-stat__value">{{ number_format($stokMenipis, 0, ',', '.') }}</p>
            </div>
        </div>

    </div>
@endif

{{-- ============ TABLE PANEL ============ --}}
<div class="prd-panel">

    <div class="prd-panel__head">
        <div class="prd-panel__title">
            <span class="prd-panel__title-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                    <path d="M3 7v10l9 4 9-4V7"/>
                    <path d="M12 11v10"/>
                </svg>
            </span>
            <div>
                <h2>Daftar Produk</h2>
                <p>Informasi seluruh produk yang tersedia.</p>
            </div>
        </div>

        <span class="prd-panel__count">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            </svg>
            {{ number_format($totalProduk, 0, ',', '.') }} Produk
        </span>
    </div>

    <div class="table-responsive">
        <table class="prd-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 56px;">No</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th class="text-center">Stok</th>
                    <th class="text-right" style="width: 100px;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($produks as $produk)
                    <tr>
                        <td class="text-center">
                            <span class="prd-table__num">{{ $loop->iteration }}</span>
                        </td>

                        <td>
                            <span class="prd-table__name">{{ $produk->nama_produk }}</span>
                        </td>

                        <td>
                            @if($produk->kategori?->nama_kategori)
                                <span class="prd-tag">{{ $produk->kategori->nama_kategori }}</span>
                            @else
                                <span class="prd-tag prd-tag--muted">Belum ada kategori</span>
                            @endif
                        </td>

                        <td>
                            <span class="prd-table__price">
                                Rp{{ number_format($produk->harga, 0, ',', '.') }}
                            </span>
                        </td>

                        <td class="text-center">
                            @if($produk->stok <= 5)
                                <span class="prd-stock prd-stock--low">{{ $produk->stok }} Unit</span>
                            @else
                                <span class="prd-stock prd-stock--ok">{{ $produk->stok }} Unit</span>
                            @endif
                        </td>

                        <td>
                            <div class="prd-actions">

                                <a href="{{ route('owner.produk.edit', $produk->id) }}"
                                   class="prd-icon-btn prd-icon-btn--edit"
                                   title="Edit Produk"
                                   aria-label="Edit Produk">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 20h4l10-10a3 3 0 0 0-4-4L4 16v4z"/>
                                        <path d="M13.5 6.5l4 4"/>
                                    </svg>
                                </a>

                                <form action="{{ route('owner.produk.destroy', $produk->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="prd-icon-btn prd-icon-btn--danger"
                                            title="Hapus Produk"
                                            aria-label="Hapus Produk">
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
                        <td colspan="6">
                            <div class="prd-empty">
                                <div class="prd-empty__art" aria-hidden="true">
                                    <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M8 22l24-11 24 11-24 11L8 22z"/>
                                        <path d="M8 22v22l24 11V33"/>
                                        <path d="M56 22v22L32 55V33"/>
                                        <path d="M20 28v8"/>
                                    </svg>
                                </div>
                                <h3>Belum ada produk</h3>
                                <p>Tambahkan produk pertama Anda untuk mulai mengelola katalog toko.</p>

                                <a href="{{ route('owner.produk.create') }}" class="prd-btn prd-btn--accent">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 5v14"/>
                                        <path d="M5 12h14"/>
                                    </svg>
                                    Tambah Produk
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
