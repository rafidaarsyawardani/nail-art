@extends('layouts.app')

@section('title', 'Tambah Kategori Layanan')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2>Tambah Kategori Layanan</h2>
        <p class="text-muted">
            Tambahkan kategori layanan baru.
        </p>
    </div>

    <div class="card">

        <div class="card-body p-4">

            <form action="{{ route('kategori-layanan.store') }}"
                  method="POST">

                @csrf

                @include('kategori-layanan.form')

                <div class="d-flex gap-2 mt-4">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan
                    </button>

                    <a href="{{ route('kategori-layanan.index') }}"
                       class="btn btn-outline-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
