<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- CSRF Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Page Title --}}
    <title>@yield('title', 'Beranda') | Dear Nails</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    {{-- Bootstrap dan JavaScript --}}
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Global Stylesheet --}}
    <link rel="stylesheet" href="{{ asset('css/nail-art.css') }}">

    {{-- Page Stylesheets --}}
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layanan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/reservasi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pembayaran.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pembatalan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/konsultasi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/report.css') }}">

    {{-- Additional Styles --}}
    @stack('styles')
</head>

<body>

    <div id="app" class="d-flex flex-column min-vh-100">

        @if(auth()->check() && in_array(session('user_role'), ['admin', 'nailist'], true))

            {{-- =========================
                 INTERNAL LAYOUT
                 Admin dan Nailist
            ========================= --}}

            @include('layouts.partials.navbar')

            <div class="panel-layout">

                {{-- Sidebar Navigation --}}
                @include('layouts.partials.sidebar')

                <div class="panel-main">

                    {{-- Main Content --}}
                    <main class="panel-content">
                        @yield('content')
                    </main>

                    {{-- Internal Footer --}}
                    @include('layouts.partials.footer')

                </div>

            </div>

        @else

            {{-- =========================
                 PUBLIC LAYOUT
                 Guest dan Customer
            ========================= --}}

            @include('layouts.partials.navbar-public')

            {{-- Main Content --}}
            <main class="public-content">
                @yield('content')
            </main>

            {{-- Public Footer --}}
            @include('layouts.partials.footer-public')

        @endif

    </div>

    {{-- Additional Scripts --}}
    @stack('scripts')

</body>

</html>
