<nav class="navbar navbar-expand internal-navbar border-bottom">

    <div class="container-fluid px-3 px-lg-4">

        {{-- Logo --}}
        <a class="navbar-brand nail-brand" href="{{ route('home') }}">
            Dear Nails<span>.</span>
        </a>

        {{-- Menu akun --}}
        @auth
            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item dropdown">

                    <button class="nav-link dropdown-toggle internal-account-toggle"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            aria-label="Menu akun">

                        <span class="internal-account-avatar">
                            <i class="bi bi-person"></i>
                        </span>

                        <span class="internal-account-info">

                            <span class="internal-account-name">
                                {{ Auth::user()->name }}
                            </span>

                            <span class="internal-account-role">
                                {{ session('user_role') === 'admin' ? 'Administrator' : 'Nailist' }}
                            </span>

                        </span>

                    </button>

                    <ul class="dropdown-menu dropdown-menu-end internal-account-menu">

                        {{-- Informasi pengguna --}}
                        <li class="internal-account-detail">
                            <div class="fw-semibold">
                                {{ Auth::user()->name }}
                            </div>

                            <small class="text-muted">
                                {{ Auth::user()->email }}
                            </small>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        {{-- Dashboard --}}
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2"
                               href="{{ route('home') }}">

                                <i class="bi bi-grid"></i>
                                Dashboard

                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        {{-- Logout --}}
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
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

            </ul>
        @endauth

    </div>

</nav>
