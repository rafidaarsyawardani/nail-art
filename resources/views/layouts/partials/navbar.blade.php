<nav class="navbar navbar-expand bg-white border-bottom py-3">
    <div class="container-fluid px-4">

        {{-- Logo --}}
        <a class="navbar-brand nail-brand" href="{{ route('home') }}">
            Nail Art<span>.</span>
        </a>

        {{-- Informasi pengguna --}}
        <ul class="navbar-nav ms-auto align-items-center">

            @auth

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
                            <span class="dropdown-item-text text-muted">
                                {{ ucfirst(session('user_role') ?? '-') }}
                            </span>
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

            @endauth

        </ul>

    </div>
</nav>
