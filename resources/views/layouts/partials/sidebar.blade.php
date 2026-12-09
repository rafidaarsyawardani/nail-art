<aside class="nail-sidebar bg-white border-end p-3">

    {{-- Profil pengguna --}}
    <div class="d-flex align-items-center gap-3 px-2 py-3">

        <div class="sidebar-avatar">
            <i class="bi bi-person"></i>
        </div>

        <div>
            <div class="fw-semibold">
                {{ Auth::user()->name }}
            </div>

            <small class="text-muted">
                {{ session('user_role') === 'admin'
                    ? 'Administrator' : 'Nailist' }}
            </small>
        </div>

    </div>

    <hr>

    <nav class="nav flex-column gap-1">

        <div class="sidebar-heading">GENERAL</div>

        <a href="{{ route('home') }}"
           class="nav-link sidebar-link
           {{ request()->routeIs('home') ? 'active' : '' }}">

            <i class="bi bi-grid"></i>
            Dashboard

        </a>

        {{-- Menu khusus Admin --}}
        @if(session('user_role') === 'admin')

            <div class="sidebar-heading">DATA MASTER</div>

            @if(Route::has('kategori-layanan.index'))
                <a href="{{ route('kategori-layanan.index') }}"
                   class="nav-link sidebar-link
                   {{ request()->routeIs('kategori-layanan.*') ? 'active' : '' }}">

                    <i class="bi bi-tags"></i>
                    Kategori Layanan

                </a>
            @endif

            <a href="{{ route('layanan.index') }}"
               class="nav-link sidebar-link
               {{ request()->routeIs('layanan.*') ? 'active' : '' }}">

                <i class="bi bi-stars"></i>
                Data Layanan

            </a>

            @if(Route::has('nailist.index'))
                <a href="{{ route('nailist.index') }}"
                   class="nav-link sidebar-link
                   {{ request()->routeIs('nailist.*') ? 'active' : '' }}">

                    <i class="bi bi-people"></i>
                    Data Nailist

                </a>
            @endif

            <div class="sidebar-heading">TRANSAKSI</div>

            <a href="{{ route('reservasi.index') }}"
               class="nav-link sidebar-link
               {{ request()->routeIs('reservasi.*') ? 'active' : '' }}">

                <i class="bi bi-clipboard-check"></i>
                Daftar Reservasi

            </a>

            @if(Route::has('jadwal-nailist.index'))
                <a href="{{ route('jadwal-nailist.index') }}"
                   class="nav-link sidebar-link
                   {{ request()->routeIs('jadwal-nailist.*') ? 'active' : '' }}">

                    <i class="bi bi-calendar-week"></i>
                    Jadwal Nailist

                </a>
            @endif

            @if(Route::has('pembayaran.index'))
                <a href="{{ route('pembayaran.index') }}"
                   class="nav-link sidebar-link
                   {{ request()->routeIs('pembayaran.*') ? 'active' : '' }}">

                    <i class="bi bi-credit-card"></i>
                    Pembayaran

                </a>
            @endif

            @if(Route::has('konsultasi.index'))
                <a href="{{ route('konsultasi.index') }}"
                   class="nav-link sidebar-link
                   {{ request()->routeIs('konsultasi.*') ? 'active' : '' }}">

                    <i class="bi bi-chat-dots"></i>
                    Konsultasi

                </a>
            @endif

            @if(Route::has('pembatalan.index'))
                <a href="{{ route('pembatalan.index') }}"
                   class="nav-link sidebar-link
                   {{ request()->routeIs('pembatalan.*') ? 'active' : '' }}">

                    <i class="bi bi-calendar-x"></i>
                    Pembatalan

                </a>
            @endif

            {{-- Menu Laporan --}}
            @if(Route::has('reports.layanan-terlaris'))

                <div class="sidebar-heading">LAPORAN</div>

                <a href="{{ route('reports.layanan-terlaris') }}"
                   class="nav-link sidebar-link
                   {{ request()->routeIs('reports.*') ? 'active' : '' }}">

                    <i class="bi bi-bar-chart"></i>
                    Laporan Penjualan Nail Art Studio

                </a>

            @endif

        {{-- Menu khusus Nailist --}}
        @elseif(session('user_role') === 'nailist')

            <div class="sidebar-heading">PEKERJAAN</div>

            @if(Route::has('nailist.jadwal.index'))
                <a href="{{ route('nailist.jadwal.index') }}"
                   class="nav-link sidebar-link
                   {{ request()->routeIs('nailist.jadwal.*') ? 'active' : '' }}">

                    <i class="bi bi-calendar-week"></i>
                    Jadwal Saya

                </a>
            @endif

            @if(Route::has('nailist.reservasi.index'))
                <a href="{{ route('nailist.reservasi.index') }}"
                   class="nav-link sidebar-link
                   {{ request()->routeIs('nailist.reservasi.*') ? 'active' : '' }}">

                    <i class="bi bi-clipboard-check"></i>
                    Reservasi Saya

                </a>
            @endif


            @if(Route::has('konsultasi.index'))
                <a href="{{ route('konsultasi.index') }}"
                class="nav-link sidebar-link
                {{ request()->routeIs('konsultasi.*') ? 'active' : '' }}">

                    <i class="bi bi-chat-dots"></i>
                    Konsultasi

                </a>
            @endif

            @if(Route::has('nailist.riwayat.index'))
                <a href="{{ route('nailist.riwayat.index') }}"
                   class="nav-link sidebar-link
                   {{ request()->routeIs('nailist.riwayat.*') ? 'active' : '' }}">

                    <i class="bi bi-clock-history"></i>
                    Riwayat Pengerjaan

                </a>
            @endif

        @endif

        <div class="sidebar-heading">ACCOUNT</div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                    class="nav-link sidebar-link text-danger
                    w-100 text-start border-0 bg-transparent">

                <i class="bi bi-box-arrow-right"></i>
                Keluar

            </button>
        </form>

    </nav>

</aside>
