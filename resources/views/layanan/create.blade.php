@extends('layouts.app')

@section('title', 'Tambah Layanan')

@section('content')

<div class="container-fluid layanan-page">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">
                Tambah Layanan
            </h1>

            <p class="page-description">
                Tambahkan layanan baru Dear Nails Studio.
            </p>

        </div>

    </div>

    {{-- Form tambah layanan --}}
    <div class="card layanan-form-card">

        <div class="card-header">

            <h5 class="mb-0">
                Informasi Layanan
            </h5>

        </div>

        <div class="card-body">

            <form action="{{ route('layanan.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                @include('layanan.form')

            </form>

        </div>

    </div>

</div>

@endsection
