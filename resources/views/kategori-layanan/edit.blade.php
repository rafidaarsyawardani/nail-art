@extends('layouts.app')

@section('title', 'Edit Kategori Layanan')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">
                Edit Kategori Layanan
            </h1>

            <p class="page-description">
                Perbarui informasi kategori layanan Dear Nails Studio.
            </p>

        </div>

    </div>

    {{-- Form edit kategori --}}
    <div class="card master-form-card">

        <div class="card-header">

            <h5 class="mb-0">
                Informasi Kategori
            </h5>

        </div>

        <div class="card-body">

            <form action="{{ route('kategori-layanan.update', $kategori->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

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
                        Simpan Perubahan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
