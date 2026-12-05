@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between
                align-items-center mb-4">

        <h2>
            {{ $role === 'admin'
                ? 'Daftar Reservasi Customer'
                : 'Riwayat Reservasi Saya' }}
        </h2>

        @if($role === 'customer')
            <a href="{{ route('reservasi.create') }}"
               class="btn btn-primary">
                + Buat Reservasi
            </a>
        @endif

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>

                            @if($role === 'admin')
                                <th>Customer</th>
                            @endif

                            <th>Nailist</th>
                            <th>Jadwal</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Pembayaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($data as $item)
                            <tr>
                                <td>
                                    {{ $data->firstItem() + $loop->index }}
                                </td>

                                @if($role === 'admin')
                                    <td>{{ $item->user->name }}</td>
                                @endif

                                <td>
                                    {{ $item->nailist->nama_nailist }}
                                </td>

                                <td>
                                    {{ $item->jadwal->mulai->format('d/m/Y') }}

                                    <br>

                                    {{ $item->jadwal->mulai->format('H:i') }}
                                    -
                                    {{ $item->jadwal->selesai->format('H:i') }}
                                </td>

                                <td>
                                    Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if($item->status === 'pending')
                                        <span class="badge bg-warning text-dark">
                                            Menunggu Konfirmasi
                                        </span>
                                    @elseif($item->status === 'confirmed')
                                        <span class="badge bg-success">
                                            Dikonfirmasi
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ ucfirst(str_replace('_', ' ', $item->status_pembayaran)) }}
                                </td>

                                <td>
                                    <a href="{{ route('reservasi.show', $item->id) }}"
                                       class="btn btn-outline-primary btn-sm">
                                        Detail
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="{{ $role === 'admin' ? 8 : 7 }}"
                                    class="text-center">
                                    Belum ada reservasi.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{ $data->links('pagination::bootstrap-5') }}

        </div>
    </div>

</div>
@endsection
