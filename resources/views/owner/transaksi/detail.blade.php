@extends('layouts.owner')

@section('title', 'Detail Transaksi #' . $pesanan->id)
@section('page-title', 'Detail Transaksi')

@section('content')

@php
    $statusMap = [
        'Menunggu' => ['class' => 'pending', 'label' => 'Menunggu'],
        'Diproses' => ['class' => 'process', 'label' => 'Diproses'],
        'Selesai'  => ['class' => 'done',    'label' => 'Selesai'],
    ];
    $currentStatus = $statusMap[$pesanan->status] ?? ['class' => 'neutral', 'label' => $pesanan->status];

    $totalQty     = $pesanan->detailPesanan->sum('jumlah');
    $totalItem    = $pesanan->detailPesanan->count();
@endphp

<style>
    /* ============ PAGE HEADER ============ */
    .dt-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .dt-header__eyebrow {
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

    .dt-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 20px;
        height: 1px;
        background: var(--kura-accent);
    }

    .dt-header__title-row {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin: 0 0 6px;
    }

    .dt-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0;
        line-height: 1.2;
    }

    .dt-header__code {
        display: inline-flex;
        align-items: center;
        padding: 5px 11px;
        background: #F3EFE7;
        border-radius: 7px;
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-size: 13px;
        font-weight: 600;
        color: var(--kura-ink);
        letter-spacing: .02em;
    }

    .dt-header__sub {
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.5;
    }

    .dt-header__back {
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
    }

    .dt-header__back svg { width: 14px; height: 14px; }

    .dt-header__back:hover {
        background: #F2EFE8;
        border-color: #D8D3C9;
        color: var(--kura-ink);
    }

    /* ============ STATUS PILLS ============ */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 13px 6px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .01em;
        white-space: nowrap;
    }

    .status-pill::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    .status-pill--pending { background: #FBF1DE; color: #966C1B; }
    .status-pill--process { background: #E6EEF8; color: #2F5B91; }
    .status-pill--done    { background: #E7F2EC; color: #2F6B4F; }
    .status-pill--neutral { background: #EDE9E1; color: #5D6C7B; }

    /* ============ GRID ============ */
    .dt-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 360px;
        gap: 24px;
        align-items: start;
    }

    .dt-main,
    .dt-aside {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    /* ============ CARD BASE ============ */
    .dt-card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .dt-card__head {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 22px;
        border-bottom: 1px solid var(--kura-border);
    }

    .dt-card__head-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .dt-card__head-icon svg { width: 16px; height: 16px; }

    .dt-card__head-text h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 15px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .dt-card__head-text p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .dt-card__body {
        padding: 22px;
    }

    /* ============ BUYER INFO ============ */
    .dt-buyer {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .dt-buyer__row {
        display: flex;
        gap: 14px;
        align-items: flex-start;
    }

    .dt-buyer__row-icon {
        flex-shrink: 0;
        width: 36px;
        height: 36px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: #F3EFE7;
        color: var(--kura-ink-muted);
    }

    .dt-buyer__row-icon svg { width: 16px; height: 16px; }

    .dt-buyer__row-content {
        flex: 1;
        min-width: 0;
    }

    .dt-buyer__row-label {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 4px;
    }

    .dt-buyer__row-value {
        font-size: 14px;
        font-weight: 500;
        color: var(--kura-ink);
        margin: 0;
        line-height: 1.5;
        word-break: break-word;
    }

    /* ============ ITEMS TABLE ============ */
    .dt-items {
        width: 100%;
        border-collapse: collapse;
    }

    .dt-items thead th {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        padding: 12px 22px;
        text-align: left;
        background: #FAF8F3;
        border-bottom: 1px solid var(--kura-border);
        white-space: nowrap;
    }

    .dt-items thead th.text-right { text-align: right; }
    .dt-items thead th.text-center { text-align: center; }

    .dt-items tbody td {
        padding: 14px 22px;
        font-size: 13.5px;
        color: var(--kura-ink);
        border-bottom: 1px solid #EFEBE3;
        vertical-align: middle;
        line-height: 1.5;
    }

    .dt-items tbody tr:last-child td { border-bottom: none; }
    .dt-items tbody tr:hover { background: #FAF8F3; transition: background .15s ease; }

    .dt-items__product {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .dt-items__product-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 8px;
        background: #E8EFF7;
        color: #17365D;
        flex-shrink: 0;
    }

    .dt-items__product-icon svg { width: 16px; height: 16px; }

    .dt-items__product-name {
        font-weight: 600;
        color: var(--kura-ink);
        line-height: 1.35;
    }

    .dt-items__price,
    .dt-items__subtotal {
        font-feature-settings: "tnum";
        white-space: nowrap;
    }

    .dt-items__price { color: var(--kura-ink-muted); font-size: 13px; }

    .dt-items__subtotal {
        font-weight: 600;
        color: var(--kura-ink);
        text-align: right;
    }

    .dt-items__qty {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 26px;
        padding: 0 8px;
        background: #F3EFE7;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        color: var(--kura-ink);
        font-feature-settings: "tnum";
    }

    /* ============ SUMMARY ============ */
    .dt-summary {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .dt-summary__row {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 16px;
        font-size: 13.5px;
    }

    .dt-summary__row dt {
        color: var(--kura-ink-muted);
        font-weight: 500;
        margin: 0;
    }

    .dt-summary__row dd {
        margin: 0;
        color: var(--kura-ink);
        font-weight: 600;
        font-feature-settings: "tnum";
        text-align: right;
    }

    .dt-summary__divider {
        height: 1px;
        background: var(--kura-border);
        margin: 6px 0;
    }

    .dt-summary__total {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 16px;
        padding-top: 8px;
    }

    .dt-summary__total dt {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0;
    }

    .dt-summary__total dd {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 700;
        font-size: 20px;
        letter-spacing: -.01em;
        color: var(--kura-accent);
        margin: 0;
        font-feature-settings: "tnum";
        text-align: right;
    }

    /* ============ STATUS FORM ============ */
    .dt-status-form {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .dt-status-quick {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
    }

    .dt-quick-btn {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 12px 8px;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 10px;
        font-family: inherit;
        font-size: 11.5px;
        font-weight: 600;
        color: var(--kura-ink-muted);
        cursor: pointer;
        transition: all .18s ease;
        line-height: 1.2;
    }

    .dt-quick-btn svg {
        width: 16px;
        height: 16px;
        transition: color .18s ease;
    }

    .dt-quick-btn:hover {
        border-color: #C9C2B4;
        color: var(--kura-ink);
    }

    .dt-quick-btn.is-active {
        border-color: var(--kura-accent);
        background: var(--kura-accent-soft);
        color: #7E4E1B;
    }

    .dt-quick-btn.is-active svg { color: var(--kura-accent); }

    .dt-field-label {
        display: block;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin-bottom: 8px;
    }

    .dt-select {
        width: 100%;
        padding: 11px 40px 11px 14px;
        background-color: var(--kura-surface);
        background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%235D6C7B' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'/></svg>");
        background-repeat: no-repeat;
        background-position: right 14px center;
        border: 1px solid var(--kura-border);
        border-radius: 10px;
        font-family: inherit;
        font-size: 13.5px;
        color: var(--kura-ink);
        cursor: pointer;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .dt-select:focus {
        border-color: var(--kura-primary);
        box-shadow: 0 0 0 4px rgba(23,54,93,.08);
    }

    .dt-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
        padding-top: 14px;
        margin-top: 4px;
        border-top: 1px solid var(--kura-border);
    }

    .dt-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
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

    .dt-btn svg { width: 15px; height: 15px; }

    .dt-btn--primary {
        background: var(--kura-accent);
        color: #fff;
        box-shadow: var(--kura-shadow-sm);
    }

    .dt-btn--primary:hover {
        background: #9E5F28;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: var(--kura-shadow);
    }

    .dt-btn--ghost {
        background: transparent;
        border-color: var(--kura-border);
        color: var(--kura-ink);
    }

    .dt-btn--ghost:hover {
        background: #F2EFE8;
        border-color: #D8D3C9;
        color: var(--kura-ink);
    }

    .dt-btn--block { width: 100%; }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 1024px) {
        .dt-grid { grid-template-columns: 1fr; }
        .dt-aside { order: 2; }
    }

    @media (max-width: 640px) {
        .dt-header { flex-direction: column; align-items: flex-start; }
        .dt-header__title { font-size: 21px; }
        .dt-card__head { padding: 16px; }
        .dt-card__body { padding: 16px; }

        .dt-items thead th,
        .dt-items tbody td { padding: 12px 16px; }

        /* Sembunyikan kolom harga satuan di mobile, gabungkan info */
        .dt-items thead th:nth-child(2),
        .dt-items tbody td:nth-child(2) { display: none; }
    }

    @media print {
        .dt-header__back,
        .dt-status-form,
        .dt-actions { display: none !important; }

        .dt-grid { grid-template-columns: 1fr; gap: 12px; }

        .dt-card {
            box-shadow: none !important;
            border-color: #ddd !important;
            break-inside: avoid;
        }
    }
</style>

{{-- ============ PAGE HEADER ============ --}}
<div class="dt-header">
    <div>
        <p class="dt-header__eyebrow">Transaksi</p>
        <div class="dt-header__title-row">
            <h2 class="dt-header__title">Detail Pesanan</h2>
            <span class="dt-header__code">#{{ $pesanan->id }}</span>
            <span class="status-pill status-pill--{{ $currentStatus['class'] }}">
                {{ $currentStatus['label'] }}
            </span>
        </div>
        <p class="dt-header__sub">
            Informasi lengkap pesanan dari {{ $pesanan->nama_pembeli }}.
        </p>
    </div>

    <a href="{{ route('owner.transaksi.index') }}" class="dt-header__back">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M19 12H5"/>
            <path d="M12 19l-7-7 7-7"/>
        </svg>
        Kembali
    </a>
</div>

{{-- ============ GRID ============ --}}
<div class="dt-grid">

    {{-- ===== MAIN CONTENT ===== --}}
    <div class="dt-main">

        {{-- INFO PEMBELI --}}
        <div class="dt-card">
            <div class="dt-card__head">
                <span class="dt-card__head-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 20c0-4 4-7 8-7s8 3 8 7"/>
                    </svg>
                </span>
                <div class="dt-card__head-text">
                    <h2>Informasi Pembeli</h2>
                    <p>Kontak dan alamat pengiriman.</p>
                </div>
            </div>

            <div class="dt-card__body">
                <div class="dt-buyer">

                    <div class="dt-buyer__row">
                        <span class="dt-buyer__row-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M4 20c0-4 4-7 8-7s8 3 8 7"/>
                            </svg>
                        </span>
                        <div class="dt-buyer__row-content">
                            <p class="dt-buyer__row-label">Nama Pembeli</p>
                            <p class="dt-buyer__row-value">{{ $pesanan->nama_pembeli }}</p>
                        </div>
                    </div>

                    <div class="dt-buyer__row">
                        <span class="dt-buyer__row-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2z"/>
                            </svg>
                        </span>
                        <div class="dt-buyer__row-content">
                            <p class="dt-buyer__row-label">No HP</p>
                            <p class="dt-buyer__row-value">{{ $pesanan->no_hp }}</p>
                        </div>
                    </div>

                    <div class="dt-buyer__row">
                        <span class="dt-buyer__row-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                        </span>
                        <div class="dt-buyer__row-content">
                            <p class="dt-buyer__row-label">Alamat Pengiriman</p>
                            <p class="dt-buyer__row-value">{{ $pesanan->alamat }}</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- DAFTAR PRODUK --}}
        <div class="dt-card">
            <div class="dt-card__head">
                <span class="dt-card__head-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                        <path d="M3 7v10l9 4 9-4V7"/>
                        <path d="M12 11v10"/>
                    </svg>
                </span>
                <div class="dt-card__head-text">
                    <h2>Daftar Produk</h2>
                    <p>{{ $totalItem }} item · {{ $totalQty }} unit</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="dt-items">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="text-right">Harga</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-right">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($pesanan->detailPesanan as $detail)
                            <tr>
                                <td>
                                    <div class="dt-items__product">
                                        <span class="dt-items__product-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                                                <path d="M3 7v10l9 4 9-4V7"/>
                                                <path d="M12 11v10"/>
                                            </svg>
                                        </span>
                                        <span class="dt-items__product-name">{{ $detail->nama_produk }}</span>
                                    </div>
                                </td>
                                <td class="text-right">
                                    <span class="dt-items__price">Rp{{ number_format($detail->harga, 0, ',', '.') }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="dt-items__qty">{{ $detail->jumlah }}</span>
                                </td>
                                <td class="text-right">
                                    <span class="dt-items__subtotal">Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- ===== ASIDE ===== --}}
    <aside class="dt-aside">

        {{-- RINGKASAN --}}
        <div class="dt-card">
            <div class="dt-card__head">
                <span class="dt-card__head-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                        <path d="M9 8h6"/>
                        <path d="M9 12h6"/>
                    </svg>
                </span>
                <div class="dt-card__head-text">
                    <h2>Ringkasan</h2>
                    <p>Total pembayaran pesanan.</p>
                </div>
            </div>

            <div class="dt-card__body">
                <dl class="dt-summary">
                    <div class="dt-summary__row">
                        <dt>Jumlah Item</dt>
                        <dd>{{ $totalItem }}</dd>
                    </div>
                    <div class="dt-summary__row">
                        <dt>Total Kuantitas</dt>
                        <dd>{{ $totalQty }} unit</dd>
                    </div>

                    <div class="dt-summary__divider"></div>

                    <div class="dt-summary__total">
                        <dt>Total Bayar</dt>
                        <dd>Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- UBAH STATUS --}}
        <div class="dt-card">
            <div class="dt-card__head">
                <span class="dt-card__head-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12a9 9 0 1 1-3-6.7"/>
                        <path d="M21 4v5h-5"/>
                    </svg>
                </span>
                <div class="dt-card__head-text">
                    <h2>Ubah Status</h2>
                    <p>Perbarui progres pesanan.</p>
                </div>
            </div>

            <div class="dt-card__body">

                <form action="{{ route('owner.transaksi.status', $pesanan->id) }}"
                      method="POST"
                      class="dt-status-form">
                    @csrf
                    @method('PUT')

                    <div class="dt-status-quick" role="group" aria-label="Pilih status cepat">
                        <button type="button"
                                class="dt-quick-btn {{ $pesanan->status == 'Menunggu' ? 'is-active' : '' }}"
                                data-quick-status="Menunggu">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v4l3 2"/>
                            </svg>
                            Menunggu
                        </button>

                        <button type="button"
                                class="dt-quick-btn {{ $pesanan->status == 'Diproses' ? 'is-active' : '' }}"
                                data-quick-status="Diproses">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3v10"/>
                                <path d="M8 9l4 4 4-4"/>
                                <path d="M4 15v4a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-4"/>
                            </svg>
                            Diproses
                        </button>

                        <button type="button"
                                class="dt-quick-btn {{ $pesanan->status == 'Selesai' ? 'is-active' : '' }}"
                                data-quick-status="Selesai">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M8.5 12.5l2.5 2.5 4.5-5"/>
                            </svg>
                            Selesai
                        </button>
                    </div>

                    <div>
                        <label for="status" class="dt-field-label">Status Pesanan</label>
                        <select id="status" name="status" class="dt-select">
                            @foreach(['Menunggu', 'Diproses', 'Selesai'] as $status)
                                <option value="{{ $status }}"
                                    {{ $pesanan->status == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="dt-actions">
                        <button type="submit" class="dt-btn dt-btn--primary dt-btn--block">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                                <path d="M17 21v-8H7v8"/>
                                <path d="M7 3v5h8"/>
                            </svg>
                            Simpan Status
                        </button>

                        <a href="{{ route('owner.transaksi.index') }}" class="dt-btn dt-btn--ghost dt-btn--block">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M19 12H5"/>
                                <path d="M12 19l-7-7 7-7"/>
                            </svg>
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </aside>

</div>

<script>
    (function () {
        var select = document.getElementById('status');
        var btns   = document.querySelectorAll('[data-quick-status]');

        if (!select || !btns.length) return;

        function syncActive() {
            btns.forEach(function (btn) {
                btn.classList.toggle('is-active', btn.dataset.quickStatus === select.value);
            });
        }

        btns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                select.value = btn.dataset.quickStatus;
                syncActive();
            });
        });

        select.addEventListener('change', syncActive);
    })();
</script>

@endsection
