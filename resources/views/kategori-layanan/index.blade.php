@extends('layouts.app')

@section('title', 'Kategori Layanan')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">
                Kategori Layanan
            </h1>

            <p class="page-description">
                Kelola data kategori layanan Dear Nails Studio.
            </p>

        </div>

        <a href="{{ route('kategori-layanan.create') }}"
           class="btn btn-primary">

            <i class="bi bi-plus-lg me-2"></i>
            Tambah Kategori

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

    {{-- Daftar kategori --}}
    <div class="card">

        <div class="card-body">

            {{-- Judul tabel dan pencarian --}}
            <div class="d-flex flex-wrap justify-content-between
                        align-items-center gap-3 mb-4">

                <div>

                    <h5 class="fw-semibold mb-1">
                        Daftar Kategori
                    </h5>

                    <p class="text-muted small mb-0">
                        Daftar kategori layanan yang tersedia.
                    </p>

                </div>

                <form action="{{ route('kategori-layanan.index') }}"
                      method="GET"
                      class="d-flex flex-wrap align-items-center gap-2">

                    <input type="text"
                           name="search"
                           class="form-control w-auto flex-grow-1
                                  @error('search') is-invalid @enderror"
                           placeholder="Cari kategori..."
                           aria-label="Cari kategori"
                           value="{{ request('search') }}"
                           maxlength="100">

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="bi bi-search me-1"></i>
                        Cari

                    </button>

                    @if(request()->filled('search'))

                        <a href="{{ route('kategori-layanan.index') }}"
                           class="btn btn-outline-secondary">

                            <i class="bi bi-arrow-clockwise me-1"></i>
                            Reset

                        </a>

                    @endif

                </form>

            </div>

            {{-- Validasi pencarian --}}
            @error('search')

                <div class="alert alert-danger">
                    {{ $message }}
                </div>

            @enderror

            {{-- Tabel kategori --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>
                            <th class="text-center">No.</th>
                            <th>Kode Kategori</th>
                            <th>Nama Kategori</th>
                            <th class="text-center">Jumlah Layanan</th>
                            <th class="text-center">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($data as $kategori)

                            <tr>

                                <td class="text-center">

                                    {{ $data->firstItem() + $loop->index }}

                                </td>

                                <td>

                                    <span class="badge badge-soft-secondary">

                                        {{ $kategori->kode_kategori }}

                                    </span>

                                </td>

                                <td class="fw-medium">

                                    {{ $kategori->nama_kategori }}

                                </td>

                                <td class="text-center">

                                    <span class="badge badge-soft-primary">

                                        {{ $kategori->layanan_count }} layanan

                                    </span>

                                </td>

                                <td>

                                    <div class="action-group">

                                        {{-- Detail --}}
                                        <a href="{{ route('kategori-layanan.show', $kategori->id) }}"
                                           class="btn btn-outline-primary btn-action"
                                           title="Detail Kategori"
                                           aria-label="Detail Kategori">

                                            <i class="bi bi-eye"></i>

                                        </a>

                                        {{-- Edit --}}
                                        <a href="{{ route('kategori-layanan.edit', $kategori->id) }}"
                                           class="btn btn-outline-warning btn-action"
                                           title="Edit Kategori"
                                           aria-label="Edit Kategori">

                                            <i class="bi bi-pencil-square"></i>

                                        </a>

                                        {{-- Hapus --}}
                                        <form action="{{ route('kategori-layanan.destroy', $kategori->id) }}"
                                              method="POST"
                                              class="m-0"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-outline-danger btn-action"
                                                    title="Hapus Kategori"
                                                    aria-label="Hapus Kategori">

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5">

                                    <div class="empty-state">

                                        <i class="bi bi-tags empty-state-icon"></i>

                                        <h5>
                                            Data Kategori Tidak Ditemukan
                                        </h5>

                                        <p class="mb-3">
                                            Belum ada kategori atau tidak ada
                                            hasil yang sesuai dengan pencarian.
                                        </p>

                                        @if(request()->filled('search'))

                                            <a href="{{ route('kategori-layanan.index') }}"
                                               class="btn btn-outline-primary btn-sm">

                                                Tampilkan Semua Kategori

                                            </a>

                                        @else

                                            <a href="{{ route('kategori-layanan.create') }}"
                                               class="btn btn-primary btn-sm">

                                                <i class="bi bi-plus-lg me-1"></i>
                                                Tambah Kategori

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
