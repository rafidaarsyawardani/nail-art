@extends('layouts.app')

@section('content')
<div class="container">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">

        <div class="card-header">
            Detail Reservasi #{{ $reservasi->id }}
        </div>

        <div class="card-body">

            <h4>Informasi Reservasi</h4>

            <div class="row mt-3">

                <div class="col-md-6">
                    <p>
                        <strong>Customer:</strong>
                        {{ $reservasi->user->name }}
                    </p>

                    <p>
                        <strong>Nailist:</strong>
                        {{ $reservasi->nailist->nama_nailist }}
                    </p>

                    <p>
                        <strong>Tanggal:</strong>
                        {{ $reservasi->jadwal->mulai->format('d/m/Y') }}
                    </p>

                    <p>
                        <strong>Jam:</strong>
                        {{ $reservasi->jadwal->mulai->format('H:i') }}
                        -
                        {{ $reservasi->jadwal->selesai->format('H:i') }}
                        WIB
                    </p>
                </div>

                <div class="col-md-6">

                    <p>
                        <strong>Status Reservasi:</strong>

                        @if($reservasi->status === 'pending')
                            <span class="badge bg-warning text-dark">
                                Menunggu Konfirmasi
                            </span>
                        @else
                            {{ ucfirst($reservasi->status) }}
                        @endif
                    </p>

                    <p>
                        <strong>Status Pembayaran:</strong>

                        {{ ucfirst(str_replace(
                            '_',
                            ' ',
                            $reservasi->status_pembayaran
                        )) }}
                    </p>

                    <p>
                        <strong>Tanggal Pemesanan:</strong>

                        {{ $reservasi->created_at->format('d/m/Y H:i') }}
                    </p>

                </div>
            </div>

            <hr>

            <h4>Rincian Layanan</h4>

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead class="table-light">
                        <tr>
                            <th>Layanan</th>
                            <th>Harga</th>
                            <th>Durasi</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($reservasi->detail as $d)
                            <tr>
                                <td>
                                    {{ $d->layanan->nama_layanan }}
                                </td>

                                <td>
                                    Rp{{ number_format($d->harga, 0, ',', '.') }}
                                </td>

                                <td>{{ $d->durasi }} menit</td>

                                <td>{{ $d->jumlah }}</td>

                                <td>
                                    Rp{{ number_format($d->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach

                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="4">
                                Total Harga
                            </th>

                            <th class="text-primary">
                                Rp{{ number_format($reservasi->total_harga, 0, ',', '.') }}
                            </th>
                        </tr>

                        <tr>
                            <th colspan="4">
                                Total Durasi
                            </th>

                            <th>
                                {{ $reservasi->total_durasi }} menit
                            </th>
                        </tr>
                    </tfoot>

                </table>

            </div>

            @if($reservasi->status === 'pending')
                <div class="alert alert-info">
                    Reservasi berhasil diajukan.
                    Silakan menunggu konfirmasi dari Admin.
                </div>
            @endif

            @if(in_array($reservasi->status, ['pending', 'confirmed'])
                && !$reservasi->pembatalan->contains(function ($item) {
                    return in_array($item->status, ['pending', 'approved']);
                }))

                <a href="{{ route('pembatalan.create', $reservasi->id) }}"
                    class="btn btn-danger mb-3">
                        Ajukan Pembatalan
                </a>

            @endif

            <a href="{{ route('reservasi.index') }}"
               class="btn btn-primary">
                Kembali ke Daftar Reservasi
            </a>

            <a href="{{ route('layanan.index') }}"
               class="btn btn-secondary">
                Katalog Layanan
            </a>

        </div>
    </div>

</div>
@endsection
