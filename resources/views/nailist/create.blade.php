
@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card shadow-sm">

        <div class="card-header">
            Tambah Data Nailist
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