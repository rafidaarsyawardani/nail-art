@extends('layouts.app')

@section('title', 'Daftar')

@section('content')

<div class="dn-register-page">

    <div class="dn-register-card">

        {{-- Foto dan branding --}}
        <div class="dn-register-brand">

            <img
                src="{{ asset('images/register-nail.jpg') }}"
                class="dn-register-image"
                alt="Dear Nails Nail Art">

            <div class="dn-brand-content">

                <div class="dn-brand-logo">
                    Dear Nails<span>.</span>
                </div>

                <div class="dn-brand-subtitle">
                    NAIL STUDIO
                </div>

                <h2 class="dn-brand-title">
                    Beauty at your fingertips.
                </h2>

                <p class="dn-brand-description">
                    Cantik hingga ujung kuku.
                </p>

            </div>

        </div>

        {{-- Form registrasi --}}
        <div class="dn-register-form">

            <div class="auth-heading">
                <h1 class="auth-title">Buat Akun</h1>
                <p class="text-muted mb-0">Daftar untuk menikmati layanan Dear Nails.</p>
            </div>

            <form method="POST" action="{{ route('register') }}">

                @csrf

                {{-- Nama Lengkap --}}
                <div class="mb-3">

                    <label for="name" class="form-label">
                        Nama Lengkap
                    </label>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                        autocomplete="name"
                    >

                    @error('name')
                        <div class="invalid-feedback d-block">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Email --}}
                <div class="mb-3">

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
                        autocomplete="email"
                    >

                    @error('email')
                        <div class="invalid-feedback d-block">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Kata Sandi --}}
                <div class="mb-3">

                    <label for="password" class="form-label">
                        Kata Sandi
                    </label>

                    <div class="auth-password-field">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Minimal 8 karakter"
                            required
                            autocomplete="new-password"
                        >
                        <button type="button" class="auth-password-toggle" data-password-target="password" aria-label="Tampilkan kata sandi" aria-pressed="false" aria-controls="password">
                            <i class="bi bi-eye" aria-hidden="true"></i>
                        </button>
                    </div>

                    @error('password')
                        <div class="invalid-feedback d-block">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Konfirmasi Kata Sandi --}}
                <div class="mb-4">

                    <label for="password-confirm" class="form-label">
                        Konfirmasi Kata Sandi
                    </label>

                    <div class="auth-password-field">
                        <input
                            id="password-confirm"
                            type="password"
                            name="password_confirmation"
                            class="form-control @error('password_confirmation') is-invalid @enderror"
                            placeholder="Ulangi kata sandi"
                            required
                            autocomplete="new-password"
                        >
                        <button type="button" class="auth-password-toggle" data-password-target="password-confirm" aria-label="Tampilkan kata sandi" aria-pressed="false" aria-controls="password-confirm">
                            <i class="bi bi-eye" aria-hidden="true"></i>
                        </button>
                    </div>

                    @error('password_confirmation')
                        <div class="invalid-feedback d-block">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Tombol Daftar --}}
                <button type="submit" class="btn btn-primary w-100 auth-submit">
                    Buat Akun
                </button>

            </form>

            {{-- Link Login --}}
            <p class="dn-login-text">

                Sudah memiliki akun?

                <a href="{{ route('login') }}"
                   class="auth-link fw-semibold">
                    Masuk
                </a>

            </p>

        </div>

    </div>

</div>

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
