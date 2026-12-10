@extends('layouts.app')

@section('title', 'Pembayaran DP')

@section('content')

<div class="container py-4 pembayaran-page">

    {{-- Judul halaman --}}
    <div class="pembayaran-header">

        <p class="reservasi-section-label">
            COMPLETE YOUR BOOKING
        </p>

        <h1 class="page-title">
            Pembayaran DP
        </h1>

        <p class="page-description">
            Selesaikan pembayaran uang muka untuk melanjutkan reservasi.
        </p>

    </div>

    {{-- Notifikasi --}}
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Tutup">
            </button>

        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show">

            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Tutup">
            </button>

        </div>

    @endif

    {{-- Validasi --}}
    @if($errors->any())

        <div class="alert alert-danger">

            <div class="fw-semibold mb-2">
                Pembayaran belum dapat diproses.
            </div>

            <ul class="mb-0">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif

    {{-- Ringkasan tagihan --}}
    <div class="card pembayaran-card mb-4">

        <div class="card-header">

            <div class="reservasi-step-heading">

                <span class="reservasi-step-number">
                    1
                </span>

                <div>

                    <h5>Ringkasan Tagihan</h5>

                    <p>
                        Rincian pembayaran reservasi kamu.
                    </p>

                </div>

            </div>

        </div>

        <div class="card-body">

            <div class="row g-4 align-items-stretch">

                <div class="col-md-7">

                    <div class="pembayaran-summary-row">

                        <span>Kode Reservasi</span>

                        <strong>
                            #{{ $reservasi->id }}
                        </strong>

                    </div>

                    <div class="pembayaran-summary-row">

                        <span>Total Harga</span>

                        <strong>

                            Rp{{ number_format(
                                $reservasi->total_harga,
                                0, ',', '.'
                            ) }}

                        </strong>

                    </div>

                    <div class="pembayaran-summary-row">

                        <span>Sisa Pelunasan</span>

                        <strong>

                            Rp{{ number_format(
                                $reservasi->total_harga - $dp,
                                0, ',', '.'
                            ) }}

                        </strong>

                    </div>

                </div>

                <div class="col-md-5">

                    <div class="pembayaran-total-box">

                        <span>Nominal DP (50%)</span>

                        <h3>

                            Rp{{ number_format(
                                $dp, 0, ',', '.'
                            ) }}

                        </h3>

                    </div>

                </div>

            </div>

            <div class="pembayaran-info mt-4">

                <i class="bi bi-info-circle"></i>

                <p>
                    Pembayaran DP sebesar 50% diperlukan untuk
                    melanjutkan proses konfirmasi reservasi.
                    Sisa tagihan dibayarkan setelah pengerjaan selesai.
                </p>

            </div>

        </div>

    </div>

    {{-- Form pembayaran --}}
    <form action="{{ route('pembayaran.dp.store', $reservasi->id) }}"
          method="POST"
          enctype="multipart/form-data"
          id="form-pembayaran-dp">

        @csrf

        {{-- Metode pembayaran --}}
        <div class="card pembayaran-card mb-4">

            <div class="card-header">

                <div class="reservasi-step-heading">

                    <span class="reservasi-step-number">
                        2
                    </span>

                    <div>

                        <h5>Metode Pembayaran</h5>

                        <p>
                            Pilih metode pembayaran yang kamu inginkan.
                        </p>

                    </div>

                </div>

            </div>

            <div class="card-body">

                <div class="row g-3">

                    {{-- QRIS --}}
                    <div class="col-md-6">

                        <label class="pembayaran-method-card">

                            <input type="radio"
                                   name="metode_pembayaran"
                                   id="metode_qris"
                                   value="qris"
                                   class="form-check-input"
                                   @checked(old('metode_pembayaran') === 'qris')
                                   required>

                            <span class="pembayaran-method-icon">

                                <i class="bi bi-qr-code-scan"></i>

                            </span>

                            <span class="pembayaran-method-text">

                                <strong>QRIS</strong>

                                <small>
                                    Bayar menggunakan kode QRIS.
                                </small>

                            </span>

                        </label>

                    </div>

                    {{-- Transfer bank --}}
                    <div class="col-md-6">

                        <label class="pembayaran-method-card">

                            <input type="radio"
                                   name="metode_pembayaran"
                                   id="metode_transfer"
                                   value="transfer_bank"
                                   class="form-check-input"
                                   @checked(old('metode_pembayaran') === 'transfer_bank')
                                   required>

                            <span class="pembayaran-method-icon">

                                <i class="bi bi-bank"></i>

                            </span>

                            <span class="pembayaran-method-text">

                                <strong>Transfer Bank</strong>

                                <small>
                                    Bayar melalui rekening bank.
                                </small>

                            </span>

                        </label>

                    </div>

                </div>

                @error('metode_pembayaran')

                    <div class="text-danger small mt-2">
                        {{ $message }}
                    </div>

                @enderror

                {{-- Informasi QRIS --}}
                <div id="informasi-qris"
                     class="pembayaran-method-detail mt-4"
                     hidden>

                    <div class="text-center">

                        <h5 class="fw-semibold mb-2">
                            Pembayaran melalui QRIS
                        </h5>

                        <p class="text-muted small mb-3">

                            Scan kode QRIS menggunakan aplikasi
                            pembayaran yang mendukung QRIS.

                        </p>

                        <img src="{{ asset('images/qris-nail-art.jpeg') }}"
                             alt="QRIS Dear Nails"
                             class="pembayaran-qris-image">

                        <div class="pembayaran-recipient mt-3">

                            <span>Atas Nama</span>

                            <strong>VELISA DWI AGUSTIN</strong>

                        </div>

                        <div class="pembayaran-nominal mt-3">

                            <span>Nominal Pembayaran</span>

                            <h4>

                                Rp{{ number_format(
                                    $dp, 0, ',', '.'
                                ) }}

                            </h4>

                        </div>

                    </div>

                </div>

                {{-- Informasi transfer bank --}}
                <div id="informasi-transfer"
                     class="pembayaran-method-detail mt-4"
                     hidden>

                    <h5 class="fw-semibold mb-2">
                        Transfer Bank
                    </h5>

                    <p class="text-muted small mb-3">

                        Pilih bank tujuan untuk melihat
                        informasi rekening.

                    </p>

                    <div class="alert alert-warning small">

                        <i class="bi bi-exclamation-triangle me-1"></i>

                        Nomor rekening berikut merupakan data
                        simulasi untuk keperluan demo.
                        Jangan melakukan transfer sungguhan.

                    </div>

                    <label for="pilihan_bank" class="form-label">

                        Bank Tujuan
                        <span class="text-danger">*</span>

                    </label>

                    <select id="pilihan_bank"
                            class="form-select">

                        <option value="">
                            Pilih Bank Tujuan
                        </option>

                        <option value="BRI">
                            Bank BRI
                        </option>

                        <option value="Mandiri">
                            Bank Mandiri
                        </option>

                        <option value="BCA">
                            Bank BCA
                        </option>

                        <option value="BNI">
                            Bank BNI
                        </option>

                        <option value="SeaBank">
                            SeaBank
                        </option>

                    </select>

                    {{-- Detail rekening --}}
                    <div id="detail-rekening"
                         class="pembayaran-bank-detail mt-3"
                         hidden>

                        <div class="pembayaran-summary-row">

                            <span>Nama Bank</span>

                            <strong id="nama-bank"></strong>

                        </div>

                        <div class="pembayaran-summary-row">

                            <span>Nomor Rekening</span>

                            <strong id="nomor-rekening"></strong>

                        </div>

                        <div class="pembayaran-summary-row">

                            <span>Atas Nama</span>

                            <strong>VELISA DWI AGUSTIN</strong>

                        </div>

                        <div class="pembayaran-nominal mt-3">

                            <span>Nominal Transfer</span>

                            <h4>

                                Rp{{ number_format(
                                    $dp, 0, ',', '.'
                                ) }}

                            </h4>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- Bukti pembayaran --}}
        <div class="card pembayaran-card mb-4">

            <div class="card-header">

                <div class="reservasi-step-heading">

                    <span class="reservasi-step-number">
                        3
                    </span>

                    <div>

                        <h5>Unggah Bukti Pembayaran</h5>

                        <p>
                            Unggah bukti pembayaran untuk diverifikasi admin.
                        </p>

                    </div>

                </div>

            </div>

            <div class="card-body">

                <label for="bukti_pembayaran" class="form-label">

                    Bukti Pembayaran
                    <span class="text-danger">*</span>

                </label>

                <input type="file"
                       name="bukti_pembayaran"
                       id="bukti_pembayaran"
                       class="form-control @error('bukti_pembayaran') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png"
                       required>

                @error('bukti_pembayaran')

                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>

                @enderror

                <div class="form-text">
                    Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                </div>

                <div id="error-bukti"
                     class="text-danger small mt-2"
                     aria-live="polite">
                </div>

                {{-- Preview bukti pembayaran --}}
                <div id="preview-bukti-wrapper"
                     class="pembayaran-preview-wrapper mt-3"
                     hidden>

                    <div class="d-flex justify-content-between
                                align-items-center gap-2 mb-3">

                        <span class="fw-semibold">
                            Preview Bukti Pembayaran
                        </span>

                        <button type="button"
                                id="hapus-bukti"
                                class="btn btn-outline-danger btn-sm">

                            <i class="bi bi-x-lg me-1"></i>
                            Hapus

                        </button>

                    </div>

                    <img id="preview-bukti"
                         alt="Preview bukti pembayaran"
                         class="pembayaran-preview-image">

                    <p id="nama-file"
                       class="text-muted small text-center mt-3 mb-0">
                    </p>

                </div>

                <div class="pembayaran-info mt-4">

                    <i class="bi bi-shield-check"></i>

                    <p>

                        Bukti pembayaran akan diperiksa oleh admin.
                        Reservasi akan dikonfirmasi setelah
                        pembayaran DP berhasil diverifikasi.

                    </p>

                </div>

                {{-- Tombol aksi --}}
                <div class="master-form-actions">

                    <a href="{{ route('reservasi.show', $reservasi->id) }}"
                       class="btn btn-outline-secondary">

                        <i class="bi bi-arrow-left me-2"></i>
                        Kembali

                    </a>

                    <button type="submit"
                            id="btn-kirim-pembayaran"
                            class="btn btn-primary">

                        <i class="bi bi-send me-2"></i>
                        Kirim Bukti Pembayaran

                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const form = document.getElementById('form-pembayaran-dp');

        const metode = document.querySelectorAll(
            'input[name="metode_pembayaran"]'
        );

        const informasiQris = document.getElementById('informasi-qris');

        const informasiTransfer = document.getElementById('informasi-transfer');

        const pilihanBank = document.getElementById('pilihan_bank');

        const detailRekening = document.getElementById('detail-rekening');

        const namaBank = document.getElementById('nama-bank');

        const nomorRekening = document.getElementById('nomor-rekening');

        const bukti = document.getElementById('bukti_pembayaran');

        const previewWrapper = document.getElementById('preview-bukti-wrapper');

        const preview = document.getElementById('preview-bukti');

        const namaFile = document.getElementById('nama-file');

        const errorBukti = document.getElementById('error-bukti');

        const hapusBukti = document.getElementById('hapus-bukti');

        const tombolKirim = document.getElementById('btn-kirim-pembayaran');

        // Data rekening simulasi untuk demo
        const rekening = {
            BRI: '000000000000000',
            Mandiri: '000000000000000',
            BCA: '000000000000000',
            BNI: '000000000000000',
            SeaBank: '000000000000000'
        };

        let previewUrl = null;

        // Menampilkan informasi metode pembayaran
        function tampilkanMetode() {

            const pilihan = document.querySelector(
                'input[name="metode_pembayaran"]:checked'
            );

            const nilai = pilihan ? pilihan.value : '';

            informasiQris.hidden = nilai !== 'qris';

            informasiTransfer.hidden = nilai !== 'transfer_bank';

            pilihanBank.required = nilai === 'transfer_bank';

            pilihanBank.disabled = nilai !== 'transfer_bank';

            metode.forEach(function (item) {

                item.closest('.pembayaran-method-card')
                    .classList.toggle('selected', item.checked);

            });

        }

        // Menampilkan informasi rekening
        function tampilkanRekening() {

            const bank = pilihanBank.value;

            if (bank && rekening[bank]) {

                namaBank.textContent = bank;

                nomorRekening.textContent = rekening[bank];

                detailRekening.hidden = false;

            } else {

                detailRekening.hidden = true;

            }

        }

        // Menghapus preview gambar
        function resetPreview() {

            if (previewUrl) {

                URL.revokeObjectURL(previewUrl);

                previewUrl = null;

            }

            preview.removeAttribute('src');

            namaFile.textContent = '';

            previewWrapper.hidden = true;

        }

        // Validasi dan preview bukti pembayaran
        function tampilkanBukti() {

            const file = bukti.files[0];

            resetPreview();

            errorBukti.textContent = '';

            bukti.setCustomValidity('');

            if (!file) {
                return;
            }

            const formatValid = [
                'image/jpeg',
                'image/png'
            ];

            if (!formatValid.includes(file.type)) {

                const pesan =
                    'Format gambar harus JPG, JPEG, atau PNG.';

                errorBukti.textContent = pesan;

                bukti.setCustomValidity(pesan);

                return;

            }

            if (file.size > 2 * 1024 * 1024) {

                const pesan =
                    'Ukuran gambar maksimal 2 MB.';

                errorBukti.textContent = pesan;

                bukti.setCustomValidity(pesan);

                return;

            }

            previewUrl = URL.createObjectURL(file);

            preview.src = previewUrl;

            namaFile.textContent = file.name;

            previewWrapper.hidden = false;

        }

        // Menghapus file yang dipilih
        hapusBukti.addEventListener('click', function () {

            bukti.value = '';

            bukti.setCustomValidity('');

            errorBukti.textContent = '';

            resetPreview();

        });

        metode.forEach(function (item) {

            item.addEventListener('change', tampilkanMetode);

        });

        pilihanBank.addEventListener('change', tampilkanRekening);

        bukti.addEventListener('change', tampilkanBukti);

        // Konfirmasi sebelum mengirim pembayaran
        form.addEventListener('submit', function (event) {

            if (!form.checkValidity()) {

                event.preventDefault();

                form.reportValidity();

                return;

            }

            if (!confirm('Kirim bukti pembayaran DP ini?')) {

                event.preventDefault();

            } else {

                tombolKirim.disabled = true;

                tombolKirim.textContent = 'Mengirim Pembayaran...';

            }

        });

        tampilkanMetode();

        tampilkanRekening();

    });
</script>

@endpush

@endsection
