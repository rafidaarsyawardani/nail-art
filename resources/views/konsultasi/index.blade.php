@extends('layouts.app')

@section('title', 'Daftar Konsultasi')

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

    $jumlahKolom = $role === 'admin' ? 9 : 8;

    $adaFilter = request()->anyFilled([
        'cari',
        'status',
        'kategori_id',
        'tanggal',
    ]);

    $urlIndex = url()->current();

    $placeholderCari = match ($role) {
        'customer' => 'Nama nailist, kategori, atau layanan',
        'nailist' => 'Nama customer, kategori, atau layanan',
        default => 'Nama customer, nailist, atau layanan',
    };
@endphp

<div class="{{ $role === 'customer'
    ? 'container py-4 konsultasi-history-page'
    : 'container-fluid' }}">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">

                @if($role === 'customer')
                    Riwayat Konsultasi
                @elseif($role === 'nailist')
                    Konsultasi Saya
                @else
                    Konsultasi Nail Art
                @endif

            </h1>

            <p class="page-description">

                @if($role === 'customer')

                    Pantau pengajuan konsultasi dan rekomendasi nail art kamu.

                @elseif($role === 'nailist')

                    Kelola konsultasi customer dan berikan rekomendasi layanan.

                @else

                    Pantau seluruh konsultasi antara customer dan nailist.

                @endif

            </p>

        </div>

        @if($role === 'customer')

            <a href="{{ route('konsultasi.create') }}"
               class="btn btn-primary">

                <i class="bi bi-plus-lg me-2"></i>
                Ajukan Konsultasi

            </a>

        @endif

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

    {{-- Informasi khusus admin --}}
    @if($role === 'admin')

        <div class="konsultasi-notice mb-4">

            <div class="konsultasi-notice-icon">

                <i class="bi bi-info-circle"></i>

            </div>

            <div>

                <h6>Pemantauan Konsultasi</h6>

                <p>
                    Admin hanya memantau proses konsultasi.
                    Respons dan rekomendasi layanan diberikan
                    oleh nailist yang dipilih customer.
                </p>

            </div>

        </div>

    @endif

    {{-- Daftar konsultasi --}}
    <div class="card mb-4">

        <div class="card-header d-flex flex-wrap
                    justify-content-between align-items-center gap-2">

            <div>

                <h5 class="fw-semibold mb-1">
                    Daftar Konsultasi
                </h5>

                <p class="text-muted small mb-0">
                    Informasi pengajuan dan rekomendasi konsultasi nail art.
                </p>

            </div>

            <span class="badge badge-soft-primary">

                {{ $data->total() }} konsultasi

            </span>

        </div>

        <div class="card-body">

            {{-- Filter konsultasi --}}
            <form action="{{ $urlIndex }}"
                  method="GET"
                  class="mb-4">

                <div class="row g-3 align-items-end">

                    {{-- Pencarian --}}
                    <div class="col-xl-6 col-md-6">

                        <label for="cari" class="form-label">
                            Cari Konsultasi
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">

                                <i class="bi bi-search"></i>

                            </span>

                            <input type="search"
                                   name="cari"
                                   id="cari"
                                   class="form-control @error('cari') is-invalid @enderror"
                                   value="{{ $cari }}"
                                   maxlength="100"
                                   placeholder="{{ $placeholderCari }}">

                            @error('cari')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                    </div>

                    {{-- Filter status --}}
                    <div class="col-xl-3 col-md-6">

                        <label for="status" class="form-label">
                            Status Konsultasi
                        </label>

                        <select name="status"
                                id="status"
                                class="form-select @error('status') is-invalid @enderror">

                            <option value="">
                                Semua Status
                            </option>

                            @foreach($daftarStatus as $nilai => $label)

                                <option value="{{ $nilai }}"
                                    @selected($status === $nilai)>

                                    {{ $label }}

                                </option>

                            @endforeach

                        </select>

                        @error('status')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    {{-- Filter kategori --}}
                    <div class="col-xl-3 col-md-6">

                        <label for="kategori_id" class="form-label">
                            Kategori Layanan
                        </label>

                        <select name="kategori_id"
                                id="kategori_id"
                                class="form-select @error('kategori_id') is-invalid @enderror">

                            <option value="">
                                Semua Kategori
                            </option>

                            @foreach($kategori as $itemKategori)

                                <option value="{{ $itemKategori->id }}"
                                    @selected($kategoriId == $itemKategori->id)>

                                    {{ $itemKategori->nama_kategori }}

                                </option>

                            @endforeach

                        </select>

                        @error('kategori_id')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    {{-- Filter tanggal --}}
                    <div class="col-xl-4 col-md-6">

                        <label for="tanggal" class="form-label">
                            Tanggal Pengajuan
                        </label>

                        <input type="date"
                               name="tanggal"
                               id="tanggal"
                               class="form-control @error('tanggal') is-invalid @enderror"
                               value="{{ $tanggal }}">

                        @error('tanggal')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    {{-- Tombol filter --}}
                    <div class="col-xl-4 col-md-6 ms-xl-auto">

                        <div class="d-flex gap-2">

                            <button type="submit"
                                    class="btn btn-primary flex-fill">

                                <i class="bi bi-funnel me-1"></i>
                                Filter

                            </button>

                            <a href="{{ $urlIndex }}"
                               class="btn btn-outline-secondary flex-fill">

                                <i class="bi bi-arrow-clockwise me-1"></i>
                                Reset

                            </a>

                        </div>

                    </div>

                </div>

            </form>

            {{-- Tabel konsultasi --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead>

                        <tr>

                            <th class="text-center">No.</th>

                            @if($role !== 'customer')
                                <th>Customer</th>
                            @endif

                            @if($role !== 'nailist')
                                <th>Nailist</th>
                            @endif

                            <th>Kategori</th>
                            <th>Budget</th>
                            <th>Rekomendasi Layanan</th>
                            <th>Status</th>
                            <th>Tanggal Pengajuan</th>
                            <th class="text-center">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($data as $item)

                            <tr>

                                {{-- Nomor urut --}}
                                <td class="text-center">

                                    {{ $data->firstItem() + $loop->index }}

                                </td>

                                {{-- Nama customer --}}
                                @if($role !== 'customer')

                                    <td class="fw-medium">

                                        {{ $item->user?->name ?? '-' }}

                                    </td>

                                @endif

                                {{-- Nama nailist --}}
                                @if($role !== 'nailist')

                                    <td>

                                        <div class="fw-medium">

                                            {{ $item->nailist?->nama_nailist ?? '-' }}

                                        </div>

                                        @if($item->pemberiRespons)

                                            <div class="small text-muted mt-1">

                                                Direspons oleh:
                                                {{ $item->pemberiRespons->name }}

                                            </div>

                                        @endif

                                    </td>

                                @endif

                                {{-- Kategori layanan --}}
                                <td>

                                    <span class="badge badge-soft-secondary">

                                        {{ $item->kategori?->nama_kategori ?? '-' }}

                                    </span>

                                </td>

                                {{-- Budget customer --}}
                                <td>

                                    <div class="konsultasi-budget">

                                        <span>

                                            Rp{{ number_format(
                                                $item->budget_min,
                                                0, ',', '.'
                                            ) }}

                                        </span>

                                        <small class="text-muted">
                                            sampai
                                        </small>

                                        <span>

                                            Rp{{ number_format(
                                                $item->budget_max,
                                                0, ',', '.'
                                            ) }}

                                        </span>

                                    </div>

                                </td>

                                {{-- Rekomendasi layanan --}}
                                <td>

                                    @if($item->layanan)

                                        <div class="konsultasi-rekomendasi">

                                            <div class="fw-semibold">

                                                {{ $item->layanan->nama_layanan }}

                                            </div>

                                            @if($item->estimasi_harga !== null)

                                                <small class="text-muted">

                                                    Estimasi:

                                                    <span class="fw-medium text-primary">

                                                        Rp{{ number_format(
                                                            $item->estimasi_harga,
                                                            0, ',', '.'
                                                        ) }}

                                                    </span>

                                                </small>

                                            @endif

                                        </div>

                                    @else

                                        <span class="text-muted small">

                                            Belum ada rekomendasi

                                        </span>

                                    @endif

                                </td>

                                {{-- Status konsultasi --}}
                                <td>

                                    <span class="badge text-nowrap
                                        {{ $warnaStatus[$item->status]
                                            ?? 'badge-soft-secondary' }}">

                                        {{ $daftarStatus[$item->status]
                                            ?? ucfirst($item->status) }}

                                    </span>

                                </td>

                                {{-- Tanggal pengajuan --}}
                                <td class="text-nowrap">

                                    {{ $item->created_at?->format('d/m/Y H:i')
                                        ?? '-' }}

                                </td>

                                {{-- Tombol aksi --}}
                                <td>

                                    <div class="action-group">

                                        @if($role === 'nailist' &&
                                            $item->status === 'pending')

                                            <a href="{{ route('konsultasi.show', $item->id) }}"
                                               class="btn btn-primary btn-sm text-nowrap">

                                                <i class="bi bi-chat-dots me-1"></i>
                                                Respons

                                            </a>

                                        @else

                                            <a href="{{ route('konsultasi.show', $item->id) }}"
                                               class="btn btn-outline-primary btn-action"
                                               title="Detail Konsultasi"
                                               aria-label="Detail Konsultasi">

                                                <i class="bi bi-eye"></i>

                                            </a>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="{{ $jumlahKolom }}">

                                    <div class="empty-state">

                                        <i class="bi bi-chat-dots empty-state-icon"></i>

                                        <h5>

                                            {{ $adaFilter
                                                ? 'Konsultasi Tidak Ditemukan'
                                                : 'Belum Ada Konsultasi' }}

                                        </h5>

                                        <p class="mb-3">

                                            @if($adaFilter)

                                                Tidak ada konsultasi
                                                yang sesuai dengan filter.

                                            @elseif($role === 'customer')

                                                Kamu belum pernah
                                                mengajukan konsultasi.

                                            @elseif($role === 'nailist')

                                                Belum ada konsultasi yang
                                                ditugaskan kepadamu.

                                            @else

                                                Data konsultasi
                                                belum tersedia.

                                            @endif

                                        </p>

                                        @if($adaFilter)

                                            <a href="{{ $urlIndex }}"
                                               class="btn btn-outline-primary btn-sm">

                                                <i class="bi bi-arrow-clockwise me-1"></i>
                                                Tampilkan Semua Konsultasi

                                            </a>

                                        @elseif($role === 'customer')

                                            <a href="{{ route('konsultasi.create') }}"
                                               class="btn btn-primary btn-sm">

                                                <i class="bi bi-plus-lg me-1"></i>
                                                Ajukan Konsultasi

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
            @if($data->hasPages())

                <div class="mt-4">

                    {{ $data->links('pagination::bootstrap-5') }}

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
