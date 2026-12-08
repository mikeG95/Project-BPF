
@extends('layouts.petugas')

@section('content')

<div class="container-fluid py-3">

    {{-- Tombol kembali --}}
    <div class="mb-4">
        <a href="{{ route('petugas.pelanggan.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Data Pelanggan
        </a>
    </div>

    {{-- Header --}}
    <div class="mb-4">
        <h3 class="fw-bold">Detail Pelanggan</h3>
        <p class="text-muted">
            Informasi lengkap akun pelanggan toko Bangun Jaya.
        </p>
    </div>

    {{-- Profil utama --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <div class="d-flex align-items-center flex-wrap gap-4">

                {{-- Foto profil --}}
                @if($pelanggan->foto_profil)
                    <img src="{{ asset('storage/' . $pelanggan->foto_profil) }}"
                         alt="Foto Profil"
                         class="rounded-circle"
                         style="width: 110px; height: 110px; object-fit: cover;">
                @else
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width: 110px; height: 110px; background: #e8f0fe; color: #17365D;">
                        <i class="bi bi-person-fill" style="font-size: 55px;"></i>
                    </div>
                @endif

                <div>
                    <h4 class="fw-bold mb-2">
                        {{ $pelanggan->name }}
                    </h4>

                    <p class="text-muted mb-2">
                        <i class="bi bi-envelope me-2"></i>
                        {{ $pelanggan->email }}
                    </p>

                    <span class="badge rounded-pill"
                          style="background: #e8f0fe; color: #17365D;">
                        Pelanggan
                    </span>
                </div>

            </div>

        </div>
    </div>

    {{-- Informasi pelanggan --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-person-lines-fill me-2"></i>
                Informasi Pribadi
            </h5>
        </div>

        <div class="card-body p-4">

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="text-muted small mb-1">
                        Nama Lengkap
                    </label>
                    <p class="fw-semibold">
                        {{ $pelanggan->name }}
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small mb-1">
                        Email
                    </label>
                    <p class="fw-semibold">
                        {{ $pelanggan->email }}
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small mb-1">
                        Nomor Telepon
                    </label>
                    <p class="fw-semibold">
                        {{ $pelanggan->nomor_telepon ?? '-' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small mb-1">
                        Jenis Kelamin
                    </label>
                    <p class="fw-semibold">
                        {{ $pelanggan->jenis_kelamin ?? '-' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small mb-1">
                        Tanggal Lahir
                    </label>
                    <p class="fw-semibold">
                        {{ $pelanggan->tanggal_lahir
                            ? \Carbon\Carbon::parse($pelanggan->tanggal_lahir)->format('d-m-Y')
                            : '-' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small mb-1">
                        Tanggal Bergabung
                    </label>
                    <p class="fw-semibold">
                        {{ $pelanggan->created_at
                            ? $pelanggan->created_at->format('d-m-Y')
                            : '-' }}
                    </p>
                </div>

                <div class="col-12">
                    <label class="text-muted small mb-1">
                        Alamat
                    </label>
                    <p class="fw-semibold">
                        {{ $pelanggan->alamat ?? '-' }}
                    </p>
                </div>

                <div class="col-12">
                    <label class="text-muted small mb-1">
                        Bio
                    </label>
                    <p class="fw-semibold">
                        {{ $pelanggan->bio ?? '-' }}
                    </p>
                </div>

            </div>

        </div>
    </div>

</div>

@endsection
