@extends('layouts.app')

@section('title', 'Detail Konsultasi')

@section('content')

@php
    $daftarStatus = [
        'pending' => 'Menunggu Respons',
        'responded' => 'Sudah Direspons',
        'completed' => 'Selesai',
    ];

    $warnaStatus = [
        'pending' => 'badge-soft-warning',
        'responded' => 'badge-soft-info',
        'completed' => 'badge-soft-success',
    ];
@endphp

<div class="{{ $role === 'customer'
    ? 'container py-4 konsultasi-page'
    : 'container-fluid' }}">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">
                Detail Konsultasi
            </h1>

            <p class="page-description">
                Informasi pengajuan dan hasil konsultasi
                #{{ $konsultasi->id }}.
            </p>

        </div>

        <a href="{{ route('konsultasi.index') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-2"></i>
            Kembali

        </a>

    </div>

    {{-- Notifikasi berhasil --}}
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

    {{-- Notifikasi gagal --}}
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
                Konsultasi belum dapat diproses.
            </div>

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- Informasi khusus admin --}}
    @if($role === 'admin')

        <div class="konsultasi-notice mb-4">

            <div class="konsultasi-notice-icon">

                <i class="bi bi-info-circle"></i>

            </div>

            <div>

                <h6>Pemantauan Konsultasi</h6>

                <p>
                    Admin hanya memantau konsultasi.
                    Respons dan rekomendasi diberikan oleh
                    nailist yang dipilih customer.
                </p>

            </div>

        </div>

    @endif

    {{-- Informasi pengajuan --}}
    <div class="card konsultasi-card mb-4">

        <div class="card-header d-flex flex-wrap
                    justify-content-between align-items-center gap-2">

            <div>

                <h5 class="fw-semibold mb-1">
                    Informasi Pengajuan
                </h5>

                <p class="text-muted small mb-0">
                    Rincian konsultasi yang diajukan customer.
                </p>

            </div>

            <span class="badge {{ $warnaStatus[$konsultasi->status]
                ?? 'badge-soft-secondary' }}">

                {{ $daftarStatus[$konsultasi->status]
                    ?? ucfirst($konsultasi->status) }}

            </span>

        </div>

        <div class="card-body">

            <div class="row g-4">

                <div class="col-md-6">

                    <div class="row g-3">

                        <div class="col-sm-5 text-muted">
                            ID Konsultasi
                        </div>

                        <div class="col-sm-7 fw-medium">

                            #{{ $konsultasi->id }}

                        </div>

                        <div class="col-sm-5 text-muted">
                            Customer
                        </div>

                        <div class="col-sm-7 fw-medium">

                            {{ $konsultasi->user?->name ?? '-' }}

                        </div>

                        <div class="col-sm-5 text-muted">
                            Nailist Pilihan
                        </div>

                        <div class="col-sm-7 fw-medium">

                            {{ $konsultasi->nailist?->nama_nailist ?? '-' }}

                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="row g-3">

                        <div class="col-sm-5 text-muted">
                            Kategori Layanan
                        </div>

                        <div class="col-sm-7">

                            <span class="badge badge-soft-secondary">

                                {{ $konsultasi->kategori?->nama_kategori ?? '-' }}

                            </span>

                        </div>

                        <div class="col-sm-5 text-muted">
                            Tanggal Pengajuan
                        </div>

                        <div class="col-sm-7">

                            {{ $konsultasi->created_at?->format('d/m/Y H:i')
                                ?? '-' }}

                        </div>

                        <div class="col-sm-5 text-muted">
                            Status Konsultasi
                        </div>

                        <div class="col-sm-7">

                            <span class="badge {{ $warnaStatus[$konsultasi->status]
                                ?? 'badge-soft-secondary' }}">

                                {{ $daftarStatus[$konsultasi->status]
                                    ?? ucfirst($konsultasi->status) }}

                            </span>

                        </div>

                    </div>

                </div>

                {{-- Kisaran budget --}}
                <div class="col-12">

                    <div class="konsultasi-budget-summary">

                        <div class="konsultasi-budget-summary-info">

                            <span class="konsultasi-budget-icon">

                                <i class="bi bi-wallet2"></i>

                            </span>

                            <div>

                                <div class="konsultasi-budget-label">
                                    Kisaran Budget Customer
                                </div>

                                <small class="text-muted">
                                    Acuan rekomendasi layanan nail art.
                                </small>

                            </div>

                        </div>

                        <strong class="konsultasi-budget-value">

                            Rp{{ number_format(
                                $konsultasi->budget_min,
                                0, ',', '.'
                            ) }}

                            -

                            Rp{{ number_format(
                                $konsultasi->budget_max,
                                0, ',', '.'
                            ) }}

                        </strong>

                    </div>

                </div>

                {{-- Permintaan khusus --}}
                <div class="col-12">

                    <div class="konsultasi-text-box">

                        <div class="konsultasi-text-title">

                            <i class="bi bi-chat-left-text me-2"></i>
                            Permintaan Khusus

                        </div>

                        <p class="konsultasi-text-content">{{ $konsultasi->permintaan_khusus ?: 'Tidak ada permintaan khusus.' }}</p>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Foto konsultasi --}}
    <div class="card konsultasi-card mb-4">

        <div class="card-header">

            <h5 class="fw-semibold mb-1">
                Foto Konsultasi
            </h5>

            <p class="text-muted small mb-0">
                Foto kondisi kuku dan referensi desain customer.
            </p>

        </div>

        <div class="card-body">

            <div class="row g-4">

                {{-- Foto kondisi kuku --}}
                <div class="col-md-6">

                    <h6 class="fw-semibold mb-3">
                        Foto Kondisi Kuku
                    </h6>

                    <div class="konsultasi-photo-card">

                        @if($konsultasi->foto_kondisi)

                            <a href="{{ route('konsultasi.foto', [
                                'id' => $konsultasi->id,
                                'jenis' => 'kondisi',
                            ]) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="konsultasi-photo-wrapper">

                                <img src="{{ route('konsultasi.foto', [
                                    'id' => $konsultasi->id,
                                    'jenis' => 'kondisi',
                                ]) }}"
                                     alt="Foto kondisi kuku">

                            </a>

                            <div class="konsultasi-photo-footer">

                                <span>

                                    <i class="bi bi-camera me-1"></i>
                                    Kondisi kuku

                                </span>

                                <a href="{{ route('konsultasi.foto', [
                                    'id' => $konsultasi->id,
                                    'jenis' => 'kondisi',
                                ]) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn btn-outline-primary btn-sm">

                                    <i class="bi bi-arrows-fullscreen me-1"></i>
                                    Lihat Foto

                                </a>

                            </div>

                        @else

                            <div class="konsultasi-photo-placeholder">

                                <i class="bi bi-camera"></i>

                                <span>
                                    Foto tidak tersedia.
                                </span>

                            </div>

                        @endif

                    </div>

                </div>

                {{-- Foto referensi desain --}}
                <div class="col-md-6">

                    <h6 class="fw-semibold mb-3">
                        Foto Referensi Desain
                    </h6>

                    <div class="konsultasi-photo-card">

                        @if($konsultasi->foto_referensi)

                            <a href="{{ route('konsultasi.foto', [
                                'id' => $konsultasi->id,
                                'jenis' => 'referensi',
                            ]) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="konsultasi-photo-wrapper">

                                <img src="{{ route('konsultasi.foto', [
                                    'id' => $konsultasi->id,
                                    'jenis' => 'referensi',
                                ]) }}"
                                     alt="Foto referensi desain">

                            </a>

                            <div class="konsultasi-photo-footer">

                                <span>

                                    <i class="bi bi-image me-1"></i>
                                    Referensi desain

                                </span>

                                <a href="{{ route('konsultasi.foto', [
                                    'id' => $konsultasi->id,
                                    'jenis' => 'referensi',
                                ]) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn btn-outline-primary btn-sm">

                                    <i class="bi bi-arrows-fullscreen me-1"></i>
                                    Lihat Foto

                                </a>

                            </div>

                        @else

                            <div class="konsultasi-photo-placeholder">

                                <i class="bi bi-image"></i>

                                <span>
                                    Tidak ada foto referensi.
                                </span>

                            </div>

                        @endif

                    </div>

                </div>

            </div>

            <div class="konsultasi-notice mt-4">

                <div class="konsultasi-notice-icon">

                    <i class="bi bi-shield-lock"></i>

                </div>

                <div>

                    <h6>Privasi Foto Konsultasi</h6>

                    <p>
                        Foto konsultasi hanya dapat diakses oleh
                        pengguna yang memiliki hak akses.
                    </p>

                </div>

            </div>

        </div>

    </div>

    {{-- Form respons khusus nailist --}}
    @if($role === 'nailist' &&
        $konsultasi->status === 'pending')

        <div class="card konsultasi-card mb-4">

            <div class="card-header">

                <h5 class="fw-semibold mb-1">
                    Berikan Respons Konsultasi
                </h5>

                <p class="text-muted small mb-0">
                    Berikan rekomendasi berdasarkan kondisi kuku,
                    referensi, dan budget customer.
                </p>

            </div>

            <div class="card-body">

                @if($layanan->isEmpty())

                    <div class="alert alert-warning">

                        <i class="bi bi-exclamation-triangle me-2"></i>

                        Belum ada layanan aktif yang dapat
                        direkomendasikan.

                    </div>

                @endif

                <form action="{{ route('konsultasi.respond', $konsultasi->id) }}"
                      method="POST"
                      id="form-respons-konsultasi">

                    @csrf
                    @method('PATCH')

                    <div class="row g-3">

                        {{-- Rekomendasi layanan --}}
                        <div class="col-12">

                            <label for="layanan_id" class="form-label">

                                Rekomendasi Layanan
                                <span class="text-danger">*</span>

                            </label>

                            <select name="layanan_id"
                                    id="layanan_id"
                                    class="form-select @error('layanan_id') is-invalid @enderror"
                                    required>

                                <option value="">
                                    Pilih Layanan
                                </option>

                                @foreach($layanan as $item)

                                    <option value="{{ $item->id }}"
                                            data-harga="{{ $item->harga }}"
                                            data-durasi="{{ $item->durasi }}"
                                        @selected(old('layanan_id') == $item->id)>

                                        {{ $item->nama_layanan }}

                                        - Rp{{ number_format(
                                            $item->harga,
                                            0, ',', '.'
                                        ) }}

                                        ({{ $item->durasi }} menit)

                                    </option>

                                @endforeach

                            </select>

                            @error('layanan_id')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                            <div class="form-text">

                                Pilih layanan yang sesuai dengan
                                kebutuhan customer.

                            </div>

                        </div>

                        {{-- Rekomendasi desain --}}
                        <div class="col-12">

                            <label for="rekomendasi_desain"
                                   class="form-label">

                                Rekomendasi Desain
                                <span class="text-danger">*</span>

                            </label>

                            <textarea name="rekomendasi_desain"
                                      id="rekomendasi_desain"
                                      class="form-control @error('rekomendasi_desain') is-invalid @enderror"
                                      rows="5"
                                      maxlength="3000"
                                      placeholder="Jelaskan rekomendasi desain, warna, bentuk, atau perawatan kuku yang sesuai..."
                                      required>{{ old('rekomendasi_desain') }}</textarea>

                            @error('rekomendasi_desain')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                            <div class="d-flex flex-wrap
                                        justify-content-between gap-2 mt-2">

                                <div class="form-text mt-0">
                                    Maksimal 3000 karakter.
                                </div>

                                <small id="jumlah-karakter-respons"
                                       class="text-muted">

                                    0/3000 karakter

                                </small>

                            </div>

                        </div>

                        {{-- Estimasi harga --}}
                        <div class="col-md-6">

                            <label for="estimasi_harga" class="form-label">

                                Estimasi Harga
                                <span class="text-danger">*</span>

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    Rp
                                </span>

                                <input type="number"
                                       name="estimasi_harga"
                                       id="estimasi_harga"
                                       class="form-control @error('estimasi_harga') is-invalid @enderror"
                                       min="0"
                                       max="2147483647"
                                       step="1"
                                       value="{{ old('estimasi_harga') }}"
                                       placeholder="Contoh: 100000"
                                       required>

                                @error('estimasi_harga')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                        </div>

                        {{-- Estimasi durasi --}}
                        <div class="col-md-6">

                            <label for="estimasi_durasi" class="form-label">

                                Estimasi Durasi
                                <span class="text-danger">*</span>

                            </label>

                            <div class="input-group">

                                <input type="number"
                                       name="estimasi_durasi"
                                       id="estimasi_durasi"
                                       class="form-control @error('estimasi_durasi') is-invalid @enderror"
                                       min="1"
                                       max="2147483647"
                                       step="1"
                                       value="{{ old('estimasi_durasi') }}"
                                       placeholder="Contoh: 90"
                                       required>

                                <span class="input-group-text">
                                    menit
                                </span>

                                @error('estimasi_durasi')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                        </div>

                        <div class="col-12">

                            <div class="form-text">

                                Estimasi awal mengikuti harga dan durasi
                                layanan yang dipilih, tetapi dapat
                                disesuaikan berdasarkan kebutuhan customer.

                            </div>

                            <div id="info-estimasi-budget"
                                 class="small mt-2"
                                 aria-live="polite">
                            </div>

                        </div>

                    </div>

                    {{-- Informasi pemberi respons --}}
                    <div class="konsultasi-notice mt-4">

                        <div class="konsultasi-notice-icon">

                            <i class="bi bi-person-check"></i>

                        </div>

                        <div>

                            <h6>Identitas Pemberi Respons</h6>

                            <p>

                                Respons konsultasi akan dicatat atas nama

                                <strong>
                                    {{ Auth::user()->name }}.
                                </strong>

                            </p>

                        </div>

                    </div>

                    <div class="master-form-actions">

                        <a href="{{ route('konsultasi.index') }}"
                           class="btn btn-outline-secondary">

                            Kembali

                        </a>

                        <button type="submit"
                                id="btn-kirim-respons"
                                class="btn btn-primary"
                                @disabled($layanan->isEmpty())>

                            <i class="bi bi-send me-2"></i>
                            Kirim Respons

                        </button>

                    </div>

                </form>

            </div>

        </div>

    @endif

    {{-- Hasil konsultasi --}}
    @if(in_array($konsultasi->status, [
        'responded',
        'completed'
    ], true))

        <div class="card konsultasi-card mb-4">

            <div class="card-header d-flex flex-wrap
                        justify-content-between align-items-center gap-2">

                <div>

                    <h5 class="fw-semibold mb-1">
                        Hasil Konsultasi
                    </h5>

                    <p class="text-muted small mb-0">
                        Rekomendasi layanan dan desain dari nailist.
                    </p>

                </div>

                <span class="badge badge-soft-success">

                    <i class="bi bi-check-circle me-1"></i>
                    Respons Tersedia

                </span>

            </div>

            <div class="card-body">

                {{-- Identitas pemberi respons --}}
                <div class="row g-3 mb-4">

                    <div class="col-md-6">

                        <div class="konsultasi-detail-label">
                            Direspons Oleh
                        </div>

                        <div class="fw-medium">

                            {{ $konsultasi->pemberiRespons?->name
                                ?? 'Tidak tercatat' }}

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="konsultasi-detail-label">
                            Waktu Respons
                        </div>

                        <div class="fw-medium">

                            {{ $konsultasi->responded_at?->format('d/m/Y H:i')
                                ?? '-' }}

                        </div>

                    </div>

                </div>

                {{-- Layanan rekomendasi --}}
                <div class="konsultasi-service-result mb-4">

                    <div class="konsultasi-result-icon">

                        <i class="bi bi-stars"></i>

                    </div>

                    <div class="flex-grow-1">

                        <div class="konsultasi-detail-label">
                            Layanan Rekomendasi
                        </div>

                        <h5 class="mb-0">

                            {{ $konsultasi->layanan?->nama_layanan
                                ?? '-' }}

                        </h5>

                    </div>

                    @if($konsultasi->layanan &&
                        $konsultasi->layanan->status_aktif)

                        <a href="{{ route('layanan.show', $konsultasi->layanan->id) }}"
                           class="btn btn-outline-primary btn-sm">

                            <i class="bi bi-eye me-1"></i>
                            Detail Layanan

                        </a>

                    @endif

                </div>

                {{-- Rekomendasi desain --}}
                <div class="konsultasi-text-box mb-4">

                    <div class="konsultasi-text-title">

                        <i class="bi bi-chat-left-heart me-2"></i>
                        Rekomendasi Desain

                    </div>

                    <p class="konsultasi-text-content">{{ $konsultasi->rekomendasi_desain ?? '-' }}</p>

                </div>

                {{-- Estimasi harga dan durasi --}}
                <div class="row g-3">

                    <div class="col-md-6">

                        <div class="konsultasi-estimasi-card">

                            <span class="konsultasi-result-icon">

                                <i class="bi bi-wallet2"></i>

                            </span>

                            <span class="konsultasi-estimasi-label">
                                Estimasi Harga
                            </span>

                            <strong class="konsultasi-estimasi-value">

                                @if($konsultasi->estimasi_harga !== null)

                                    Rp{{ number_format(
                                        $konsultasi->estimasi_harga,
                                        0, ',', '.'
                                    ) }}

                                @else

                                    -

                                @endif

                            </strong>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="konsultasi-estimasi-card">

                            <span class="konsultasi-result-icon">

                                <i class="bi bi-clock"></i>

                            </span>

                            <span class="konsultasi-estimasi-label">
                                Estimasi Durasi
                            </span>

                            <strong class="konsultasi-estimasi-value">

                                @if($konsultasi->estimasi_durasi !== null)

                                    {{ $konsultasi->estimasi_durasi }} menit

                                @else

                                    -

                                @endif

                            </strong>

                        </div>

                    </div>

                </div>

                <div class="konsultasi-notice mt-4">

                    <div class="konsultasi-notice-icon">

                        <i class="bi bi-info-circle"></i>

                    </div>

                    <div>

                        <h6>Informasi Estimasi</h6>

                        <p>
                            Harga dan durasi tersebut merupakan estimasi
                            dari nailist. Total harga dan durasi reservasi
                            dihitung berdasarkan layanan yang dipilih
                            pada form reservasi.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    @endif

    {{-- Customer menunggu respons --}}
    @if($role === 'customer' &&
        $konsultasi->status === 'pending')

        <div class="konsultasi-notice mb-4">

            <div class="konsultasi-notice-icon">

                <i class="bi bi-hourglass-split"></i>

            </div>

            <div>

                <h6>Menunggu Respons Nailist</h6>

                <p>

                    Konsultasi kamu sudah berhasil diajukan.
                    Silakan menunggu rekomendasi dari

                    <strong>
                        {{ $konsultasi->nailist?->nama_nailist ?? 'Nailist' }}.
                    </strong>

                </p>

            </div>

        </div>

    @endif

    {{-- Tindakan khusus customer --}}
    @if($role === 'customer' &&
        in_array($konsultasi->status, [
            'responded',
            'completed'
        ], true))

        <div class="card konsultasi-card mb-4">

            <div class="card-header">

                <h5 class="fw-semibold mb-1">
                    Tindakan Selanjutnya
                </h5>

                <p class="text-muted small mb-0">
                    Lanjutkan rekomendasi nailist menjadi reservasi.
                </p>

            </div>

            <div class="card-body">

                @if(!$konsultasi->nailist?->status_aktif)

                    <div class="alert alert-warning">

                        <i class="bi bi-exclamation-triangle me-2"></i>

                        Nailist yang menangani konsultasi ini
                        sedang tidak aktif.

                    </div>

                @else

                    <div class="konsultasi-notice">

                        <div class="konsultasi-notice-icon">

                            <i class="bi bi-calendar-check"></i>

                        </div>

                        <div>

                            <h6>Siap Melakukan Reservasi?</h6>

                            <p>
                                Gunakan hasil konsultasi sebagai acuan
                                dalam memilih layanan dan jadwal
                                pengerjaan nail art.
                            </p>

                        </div>

                    </div>

                @endif

                <div class="master-form-actions">

                    {{-- Selesaikan konsultasi --}}
                    @if($konsultasi->status === 'responded')

                        <form action="{{ route('konsultasi.complete', $konsultasi->id) }}"
                              method="POST"
                              class="m-0"
                              onsubmit="return confirm('Yakin ingin menyelesaikan konsultasi ini?')">

                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                    class="btn btn-outline-success">

                                <i class="bi bi-check-circle me-2"></i>
                                Selesaikan Konsultasi

                            </button>

                        </form>

                    @endif

                    {{-- Lanjutkan reservasi --}}
                    @if($konsultasi->nailist?->status_aktif)

                        <a href="{{ route('reservasi.create', [
                            'konsultasi_id' => $konsultasi->id,
                        ]) }}"
                           class="btn btn-primary">

                            <i class="bi bi-calendar-check me-2"></i>
                            Lanjutkan Reservasi

                        </a>

                    @endif

                </div>

            </div>

        </div>

    @endif

    {{-- Informasi konsultasi selesai --}}
    @if($konsultasi->status === 'completed')

        <div class="alert alert-success mb-4">

            <i class="bi bi-check-circle me-2"></i>

            <strong>Konsultasi telah selesai.</strong>

            @if($konsultasi->completed_at)

                <div class="small mt-1">

                    Diselesaikan pada

                    {{ $konsultasi->completed_at->format('d/m/Y H:i') }}

                </div>

            @endif

        </div>

    @endif

