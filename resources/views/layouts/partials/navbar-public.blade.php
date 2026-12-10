<nav class="navbar navbar-expand-lg navbar-light public-navbar border-bottom">

    @php
        $isCustomer = auth()->check()
            && session('user_role') === 'customer';

        $isHistoryActive = request()->routeIs(
            'reservasi.index',
            'reservasi.show',
            'konsultasi.index',
            'konsultasi.show'
        );
    @endphp

    <div class="container">

        {{-- Logo --}}
        <a class="navbar-brand nail-brand" href="{{ url('/') }}">
            Dear Nails<span>.</span>
        </a>

        {{-- Mobile navigation --}}
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#publicNavbar"
                aria-controls="publicNavbar"
                aria-expanded="false"
                aria-label="Buka navigasi">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="publicNavbar">

            {{-- Menu utama --}}
            <ul class="navbar-nav public-nav-menu mx-auto">

                {{-- Beranda dan dashboard --}}
                @if($isCustomer)

                    <li class="nav-item">

                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                           href="{{ route('home') }}">

                            Dashboard

                        </a>

                    </li>

                @else

                    <li class="nav-item">

                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}"
                           href="{{ url('/') }}">

                            Beranda

                        </a>

                    </li>

                @endif

                {{-- Layanan --}}
                <li class="nav-item">

                    <a class="nav-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}"
                       href="{{ route('layanan.index') }}">

                        Layanan

                    </a>

                </li>

                {{-- Reservasi --}}
                <li class="nav-item">

                    <a class="nav-link {{ request()->routeIs('reservasi.create') ? 'active' : '' }}"
                       href="{{ auth()->check()
                           ? route('reservasi.create')
                           : route('login') }}">

                        Reservasi

                    </a>

                </li>

                {{-- Konsultasi --}}
                <li class="nav-item">

                    <a class="nav-link {{ request()->routeIs('konsultasi.create') ? 'active' : '' }}"
                       href="{{ auth()->check()
                           ? route('konsultasi.create')
                           : route('login') }}">

                        Konsultasi

                    </a>

                </li>

                {{-- Riwayat customer --}}
                @if($isCustomer)

                    <li class="nav-item dropdown public-history">

                        <button class="nav-link dropdown-toggle {{ $isHistoryActive ? 'active' : '' }}"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">

                            Riwayat

                        </button>

                        <ul class="dropdown-menu public-history-menu">

                            <li>

                                <a class="dropdown-item d-flex align-items-center gap-2
                                    {{ request()->routeIs('reservasi.index', 'reservasi.show') ? 'active' : '' }}"
                                   href="{{ route('reservasi.index') }}">

                                    <i class="bi bi-calendar-check"></i>
                                    Riwayat Reservasi

                                </a>

                            </li>

                            <li>

                                <a class="dropdown-item d-flex align-items-center gap-2
                                    {{ request()->routeIs('konsultasi.index', 'konsultasi.show') ? 'active' : '' }}"
                                   href="{{ route('konsultasi.index') }}">

                                    <i class="bi bi-chat-dots"></i>
                                    Riwayat Konsultasi

                                </a>

                            </li>

                        </ul>

                    </li>

                @endif

            </ul>

            {{-- Menu akun --}}
            <ul class="navbar-nav public-nav-account align-items-lg-center">

                @guest

                    {{-- Masuk --}}
                    <li class="nav-item">

                        <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}"
                           href="{{ route('login') }}">

                            Masuk

                        </a>

                    </li>

                    {{-- Daftar --}}
                    @if(Route::has('register'))

                        <li class="nav-item">

                            <a class="btn btn-primary public-register-btn"
                               href="{{ route('register') }}">

                                Daftar

                            </a>

                        </li>

                    @endif

                @else

                    {{-- Dropdown akun --}}
                    <li class="nav-item dropdown">

                        <button class="nav-link dropdown-toggle public-account-toggle"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">

                            <span class="public-account-avatar">
                                <i class="bi bi-person"></i>
                            </span>

                            <span class="public-account-name">
                                {{ Auth::user()->name }}
                            </span>

                        </button>

                        <ul class="dropdown-menu dropdown-menu-end public-account-menu">

                            {{-- Informasi akun --}}
                            <li>

                                <div class="public-account-detail">

                                    <div class="fw-semibold">
                                        {{ Auth::user()->name }}
                                    </div>

                                    <small class="text-muted">
                                        {{ Auth::user()->email }}
                                    </small>

                                </div>

                            </li>

                            @unless($isCustomer)

                                <li>

                                    <a class="dropdown-item d-flex align-items-center gap-2"
                                       href="{{ route('home') }}">

                                        <i class="bi bi-grid"></i>
                                        Dashboard

                                    </a>

                                </li>

                            @endunless

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            {{-- Logout --}}
                            <li>

                                <form action="{{ route('logout') }}"
                                      method="POST">

                                    @csrf

                                    <button type="submit"
                                            class="dropdown-item text-danger d-flex align-items-center gap-2">

                                        <i class="bi bi-box-arrow-right"></i>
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
