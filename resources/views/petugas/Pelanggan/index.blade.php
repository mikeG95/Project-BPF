
@extends('layouts.petugas')

@section('content')

<div class="container-fluid py-3">

    {{-- Header --}}
    <div class="mb-4">
        <h3 class="fw-bold">Data Pelanggan</h3>
        <p class="text-muted">
            Kelola dan lihat informasi pelanggan toko Bangun Jaya.
        </p>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    {{-- Total Pelanggan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex align-items-center">
            <div class="rounded p-3 me-3"
                style="background: #e8f0fe; color: #17365D;">
                <i class="bi bi-people-fill fs-3"></i>
            </div>

            <div>
                <p class="text-muted mb-1">Total Pelanggan</p>
                <h3 class="fw-bold mb-0">
                    {{ $totalPelanggan }}
                </h3>
            </div>
        </div>
    </div>

    {{-- Tabel Pelanggan --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h5 class="fw-bold mb-0">Daftar Pelanggan</h5>

                <form action="{{ route('petugas.pelanggan.index') }}"
                    method="GET"
                    class="d-flex gap-2">

                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari pelanggan..."
                        value="{{ request('search') }}">

                    <button type="submit"
                        class="btn text-white"
                        style="background: #17365D;">
                        <i class="bi bi-search"></i>
                    </button>

                    @if(request('search'))
                    <a href="{{ route('petugas.pelanggan.index') }}"
                        class="btn btn-secondary">
                        Reset
                    </a>
                    @endif
                </form>
            </div>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>Email</th>
                            <th>Nomor Telepon</th>
                            <th>Jenis Kelamin</th>
                            <th>Alamat</th>
                            <th>Tanggal Bergabung</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($pelanggans as $index => $pelanggan)

                        <tr>
                            <td>
                                {{ $pelanggans->firstItem() + $index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $pelanggan->name }}
                            </td>

                            <td>
                                <a href="{{ route('petugas.pelanggan.show', $pelanggan->id) }}"
                                    class="text-decoration-none fw-semibold"
                                    style="color: #17365D;">
                                    {{ $pelanggan->email }}
                                </a>
                            </td>

                            <td>
                                {{ $pelanggan->nomor_telepon ?? '-' }}
                            </td>

                            <td>
                                {{ $pelanggan->jenis_kelamin ?? '-' }}
                            </td>

                            <td style="min-width: 180px;">
                                {{ $pelanggan->alamat ?? '-' }}
                            </td>

                            <td>
                                {{ $pelanggan->created_at
                                    ? $pelanggan->created_at->format('d-m-Y')
                                    : '-' }}
                            </td>

                            {{-- Tombol Detail --}}
                            <td class="text-center">
                                <a href="{{ route('petugas.pelanggan.show', $pelanggan->id) }}"
                                    class="btn btn-sm text-white"
                                    style="background: #17365D; white-space: nowrap;">
                                    <i class="bi bi-eye me-1"></i>
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="8"
                                class="text-center py-4 text-muted">
                                <i class="bi bi-person-x fs-2 d-block mb-2"></i>
                                Belum ada data pelanggan.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">

                <small class="text-muted">
                    Menampilkan
                    {{ $pelanggans->firstItem() ?? 0 }}
                    sampai
                    {{ $pelanggans->lastItem() ?? 0 }}
                    dari
                    {{ $pelanggans->total() }} pelanggan
                </small>

                {{ $pelanggans->links() }}

            </div>

        </div>
    </div>

</div>

@endsection
