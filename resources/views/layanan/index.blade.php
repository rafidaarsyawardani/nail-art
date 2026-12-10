@extends('layouts.app')

@section('title', 'Layanan')

@section('content')

<div class="{{ $role === 'admin'
    ? 'container-fluid'
    : 'container py-4' }} layanan-page">

    {{-- Judul halaman --}}
    @if($role === 'admin')

        <div class="page-header">

            <div>

                <h1 class="page-title">
                    Data Layanan
                </h1>

                <p class="page-description">
                    Kelola data layanan nail art Dear Nails Studio.
                </p>

            </div>

            <a href="{{ route('layanan.create') }}"
               class="btn btn-primary">

                <i class="bi bi-plus-lg me-2"></i>
                Tambah Layanan

            </a>

        </div>

    @else

        <div class="layanan-public-header">

            <p class="layanan-section-label">
                OUR SERVICES
            </p>

            <h1 class="page-title">
                Daftar Layanan
            </h1>

            <p class="page-description">
                Temukan layanan nail art sesuai gaya
                dan kebutuhanmu.
            </p>

        </div>

    @endif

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

    {{-- Pencarian dan filter --}}
    <div class="card layanan-filter-card mb-4">

        <div class="card-body">

            <form action="{{ route('layanan.index') }}"
                  method="GET"
                  class="row g-3">

                {{-- Pencarian --}}
                <div class="{{ $role === 'admin'
                    ? 'col-lg-4 col-md-6'
                    : 'col-lg-6 col-md-5' }}">

                    <label for="cari" class="form-label">
                        Cari Layanan
                    </label>

                    <input type="text"
                           id="cari"
                           name="cari"
                           value="{{ $cari }}"
                           class="form-control"
                           placeholder="Masukkan nama layanan...">

                </div>

                {{-- Kategori --}}
                <div class="{{ $role === 'admin'
                    ? 'col-lg-3 col-md-6'
                    : 'col-lg-4 col-md-4' }}">

                    <label for="kategori_id" class="form-label">
                        Kategori Layanan
                    </label>

                    <select id="kategori_id"
                            name="kategori_id"
                            class="form-select">

                        <option value="">Semua Kategori</option>

                        @foreach($kategori as $k)

                            <option value="{{ $k->id }}"
                                @selected($kategoriId == $k->id)>

                                {{ $k->nama_kategori }}

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- Filter status khusus admin --}}
                @if($role === 'admin')

                    <div class="col-lg-3 col-md-6">

                        <label for="status" class="form-label">
                            Status Layanan
                        </label>

                        <select id="status"
                                name="status"
                                class="form-select">

                            <option value=""
                                @selected($status === null)>

                                Semua Status

                            </option>

                            <option value="1"
                                @selected((string) $status === '1')>

                                Aktif

                            </option>

                            <option value="0"
                                @selected((string) $status === '0')>

                                Nonaktif

                            </option>

                        </select>

                    </div>

                @endif

                {{-- Tombol filter --}}
                <div class="{{ $role === 'admin'
                    ? 'col-lg-2 col-md-6'
                    : 'col-lg-2 col-md-3' }} d-flex align-items-end">

                    <button type="submit"
                            class="btn btn-primary layanan-search-btn w-100">

                        <i class="bi bi-search me-1"></i>
                        Cari

                    </button>

                </div>

                @foreach($errors->all() as $error)

                    <div class="col-12 text-danger small">
                        {{ $error }}
                    </div>

                @endforeach

            </form>

        </div>

    </div>

    {{-- Filter kategori --}}
    <div class="layanan-category-filter">

        <a href="{{ route('layanan.index', [
                'cari' => $cari,
                'status' => $status
            ]) }}"
           class="layanan-category-link {{ !$kategoriId ? 'active' : '' }}">

            Semua

        </a>

        @foreach($kategori as $k)

            <a href="{{ route('layanan.index', [
                    'kategori_id' => $k->id,
                    'cari' => $cari,
                    'status' => $status
                ]) }}"
               class="layanan-category-link
                      {{ $kategoriId == $k->id ? 'active' : '' }}">

                {{ $k->nama_kategori }}

            </a>

        @endforeach

    </div>

    {{-- Daftar layanan --}}
    <div class="row g-4">

        @forelse($data as $item)

            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">

                <div class="card layanan-card h-100">

                    {{-- Gambar layanan --}}
                    <div class="layanan-image-wrapper">

                        @if($item->gambar)

                            <img src="{{ asset('storage/' . $item->gambar) }}"
                                 class="layanan-image"
                                 alt="{{ $item->nama_layanan }}"
                                 loading="lazy">

                        @else

                            <div class="layanan-image-placeholder">

                                <i class="bi bi-image"></i>

                                <span>Belum ada gambar</span>

                            </div>

                        @endif

                        {{-- Status layanan --}}
                        @if($role === 'admin')

                            <div class="layanan-status">

                                @if($item->status_aktif)

                                    <span class="badge badge-soft-success">
                                        Aktif
                                    </span>

                                @else

                                    <span class="badge badge-soft-secondary">
                                        Nonaktif
                                    </span>

                                @endif

                            </div>

                        @endif

                    </div>

                    {{-- Informasi layanan --}}
                    <div class="card-body layanan-card-body">

                        <p class="layanan-category">
                            {{ $item->kategori->nama_kategori }}
                        </p>

                        <h5 class="layanan-name">
                            {{ $item->nama_layanan }}
                        </h5>

                        <p class="layanan-price">

                            Rp{{ number_format(
                                $item->harga, 0, ',', '.'
                            ) }}

                        </p>

                        <p class="layanan-duration">

                            <i class="bi bi-clock me-1"></i>

                            {{ $item->durasi }} menit

                        </p>

                    </div>

                    {{-- Tombol aksi --}}
                    <div class="card-footer layanan-card-footer">

                        {{-- Aksi admin --}}
                        @if($role === 'admin')

                            <div class="layanan-admin-actions">

                                <a href="{{ route('layanan.show', $item->id) }}"
                                   class="btn btn-outline-primary btn-action"
                                   title="Detail Layanan"
                                   aria-label="Detail Layanan">

                                    <i class="bi bi-eye"></i>

                                </a>

                                <a href="{{ route('layanan.edit', $item->id) }}"
                                   class="btn btn-outline-warning btn-action"
                                   title="Edit Layanan"
                                   aria-label="Edit Layanan">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                <form action="{{ route('layanan.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin hapus layanan ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-outline-danger btn-action"
                                            title="Hapus Layanan"
                                            aria-label="Hapus Layanan">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </div>

                        @else

                            {{-- Detail layanan --}}
                            <a href="{{ route('layanan.show', $item->id) }}"
                               class="btn btn-outline-primary btn-sm w-100">

                                Lihat Detail

                            </a>

                            {{-- Aksi customer --}}
                            @if($role === 'customer')

                                @if(in_array($item->kategori->kode_kategori, [
                                    'press_on',
                                    'kuku_asli'
                                ]))

                                    <a href="{{ route('reservasi.create', [
                                            'layanan_id' => $item->id
                                        ]) }}"
                                       class="btn btn-primary btn-sm w-100 mt-2">

                                        Pesan Sekarang

                                    </a>

                                @else

                                    <a href="{{ route('reservasi.create') }}"
                                       class="btn btn-primary btn-sm w-100 mt-2">

                                        Pilih dalam Reservasi

                                    </a>

                                @endif

                            {{-- Aksi guest --}}
                            @elseif(!$role && auth()->guest())

                                <a href="{{ route('login') }}"
                                   class="btn btn-primary btn-sm w-100 mt-2">

                                    Masuk untuk Reservasi

                                </a>

                            @endif

                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="card">

                    <div class="empty-state">

                        <i class="bi bi-search empty-state-icon"></i>

                        <h5>
                            Layanan Tidak Ditemukan
                        </h5>

                        <p class="mb-3">
                            Coba gunakan kata kunci atau filter lainnya.
                        </p>

                        <a href="{{ route('layanan.index') }}"
                           class="btn btn-outline-primary btn-sm">

                            Tampilkan Semua Layanan

                        </a>

                    </div>

                </div>

            </div>

        @endforelse

    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">

        {{ $data->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection
