@extends('layouts.app')

@section('title', 'Tambah Kategori Layanan')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">
                Tambah Kategori Layanan
            </h1>

            <p class="page-description">
                Tambahkan kategori layanan baru Dear Nails Studio.
            </p>

        </div>

    </div>

    {{-- Form tambah kategori --}}
    <div class="card master-form-card">

        <div class="card-header">

            <h5 class="mb-0">
                Informasi Kategori
            </h5>

        </div>

        <div class="card-body">

            <form action="{{ route('kategori-layanan.store') }}"
                  method="POST">

                @csrf

                @include('kategori-layanan.form')

                {{-- Tombol aksi --}}
                <div class="master-form-actions">

                    <a href="{{ route('kategori-layanan.index') }}"
                       class="btn btn-outline-secondary">

                        <i class="bi bi-arrow-left me-2"></i>
                        Kembali

                    </a>

                    <button type="submit" class="btn btn-primary">

                        <i class="bi bi-check-lg me-2"></i>
                        Simpan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
