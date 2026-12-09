
@extends('layouts.app')

@section('title', 'Riwayat Pembayaran')

@section('content')

<div class="container py-4">

    <div class="mb-4">
        <h3>Riwayat Pembayaran</h3>
        <p class="text-muted">
            Berikut daftar transaksi pembayaran reservasi nail art kamu.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($pembayaran->count() > 0)

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Kode Reservasi</th>
                                <th>Jenis Pembayaran</th>
                                <th>Nominal</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($pembayaran as $index => $item)

                                <tr>
                                    <td>
                                        {{ $pembayaran->firstItem() + $index }}
                                    </td>

                                    <td>
                                        #{{ $item->reservasi_id }}
                                    </td>

                                    <td>
                                        @if($item->jenis_pembayaran === 'dp')
                                            DP 50%
                                        @else
                                            Pelunasan
                                        @endif
                                    </td>

                                    <td>
                                        Rp {{ number_format($item->nominal, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $item->metode_pembayaran ?? '-')) }}
                                    </td>

                                    <td>
                                        @if($item->status === 'menunggu')
                                            <span class="badge bg-warning text-dark">
                                                Menunggu Verifikasi
                                            </span>
                                        @elseif($item->status === 'terverifikasi')
                                            <span class="badge bg-success">
                                                Terverifikasi
                                            </span>
                                        @elseif($item->status === 'ditolak')
                                            <span class="badge bg-danger">
                                                Ditolak
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ ucfirst($item->status) }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $item->created_at->format('d-m-Y H:i') }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="mt-3">
                    {{ $pembayaran->links() }}
                </div>

            </div>
        </div>

    @else

        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">

                <h5>Belum Ada Riwayat Pembayaran</h5>

                <p class="text-muted mb-0">
                    Riwayat pembayaran reservasi kamu akan muncul di sini.
                </p>

            </div>
        </div>

    @endif

</div>

@endsection
