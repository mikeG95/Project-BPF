@extends('layouts.petugas')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')

@section('content')

<style>
    /* ============ PAGE HEADER ============ */
    .ke-header { margin-bottom: 24px; }

    .ke-header__eyebrow {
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

    .ke-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 20px;
        height: 1px;
        background: var(--kura-accent);
    }

    .ke-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 26px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0 0 6px;
        line-height: 1.2;
    }

    .ke-header__sub {
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.5;
        max-width: 560px;
    }

    .ke-header__name {
        display: inline-block;
        margin-top: 10px;
        padding: 5px 12px;
        background: #F3EFE7;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        color: var(--kura-ink-muted);
    }

    /* ============ GRID ============ */
    .ke-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 24px;
        align-items: start;
    }

    /* ============ FORM CARD ============ */
    .ke-card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .ke-card__head {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 20px 24px;
        border-bottom: 1px solid var(--kura-border);
    }

    .ke-card__head-icon {
        width: 36px;
        height: 36px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .ke-card__head-icon svg { width: 17px; height: 17px; }

    .ke-card__head-text h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .ke-card__head-text p {
        font-size: 12px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .ke-card__body { padding: 24px; }

    /* ============ FIELD ============ */
    .ke-label {
        display: inline-block;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: var(--kura-ink);
        margin-bottom: 8px;
    }

    .ke-label__required {
        color: var(--kura-danger);
        margin-left: 2px;
    }

    .ke-input {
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

    .ke-input::placeholder { color: #A8B0B8; }

    .ke-input:focus {
        border-color: var(--kura-primary);
        box-shadow: 0 0 0 4px rgba(23,54,93,.08);
    }

    .ke-input--error {
        border-color: var(--kura-danger);
        background: #FEFBFA;
    }

    .ke-input--error:focus {
        box-shadow: 0 0 0 4px rgba(180,69,58,.1);
    }

    /* ---- Hint ---- */
    .ke-hint-row {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        margin-top: 10px;
        font-size: 12px;
        color: var(--kura-ink-muted);
        line-height: 1.5;
    }

    .ke-hint-row svg {
        width: 13px;
        height: 13px;
        flex-shrink: 0;
        margin-top: 2px;
        color: var(--kura-accent);
    }

    /* ---- Error ---- */
    .ke-error {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        margin-top: 8px;
        font-size: 12px;
        color: var(--kura-danger);
        line-height: 1.4;
    }

    .ke-error svg {
        width: 13px;
        height: 13px;
        flex-shrink: 0;
        margin-top: 1px;
    }

    /* ============ ACTIONS ============ */
    .ke-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 20px;
        margin-top: 24px;
        border-top: 1px solid var(--kura-border);
    }

    .ke-btn {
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

    .ke-btn svg { width: 15px; height: 15px; }

    .ke-btn--primary {
        background: var(--kura-accent);
        color: #fff;
        box-shadow: var(--kura-shadow-sm);
    }

    .ke-btn--primary:hover {
        background: #9E5F28;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: var(--kura-shadow);
    }

    .ke-btn--ghost {
        background: transparent;
        border-color: var(--kura-border);
        color: var(--kura-ink);
    }

    .ke-btn--ghost:hover {
        background: #F2EFE8;
        border-color: #D8D3C9;
        color: var(--kura-ink);
    }

    /* ============ SIDE PANEL ============ */
    .ke-aside {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .ke-aside__card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        padding: 20px;
    }

    .ke-aside__head {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .ke-aside__head-icon {
        width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        border-radius: 8px;
        background: var(--kura-accent-soft);
        color: var(--kura-accent);
        flex-shrink: 0;
    }

    .ke-aside__head-icon svg { width: 15px; height: 15px; }

    .ke-aside__head h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 14px;
        color: var(--kura-ink);
        margin: 0;
        letter-spacing: -.005em;
        line-height: 1.3;
    }

    /* ---- Summary ---- */
    .ke-summary {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .ke-summary__row {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid #EFEBE3;
    }

    .ke-summary__row:last-child {
        padding-bottom: 0;
        border-bottom: none;
    }

    .ke-summary__label {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
        flex-shrink: 0;
    }

    .ke-summary__value {
        font-size: 13px;
        font-weight: 600;
        color: var(--kura-ink);
        text-align: right;
        word-break: break-word;
        font-feature-settings: "tnum";
    }

    /* ---- Tips ---- */
    .ke-tips {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .ke-tips li {
        display: flex;
        gap: 10px;
        font-size: 12.5px;
        line-height: 1.5;
        color: var(--kura-ink-muted);
    }

    .ke-tips li strong {
        color: var(--kura-ink);
        font-weight: 600;
        display: block;
        margin-bottom: 2px;
        font-size: 12.5px;
    }

    .ke-tips__num {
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
        .ke-grid { grid-template-columns: 1fr; }
        .ke-aside {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
    }

    @media (max-width: 640px) {
        .ke-header__title { font-size: 21px; }
        .ke-card__head { padding: 16px; }
        .ke-card__body { padding: 18px; }
        .ke-aside { grid-template-columns: 1fr; }
        .ke-actions { flex-direction: column-reverse; }
        .ke-btn { width: 100%; }
    }

    @media print {
        .ke-actions,
        .ke-aside { display: none !important; }
    }
</style>

{{-- ============ PAGE HEADER ============ --}}
<div class="ke-header">
    <p class="ke-header__eyebrow">Kategori Barang</p>
    <h2 class="ke-header__title">Edit Kategori</h2>
    <p class="ke-header__sub">
        Perbarui nama kategori barang di toko Kulim Sejahtera.
    </p>
    <span class="ke-header__name">{{ $kategori->nama_kategori }}</span>
</div>

{{-- ============ GRID ============ --}}
<div class="ke-grid">

    {{-- ===== FORM ===== --}}
    <div class="ke-card">

        <div class="ke-card__head">
            <span class="ke-card__head-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 20h4l10-10a3 3 0 0 0-4-4L4 16v4z"/>
                    <path d="M13.5 6.5l4 4"/>
                </svg>
            </span>
            <div class="ke-card__head-text">
                <h2>Informasi Kategori</h2>
                <p>Ubah nama kategori sesuai kebutuhan.</p>
            </div>
        </div>

        <div class="ke-card__body">

            <form action="{{ route('petugas.kategori.update', $kategori->id) }}"
                  method="POST"
                  autocomplete="off">

                @csrf
                @method('PUT')

                {{-- NAMA KATEGORI --}}
                <div>
                    <label for="nama_kategori" class="ke-label">
                        Nama Kategori <span class="ke-label__required">*</span>
                    </label>

                    <input type="text"
                           id="nama_kategori"
                           name="nama_kategori"
                           class="ke-input @error('nama_kategori') ke-input--error @enderror"
                           value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                           placeholder="Contoh: Bahan Bangunan"
                           autocomplete="off"
                           autofocus
                           required>

                    @error('nama_kategori')
                        <div class="ke-error">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v4"/>
                                <circle cx="12" cy="16" r="0.5" fill="currentColor"/>
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @else
                        <div class="ke-hint-row">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 16v-4"/>
                                <circle cx="12" cy="8" r="0.6" fill="currentColor"/>
                            </svg>
                            <span>Perubahan nama akan otomatis terlihat di seluruh halaman yang menampilkan kategori ini.</span>
                        </div>
                    @enderror
                </div>

                {{-- ACTIONS --}}
                <div class="ke-actions">

                    <button type="submit" class="ke-btn ke-btn--primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <path d="M17 21v-8H7v8"/>
                            <path d="M7 3v5h8"/>
                        </svg>
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('petugas.kategori.index') }}" class="ke-btn ke-btn--ghost">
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
    <aside class="ke-aside">

        <div class="ke-aside__card">
            <div class="ke-aside__head">
                <span class="ke-aside__head-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/>
                        <circle cx="7.5" cy="7.5" r="1.3"/>
                    </svg>
                </span>
                <h3>Ringkasan Kategori</h3>
            </div>

            <div class="ke-summary">
                <div class="ke-summary__row">
                    <span class="ke-summary__label">Nama</span>
                    <span class="ke-summary__value">{{ $kategori->nama_kategori }}</span>
                </div>
                <div class="ke-summary__row">
                    <span class="ke-summary__label">Jumlah Produk</span>
                    <span class="ke-summary__value">
                        {{ number_format($kategori->produks_count ?? 0, 0, ',', '.') }} produk
                    </span>
                </div>
                <div class="ke-summary__row">
                    <span class="ke-summary__label">Total Stok</span>
                    <span class="ke-summary__value">
                        {{ number_format($kategori->produks_sum_stok ?? 0, 0, ',', '.') }} unit
                    </span>
                </div>
            </div>
        </div>

        <div class="ke-aside__card">
            <div class="ke-aside__head">
                <span class="ke-aside__head-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 16v-4"/>
                        <circle cx="12" cy="8" r="0.6" fill="currentColor"/>
                    </svg>
                </span>
                <h3>Panduan Edit</h3>
            </div>

            <ul class="ke-tips">
                <li>
                    <span class="ke-tips__num">1</span>
                    <div>
                        <strong>Perubahan berlaku menyeluruh</strong>
                        Nama kategori baru akan tampil di daftar produk, halaman detail, dan filter katalog.
                    </div>
                </li>
                <li>
                    <span class="ke-tips__num">2</span>
                    <div>
                        <strong>Jaga konsistensi format</strong>
                        Gunakan huruf kapital di awal, tanpa singkatan yang tidak umum.
                    </div>
                </li>
                <li>
                    <span class="ke-tips__num">3</span>
                    <div>
                        <strong>Hati-hati saat mengubah nama</strong>
                        Pastikan pelanggan tetap mengenali kategori ini, terutama jika sudah sering dipakai.
                    </div>
                </li>
            </ul>
        </div>

    </aside>

</div>

@endsection
