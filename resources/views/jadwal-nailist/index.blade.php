@extends('layouts.app')

@section('title', 'Jadwal Nailist')

@section('content')

@php
    $daftarStatus = [
        'tersedia' => 'Tersedia',
        'tidak_tersedia' => 'Tidak Tersedia',
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
        'dipesan' => 'Dipesan',
        'lewat' => 'Lewat',
    ];

    $adaFilter = request()->anyFilled([
        'nailist_id',
        'tanggal',
        'status',
    ]);

    $sekarang = now();
@endphp

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">
                Jadwal Nailist
            </h1>

            <p class="page-description">
                Kelola jadwal dan ketersediaan nailist Dear Nails Studio.
            </p>

        </div>

        <a href="{{ route('jadwal-nailist.create') }}"
           class="btn btn-primary">

            <i class="bi bi-plus-lg me-2"></i>
            Tambah Jadwal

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

    {{-- Daftar jadwal --}}
    <div class="card">

        <div class="card-body">

            {{-- Informasi tabel --}}
            <div class="d-flex flex-wrap justify-content-between
                        align-items-center gap-3 mb-4">

                <div>

                    <h5 class="fw-semibold mb-1">
                        Daftar Jadwal
                    </h5>

                    <p class="text-muted small mb-0">
                        Pantau jadwal pengerjaan dan ketersediaan nailist.
                    </p>

                </div>

                <span class="badge badge-soft-primary">

                    {{ $data->total() }} jadwal

                </span>

            </div>

            {{-- Filter jadwal --}}
            <form action="{{ route('jadwal-nailist.index') }}"
                  method="GET"
                  class="mb-4">

                <input type="hidden"
                       name="sort"
                       value="{{ $sort }}">

                <div class="row g-3">

                    {{-- Filter nailist --}}
                    <div class="col-lg-3 col-md-6">

                        <label for="nailist_id" class="form-label">
                            Nailist
                        </label>

                        <select id="nailist_id"
                                name="nailist_id"
                                class="form-select @error('nailist_id') is-invalid @enderror">

                            <option value="">
                                Semua Nailist
                            </option>

                            @foreach($nailist as $n)

                                <option value="{{ $n->id }}"
                                    @selected($nailistId == $n->id)>

                                    {{ $n->nama_nailist }}

                                </option>

                            @endforeach

                        </select>

                        @error('nailist_id')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    {{-- Filter tanggal --}}
                    <div class="col-lg-3 col-md-6">

                        <label for="tanggal" class="form-label">
                            Tanggal Jadwal
                        </label>

                        <input type="date"
                               id="tanggal"
                               name="tanggal"
                               value="{{ $tanggal }}"
                               class="form-control @error('tanggal') is-invalid @enderror">

                        @error('tanggal')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    {{-- Filter status --}}
                    <div class="col-lg-3 col-md-6">

                        <label for="status" class="form-label">
                            Status Jadwal
                        </label>

                        <select id="status"
                                name="status"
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

                    {{-- Tombol filter --}}
                    <div class="col-lg-3 col-md-6 d-flex
                                align-items-end gap-2">

                        <button type="submit"
                                class="btn btn-primary flex-grow-1">

                            <i class="bi bi-funnel me-1"></i>
                            Filter

                        </button>

                        <a href="{{ route('jadwal-nailist.index') }}"
                           class="btn btn-outline-secondary flex-grow-1">

                            <i class="bi bi-arrow-clockwise me-1"></i>
                            Reset

                        </a>

                    </div>

                </div>

            </form>

            {{-- Tabel jadwal --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th class="text-center">No.</th>

                            <th>Nailist</th>

                            {{-- Pengurutan tanggal --}}
                            <th aria-sort="{{ $sort === 'asc'
                                ? 'ascending'
                                : 'descending' }}">

                                <a href="{{ route('jadwal-nailist.index', [
                                    'nailist_id' => $nailistId,
                                    'tanggal' => $tanggal,
                                    'status' => $status,
                                    'sort' => $sort === 'asc' ? 'desc' : 'asc',
                                ]) }}"
                                   class="text-dark text-decoration-none
                                          d-inline-flex align-items-center gap-2"
                                   title="Ubah urutan tanggal">

                                    Tanggal

                                    <i class="bi {{ $sort === 'asc'
                                        ? 'bi-arrow-up'
                                        : 'bi-arrow-down' }}">
                                    </i>

                                </a>

                            </th>

                            <th class="text-center">Jam Mulai</th>
                            <th class="text-center">Jam Selesai</th>
                            <th class="text-center">Durasi</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($data as $item)

                            <tr>

                                {{-- Nomor --}}
                                <td class="text-center">

                                    {{ $data->firstItem() + $loop->index }}

                                </td>

                                {{-- Nama nailist --}}
                                <td class="fw-medium">

                                    {{ $item->nailist->nama_nailist }}

                                </td>

                                {{-- Tanggal jadwal --}}
                                <td class="text-nowrap">

                                    <i class="bi bi-calendar3 text-muted me-1"></i>

                                    {{ $item->mulai->format('d/m/Y') }}

                                    @if(!$item->mulai->isSameDay($item->selesai))

                                        -
                                        {{ $item->selesai->format('d/m/Y') }}

                                    @endif

                                </td>

                                {{-- Jam mulai --}}
                                <td class="text-center text-nowrap">

                                    {{ $item->mulai->format('H:i') }}

                                </td>

                                {{-- Jam selesai --}}
                                <td class="text-center text-nowrap">

                                    {{ $item->selesai->format('H:i') }}

                                </td>

                                {{-- Durasi jadwal --}}
                                <td class="text-center text-nowrap">

                                    <i class="bi bi-clock text-muted me-1"></i>

                                    {{ (int) $item->mulai->diffInMinutes(
                                        $item->selesai
                                    ) }} menit

                                </td>

                                {{-- Status jadwal --}}
                                <td class="text-center">

                                    @if($item->status === 'dipesan')

                                        <span class="badge dashboard-badge-confirmed">
                                            Dipesan
                                        </span>

                                    @elseif($item->reservasi_aktif_count > 0)

                                        <span class="badge badge-soft-warning">
                                            Menunggu Konfirmasi
                                        </span>

                                    @elseif($item->selesai->lte($sekarang))

                                        <span class="badge badge-soft-secondary">
                                            Lewat
                                        </span>

                                    @elseif(
                                        $item->status === 'tidak_tersedia' ||
                                        !$item->nailist->status_aktif ||
                                        $item->mulai->lte($sekarang)
                                    )

                                        <span class="badge badge-soft-secondary">
                                            Tidak Tersedia
                                        </span>

                                    @else

                                        <span class="badge badge-soft-success">
                                            Tersedia
                                        </span>

                                    @endif

                                </td>

                                {{-- Tombol aksi --}}
                                <td>

                                    <div class="action-group">

                                        @if(
                                            $item->reservasi_aktif_count > 0 ||
                                            $item->status === 'dipesan'
                                        )

                                            <span class="text-muted small text-nowrap">

                                                <i class="bi bi-lock me-1"></i>
                                                Terkunci

                                            </span>

                                        @else

                                            {{-- Edit jadwal --}}
                                            @if($item->mulai->gt($sekarang))

                                                <a href="{{ route('jadwal-nailist.edit', $item->id) }}"
                                                   class="btn btn-outline-warning btn-action"
                                                   title="Edit Jadwal"
                                                   aria-label="Edit Jadwal">

                                                    <i class="bi bi-pencil-square"></i>

                                                </a>

                                            @endif

                                            {{-- Hapus jadwal --}}
                                            @if($item->reservasi_count === 0)

                                                <form action="{{ route('jadwal-nailist.destroy', $item->id) }}"
                                                      method="POST"
                                                      class="m-0"
                                                      onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-outline-danger btn-action"
                                                            title="Hapus Jadwal"
                                                            aria-label="Hapus Jadwal">

                                                        <i class="bi bi-trash"></i>

                                                    </button>

                                                </form>

                                            @endif

                                            {{-- Riwayat jadwal --}}
                                            @if(
                                                $item->mulai->lte($sekarang) &&
                                                $item->reservasi_count > 0
                                            )

                                                <span class="text-muted small text-nowrap">

                                                    <i class="bi bi-clock-history me-1"></i>
                                                    Riwayat Jadwal

                                                </span>

                                            @endif

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8">

                                    <div class="empty-state">

                                        <i class="bi bi-calendar-x empty-state-icon"></i>

                                        <h5>

                                            {{ $adaFilter
                                                ? 'Jadwal Tidak Ditemukan'
                                                : 'Belum Ada Jadwal' }}

                                        </h5>

                                        <p class="mb-3">

                                            @if($adaFilter)

                                                Tidak ada jadwal yang
                                                sesuai dengan filter.

                                            @else

                                                Belum ada jadwal nailist
                                                yang terdaftar.

                                            @endif

                                        </p>

                                        @if($adaFilter)

                                            <a href="{{ route('jadwal-nailist.index') }}"
                                               class="btn btn-outline-primary btn-sm">

                                                <i class="bi bi-arrow-clockwise me-1"></i>
                                                Tampilkan Semua Jadwal

                                            </a>

                                        @else

                                            <a href="{{ route('jadwal-nailist.create') }}"
                                               class="btn btn-primary btn-sm">

                                                <i class="bi bi-plus-lg me-1"></i>
                                                Tambah Jadwal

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
