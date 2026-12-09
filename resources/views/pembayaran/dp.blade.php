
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

                        {{-- Metode pembayaran --}}
                        <div class="mb-3">

                            <label for="metode_pembayaran" class="form-label">
                                Metode Pembayaran DP
                            </label>

                            <select name="metode_pembayaran"
                                    id="metode_pembayaran"
                                    class="form-select"
                                    required>

                                <option value="">Pilih metode pembayaran</option>

                                <option value="qris"
                                    @selected(old('metode_pembayaran') === 'qris')>
                                    QRIS
                                </option>

                                <option value="transfer_bank"
                                    @selected(old('metode_pembayaran') === 'transfer_bank')>
                                    Transfer Bank
                                </option>

                            </select>
                        </div>

                        {{-- INFORMASI QRIS --}}
                        <div id="informasi-qris"
                             class="mb-4 p-3 border rounded text-center"
                             style="display:none;">

                            <h5 class="mb-3">Pembayaran melalui QRIS</h5>

                            <p class="text-muted">
                                Scan kode QRIS berikut menggunakan aplikasi
                                pembayaran yang mendukung QRIS.
                            </p>

                            <div class="mb-3">
                                <img src="{{ asset('images/qris-nail-art.jpeg') }}"
                                     alt="QRIS Nail Art"
                                     class="img-fluid rounded border p-2"
                                     style="max-width:320px;">
                            </div>

                            <div class="alert alert-light border mb-0">
                                <div class="text-muted small">
                                    Atas Nama
                                </div>

                                <strong>VELISA DWI AGUSTIN</strong>

                                <hr>

                                <div class="text-muted small">
                                    Nominal Pembayaran DP
                                </div>

                                <h4 class="text-success mb-0">
                                    Rp {{ number_format($dp, 0, ',', '.') }}
                                </h4>
                            </div>

                        </div>

                        {{-- INFORMASI TRANSFER BANK --}}
                        <div id="informasi-transfer"
                             class="mb-4 p-3 border rounded"
                             style="display:none;">

                            <h5 class="mb-3">Transfer Bank</h5>

                            <p class="text-muted">
                                Pilih bank tujuan untuk melihat informasi rekening.
                            </p>

                            <div class="mb-3">

                                <label for="pilihan_bank" class="form-label">
                                    Pilih Bank
                                </label>

                                <select id="pilihan_bank"
                                        class="form-select">

                                    <option value="">
                                        Pilih bank tujuan
                                    </option>

                                    <option value="BRI">Bank BRI</option>
                                    <option value="Mandiri">Bank Mandiri</option>
                                    <option value="BCA">Bank BCA</option>
                                    <option value="BNI">Bank BNI</option>
                                    <option value="SeaBank">SeaBank</option>

                                </select>

                            </div>

                            <div id="detail-rekening"
                                 class="alert alert-light border"
                                 style="display:none;">

                                <table class="table table-borderless mb-2">

                                    <tr>
                                        <th width="40%">Nama Bank</th>
                                        <td id="nama-bank"></td>
                                    </tr>

                                    <tr>
                                        <th>Nomor Rekening</th>
                                        <td id="nomor-rekening"></td>
                                    </tr>

                                    <tr>
                                        <th>Atas Nama</th>
                                        <td>VELISA DWI AGUSTIN</td>
                                    </tr>

                                    <tr>
                                        <th>Nominal Transfer</th>
                                        <td class="fw-bold text-success">
                                            Rp {{ number_format($dp, 0, ',', '.') }}
                                        </td>
                                    </tr>

                                </table>

                            </div>

                        </div>

                        {{-- Upload bukti pembayaran --}}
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

<script>
document.addEventListener('DOMContentLoaded', function () {

    const metode = document.getElementById('metode_pembayaran');

    const informasiQris = document.getElementById('informasi-qris');

    const informasiTransfer = document.getElementById('informasi-transfer');

    const pilihanBank = document.getElementById('pilihan_bank');

    const detailRekening = document.getElementById('detail-rekening');

    const namaBank = document.getElementById('nama-bank');

    const nomorRekening = document.getElementById('nomor-rekening');

    // Data rekening simulasi untuk tampilan demo.
    // Ganti dengan nomor rekening resmi sebelum digunakan.
    const rekening = {
        BRI: '000000000000000',
        Mandiri: '000000000000000',
        BCA: '000000000000000',
        BNI: '000000000000000',
        SeaBank: '000000000000000'
    };

    function tampilkanMetode() {

        informasiQris.style.display = 'none';
        informasiTransfer.style.display = 'none';

        if (metode.value === 'qris') {
            informasiQris.style.display = 'block';
        }

        if (metode.value === 'transfer_bank') {
            informasiTransfer.style.display = 'block';
        }
    }

    function tampilkanRekening() {

        const bank = pilihanBank.value;

        if (bank && rekening[bank]) {

            namaBank.textContent = bank;
            nomorRekening.textContent = rekening[bank];

            detailRekening.style.display = 'block';

        } else {

            detailRekening.style.display = 'none';

        }
    }

    metode.addEventListener('change', tampilkanMetode);

    pilihanBank.addEventListener('change', tampilkanRekening);

    tampilkanMetode();

});
</script>

@endsection
