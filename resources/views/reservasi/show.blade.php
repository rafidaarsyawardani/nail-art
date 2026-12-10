@extends('layouts.app')

@section('title', 'Detail Reservasi')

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

    $statusPembatalan = [
        'pending' => 'Menunggu Persetujuan',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];

    $warnaPembatalan = [
        'pending' => 'badge-soft-warning',
        'approved' => 'badge-soft-success',
        'rejected' => 'badge-soft-danger',
    ];

    $sisaTagihan = max(
        0,
        $reservasi->total_harga - $reservasi->total_dibayar
    );
@endphp

<div class="{{ in_array($role, ['admin', 'nailist'], true)
    ? 'container-fluid'
    : 'container py-4 reservasi-page' }}">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">
                Detail Reservasi
            </h1>

            <p class="page-description">
                Informasi lengkap reservasi #{{ $reservasi->id }}.
            </p>

        </div>

        <a href="{{ route($routeIndex) }}"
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
                <i class="bi bi-exclamation-circle me-1"></i>
                Tindakan belum dapat diproses.
            </div>

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- Informasi reservasi --}}
    <div class="card mb-4">

        <div class="card-header d-flex flex-wrap
                    justify-content-between align-items-center gap-2">

            <h5 class="mb-0 fw-semibold">
                Informasi Reservasi
            </h5>

            <span class="badge {{ $warnaStatus[$reservasi->status]
                ?? 'badge-soft-secondary' }}">

                {{ $statusReservasi[$reservasi->status]
                    ?? ucfirst($reservasi->status) }}

            </span>

        </div>

        <div class="card-body p-4">

            <div class="row g-4">

                <div class="col-md-6">

                    <div class="row g-3">

                        {{-- Customer --}}
                        <div class="col-sm-5 text-muted">
                            Customer
                        </div>

                        <div class="col-sm-7 fw-medium">

                            {{ $reservasi->user?->name ?? '-' }}

                        </div>

                        {{-- Nailist --}}
                        <div class="col-sm-5 text-muted">
                            Nailist
                        </div>

                        <div class="col-sm-7 fw-medium">

                            {{ $reservasi->nailist?->nama_nailist ?? '-' }}

                        </div>

                        {{-- Tanggal reservasi --}}
                        <div class="col-sm-5 text-muted">
                            Tanggal Reservasi
                        </div>

                        <div class="col-sm-7">

                            <i class="bi bi-calendar3 text-muted me-1"></i>

                            {{ $reservasi->jadwal?->mulai?->format('d/m/Y')
                                ?? '-' }}

                        </div>

                        {{-- Waktu reservasi --}}
                        <div class="col-sm-5 text-muted">
                            Waktu Reservasi
                        </div>

                        <div class="col-sm-7">

                            @if($reservasi->jadwal)

                                <i class="bi bi-clock text-muted me-1"></i>

                                {{ $reservasi->jadwal->mulai->format('H:i') }}
                                -
                                {{ $reservasi->jadwal->selesai->format('H:i') }}

                                WIB

                            @else

                                -

                            @endif

                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="row g-3">

                        {{-- Status reservasi --}}
                        <div class="col-sm-5 text-muted">
                            Status Reservasi
                        </div>

                        <div class="col-sm-7">

                            <span class="badge {{ $warnaStatus[$reservasi->status]
                                ?? 'badge-soft-secondary' }}">

                                {{ $statusReservasi[$reservasi->status]
                                    ?? ucfirst($reservasi->status) }}

                            </span>

                        </div>

                        {{-- Status pembayaran --}}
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

                        {{-- Tanggal pemesanan --}}
                        <div class="col-sm-5 text-muted">
                            Tanggal Pemesanan
                        </div>

                        <div class="col-sm-7">

                            {{ $reservasi->created_at?->format('d/m/Y H:i')
                                ?? '-' }}

                        </div>

                        {{-- Sumber reservasi --}}
                        <div class="col-sm-5 text-muted">
                            Sumber Reservasi
                        </div>

                        <div class="col-sm-7">

                            @if($reservasi->konsultasi_id)

                                <span class="badge badge-soft-info">

                                    <i class="bi bi-chat-dots me-1"></i>
                                    Dari Konsultasi

                                </span>

                            @else

                                <span class="badge badge-soft-secondary">
                                    Reservasi Langsung
                                </span>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Rincian layanan --}}
    <div class="card mb-4">

        <div class="card-header">

            <h5 class="fw-semibold mb-0">
                Rincian Layanan
            </h5>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead>

                        <tr>
                            <th class="text-center">No.</th>
                            <th>Layanan</th>
                            <th>Harga</th>
                            <th>Durasi</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Subtotal</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($reservasi->detail as $d)

                            <tr>

                                <td class="text-center">

                                    {{ $loop->iteration }}

                                </td>

                                <td class="fw-medium">

                                    {{ $d->layanan?->nama_layanan ?? '-' }}

                                </td>

                                <td class="text-nowrap">

                                    Rp{{ number_format(
                                        $d->harga, 0, ',', '.'
                                    ) }}

                                </td>

                                <td class="text-nowrap">

                                    {{ $d->durasi }} menit

                                </td>

                                <td class="text-center">

                                    {{ $d->jumlah }}

                                </td>

                                <td class="text-end fw-medium text-nowrap">

                                    Rp{{ number_format(
                                        $d->subtotal, 0, ',', '.'
                                    ) }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6">

                                    <div class="empty-state">

                                        <i class="bi bi-inbox empty-state-icon"></i>

                                        <h5>Belum Ada Rincian Layanan</h5>

                                        <p class="mb-0">
                                            Rincian layanan belum tersedia.
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                    <tfoot>

                        <tr>

                            <th colspan="5">
                                Total Durasi
                            </th>

                            <th class="text-end text-nowrap">

                                {{ $reservasi->total_durasi }} menit

                            </th>

                        </tr>

                        <tr>

                            <th colspan="5">
                                Total Harga
                            </th>

                            <th class="text-end text-primary text-nowrap">

                                Rp{{ number_format(
                                    $reservasi->total_harga, 0, ',', '.'
                                ) }}

                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>

    </div>

    {{-- Informasi pembayaran --}}
    <div class="card mb-4">

        <div class="card-header d-flex flex-wrap
                    justify-content-between align-items-center gap-2">

            <h5 class="fw-semibold mb-0">
                Informasi Pembayaran
            </h5>

            <span class="badge badge-soft-secondary">

                {{ ucfirst(str_replace(
                    '_', ' ',
                    $reservasi->status_pembayaran ?? '-'
                )) }}

            </span>

        </div>

        <div class="card-body p-4">

            <div class="row g-3">

                {{-- Total tagihan --}}
                <div class="col-md-4">

                    <div class="reservasi-detail-finance">

                        <div class="reservasi-finance-icon">

                            <i class="bi bi-receipt"></i>

                        </div>

                        <div class="reservasi-finance-label">
                            Total Tagihan
                        </div>

                        <div class="reservasi-finance-value">

                            Rp{{ number_format(
                                $reservasi->total_harga, 0, ',', '.'
                            ) }}

                        </div>

                    </div>

                </div>

                {{-- Total dibayar --}}
                <div class="col-md-4">

                    <div class="reservasi-detail-finance">

                        <div class="reservasi-finance-icon">

                            <i class="bi bi-wallet2"></i>

                        </div>

                        <div class="reservasi-finance-label">
                            Total Dibayar
                        </div>

                        <div class="reservasi-finance-value text-success">

                            Rp{{ number_format(
                                $reservasi->total_dibayar, 0, ',', '.'
                            ) }}

                        </div>

                    </div>

                </div>

                {{-- Sisa tagihan --}}
                <div class="col-md-4">

                    <div class="reservasi-detail-finance">

                        <div class="reservasi-finance-icon">

                            <i class="bi bi-credit-card"></i>

                        </div>

                        <div class="reservasi-finance-label">
                            Sisa Tagihan
                        </div>

                        <div class="reservasi-finance-value {{ $sisaTagihan > 0
                            ? 'text-primary'
                            : 'text-success' }}">

                            Rp{{ number_format(
                                $sisaTagihan, 0, ',', '.'
                            ) }}

                        </div>

                    </div>

                </div>

            </div>

            {{-- Navigasi pembayaran --}}
            @if($role === 'customer' || $role === 'admin')

                <div class="d-flex justify-content-end mt-4">

                    @if($role === 'customer')

                        <a href="{{ route('pembayaran.riwayat') }}"
                           class="btn btn-outline-primary">

                            <i class="bi bi-clock-history me-2"></i>
                            Riwayat Pembayaran

                        </a>

                    @elseif($role === 'admin')

                        <a href="{{ route('pembayaran.index') }}"
                           class="btn btn-outline-primary">

                            <i class="bi bi-wallet2 me-2"></i>
                            Kelola Pembayaran

                        </a>

                    @endif

                </div>

            @endif

        </div>

    </div>

    {{-- Informasi konfirmasi --}}
    @if($reservasi->waktu_konfirmasi)

        <div class="card mb-4">

            <div class="card-header">

                <h5 class="fw-semibold mb-0">
                    Informasi Konfirmasi
                </h5>

            </div>

            <div class="card-body p-4">

                <div class="row g-3">

                    {{-- Konfirmator --}}
                    <div class="col-md-4 text-muted">
                        Diproses Oleh
                    </div>

                    <div class="col-md-8 fw-medium">

                        {{ $reservasi->konfirmator?->name ?? '-' }}

                    </div>

                    {{-- Waktu konfirmasi --}}
                    <div class="col-md-4 text-muted">
                        Waktu Konfirmasi
                    </div>

                    <div class="col-md-8">

                        {{ $reservasi->waktu_konfirmasi->format('d/m/Y H:i') }}

                    </div>

                    {{-- Alasan penolakan --}}
                    @if($reservasi->alasan_penolakan)

                        <div class="col-md-4 text-muted">
                            Alasan Penolakan
                        </div>

                        <div class="col-md-8">

                            <div class="alert alert-danger mb-0">

                                {{ $reservasi->alasan_penolakan }}

                            </div>

                        </div>

                    @endif

                    {{-- Perubahan status --}}
                    @if($reservasi->waktu_perubahan_status)

                        <div class="col-md-4 text-muted">
                            Status Terakhir Diubah Oleh
                        </div>

                        <div class="col-md-8">

                            {{ $reservasi->pengubahStatus?->name ?? '-' }}

                        </div>

                        <div class="col-md-4 text-muted">
                            Terakhir Diperbarui
                        </div>

                        <div class="col-md-8">

                            {{ $reservasi->waktu_perubahan_status
                                ->format('d/m/Y H:i') }}

                        </div>

                    @endif

                </div>

            </div>

        </div>

    @endif

    {{-- Riwayat pembatalan --}}
    @if($reservasi->pembatalan->isNotEmpty())

        <div class="card mb-4">

            <div class="card-header">

                <h5 class="fw-semibold mb-0">
                    Riwayat Pengajuan Pembatalan
                </h5>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead>

                            <tr>

                                <th class="text-center">No.</th>
                                <th>Alasan</th>
                                <th>Status</th>
                                <th>Tanggal Pengajuan</th>

                                @if($role === 'admin')

                                    <th class="text-center">Aksi</th>

                                @endif

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($reservasi->pembatalan as $item)

                                <tr>

                                    <td class="text-center">

                                        {{ $loop->iteration }}

                                    </td>

                                    <td>

                                        {{ $item->alasan }}

                                    </td>

                                    <td>

                                        <span class="badge {{ $warnaPembatalan[$item->status]
                                            ?? 'badge-soft-secondary' }}">

                                            {{ $statusPembatalan[$item->status]
                                                ?? ucfirst($item->status) }}

                                        </span>

                                    </td>

                                    <td class="text-nowrap">

                                        {{ $item->created_at?->format('d/m/Y H:i')
                                            ?? '-' }}

                                    </td>

                                    @if($role === 'admin')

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

                                    @endif

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    @endif

    {{-- Tindakan khusus admin --}}
    @if($role === 'admin')

        @if(in_array($reservasi->status, [
            'pending',
            'confirmed',
            'in_progress'
        ], true))

            <div class="card mb-4">

                <div class="card-header">

                    <h5 class="fw-semibold mb-0">
                        Tindakan Reservasi
                    </h5>

                </div>

                <div class="card-body p-4">

                    {{-- Konfirmasi dan penolakan --}}
                    @if($reservasi->status === 'pending')

                        <div class="alert alert-info">

                            <i class="bi bi-info-circle me-2"></i>

                            Periksa informasi reservasi, ketersediaan
                            jadwal, dan pembayaran DP sebelum
                            memberikan konfirmasi.

                        </div>

                        <div class="d-flex flex-wrap
                                    justify-content-end gap-2">

                            <button type="button"
                                    class="btn btn-outline-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalTolak">

                                <i class="bi bi-x-circle me-2"></i>
                                Tolak Reservasi

                            </button>

                            <form action="{{ route('reservasi.konfirmasi', $reservasi->id) }}"
                                  method="POST"
                                  class="m-0"
                                  onsubmit="return confirm('Konfirmasi reservasi ini?')">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="btn btn-success">

                                    <i class="bi bi-check-circle me-2"></i>
                                    Konfirmasi Reservasi

                                </button>

                            </form>

                        </div>

                    {{-- Mulai pengerjaan --}}
                    @elseif($reservasi->status === 'confirmed')

                        <div class="alert alert-info">

                            <i class="bi bi-info-circle me-2"></i>

                            Reservasi telah dikonfirmasi.
                            Perbarui status ketika pengerjaan dimulai.

                        </div>

                        <div class="d-flex justify-content-end">

                            <form action="{{ route('reservasi.mulai', $reservasi->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Mulai pengerjaan reservasi ini?')">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="btn btn-primary">

                                    <i class="bi bi-play-circle me-2"></i>
                                    Mulai Pengerjaan

                                </button>

                            </form>

                        </div>

                    {{-- Selesaikan pengerjaan --}}
                    @elseif($reservasi->status === 'in_progress')

                        <div class="alert alert-info">

                            <i class="bi bi-info-circle me-2"></i>

                            Layanan sedang dikerjakan.
                            Selesaikan reservasi setelah
                            pengerjaan selesai.

                        </div>

                        <div class="d-flex justify-content-end">

                            <form action="{{ route('reservasi.selesai', $reservasi->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Selesaikan pengerjaan reservasi ini?')">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="btn btn-success">

                                    <i class="bi bi-check-circle me-2"></i>
                                    Selesaikan Pengerjaan

                                </button>

                            </form>

                        </div>

                    @endif

                </div>

            </div>

        @endif

    @endif

    {{-- Informasi khusus customer --}}
    @if($role === 'customer')

        @switch($reservasi->status)

            @case('pending')

                <div class="alert alert-info mb-4">

                    <i class="bi bi-info-circle me-2"></i>

                    Reservasi telah diajukan.
                    Silakan menyelesaikan pembayaran DP apabila
                    belum dibayar dan menunggu konfirmasi admin.

                </div>

                @break

            @case('confirmed')

                <div class="alert alert-success mb-4">

                    <i class="bi bi-check-circle me-2"></i>

                    Reservasi telah dikonfirmasi.
                    Silakan datang sesuai jadwal yang ditentukan.

                </div>

                @break

            @case('rejected')

                <div class="alert alert-danger mb-4">

                    <i class="bi bi-exclamation-circle me-2"></i>

                    Mohon maaf, reservasi Anda ditolak.
                    Silakan periksa alasan penolakan.

                </div>

                @break

            @case('in_progress')

                <div class="alert alert-info mb-4">

                    <i class="bi bi-hourglass-split me-2"></i>

                    Layanan Anda sedang dalam pengerjaan.

                </div>

                @break

            @case('completed')

                <div class="alert alert-success mb-4">

                    <i class="bi bi-check-circle me-2"></i>

                    Pengerjaan layanan telah selesai.
                    Terima kasih telah menggunakan layanan kami.

                </div>

                @break

            @case('cancelled')

                <div class="alert alert-secondary mb-4">

                    <i class="bi bi-x-circle me-2"></i>

                    Reservasi telah dibatalkan.

                </div>

                @break

        @endswitch

        {{-- Pengajuan pembatalan --}}
        @if(in_array($reservasi->status, [
            'pending',
            'confirmed'
        ], true))

            <div class="card mb-4">

                <div class="card-header">

                    <h5 class="fw-semibold mb-0">
                        Pembatalan Reservasi
                    </h5>

                </div>

                <div class="card-body p-4">

                    @if(!$reservasi->pembatalan->contains(function ($item) {
                        return in_array($item->status, [
                            'pending',
                            'approved'
                        ], true);
                    }))

                        <p class="text-muted">

                            Jika tidak dapat menghadiri jadwal reservasi,
                            Anda dapat mengajukan pembatalan untuk
                            diperiksa oleh admin.

                        </p>

                        <div class="d-flex justify-content-end">

                            <a href="{{ route('pembatalan.create', $reservasi->id) }}"
                               class="btn btn-outline-danger">

                                <i class="bi bi-x-circle me-2"></i>
                                Ajukan Pembatalan

                            </a>

                        </div>

                    @else

                        <div class="alert alert-warning mb-0">

                            <i class="bi bi-exclamation-triangle me-2"></i>

                            Pengajuan pembatalan sudah tersedia.
                            Silakan menunggu hasil pemeriksaan admin.

                        </div>

                    @endif

                </div>

            </div>

        @endif

    @endif

    {{-- Informasi khusus nailist --}}
    @if($role === 'nailist')

        @switch($reservasi->status)

            @case('pending')

                <div class="alert alert-warning mb-4">

                    <i class="bi bi-hourglass-split me-2"></i>

                    Reservasi ini masih menunggu konfirmasi admin.

                </div>

                @break

            @case('confirmed')

                <div class="alert alert-success mb-4">

                    <i class="bi bi-check-circle me-2"></i>

                    Reservasi telah dikonfirmasi.
                    Persiapkan layanan sesuai jadwal
                    dan rincian reservasi.

                </div>

                @break

            @case('in_progress')

                <div class="alert alert-info mb-4">

                    <i class="bi bi-hourglass-split me-2"></i>

                    Reservasi sedang dalam proses pengerjaan.

                </div>

                @break

            @case('completed')

                <div class="alert alert-success mb-4">

                    <i class="bi bi-check-circle me-2"></i>

                    Pengerjaan reservasi telah selesai.

                </div>

                @break

            @case('rejected')

                <div class="alert alert-danger mb-4">

                    <i class="bi bi-x-circle me-2"></i>

                    Reservasi ini telah ditolak oleh admin.

                </div>

                @break

            @case('cancelled')

                <div class="alert alert-secondary mb-4">

                    <i class="bi bi-x-circle me-2"></i>

                    Reservasi ini telah dibatalkan.

                </div>

                @break

        @endswitch

    @endif

    {{-- Navigasi customer --}}
    @if($role === 'customer')

        <div class="d-flex flex-wrap justify-content-end gap-2 mb-4">

            <a href="{{ route('layanan.index') }}"
               class="btn btn-outline-primary">

                <i class="bi bi-grid me-2"></i>
                Katalog Layanan

            </a>

        </div>

    @endif

