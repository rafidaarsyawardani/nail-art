
@extends('layouts.app')

@section('title', 'Masuk | Dear Nails')

@section('content')

<section class="auth-section">

    <div class="container">

        <div class="auth-card mx-auto">

            <div class="row g-0">

                {{-- Gambar --}}
                <div class="col-md-5 d-none d-md-block">

                    <img src="{{ asset('images/login-nail.jpg') }}"
                         class="auth-image"
                         alt="Dear Nails Studio">

                </div>

                {{-- Form Login --}}
                <div class="col-md-7">

                    <div class="auth-form">

                        <div class="text-center mb-4">

                            <h2 class="auth-title">Masuk</h2>

                            <p class="text-muted mb-0">
                                Masuk ke akun Dear Nails kamu.
                            </p>

                        </div>

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            {{-- Email --}}
                            <div class="mb-4">

                                <label for="email" class="form-label">
                                    Alamat Email
                                </label>

                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}"
                                    placeholder="nama@email.com"
                                    required
                                    autofocus
                                    autocomplete="email"
                                >

                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            {{-- Password --}}
                            <div class="mb-3">

                                <label for="password" class="form-label">
                                    Kata Sandi
                                </label>

                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Masukkan kata sandi"
                                    required
                                    autocomplete="current-password"
                                >

                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            {{-- Remember Me --}}
                            <div class="d-flex flex-wrap
                                        justify-content-between
                                        align-items-center
                                        gap-2 mb-4">

                                <div class="form-check">

                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="remember"
                                        id="remember"
                                        {{ old('remember') ? 'checked' : '' }}
                                    >

                                    <label class="form-check-label"
                                           for="remember">
                                        Ingat saya
                                    </label>

                                </div>

                                @if(Route::has('password.request'))

                                    <a href="{{ route('password.request') }}"
                                       class="auth-link">
                                        Lupa kata sandi?
                                    </a>

                                @endif

                            </div>

                            {{-- Tombol Masuk --}}
                            <button type="submit"
                                    class="btn btn-primary w-100 auth-submit">
                                Masuk
                            </button>

                            {{-- Register --}}
                            @if(Route::has('register'))

                                <p class="text-center mt-4 mb-0 auth-register">

                                    Belum memiliki akun?

                                    <a href="{{ route('register') }}"
                                       class="auth-link fw-semibold">
                                        Daftar sekarang
                                    </a>

                                </p>

                            @endif

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection
