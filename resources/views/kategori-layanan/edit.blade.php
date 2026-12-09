@extends('layouts.app')

@section('title', 'Edit Kategori Layanan')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2>Edit Kategori Layanan</h2>
        <p class="text-muted">
            Perbarui informasi kategori layanan.
        </p>
    </div>

    <div class="card">

        <div class="card-body p-4">

            <form action="{{ route('kategori-layanan.update', $kategori->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                @include('kategori-layanan.form')

                <div class="d-flex gap-2 mt-4">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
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
