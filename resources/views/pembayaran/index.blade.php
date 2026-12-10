@extends('layouts.app')

@section('title', 'Pengelolaan Pembayaran')

@section('content')

@php
    $adaFilter = request()->filled('cari');

    $daftarMetode = [
        'tunai' => 'Tunai',
        'qris' => 'QRIS',
        'transfer_bank' => 'Transfer Bank',
    ];
@endphp

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>
            <h1 class="page-title">
                Pengelolaan Pembayaran
            </h1>

            <p class="page-description">
                Kelola verifikasi pembayaran DP dan pencatatan pelunasan customer.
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

            <div class="fw-semibold mb-2">
                Pembayaran belum dapat diproses.
            </div>

            <ul class="mb-0">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif

    {{-- Pencarian pembayaran --}}
    <div class="card mb-4">

        <div class="card-body">

            <form action="{{ route('pembayaran.index') }}"
                  method="GET">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-6 col-md-8">

                        <label for="cari" class="form-label">
                            Cari Pembayaran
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

                    <div class="col-lg-4 col-md-4">

                        <div class="d-flex gap-2">

                            <button type="submit"
                                    class="btn btn-primary">

                                <i class="bi bi-search me-1"></i>
                                Cari

                            </button>

                            <a href="{{ route('pembayaran.index') }}"
                               class="btn btn-outline-secondary">

                                <i class="bi bi-arrow-clockwise me-1"></i>
                                Reset

                            </a>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- Pengajuan pembayaran DP --}}
    <div class="card mb-4">

        <div class="card-header d-flex flex-wrap
                    justify-content-between align-items-center gap-2">

            <div>

                <h5 class="fw-semibold mb-1">
                    Pengajuan Pembayaran DP
                </h5>

                <p class="text-muted small mb-0">
                    Periksa dan verifikasi pembayaran uang muka customer.
                </p>

            </div>

            <span class="badge badge-soft-warning">

                {{ $pengajuanDp->total() }} pengajuan

            </span>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead>

                        <tr>
                            <th class="text-center">No.</th>
                            <th>Customer</th>
                            <th>Reservasi</th>
                            <th>Nominal DP</th>
                            <th>Metode</th>
                            <th class="text-center">Bukti Pembayaran</th>
                            <th class="text-center">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($pengajuanDp as $item)

                            <tr>

                                <td class="text-center">

                                    {{ $pengajuanDp->firstItem() + $loop->index }}

                                </td>

                                <td class="fw-medium">

                                    {{ $item->user?->name ?? '-' }}

                                </td>

                                <td>

                                    <a href="{{ route('reservasi.show', $item->reservasi_id) }}"
                                       class="text-decoration-none fw-medium">

                                        #{{ $item->reservasi_id }}

                                    </a>

                                </td>

                                <td class="fw-semibold text-nowrap">

                                    Rp{{ number_format(
                                        $item->nominal, 0, ',', '.'
                                    ) }}

                                </td>

                                <td>

                                    <span class="badge badge-soft-secondary">

                                        {{ $daftarMetode[$item->metode_pembayaran]
                                            ?? '-' }}

                                    </span>

                                </td>

                                {{-- Bukti pembayaran --}}
                                <td class="text-center">

                                    @if($item->bukti_pembayaran)

                                        <a href="{{ asset('storage/' . $item->bukti_pembayaran) }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="btn btn-outline-primary btn-sm text-nowrap">

                                            <i class="bi bi-image me-1"></i>
                                            Lihat Bukti

                                        </a>

                                    @else

                                        <span class="text-muted">
                                            -
                                        </span>

                                    @endif

                                </td>

                                {{-- Verifikasi pembayaran --}}
                                <td class="text-center">

                                    <form action="{{ route('pembayaran.verifikasi-dp', $item->id) }}"
                                          method="POST"
                                          class="m-0"
                                          onsubmit="return confirm('Verifikasi pembayaran DP ini?')">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-success btn-sm text-nowrap">

                                            <i class="bi bi-check-circle me-1"></i>
                                            Verifikasi

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7">

                                    <div class="empty-state">

                                        <i class="bi bi-wallet2 empty-state-icon"></i>

                                        <h5>

                                            {{ $adaFilter
                                                ? 'Pengajuan DP Tidak Ditemukan'
                                                : 'Belum Ada Pengajuan DP' }}

                                        </h5>

                                        <p class="mb-0">

                                            @if($adaFilter)

                                                Tidak ada pengajuan DP
                                                yang sesuai dengan pencarian.

                                            @else

                                                Belum ada pembayaran DP
                                                yang menunggu verifikasi.

                                            @endif

                                        </p>

                                        @if($adaFilter)

                                            <a href="{{ route('pembayaran.index') }}"
                                               class="btn btn-outline-primary btn-sm mt-3">

                                                <i class="bi bi-arrow-clockwise me-1"></i>
                                                Tampilkan Semua

                                            </a>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination pengajuan DP --}}
            @if($pengajuanDp->hasPages())

                <div class="mt-4">

                    {{ $pengajuanDp->links('pagination::bootstrap-5') }}

                </div>

            @endif

        </div>

    </div>

    {{-- Pencatatan pelunasan --}}
    <div class="card mb-4">

        <div class="card-header d-flex flex-wrap
                    justify-content-between align-items-center gap-2">

            <div>

                <h5 class="fw-semibold mb-1">
                    Pencatatan Pelunasan
                </h5>

                <p class="text-muted small mb-0">
                    Catat pembayaran sisa tagihan reservasi customer.
                </p>

            </div>

            <span class="badge badge-soft-primary">

                {{ $reservasiBelumLunas->total() }} reservasi

            </span>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead>

                        <tr>
                            <th class="text-center">No.</th>
                            <th>Customer</th>
                            <th>Reservasi</th>
                            <th>Total Harga</th>
                            <th>Sudah Dibayar</th>
                            <th>Sisa Tagihan</th>
                            <th>Metode Pelunasan</th>
                            <th class="text-center">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($reservasiBelumLunas as $reservasi)

                            <tr>

                                <td class="text-center">

                                    {{ $reservasiBelumLunas->firstItem() + $loop->index }}

                                </td>

                                <td class="fw-medium">

                                    {{ $reservasi->user?->name ?? '-' }}

                                </td>

                                <td>

                                    <a href="{{ route('reservasi.show', $reservasi->id) }}"
                                       class="text-decoration-none fw-medium">

                                        #{{ $reservasi->id }}

                                    </a>

                                </td>

                                <td class="text-nowrap">

                                    Rp{{ number_format(
                                        $reservasi->total_harga,
                                        0, ',', '.'
                                    ) }}

                                </td>

                                <td class="text-success text-nowrap">

                                    Rp{{ number_format(
                                        $reservasi->total_dibayar,
                                        0, ',', '.'
                                    ) }}

                                </td>

                                <td class="fw-semibold text-primary text-nowrap">

                                    Rp{{ number_format(
                                        max(
                                            0,
                                            $reservasi->total_harga -
                                            $reservasi->total_dibayar
                                        ),
                                        0, ',', '.'
                                    ) }}

                                </td>

                                {{-- Metode pelunasan --}}
                                <td>

                                    <form id="form-pelunasan-{{ $reservasi->id }}"
                                          action="{{ route('pembayaran.pelunasan', $reservasi->id) }}"
                                          method="POST"
                                          class="m-0"
                                          onsubmit="return confirm('Catat pelunasan reservasi ini?')">

                                        @csrf

                                        <select name="metode_pembayaran"
                                                class="form-select form-select-sm pembayaran-metode-select"
                                                aria-label="Metode pelunasan reservasi {{ $reservasi->id }}"
                                                required>

                                            <option value="">
                                                Pilih Metode
                                            </option>

                                            @foreach($daftarMetode as $nilai => $label)

                                                <option value="{{ $nilai }}">
                                                    {{ $label }}
                                                </option>

                                            @endforeach

                                        </select>

                                    </form>

                                </td>

                                {{-- Catat pelunasan --}}
                                <td class="text-center">

                                    <button type="submit"
                                            form="form-pelunasan-{{ $reservasi->id }}"
                                            class="btn btn-primary btn-sm text-nowrap">

                                        <i class="bi bi-check-circle me-1"></i>
                                        Catat Pelunasan

                                    </button>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8">

                                    <div class="empty-state">

                                        <i class="bi bi-receipt empty-state-icon"></i>

                                        <h5>

                                            {{ $adaFilter
                                                ? 'Tagihan Tidak Ditemukan'
                                                : 'Belum Ada Tagihan Pelunasan' }}

                                        </h5>

                                        <p class="mb-0">

                                            @if($adaFilter)

                                                Tidak ada tagihan pelunasan
                                                yang sesuai dengan pencarian.

                                            @else

                                                Belum ada reservasi
                                                yang menunggu pelunasan.

                                            @endif

                                        </p>

                                        @if($adaFilter)

                                            <a href="{{ route('pembayaran.index') }}"
                                               class="btn btn-outline-primary btn-sm mt-3">

                                                <i class="bi bi-arrow-clockwise me-1"></i>
                                                Tampilkan Semua

                                            </a>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination pelunasan --}}
            @if($reservasiBelumLunas->hasPages())

                <div class="mt-4">

                    {{ $reservasiBelumLunas->links('pagination::bootstrap-5') }}

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
