@extends('layouts.petugas')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')

@section('content')

<style>
    /* ============ PAGE HEADER ============ */
    .kc-header { margin-bottom: 24px; }

    .kc-header__eyebrow {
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

    .kc-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 20px;
        height: 1px;
        background: var(--kura-accent);
    }

    .kc-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.2;
    }

    .kc-header__sub {
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.5;
        max-width: 560px;
    }

    /* ============ GRID ============ */
    .kc-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 24px;
        align-items: start;
    }

    /* ============ FORM CARD ============ */
    .kc-card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .kc-card__head {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 20px 24px;
        border-bottom: 1px solid var(--kura-border);
    }

    .kc-card__head-icon {
        width: 36px;
        height: 36px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .kc-card__head-icon svg { width: 17px; height: 17px; }

    .kc-card__head-text h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .kc-card__head-text p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .kc-card__body { padding: 24px; }

    /* ============ FIELDS ============ */
    .kc-field { margin-bottom: 0; }

    .kc-label {
        display: inline-block;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: var(--kura-ink);
        margin-bottom: 8px;
    }

    .kc-label__required {
        color: var(--kura-danger);
        margin-left: 2px;
    }

    .kc-input {
        width: 100%;
        padding: 14px 16px;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 10px;
        font-size: 15px;
        font-family: inherit;
        color: var(--kura-ink);
        line-height: 1.5;
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .kc-input::placeholder { color: #A8B0B8; }

    .kc-input:focus {
        border-color: var(--kura-primary);
        box-shadow: 0 0 0 4px rgba(23,54,93,.08);
    }

    .kc-input--error {
        border-color: var(--kura-danger);
        background: #FEFBFA;
    }

    .kc-input--error:focus {
        box-shadow: 0 0 0 4px rgba(180,69,58,.1);
    }

    /* ---- Hint ---- */
    .kc-hint-row {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        margin-top: 10px;
        font-size: 12px;
        color: var(--kura-ink-muted);
        line-height: 1.5;
    }

    .kc-hint-row svg {
        width: 13px;
        height: 13px;
        flex-shrink: 0;
        margin-top: 2px;
        color: var(--kura-accent);
    }

    /* ---- Error ---- */
    .kc-error {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        margin-top: 8px;
        font-size: 12px;
        color: var(--kura-danger);
        line-height: 1.4;
    }

    .kc-error svg {
        width: 13px;
        height: 13px;
        flex-shrink: 0;
        margin-top: 1px;
    }

    /* ============ ACTIONS ============ */
    .kc-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 20px;
        margin-top: 24px;
        border-top: 1px solid var(--kura-border);
    }

    .kc-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 20px;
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

    .kc-btn svg { width: 15px; height: 15px; }

    .kc-btn--primary {
        background: var(--kura-accent);
        color: #fff;
        box-shadow: var(--kura-shadow-sm);
    }

    .kc-btn--primary:hover {
        background: #9E5F28;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: var(--kura-shadow);
    }

    .kc-btn--ghost {
        background: transparent;
        border-color: var(--kura-border);
        color: var(--kura-ink);
    }

    .kc-btn--ghost:hover {
        background: #F2EFE8;
        border-color: #D8D3C9;
        color: var(--kura-ink);
    }

    /* ============ SIDE PANEL ============ */
    .kc-aside {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .kc-aside__card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        padding: 20px;
    }

    .kc-aside__head {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .kc-aside__head-icon {
        width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        border-radius: 8px;
        background: var(--kura-accent-soft);
        color: var(--kura-accent);
        flex-shrink: 0;
    }

    .kc-aside__head-icon svg { width: 15px; height: 15px; }

    .kc-aside__head h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 14px;
        color: var(--kura-ink);
        margin: 0;
        letter-spacing: -.005em;
        line-height: 1.3;
    }

    /* ---- Example chips ---- */
    .kc-examples {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .kc-example {
        display: inline-flex;
        align-items: center;
        padding: 5px 11px;
        background: #F3EFE7;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        color: var(--kura-ink-muted);
        white-space: nowrap;
    }

    /* ---- Tips ---- */
    .kc-tips {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .kc-tips li {
        display: flex;
        gap: 10px;
        font-size: 12.5px;
        line-height: 1.5;
        color: var(--kura-ink-muted);
    }

    .kc-tips li strong {
        color: var(--kura-ink);
        font-weight: 600;
        display: block;
        margin-bottom: 2px;
        font-size: 12.5px;
    }

    .kc-tips__num {
        flex-shrink: 0;
        width: 20px;
        height: 20px;
        display: grid;
        place-items: center;
        border-radius: 6px;
        background: #F3EFE7;
        color: var(--kura-ink-muted);
        font-size: 10.5px;
        font-weight: 700;
        margin-top: 1px;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 1024px) {
        .kc-grid { grid-template-columns: 1fr; }
        .kc-aside {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
    }

    @media (max-width: 640px) {
        .kc-header__title { font-size: 21px; }
        .kc-card__head { padding: 16px; }
        .kc-card__body { padding: 18px; }
        .kc-aside { grid-template-columns: 1fr; }
        .kc-actions { flex-direction: column-reverse; }
        .kc-btn { width: 100%; }
    }

    @media print {
        .kc-actions,
        .kc-aside { display: none !important; }
    }
</style>

{{-- ============ PAGE HEADER ============ --}}
<div class="kc-header">
    <p class="kc-header__eyebrow">Kategori Barang</p>
    <h2 class="kc-header__title">Tambah Kategori</h2>
    <p class="kc-header__sub">
        Tambahkan kategori baru untuk mengelompokkan produk toko.
    </p>
</div>

{{-- ============ GRID ============ --}}
<div class="kc-grid">

    {{-- ===== FORM ===== --}}
    <div class="kc-card">

        <div class="kc-card__head">
            <span class="kc-card__head-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/>
                    <circle cx="7.5" cy="7.5" r="1.3"/>
                </svg>
            </span>
            <div class="kc-card__head-text">
                <h2>Informasi Kategori</h2>
                <p>Isi nama kategori baru di bawah ini.</p>
            </div>
        </div>

        <div class="kc-card__body">

            <form action="{{ route('petugas.kategori.store') }}" method="POST" autocomplete="off">
                @csrf

                {{-- NAMA KATEGORI --}}
                <div class="kc-field">
                    <label for="nama_kategori" class="kc-label">
                        Nama Kategori <span class="kc-label__required">*</span>
                    </label>

                    <input type="text"
                           id="nama_kategori"
                           name="nama_kategori"
                           class="kc-input @error('nama_kategori') kc-input--error @enderror"
                           placeholder="Contoh: Bahan Bangunan"
                           value="{{ old('nama_kategori') }}"
                           autocomplete="off"
                           autofocus
                           required>

                    @error('nama_kategori')
                        <div class="kc-error">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v4"/>
                                <circle cx="12" cy="16" r="0.5" fill="currentColor"/>
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @else
                        <div class="kc-hint-row">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 16v-4"/>
                                <circle cx="12" cy="8" r="0.6" fill="currentColor"/>
                            </svg>
                            <span>Gunakan nama yang jelas dan singkat, mudah dikenali pelanggan.</span>
                        </div>
                    @enderror
                </div>

                {{-- ACTIONS --}}
                <div class="kc-actions">

                    <button type="submit" class="kc-btn kc-btn--primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <path d="M17 21v-8H7v8"/>
                            <path d="M7 3v5h8"/>
                        </svg>
                        Simpan Kategori
                    </button>

                    <a href="{{ route('petugas.kategori.index') }}" class="kc-btn kc-btn--ghost">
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

    {{-- ===== SIDE PANEL ===== --}}
    <aside class="kc-aside">

        <div class="kc-aside__card">
            <div class="kc-aside__head">
                <span class="kc-aside__head-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/>
                        <circle cx="7.5" cy="7.5" r="1.3"/>
                    </svg>
                </span>
                <h3>Contoh Kategori</h3>
            </div>

            <div class="kc-examples">
                <span class="kc-example">Bahan Bangunan</span>
                <span class="kc-example">Alat Tulis</span>
                <span class="kc-example">Cat &amp; Pelapis</span>
                <span class="kc-example">Besi &amp; Logam</span>
                <span class="kc-example">Keramik</span>
                <span class="kc-example">Sanitasi</span>
                <span class="kc-example">Listrik</span>
                <span class="kc-example">Kayu</span>
            </div>
        </div>

        <div class="kc-aside__card">
            <div class="kc-aside__head">
                <span class="kc-aside__head-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 16v-4"/>
                        <circle cx="12" cy="8" r="0.6" fill="currentColor"/>
                    </svg>
                </span>
                <h3>Panduan Pengisian</h3>
            </div>

            <ul class="kc-tips">
                <li>
                    <span class="kc-tips__num">1</span>
                    <div>
                        <strong>Nama yang jelas</strong>
                        Hindari singkatan yang tidak umum. Contoh: “Bahan Bangunan” lebih baik dari “BB”.
                    </div>
                </li>
                <li>
                    <span class="kc-tips__num">2</span>
                    <div>
                        <strong>Gunakan huruf kapital di awal</strong>
                        “Alat Tulis” lebih rapi dari “alat tulis” atau “ALAT TULIS”.
                    </div>
                </li>
                <li>
                    <span class="kc-tips__num">3</span>
                    <div>
                        <strong>Hindari duplikasi</strong>
                        Cek daftar kategori sebelum menambah, agar tidak ada kategori dengan nama serupa.
                    </div>
                </li>
            </ul>
        </div>

    </aside>

</div>

@endsection
