@extends('layouts.app')

@section('title', 'Tambah Jadwal Nailist')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">
                Tambah Jadwal Nailist
            </h1>

            <p class="page-description">
                Tambahkan jadwal ketersediaan nailist untuk reservasi customer.
            </p>

        </div>

    </div>

    {{-- Form tambah jadwal --}}
    <div class="card master-form-card">

        <div class="card-header">

            <h5 class="fw-semibold mb-1">
                Informasi Jadwal
            </h5>

            <p class="text-muted small mb-0">
                Lengkapi informasi jadwal nailist dengan benar.
            </p>

        </div>

        <div class="card-body">

            <form action="{{ route('jadwal-nailist.store') }}"
                  method="POST">

                @csrf

                @include('jadwal-nailist.form')

            </form>

        </div>

    </div>

</div>

@endsection
