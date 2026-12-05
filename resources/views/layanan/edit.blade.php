@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card">
        <div class="card-header">
            Edit Layanan Nail Art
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
