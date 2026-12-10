<aside class="nail-sidebar">

    <nav class="nav flex-column sidebar-nav">

        {{-- Menu umum --}}
        <div class="sidebar-heading">UMUM</div>

        <a href="{{ route('home') }}"
           class="sidebar-link {{ request()->routeIs('home') ? 'active' : '' }}">
            <i class="bi bi-grid"></i>
            <span>Dashboard</span>
        </a>

        {{-- Menu Admin --}}
        @if(session('user_role') === 'admin')

            {{-- Data master --}}
            <div class="sidebar-heading">DATA MASTER</div>

            @if(Route::has('kategori-layanan.index'))
                <a href="{{ route('kategori-layanan.index') }}"
                   class="sidebar-link {{ request()->routeIs('kategori-layanan.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i>
                    <span>Kategori Layanan</span>
                </a>
            @endif

            <a href="{{ route('layanan.index') }}"
               class="sidebar-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}">
                <i class="bi bi-stars"></i>
                <span>Data Layanan</span>
            </a>

            @if(Route::has('nailist.index'))
                <a href="{{ route('nailist.index') }}"
                   class="sidebar-link {{ request()->routeIs('nailist.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Data Nailist</span>
                </a>
            @endif

            {{-- Transaksi --}}
            <div class="sidebar-heading">TRANSAKSI</div>

            <a href="{{ route('reservasi.index') }}"
               class="sidebar-link {{ request()->routeIs('reservasi.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-check"></i>
                <span>Daftar Reservasi</span>
            </a>

            @if(Route::has('jadwal-nailist.index'))
                <a href="{{ route('jadwal-nailist.index') }}"
                   class="sidebar-link {{ request()->routeIs('jadwal-nailist.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-week"></i>
                    <span>Jadwal Nailist</span>
                </a>
            @endif

            @if(Route::has('pembayaran.index'))
                <a href="{{ route('pembayaran.index') }}"
                   class="sidebar-link {{ request()->routeIs('pembayaran.*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card"></i>
                    <span>Pembayaran</span>
                </a>
            @endif

            @if(Route::has('konsultasi.index'))
                <a href="{{ route('konsultasi.index') }}"
                   class="sidebar-link {{ request()->routeIs('konsultasi.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-dots"></i>
                    <span>Konsultasi</span>
                </a>
            @endif

            @if(Route::has('pembatalan.index'))
                <a href="{{ route('pembatalan.index') }}"
                   class="sidebar-link {{ request()->routeIs('pembatalan.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-x"></i>
                    <span>Pembatalan</span>
                </a>
            @endif

            {{-- Laporan --}}
            @if(Route::has('reports.layanan-terlaris'))

                <div class="sidebar-heading">LAPORAN</div>

                <a href="{{ route('reports.layanan-terlaris') }}"
                   class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart"></i>
                    <span>Laporan Penjualan</span>
                </a>

            @endif

        {{-- Menu Nailist --}}
        @elseif(session('user_role') === 'nailist')

            <div class="sidebar-heading">PEKERJAAN</div>

            <a href="{{ route('nailist.reservasi.index') }}"
            class="sidebar-link {{ request()->routeIs('nailist.reservasi.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-check"></i>
                <span>Reservasi Saya</span>
            </a>

            @if(Route::has('konsultasi.index'))
                <a href="{{ route('konsultasi.index') }}"
                class="sidebar-link {{ request()->routeIs('konsultasi.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-dots"></i>
                    <span>Konsultasi</span>
                </a>
            @endif

        @endif

        {{-- Keluar --}}
        <div class="sidebar-account">

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="sidebar-link sidebar-logout">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>
                </button>
            </form>

        </div>

    </nav>

</aside>
