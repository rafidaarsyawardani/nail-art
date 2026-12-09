@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Daftar Pengajuan Pembatalan</h2>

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

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>ID Reservasi</th>
                <th>Customer</th>
                <th>Alasan</th>
                <th>Status</th>
                <th>Tanggal Pengajuan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($pembatalan as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->reservasi_id }}</td>
                    <td>{{ $item->user->name }}</td>
                    <td>{{ $item->alasan }}</td>
                    <td>{{ ucfirst($item->status) }}</td>
                    <td>{{ $item->created_at }}</td>
                    <td>
                        <a href="{{ route('pembatalan.show', $item->id) }}"
                        class="btn btn-primary btn-sm">
                            Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">
                        Belum ada pengajuan pembatalan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
