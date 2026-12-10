@extends('layouts.app')

@section('title', 'Detail Layanan')

@section('content')

@php
    $isAdmin = session('user_role') === 'admin';
@endphp

<div class="{{ $isAdmin
    ? 'container-fluid'
    : 'container py-4' }} layanan-page">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">
                Detail Layanan
            </h1>

            <p class="page-description">
                Informasi lengkap layanan nail art Dear Nails Studio.
            </p>

        </div>

        <a href="{{ route('layanan.index') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-2"></i>
            Kembali

        </a>

    </div>

    {{-- Detail layanan --}}
    <div class="card layanan-detail-card">

        <div class="row g-0">

            {{-- Gambar layanan --}}
            <div class="col-lg-6">

                <div class="layanan-detail-image-wrapper">

                    @if($layanan->gambar)

                        <img src="{{ asset('storage/' . $layanan->gambar) }}"
                             alt="{{ $layanan->nama_layanan }}"
                             class="layanan-detail-image">

                    @else

                        <div class="layanan-detail-placeholder">

                            <i class="bi bi-image"></i>

                            <span>Belum ada gambar</span>

                        </div>

                    @endif

                </div>

            </div>

            {{-- Informasi layanan --}}
            <div class="col-lg-6">

                <div class="layanan-detail-content">

                    <div class="d-flex flex-wrap
                                align-items-center
                                justify-content-between gap-2 mb-3">

                        <span class="layanan-detail-category">
                            {{ $layanan->kategori->nama_kategori }}
                        </span>

                        {{-- Status khusus admin --}}
                        @if($isAdmin)

                            @if($layanan->status_aktif)

                                <span class="badge badge-soft-success">
                                    Aktif
                                </span>

                            @else

                                <span class="badge badge-soft-secondary">
                                    Nonaktif
                                </span>

                            @endif

                        @endif

                    </div>

                    <h2 class="layanan-detail-title">
                        {{ $layanan->nama_layanan }}
                    </h2>

                    <p class="layanan-detail-price">

                        Rp{{ number_format(
                            $layanan->harga, 0, ',', '.'
                        ) }}

                    </p>

                    {{-- Model dan durasi --}}
                    <div class="layanan-detail-specifications">

                        @if($layanan->model)

                            <div class="layanan-detail-spec">

                                <div class="layanan-detail-icon">
                                    <i class="bi bi-stars"></i>
                                </div>

                                <div>

                                    <small>Model Nail Art</small>

                                    <p>
                                        {{ ucfirst($layanan->model) }}
                                    </p>

                                </div>

                            </div>

                        @endif

                        <div class="layanan-detail-spec">

                            <div class="layanan-detail-icon">
                                <i class="bi bi-clock"></i>
                            </div>

                            <div>

                                <small>Durasi Pengerjaan</small>

                                <p>
                                    {{ $layanan->durasi }} menit
                                </p>

                            </div>

                        </div>

                    </div>

                    {{-- Deskripsi --}}
                    <div class="layanan-detail-description">

                        <h5>Deskripsi Layanan</h5>

                        <p>
                            {{ $layanan->deskripsi ?? 'Belum ada deskripsi.' }}
                        </p>

                    </div>

                    {{-- Tombol aksi --}}
                    <div class="layanan-detail-actions">

                        @guest

                            <a href="{{ route('login') }}"
                               class="btn btn-primary">

                                <i class="bi bi-calendar-plus me-2"></i>
                                Masuk untuk Reservasi

                            </a>

                        @else

                            {{-- Aksi customer --}}
                            @if(session('user_role') === 'customer'
                                && $layanan->status_aktif)

                                @if(in_array(
                                    $layanan->kategori->kode_kategori,
                                    ['press_on', 'kuku_asli']
                                ))

                                    <a href="{{ route('reservasi.create', [
                                        'layanan_id' => $layanan->id
                                    ]) }}"
                                       class="btn btn-primary">

                                        <i class="bi bi-calendar-plus me-2"></i>
                                        Pesan Sekarang

                                    </a>

                                @else

                                    <a href="{{ route('reservasi.create') }}"
                                       class="btn btn-primary">

                                        <i class="bi bi-calendar-plus me-2"></i>
                                        Pilih dalam Reservasi

                                    </a>

                                @endif

                            @endif

                            {{-- Aksi admin --}}
                            @if($isAdmin)

                                <a href="{{ route('layanan.edit', $layanan->id) }}"
                                   class="btn btn-outline-warning">

                                    <i class="bi bi-pencil-square me-2"></i>
                                    Edit Layanan

                                </a>

                            @endif

                        @endguest

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