</div>

@if($role === 'nailist' &&
    $konsultasi->status === 'pending')

    @push('scripts')

        <script>
            document.addEventListener('DOMContentLoaded', function () {

                const form = document.getElementById(
                    'form-respons-konsultasi'
                );

                const layanan = document.getElementById(
                    'layanan_id'
                );

                const estimasiHarga = document.getElementById(
                    'estimasi_harga'
                );

                const estimasiDurasi = document.getElementById(
                    'estimasi_durasi'
                );

                const rekomendasi = document.getElementById(
                    'rekomendasi_desain'
                );

                const jumlahKarakter = document.getElementById(
                    'jumlah-karakter-respons'
                );

                const infoBudget = document.getElementById(
                    'info-estimasi-budget'
                );

                const tombolKirim = document.getElementById(
                    'btn-kirim-respons'
                );

                const budgetMin = @json((int) $konsultasi->budget_min);

                const budgetMax = @json((int) $konsultasi->budget_max);

                // Mengisi estimasi berdasarkan layanan
                function isiEstimasi(ubahSemua = false) {

                    const pilihan =
                        layanan.options[layanan.selectedIndex];

                    if (!pilihan.value) {
                        return;
                    }

                    if (ubahSemua || estimasiHarga.value === '') {

                        estimasiHarga.value =
                            pilihan.dataset.harga;

                    }

                    if (ubahSemua || estimasiDurasi.value === '') {

                        estimasiDurasi.value =
                            pilihan.dataset.durasi;

                    }

                    periksaBudget();

                }

                // Memeriksa kesesuaian estimasi dengan budget
                function periksaBudget() {

                    infoBudget.textContent = '';

                    infoBudget.classList.remove(
                        'text-success',
                        'text-warning',
                        'text-danger'
                    );

                    if (
                        estimasiHarga.value === '' ||
                        !estimasiHarga.validity.valid
                    ) {
                        return;
                    }

                    const harga = Number(estimasiHarga.value);

                    if (harga > budgetMax) {

                        infoBudget.textContent =
                            'Estimasi harga melebihi budget maksimum customer.';

                        infoBudget.classList.add('text-danger');

                    } else if (harga < budgetMin) {

                        infoBudget.textContent =
                            'Estimasi harga berada di bawah budget minimum customer.';

                        infoBudget.classList.add('text-warning');

                    } else {

                        infoBudget.textContent =
                            'Estimasi harga sesuai dengan kisaran budget customer.';

                        infoBudget.classList.add('text-success');

                    }

                }

                // Menghitung karakter rekomendasi
                function hitungKarakter() {

                    jumlahKarakter.textContent =
                        rekomendasi.value.length +
                        '/3000 karakter';

                    jumlahKarakter.classList.toggle(
                        'text-danger',
                        rekomendasi.value.length >= 3000
                    );

                }

                layanan.addEventListener('change', function () {

                    isiEstimasi(true);

                });

                estimasiHarga.addEventListener(
                    'input',
                    periksaBudget
                );

                rekomendasi.addEventListener(
                    'input',
                    hitungKarakter
                );

                // Konfirmasi pengiriman respons
                form.addEventListener('submit', function (event) {

                    if (!form.checkValidity()) {

                        event.preventDefault();

                        form.reportValidity();

                        return;

                    }

                    if (!confirm('Kirim respons konsultasi ini?')) {

                        event.preventDefault();

                        return;

                    }

                    tombolKirim.disabled = true;

                    tombolKirim.textContent =
                        'Mengirim Respons...';

                });

                isiEstimasi();

                periksaBudget();

                hitungKarakter();

            });
        </script>

    @endpush

@endif

@endsection
