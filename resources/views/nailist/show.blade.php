@extends('layouts.app')

@section('title', 'Detail Nailist')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">
                Detail Nailist
            </h1>

            <p class="page-description">
                Informasi lengkap nailist beserta akun login.
            </p>

        </div>

        <a href="{{ route('nailist.index') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-2"></i>
            Kembali

        </a>

    </div>

    {{-- Informasi nailist --}}
    <div class="card mb-4">

        <div class="card-header d-flex flex-wrap
                    justify-content-between align-items-center gap-2">

            <h5 class="mb-0 fw-semibold">
                Informasi Nailist
            </h5>

            <a href="{{ route('nailist.edit', $nailist->id) }}"
               class="btn btn-outline-warning btn-sm">

                <i class="bi bi-pencil-square me-1"></i>
                Edit Nailist

            </a>

        </div>

        <div class="card-body p-4">

            <div class="row g-3">

                {{-- Nama nailist --}}
                <div class="col-md-3 text-muted">
                    Nama Nailist
                </div>

                <div class="col-md-9 fw-semibold">
                    {{ $nailist->nama_nailist }}
                </div>

                {{-- Spesialisasi --}}
                <div class="col-md-3 text-muted">
                    Spesialisasi
                </div>

                <div class="col-md-9">
                    {{ $nailist->spesialisasi ?? '-' }}
                </div>

                {{-- Deskripsi --}}
                <div class="col-md-3 text-muted">
                    Deskripsi
                </div>

                <div class="col-md-9 text-break">
                    {{ $nailist->deskripsi ?? 'Belum ada deskripsi.' }}
                </div>

                {{-- Status nailist --}}
                <div class="col-md-3 text-muted">
                    Status Nailist
                </div>

                <div class="col-md-9">

                    @if($nailist->status_aktif)

                        <span class="badge badge-soft-success">
                            Aktif
                        </span>

                    @else

                        <span class="badge badge-soft-secondary">
                            Nonaktif
                        </span>

                    @endif

                </div>

                {{-- Jumlah jadwal --}}
                <div class="col-md-3 text-muted">
                    Jumlah Jadwal
                </div>

                <div class="col-md-9">

                    <span class="badge badge-soft-primary">

                        <i class="bi bi-calendar3 me-1"></i>

                        {{ $nailist->jadwal_count }} jadwal

                    </span>

                </div>

                {{-- Jumlah reservasi --}}
                <div class="col-md-3 text-muted">
                    Jumlah Reservasi
                </div>

                <div class="col-md-9">

                    <span class="badge badge-soft-primary">

                        <i class="bi bi-journal-check me-1"></i>

                        {{ $nailist->reservasi_count }} reservasi

                    </span>

                </div>

                {{-- Tanggal dibuat --}}
                <div class="col-md-3 text-muted">
                    Tanggal Dibuat
                </div>

                <div class="col-md-9">

                    {{ $nailist->created_at?->format('d/m/Y H:i') ?? '-' }}

                </div>

                {{-- Terakhir diperbarui --}}
                <div class="col-md-3 text-muted">
                    Terakhir Diperbarui
                </div>

                <div class="col-md-9">

                    {{ $nailist->updated_at?->format('d/m/Y H:i') ?? '-' }}

                </div>

            </div>

        </div>

    </div>

    {{-- Informasi akun login --}}
    <div class="card mb-4">

        <div class="card-header">

            <h5 class="mb-0 fw-semibold">
                Informasi Akun Login
            </h5>

        </div>

        <div class="card-body p-4">

            <div class="row g-3">

                {{-- Email --}}
                <div class="col-md-3 text-muted">
                    Email
                </div>

                <div class="col-md-9 text-break">

                    {{ $nailist->user?->email ?? 'Belum memiliki akun' }}

                </div>

                {{-- Role --}}
                <div class="col-md-3 text-muted">
                    Role
                </div>

                <div class="col-md-9">

                    @if($nailist->user?->userRole?->role)

                        <span class="badge badge-soft-primary">

                            {{ ucfirst($nailist->user->userRole->role->nama_role) }}

                        </span>

                    @else

                        <span class="text-muted">-</span>

                    @endif

                </div>

                {{-- Status akun --}}
                <div class="col-md-3 text-muted">
                    Status Akun
                </div>

                <div class="col-md-9">

                    @if(!$nailist->user)

                        <span class="badge badge-soft-warning">
                            Belum Terhubung
                        </span>

                    @elseif($nailist->user->userRole?->role?->nama_role !== 'nailist')

                        <span class="badge badge-soft-danger">
                            Role Tidak Sesuai
                        </span>

                    @elseif($nailist->status_aktif)

                        <span class="badge badge-soft-success">
                            Aktif
                        </span>

                    @else

                        <span class="badge badge-soft-secondary">
                            Nonaktif
                        </span>

                    @endif

                </div>

            </div>

            {{-- Informasi akun belum terhubung --}}
            @if(!$nailist->user)

                <div class="alert alert-warning mt-4 mb-0">

                    <div class="d-flex align-items-start gap-2">

                        <i class="bi bi-exclamation-triangle"></i>

                        <div>

                            <div class="fw-semibold mb-1">
                                Akun Login Belum Terhubung
                            </div>

                            <p class="mb-3">

                                Nailist ini belum memiliki akun login.
                                Silakan lengkapi informasi email dan
                                password untuk membuat akun nailist.

                            </p>

                            <a href="{{ route('nailist.edit', $nailist->id) }}"
                               class="btn btn-outline-warning btn-sm">

                                <i class="bi bi-person-plus me-1"></i>
                                Lengkapi Akun Login

                            </a>

                        </div>

                    </div>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
