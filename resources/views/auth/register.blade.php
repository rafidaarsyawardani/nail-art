
@extends('layouts.app')

@section('title', 'Daftar | Dear Nails')

@section('content')

<style>
    .dn-register-page {
        background-color: #F6EEE7;
        min-height: 85vh;
        padding: 45px 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .dn-register-card {
        width: 100%;
        max-width: 1100px;
        display: grid;
        grid-template-columns: 0.9fr 1.1fr;
        background-color: #FFFFFF;
        border: 1px solid #E5D8CD;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(36, 33, 30, 0.06);
    }

    /* PANEL FOTO DAN BRANDING */

    .dn-register-brand {
        position: relative;
        min-height: 650px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #F5DFE7;
    }

    .dn-register-image {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }

    .dn-brand-content {
        position: absolute;
        z-index: 1;
        bottom: 0;
        left: 0;
        width: 100%;
        padding: 90px 20px 45px;
        text-align: center;

        background: linear-gradient(
            to bottom,
            rgba(255, 255, 255, 0) 0%,
            rgba(255, 255, 255, 0.35) 25%,
            rgba(255, 255, 255, 0.75) 55%,
            rgba(255, 255, 255, 0.96) 100%
        );
    }

    .dn-brand-logo {
        font-family: 'Playfair Display', serif;
        font-size: 42px;
        font-weight: 600;
        color: #24211E;
        margin-bottom: 5px;
    }

    .dn-brand-logo span {
        color: #E83E96;
    }

    .dn-brand-subtitle {
        font-size: 11px;
        letter-spacing: 5px;
        font-weight: 500;
        color: #76505F;
        margin-bottom: 22px;
    }

    .dn-brand-title {
        font-family: 'Playfair Display', serif;
        font-size: 28px;
        font-weight: 500;
        line-height: 1.4;
        color: #38262D;
        margin-bottom: 8px;
    }

    .dn-brand-description {
        color: #69515B;
        font-size: 14px;
        margin-bottom: 0;
    }

    /* PANEL FORM */

    .dn-register-form {
        padding: 45px 55px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .dn-form-heading {
        font-family: 'Playfair Display', serif;
        font-size: 36px;
        font-weight: 500;
        color: #24211E;
        text-align: center;
        margin-bottom: 32px;
    }

    .dn-register-form .form-label {
        font-size: 14px;
        font-weight: 500;
        color: #24211E;
        margin-bottom: 8px;
    }

    .dn-register-form .form-control {
        height: 48px;
        border: 1px solid #DCD3CD;
        border-radius: 7px;
        padding: 10px 14px;
        font-size: 14px;
        color: #24211E;
        background-color: #FFFFFF;
    }

    .dn-register-form .form-control:focus {
        border-color: #E83E96;
        box-shadow: 0 0 0 3px rgba(232, 62, 150, 0.10);
    }

    .dn-register-form .form-control::placeholder {
        color: #81766E;
        font-size: 13px;
    }

    .dn-register-form .invalid-feedback {
        font-size: 12px;
    }

    /* TOMBOL */

    .dn-register-btn {
        width: 100%;
        height: 49px;
        border: none;
        border-radius: 7px;
        background-color: #E83E96;
        color: #FFFFFF;
        font-size: 14px;
        font-weight: 600;
        transition: 0.2s;
    }

    .dn-register-btn:hover {
        background-color: #C72D7C;
        color: #FFFFFF;
    }

    /* LINK LOGIN */

    .dn-login-text {
        font-size: 13px;
        color: #695F59;
        text-align: center;
        margin-top: 24px;
        margin-bottom: 0;
    }

    .dn-login-link {
        color: #C72D7C;
        font-weight: 600;
        text-decoration: none;
    }

    .dn-login-link:hover {
        color: #A92368;
        text-decoration: underline;
    }

    /* RESPONSIVE */

    @media (max-width: 991px) {
        .dn-register-form {
            padding: 35px;
        }

        .dn-brand-logo {
            font-size: 36px;
        }

        .dn-brand-title {
            font-size: 24px;
        }
    }

    @media (max-width: 767px) {
        .dn-register-page {
            padding: 30px 15px;
        }

        .dn-register-card {
            max-width: 480px;
            grid-template-columns: 1fr;
        }

        .dn-register-brand {
            min-height: 300px;
        }

        .dn-brand-content {
            padding: 55px 15px 22px;
        }

        .dn-brand-logo {
            font-size: 32px;
        }

        .dn-brand-subtitle {
            margin-bottom: 12px;
        }

        .dn-brand-title {
            font-size: 22px;
            margin-bottom: 5px;
        }

        .dn-brand-description {
            font-size: 12px;
        }

        .dn-register-form {
            padding: 30px 25px;
        }

        .dn-form-heading {
            font-size: 30px;
            margin-bottom: 25px;
        }
    }

    @media (max-width: 576px) {
        .dn-register-brand {
            min-height: 250px;
        }

        .dn-register-form {
            padding: 25px 20px;
        }
    }
</style>

<div class="dn-register-page">

    <div class="dn-register-card">

        {{-- PANEL FOTO DAN BRANDING --}}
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

        {{-- PANEL FORM --}}
        <div class="dn-register-form">

            <h2 class="dn-form-heading">
                Buat Akun
            </h2>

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
                        <div class="invalid-feedback">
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
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Kata Sandi --}}
                <div class="mb-3">

                    <label for="password" class="form-label">
                        Kata Sandi
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Minimal 8 karakter"
                        required
                        autocomplete="new-password"
                    >

                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Konfirmasi Kata Sandi --}}
                <div class="mb-4">

                    <label for="password-confirm" class="form-label">
                        Konfirmasi Kata Sandi
                    </label>

                    <input
                        id="password-confirm"
                        type="password"
                        name="password_confirmation"
                        class="form-control @error('password_confirmation') is-invalid @enderror"
                        placeholder="Ulangi kata sandi"
                        required
                        autocomplete="new-password"
                    >

                    @error('password_confirmation')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Tombol Daftar --}}
                <button type="submit" class="dn-register-btn">
                    Buat Akun
                </button>

            </form>

            {{-- Link Login --}}
            <p class="dn-login-text">

                Sudah memiliki akun?

                <a href="{{ route('login') }}"
                   class="dn-login-link">
                    Masuk
                </a>

            </p>

        </div>

    </div>

</div>

@endsection
