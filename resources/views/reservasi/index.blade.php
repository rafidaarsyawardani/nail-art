@extends('layouts.app')

@section('title', 'Daftar Reservasi')

@section('content')

@php
    $routeIndex = $role === 'nailist'
        ? 'nailist.reservasi.index'
        : 'reservasi.index';

    $statusReservasi = [
        'pending' => 'Menunggu Konfirmasi',
        'confirmed' => 'Dikonfirmasi',
        'in_progress' => 'Sedang Dikerjakan',
        'completed' => 'Selesai',
        'rejected' => 'Ditolak',
        'cancelled' => 'Dibatalkan',
    ];

    $warnaStatus = [
        'pending' => 'badge-soft-warning',
        'confirmed' => 'dashboard-badge-confirmed',
        'in_progress' => 'badge-soft-info',
        'completed' => 'badge-soft-success',
        'rejected' => 'badge-soft-danger',
        'cancelled' => 'badge-soft-secondary',
    ];

    $adaFilter = request()->anyFilled([
        'cari',
        'status',
        'status_pembayaran',
        'tanggal',
        'nailist_id',
    ]);
@endphp

<div class="{{ in_array($role, ['admin', 'nailist'], true)
    ? 'container-fluid'
    : 'container py-4' }}">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">

                @if($role === 'admin')
                    Daftar Reservasi Customer
                @elseif($role === 'nailist')
                    Reservasi Saya
                @else
                    Riwayat Reservasi Saya
                @endif

            </h1>

            <p class="page-description">

                @if($role === 'admin')
                    Kelola dan pantau transaksi reservasi customer.
                @elseif($role === 'nailist')
                    Pantau reservasi dan jadwal pengerjaan Anda.
                @else
                    Pantau status dan riwayat reservasi nail art Anda.
                @endif

            </p>

        </div>

        @if($role === 'customer')

            <a href="{{ route('reservasi.create') }}"
               class="btn btn-primary">

                <i class="bi bi-plus-lg me-2"></i>
                Buat Reservasi

            </a>

        @endif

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

    {{-- Daftar reservasi --}}
    <div class="card">

        <div class="card-body">

            {{-- Informasi tabel --}}
            <div class="d-flex flex-wrap justify-content-between
                        align-items-center gap-3 mb-4">

                <div>

                    <h5 class="fw-semibold mb-1">
                        Daftar Reservasi
                    </h5>

                    <p class="text-muted small mb-0">

                        @if($role === 'admin')
                            Seluruh data reservasi Dear Nails Studio.
                        @elseif($role === 'nailist')
                            Daftar reservasi yang ditugaskan kepada Anda.
                        @else
                            Daftar reservasi yang telah Anda buat.
                        @endif

                    </p>

                </div>

                <span class="badge badge-soft-primary">

                    {{ $data->total() }} reservasi

                </span>

            </div>

            {{-- Pencarian dan filter reservasi --}}
            <form action="{{ route($routeIndex) }}"
                  method="GET"
                  class="mb-4">

                <div class="row g-3">

                    {{-- Pencarian --}}
                    <div class="col-lg-4 col-md-6">

                        <label for="cari" class="form-label">
                            Pencarian
                        </label>

                        <input type="text"
                               id="cari"
                               name="cari"
                               value="{{ $cari }}"
                               class="form-control @error('cari') is-invalid @enderror"
                               maxlength="100"
                               placeholder="{{ $role === 'customer'
                                   ? 'Cari nama nailist...'
                                   : 'Cari customer atau nailist...' }}">

                        @error('cari')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    {{-- Status reservasi --}}
                    <div class="col-lg-4 col-md-6">

                        <label for="status" class="form-label">
                            Status Reservasi
                        </label>

                        <select id="status"
                                name="status"
                                class="form-select @error('status') is-invalid @enderror">

                            <option value="">Semua Status</option>

                            @foreach($statusReservasi as $nilai => $label)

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

                    {{-- Status pembayaran --}}
                    <div class="col-lg-4 col-md-6">

                        <label for="status_pembayaran" class="form-label">
                            Status Pembayaran
                        </label>

                        <select id="status_pembayaran"
                                name="status_pembayaran"
                                class="form-select @error('status_pembayaran') is-invalid @enderror">

                            <option value="">
                                Semua Pembayaran
                            </option>

                            @foreach($daftarStatusPembayaran as $pembayaran)

                                <option value="{{ $pembayaran }}"
                                    @selected($statusPembayaran === $pembayaran)>

                                    {{ ucfirst(str_replace(
                                        '_', ' ', $pembayaran
                                    )) }}

                                </option>

                            @endforeach

                        </select>

                        @error('status_pembayaran')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    {{-- Tanggal reservasi --}}
                    <div class="col-lg-4 col-md-6">

                        <label for="tanggal" class="form-label">
                            Tanggal Reservasi
                        </label>

                        <input type="date"
                               id="tanggal"
                               name="tanggal"
                               value="{{ $tanggal }}"
                               class="form-control @error('tanggal') is-invalid @enderror">

                        @error('tanggal')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    {{-- Filter nailist khusus admin --}}
                    @if($role === 'admin')

                        <div class="col-lg-4 col-md-6">

                            <label for="nailist_id" class="form-label">
                                Nailist
                            </label>

                            <select id="nailist_id"
                                    name="nailist_id"
                                    class="form-select @error('nailist_id') is-invalid @enderror">

                                <option value="">Semua Nailist</option>

                                @foreach($daftarNailist as $n)

                                    <option value="{{ $n->id }}"
                                        @selected($nailistId == $n->id)>

                                        {{ $n->nama_nailist }}

                                    </option>

                                @endforeach

                            </select>

                            @error('nailist_id')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                    @endif

                    {{-- Tombol filter --}}
                    <div class="col-lg-4 col-md-6 d-flex
                                align-items-end gap-2 ms-lg-auto">

                        <button type="submit"
                                class="btn btn-primary flex-grow-1">

                            <i class="bi bi-search me-1"></i>
                            Cari

                        </button>

                        <a href="{{ route($routeIndex) }}"
                           class="btn btn-outline-secondary flex-grow-1">

                            <i class="bi bi-arrow-clockwise me-1"></i>
                            Reset

                        </a>

                    </div>

                </div>

            </form>

            {{-- Tabel reservasi --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th class="text-center">No.</th>

                            @if(in_array($role, ['admin', 'nailist'], true))

                                <th>Customer</th>

                            @endif

                            <th>Nailist</th>
                            <th>Jadwal</th>
                            <th>Total Harga</th>
                            <th class="text-center">Status Reservasi</th>
                            <th class="text-center">Pembayaran</th>
                            <th class="text-center">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($data as $item)

                            <tr>

                                <td class="text-center">

                                    {{ $data->firstItem() + $loop->index }}

                                </td>

                                {{-- Customer --}}
                                @if(in_array($role, ['admin', 'nailist'], true))

                                    <td class="fw-medium">

                                        {{ $item->user?->name ?? '-' }}

                                    </td>

                                @endif

                                {{-- Nailist --}}
                                <td>

                                    {{ $item->nailist?->nama_nailist ?? '-' }}

                                </td>

                                {{-- Jadwal reservasi --}}
                                <td class="text-nowrap">

                                    @if($item->jadwal)

                                        <div class="fw-medium">

                                            <i class="bi bi-calendar3 text-muted me-1"></i>

                                            {{ $item->jadwal->mulai->format('d/m/Y') }}

                                        </div>

                                        <div class="text-muted small mt-1">

                                            <i class="bi bi-clock me-1"></i>

                                            {{ $item->jadwal->mulai->format('H:i') }}
                                            -
                                            {{ $item->jadwal->selesai->format('H:i') }}

                                        </div>

                                    @else

                                        <span class="text-muted">-</span>

                                    @endif

                                </td>

                                {{-- Total harga --}}
                                <td class="fw-medium text-nowrap">

                                    Rp{{ number_format(
                                        $item->total_harga, 0, ',', '.'
                                    ) }}

                                </td>

                                {{-- Status reservasi --}}
                                <td class="text-center">

                                    <span class="badge {{ $warnaStatus[$item->status]
                                        ?? 'badge-soft-secondary' }}">

                                        {{ $statusReservasi[$item->status]
                                            ?? ucfirst(str_replace(
                                                '_', ' ', $item->status ?? '-'
                                            )) }}

                                    </span>

                                </td>

                                {{-- Status pembayaran --}}
                                <td class="text-center">

                                    <span class="badge badge-soft-secondary">

                                        {{ ucfirst(str_replace(
                                            '_', ' ',
                                            $item->status_pembayaran ?? '-'
                                        )) }}

                                    </span>

                                </td>

                                {{-- Tombol aksi --}}
                                <td>

                                    <div class="action-group">

                                        <a href="{{ route(
                                            $role === 'nailist'
                                                ? 'nailist.reservasi.show'
                                                : 'reservasi.show',
                                            $item->id
                                        ) }}"
                                           class="btn btn-outline-primary btn-action"
                                           title="Detail Reservasi"
                                           aria-label="Detail Reservasi">

                                            <i class="bi bi-eye"></i>

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="{{ in_array(
                                    $role, ['admin', 'nailist'], true
                                ) ? 8 : 7 }}">

                                    <div class="empty-state">

                                        <i class="bi bi-calendar-x empty-state-icon"></i>

                                        <h5>

                                            {{ $adaFilter
                                                ? 'Reservasi Tidak Ditemukan'
                                                : 'Belum Ada Reservasi' }}

                                        </h5>

                                        <p class="mb-3">

                                            @if($adaFilter)

                                                Tidak ada reservasi yang
                                                sesuai dengan filter.

                                            @elseif($role === 'nailist')

                                                Belum ada reservasi yang
                                                ditugaskan kepada Anda.

                                            @elseif($role === 'customer')

                                                Anda belum memiliki riwayat
                                                reservasi nail art.

                                            @else

                                                Belum ada transaksi reservasi
                                                customer yang tercatat.

                                            @endif

                                        </p>

                                        @if($adaFilter)

                                            <a href="{{ route($routeIndex) }}"
                                               class="btn btn-outline-primary btn-sm">

                                                <i class="bi bi-arrow-clockwise me-1"></i>
                                                Tampilkan Semua Reservasi

                                            </a>

                                        @elseif($role === 'customer')

                                            <a href="{{ route('reservasi.create') }}"
                                               class="btn btn-primary btn-sm">

                                                <i class="bi bi-plus-lg me-1"></i>
                                                Buat Reservasi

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
            @if($data->hasPages())

                <div class="mt-4">

                    {{ $data->links('pagination::bootstrap-5') }}

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
