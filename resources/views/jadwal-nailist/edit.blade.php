@extends('layouts.app')

@section('title', 'Edit Jadwal Nailist')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">
                Edit Jadwal Nailist
            </h1>

            <p class="page-description">
                Perbarui jadwal dan ketersediaan nailist.
            </p>

        </div>

    </div>

    {{-- Form edit jadwal --}}
    <div class="card master-form-card">

        <div class="card-header">

            <h5 class="fw-semibold mb-1">
                Informasi Jadwal
            </h5>

            <p class="text-muted small mb-0">
                Sesuaikan waktu dan status ketersediaan nailist.
            </p>

        </div>

        <div class="card-body">

            <form action="{{ route('jadwal-nailist.update', $jadwal->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                @include('jadwal-nailist.form')

            </form>

        </div>

    </div>

</div>

@endsection
