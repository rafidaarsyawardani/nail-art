@extends('layouts.app')

@section('title', 'Edit Nailist')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">
                Edit Nailist
            </h1>

            <p class="page-description">
                Perbarui informasi nailist beserta akun login Dear Nails Studio.
            </p>

        </div>

    </div>

    {{-- Form edit nailist --}}
    <div class="card master-form-card">

        <div class="card-header">

            <h5 class="mb-0">
                Informasi Nailist
            </h5>

        </div>

        <div class="card-body">

            <form action="{{ route('nailist.update', $nailist->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                @include('nailist.form')

            </form>

        </div>

    </div>

</div>

@endsection
