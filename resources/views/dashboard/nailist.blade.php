@extends('layouts.app')

@section('title', 'Dashboard Nailist')

@section('content')

<div class="container-fluid nailist-dashboard">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">
                Dashboard
            </h1>

            <p class="page-description">
                Selamat datang, {{ $nailist->nama_nailist }}!
            </p>

        </div>

        <div class="dashboard-date">

            <i class="bi bi-calendar3 me-2"></i>

            {{ now()->locale('id')->translatedFormat('d F Y') }}

        </div>

    </div>

    {{-- Statistik reservasi --}}
    @php
        $statistik = [
            [
                'judul' => 'Total Reservasi Saya',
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

                <div class="card dashboard-card h-100">

                    <div class="card-body dashboard-stat-body">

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

    {{-- Informasi nailist --}}
    <div class="card dashboard-card nailist-welcome-card mb-4">

        <div class="row g-0 align-items-center">

            <div class="col-md-5">

                <img src="{{ asset('images/guest-nail.jpg') }}"
                     class="nailist-welcome-image"
                     alt="Dear Nails Studio">

            </div>

            <div class="col-md-7">

                <div class="nailist-welcome-content">

                    <p class="nailist-welcome-label">
                        DEAR NAILS STUDIO
                    </p>

                    <h2 class="nailist-welcome-title">
                        Create Beauty at Every Fingertip.
                    </h2>

                    <p class="nailist-welcome-description">

                        Pantau reservasi dan kelola pengerjaan
                        nail art customer dengan mudah.

                    </p>

                    <a href="{{ route('nailist.reservasi.index') }}"
                       class="btn btn-primary px-4 py-2">

                        <i class="bi bi-calendar-check me-2"></i>

                        Lihat Reservasi Saya

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
