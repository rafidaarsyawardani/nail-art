@extends('layouts.app')

@section('title', 'Edit Jadwal Nailist')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2>Edit Jadwal Nailist</h2>
        <p class="text-muted">
            Perbarui jadwal dan ketersediaan nailist.
        </p>
    </div>

    @error('jadwal')
        <div class="alert alert-danger">
            {{ $message }}
        </div>
    @enderror

    <div class="card">

        <div class="card-body p-4">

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
