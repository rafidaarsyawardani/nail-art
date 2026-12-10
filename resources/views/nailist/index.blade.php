@extends('layouts.app')

@section('title', 'Data Master Nailist')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">
                Data Master Nailist
            </h1>

            <p class="page-description">
                Kelola data nailist, spesialisasi, dan akun login.
            </p>

        </div>

        <a href="{{ route('nailist.create') }}"
           class="btn btn-primary">

            <i class="bi bi-plus-lg me-2"></i>
            Tambah Nailist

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

    {{-- Daftar nailist --}}
    <div class="card">

        <div class="card-body">

            {{-- Judul tabel dan pencarian --}}
            <div class="d-flex flex-wrap justify-content-between
                        align-items-center gap-3 mb-4">

                <div>

                    <h5 class="fw-semibold mb-1">
                        Daftar Nailist
                    </h5>

                    <p class="text-muted small mb-0">
                        Daftar nailist Dear Nails Studio.
                    </p>

                </div>

                <form action="{{ route('nailist.index') }}"
                      method="GET"
                      class="d-flex flex-wrap align-items-center gap-2">

                    <input type="text"
                           name="cari"
                           value="{{ $cari }}"
                           class="form-control w-auto flex-grow-1
                                  @error('cari') is-invalid @enderror"
                           maxlength="100"
                           placeholder="Cari nama atau spesialisasi..."
                           aria-label="Cari nailist">

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="bi bi-search me-1"></i>
                        Cari

                    </button>

                    @if(request()->filled('cari'))

                        <a href="{{ route('nailist.index') }}"
                           class="btn btn-outline-secondary">

                            <i class="bi bi-arrow-clockwise me-1"></i>
                            Reset

                        </a>

                    @endif

                </form>

            </div>

            {{-- Validasi pencarian --}}
            @error('cari')

                <div class="alert alert-danger">
                    {{ $message }}
                </div>

            @enderror

            {{-- Tabel data nailist --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>
                            <th class="text-center">No.</th>
                            <th>Nama Nailist</th>
                            <th>Spesialisasi</th>
                            <th>Email</th>
                            <th class="text-center">Status Nailist</th>
                            <th class="text-center">Status Akun</th>
                            <th class="text-center">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($data as $item)

                            <tr>

                                <td class="text-center">

                                    {{ $data->firstItem() + $loop->index }}

                                </td>

                                <td class="fw-medium">

                                    {{ $item->nama_nailist }}

                                </td>

                                <td>

                                    {{ $item->spesialisasi ?? '-' }}

                                </td>

                                {{-- Email akun login --}}
                                <td>

                                    {{ $item->user?->email ?? '-' }}

                                </td>

                                {{-- Status master nailist --}}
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

                                {{-- Status akun login --}}
                                <td class="text-center">

                                    @if(!$item->user)

                                        <span class="badge badge-soft-warning">
                                            Belum Terhubung
                                        </span>

                                    @elseif($item->user->userRole?->role?->nama_role !== 'nailist')

                                        <span class="badge badge-soft-danger">
                                            Role Tidak Sesuai
                                        </span>

                                    @elseif($item->status_aktif)

                                        <span class="badge badge-soft-success">
                                            Aktif
                                        </span>

                                    @else

                                        <span class="badge badge-soft-secondary">
                                            Nonaktif
                                        </span>

                                    @endif

                                </td>

                                {{-- Tombol aksi --}}
                                <td>

                                    <div class="action-group">

                                        {{-- Detail --}}
                                        <a href="{{ route('nailist.show', $item->id) }}"
                                           class="btn btn-outline-primary btn-action"
                                           title="Detail Nailist"
                                           aria-label="Detail Nailist">

                                            <i class="bi bi-eye"></i>

                                        </a>

                                        {{-- Edit --}}
                                        <a href="{{ route('nailist.edit', $item->id) }}"
                                           class="btn btn-outline-warning btn-action"
                                           title="Edit Nailist"
                                           aria-label="Edit Nailist">

                                            <i class="bi bi-pencil-square"></i>

                                        </a>

                                        {{-- Hapus --}}
                                        <form action="{{ route('nailist.destroy', $item->id) }}"
                                              method="POST"
                                              class="m-0"
                                              onsubmit="return confirm('Yakin ingin menghapus nailist beserta akun loginnya?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-outline-danger btn-action"
                                                    title="Hapus Nailist"
                                                    aria-label="Hapus Nailist">

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7">

                                    <div class="empty-state">

                                        <i class="bi bi-people empty-state-icon"></i>

                                        <h5>
                                            Data Nailist Tidak Ditemukan
                                        </h5>

                                        <p class="mb-3">
                                            Belum ada data nailist atau tidak ada
                                            hasil yang sesuai dengan pencarian.
                                        </p>

                                        @if(request()->filled('cari'))

                                            <a href="{{ route('nailist.index') }}"
                                               class="btn btn-outline-primary btn-sm">

                                                Tampilkan Semua Nailist

                                            </a>

                                        @else

                                            <a href="{{ route('nailist.create') }}"
                                               class="btn btn-primary btn-sm">

                                                <i class="bi bi-plus-lg me-1"></i>
                                                Tambah Nailist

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

                    {{ $data->withQueryString()->links('pagination::bootstrap-5') }}

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
