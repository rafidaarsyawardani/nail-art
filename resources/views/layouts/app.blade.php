<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Nail Art'))</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@400;500;600&display=swap"
          rel="stylesheet">

    <!-- Bootstrap dan JavaScript -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/nail-art.css') }}">

    @stack('styles')
</head>

<body>

    <div id="app" class="d-flex flex-column min-vh-100">

        @if(auth()->check() && in_array(session('user_role'), ['admin', 'nailist'], true))

            {{-- Navbar Admin dan Nailist --}}
            @include('layouts.partials.navbar')

            <div class="panel-layout">

                {{-- Sidebar --}}
                @include('layouts.partials.sidebar')

                <div class="d-flex flex-column flex-grow-1"
                     style="min-width: 0;">

                    {{-- Konten halaman --}}
                    <main class="panel-content">
                        @yield('content')
                    </main>

                    {{-- Footer internal --}}
                    @include('layouts.partials.footer')

                </div>

            </div>

        @else

            {{-- Navbar Guest dan Customer --}}
            @include('layouts.partials.navbar-public')

            {{-- Konten halaman --}}
            <main class="flex-grow-1">
                @yield('content')
            </main>

            {{-- Footer publik --}}
            @include('layouts.partials.footer-public')

        @endif

    </div>

    @stack('scripts')

</body>
</html>
