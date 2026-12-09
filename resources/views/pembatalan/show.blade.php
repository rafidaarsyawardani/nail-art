@extends('layouts.app')

@section('content')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="container">
    <h2>Detail Pengajuan Pembatalan</h2>

    <div class="card mb-3">
        <div class="card-header">
            Informasi Pengajuan
        </div>

        <div class="card-body">
            <p>
                <strong>ID Pembatalan:</strong>
                {{ $pembatalan->id }}
            </p>

            <p>
                <strong>Customer:</strong>
                {{ $pembatalan->user->name }}
            </p>

            <p>
                <strong>Alasan Pembatalan:</strong>
                {{ $pembatalan->alasan }}
            </p>

            <p>
                <strong>Status Pengajuan Pembatalan:</strong>
                {{ ucfirst($pembatalan->status) }}
            </p>

            <p>
                <strong>Tanggal Pengajuan:</strong>
                {{ $pembatalan->created_at }}
            </p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            Informasi Reservasi
        </div>

        <div class="card-body">
            <p>
                <strong>ID Reservasi:</strong>
                {{ $pembatalan->reservasi->id }}
            </p>

            <p>
                <strong>Nailist:</strong>
                {{ $pembatalan->reservasi->nailist->nama_nailist }}
            </p>

            <p>
                <strong>Jadwal Mulai:</strong>
                {{ $pembatalan->reservasi->jadwal->mulai }}
            </p>

            <p>
                <strong>Jadwal Selesai:</strong>
                {{ $pembatalan->reservasi->jadwal->selesai }}
            </p>

            <p>
                <strong>Total Harga:</strong>
                Rp{{ number_format($pembatalan->reservasi->total_harga, 0, ',', '.') }}
            </p>

            <p>
                <strong>Total Dibayar:</strong>
                Rp{{ number_format($pembatalan->reservasi->total_dibayar, 0, ',', '.') }}
            </p>

            <p>
                <strong>Status Reservasi:</strong>
                {{ ucfirst($pembatalan->reservasi->status) }}
            </p>
        </div>
    </div>

    @if($pembatalan->status === 'pending')

    <form action="{{ route('pembatalan.approve', $pembatalan->id) }}"
            method="POST"
            class="d-inline">
            @csrf

            <button type="submit"
                    class="btn btn-success"
                    onclick="return confirm('Apakah kamu yakin ingin menyetujui pembatalan ini?')">
                Setujui Pembatalan
            </button>
        </form>

        <form action="{{ route('pembatalan.reject', $pembatalan->id) }}"
            method="POST"
            class="d-inline">
            @csrf

            <button type="submit"
                    class="btn btn-danger"
                    onclick="return confirm('Apakah kamu yakin ingin menolak pembatalan ini?')">
                Tolak Pembatalan
            </button>
        </form>

    @endif

    <a href="{{ route('pembatalan.index') }}"
       class="btn btn-secondary">
        Kembali
    </a>
</div>
@endsection
