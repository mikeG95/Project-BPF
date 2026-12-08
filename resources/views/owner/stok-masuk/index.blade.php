@extends('layouts.owner')

@section('title', 'Riwayat Barang Masuk')
@section('page-title', 'Riwayat Barang Masuk')

@section('content')

@php
    $totalMasuk = $stokMasuks->count();
    $totalUnit  = $stokMasuks->sum('jumlah');
@endphp

<style>
    /* ============ PAGE HEADER ============ */
    .stk-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .stk-header__eyebrow {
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

    .stk-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 20px;
        height: 1px;
        background: var(--kura-accent);
    }

    .stk-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.2;
    }

    .stk-header__sub {
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.5;
        max-width: 560px;
    }

    .stk-btn {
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

    .stk-btn svg { width: 15px; height: 15px; }

    .stk-btn--accent {
        background: var(--kura-accent);
        color: #fff;
        box-shadow: var(--kura-shadow-sm);
    }

    .stk-btn--accent:hover {
        background: #9E5F28;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: var(--kura-shadow);
    }

    /* ============ STATS ============ */
    .stk-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .stk-stat {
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

    .stk-stat:hover {
        transform: translateY(-2px);
        box-shadow: var(--kura-shadow);
    }

    .stk-stat__icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        flex-shrink: 0;
    }

    .stk-stat__icon svg { width: 20px; height: 20px; }

    .stk-stat--trx .stk-stat__icon {
        background: #E8EFF7;
        color: #17365D;
    }

    .stk-stat--unit .stk-stat__icon {
        background: #E7F2EC;
        color: #2F6B4F;
    }

    .stk-stat__label {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 6px;
    }

    .stk-stat__value {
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
    .stk-panel {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .stk-panel__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 18px 22px;
        border-bottom: 1px solid var(--kura-border);
    }

    .stk-panel__title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
    }

    .stk-panel__title-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .stk-panel__title-icon svg { width: 16px; height: 16px; }

    .stk-panel__title h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .stk-panel__title p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .stk-panel__count {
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

    .stk-panel__count svg {
        width: 13px;
        height: 13px;
        opacity: .7;
    }

    /* ============ TABLE ============ */
    .stk-table {
        width: 100%;
        border-collapse: collapse;
    }

    .stk-table thead th {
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

    .stk-table thead th.text-center { text-align: center; }

    .stk-table tbody td {
        padding: 15px 22px;
        font-size: 13.5px;
        color: var(--kura-ink);
        border-bottom: 1px solid #EFEBE3;
        vertical-align: middle;
        line-height: 1.5;
    }

    .stk-table tbody tr:last-child td { border-bottom: none; }
    .stk-table tbody tr { transition: background .15s ease; }
    .stk-table tbody tr:hover { background: #FAF8F3; }

    .stk-table__num {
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

    .stk-table__product {
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .stk-table__product-icon {
        width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        border-radius: 8px;
        background: #F3EFE7;
        color: var(--kura-ink-muted);
        flex-shrink: 0;
    }

    .stk-table__product-icon svg { width: 14px; height: 14px; }

    .stk-table__product-name {
        font-weight: 600;
        color: var(--kura-ink);
    }

    .stk-table__qty {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px 5px 10px;
        background: #E7F2EC;
        color: #2F6B4F;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        font-feature-settings: "tnum";
        white-space: nowrap;
    }

    .stk-table__qty svg {
        width: 12px;
        height: 12px;
        flex-shrink: 0;
    }

    .stk-table__date {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        color: var(--kura-ink-muted);
        white-space: nowrap;
    }

    .stk-table__date svg {
        width: 12px;
        height: 12px;
        opacity: .7;
        flex-shrink: 0;
    }

    /* ============ EMPTY ============ */
    .stk-empty {
        padding: 56px 24px;
        text-align: center;
    }

    .stk-empty__art {
        display: inline-block;
        margin-bottom: 18px;
        color: #CFC8B9;
    }

    .stk-empty__art svg { width: 84px; height: 84px; }

    .stk-empty h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 18px;
        color: var(--kura-ink);
        margin: 0 0 8px;
    }

    .stk-empty p {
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
        .stk-header__title { font-size: 21px; }
        .stk-stats { grid-template-columns: 1fr; gap: 12px; }
        .stk-panel__head { padding: 16px; }
        .stk-table thead th,
        .stk-table tbody td { padding: 12px 14px; }
    }

    @media (max-width: 480px) {
        /* Hide No + Tanggal jam di mobile jika perlu, tapi tanggal penting jadi kita hide kolom No saja */
        .stk-table thead th:nth-child(1),
        .stk-table tbody td:nth-child(1) { display: none; }
    }

    @media print {
        .stk-header__cta { display: none !important; }
        .stk-stat { box-shadow: none !important; transform: none !important; }
    }
</style>

{{-- ============ HEADER ============ --}}
<div class="stk-header">
    <div>
        <p class="stk-header__eyebrow">Inventori</p>
        <h2 class="stk-header__title">Riwayat Barang Masuk</h2>
        <p class="stk-header__sub">
            Catatan penambahan stok produk toko bangunan dari waktu ke waktu.
        </p>
    </div>

    @if(Route::has('owner.stok-masuk.create'))
        <a href="{{ route('owner.stok-masuk.create') }}" class="stk-btn stk-btn--accent stk-header__cta">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 5v14"/>
                <path d="M5 12h14"/>
            </svg>
            Tambah Stok
        </a>
    @endif
</div>

{{-- ============ STATS ============ --}}
@if($totalMasuk > 0)
    <div class="stk-stats">

        <div class="stk-stat stk-stat--trx">
            <div class="stk-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                    <path d="M9 8h6"/>
                    <path d="M9 12h6"/>
                </svg>
            </div>
            <div>
                <p class="stk-stat__label">Total Transaksi Masuk</p>
                <p class="stk-stat__value">{{ number_format($totalMasuk, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="stk-stat stk-stat--unit">
            <div class="stk-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 6h18v12H3z"/>
                    <path d="M3 10h18"/>
                    <path d="M8 6v12"/>
                </svg>
            </div>
            <div>
                <p class="stk-stat__label">Total Unit Masuk</p>
                <p class="stk-stat__value">{{ number_format($totalUnit, 0, ',', '.') }}</p>
            </div>
        </div>

    </div>
@endif

{{-- ============ PANEL ============ --}}
<div class="stk-panel">

    <div class="stk-panel__head">
        <div class="stk-panel__title">
            <span class="stk-panel__title-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3v10"/>
                    <path d="M8 9l4 4 4-4"/>
                    <path d="M4 15v4a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-4"/>
                </svg>
            </span>
            <div>
                <h2>Riwayat Penambahan Stok</h2>
                <p>Daftar produk yang stoknya baru ditambahkan.</p>
            </div>
        </div>

        <span class="stk-panel__count">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 6h18v12H3z"/>
                <path d="M3 10h18"/>
            </svg>
            {{ number_format($totalMasuk, 0, ',', '.') }} Catatan
        </span>
    </div>

    <div class="table-responsive">
        <table class="stk-table">
            <thead>
                <tr>
                    <th style="width: 56px;">No</th>
                    <th>Nama Produk</th>
                    <th>Jumlah Stok Masuk</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($stokMasuks as $stok)
                    <tr>
                        <td>
                            <span class="stk-table__num">{{ $loop->iteration }}</span>
                        </td>

                        <td>
                            <span class="stk-table__product">
                                <span class="stk-table__product-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                                        <path d="M3 7v10l9 4 9-4V7"/>
                                        <path d="M12 11v10"/>
                                    </svg>
                                </span>
                                <span class="stk-table__product-name">{{ $stok->nama_produk }}</span>
                            </span>
                        </td>

                        <td>
                            <span class="stk-table__qty">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 19V5"/>
                                    <path d="M5 12l7-7 7 7"/>
                                </svg>
                                +{{ number_format($stok->jumlah, 0, ',', '.') }} Unit
                            </span>
                        </td>

                        <td>
                            <span class="stk-table__date">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 8v4l3 2"/>
                                </svg>
                                {{ $stok->created_at->format('d M Y, H:i') }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            <div class="stk-empty">
                                <div class="stk-empty__art" aria-hidden="true">
                                    <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M8 22l24-11 24 11-24 11L8 22z"/>
                                        <path d="M8 22v22l24 11V33"/>
                                        <path d="M56 22v22L32 55V33"/>
                                        <path d="M32 4v22"/>
                                        <path d="M26 20l6 6 6-6"/>
                                    </svg>
                                </div>
                                <h3>Belum ada riwayat barang masuk</h3>
                                <p>Catatan penambahan stok akan muncul di sini setelah ada barang masuk ke toko.</p>

                                @if(Route::has('owner.stok-masuk.create'))
                                    <a href="{{ route('owner.stok-masuk.create') }}" class="stk-btn stk-btn--accent">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 5v14"/>
                                            <path d="M5 12h14"/>
                                        </svg>
                                        Tambah Stok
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
