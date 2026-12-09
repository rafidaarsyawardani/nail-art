<footer class="nail-footer py-5">

    <div class="container">

        <div class="row gy-4">

            {{-- Informasi website --}}
            <div class="col-lg-5 col-md-6">

                <a href="{{ url('/') }}" class="footer-brand">
                    Nail Art<span>.</span>
                </a>

                <p class="mt-3 mb-2">
                    Beautiful nails, beautiful you.
                </p>

                <p>
                    Wujudkan desain kuku impianmu dengan
                    layanan nail art yang sesuai dengan
                    gaya dan kepribadianmu.
                </p>

            </div>

            {{-- Navigasi --}}
            <div class="col-lg-3 col-md-6">

                <h6 class="fw-semibold mb-4">
                    NAVIGASI
                </h6>

                <ul class="list-unstyled">

                    <li class="mb-3">
                        <a href="{{ url('/') }}">Beranda</a>
                    </li>

                    <li class="mb-3">
                        <a href="{{ route('layanan.index') }}">
                            Layanan
                        </a>
                    </li>

                    <li class="mb-3">
                        <a href="{{ auth()->check()
                            ? route('reservasi.create')
                            : route('login') }}">
                            Reservasi
                        </a>
                    </li>

                    @if(Route::has('konsultasi.index'))
                        <li class="mb-3">
                            <a href="{{ auth()->check()
                                ? route('konsultasi.index')
                                : route('login') }}">
                                Konsultasi
                            </a>
                        </li>
                    @endif

                </ul>

            </div>

            {{-- Informasi layanan --}}
            <div class="col-lg-4 col-md-6">

                <h6 class="fw-semibold mb-4">
                    LAYANAN KAMI
                </h6>

                <ul class="list-unstyled">

                    <li class="mb-3">Press-On Nails</li>

                    <li class="mb-3">Nail Art</li>

                    <li class="mb-3">Manicure</li>

                    <li class="mb-3">Pedicure</li>

                </ul>

            </div>

        </div>

        <hr class="my-4">

        <div class="text-center">

            <small>
                &copy; {{ date('Y') }} Nail Art Studio.
                All rights reserved.
            </small>

        </div>

    </div>

</footer>
