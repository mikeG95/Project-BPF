@extends('layouts.petugas')

@section('title', 'Edit Barang')
@section('page-title', 'Edit Barang')

@section('content')

<style>
    /* ============ PAGE HEADER ============ */
    .pb-header {
        margin-bottom: 24px;
    }

    .pb-header__eyebrow {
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

    .pb-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 20px;
        height: 1px;
        background: var(--kura-accent);
    }

    .pb-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.2;
    }

    .pb-header__sub {
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.5;
        max-width: 560px;
    }

    .pb-header__name {
        display: inline-block;
        margin-top: 10px;
        padding: 5px 12px;
        background: #F3EFE7;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        color: var(--kura-ink-muted);
        font-feature-settings: "tnum";
    }

    /* ============ GRID ============ */
    .pb-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 24px;
        align-items: start;
    }

    /* ============ FORM CARD ============ */
    .pb-card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .pb-card__head {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 20px 24px;
        border-bottom: 1px solid var(--kura-border);
    }

    .pb-card__head-icon {
        width: 36px;
        height: 36px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .pb-card__head-icon svg { width: 17px; height: 17px; }

    .pb-card__head-text h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .pb-card__head-text p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .pb-card__body {
        padding: 24px;
    }

    /* ============ FIELDS ============ */
    .pb-field { margin-bottom: 20px; }
    .pb-field:last-of-type { margin-bottom: 0; }

    .pb-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: var(--kura-ink);
        margin-bottom: 8px;
    }

    .pb-label__required {
        color: var(--kura-danger);
        margin-left: 2px;
    }

    .pb-label__badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 8px;
        background: #F3EFE7;
        border-radius: 999px;
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: .08em;
        color: var(--kura-ink-muted);
        text-transform: uppercase;
    }

    .pb-label__badge svg {
        width: 10px;
        height: 10px;
    }

    .pb-input,
    .pb-select,
    .pb-textarea {
        width: 100%;
        padding: 12px 14px;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 10px;
        font-size: 14px;
        font-family: inherit;
        color: var(--kura-ink);
        line-height: 1.5;
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .pb-input::placeholder,
    .pb-textarea::placeholder { color: #A8B0B8; }

    .pb-input:focus,
    .pb-select:focus,
    .pb-textarea:focus {
        border-color: var(--kura-primary);
        box-shadow: 0 0 0 4px rgba(23,54,93,.08);
    }

    .pb-input--error,
    .pb-select--error,
    .pb-textarea--error {
        border-color: var(--kura-danger);
        background: #FEFBFA;
    }

    .pb-input--error:focus,
    .pb-select--error:focus,
    .pb-textarea--error:focus {
        box-shadow: 0 0 0 4px rgba(180,69,58,.1);
    }

    /* ---- Disabled ---- */
    .pb-input--disabled {
        background: #F3EFE7;
        color: var(--kura-ink-muted);
        cursor: not-allowed;
        border-color: #DDD6CA;
        font-feature-settings: "tnum";
    }

    .pb-input--disabled:focus {
        border-color: #DDD6CA;
        box-shadow: none;
    }

    /* Hide number spinners */
    .pb-input[type="number"]::-webkit-inner-spin-button,
    .pb-input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .pb-input[type="number"] { -moz-appearance: textfield; }

    /* ---- Currency ---- */
    .pb-currency {
        position: relative;
        display: flex;
        align-items: stretch;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 10px;
        transition: border-color .18s ease, box-shadow .18s ease;
        overflow: hidden;
    }

    .pb-currency:focus-within {
        border-color: var(--kura-primary);
        box-shadow: 0 0 0 4px rgba(23,54,93,.08);
    }

    .pb-currency__prefix {
        display: flex;
        align-items: center;
        padding: 0 12px 0 14px;
        font-size: 13px;
        font-weight: 600;
        color: var(--kura-ink-muted);
        background: #FAF8F3;
        border-right: 1px solid var(--kura-border);
    }

    .pb-currency .pb-input {
        border: none;
        border-radius: 0;
        padding: 12px 14px;
        flex: 1;
        min-width: 0;
    }

    .pb-currency .pb-input:focus { box-shadow: none; }

    .pb-currency--error {
        border-color: var(--kura-danger);
        background: #FEFBFA;
    }

    .pb-currency--error:focus-within {
        box-shadow: 0 0 0 4px rgba(180,69,58,.1);
    }

    /* ---- Select ---- */
    .pb-select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        padding-right: 42px;
        background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%235D6C7B' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'/></svg>");
        background-repeat: no-repeat;
        background-position: right 14px center;
        cursor: pointer;
    }

    /* ---- Textarea ---- */
    .pb-textarea {
        resize: vertical;
        min-height: 100px;
        line-height: 1.6;
    }

    /* ---- Hint & Counter ---- */
    .pb-hint-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 6px;
    }

    .pb-hint {
        font-size: 11.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .pb-counter {
        font-size: 11px;
        color: var(--kura-ink-muted);
        font-feature-settings: "tnum";
        white-space: nowrap;
    }

    /* ---- Error ---- */
    .pb-error {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        margin-top: 7px;
        font-size: 12px;
        color: var(--kura-danger);
        line-height: 1.4;
    }

    .pb-error svg {
        width: 13px;
        height: 13px;
        flex-shrink: 0;
        margin-top: 1px;
    }

    /* ---- Notice ---- */
    .pb-notice {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 10px;
        margin-top: 10px;
        font-size: 12.5px;
        line-height: 1.5;
    }

    .pb-notice svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .pb-notice--info {
        background: #E8EFF7;
        border: 1px solid rgba(23,54,93,.18);
        color: #17365D;
    }

    /* ============ ACTIONS ============ */
    .pb-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 20px;
        margin-top: 22px;
        border-top: 1px solid var(--kura-border);
    }

    .pb-btn {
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

    .pb-btn svg { width: 15px; height: 15px; }

    .pb-btn--primary {
        background: var(--kura-accent);
        color: #fff;
        box-shadow: var(--kura-shadow-sm);
    }

    .pb-btn--primary:hover {
        background: #9E5F28;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: var(--kura-shadow);
    }

    .pb-btn--ghost {
        background: transparent;
        border-color: var(--kura-border);
        color: var(--kura-ink);
    }

    .pb-btn--ghost:hover {
        background: #F2EFE8;
        border-color: #D8D3C9;
        color: var(--kura-ink);
    }

    /* ============ SIDE PANEL ============ */
    .pb-aside {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .pb-aside__card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        padding: 20px;
    }

    .pb-aside__head {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .pb-aside__head-icon {
        width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        border-radius: 8px;
        background: var(--kura-accent-soft);
        color: var(--kura-accent);
        flex-shrink: 0;
    }

    .pb-aside__head-icon svg { width: 15px; height: 15px; }

    .pb-aside__head h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 14px;
        color: var(--kura-ink);
        margin: 0;
        letter-spacing: -.005em;
        line-height: 1.3;
    }

    /* ---- Summary ---- */
    .pb-summary {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .pb-summary__row {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid #EFEBE3;
    }

    .pb-summary__row:last-child {
        padding-bottom: 0;
        border-bottom: none;
    }

    .pb-summary__label {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        flex-shrink: 0;
    }

    .pb-summary__value {
        font-size: 13px;
        font-weight: 600;
        color: var(--kura-ink);
        text-align: right;
        word-break: break-word;
        font-feature-settings: "tnum";
    }

    /* ---- Tips ---- */
    .pb-tips {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .pb-tips li {
        display: flex;
        gap: 10px;
        font-size: 12.5px;
        line-height: 1.5;
        color: var(--kura-ink-muted);
    }

    .pb-tips li strong {
        color: var(--kura-ink);
        font-weight: 600;
        display: block;
        margin-bottom: 2px;
        font-size: 12.5px;
    }

    .pb-tips__num {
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

    .pb-tips code {
        background: #F3EFE7;
        color: var(--kura-primary);
        padding: 1px 6px;
        border-radius: 4px;
        font-size: .9em;
        font-family: 'SFMono-Regular', Consolas, monospace;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 1024px) {
        .pb-grid { grid-template-columns: 1fr; }
        .pb-aside {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
    }

    @media (max-width: 640px) {
        .pb-header__title { font-size: 21px; }
        .pb-card__head { padding: 16px; }
        .pb-card__body { padding: 18px; }
        .pb-aside { grid-template-columns: 1fr; }
        .pb-actions { flex-direction: column-reverse; }
        .pb-btn { width: 100%; }
    }

    @media print {
        .pb-actions,
        .pb-aside { display: none !important; }
    }
</style>

{{-- ============ PAGE HEADER ============ --}}
<div class="pb-header">
    <p class="pb-header__eyebrow">Inventaris</p>
    <h2 class="pb-header__title">Edit Data Barang</h2>
    <p class="pb-header__sub">
        Perbarui informasi barang toko Kulim Sejahtera.
    </p>
    <span class="pb-header__name">{{ $produk->nama_produk }}</span>
</div>

{{-- ============ GRID ============ --}}
<div class="pb-grid">

    {{-- ===== FORM ===== --}}
    <div class="pb-card">

        <div class="pb-card__head">
            <span class="pb-card__head-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 20h4l10-10a3 3 0 0 0-4-4L4 16v4z"/>
                    <path d="M13.5 6.5l4 4"/>
                </svg>
            </span>
            <div class="pb-card__head-text">
                <h2>Informasi Barang</h2>
                <p>Silakan ubah informasi barang sesuai kebutuhan.</p>
            </div>
        </div>

        <div class="pb-card__body">

            <form action="{{ route('petugas.barang.update', $produk->id) }}"
                  method="POST"
                  autocomplete="off">

                @csrf
                @method('PUT')

                {{-- NAMA BARANG --}}
                <div class="pb-field">
                    <label for="nama_produk" class="pb-label">
                        Nama Barang <span class="pb-label__required">*</span>
                    </label>

                    <input type="text"
                           id="nama_produk"
                           name="nama_produk"
                           class="pb-input @error('nama_produk') pb-input--error @enderror"
                           value="{{ old('nama_produk', $produk->nama_produk) }}"
                           placeholder="Masukkan nama barang"
                           autocomplete="off"
                           required>

                    @error('nama_produk')
                        <div class="pb-error">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v4"/>
                                <circle cx="12" cy="16" r="0.5" fill="currentColor"/>
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                {{-- KATEGORI --}}
                <div class="pb-field">
                    <label for="kategori_id" class="pb-label">
                        Kategori Barang <span class="pb-label__required">*</span>
                    </label>

                    <select id="kategori_id"
                            name="kategori_id"
                            class="pb-select @error('kategori_id') pb-select--error @enderror"
                            required>

                        <option value="">-- Pilih Kategori --</option>

                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}"
                                {{ old('kategori_id', $produk->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach

                    </select>

                    @error('kategori_id')
                        <div class="pb-error">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v4"/>
                                <circle cx="12" cy="16" r="0.5" fill="currentColor"/>
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                {{-- HARGA & STOK --}}
                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="pb-field">
                            <label for="harga" class="pb-label">
                                Harga <span class="pb-label__required">*</span>
                            </label>

                            <div class="pb-currency @error('harga') pb-currency--error @enderror">
                                <span class="pb-currency__prefix">Rp</span>
                                <input type="number"
                                       id="harga"
                                       name="harga"
                                       class="pb-input @error('harga') pb-input--error @enderror"
                                       value="{{ old('harga', $produk->harga) }}"
                                       placeholder="0"
                                       min="0"
                                       step="0.01"
                                       required>
                            </div>

                            @error('harga')
                                <div class="pb-error">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="M12 8v4"/>
                                        <circle cx="12" cy="16" r="0.5" fill="currentColor"/>
                                    </svg>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="pb-field">
                            <label for="stok_display" class="pb-label">
                                Stok Saat Ini
                                <span class="pb-label__badge">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="5" y="11" width="14" height="10" rx="2"/>
                                        <path d="M8 11V8a4 4 0 0 1 8 0v3"/>
                                    </svg>
                                    Terkunci
                                </span>
                            </label>

                            <input type="text"
                                   id="stok_display"
                                   class="pb-input pb-input--disabled"
                                   value="{{ $produk->stok }} Unit"
                                   disabled>

                            <div class="pb-notice pb-notice--info">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 16v-4"/>
                                    <circle cx="12" cy="8" r="0.6" fill="currentColor"/>
                                </svg>
                                <div>
                                    Untuk mengubah stok, gunakan fitur <strong>Tambah Stok</strong> pada halaman Data Barang.
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- DESKRIPSI --}}
                <div class="pb-field">
                    <label for="deskripsi" class="pb-label">
                        Deskripsi Barang
                    </label>

                    <textarea id="deskripsi"
                              name="deskripsi"
                              class="pb-textarea @error('deskripsi') pb-textarea--error @enderror"
                              rows="4"
                              placeholder="Masukkan deskripsi atau spesifikasi barang..."
                              data-counter-target>{{ old('deskripsi', $produk->deskripsi) }}</textarea>

                    <div class="pb-hint-row">
                        <p class="pb-hint">Opsional — membantu pelanggan memahami spesifikasi barang.</p>
                        <span class="pb-counter" id="deskripsiCounter">0 karakter</span>
                    </div>

                    @error('deskripsi')
                        <div class="pb-error">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v4"/>
                                <circle cx="12" cy="16" r="0.5" fill="currentColor"/>
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                {{-- ACTIONS --}}
                <div class="pb-actions">

                    <button type="submit" class="pb-btn pb-btn--primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <path d="M17 21v-8H7v8"/>
                            <path d="M7 3v5h8"/>
                        </svg>
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('petugas.barang.index') }}" class="pb-btn pb-btn--ghost">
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
    <aside class="pb-aside">

        <div class="pb-aside__card">
            <div class="pb-aside__head">
                <span class="pb-aside__head-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                        <path d="M3 7v10l9 4 9-4V7"/>
                        <path d="M12 11v10"/>
                    </svg>
                </span>
                <h3>Ringkasan Barang</h3>
            </div>

            <div class="pb-summary">
                <div class="pb-summary__row">
                    <span class="pb-summary__label">Nama</span>
                    <span class="pb-summary__value">{{ $produk->nama_produk }}</span>
                </div>
                <div class="pb-summary__row">
                    <span class="pb-summary__label">Kategori</span>
                    <span class="pb-summary__value">
                        {{ $produk->kategori?->nama_kategori ?? 'Belum ada kategori' }}
                    </span>
                </div>
                <div class="pb-summary__row">
                    <span class="pb-summary__label">Harga</span>
                    <span class="pb-summary__value">
                        Rp{{ number_format($produk->harga, 0, ',', '.') }}
                    </span>
                </div>
                <div class="pb-summary__row">
                    <span class="pb-summary__label">Stok</span>
                    <span class="pb-summary__value">{{ $produk->stok }} Unit</span>
                </div>
            </div>
        </div>

        <div class="pb-aside__card">
            <div class="pb-aside__head">
                <span class="pb-aside__head-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 16v-4"/>
                        <circle cx="12" cy="8" r="0.6" fill="currentColor"/>
                    </svg>
                </span>
                <h3>Panduan Edit</h3>
            </div>

            <ul class="pb-tips">
                <li>
                    <span class="pb-tips__num">1</span>
                    <div>
                        <strong>Perubahan nama & kategori</strong>
                        Pastikan tetap konsisten dengan nama yang dikenali pelanggan.
                    </div>
                </li>
                <li>
                    <span class="pb-tips__num">2</span>
                    <div>
                        <strong>Harga bisa diperbarui kapan saja</strong>
                        Masukkan angka tanpa titik atau koma. Contoh: <code>65000</code>.
                    </div>
                </li>
                <li>
                    <span class="pb-tips__num">3</span>
                    <div>
                        <strong>Stok dikelola terpisah</strong>
                        Gunakan fitur Tambah Stok agar riwayat barang masuk tetap tercatat.
                    </div>
                </li>
            </ul>
        </div>

    </aside>

</div>

<script>
    (function () {
        var textarea = document.querySelector('[data-counter-target]');
        var counter  = document.getElementById('deskripsiCounter');

        if (!textarea || !counter) return;

        function update() {
            var len = textarea.value.length;
            counter.textContent = len.toLocaleString('id-ID') + ' karakter';
        }

        textarea.addEventListener('input', update);
        update();
    })();
</script>

@endsection
