@extends('layouts.app')

@section('title', 'Detail Pembatalan')

@section('content')

@php
    $reservasi = $pembatalan->reservasi;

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

    $statusReservasi = [
        'pending' => 'Menunggu Konfirmasi',
        'confirmed' => 'Dikonfirmasi',
        'in_progress' => 'Sedang Dikerjakan',
        'completed' => 'Selesai',
        'rejected' => 'Ditolak',
        'cancelled' => 'Dibatalkan',
    ];

    $warnaReservasi = [
        'pending' => 'badge-soft-warning',
        'confirmed' => 'dashboard-badge-confirmed',
        'in_progress' => 'badge-soft-info',
        'completed' => 'badge-soft-success',
        'rejected' => 'badge-soft-danger',
        'cancelled' => 'badge-soft-secondary',
    ];
@endphp

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">
                Detail Pembatalan
            </h1>

            <p class="page-description">
                Informasi lengkap pengajuan pembatalan
                #{{ $pembatalan->id }}.
            </p>

        </div>

        <a href="{{ route('pembatalan.index') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-2"></i>
            Kembali

        </a>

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
                Pengajuan belum dapat diproses.
            </div>

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- Informasi pengajuan --}}
    <div class="card pembatalan-card mb-4">

        <div class="card-header d-flex flex-wrap
                    justify-content-between align-items-center gap-2">

            <div>

                <h5 class="fw-semibold mb-1">
                    Informasi Pengajuan
                </h5>

                <p class="text-muted small mb-0">
                    Rincian pengajuan pembatalan dari customer.
                </p>

            </div>

            <span class="badge {{ $warnaStatus[$pembatalan->status]
                ?? 'badge-soft-secondary' }}">

                {{ $daftarStatus[$pembatalan->status]
                    ?? ucfirst($pembatalan->status) }}

            </span>

        </div>

        <div class="card-body">

            <div class="row g-4">

                <div class="col-md-6">

                    <div class="row g-3">

                        <div class="col-sm-5 text-muted">
                            ID Pembatalan
                        </div>

                        <div class="col-sm-7 fw-medium">

                            #{{ $pembatalan->id }}

                        </div>

                        <div class="col-sm-5 text-muted">
                            Customer
                        </div>

                        <div class="col-sm-7 fw-medium">

                            {{ $pembatalan->user?->name ?? '-' }}

                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="row g-3">

                        <div class="col-sm-5 text-muted">
                            Status Pengajuan
                        </div>

                        <div class="col-sm-7">

                            <span class="badge {{ $warnaStatus[$pembatalan->status]
                                ?? 'badge-soft-secondary' }}">

                                {{ $daftarStatus[$pembatalan->status]
                                    ?? ucfirst($pembatalan->status) }}

                            </span>

                        </div>

                        <div class="col-sm-5 text-muted">
                            Tanggal Pengajuan
                        </div>

                        <div class="col-sm-7">

                            <i class="bi bi-calendar3 text-muted me-1"></i>

                            {{ $pembatalan->created_at?->format('d/m/Y H:i')
                                ?? '-' }}

                        </div>

                    </div>

                </div>

                {{-- Alasan pembatalan --}}
                <div class="col-12">

                    <div class="pembatalan-reason-box">

                        <div class="pembatalan-reason-title">

                            <i class="bi bi-chat-left-text me-2"></i>
                            Alasan Pembatalan

                        </div>

                        <p class="pembatalan-reason-text">{{ $pembatalan->alasan }}</p>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Informasi reservasi --}}
    <div class="card pembatalan-card mb-4">

        <div class="card-header d-flex flex-wrap
                    justify-content-between align-items-center gap-2">

            <div>

                <h5 class="fw-semibold mb-1">
                    Informasi Reservasi
                </h5>

                <p class="text-muted small mb-0">
                    Reservasi yang diajukan untuk dibatalkan.
                </p>

            </div>

            <a href="{{ route('reservasi.show', $reservasi->id) }}"
               class="btn btn-outline-primary btn-sm">

                <i class="bi bi-eye me-1"></i>
                Detail Reservasi

            </a>

        </div>

        <div class="card-body">

            <div class="row g-4">

                <div class="col-md-6">

                    <div class="row g-3">

                        <div class="col-sm-5 text-muted">
                            ID Reservasi
                        </div>

                        <div class="col-sm-7 fw-medium">

                            #{{ $reservasi->id }}

                        </div>

                        <div class="col-sm-5 text-muted">
                            Nailist
                        </div>

                        <div class="col-sm-7 fw-medium">

                            {{ $reservasi->nailist?->nama_nailist ?? '-' }}

                        </div>

                        <div class="col-sm-5 text-muted">
                            Jadwal Mulai
                        </div>

                        <div class="col-sm-7">

                            {{ $reservasi->jadwal?->mulai?->format('d/m/Y H:i')
                                ?? '-' }}

                        </div>

                        <div class="col-sm-5 text-muted">
                            Jadwal Selesai
                        </div>

                        <div class="col-sm-7">

                            {{ $reservasi->jadwal?->selesai?->format('d/m/Y H:i')
                                ?? '-' }}

                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="row g-3">

                        <div class="col-sm-5 text-muted">
                            Status Reservasi
                        </div>

                        <div class="col-sm-7">

                            <span class="badge {{ $warnaReservasi[$reservasi->status]
                                ?? 'badge-soft-secondary' }}">

                                {{ $statusReservasi[$reservasi->status]
                                    ?? ucfirst($reservasi->status) }}

                            </span>

                        </div>

                        <div class="col-sm-5 text-muted">
                            Status Pembayaran
                        </div>

                        <div class="col-sm-7">

                            <span class="badge badge-soft-secondary">

                                {{ ucfirst(str_replace(
                                    '_',
                                    ' ',
                                    $reservasi->status_pembayaran ?? '-'
                                )) }}

                            </span>

                        </div>

                        <div class="col-sm-5 text-muted">
                            Total Harga
                        </div>

                        <div class="col-sm-7 fw-semibold">

                            Rp{{ number_format(
                                $reservasi->total_harga,
                                0, ',', '.'
                            ) }}

                        </div>

                        <div class="col-sm-5 text-muted">
                            Total Dibayar
                        </div>

                        <div class="col-sm-7 fw-semibold text-success">

                            Rp{{ number_format(
                                $reservasi->total_dibayar,
                                0, ',', '.'
                            ) }}

                        </div>

                    </div>

                </div>

            </div>

            {{-- Informasi pembayaran --}}
            @if($reservasi->total_dibayar > 0)

                <div class="alert alert-warning mt-4 mb-0">

                    <i class="bi bi-exclamation-triangle me-2"></i>

                    Reservasi ini memiliki pembayaran yang sudah
                    tercatat. Persetujuan pembatalan tidak secara
                    otomatis mengembalikan dana customer.

                </div>

            @endif

        </div>

    </div>

    {{-- Informasi keputusan admin --}}
    @if($pembatalan->status !== 'pending')

        <div class="card pembatalan-card mb-4">

            <div class="card-header">

                <h5 class="fw-semibold mb-1">
                    Informasi Keputusan
                </h5>

                <p class="text-muted small mb-0">
                    Riwayat pemrosesan pengajuan pembatalan.
                </p>

            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-4 text-muted">
                        Diproses Oleh
                    </div>

                    <div class="col-md-8 fw-medium">

                        {{ $pembatalan->admin?->name ?? '-' }}

                    </div>

                    <div class="col-md-4 text-muted">
                        Waktu Pemrosesan
                    </div>

                    <div class="col-md-8">

                        {{ $pembatalan->confirmed_at
                            ? \Illuminate\Support\Carbon::parse(
                                $pembatalan->confirmed_at
                            )->format('d/m/Y H:i')
                            : '-' }}

                    </div>

                    <div class="col-md-4 text-muted">
                        Keputusan
                    </div>

                    <div class="col-md-8">

                        <span class="badge {{ $warnaStatus[$pembatalan->status]
                            ?? 'badge-soft-secondary' }}">

                            {{ $daftarStatus[$pembatalan->status]
                                ?? ucfirst($pembatalan->status) }}

                        </span>

                    </div>

                </div>

                @if($pembatalan->status === 'approved')

                    <div class="alert alert-success mt-4 mb-0">

                        <i class="bi bi-check-circle me-2"></i>

                        Pengajuan pembatalan telah disetujui.
                        Status reservasi telah berubah menjadi dibatalkan.

                    </div>

                @elseif($pembatalan->status === 'rejected')

                    <div class="alert alert-danger mt-4 mb-0">

                        <i class="bi bi-x-circle me-2"></i>

                        Pengajuan pembatalan telah ditolak.
                        Status reservasi tidak diubah oleh
                        keputusan pembatalan ini.

                    </div>

                @endif

            </div>

        </div>

    @endif

    {{-- Tindakan pembatalan --}}
    @if($pembatalan->status === 'pending')

        <div class="card pembatalan-card mb-4">

            <div class="card-header">

                <h5 class="fw-semibold mb-1">
                    Tindakan Pembatalan
                </h5>

                <p class="text-muted small mb-0">
                    Tentukan keputusan terhadap pengajuan customer.
                </p>

            </div>

            <div class="card-body">

                @if(in_array($reservasi->status, [
                    'pending',
                    'confirmed'
                ], true))

                    <div class="pembatalan-notice">

                        <div class="pembatalan-notice-icon">

                            <i class="bi bi-info-circle"></i>

                        </div>

                        <div>

                            <h6>Persetujuan Pembatalan</h6>

                            <p>

                                Jika pengajuan disetujui, status
                                reservasi akan berubah menjadi
                                dibatalkan. Jadwal nailist dapat
                                tersedia kembali apabila memenuhi
                                ketentuan ketersediaan.

                            </p>

                        </div>

                    </div>

                @else

                    <div class="alert alert-warning mb-0">

                        <i class="bi bi-exclamation-triangle me-2"></i>

                        Status reservasi saat ini tidak memungkinkan
                        pembatalan untuk disetujui.

                    </div>

                @endif

                <div class="master-form-actions">

                    {{-- Tolak pembatalan --}}
                    <form action="{{ route('pembatalan.reject', $pembatalan->id) }}"
                          method="POST"
                          class="m-0"
                          onsubmit="return confirm('Apakah kamu yakin ingin menolak pembatalan ini?')">

                        @csrf

                        <button type="submit"
                                class="btn btn-outline-danger">

                            <i class="bi bi-x-circle me-2"></i>
                            Tolak Pembatalan

                        </button>

                    </form>

                    {{-- Setujui pembatalan --}}
                    <form action="{{ route('pembatalan.approve', $pembatalan->id) }}"
                          method="POST"
                          class="m-0"
                          onsubmit="return confirm('Apakah kamu yakin ingin menyetujui pembatalan ini?')">

                        @csrf

                        <button type="submit"
                                class="btn btn-success"
                                @disabled(!in_array($reservasi->status, [
                                    'pending',
                                    'confirmed'
                                ], true))>

                            <i class="bi bi-check-circle me-2"></i>
                            Setujui Pembatalan

                        </button>

                    </form>

                </div>

            </div>

        </div>

    @endif

</div>

@endsection
