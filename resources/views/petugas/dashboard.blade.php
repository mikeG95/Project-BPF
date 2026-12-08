@extends('layouts.petugas')

@section('title', 'Dashboard Petugas')
@section('page-title', 'Dashboard Operasional')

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

    /* ============ WELCOME ============ */
    .pts-welcome {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 28px;
    }

    .pts-welcome__eyebrow {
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

    .pts-welcome__eyebrow::before {
        content: "";
        display: inline-block;
        width: 20px;
        height: 1px;
        background: var(--kura-accent);
    }

    .pts-welcome__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.2;
    }

    .pts-welcome__sub {
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.5;
    }

    .pts-date {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 999px;
        font-size: 12.5px;
        color: var(--kura-ink-muted);
        font-weight: 500;
        white-space: nowrap;
    }

    .pts-date svg {
        width: 14px;
        height: 14px;
        color: var(--kura-accent);
        flex-shrink: 0;
    }

    /* ============ STATS ============ */
    .pts-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 28px;
    }

    .pts-stat {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        padding: 22px 22px 18px;
        display: flex;
        flex-direction: column;
        transition: transform .2s cubic-bezier(.2,.8,.2,1),
                    box-shadow .2s cubic-bezier(.2,.8,.2,1),
                    border-color .2s ease;
    }

    .pts-stat:hover {
        transform: translateY(-2px);
        box-shadow: var(--kura-shadow);
        border-color: #d8d3c9;
    }

    .pts-stat__head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .pts-stat__label {
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        margin: 0 0 8px;
    }

    .pts-stat__value {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0;
        line-height: 1.15;
        font-feature-settings: "tnum";
        word-break: break-word;
    }

    .pts-stat__icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        flex-shrink: 0;
    }

    .pts-stat__icon svg { width: 20px; height: 20px; }

    .pts-stat--barang .pts-stat__icon { background: #E8EFF7; color: #17365D; }
    .pts-stat--low    .pts-stat__icon { background: #FBF1DE; color: #966C1B; }
    .pts-stat--trx    .pts-stat__icon { background: #E7F2EC; color: #2F6B4F; }

    .pts-stat__footer {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: auto;
        padding-top: 14px;
        border-top: 1px solid var(--kura-border);
        font-size: 12px;
        color: var(--kura-ink-muted);
        line-height: 1.4;
    }

    .pts-stat__footer svg {
        width: 13px;
        height: 13px;
        flex-shrink: 0;
        opacity: .8;
    }

    /* ============ PANEL ============ */
    .pts-panel {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .pts-panel__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 18px 22px;
        border-bottom: 1px solid var(--kura-border);
    }

    .pts-panel__title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
    }

    .pts-panel__title-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .pts-panel__title-icon svg { width: 16px; height: 16px; }

    .pts-panel__title h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .pts-panel__title p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .pts-panel__cta {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 15px;
        background: var(--kura-primary);
        color: #fff;
        border: 1px solid var(--kura-primary);
        border-radius: 9px;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        transition: all .18s ease;
        white-space: nowrap;
    }

    .pts-panel__cta svg { width: 14px; height: 14px; }

    .pts-panel__cta:hover {
        background: var(--kura-primary-dark);
        border-color: var(--kura-primary-dark);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: var(--kura-shadow);
    }

    /* ============ TABLE ============ */
    .pts-table {
        width: 100%;
        border-collapse: collapse;
    }

    .pts-table thead th {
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

    .pts-table thead th.text-center { text-align: center; }

    .pts-table tbody td {
        padding: 15px 22px;
        font-size: 13.5px;
        color: var(--kura-ink);
        border-bottom: 1px solid #EFEBE3;
        vertical-align: middle;
        line-height: 1.5;
    }

    .pts-table tbody tr:last-child td { border-bottom: none; }
    .pts-table tbody tr { transition: background .15s ease; }
    .pts-table tbody tr:hover { background: #FAF8F3; }

    .pts-table__num {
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

    .pts-table__name {
        font-weight: 600;
        color: var(--kura-ink);
    }

    .pts-tag {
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

    .pts-tag--muted {
        background: #F3EFE7;
        color: var(--kura-ink-muted);
    }

    .pts-table__stock {
        font-weight: 600;
        color: var(--kura-ink);
        font-feature-settings: "tnum";
        white-space: nowrap;
    }

    /* ---- Status pill ---- */
    .pts-status {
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

    .pts-status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    .pts-status--out   { background: #FBEDEB; color: #B4453A; }
    .pts-status--low   { background: #FBF1DE; color: #966C1B; }
    .pts-status--ok    { background: #E7F2EC; color: #2F6B4F; }

    /* ---- Inline stock form ---- */
    .pts-stock-form {
        display: flex;
        gap: 6px;
        align-items: stretch;
    }

    .pts-stock-input {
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

    .pts-stock-input::placeholder {
        color: #A8B0B8;
        font-size: 12px;
    }

    .pts-stock-input:focus {
        border-color: var(--kura-primary);
        box-shadow: 0 0 0 3px rgba(23,54,93,.08);
    }

    /* Hide spinner */
    .pts-stock-input::-webkit-inner-spin-button,
    .pts-stock-input::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .pts-stock-input[type="number"] { -moz-appearance: textfield; }

    .pts-stock-btn {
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

    .pts-stock-btn svg { width: 15px; height: 15px; }

    .pts-stock-btn:hover {
        background: #24563F;
        border-color: #24563F;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(47,107,79,.25);
    }

    .pts-stock-btn:active { transform: translateY(0); }

    /* ---- Info footer ---- */
    .pts-panel__note {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 14px 22px;
        border-top: 1px solid var(--kura-border);
        background: #FCFBF8;
        font-size: 12px;
        color: var(--kura-ink-muted);
        line-height: 1.4;
    }

    .pts-panel__note svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
        color: var(--kura-accent);
    }

    /* ============ EMPTY ============ */
    .pts-empty {
        padding: 56px 24px;
        text-align: center;
    }

    .pts-empty__art {
        display: inline-block;
        margin-bottom: 16px;
        color: #CFC8B9;
    }

    .pts-empty__art svg { width: 72px; height: 72px; }

    .pts-empty h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 17px;
        color: var(--kura-ink);
        margin: 0 0 6px;
    }

    .pts-empty p {
        font-size: 13px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.55;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 1024px) {
        .pts-stats { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }

    @media (max-width: 768px) {
        .pts-stats { grid-template-columns: 1fr; gap: 14px; }
        .pts-welcome__title { font-size: 21px; }
        .pts-panel__head { padding: 16px; }
        .pts-table thead th,
        .pts-table tbody td { padding: 12px 16px; }

        /* Hide No, Kategori, Status di mobile */
        .pts-table thead th:nth-child(1),
        .pts-table tbody td:nth-child(1),
        .pts-table thead th:nth-child(3),
        .pts-table tbody td:nth-child(3),
        .pts-table thead th:nth-child(5),
        .pts-table tbody td:nth-child(5) { display: none; }
    }

    @media print {
        .pts-panel__cta,
        .pts-stock-form { display: none !important; }
        .pts-stat { box-shadow: none !important; transform: none !important; }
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

{{-- ============ WELCOME ============ --}}
<div class="pts-welcome">
    <div>
        <p class="pts-welcome__eyebrow">Ringkasan Hari Ini</p>
        <h2 class="pts-welcome__title">Halo, {{ auth()->user()->name ?? 'Petugas' }}.</h2>
        <p class="pts-welcome__sub">Kelola aktivitas operasional toko hari ini.</p>
    </div>

    <div class="pts-date">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="5" width="18" height="16" rx="2.5"/>
            <path d="M3 10h18"/>
            <path d="M8 3v4"/>
            <path d="M16 3v4"/>
        </svg>
        {{ now()->translatedFormat('l, d F Y') }}
    </div>
</div>

{{-- ============ STATS ============ --}}
<div class="pts-stats">

    {{-- BARANG TERSEDIA --}}
    <div class="pts-stat pts-stat--barang">
        <div class="pts-stat__head">
            <div>
                <p class="pts-stat__label">Barang Tersedia</p>
                <p class="pts-stat__value">{{ number_format($barangTersedia, 0, ',', '.') }}</p>
            </div>
            <div class="pts-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                    <path d="M3 7v10l9 4 9-4V7"/>
                    <path d="M12 11v10"/>
                </svg>
            </div>
        </div>
        <div class="pts-stat__footer">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9"/>
                <path d="M8.5 12.5l2.5 2.5 4.5-5"/>
            </svg>
            Total produk terdaftar
        </div>
    </div>

    {{-- STOK MENIPIS --}}
    <div class="pts-stat pts-stat--low">
        <div class="pts-stat__head">
            <div>
                <p class="pts-stat__label">Stok Menipis</p>
                <p class="pts-stat__value">{{ number_format($stokMenipis, 0, ',', '.') }}</p>
            </div>
            <div class="pts-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 4l10 16H2L12 4z"/>
                    <path d="M12 10v4"/>
                    <circle cx="12" cy="17.2" r="0.6" fill="currentColor"/>
                </svg>
            </div>
        </div>
        <div class="pts-stat__footer">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 8v4l3 2"/>
                <circle cx="12" cy="12" r="9"/>
            </svg>
            Perlu segera ditambah
        </div>
    </div>

    {{-- TRANSAKSI HARI INI --}}
    <div class="pts-stat pts-stat--trx">
        <div class="pts-stat__head">
            <div>
                <p class="pts-stat__label">Transaksi Hari Ini</p>
                <p class="pts-stat__value">{{ number_format($transaksiHariIni, 0, ',', '.') }}</p>
            </div>
            <div class="pts-stat__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                    <path d="M9 8h6"/>
                    <path d="M9 12h6"/>
                    <path d="M9 16h4"/>
                </svg>
            </div>
        </div>
        <div class="pts-stat__footer">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 18l5-6 4 3 7-9"/>
                <path d="M15 6h5v5"/>
            </svg>
            Pesanan masuk hari ini
        </div>
    </div>

</div>

{{-- ============ DAFTAR STOK BARANG ============ --}}
<div class="pts-panel" id="daftar-stok">

    <div class="pts-panel__head">
        <div class="pts-panel__title">
            <span class="pts-panel__title-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                    <path d="M3 7v10l9 4 9-4V7"/>
                    <path d="M12 11v10"/>
                </svg>
            </span>
            <div>
                <h2>Daftar Stok Barang</h2>
                <p>Kelola dan tambahkan stok barang toko.</p>
            </div>
        </div>

        <a href="{{ route('petugas.pesanan.index') }}" class="pts-panel__cta">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/>
                <path d="M9 8h6"/>
                <path d="M9 12h6"/>
            </svg>
            Kelola Pesanan
        </a>
    </div>

    <div class="table-responsive">
        <table class="pts-table">
            <thead>
                <tr>
                    <th style="width: 56px;">No</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th class="text-center">Status</th>
                    <th style="min-width: 180px;">Tambah Stok</th>
                </tr>
            </thead>

            <tbody>
                @forelse($produks as $produk)
                    <tr>
                        <td>
                            <span class="pts-table__num">{{ $loop->iteration }}</span>
                        </td>

                        <td>
                            <span class="pts-table__name">{{ $produk->nama_produk }}</span>
                        </td>

                        <td>
                            @if($produk->kategori?->nama_kategori)
                                <span class="pts-tag">{{ $produk->kategori->nama_kategori }}</span>
                            @else
                                <span class="pts-tag pts-tag--muted">Belum ada kategori</span>
                            @endif
                        </td>

                        <td>
                            <span class="pts-table__stock">{{ $produk->stok }}</span>
                        </td>

                        <td class="text-center">
                            @if($produk->stok == 0)
                                <span class="pts-status pts-status--out">Habis</span>
                            @elseif($produk->stok <= 10)
                                <span class="pts-status pts-status--low">Menipis</span>
                            @else
                                <span class="pts-status pts-status--ok">Tersedia</span>
                            @endif
                        </td>

                        <td>
                            @if($produk->stok > 0 || $produk->stok == 0)
                                <form action="{{ route('petugas.stok.tambah', $produk->getKey()) }}"
                                      method="POST"
                                      class="pts-stock-form">
                                    @csrf

                                    <input type="number"
                                           name="jumlah"
                                           class="pts-stock-input"
                                           placeholder="Jumlah"
                                           min="1"
                                           required>

                                    <button type="submit"
                                            class="pts-stock-btn"
                                            title="Tambah Stok"
                                            aria-label="Tambah Stok">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 5v14"/>
                                            <path d="M5 12h14"/>
                                        </svg>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="pts-empty">
                                <div class="pts-empty__art" aria-hidden="true">
                                    <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M8 22l24-11 24 11-24 11L8 22z"/>
                                        <path d="M8 22v22l24 11V33"/>
                                        <path d="M56 22v22L32 55V33"/>
                                        <path d="M20 28v8"/>
                                    </svg>
                                </div>
                                <h3>Belum ada data barang</h3>
                                <p>Data barang akan muncul di sini setelah ditambahkan oleh admin atau petugas.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pts-panel__note">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 16v-4"/>
            <circle cx="12" cy="8" r="0.6" fill="currentColor"/>
        </svg>
        Gunakan kolom Tambah Stok untuk memperbarui persediaan barang.
    </div>

</div>

@endsection
