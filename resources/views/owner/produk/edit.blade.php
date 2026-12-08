@extends('layouts.owner')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')

@section('content')

<style>
    /* ============ PAGE HEADER ============ */
    .prod-header {
        margin-bottom: 24px;
    }

    .prod-header__eyebrow {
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

    .prod-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 20px;
        height: 1px;
        background: var(--kura-accent);
    }

    .prod-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.2;
    }

    .prod-header__sub {
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.5;
        max-width: 560px;
    }

    .prod-header__name {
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
    .prod-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 24px;
        align-items: start;
    }

    /* ============ FORM CARD ============ */
    .prod-card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .prod-card__head {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 20px 24px;
        border-bottom: 1px solid var(--kura-border);
    }

    .prod-card__head-icon {
        width: 36px;
        height: 36px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .prod-card__head-icon svg { width: 17px; height: 17px; }

    .prod-card__head-text h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .prod-card__head-text p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .prod-card__body {
        padding: 24px;
    }

    /* ============ FIELDS ============ */
    .prod-field { margin-bottom: 20px; }
    .prod-field:last-of-type { margin-bottom: 0; }

    .prod-label {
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

    .prod-label__required {
        color: var(--kura-danger);
        margin-left: 2px;
    }

    .prod-label__badge {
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
    }

    .prod-label__badge svg {
        width: 10px;
        height: 10px;
    }

    .prod-input,
    .prod-select,
    .prod-textarea {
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

    .prod-input::placeholder,
    .prod-textarea::placeholder { color: #A8B0B8; }

    .prod-input:focus,
    .prod-select:focus,
    .prod-textarea:focus {
        border-color: var(--kura-primary);
        box-shadow: 0 0 0 4px rgba(23,54,93,.08);
    }

    .prod-input--error,
    .prod-select--error,
    .prod-textarea--error {
        border-color: var(--kura-danger);
        background: #FEFBFA;
    }

    .prod-input--error:focus,
    .prod-select--error:focus,
    .prod-textarea--error:focus {
        box-shadow: 0 0 0 4px rgba(180,69,58,.1);
    }

    /* ---- Disabled input ---- */
    .prod-input--disabled {
        background: #F3EFE7;
        color: var(--kura-ink-muted);
        cursor: not-allowed;
        border-color: #DDD6CA;
        font-feature-settings: "tnum";
    }

    .prod-input--disabled:focus {
        border-color: #DDD6CA;
        box-shadow: none;
    }

    /* Hide number spinners */
    .prod-input[type="number"]::-webkit-inner-spin-button,
    .prod-input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .prod-input[type="number"] { -moz-appearance: textfield; }

    /* ---- Currency ---- */
    .prod-currency {
        position: relative;
        display: flex;
        align-items: stretch;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 10px;
        transition: border-color .18s ease, box-shadow .18s ease;
        overflow: hidden;
    }

    .prod-currency:focus-within {
        border-color: var(--kura-primary);
        box-shadow: 0 0 0 4px rgba(23,54,93,.08);
    }

    .prod-currency__prefix {
        display: flex;
        align-items: center;
        padding: 0 12px 0 14px;
        font-size: 13px;
        font-weight: 600;
        color: var(--kura-ink-muted);
        background: #FAF8F3;
        border-right: 1px solid var(--kura-border);
    }

    .prod-currency .prod-input {
        border: none;
        border-radius: 0;
        padding: 12px 14px;
        flex: 1;
        min-width: 0;
    }

    .prod-currency .prod-input:focus { box-shadow: none; }

    .prod-currency--error {
        border-color: var(--kura-danger);
        background: #FEFBFA;
    }

    .prod-currency--error:focus-within {
        box-shadow: 0 0 0 4px rgba(180,69,58,.1);
    }

    /* ---- Select ---- */
    .prod-select {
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
    .prod-textarea {
        resize: vertical;
        min-height: 100px;
        line-height: 1.6;
    }

    /* ---- Hint & Counter ---- */
    .prod-hint-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 6px;
    }

    .prod-hint {
        font-size: 11.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .prod-counter {
        font-size: 11px;
        color: var(--kura-ink-muted);
        font-feature-settings: "tnum";
        white-space: nowrap;
    }

    /* ---- Error ---- */
    .prod-error {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        margin-top: 7px;
        font-size: 12px;
        color: var(--kura-danger);
        line-height: 1.4;
    }

    .prod-error svg {
        width: 13px;
        height: 13px;
        flex-shrink: 0;
        margin-top: 1px;
    }

    /* ---- Notice ---- */
    .prod-notice {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 10px;
        margin-top: 10px;
        font-size: 12.5px;
        line-height: 1.5;
    }

    .prod-notice svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .prod-notice--info {
        background: #E8EFF7;
        border: 1px solid rgba(23,54,93,.18);
        color: #17365D;
    }

    .prod-notice--info svg { color: #17365D; }

    /* ============ ACTIONS ============ */
    .prod-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 20px;
        margin-top: 22px;
        border-top: 1px solid var(--kura-border);
    }

    .prod-btn {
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

    .prod-btn svg { width: 15px; height: 15px; }

    .prod-btn--primary {
        background: var(--kura-accent);
        color: #fff;
        box-shadow: var(--kura-shadow-sm);
    }

    .prod-btn--primary:hover {
        background: #9E5F28;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: var(--kura-shadow);
    }

    .prod-btn--ghost {
        background: transparent;
        border-color: var(--kura-border);
        color: var(--kura-ink);
    }

    .prod-btn--ghost:hover {
        background: #F2EFE8;
        border-color: #D8D3C9;
        color: var(--kura-ink);
    }

    /* ============ SIDE PANEL ============ */
    .prod-aside {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .prod-aside__card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        padding: 20px;
    }

    .prod-aside__head {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .prod-aside__head-icon {
        width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        border-radius: 8px;
        background: var(--kura-accent-soft);
        color: var(--kura-accent);
        flex-shrink: 0;
    }

    .prod-aside__head-icon svg { width: 15px; height: 15px; }

    .prod-aside__head h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 14px;
        color: var(--kura-ink);
        margin: 0;
        letter-spacing: -.005em;
        line-height: 1.3;
    }

    /* ---- Summary (current product) ---- */
    .prod-summary {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .prod-summary__row {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid #EFEBE3;
    }

    .prod-summary__row:last-child {
        padding-bottom: 0;
        border-bottom: none;
    }

    .prod-summary__label {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        flex-shrink: 0;
    }

    .prod-summary__value {
        font-size: 13px;
        font-weight: 600;
        color: var(--kura-ink);
        text-align: right;
        word-break: break-word;
        font-feature-settings: "tnum";
    }

    /* ---- Tips ---- */
    .prod-tips {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .prod-tips li {
        display: flex;
        gap: 10px;
        font-size: 12.5px;
        line-height: 1.5;
        color: var(--kura-ink-muted);
    }

    .prod-tips li strong {
        color: var(--kura-ink);
        font-weight: 600;
        display: block;
        margin-bottom: 2px;
        font-size: 12.5px;
    }

    .prod-tips__num {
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
        .prod-grid { grid-template-columns: 1fr; }
        .prod-aside {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
    }

    @media (max-width: 640px) {
        .prod-header__title { font-size: 21px; }
        .prod-card__head { padding: 16px; }
        .prod-card__body { padding: 18px; }
        .prod-aside { grid-template-columns: 1fr; }
        .prod-actions { flex-direction: column-reverse; }
        .prod-btn { width: 100%; }
    }

    @media print {
        .prod-actions,
        .prod-aside { display: none !important; }
    }
</style>

{{-- ============ PAGE HEADER ============ --}}
<div class="prod-header">
    <p class="prod-header__eyebrow">Katalog Produk</p>
    <h2 class="prod-header__title">Edit Produk</h2>
    <p class="prod-header__sub">
        Perbarui informasi produk yang tersedia di toko.
    </p>
    <span class="prod-header__name">{{ $produk->nama_produk }}</span>
</div>

{{-- ============ GRID ============ --}}
<div class="prod-grid">

    {{-- ===== FORM ===== --}}
    <div class="prod-card">

        <div class="prod-card__head">
            <span class="prod-card__head-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 20h4l10-10a3 3 0 0 0-4-4L4 16v4z"/>
                    <path d="M13.5 6.5l4 4"/>
                </svg>
            </span>
            <div class="prod-card__head-text">
                <h2>Informasi Produk</h2>
                <p>Silakan ubah informasi produk sesuai kebutuhan.</p>
            </div>
        </div>

        <div class="prod-card__body">

            <form action="{{ route('owner.produk.update', $produk->id) }}"
                  method="POST"
                  autocomplete="off">

                @csrf
                @method('PUT')

                {{-- NAMA PRODUK --}}
                <div class="prod-field">
                    <label for="nama_produk" class="prod-label">
                        Nama Produk <span class="prod-label__required">*</span>
                    </label>

                    <input type="text"
                           id="nama_produk"
                           name="nama_produk"
                           class="prod-input @error('nama_produk') prod-input--error @enderror"
                           value="{{ old('nama_produk', $produk->nama_produk) }}"
                           placeholder="Masukkan nama produk"
                           autocomplete="off"
                           required>

                    @error('nama_produk')
                        <div class="prod-error">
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
                <div class="prod-field">
                    <label for="kategori_id" class="prod-label">
                        Kategori <span class="prod-label__required">*</span>
                    </label>

                    <select id="kategori_id"
                            name="kategori_id"
                            class="prod-select @error('kategori_id') prod-select--error @enderror"
                            required>

                        <option value="">Pilih Kategori</option>

                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}"
                                {{ old('kategori_id', $produk->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach

                    </select>

                    @error('kategori_id')
                        <div class="prod-error">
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
                        <div class="prod-field">
                            <label for="harga" class="prod-label">
                                Harga <span class="prod-label__required">*</span>
                            </label>

                            <div class="prod-currency @error('harga') prod-currency--error @enderror">
                                <span class="prod-currency__prefix">Rp</span>
                                <input type="number"
                                       id="harga"
                                       name="harga"
                                       class="prod-input @error('harga') prod-input--error @enderror"
                                       value="{{ old('harga', $produk->harga) }}"
                                       placeholder="0"
                                       min="1"
                                       required>
                            </div>

                            @error('harga')
                                <div class="prod-error">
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
                        <div class="prod-field">
                            <label for="stok_display" class="prod-label">
                                Stok
                                <span class="prod-label__badge">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="5" y="11" width="14" height="10" rx="2"/>
                                        <path d="M8 11V8a4 4 0 0 1 8 0v3"/>
                                    </svg>
                                    Terkunci
                                </span>
                            </label>

                            <input type="text"
                                   id="stok_display"
                                   class="prod-input prod-input--disabled"
                                   value="{{ $produk->stok }} Unit"
                                   disabled>

                            <div class="prod-notice prod-notice--info">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 16v-4"/>
                                    <circle cx="12" cy="8" r="0.6" fill="currentColor"/>
                                </svg>
                                <div>
                                    Untuk mengubah stok, gunakan fitur <strong>Tambah Stok</strong> pada menu Data Barang.
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- DESKRIPSI --}}
                <div class="prod-field">
                    <label for="deskripsi" class="prod-label">
                        Deskripsi Produk
                    </label>

                    <textarea id="deskripsi"
                              name="deskripsi"
                              class="prod-textarea @error('deskripsi') prod-textarea--error @enderror"
                              rows="4"
                              placeholder="Tuliskan keterangan atau spesifikasi produk..."
                              data-counter-target>{{ old('deskripsi', $produk->deskripsi) }}</textarea>

                    <div class="prod-hint-row">
                        <p class="prod-hint">Opsional — membantu pelanggan memahami spesifikasi produk.</p>
                        <span class="prod-counter" id="deskripsiCounter">0 karakter</span>
                    </div>

                    @error('deskripsi')
                        <div class="prod-error">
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
                <div class="prod-actions">

                    <button type="submit" class="prod-btn prod-btn--primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <path d="M17 21v-8H7v8"/>
                            <path d="M7 3v5h8"/>
                        </svg>
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('owner.produk.index') }}" class="prod-btn prod-btn--ghost">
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
    <aside class="prod-aside">

        <div class="prod-aside__card">
            <div class="prod-aside__head">
                <span class="prod-aside__head-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                        <path d="M3 7v10l9 4 9-4V7"/>
                        <path d="M12 11v10"/>
                    </svg>
                </span>
                <h3>Ringkasan Produk</h3>
            </div>

            <div class="prod-summary">
                <div class="prod-summary__row">
                    <span class="prod-summary__label">Nama</span>
                    <span class="prod-summary__value">{{ $produk->nama_produk }}</span>
                </div>
                <div class="prod-summary__row">
                    <span class="prod-summary__label">Kategori</span>
                    <span class="prod-summary__value">
                        {{ $produk->kategori?->nama_kategori ?? 'Belum ada kategori' }}
                    </span>
                </div>
                <div class="prod-summary__row">
                    <span class="prod-summary__label">Harga</span>
                    <span class="prod-summary__value">
                        Rp{{ number_format($produk->harga, 0, ',', '.') }}
                    </span>
                </div>
                <div class="prod-summary__row">
                    <span class="prod-summary__label">Stok</span>
                    <span class="prod-summary__value">{{ $produk->stok }} Unit</span>
                </div>
            </div>
        </div>

        <div class="prod-aside__card">
            <div class="prod-aside__head">
                <span class="prod-aside__head-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 16v-4"/>
                        <circle cx="12" cy="8" r="0.6" fill="currentColor"/>
                    </svg>
                </span>
                <h3>Panduan Edit</h3>
            </div>

            <ul class="prod-tips">
                <li>
                    <span class="prod-tips__num">1</span>
                    <div>
                        <strong>Perubahan nama & kategori</strong>
                        Pastikan tetap konsisten dengan nama yang dikenali pelanggan.
                    </div>
                </li>
                <li>
                    <span class="prod-tips__num">2</span>
                    <div>
                        <strong>Harga bisa diperbarui kapan saja</strong>
                        Masukkan angka tanpa titik atau koma. Contoh: <code>75000</code>.
                    </div>
                </li>
                <li>
                    <span class="prod-tips__num">3</span>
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
