@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

<div class="landing-page">

    {{-- Hero --}}
    <section class="hero-section">

        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-lg-6">

                    <p class="section-label">
                        WELCOME TO DEAR NAILS
                    </p>

                    <h1 class="hero-title">
                        Beautiful Nails,<br>
                        Beautiful You.
                    </h1>

                    <p class="hero-description">
                        Ekspresikan kecantikan dan kepribadianmu
                        melalui desain kuku yang istimewa.
                        Temukan layanan nail art sesuai gaya
                        dan kebutuhanmu.
                    </p>

                    <div class="hero-actions">

                        <a href="{{ auth()->check()
                            ? route('reservasi.create')
                            : route('login') }}"
                           class="btn btn-primary">

                            Reservasi Sekarang

                            <i class="bi bi-arrow-right ms-2"></i>

                        </a>

                        <a href="{{ route('layanan.index') }}"
                           class="btn btn-outline-primary">

                            Lihat Layanan

                        </a>

                    </div>

                </div>

                <div class="col-lg-6">

                    <img src="{{ asset('images/guest-nail.jpg') }}"
                         class="hero-image"
                         alt="Desain kuku Dear Nails">

                </div>

            </div>
        </div>

    </section>


    {{-- Layanan --}}
    <section class="services-section">

        <div class="container">

            <div class="landing-section-header">

                <p class="section-label">OUR SERVICES</p>

                <h2 class="section-title">
                    Find Your Perfect Nails
                </h2>

                <p class="section-description">
                    Pilihan layanan untuk setiap gaya
                    dan kebutuhanmu.
                </p>

            </div>

            <div class="row g-4">

                {{-- Press-On Nails --}}
                <div class="col-md-4">

                    <div class="card service-card h-100">

                        <img src="{{ asset('images/layanan/press-on-custom.png') }}"
                             class="service-image"
                             alt="Press-On Nails"
                             loading="lazy">

                        <div class="card-body">

                            <h4>Press-On Nails</h4>

                            <p>
                                Kuku siap pakai dengan berbagai
                                pilihan desain menarik.
                            </p>

                        </div>

                    </div>

                </div>

                {{-- Nail Art --}}
                <div class="col-md-4">

                    <div class="card service-card h-100">

                        <img src="{{ asset('images/layanan/nail-art-custom.png') }}"
                             class="service-image"
                             alt="Nail Art"
                             loading="lazy">

                        <div class="card-body">

                            <h4>Nail Art</h4>

                            <p>
                                Desain kuku kreatif yang
                                disesuaikan dengan gayamu.
                            </p>

                        </div>

                    </div>

                </div>

                {{-- Manicure dan Pedicure --}}
                <div class="col-md-4">

                    <div class="card service-card h-100">

                        <img src="{{ asset('images/layanan/basic-manicure.png') }}"
                             class="service-image"
                             alt="Manicure dan Pedicure"
                             loading="lazy">

                        <div class="card-body">

                            <h4>Manicure & Pedicure</h4>

                            <p>
                                Perawatan kuku agar tetap
                                sehat, bersih, dan cantik.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <div class="landing-section-action">

                <a href="{{ route('layanan.index') }}"
                   class="btn btn-outline-primary">

                    Lihat Semua Layanan

                    <i class="bi bi-arrow-right ms-2"></i>

                </a>

            </div>

        </div>

    </section>


    {{-- Alur reservasi --}}
    <section class="booking-section">

        <div class="container">

            <div class="landing-section-header">

                <p class="section-label">HOW IT WORKS</p>

                <h2 class="section-title">
                    Reservasi Lebih Mudah
                </h2>

                <p class="section-description">
                    Dapatkan kuku impianmu melalui
                    empat langkah mudah.
                </p>

            </div>

            <div class="row g-4">

                {{-- Pilih layanan --}}
                <div class="col-lg-3 col-md-6">

                    <div class="booking-step">

                        <div class="step-icon">
                            <i class="bi bi-stars"></i>
                        </div>

                        <h5>Pilih Layanan</h5>

                        <p>
                            Pilih layanan nail art yang
                            sesuai dengan kebutuhanmu.
                        </p>

                    </div>

                </div>

                {{-- Tentukan jadwal --}}
                <div class="col-lg-3 col-md-6">

                    <div class="booking-step">

                        <div class="step-icon">
                            <i class="bi bi-calendar-check"></i>
                        </div>

                        <h5>Tentukan Jadwal</h5>

                        <p>
                            Pilih Nailist dan jadwal
                            pengerjaan yang tersedia.
                        </p>

                    </div>

                </div>

                {{-- Pembayaran DP --}}
                <div class="col-lg-3 col-md-6">

                    <div class="booking-step">

                        <div class="step-icon">
                            <i class="bi bi-wallet2"></i>
                        </div>

                        <h5>Pembayaran DP</h5>

                        <p>
                            Lakukan pembayaran uang muka
                            sesuai ketentuan reservasi.
                        </p>

                    </div>

                </div>

                {{-- Konfirmasi --}}
                <div class="col-lg-3 col-md-6">

                    <div class="booking-step">

                        <div class="step-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>

                        <h5>Konfirmasi Reservasi</h5>

                        <p>
                            Tunggu verifikasi pembayaran
                            dan konfirmasi dari Admin.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- Konsultasi --}}
    @if(Route::has('konsultasi.create'))

        <section class="consultation-section">

            <div class="container">

                <div class="consultation-content">

                    <div class="consultation-icon">
                        <i class="bi bi-chat-dots"></i>
                    </div>

                    <p class="section-label">
                        NAIL ART CONSULTATION
                    </p>

                    <h2 class="section-title">
                        Not Sure What to Choose?
                    </h2>

                    <p class="section-description">
                        Konsultasikan desain kuku, kondisi kuku,
                        dan anggaranmu bersama Nailist Dear Nails
                        untuk menemukan layanan yang tepat.
                    </p>

                    <a href="{{ auth()->check()
                        ? route('konsultasi.create')
                        : route('login') }}"
                       class="btn btn-primary">

                        Mulai Konsultasi

                        <i class="bi bi-arrow-right ms-2"></i>

                    </a>

                </div>

            </div>

        </section>

    @endif

</div>

@endsection
