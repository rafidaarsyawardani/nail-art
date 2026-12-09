@extends('layouts.app')

@section('title', 'Nail Art Studio')

@section('content')

{{-- HERO SECTION --}}
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <p class="section-label">
                    WELCOME TO NAIL ART STUDIO
                </p>

                <h1 class="hero-title">
                    Beautiful Nails,<br>
                    Beautiful You.
                </h1>

                <p class="hero-description my-4">
                    Ekspresikan kecantikan dan kepribadianmu
                    melalui desain kuku yang istimewa.
                    Temukan layanan nail art sesuai gaya
                    dan kebutuhanmu.
                </p>

                <div class="d-flex flex-wrap gap-3">

                    <a href="{{ auth()->check()
                        ? route('reservasi.create')
                        : route('login') }}"
                       class="btn btn-nail px-4 py-3">

                        Reservasi Sekarang

                    </a>

                    <a href="{{ route('layanan.index') }}"
                       class="btn btn-outline-nail px-4 py-3">

                        Lihat Layanan

                    </a>

                </div>

            </div>

            <div class="col-lg-6">

                <img src="{{ asset('images/landing/hero.jpg') }}"
                     class="img-fluid hero-image"
                     alt="Desain Nail Art">

            </div>

        </div>
    </div>
</section>


{{-- SERVICES SECTION --}}
<section class="bg-white py-5">

    <div class="container">

        <div class="text-center mb-5">

            <p class="section-label">OUR SERVICES</p>

            <h2 class="section-title">
                Find Your Perfect Nails
            </h2>

            <p class="text-muted">
                Pilihan layanan untuk setiap gaya
                dan kebutuhanmu.
            </p>

        </div>

        <div class="row g-4">

            {{-- Press On --}}
            <div class="col-md-4">

                <div class="card service-card h-100">

                    <img src="{{ asset('images/layanan/press-on-custom.png') }}"
                         class="card-img-top service-image"
                         alt="Press-On Nails">

                    <div class="card-body text-center">

                        <h4>Press-On Nails</h4>

                        <p class="text-muted">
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
                         class="card-img-top service-image"
                         alt="Nail Art">

                    <div class="card-body text-center">

                        <h4>Nail Art</h4>

                        <p class="text-muted">
                            Desain kuku kreatif yang
                            disesuaikan dengan gayamu.
                        </p>

                    </div>

                </div>

            </div>

            {{-- Manicure --}}
            <div class="col-md-4">

                <div class="card service-card h-100">

                    <img src="{{ asset('images/layanan/basic-manicure.png') }}"
                         class="card-img-top service-image"
                         alt="Manicure dan Pedicure">

                    <div class="card-body text-center">

                        <h4>Manicure & Pedicure</h4>

                        <p class="text-muted">
                            Perawatan kuku agar tetap
                            sehat, bersih, dan cantik.
                        </p>

                    </div>

                </div>

            </div>

        </div>

        <div class="text-center mt-5">

            <a href="{{ route('layanan.index') }}"
               class="btn btn-outline-nail px-4 py-3">

                Lihat Semua Layanan

            </a>

        </div>

    </div>

</section>


{{-- HOW IT WORKS --}}
<section class="booking-section py-5">

    <div class="container">

        <div class="text-center mb-5">

            <p class="section-label">HOW IT WORKS</p>

            <h2 class="section-title">
                Reservasi Lebih Mudah
            </h2>

        </div>

        <div class="row g-4 text-center">

            <div class="col-md-4">

                <div class="step-icon mx-auto mb-3">
                    <i class="bi bi-stars"></i>
                </div>

                <h5 class="fw-semibold">
                    Pilih Layanan
                </h5>

                <p class="text-muted">
                    Pilih layanan nail art yang
                    sesuai dengan kebutuhanmu.
                </p>

            </div>

            <div class="col-md-4">

                <div class="step-icon mx-auto mb-3">
                    <i class="bi bi-calendar-check"></i>
                </div>

                <h5 class="fw-semibold">
                    Tentukan Jadwal
                </h5>

                <p class="text-muted">
                    Pilih nailist dan jadwal
                    pengerjaan yang tersedia.
                </p>

            </div>

            <div class="col-md-4">

                <div class="step-icon mx-auto mb-3">
                    <i class="bi bi-check-circle"></i>
                </div>

                <h5 class="fw-semibold">
                    Konfirmasi Reservasi
                </h5>

                <p class="text-muted">
                    Tunggu konfirmasi reservasi
                    dari admin Nail Art Studio.
                </p>

            </div>

        </div>

    </div>

</section>


{{-- CONSULTATION SECTION --}}
@if(Route::has('konsultasi.index'))

    <section class="bg-white py-5">

        <div class="container text-center">

            <p class="section-label">
                NAIL ART CONSULTATION
            </p>

            <h2 class="section-title">
                Not Sure What to Choose?
            </h2>

            <p class="text-muted my-4">
                Konsultasikan desain kuku, kondisi kuku,
                dan budget sesuai kebutuhanmu.
            </p>

            <a href="{{ auth()->check()
                ? route('konsultasi.index')
                : route('login') }}"
               class="btn btn-nail px-4 py-3">

                Mulai Konsultasi

            </a>

        </div>

    </section>

@endif

@endsection
