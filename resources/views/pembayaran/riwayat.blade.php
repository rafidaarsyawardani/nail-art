@extends('layouts.app')

@section('title', 'Riwayat Pembayaran')

@section('content')

@php
    $daftarJenis = [
        'dp' => 'DP 50%',
        'pelunasan' => 'Pelunasan',
    ];

    $daftarMetode = [
        'tunai' => 'Tunai',
        'qris' => 'QRIS',
        'transfer_bank' => 'Transfer Bank',
    ];

    $daftarStatus = [
        'menunggu' => 'Menunggu Verifikasi',
        'terverifikasi' => 'Terverifikasi',
        'ditolak' => 'Ditolak',
    ];

    $warnaStatus = [
        'menunggu' => 'badge-soft-warning',
        'terverifikasi' => 'badge-soft-success',
        'ditolak' => 'badge-soft-danger',
    ];

    $adaFilter = request()->anyFilled([
        'jenis',
        'status',
    ]);
@endphp

<div class="container py-4 pembayaran-history-page">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">
                Riwayat Pembayaran
            </h1>

            <p class="page-description">
                Pantau seluruh transaksi pembayaran reservasi nail art kamu.
            </p>

        </div>

        <a href="{{ route('reservasi.index') }}"
           class="btn btn-outline-primary">

            <i class="bi bi-calendar-check me-2"></i>
            Riwayat Reservasi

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

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- Daftar pembayaran --}}
    <div class="card mb-4">

        <div class="card-header d-flex flex-wrap
                    justify-content-between align-items-center gap-2">

            <div>

                <h5 class="fw-semibold mb-1">
                    Daftar Pembayaran
                </h5>

                <p class="text-muted small mb-0">
                    Informasi pembayaran DP dan pelunasan reservasi.
                </p>

            </div>

            <span class="badge badge-soft-primary">

                {{ $pembayaran->total() }} transaksi

            </span>

        </div>

        <div class="card-body">

            {{-- Filter pembayaran --}}
            <form action="{{ route('pembayaran.riwayat') }}"
                  method="GET"
                  class="mb-4">

                <div class="row g-3 align-items-end">

                    {{-- Jenis pembayaran --}}
                    <div class="col-lg-4 col-md-6">

                        <label for="jenis" class="form-label">
                            Jenis Pembayaran
                        </label>

                        <select name="jenis"
                                id="jenis"
                                class="form-select @error('jenis') is-invalid @enderror">

                            <option value="">
                                Semua Jenis Pembayaran
                            </option>

                            @foreach($daftarJenis as $nilai => $label)

                                <option value="{{ $nilai }}"
                                    @selected($jenis === $nilai)>

                                    {{ $label }}

                                </option>

                            @endforeach

                        </select>

                        @error('jenis')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    {{-- Status pembayaran --}}
                    <div class="col-lg-4 col-md-6">

                        <label for="status" class="form-label">
                            Status Pembayaran
                        </label>

                        <select name="status"
                                id="status"
                                class="form-select @error('status') is-invalid @enderror">

                            <option value="">
                                Semua Status
                            </option>

                            <option value="menunggu"
                                @selected($status === 'menunggu')>

                                Menunggu Verifikasi

                            </option>

                            <option value="terverifikasi"
                                @selected($status === 'terverifikasi')>

                                Terverifikasi

                            </option>

                        </select>

                        @error('status')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    {{-- Tombol filter --}}
                    <div class="col-lg-4">

                        <div class="d-flex gap-2">

                            <button type="submit"
                                    class="btn btn-primary">

                                <i class="bi bi-funnel me-1"></i>
                                Filter

                            </button>

                            <a href="{{ route('pembayaran.riwayat') }}"
                               class="btn btn-outline-secondary">

                                <i class="bi bi-arrow-clockwise me-1"></i>
                                Reset

                            </a>

                        </div>

                    </div>

                </div>

            </form>

            {{-- Tabel riwayat pembayaran --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead>

                        <tr>

                            <th class="text-center">No.</th>
                            <th>Kode Reservasi</th>
                            <th>Jenis Pembayaran</th>
                            <th>Nominal</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="text-center">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($pembayaran as $item)

                            <tr>

                                {{-- Nomor --}}
                                <td class="text-center">

                                    {{ $pembayaran->firstItem() + $loop->index }}

                                </td>

                                {{-- Kode reservasi --}}
                                <td>

                                    <a href="{{ route('reservasi.show', $item->reservasi_id) }}"
                                       class="fw-medium text-decoration-none">

                                        #{{ $item->reservasi_id }}

                                    </a>

                                </td>

                                {{-- Jenis pembayaran --}}
                                <td>

                                    <span class="badge {{ $item->jenis_pembayaran === 'dp'
                                        ? 'badge-soft-primary'
                                        : 'badge-soft-info' }}">

                                        {{ $daftarJenis[$item->jenis_pembayaran]
                                            ?? ucfirst($item->jenis_pembayaran) }}

                                    </span>

                                </td>

                                {{-- Nominal --}}
                                <td class="fw-semibold text-nowrap">

                                    Rp{{ number_format(
                                        $item->nominal,
                                        0, ',', '.'
                                    ) }}

                                </td>

                                {{-- Metode pembayaran --}}
                                <td class="text-nowrap">

                                    {{ $daftarMetode[$item->metode_pembayaran]
                                        ?? '-' }}

                                </td>

                                {{-- Status pembayaran --}}
                                <td>

                                    <span class="badge {{ $warnaStatus[$item->status]
                                        ?? 'badge-soft-secondary' }}">

                                        {{ $daftarStatus[$item->status]
                                            ?? ucfirst($item->status) }}

                                    </span>

                                </td>

                                {{-- Tanggal pembayaran --}}
                                <td class="text-nowrap">

                                    {{ $item->created_at?->format('d/m/Y H:i')
                                        ?? '-' }}

                                </td>

                                {{-- Tombol aksi --}}
                                <td>

                                    <div class="action-group">

                                        <a href="{{ route('reservasi.show', $item->reservasi_id) }}"
                                           class="btn btn-outline-primary btn-action"
                                           title="Detail Reservasi"
                                           aria-label="Detail Reservasi">

                                            <i class="bi bi-eye"></i>

                                        </a>

                                        @if($item->bukti_pembayaran)

                                            <a href="{{ asset('storage/' . $item->bukti_pembayaran) }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="btn btn-outline-secondary btn-action"
                                               title="Lihat Bukti Pembayaran"
                                               aria-label="Lihat Bukti Pembayaran">

                                                <i class="bi bi-image"></i>

                                            </a>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8">

                                    <div class="empty-state">

                                        <i class="bi bi-wallet2 empty-state-icon"></i>

                                        <h5>

                                            {{ $adaFilter
                                                ? 'Pembayaran Tidak Ditemukan'
                                                : 'Belum Ada Riwayat Pembayaran' }}

                                        </h5>

                                        <p class="mb-3">

                                            @if($adaFilter)

                                                Tidak ada transaksi pembayaran
                                                yang sesuai dengan filter.

                                            @else

                                                Riwayat pembayaran reservasi
                                                kamu akan muncul di sini.

                                            @endif

                                        </p>

                                        @if($adaFilter)

                                            <a href="{{ route('pembayaran.riwayat') }}"
                                               class="btn btn-outline-primary btn-sm">

                                                <i class="bi bi-arrow-clockwise me-1"></i>
                                                Tampilkan Semua Pembayaran

                                            </a>

                                        @else

                                            <a href="{{ route('reservasi.index') }}"
                                               class="btn btn-primary btn-sm">

                                                <i class="bi bi-calendar-check me-1"></i>
                                                Lihat Reservasi

                                            </a>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            @if($pembayaran->hasPages())

                <div class="mt-4">

                    {{ $pembayaran->links('pagination::bootstrap-5') }}

                </div>

            @endif

        </div>

    </div>

    {{-- Informasi pembayaran --}}
    <div class="pembayaran-info mb-4">

        <i class="bi bi-info-circle"></i>

        <p>
            Pembayaran DP akan diperiksa terlebih dahulu oleh admin.
            Pembayaran yang telah berhasil diverifikasi akan
            ditandai dengan status Terverifikasi.
            Pelunasan dicatat setelah pengerjaan nail art selesai.
        </p>

    </div>

</div>

@endsection
