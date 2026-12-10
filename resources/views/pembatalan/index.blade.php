@extends('layouts.app')

@section('title', 'Pembatalan Reservasi')

@section('content')

@php
    $daftarStatus = [
        'pending' => 'Menunggu Persetujuan',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];

    $warnaStatus = [
        'pending' => 'badge-soft-warning',
        'approved' => 'badge-soft-success',
        'rejected' => 'badge-soft-danger',
    ];

    $adaFilter = request()->anyFilled([
        'cari',
        'status',
        'tanggal',
    ]);
@endphp

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">
                Pembatalan Reservasi
            </h1>

            <p class="page-description">
                Kelola pengajuan pembatalan reservasi dari customer.
            </p>

        </div>

    </div>

    {{-- Notifikasi berhasil --}}
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            <i class="bi bi-check-circle me-2"></i>

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Tutup">
            </button>

        </div>

    @endif

    {{-- Notifikasi gagal --}}
    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show">

            <i class="bi bi-exclamation-circle me-2"></i>

            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Tutup">
            </button>

        </div>

    @endif

    {{-- Validasi --}}
    @if($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- Daftar pengajuan pembatalan --}}
    <div class="card mb-4">

        <div class="card-header d-flex flex-wrap
                    justify-content-between align-items-center gap-2">

            <div>

                <h5 class="fw-semibold mb-1">
                    Daftar Pengajuan Pembatalan
                </h5>

                <p class="text-muted small mb-0">
                    Periksa dan proses pengajuan pembatalan reservasi.
                </p>

            </div>

            <span class="badge badge-soft-primary">

                {{ $pembatalan->total() }} pengajuan

            </span>

        </div>

        <div class="card-body">

            {{-- Filter pembatalan --}}
            <form action="{{ route('pembatalan.index') }}"
                  method="GET"
                  class="mb-4">

                <div class="row g-3 align-items-end">

                    {{-- Pencarian --}}
                    <div class="col-xl-4 col-md-6">

                        <label for="cari" class="form-label">
                            Cari Pengajuan
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-search"></i>
                            </span>

                            <input type="search"
                                   name="cari"
                                   id="cari"
                                   class="form-control @error('cari') is-invalid @enderror"
                                   value="{{ $cari }}"
                                   maxlength="100"
                                   placeholder="Nama customer atau ID reservasi">

                            @error('cari')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                    </div>

                    {{-- Filter status --}}
                    <div class="col-xl-3 col-md-6">

                        <label for="status" class="form-label">
                            Status Pembatalan
                        </label>

                        <select name="status"
                                id="status"
                                class="form-select @error('status') is-invalid @enderror">

                            <option value="">
                                Semua Status
                            </option>

                            @foreach($daftarStatus as $nilai => $label)

                                <option value="{{ $nilai }}"
                                    @selected($status === $nilai)>

                                    {{ $label }}

                                </option>

                            @endforeach

                        </select>

                        @error('status')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    {{-- Filter tanggal --}}
                    <div class="col-xl-3 col-md-6">

                        <label for="tanggal" class="form-label">
                            Tanggal Pengajuan
                        </label>

                        <input type="date"
                               name="tanggal"
                               id="tanggal"
                               class="form-control @error('tanggal') is-invalid @enderror"
                               value="{{ $tanggal }}">

                        @error('tanggal')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    {{-- Tombol filter --}}
                    <div class="col-xl-2 col-md-6">

                        <div class="d-flex gap-2">

                            <button type="submit"
                                    class="btn btn-primary flex-fill text-nowrap">

                                <i class="bi bi-funnel me-1"></i>
                                Filter

                            </button>

                            <a href="{{ route('pembatalan.index') }}"
                               class="btn btn-outline-secondary flex-fill text-nowrap">

                                Reset

                            </a>

                        </div>

                    </div>

                </div>

            </form>

            {{-- Tabel pembatalan --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead>

                        <tr>
                            <th class="text-center">No.</th>
                            <th>ID Reservasi</th>
                            <th>Customer</th>
                            <th>Alasan Pembatalan</th>
                            <th>Status</th>
                            <th>Tanggal Pengajuan</th>
                            <th class="text-center">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($pembatalan as $item)

                            <tr>

                                {{-- Nomor --}}
                                <td class="text-center">

                                    {{ $pembatalan->firstItem() + $loop->index }}

                                </td>

                                {{-- ID reservasi --}}
                                <td>

                                    <a href="{{ route('reservasi.show', $item->reservasi_id) }}"
                                       class="fw-medium text-decoration-none">

                                        #{{ $item->reservasi_id }}

                                    </a>

                                </td>

                                {{-- Customer --}}
                                <td class="fw-medium">

                                    {{ $item->user?->name ?? '-' }}

                                </td>

                                {{-- Alasan pembatalan --}}
                                <td>

                                    <div class="pembatalan-alasan"
                                         title="{{ $item->alasan }}">

                                        {{ \Illuminate\Support\Str::limit(
                                            $item->alasan, 80
                                        ) }}

                                    </div>

                                </td>

                                {{-- Status pembatalan --}}
                                <td>

                                    <span class="badge {{ $warnaStatus[$item->status]
                                        ?? 'badge-soft-secondary' }}">

                                        {{ $daftarStatus[$item->status]
                                            ?? ucfirst($item->status) }}

                                    </span>

                                </td>

                                {{-- Tanggal pengajuan --}}
                                <td class="text-nowrap">

                                    {{ $item->created_at?->format('d/m/Y H:i')
                                        ?? '-' }}

                                </td>

                                {{-- Tombol aksi --}}
                                <td>

                                    <div class="action-group">

                                        <a href="{{ route('pembatalan.show', $item->id) }}"
                                           class="btn btn-outline-primary btn-action"
                                           title="Detail Pembatalan"
                                           aria-label="Detail Pembatalan">

                                            <i class="bi bi-eye"></i>

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7">

                                    <div class="empty-state">

                                        <i class="bi bi-calendar-x empty-state-icon"></i>

                                        <h5>

                                            {{ $adaFilter
                                                ? 'Pengajuan Tidak Ditemukan'
                                                : 'Belum Ada Pengajuan Pembatalan' }}

                                        </h5>

                                        <p class="mb-0">

                                            @if($adaFilter)

                                                Tidak ada pengajuan pembatalan
                                                yang sesuai dengan filter.

                                            @else

                                                Pengajuan pembatalan reservasi
                                                dari customer akan muncul di sini.

                                            @endif

                                        </p>

                                        @if($adaFilter)

                                            <a href="{{ route('pembatalan.index') }}"
                                               class="btn btn-outline-primary btn-sm mt-3">

                                                <i class="bi bi-arrow-clockwise me-1"></i>
                                                Tampilkan Semua Pengajuan

                                            </a>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            @if($pembatalan->hasPages())

                <div class="mt-4">

                    {{ $pembatalan->links('pagination::bootstrap-5') }}

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
