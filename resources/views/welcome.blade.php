@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body text-center">
            <h1>Selamat Datang di Nail Art</h1>

            <p>Sistem Reservasi dan Konsultasi Nail Art</p>

            @guest
                <a href="{{ route('login') }}"
                   class="btn btn-primary">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="btn btn-outline-primary">
                    Registrasi
                </a>
            @else
                <a href="{{ url('/home') }}"
                   class="btn btn-primary">
                    Dashboard
                </a>
            @endguest
        </div>
    </div>
</div>
@endsection
