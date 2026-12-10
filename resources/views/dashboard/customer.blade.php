@extends('layouts.app')

@section('title', 'Dashboard Customer')

@section('content')

<div class="container customer-dashboard py-4">

    {{-- Judul halaman --}}
    <div class="customer-dashboard-header">

        <h1 class="page-title">
            Dashboard Saya
        </h1>

        <p class="page-description">
            Kelola dan pantau reservasi nail art kamu.
        </p>

    </div>

    {{-- Statistik reservasi --}}
    @php
        $statistik = [
            [
                'judul' => 'Total Reservasi',
                'jumlah' => $totalReservasi,
                'icon' => 'bi-clipboard-check'
            ],
            [
                'judul' => 'Menunggu Konfirmasi',
                'jumlah' => $menungguKonfirmasi,
                'icon' => 'bi-clock-history'
            ],
            [
                'judul' => 'Reservasi Selesai',
                'jumlah' => $reservasiSelesai,
                'icon' => 'bi-check-circle'
            ],
        ];
    @endphp

    {{-- Kartu statistik --}}
    <div class="row g-3 mb-4">

        @foreach($statistik as $item)

            <div class="col-md-4">

                <div class="card customer-card h-100">

                    <div class="card-body customer-stat-body">

                        <div class="dashboard-icon mx-auto mb-3">
                            <i class="bi {{ $item['icon'] }}"></i>
                        </div>

                        <h3 class="dashboard-number mb-2">
                            {{ $item['jumlah'] }}
                        </h3>

                        <div class="dashboard-label">
                            {{ $item['judul'] }}
                        </div>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

    {{-- Banner reservasi --}}
    <div class="card customer-card customer-booking-card mb-4">

        <div class="row g-0 align-items-center">

            <div class="col-md-5">

                <img src="{{ asset('images/login-nail.jpg') }}"
                     class="customer-booking-image"
                     alt="Koleksi nail art Dear Nails Studio">

            </div>

            <div class="col-md-7">

                <div class="card-body customer-booking-content">

                    <p class="customer-booking-label">
                        YOUR BEAUTY MOMENT
                    </p>

                    <h2 class="customer-booking-title mb-3">
                        Your Next Nail Appointment
                    </h2>

                    <p class="customer-booking-description mx-auto mb-4">

                        Pilih layanan favorit, Nailist, dan jadwal
                        yang sesuai dengan keinginanmu.

                    </p>

                    <a href="{{ route('reservasi.create') }}"
                       class="btn btn-primary customer-booking-btn">

                        <i class="bi bi-calendar-plus me-2"></i>
                        Buat Reservasi

                    </a>

                </div>

            </div>

        </div>

    </div>

    {{-- Reservasi terbaru --}}
    <div class="card customer-card mb-4">

        <div class="card-body dashboard-panel-body">

            <div class="d-flex flex-wrap
                        justify-content-between
                        align-items-center gap-3 mb-4">

                <div>

                    <h5 class="fw-semibold mb-1">
                        Reservasi Saya
                    </h5>

                    <p class="text-muted small mb-0">
                        Pantau status reservasi terakhirmu.
                    </p>

                </div>

                <a href="{{ route('reservasi.index') }}"
                   class="btn btn-outline-primary btn-sm">

                    Lihat Semua
                    <i class="bi bi-arrow-right ms-1"></i>

                </a>

            </div>

            <div class="table-responsive">

                <table class="table dashboard-table
                              align-middle text-center mb-0">

                    <thead>

                        <tr>
                            <th>No.</th>
                            <th>Nailist</th>
                            <th>Jadwal</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($reservasiTerbaru as $item)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $item->nailist->nama_nailist }}
                                </td>

                                <td>

                                    <div>
                                        {{ $item->jadwal->mulai->format('d/m/Y') }}
                                    </div>

                                    <small class="text-muted">

                                        {{ $item->jadwal->mulai->format('H:i') }}
                                        -
                                        {{ $item->jadwal->selesai->format('H:i') }}

                                        WIB

                                    </small>

                                </td>

                                <td class="fw-medium">
                                    Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                                </td>

                                <td>

                                    @switch($item->status)

                                        @case('pending')
                                            <span class="badge badge-soft-warning">
                                                Menunggu Konfirmasi
                                            </span>
                                            @break

                                        @case('confirmed')
                                            <span class="badge dashboard-badge-confirmed">
                                                Dikonfirmasi
                                            </span>
                                            @break

                                        @case('in_progress')
                                            <span class="badge badge-soft-info">
                                                Sedang Dikerjakan
                                            </span>
                                            @break

                                        @case('completed')
                                            <span class="badge badge-soft-success">
                                                Selesai
                                            </span>
                                            @break

                                        @case('rejected')
                                            <span class="badge badge-soft-danger">
                                                Ditolak
                                            </span>
                                            @break

                                        @case('cancelled')
                                            <span class="badge badge-soft-secondary">
                                                Dibatalkan
                                            </span>
                                            @break

                                        @default
                                            <span class="badge badge-soft-secondary">
                                                {{ ucfirst($item->status) }}
                                            </span>

                                    @endswitch

                                </td>

                                <td>

                                    <a href="{{ route('reservasi.show', $item->id) }}"
                                       class="btn btn-outline-primary btn-action"
                                       title="Detail Reservasi"
                                       aria-label="Detail Reservasi">

                                        <i class="bi bi-eye"></i>

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6">

                                    <div class="empty-state">

                                        <div class="dashboard-icon mx-auto mb-3">
                                            <i class="bi bi-calendar-x"></i>
                                        </div>

                                        <h5>Belum Ada Reservasi</h5>

                                        <p class="mb-3">
                                            Kamu belum memiliki riwayat reservasi.
                                        </p>

                                        <a href="{{ route('reservasi.create') }}"
                                           class="btn btn-primary btn-sm">

                                            <i class="bi bi-calendar-plus me-1"></i>
                                            Buat Reservasi

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection
