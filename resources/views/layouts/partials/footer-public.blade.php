<footer class="nail-footer">

    <div class="container">

        <div class="footer-grid">

            {{-- Informasi studio --}}
            <div class="footer-about">

                <a href="{{ url('/') }}" class="footer-brand">
                    Dear Nails<span>.</span>
                </a>

                <p class="footer-tagline">
                    Beautiful nails, beautiful you.
                </p>

                <p class="footer-description">
                    Wujudkan desain kuku impianmu <br>
                    sesuai gaya dan kepribadianmu.
                </p>

            </div>

            {{-- Navigasi --}}
            <div class="footer-about">

                <h6 class="footer-heading">Navigasi</h6>

                <ul class="footer-links">

                    <li>
                        <a href="{{ url('/') }}">Beranda</a>
                    </li>

                    <li>
                        <a href="{{ route('layanan.index') }}">
                            Layanan
                        </a>
                    </li>

                    <li>
                        <a href="{{ auth()->check()
                            ? route('reservasi.create')
                            : route('login') }}">
                            Reservasi
                        </a>
                    </li>

                    @if(Route::has('konsultasi.create'))
                        <li>
                            <a href="{{ auth()->check()
                                ? route('konsultasi.create')
                                : route('login') }}">
                                Konsultasi
                            </a>
                        </li>
                    @endif

                </ul>

            </div>

            {{-- Layanan --}}
            <div class="footer-about">

                <h6 class="footer-heading">Layanan Kami</h6>

                <ul class="footer-links">
                    <li>Press-On Nails</li>
                    <li>Nail Art</li>
                    <li>Manicure</li>
                    <li>Pedicure</li>
                </ul>

            </div>

            {{-- Customer Service --}}
            <div class="footer-about">

                <h6 class="footer-heading">Customer Service</h6>

                <a href="https://wa.me/6285735589650"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="footer-contact">

                    <i class="bi bi-whatsapp"></i>
                    <span>0857-3558-9650 (Admin)</span>

                </a>

            </div>

        </div>

        {{-- Copyright --}}
        <div class="footer-bottom">
            &copy; {{ date('Y') }} Dear Nails Studio.
            All rights reserved.
        </div>

    </div>

</footer>
