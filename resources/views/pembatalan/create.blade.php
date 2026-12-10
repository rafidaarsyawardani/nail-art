@extends('layouts.app')

@section('title', 'Pengajuan Pembatalan')

@section('content')

<div class="container py-4 pembatalan-page">

    {{-- Judul halaman --}}
    <div class="pembatalan-header">

        <p class="reservasi-section-label">
            BOOKING CANCELLATION
        </p>

        <h1 class="page-title">
            Pengajuan Pembatalan
        </h1>

        <p class="page-description">
            Ajukan pembatalan apabila kamu tidak dapat menghadiri jadwal reservasi.
        </p>

    </div>

    {{-- Notifikasi --}}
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

    {{-- Informasi reservasi --}}
    <div class="card pembatalan-card mb-4">

        <div class="card-header">

            <h5 class="fw-semibold mb-1">
                Informasi Reservasi
            </h5>

            <p class="text-muted small mb-0">
                Pastikan reservasi yang akan dibatalkan sudah sesuai.
            </p>

        </div>

        <div class="card-body">

            <div class="pembatalan-summary-row">

                <span>Kode Reservasi</span>

                <strong>
                    #{{ $reservasi->id }}
                </strong>

            </div>

            <div class="pembatalan-summary-row">

                <span>Nailist</span>

                <strong>
                    {{ $reservasi->nailist?->nama_nailist ?? '-' }}
                </strong>

            </div>

            <div class="pembatalan-summary-row">

                <span>Tanggal Reservasi</span>

                <strong>

                    {{ $reservasi->jadwal?->mulai?->format('d/m/Y')
                        ?? '-' }}

                </strong>

            </div>

            <div class="pembatalan-summary-row">

                <span>Waktu Reservasi</span>

                <strong>

                    @if($reservasi->jadwal)

                        {{ $reservasi->jadwal->mulai->format('H:i') }}
                        -
                        {{ $reservasi->jadwal->selesai->format('H:i') }}

                        WIB

                    @else

                        -

                    @endif

                </strong>

            </div>

            <div class="pembatalan-summary-row">

                <span>Status Reservasi</span>

                @if($reservasi->status === 'pending')

                    <span class="badge badge-soft-warning">
                        Menunggu Konfirmasi
                    </span>

                @elseif($reservasi->status === 'confirmed')

                    <span class="badge dashboard-badge-confirmed">
                        Dikonfirmasi
                    </span>

                @else

                    <span class="badge badge-soft-secondary">
                        {{ ucfirst($reservasi->status) }}
                    </span>

                @endif

            </div>

            <div class="pembatalan-summary-row">

                <span>Total Harga</span>

                <strong>

                    Rp{{ number_format(
                        $reservasi->total_harga,
                        0, ',', '.'
                    ) }}

                </strong>

            </div>

            <div class="pembatalan-summary-row">

                <span>Total Dibayar</span>

                <strong class="text-success">

                    Rp{{ number_format(
                        $reservasi->total_dibayar,
                        0, ',', '.'
                    ) }}

                </strong>

            </div>

        </div>

    </div>

    {{-- Informasi pembatalan --}}
    <div class="pembatalan-notice mb-4">

        <div class="pembatalan-notice-icon">

            <i class="bi bi-info-circle"></i>

        </div>

        <div>

            <h6>Ketentuan Pembatalan</h6>

            <p>
                Pengajuan pembatalan akan diperiksa terlebih dahulu
                oleh admin. Reservasi belum dianggap batal sampai
                pengajuan disetujui.
            </p>

            @if($reservasi->total_dibayar > 0)

                <p class="mt-2">

                    Reservasi ini memiliki pembayaran yang sudah tercatat.
                    Hubungi admin untuk informasi lebih lanjut mengenai
                    pembayaran apabila pembatalan disetujui.

                </p>

            @endif

        </div>

    </div>

    {{-- Form pengajuan pembatalan --}}
    <div class="card pembatalan-card mb-4">

        <div class="card-header">

            <h5 class="fw-semibold mb-1">
                Alasan Pembatalan
            </h5>

            <p class="text-muted small mb-0">
                Berikan alasan yang jelas agar admin dapat memproses pengajuanmu.
            </p>

        </div>

        <div class="card-body">

            <form action="{{ route('pembatalan.store', $reservasi->id) }}"
                  method="POST"
                  id="form-pembatalan">

                @csrf

                <label for="alasan" class="form-label">

                    Alasan Pembatalan
                    <span class="text-danger">*</span>

                </label>

                <textarea name="alasan"
                          id="alasan"
                          class="form-control @error('alasan') is-invalid @enderror"
                          rows="5"
                          minlength="5"
                          maxlength="500"
                          placeholder="Tuliskan alasan pembatalan reservasi..."
                          required>{{ old('alasan') }}</textarea>

                @error('alasan')

                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>

                @enderror

                <div class="d-flex flex-wrap
                            justify-content-between gap-2 mt-2">

                    <div class="form-text mt-0">
                        Minimal 5 dan maksimal 500 karakter.
                    </div>

                    <small id="jumlah-karakter"
                           class="text-muted">

                        0/500 karakter

                    </small>

                </div>

                {{-- Tombol aksi --}}
                <div class="master-form-actions">

                    <a href="{{ route('reservasi.show', $reservasi->id) }}"
                       class="btn btn-outline-secondary">

                        <i class="bi bi-arrow-left me-2"></i>
                        Kembali

                    </a>

                    <button type="submit"
                            id="btn-pembatalan"
                            class="btn btn-danger">

                        <i class="bi bi-x-circle me-2"></i>
                        Ajukan Pembatalan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const form = document.getElementById('form-pembatalan');

        const alasan = document.getElementById('alasan');

        const jumlahKarakter = document.getElementById(
            'jumlah-karakter'
        );

        const tombolPembatalan = document.getElementById(
            'btn-pembatalan'
        );

        // Menghitung jumlah karakter
        function hitungKarakter() {

            const panjang = alasan.value.length;

            jumlahKarakter.textContent =
                panjang + '/500 karakter';

            jumlahKarakter.classList.toggle(
                'text-danger',
                panjang >= 500
            );

            alasan.setCustomValidity('');

            if (
                panjang > 0 &&
                alasan.value.trim().length < 5
            ) {

                alasan.setCustomValidity(
                    'Alasan pembatalan minimal 5 karakter.'
                );

            }

        }

        alasan.addEventListener('input', hitungKarakter);

        // Konfirmasi pengajuan pembatalan
        form.addEventListener('submit', function (event) {

            hitungKarakter();

            if (!form.checkValidity()) {

                event.preventDefault();

                form.reportValidity();

                return;

            }

            if (!confirm(
                'Apakah kamu yakin ingin mengajukan pembatalan reservasi ini?'
            )) {

                event.preventDefault();

            } else {

                tombolPembatalan.disabled = true;

                tombolPembatalan.textContent =
                    'Mengirim Pengajuan...';

            }

        });

        hitungKarakter();

    });
</script>

@endpush

@endsection
