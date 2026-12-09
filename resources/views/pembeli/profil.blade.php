@extends('layouts.pembeli')

@section('title', 'Profil Saya')

@section('content')

@php
    $userInitial = mb_substr($user->name ?? '?', 0, 1);
    $hasPhoto    = !empty($user->foto_profil);
@endphp

<style>
    /* ============ PAGE WRAPPER (lega dari tepi) ============ */
    .prof-page {
        max-width: 1080px;
        margin: 0 auto;
        padding: 40px 40px 56px;
    }

    /* ============ PAGE HEADER ============ */
    .prof-header { margin-bottom: 24px; }

    .prof-header__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 10.5px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .2em;
        color: var(--kura-accent);
        margin: 0 0 8px;
    }

    .prof-header__eyebrow::before {
        content: "";
        display: inline-block;
        width: 20px;
        height: 1px;
        background: var(--kura-accent);
    }

    .prof-header__title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 28px;
        letter-spacing: -.025em;
        color: var(--kura-ink);
        margin: 0 0 5px;
        line-height: 1.15;
    }

    .prof-header__sub {
        font-size: 13px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.5;
        max-width: 520px;
    }

    /* ============ ALERTS ============ */
    .kura-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 14px;
        border-radius: var(--kura-radius);
        margin-bottom: 18px;
        font-size: 13px;
        line-height: 1.5;
    }

    .kura-alert__icon {
        flex-shrink: 0;
        width: 18px;
        height: 18px;
        margin-top: 1px;
    }

    .kura-alert__icon svg { width: 18px; height: 18px; }

    .kura-alert__body { flex: 1; }

    .kura-alert__body ul {
        margin: 6px 0 0;
        padding-left: 18px;
        line-height: 1.55;
    }

    .kura-alert__close {
        flex-shrink: 0;
        width: 22px;
        height: 22px;
        display: grid;
        place-items: center;
        border: none;
        background: transparent;
        color: inherit;
        cursor: pointer;
        border-radius: 5px;
        opacity: .6;
        transition: opacity .15s ease, background .15s ease;
    }

    .kura-alert__close:hover { opacity: 1; background: rgba(0,0,0,.05); }
    .kura-alert__close svg { width: 13px; height: 13px; }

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

    .kura-alert--danger strong { font-weight: 600; }

    /* ============ GRID ============ */
    .prof-grid {
        display: grid;
        grid-template-columns: 300px minmax(0, 1fr);
        gap: 24px;
        align-items: start;
    }

    /* ============ CARD BASE ============ */
    .prof-card {
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(28,43,51,.03);
    }

    /* ============ PROFILE CARD (LEFT) ============ */
    .prof-aside .prof-card { position: relative; }

    .prof-aside .prof-card::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 76px;
        background: linear-gradient(135deg, rgba(23,54,93,.06) 0%, rgba(184,115,51,.08) 100%);
        pointer-events: none;
    }

    .prof-profile {
        padding: 26px 18px 18px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        position: relative;
    }

    /* ---- Avatar ---- */
    .prof-avatar-wrapper {
        position: relative;
        margin-bottom: 14px;
        padding-top: 12px;
    }

    .prof-avatar {
        width: 118px;
        height: 118px;
        border-radius: 50%;
        overflow: hidden;
        display: block;
        box-shadow:
            0 0 0 3px var(--kura-surface),
            0 0 0 4px var(--kura-border),
            0 6px 20px rgba(28,43,51,.1);
        background: linear-gradient(135deg, #E8EFF7 0%, #D4E0F0 100%);
    }

    .prof-avatar--img { object-fit: cover; }

    .prof-avatar--default {
        display: grid;
        place-items: center;
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 46px;
        color: #17365D;
        text-transform: uppercase;
        letter-spacing: -.03em;
        line-height: 1;
    }

    .prof-avatar-edit {
        position: absolute;
        bottom: 2px;
        right: 2px;
        width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        background: var(--kura-accent);
        color: #fff;
        border-radius: 50%;
        border: 3px solid var(--kura-surface);
        cursor: pointer;
        transition: all .2s ease;
        box-shadow: 0 2px 8px rgba(184,115,51,.35);
    }

    .prof-avatar-edit:hover {
        background: #9E5F28;
        transform: scale(1.08);
    }

    .prof-avatar-edit svg { width: 13px; height: 13px; }

    /* ---- Name & Email ---- */
    .prof-name {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 19px;
        letter-spacing: -.02em;
        color: var(--kura-ink);
        margin: 0 0 3px;
        line-height: 1.25;
        word-break: break-word;
    }

    .prof-email {
        font-size: 12.5px;
        color: var(--kura-ink-muted);
        margin: 0 0 12px;
        word-break: break-all;
    }

    .prof-role-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 11px;
        background: #E8EFF7;
        color: #17365D;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        margin-bottom: 16px;
    }

    .prof-role-badge svg { width: 11px; height: 11px; }

    /* ---- Upload section ---- */
    .prof-upload {
        width: 100%;
        padding: 14px 0 0;
        border-top: 1px dashed var(--kura-border);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }

    .prof-upload-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        background: transparent;
        border: 1px solid var(--kura-border);
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        color: var(--kura-ink);
        cursor: pointer;
        transition: all .18s ease;
        white-space: nowrap;
    }

    .prof-upload-btn svg { width: 13px; height: 13px; }

    .prof-upload-btn:hover {
        background: #F3EFE7;
        border-color: #C9C2B4;
        color: var(--kura-ink);
    }

    .prof-upload-filename {
        font-size: 11px;
        color: var(--kura-ink-muted);
        max-width: 100%;
        word-break: break-all;
        text-align: center;
        line-height: 1.4;
        padding: 0 4px;
    }

    .prof-upload-hint {
        font-size: 10.5px;
        color: #A8B0B8;
        margin: 0;
        text-align: center;
        line-height: 1.5;
    }

    /* ---- Join date footer ---- */
    .prof-card__meta {
        padding: 14px 20px;
        border-top: 1px solid var(--kura-border);
        background: #FAF8F3;
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 12px;
    }

    .prof-meta-label {
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--kura-ink-muted);
    }

    .prof-meta-value {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--kura-ink);
        font-feature-settings: "tnum";
    }

    /* ============ FORM CARD (RIGHT) ============ */
    .prof-card__head {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 16px 20px;
        border-bottom: 1px solid var(--kura-border);
    }

    .prof-card__head-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--kura-primary);
        color: #fff;
        flex-shrink: 0;
    }

    .prof-card__head-icon svg { width: 15px; height: 15px; }

    .prof-card__head-text h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 600;
        font-size: 15px;
        letter-spacing: -.01em;
        color: var(--kura-ink);
        margin: 0 0 2px;
        line-height: 1.25;
    }

    .prof-card__head-text p {
        font-size: 11.5px;
        color: var(--kura-ink-muted);
        margin: 0;
        line-height: 1.4;
    }

    .prof-card__body { padding: 22px 20px; }

    /* ============ FIELDS ============ */
    .prof-field { margin-bottom: 16px; }
    .prof-field:last-of-type { margin-bottom: 0; }

    .prof-label {
        display: inline-block;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: var(--kura-ink);
        margin-bottom: 7px;
    }

    .prof-label__req {
        color: var(--kura-danger);
        margin-left: 2px;
    }

    .prof-input,
    .prof-select,
    .prof-textarea {
        width: 100%;
        padding: 10px 13px;
        background: var(--kura-surface);
        border: 1px solid var(--kura-border);
        border-radius: 9px;
        font-size: 13.5px;
        font-family: inherit;
        color: var(--kura-ink);
        line-height: 1.5;
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .prof-input::placeholder,
    .prof-textarea::placeholder { color: #A8B0B8; }

    .prof-input:focus,
    .prof-select:focus,
    .prof-textarea:focus {
        border-color: var(--kura-primary);
        box-shadow: 0 0 0 3px rgba(23,54,93,.08);
    }

    .prof-input--error,
    .prof-select--error,
    .prof-textarea--error {
        border-color: var(--kura-danger);
        background: #FEFBFA;
    }

    .prof-input--error:focus,
    .prof-select--error:focus,
    .prof-textarea--error:focus {
        box-shadow: 0 0 0 3px rgba(180,69,58,.1);
    }

    .prof-textarea {
        resize: vertical;
        min-height: 74px;
        line-height: 1.55;
    }

    /* ---- Select ---- */
    .prof-select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        padding-right: 38px;
        background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='13' height='13' viewBox='0 0 24 24' fill='none' stroke='%235D6C7B' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'/></svg>");
        background-repeat: no-repeat;
        background-position: right 13px center;
        cursor: pointer;
    }

    /* ---- Locked email ---- */
    .prof-input-locked {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 10px 13px;
        background: #F3EFE7;
        border: 1px solid #DDD6CA;
        border-radius: 9px;
        font-size: 13.5px;
        color: var(--kura-ink-muted);
        line-height: 1.5;
        font-feature-settings: "tnum";
    }

    .prof-input-locked svg {
        width: 14px;
        height: 14px;
        color: var(--kura-ink-muted);
        flex-shrink: 0;
        opacity: .7;
    }

    .prof-input-locked span:first-of-type {
        flex: 1;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .prof-input-locked__badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 8px;
        background: #FBEDEB;
        color: #B4453A;
        border-radius: 999px;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .prof-input-locked__badge svg { width: 9px; height: 9px; opacity: 1; }

    /* ---- Hint & Error ---- */
    .prof-hint {
        font-size: 11px;
        color: var(--kura-ink-muted);
        margin: 5px 0 0;
        line-height: 1.4;
    }

    .prof-hint-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 5px;
    }

    .prof-counter {
        font-size: 10.5px;
        color: var(--kura-ink-muted);
        font-feature-settings: "tnum";
        white-space: nowrap;
    }

    .prof-error {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        margin-top: 6px;
        font-size: 11.5px;
        color: var(--kura-danger);
        line-height: 1.4;
    }

    .prof-error svg {
        width: 12px;
        height: 12px;
        flex-shrink: 0;
        margin-top: 1px;
    }

    /* ============ ACTIONS ============ */
    .prof-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
        padding-top: 18px;
        margin-top: 20px;
        border-top: 1px solid var(--kura-border);
    }

    .prof-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 18px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        font-family: inherit;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid transparent;
        transition: all .18s ease;
        white-space: nowrap;
    }

    .prof-btn svg { width: 14px; height: 14px; }

    .prof-btn--primary {
        background: var(--kura-accent);
        color: #fff;
        box-shadow: var(--kura-shadow-sm);
    }

    .prof-btn--primary:hover {
        background: #9E5F28;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: var(--kura-shadow);
    }

    .prof-btn--ghost {
        background: transparent;
        border-color: var(--kura-border);
        color: var(--kura-ink);
    }

    .prof-btn--ghost:hover {
        background: #F2EFE8;
        border-color: #C9C2B4;
        color: var(--kura-ink);
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 1024px) {
        .prof-page { padding: 32px 28px 48px; }
        .prof-grid { grid-template-columns: 1fr; }
        .prof-aside { order: 1; }
        .prof-main  { order: 2; }
        .prof-aside .prof-card { position: static; }
    }

    @media (min-width: 1025px) {
        .prof-aside .prof-card {
            position: sticky;
            top: 88px;
        }
    }

    @media (max-width: 640px) {
        .prof-page { padding: 24px 18px 40px; }
        .prof-header__title { font-size: 24px; }
        .prof-card__head { padding: 14px 16px; }
        .prof-card__body { padding: 18px 16px; }
        .prof-profile { padding: 22px 16px 16px; }
        .prof-avatar { width: 104px; height: 104px; }
        .prof-avatar--default { font-size: 40px; }
        .prof-avatar-edit { width: 28px; height: 28px; }
        .prof-avatar-edit svg { width: 12px; height: 12px; }
        .prof-actions { flex-direction: column-reverse; }
        .prof-btn { width: 100%; }
    }
