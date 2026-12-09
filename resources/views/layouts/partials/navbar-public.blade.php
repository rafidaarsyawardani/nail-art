
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3">
    <div class="container">

        {{-- Logo --}}
        <a class="navbar-brand nail-brand" href="{{ url('/') }}">
            Nail Art<span>.</span>
        </a>

        {{-- Navigasi mobile --}}
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#publicNavbar"
                aria-controls="publicNavbar"
                aria-expanded="false"
                aria-label="Buka navigasi">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="publicNavbar">

            {{-- Menu utama --}}
            <ul class="navbar-nav mx-auto gap-lg-4">

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}"
                       href="{{ url('/') }}">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}"
                       href="{{ route('layanan.index') }}">
                        Layanan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('reservasi.create') ? 'active' : '' }}"
                       href="{{ auth()->check() ? route('reservasi.create') : route('login') }}">
                        Reservasi
                    </a>
                </li>

                {{-- Riwayat Reservasi khusus Customer --}}
                @if(auth()->check() && session('user_role') === 'customer')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reservasi.index') || request()->routeIs('reservasi.show') ? 'active' : '' }}"
                           href="{{ route('reservasi.index') }}">
                            Riwayat Reservasi
                        </a>
                    </li>
                @endif

                @if(Route::has('konsultasi.index'))
                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ auth()->check() ? route('konsultasi.index') : route('login') }}">
                            Konsultasi
                        </a>
                    </li>
                @endif

            </ul>

            {{-- Menu akun --}}
            <ul class="navbar-nav align-items-lg-center gap-3">

                @guest

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            Masuk
                        </a>
                    </li>

                    @if(Route::has('register'))
                        <li class="nav-item">
                            <a class="btn btn-nail px-4 py-2"
                               href="{{ route('register') }}">
                                Daftar
                            </a>
                        </li>
                    @endif

                @else

                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle"
                           href="#"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">

                            {{ Auth::user()->name }}

                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">

                            <li>
                                <a class="dropdown-item"
                                   href="{{ route('home') }}">
                                    Dashboard
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf

                                    <button type="submit"
                                            class="dropdown-item text-danger">
                                        Keluar
                                    </button>
                                </form>
                            </li>

                        </ul>

                    </li>

                @endguest

            </ul>

        </div>
    </div>
</nav>
