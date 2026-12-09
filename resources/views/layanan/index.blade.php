@extends('layouts.app')

@section('title', 'Layanan | Dear Nails')

@section('content')

<div class="container py-4">

    {{-- Judul halaman --}}
    <div class="text-center mb-4">

        <h2>Daftar Layanan</h2>

        <p class="text-muted">
            Temukan layanan nail art pilihanmu.
        </p>

    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Tombol tambah layanan Admin --}}
    @if($role === 'admin')

        <div class="mb-3">

            <a href="{{ route('layanan.create') }}"
               class="btn btn-primary">

                <i class="bi bi-plus-lg me-1"></i>
                Tambah Layanan

            </a>

        </div>

    @endif

    {{-- Pencarian dan filter --}}
    <form action="{{ route('layanan.index') }}"
          method="GET"
          class="row g-2 mb-3">

        <div class="col-md-6">

            <input type="text"
                   name="cari"
                   value="{{ $cari }}"
                   class="form-control"
                   placeholder="Cari nama layanan...">

        </div>

        <div class="col-md-4">

            <select name="kategori_id" class="form-select">

                <option value="">Semua Kategori</option>

                @foreach($kategori as $k)

                    <option value="{{ $k->id }}"
                        @selected($kategoriId == $k->id)>

                        {{ $k->nama_kategori }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="col-md-2">

            <button type="submit"
                    class="btn btn-dark w-100">

                <i class="bi bi-search me-1"></i>
                Cari

            </button>

        </div>

        @foreach($errors->all() as $error)

            <div class="text-danger small">
                {{ $error }}
            </div>

        @endforeach

    </form>

    {{-- Filter kategori --}}
    <div class="d-flex flex-wrap gap-2 mb-4">

        <a href="{{ route('layanan.index', [
                    'cari' => $cari
                ]) }}"
           class="btn btn-sm {{ !$kategoriId
               ? 'btn-dark' : 'btn-outline-dark' }}">

            Semua

        </a>

        @foreach($kategori as $k)

            <a href="{{ route('layanan.index', [
                'kategori_id' => $k->id,
                'cari' => $cari
            ]) }}"
               class="btn btn-sm {{ $kategoriId == $k->id
                   ? 'btn-dark' : 'btn-outline-dark' }}">

                {{ $k->nama_kategori }}

            </a>

        @endforeach

    </div>

    {{-- Daftar layanan --}}
    <div class="row g-4">

        @forelse($data as $item)

            <div class="col-12 col-sm-6 col-lg-3">

                <div class="card h-100 shadow-sm overflow-hidden">

                    {{-- Gambar layanan --}}
                    @if($item->gambar)

                        <img src="{{ asset('storage/' . $item->gambar) }}"
                             class="card-img-top service-image"
                             alt="{{ $item->nama_layanan }}"
                             loading="lazy">

                    @else

                        <div class="service-image bg-light
                                    d-flex flex-column
                                    align-items-center
                                    justify-content-center">

                            <i class="bi bi-image fs-2 text-muted mb-2"></i>

                            <span class="text-muted small">
                                Belum ada gambar
                            </span>

                        </div>

                    @endif

                    {{-- Informasi layanan --}}
                    <div class="card-body p-3">

                        <small class="text-muted">
                            {{ $item->kategori->nama_kategori }}
                        </small>

                        <h5 class="card-title mt-2 mb-2">
                            {{ $item->nama_layanan }}
                        </h5>

                        <p class="fw-bold text-primary mb-2">

                            Rp{{ number_format(
                                $item->harga, 0, ',', '.'
                            ) }}

                        </p>

                        <p class="text-muted small mb-0">

                            <i class="bi bi-clock me-1"></i>
                            {{ $item->durasi }} menit

                        </p>

                        {{-- Status layanan untuk Admin --}}
                        @if($role === 'admin')

                            <div class="mt-3">

                                @if($item->status_aktif)

                                    <span class="badge bg-success">
                                        Aktif
                                    </span>

                                @else

                                    <span class="badge bg-secondary">
                                        Nonaktif
                                    </span>

                                @endif

                            </div>

                        @endif

                    </div>

                    {{-- Tombol aksi --}}
                    <div class="card-footer bg-white p-3">

                        <a href="{{ route('layanan.show', $item->id) }}"
                           class="btn btn-outline-primary btn-sm w-100">

                            Lihat Detail

                        </a>

                        {{-- Aksi Customer --}}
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
                                   class="btn btn-outline-primary btn-sm w-100 mt-2">

                                    Pilih dalam Reservasi

                                </a>

                            @endif

                        {{-- Aksi Guest --}}
                        @elseif(!$role && auth()->guest())

                            <a href="{{ route('login') }}"
                               class="btn btn-primary btn-sm w-100 mt-2">

                                Masuk untuk Reservasi

                            </a>

                        @endif

                        {{-- Aksi Admin --}}
                        @if($role === 'admin')

                            <div class="d-flex gap-2 mt-2">

                                <a href="{{ route('layanan.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm flex-fill">

                                    <i class="bi bi-pencil-square me-1"></i>
                                    Edit

                                </a>

                                <form action="{{ route('layanan.destroy', $item->id) }}"
                                      method="POST"
                                      class="flex-fill"
                                      onsubmit="return confirm('Yakin hapus layanan ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm w-100">

                                        <i class="bi bi-trash me-1"></i>
                                        Hapus

                                    </button>

                                </form>

                            </div>

                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="card">

                    <div class="card-body text-center py-5">

                        <i class="bi bi-search fs-2 text-muted"></i>

                        <h5 class="mt-3">
                            Layanan Tidak Ditemukan
                        </h5>

                        <p class="text-muted mb-3">
                            Coba gunakan kata kunci atau kategori lainnya.
                        </p>

                        <a href="{{ route('layanan.index') }}"
                           class="btn btn-secondary btn-sm">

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
