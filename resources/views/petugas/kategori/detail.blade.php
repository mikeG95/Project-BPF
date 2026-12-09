@extends('layouts.petugas')

@section('title', 'Detail Kategori - ' . $kategori->nama_kategori)
@section('page-title', 'Detail Kategori')

@section('content')

@php
    $totalProduk = $produks->count();
    $totalStok   = $produks->sum('stok');
    $stokMenipis = $produks->filter(fn ($p) => $p->stok <= 10)->count();
@endphp

<style>
    /* ============ PAGE HEADER ============ */
    .kd-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .kd-header__eyebrow {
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

    .kd-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 20px;
        height: 1px;
        background: var(--kura-accent);
    }

    .kd-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.2;
        word-break: break-word;
    }

    .kd-header__sub {
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.5;
        max-width: 560px;
    }

    .kd-header__back {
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

    .kd-header__back svg { width: 14px; height: 14px; }

    .kd-header__back:hover {
        background: #F2EFE8;
        border-color: #D8D3C9;
        color: var(--kura-ink);
    }

    /* ============ HERO BANNER ============ */
    .kd-hero {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        padding: 22px 24px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
        position: relative;
        overflow: hidden;
    }

    .kd-hero::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--kura-primary) 0%, var(--kura-accent) 100%);
    }

    .kd-hero__icon {
        width: 56px;
        height: 56px;
        display: grid;
        place-items: center;
        border-radius: 14px;
        background: linear-gradient(135deg, #E8EFF7 0%, #D4E0F0 100%);
        color: #17365D;
        flex-shrink: 0;
    }

    .kd-hero__icon svg { width: 26px; height: 26px; }

    .kd-hero__info {
        flex: 1;
        min-width: 200px;
    }

    .kd-hero__label {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 4px;
    }

    .kd-hero__name {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 22px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.2;
        word-break: break-word;
    }

    .kd-hero__status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 11px;
        background: #E7F2EC;
        color: #2F6B4F;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .kd-hero__status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    .kd-hero__status--empty {
        background: #EDE9E1;
        color: var(--kura-ink-muted);
    }

    /* ---- Stats mini ---- */
    .kd-hero__stats {
        display: flex;
        gap: 20px;
        padding-left: 24px;
        border-left: 1px solid var(--kura-border);
        flex-wrap: wrap;
    }

    .kd-hero__stat {
        display: flex;
        flex-direction: column;
        gap: 3px;
        min-width: 70px;
    }

    .kd-hero__stat-label {
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
    }

    .kd-hero__stat-value {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 20px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        line-height: 1;
        font-feature-settings: "tnum";
    }

    .kd-hero__stat-value--warn { color: #B4453A; }

    /* ============ PANEL ============ */
    .kd-panel {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .kd-panel__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 18px 22px;
        border-bottom: 1px solid var(--kura-border);
    }

    .kd-panel__title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
    }

    .kd-panel__title-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .kd-panel__title-icon svg { width: 16px; height: 16px; }

    .kd-panel__title h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .kd-panel__title p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .kd-panel__count {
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

    .kd-panel__count svg { width: 13px; height: 13px; opacity: .7; }

    /* ============ TABLE ============ */
    .kd-table {
        width: 100%;
        border-collapse: collapse;
    }

    .kd-table thead th {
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

    .kd-table thead th.text-center { text-align: center; }
    .kd-table thead th.text-right  { text-align: right; }

    .kd-table tbody td {
        padding: 14px 18px;
        font-size: 13.5px;
        color: var(--kura-ink);
        border-bottom: 1px solid #EFEBE3;
        vertical-align: middle;
        line-height: 1.5;
    }

    .kd-table tbody tr:last-child td { border-bottom: none; }
    .kd-table tbody tr { transition: background .15s ease; }
    .kd-table tbody tr:hover { background: #FAF8F3; }

    .kd-table__num {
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

    .kd-table__name {
        font-weight: 600;
        color: var(--kura-ink);
        line-height: 1.35;
    }

    .kd-table__price,
    .kd-table__stock {
        font-weight: 600;
        color: var(--kura-ink);
        font-feature-settings: "tnum";
        white-space: nowrap;
    }

    /* ---- Status pills ---- */
    .kd-status {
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

    .kd-status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    .kd-status--out { background: #FBEDEB; color: #B4453A; }
    .kd-status--low { background: #FBF1DE; color: #966C1B; }
    .kd-status--ok  { background: #E7F2EC; color: #2F6B4F; }

    /* ============ EMPTY ============ */
    .kd-empty {
        padding: 56px 24px;
        text-align: center;
    }

    .kd-empty__art {
        display: inline-block;
        margin-bottom: 18px;
        color: #CFC8B9;
    }

    .kd-empty__art svg { width: 84px; height: 84px; }

    .kd-empty h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 18px;
        color: var(--kura-ink);
        margin: 0 0 8px;
    }

    .kd-empty p {
        font-size: 13px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.55;
        max-width: 380px;
        margin-left: auto;
        margin-right: auto;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 768px) {
        .kd-header { flex-direction: column; align-items: flex-start; }
        .kd-header__title { font-size: 21px; }
        .kd-hero { padding: 18px 20px; }
        .kd-hero__stats {
            padding-left: 0;
            border-left: none;
            padding-top: 16px;
            border-top: 1px solid var(--kura-border);
            width: 100%;
        }
        .kd-panel__head { padding: 16px; }
        .kd-table thead th,
        .kd-table tbody td { padding: 12px 14px; }

        /* Hide No */
        .kd-table thead th:nth-child(1),
        .kd-table tbody td:nth-child(1) { display: none; }
    }

    @media print {
        .kd-header__back { display: none !important; }
        .kd-hero { box-shadow: none !important; }
    }
</style>

{{-- ============ PAGE HEADER ============ --}}
<div class="kd-header">
    <div>
        <p class="kd-header__eyebrow">Kategori Barang</p>
        <h2 class="kd-header__title">Detail Kategori</h2>
        <p class="kd-header__sub">
            Daftar barang dalam kategori {{ $kategori->nama_kategori }}.
        </p>
    </div>

    <a href="{{ route('petugas.kategori.index') }}" class="kd-header__back">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M19 12H5"/>
            <path d="M12 19l-7-7 7-7"/>
        </svg>
        Kembali
    </a>
</div>

{{-- ============ HERO KATEGORI ============ --}}
<div class="kd-hero">

    <div class="kd-hero__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/>
            <circle cx="7.5" cy="7.5" r="1.3"/>
        </svg>
    </div>

    <div class="kd-hero__info">
        <p class="kd-hero__label">Kategori</p>
        <h3 class="kd-hero__name">{{ $kategori->nama_kategori }}</h3>

        @if($totalProduk > 0)
            <span class="kd-hero__status">Aktif</span>
        @else
            <span class="kd-hero__status kd-hero__status--empty">Belum Ada Produk</span>
        @endif
    </div>

    <div class="kd-hero__stats">
        <div class="kd-hero__stat">
            <span class="kd-hero__stat-label">Jumlah Barang</span>
            <span class="kd-hero__stat-value">{{ number_format($totalProduk, 0, ',', '.') }}</span>
        </div>
        <div class="kd-hero__stat">
            <span class="kd-hero__stat-label">Total Stok</span>
            <span class="kd-hero__stat-value">{{ number_format($totalStok, 0, ',', '.') }}</span>
        </div>
        <div class="kd-hero__stat">
            <span class="kd-hero__stat-label">Stok Menipis</span>
            <span class="kd-hero__stat-value {{ $stokMenipis > 0 ? 'kd-hero__stat-value--warn' : '' }}">
                {{ number_format($stokMenipis, 0, ',', '.') }}
            </span>
        </div>
    </div>

</div>

{{-- ============ PANEL ============ --}}
<div class="kd-panel">

    <div class="kd-panel__head">
        <div class="kd-panel__title">
            <span class="kd-panel__title-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                    <path d="M3 7v10l9 4 9-4V7"/>
                    <path d="M12 11v10"/>
                </svg>
            </span>
            <div>
                <h2>Daftar Barang</h2>
                <p>Seluruh produk yang termasuk dalam kategori ini.</p>
            </div>
        </div>

        <span class="kd-panel__count">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            </svg>
            {{ number_format($totalProduk, 0, ',', '.') }} Barang
        </span>
    </div>

    <div class="table-responsive">
        <table class="kd-table">
            <thead>
                <tr>
                    <th style="width: 56px;">No</th>
                    <th>Nama Barang</th>
                    <th class="text-right">Harga</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($produks as $produk)
                    <tr>
                        <td>
                            <span class="kd-table__num">{{ $loop->iteration }}</span>
                        </td>

                        <td>
                            <span class="kd-table__name">{{ $produk->nama_produk }}</span>
                        </td>

                        <td class="text-right">
                            <span class="kd-table__price">
                                Rp{{ number_format($produk->harga, 0, ',', '.') }}
                            </span>
                        </td>

                        <td class="text-center">
                            <span class="kd-table__stock">
                                {{ number_format($produk->stok, 0, ',', '.') }}
                            </span>
                        </td>

                        <td class="text-center">
                            @if($produk->stok <= 0)
                                <span class="kd-status kd-status--out">Habis</span>
                            @elseif($produk->stok <= 10)
                                <span class="kd-status kd-status--low">Menipis</span>
                            @else
                                <span class="kd-status kd-status--ok">Tersedia</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="kd-empty">
                                <div class="kd-empty__art" aria-hidden="true">
                                    <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M8 22l24-11 24 11-24 11L8 22z"/>
                                        <path d="M8 22v22l24 11V33"/>
                                        <path d="M56 22v22L32 55V33"/>
                                        <path d="M20 28v8"/>
                                    </svg>
                                </div>
                                <h3>Belum ada barang dalam kategori ini</h3>
                                <p>Tambahkan produk dengan kategori "{{ $kategori->nama_kategori }}" melalui menu Data Barang.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