</div>

{{-- Modal penolakan reservasi --}}
@if($role === 'admin' && $reservasi->status === 'pending')

    <div class="modal fade"
         id="modalTolak"
         tabindex="-1"
         aria-labelledby="modalTolakLabel"
         aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <form action="{{ route('reservasi.tolak', $reservasi->id) }}"
                      method="POST">

                    @csrf
                    @method('PATCH')

                    <div class="modal-header">

                        <h5 class="modal-title"
                            id="modalTolakLabel">

                            Tolak Reservasi

                        </h5>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Tutup">
                        </button>

                    </div>

                    <div class="modal-body">

                        <div class="alert alert-warning">

                            <i class="bi bi-exclamation-triangle me-1"></i>

                            Pastikan alasan penolakan sudah sesuai
                            sebelum menolak reservasi.

                        </div>

                        <label for="alasan_penolakan"
                               class="form-label">

                            Alasan Penolakan
                            <span class="text-danger">*</span>

                        </label>

                        <textarea name="alasan_penolakan"
                                  id="alasan_penolakan"
                                  class="form-control @error('alasan_penolakan') is-invalid @enderror"
                                  rows="4"
                                  minlength="5"
                                  maxlength="500"
                                  placeholder="Masukkan alasan penolakan reservasi..."
                                  required>{{ old('alasan_penolakan') }}</textarea>

                        @error('alasan_penolakan')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                        <div class="form-text">

                            Alasan penolakan akan ditampilkan
                            kepada customer.

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button"
                                class="btn btn-outline-secondary"
                                data-bs-dismiss="modal">

                            Batal

                        </button>

                        <button type="submit"
                                class="btn btn-danger">

                            <i class="bi bi-x-circle me-2"></i>
                            Tolak Reservasi

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endif

@endsection
