@extends('layouts.app')

@section('title', 'Tambah Jadwal Nailist')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2>Tambah Jadwal Nailist</h2>
        <p class="text-muted">
            Tambahkan jadwal ketersediaan nailist.
        </p>
    </div>

    <div class="card">

        <div class="card-body p-4">

            <form action="{{ route('jadwal-nailist.store') }}"
                  method="POST">

                @csrf

                @include('jadwal-nailist.form')

            </form>

        </div>

    </div>

</div>

@endsection