</style>

{{-- ============ PAGE WRAPPER ============ --}}
<div class="prof-page">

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
                <strong>Terjadi kesalahan:</strong>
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

    {{-- ============ PAGE HEADER ============ --}}
    <div class="prof-header">
        <p class="prof-header__eyebrow">Akun</p>
        <h1 class="prof-header__title">Profil Saya</h1>
        <p class="prof-header__sub">
            Kelola informasi akun dan data pribadi Anda.
        </p>
    </div>

    {{-- ============ GRID ============ --}}
    <div class="prof-grid">

        {{-- ===== PROFILE CARD (LEFT) ===== --}}
        <aside class="prof-aside">
            <div class="prof-card">

                <div class="prof-profile">

                    <div class="prof-avatar-wrapper">

                        <div id="fotoDefault"
                             class="prof-avatar prof-avatar--default {{ $hasPhoto ? 'd-none' : '' }}">
                            {{ $userInitial }}
                        </div>

                        <img id="previewFoto"
                             src="{{ $hasPhoto ? asset('storage/' . $user->foto_profil) : '' }}"
                             alt="Foto Profil"
                             class="prof-avatar prof-avatar--img {{ $hasPhoto ? '' : 'd-none' }}">

                        <label for="foto_profil" class="prof-avatar-edit" title="Ubah Foto Profil" aria-label="Ubah Foto Profil">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                                <circle cx="12" cy="13" r="4"/>
                            </svg>
                        </label>

                    </div>

                    <h2 class="prof-name">{{ $user->name }}</h2>
                    <p class="prof-email">{{ $user->email }}</p>

                    <span class="prof-role-badge">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 20c0-4 4-7 8-7s8 3 8 7"/>
                        </svg>
                        Pelanggan
                    </span>

                    <div class="prof-upload">
                        <label for="foto_profil" class="prof-upload-btn">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <path d="M17 8l-5-5-5 5"/>
                                <path d="M12 3v12"/>
                            </svg>
                            {{ $hasPhoto ? 'Ubah Foto Profil' : 'Upload Foto Profil' }}
                        </label>

                        <div id="nama-foto" class="prof-upload-filename">
                            Belum ada foto dipilih
                        </div>

                        <p class="prof-upload-hint">
                            JPG, JPEG, PNG, WEBP · Maks 2 MB
                        </p>
                    </div>

                </div>

                <div class="prof-card__meta">
                    <span class="prof-meta-label">Bergabung Sejak</span>
                    <span class="prof-meta-value">
                        {{ $user->created_at?->format('d F Y') ?? '-' }}
                    </span>
                </div>

            </div>
        </aside>

        {{-- ===== FORM CARD (RIGHT) ===== --}}
        <div class="prof-main">
            <div class="prof-card">

                <div class="prof-card__head">
                    <span class="prof-card__head-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 20c0-4 4-7 8-7s8 3 8 7"/>
                        </svg>
                    </span>
                    <div class="prof-card__head-text">
                        <h2>Informasi Pribadi</h2>
                        <p>Perbarui informasi akun Anda di bawah ini.</p>
                    </div>
                </div>

                <div class="prof-card__body">

                    <form action="{{ route('pembeli.profil.update') }}"
                          method="POST"
                          enctype="multipart/form-data"
                          autocomplete="off">

                        @csrf
                        @method('PUT')

                        <input type="file"
                               name="foto_profil"
                               id="foto_profil"
                               class="d-none"
                               accept="image/jpeg,image/png,image/webp">

                        {{-- Nama Lengkap --}}
                        <div class="prof-field">
                            <label for="name" class="prof-label">
                                Nama Lengkap <span class="prof-label__req">*</span>
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   class="prof-input @error('name') prof-input--error @enderror"
                                   value="{{ old('name', $user->name) }}"
                                   autocomplete="name"
                                   required>
                            @error('name')
                                <div class="prof-error">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="M12 8v4"/>
                                        <circle cx="12" cy="16" r="0.5" fill="currentColor"/>
                                    </svg>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>

                        {{-- Email (locked) --}}
                        <div class="prof-field">
                            <label class="prof-label">Email</label>
                            <div class="prof-input-locked">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="5" width="18" height="14" rx="2.5"/>
                                    <path d="M3 8l9 6 9-6"/>
                                </svg>
                                <span>{{ $user->email }}</span>
                                <span class="prof-input-locked__badge">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="5" y="11" width="14" height="10" rx="2"/>
                                        <path d="M8 11V8a4 4 0 0 1 8 0v3"/>
                                    </svg>
                                    Terkunci
                                </span>
                            </div>
                            <p class="prof-hint">
                                Email tidak dapat diubah melalui halaman ini.
                            </p>
                        </div>

                        {{-- Tanggal Lahir + No Telepon --}}
                        <div class="row g-2">

                            <div class="col-md-6">
                                <div class="prof-field">
                                    <label for="tanggal_lahir" class="prof-label">Tanggal Lahir</label>
                                    <input type="date"
                                           id="tanggal_lahir"
                                           name="tanggal_lahir"
                                           class="prof-input @error('tanggal_lahir') prof-input--error @enderror"
                                           value="{{ old('tanggal_lahir', $user->tanggal_lahir) }}">
                                    @error('tanggal_lahir')
                                        <div class="prof-error">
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
                                <div class="prof-field">
                                    <label for="nomor_telepon" class="prof-label">Nomor Telepon</label>
                                    <input type="text"
                                           id="nomor_telepon"
                                           name="nomor_telepon"
                                           class="prof-input @error('nomor_telepon') prof-input--error @enderror"
                                           value="{{ old('nomor_telepon', $user->nomor_telepon) }}"
                                           placeholder="Contoh: 081234567890"
                                           autocomplete="tel">
                                    @error('nomor_telepon')
                                        <div class="prof-error">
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

                        </div>

                        {{-- Jenis Kelamin --}}
                        <div class="prof-field">
                            <label for="jenis_kelamin" class="prof-label">Jenis Kelamin</label>
                            <select id="jenis_kelamin"
                                    name="jenis_kelamin"
                                    class="prof-select @error('jenis_kelamin') prof-select--error @enderror">
                                <option value="">Pilih jenis kelamin</option>
                                <option value="Laki-laki"
                                    {{ old('jenis_kelamin', $user->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>
                                <option value="Perempuan"
                                    {{ old('jenis_kelamin', $user->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>
                            @error('jenis_kelamin')
                                <div class="prof-error">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="M12 8v4"/>
                                        <circle cx="12" cy="16" r="0.5" fill="currentColor"/>
                                    </svg>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>

                        {{-- Alamat --}}
                        <div class="prof-field">
                            <label for="alamat" class="prof-label">Alamat Lengkap</label>
                            <textarea id="alamat"
                                      name="alamat"
                                      class="prof-textarea @error('alamat') prof-textarea--error @enderror"
                                      rows="2"
                                      placeholder="Masukkan alamat lengkap Anda"
                                      autocomplete="street-address">{{ old('alamat', $user->alamat) }}</textarea>
                            @error('alamat')
                                <div class="prof-error">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="M12 8v4"/>
                                        <circle cx="12" cy="16" r="0.5" fill="currentColor"/>
                                    </svg>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>

                        {{-- Bio --}}
                        <div class="prof-field">
                            <label for="bio" class="prof-label">Tentang Saya</label>
                            <textarea id="bio"
                                      name="bio"
                                      class="prof-textarea @error('bio') prof-textarea--error @enderror"
                                      rows="2"
                                      maxlength="500"
                                      placeholder="Ceritakan sedikit tentang diri Anda"
                                      data-counter-target>{{ old('bio', $user->bio) }}</textarea>
                            <div class="prof-hint-row">
                                <p class="prof-hint" style="margin:0">Maksimal 500 karakter.</p>
                                <span class="prof-counter" id="bioCounter">0 / 500</span>
                            </div>
                            @error('bio')
                                <div class="prof-error">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="M12 8v4"/>
                                        <circle cx="12" cy="16" r="0.5" fill="currentColor"/>
                                    </svg>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>

                        {{-- Actions --}}
                        <div class="prof-actions">

                            <a href="{{ route('pembeli.home') }}" class="prof-btn prof-btn--ghost">
                                Batal
                            </a>

                            <button type="submit" class="prof-btn prof-btn--primary">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                                    <path d="M17 21v-8H7v8"/>
                                    <path d="M7 3v5h8"/>
                                </svg>
                                Simpan Perubahan
                            </button>

                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>

</div>

<script>
    (function () {
        var inputFoto   = document.getElementById('foto_profil');
        var previewFoto = document.getElementById('previewFoto');
        var fotoDefault = document.getElementById('fotoDefault');
        var namaFoto    = document.getElementById('nama-foto');

        if (!inputFoto || !previewFoto) return;

        inputFoto.addEventListener('change', function () {
            var file = this.files[0];

            if (file) {
                if (namaFoto) namaFoto.textContent = file.name;

                var reader = new FileReader();
                reader.onload = function (e) {
                    previewFoto.src = e.target.result;
                    previewFoto.classList.remove('d-none');
                    if (fotoDefault) fotoDefault.classList.add('d-none');
                };
                reader.readAsDataURL(file);
            } else {
                if (namaFoto) namaFoto.textContent = 'Belum ada foto dipilih';
            }
        });
    })();

    (function () {
        var bio     = document.querySelector('[data-counter-target]');
        var counter = document.getElementById('bioCounter');

        if (!bio || !counter) return;

        var max = parseInt(bio.getAttribute('maxlength'), 10) || 500;

        function update() {
            counter.textContent = bio.value.length + ' / ' + max;
        }

        bio.addEventListener('input', update);
        update();
    })();
</script>

@endsection
