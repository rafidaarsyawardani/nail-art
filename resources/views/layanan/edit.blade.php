@extends('layouts.app')

@section('title', 'Edit Layanan')

@section('content')

<div class="container-fluid layanan-page">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">
                Edit Layanan
            </h1>

            <p class="page-description">
                Perbarui informasi layanan nail art Dear Nails Studio.
            </p>

        </div>

    </div>

    {{-- Form edit layanan --}}
    <div class="card layanan-form-card">

        <div class="card-header">

            <h5 class="mb-0">
                Informasi Layanan
            </h5>

        </div>

        <div class="card-body">

            <form action="{{ route('layanan.update', $layanan->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                @include('layanan.form')

            </form>

        </div>

    </div>

</div>

@endsection
