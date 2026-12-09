
@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card shadow-sm">

        <div class="card-header">
            Edit Data Nailist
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