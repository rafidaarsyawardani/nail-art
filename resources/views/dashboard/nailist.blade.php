@extends('layouts.app')

@section('title', 'Dashboard Nailist')

@section('content')

<div class="container-fluid">

    <h3>Dashboard Nailist</h3>

    <p>Selamat datang, {{ $nailist->nama_nailist }}!</p>

    <div class="row g-3">

        <div class="col-md-4">
            <div class="card p-3">
                <h6>Total Reservasi Saya</h6>
                <h3>{{ $totalReservasi }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <h6>Menunggu Konfirmasi</h6>
                <h3>{{ $menungguKonfirmasi }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <h6>Reservasi Selesai</h6>
                <h3>{{ $reservasiSelesai }}</h3>
            </div>
        </div>

    </div>

</div>

@endsection
