@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<section class="auth-section">
    <div class="container">
        <div class="auth-card mx-auto">
            <div class="row g-0">
                {{-- Gambar --}}
                <div class="col-md-5 d-none d-md-block auth-image-panel">
                    <img src="{{ asset('images/login-nail.jpg') }}"
                         class="auth-image"
                         alt="Dear Nails Studio">
                </div>

                {{-- Form login --}}
                <div class="col-md-7">
                    <div class="auth-form">
                        <div class="auth-heading">
                            <h1 class="auth-title">Masuk</h1>
                            <p class="text-muted mb-0">Masuk ke akun Dear Nails kamu.</p>
                        </div>

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">Alamat Email</label>
                                <input id="email" type="email" name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}" placeholder="nama@email.com"
                                       required autofocus autocomplete="email">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Kata Sandi</label>
                                <div class="auth-password-field">
                                    <input id="password" type="password" name="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           placeholder="Masukkan kata sandi" required
                                           autocomplete="current-password">
                                    <button type="button" class="auth-password-toggle"
                                            data-password-target="password" aria-controls="password"
                                            aria-label="Tampilkan kata sandi" aria-pressed="false">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" name="remember"
                                           id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="remember">Ingat saya</label>
                                </div>
                                @if(Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="auth-link">Lupa kata sandi?</a>
                                @endif
                            </div>

                            <button type="submit" class="btn btn-primary w-100 auth-submit">Masuk</button>

                            @if(Route::has('register'))
                                <p class="auth-register">
                                    Belum memiliki akun?
                                    <a href="{{ route('register') }}" class="auth-link fw-semibold">Daftar sekarang</a>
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

@push('scripts')
<script>
    document.querySelectorAll('[data-password-target]').forEach(button => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.passwordTarget);
            if (!input) return;

            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(show));
            button.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            button.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });
</script>
@endpush
