@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card">
        <div class="card-header">
            Tambah Layanan Nail Art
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
