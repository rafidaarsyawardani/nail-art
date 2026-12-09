
@extends('layouts.app')

@section('title', 'Pembayaran DP')

@section('content')

<div class="container py-4">

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white py-3">
                    <h4 class="mb-0">Pembayaran DP Reservasi</h4>
                </div>

                <div class="card-body">

                    <h5 class="mb-3">Detail Reservasi</h5>

                    <table class="table table-bordered">
                        <tr>
                            <th width="40%">Kode Reservasi</th>
                            <td>{{ $reservasi->id }}</td>
                        </tr>

                        <tr>
                            <th>Total Harga</th>
                            <td>
                                Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}
                            </td>
                        </tr>

                        <tr>
                            <th>DP (50%)</th>
                            <td class="fw-bold text-success">
                                Rp {{ number_format($dp, 0, ',', '.') }}
                            </td>
                        </tr>

                        <tr>
                            <th>Sisa Pelunasan</th>
                            <td>
                                Rp {{ number_format($reservasi->total_harga - $dp, 0, ',', '.') }}
                            </td>
                        </tr>
                    </table>

                    <div class="alert alert-info">
                        Pembayaran DP wajib dilakukan sebesar 50%
                        dari total harga reservasi sebelum pengerjaan dimulai.
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('pembayaran.dp.store', $reservasi->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label">
                                Metode Pembayaran DP
                            </label>

                            <select name="metode_pembayaran"
                                    class="form-select"
                                    required>

                                <option value="">Pilih metode pembayaran</option>
                                <option value="qris">QRIS</option>
                                <option value="transfer_bank">Transfer Bank</option>

                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Upload Bukti Pembayaran
                            </label>

                            <input type="file"
                                   name="bukti_pembayaran"
                                   class="form-control"
                                   accept=".jpg,.jpeg,.png"
                                   required>

                            <small class="text-muted">
                                Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                            </small>
                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="{{ route('reservasi.show', $reservasi->id) }}"
                               class="btn btn-secondary">
                                Kembali
                            </a>

                            <button type="submit"
                                    class="btn btn-primary">
                                Kirim Bukti Pembayaran
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
