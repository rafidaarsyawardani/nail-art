
@extends('layouts.app')

@section('title', 'Pengelolaan Pembayaran')

@section('content')

<div class="container py-4">

    <div class="mb-4">
        <h3>Pengelolaan Pembayaran</h3>
        <p class="text-muted">
            Kelola verifikasi pembayaran DP dan pencatatan pelunasan customer.
        </p>
    </div>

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

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- PENGAJUAN DP --}}
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Pengajuan Pembayaran DP</h5>
        </div>

        <div class="card-body">

            @if($pengajuanDp->count() > 0)

                <div class="table-responsive">

                    <table class="table table-bordered align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Customer</th>
                                <th>Reservasi</th>
                                <th>Nominal DP</th>
                                <th>Metode</th>
                                <th>Bukti Pembayaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($pengajuanDp as $index => $item)

                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        {{ $item->user->name ?? '-' }}
                                    </td>

                                    <td>
                                        #{{ $item->reservasi_id }}
                                    </td>

                                    <td>
                                        Rp {{ number_format($item->nominal, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $item->metode_pembayaran ?? '-')) }}
                                    </td>

                                    <td>
                                        @if($item->bukti_pembayaran)
                                            <a href="{{ asset('storage/' . $item->bukti_pembayaran) }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="btn btn-sm btn-outline-primary">
                                                Lihat Bukti
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td>
                                        <form action="{{ route('pembayaran.verifikasi-dp', $item->id) }}"
                                              method="POST">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm btn-success"
                                                    onclick="return confirm('Verifikasi pembayaran DP ini?')">
                                                Verifikasi
                                            </button>

                                        </form>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="text-center py-4">
                    <p class="text-muted mb-0">
                        Belum ada pengajuan pembayaran DP.
                    </p>
                </div>

            @endif

        </div>
    </div>

    {{-- PELUNASAN --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Pencatatan Pelunasan</h5>
        </div>

        <div class="card-body">

            @if($reservasiBelumLunas->count() > 0)

                <div class="table-responsive">

                    <table class="table table-bordered align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Customer</th>
                                <th>Reservasi</th>
                                <th>Total Harga</th>
                                <th>Sudah Dibayar</th>
                                <th>Sisa Tagihan</th>
                                <th>Metode Pelunasan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($reservasiBelumLunas as $index => $reservasi)

                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        {{ $reservasi->user->name ?? '-' }}
                                    </td>

                                    <td>
                                        #{{ $reservasi->id }}
                                    </td>

                                    <td>
                                        Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        Rp {{ number_format($reservasi->total_dibayar, 0, ',', '.') }}
                                    </td>

                                    <td class="fw-bold text-danger">
                                        Rp {{ number_format($reservasi->total_harga - $reservasi->total_dibayar, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <form action="{{ route('pembayaran.pelunasan', $reservasi->id) }}"
                                              method="POST">

                                            @csrf

                                            <select name="metode_pembayaran"
                                                    class="form-select form-select-sm"
                                                    required>

                                                <option value="">Pilih metode</option>
                                                <option value="tunai">Tunai</option>
                                                <option value="qris">QRIS</option>
                                                <option value="transfer_bank">Transfer Bank</option>

                                            </select>

                                    </td>

                                    <td>
                                            <button type="submit"
                                                    class="btn btn-sm btn-primary"
                                                    onclick="return confirm('Catat pelunasan reservasi ini?')">
                                                Catat Pelunasan
                                            </button>

                                        </form>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="text-center py-4">
                    <p class="text-muted mb-0">
                        Belum ada reservasi yang menunggu pelunasan.
                    </p>
                </div>

            @endif

        </div>
    </div>

</div>

@endsection