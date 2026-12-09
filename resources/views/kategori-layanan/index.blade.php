@extends('layouts.app')

@section('title', 'Kategori Layanan')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="mb-4">
        <h2>Kategori Layanan</h2>
        <p class="text-muted">
            Kelola data kategori layanan Nail Art.
        </p>
    </div>

    {{-- Notifikasi berhasil --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi gagal --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">

        <div class="card-body">

            {{-- Tombol tambah dan pencarian --}}
            <div class="d-flex flex-wrap justify-content-between
                        align-items-center gap-3 mb-4">

                <a href="{{ route('kategori-layanan.create') }}"
                   class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>
                    Tambah Kategori
                </a>

                <form action="{{ route('kategori-layanan.index') }}"
                      method="GET"
                      class="d-flex gap-2">

                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari kategori..."
                           value="{{ request('search') }}"
                           maxlength="100">

                    <button type="submit" class="btn btn-dark">
                        <i class="bi bi-search"></i>
                        Cari
                    </button>

                    @if(request()->filled('search'))
                        <a href="{{ route('kategori-layanan.index') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    @endif

                </form>

            </div>

            @error('search')
                <div class="alert alert-danger">
                    {{ $message }}
                </div>
            @enderror

            {{-- Tabel kategori --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>No.</th>
                            <th>Kode Kategori</th>
                            <th>Nama Kategori</th>
                            <th>Jumlah Layanan</th>
                            <th class="text-center">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($data as $kategori)

                            <tr>

                                <td>
                                    {{ $data->firstItem() + $loop->index }}
                                </td>

                                <td>{{ $kategori->kode_kategori }}</td>

                                <td>{{ $kategori->nama_kategori }}</td>

                                <td>
                                    {{ $kategori->layanan_count }}
                                </td>

                                <td>

                                    <div class="d-flex justify-content-center gap-2">

                                        {{-- Detail --}}
                                        <a href="{{ route('kategori-layanan.show', $kategori->id) }}"
                                           class="btn btn-outline-secondary btn-sm"
                                           title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        {{-- Edit --}}
                                        <a href="{{ route('kategori-layanan.edit', $kategori->id) }}"
                                           class="btn btn-outline-warning btn-sm"
                                           title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        {{-- Hapus --}}
                                        <form action="{{ route('kategori-layanan.destroy', $kategori->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-outline-danger btn-sm"
                                                    title="Hapus">

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5"
                                    class="text-center text-muted py-4">

                                    Data kategori tidak ditemukan.

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $data->links('pagination::bootstrap-5') }}
            </div>

        </div>

    </div>

</div>

@endsection
