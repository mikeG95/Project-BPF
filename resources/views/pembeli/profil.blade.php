
@extends('layouts.pembeli')

@section('content')

<div class="container py-4">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold">Profil Saya</h3>
        <p class="text-muted">
            Kelola informasi akun dan data pribadi Anda.
        </p>
    </div>

    <!-- NOTIFIKASI BERHASIL -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-1"></i>
            {{ session('success') }}

            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- NOTIFIKASI VALIDASI -->
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        <!-- INFORMASI AKUN -->
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body text-center p-4">

                    <!-- FOTO PROFIL -->
                    <div class="mb-3">

                        @if($user->foto_profil)

                            <img
                                id="previewFoto"
                                src="{{ asset('storage/' . $user->foto_profil) }}"
                                alt="Foto Profil"
                                class="rounded-circle shadow-sm"
                                style="width: 130px; height: 130px; object-fit: cover;"
                            >

                        @else

                            <div id="fotoDefault"
                                class="rounded-circle bg-primary-subtle text-primary
                                d-inline-flex align-items-center justify-content-center"
                                style="width: 130px; height: 130px;">

                                <i class="bi bi-person-fill"
                                    style="font-size: 65px;"></i>

                            </div>

                            <img
                                id="previewFoto"
                                src=""
                                alt="Preview Foto Profil"
                                class="rounded-circle shadow-sm d-none"
                                style="width: 130px; height: 130px; object-fit: cover;"
                            >

                        @endif

                    </div>

                    <!-- TOMBOL UPLOAD FOTO -->
                    <div class="mb-3">

                        <label for="foto_profil"
                            class="btn btn-outline-primary btn-sm">

                            <i class="bi bi-camera me-1"></i>
                            Upload Foto Profil

                        </label>

                        <div id="nama-foto"
                            class="small text-muted mt-2">

                            Belum ada foto dipilih

                        </div>

                        <small class="text-muted d-block mt-1">
                            JPG, JPEG, PNG, WEBP
                            <br>
                            Maksimal 2 MB
                        </small>

                    </div>

                    <hr>

                    <h5 class="fw-bold mb-1">
                        {{ $user->name }}
                    </h5>

                    <p class="text-muted mb-3">
                        {{ $user->email }}
                    </p>

                    <span class="badge bg-primary-subtle text-primary px-3 py-2">
                        <i class="bi bi-person-check me-1"></i>
                        Pembeli
                    </span>

                    <hr>

                    <div class="text-start">

                        <small class="text-muted">
                            Bergabung sejak
                        </small>

                        <p class="fw-semibold mb-0">
                            {{ $user->created_at?->format('d F Y') ?? '-' }}
                        </p>

                    </div>

                </div>
            </div>

        </div>

        <!-- FORM EDIT PROFIL -->
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header bg-white border-0 pt-4 px-4">

                    <h5 class="fw-bold mb-1">
                        Informasi Pribadi
                    </h5>

                    <p class="text-muted small">
                        Perbarui informasi akun Anda di bawah ini.
                    </p>

                </div>

                <div class="card-body p-4">

                    <form
                        action="{{ route('pembeli.profil.update') }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >

                        @csrf
                        @method('PUT')

                        <!-- INPUT FOTO PROFIL -->
                        <input
                            type="file"
                            name="foto_profil"
                            id="foto_profil"
                            class="d-none"
                            accept="image/jpeg,image/png,image/webp"
                        >

                        <!-- NAMA -->
                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="{{ old('name', $user->name) }}"
                                required
                            >

                        </div>

                        <!-- EMAIL -->
                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Email
                            </label>

                            <input
                                type="email"
                                class="form-control bg-light"
                                value="{{ $user->email }}"
                                disabled
                            >

                            <small class="text-muted">
                                Email tidak dapat diubah melalui halaman ini.
                            </small>

                        </div>

                        <div class="row">

                            <!-- TANGGAL LAHIR -->
                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Tanggal Lahir
                                </label>

                                <input
                                    type="date"
                                    name="tanggal_lahir"
                                    class="form-control"
                                    value="{{ old('tanggal_lahir', $user->tanggal_lahir) }}"
                                >

                            </div>

                            <!-- NOMOR TELEPON -->
                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Nomor Telepon
                                </label>

                                <input
                                    type="text"
                                    name="nomor_telepon"
                                    class="form-control"
                                    value="{{ old('nomor_telepon', $user->nomor_telepon) }}"
                                    placeholder="Contoh: 081234567890"
                                >

                            </div>

                        </div>

                        <!-- JENIS KELAMIN -->
                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Jenis Kelamin
                            </label>

                            <select name="jenis_kelamin" class="form-select">

                                <option value="">
                                    Pilih jenis kelamin
                                </option>

                                <option value="Laki-laki"
                                    {{ old('jenis_kelamin', $user->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>

                                <option value="Perempuan"
                                    {{ old('jenis_kelamin', $user->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>

                            </select>

                        </div>

                        <!-- ALAMAT -->
                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Alamat Lengkap
                            </label>

                            <textarea
                                name="alamat"
                                class="form-control"
                                rows="3"
                                placeholder="Masukkan alamat lengkap Anda"
                            >{{ old('alamat', $user->alamat) }}</textarea>

                        </div>

                        <!-- BIO -->
                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Tentang Saya
                            </label>

                            <textarea
                                name="bio"
                                class="form-control"
                                rows="3"
                                maxlength="500"
                                placeholder="Ceritakan sedikit tentang diri Anda"
                            >{{ old('bio', $user->bio) }}</textarea>

                            <small class="text-muted">
                                Maksimal 500 karakter.
                            </small>

                        </div>

                        <!-- TOMBOL -->
                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('pembeli.home') }}"
                                class="btn btn-light border">

                                Batal

                            </a>

                            <button type="submit" class="btn btn-primary">

                                <i class="bi bi-save me-1"></i>
                                Simpan Perubahan

                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>
</div>

<!-- SCRIPT PREVIEW FOTO -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const inputFoto = document.getElementById('foto_profil');
        const previewFoto = document.getElementById('previewFoto');
        const fotoDefault = document.getElementById('fotoDefault');
        const namaFoto = document.getElementById('nama-foto');

        inputFoto.addEventListener('change', function () {

            const file = this.files[0];

            if (file) {

                namaFoto.textContent = file.name;

                const reader = new FileReader();

                reader.onload = function (e) {

                    previewFoto.src = e.target.result;
                    previewFoto.classList.remove('d-none');

                    if (fotoDefault) {
                        fotoDefault.classList.add('d-none');
                    }

                };

                reader.readAsDataURL(file);

            } else {

                namaFoto.textContent = 'Belum ada foto dipilih';

            }

        });

    });
</script>

@endsection
