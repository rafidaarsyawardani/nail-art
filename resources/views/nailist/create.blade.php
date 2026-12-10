@extends('layouts.app')

@section('title', 'Tambah Nailist')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">
                Tambah Nailist
            </h1>

            <p class="page-description">
                Tambahkan data nailist beserta akun login Dear Nails Studio.
            </p>

        </div>

    </div>

    {{-- Form tambah nailist --}}
    <div class="card master-form-card">

        <div class="card-header">

            <h5 class="mb-0">
                Informasi Nailist
            </h5>

        </div>

        <div class="card-body">

            <form action="{{ route('nailist.store') }}"
                  method="POST">

                @csrf

                @include('nailist.form')

            </form>

        </div>

    </div>

</div>

@endsection
