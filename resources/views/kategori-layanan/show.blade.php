@extends('layouts.app')

@section('title', 'Detail Kategori Layanan')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">
                Detail Kategori Layanan
            </h1>

            <p class="page-description">
                Informasi kategori dan layanan yang terkait.
            </p>

        </div>

        <a href="{{ route('kategori-layanan.index') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-2"></i>
            Kembali

        </a>

    </div>

    {{-- Informasi kategori --}}
    <div class="card mb-4">

        <div class="card-header d-flex flex-wrap
                    justify-content-between align-items-center gap-2">

            <h5 class="mb-0 fw-semibold">
                Informasi Kategori
            </h5>

            <a href="{{ route('kategori-layanan.edit', $kategori->id) }}"
               class="btn btn-outline-warning btn-sm">

                <i class="bi bi-pencil-square me-1"></i>
                Edit Kategori

            </a>

        </div>

        <div class="card-body p-4">

            <div class="row g-3">

                {{-- Kode kategori --}}
                <div class="col-md-3 text-muted">
                    Kode Kategori
                </div>

                <div class="col-md-9">

                    <span class="badge badge-soft-secondary">
                        {{ $kategori->kode_kategori }}
                    </span>

                </div>

                {{-- Nama kategori --}}
                <div class="col-md-3 text-muted">
                    Nama Kategori
                </div>

                <div class="col-md-9 fw-semibold">
                    {{ $kategori->nama_kategori }}
                </div>

                {{-- Jumlah layanan --}}
                <div class="col-md-3 text-muted">
                    Jumlah Layanan
                </div>

                <div class="col-md-9">

                    <span class="badge badge-soft-primary">
                        {{ $layanan->total() }} layanan
                    </span>

                </div>

                {{-- Tanggal dibuat --}}
                <div class="col-md-3 text-muted">
                    Tanggal Dibuat
                </div>

                <div class="col-md-9">
                    {{ $kategori->created_at?->format('d/m/Y H:i') ?? '-' }}
                </div>

                {{-- Terakhir diperbarui --}}
                <div class="col-md-3 text-muted">
                    Terakhir Diperbarui
                </div>

                <div class="col-md-9">
                    {{ $kategori->updated_at?->format('d/m/Y H:i') ?? '-' }}
                </div>

            </div>

        </div>

    </div>

    {{-- Daftar layanan terkait --}}
    <div class="card mb-4">

        <div class="card-body">

            <div class="d-flex flex-wrap
                        justify-content-between align-items-center gap-3 mb-4">

                <div>

                    <h5 class="fw-semibold mb-1">
                        Daftar Layanan Terkait
                    </h5>

                    <p class="text-muted small mb-0">
                        Layanan yang termasuk dalam kategori
                        {{ $kategori->nama_kategori }}.
                    </p>

                </div>

                <span class="badge badge-soft-primary">
                    {{ $layanan->total() }} layanan
                </span>

            </div>

            {{-- Tabel layanan --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>
                            <th class="text-center">No.</th>
                            <th>Nama Layanan</th>
                            <th>Harga</th>
                            <th>Durasi</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($layanan as $item)

                            <tr>

                                <td class="text-center">

                                    {{ $layanan->firstItem() + $loop->index }}

                                </td>

                                <td class="fw-medium">

                                    {{ $item->nama_layanan }}

                                </td>

                                <td class="text-nowrap">

                                    Rp{{ number_format(
                                        $item->harga, 0, ',', '.'
                                    ) }}

                                </td>

                                <td class="text-nowrap">

                                    <i class="bi bi-clock text-muted me-1"></i>

                                    {{ $item->durasi }} menit

                                </td>

                                <td class="text-center">

                                    @if($item->status_aktif)

                                        <span class="badge badge-soft-success">
                                            Aktif
                                        </span>

                                    @else

                                        <span class="badge badge-soft-secondary">
                                            Nonaktif
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <div class="action-group">

                                        <a href="{{ route('layanan.show', $item->id) }}"
                                           class="btn btn-outline-primary btn-action"
                                           title="Detail Layanan"
                                           aria-label="Detail Layanan">

                                            <i class="bi bi-eye"></i>

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6">

                                    <div class="empty-state">

                                        <i class="bi bi-inbox empty-state-icon"></i>

                                        <h5>
                                            Belum Ada Layanan
                                        </h5>

                                        <p class="mb-3">
                                            Belum ada layanan yang terdaftar
                                            pada kategori ini.
                                        </p>

                                        <a href="{{ route('layanan.create') }}"
                                           class="btn btn-primary btn-sm">

                                            <i class="bi bi-plus-lg me-1"></i>
                                            Tambah Layanan

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            @if($layanan->hasPages())

                <div class="mt-4">

                    {{ $layanan->withQueryString()->links('pagination::bootstrap-5') }}

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
