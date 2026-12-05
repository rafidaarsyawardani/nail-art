@extends('layouts.app')

@section('content')
<div class="container">

    <div class="text-center mb-4">
        <h2>Daftar Layanan Nail Art</h2>
        <p class="text-muted">
            Temukan layanan nail art pilihanmu
        </p>
    </div>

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

    @if($role === 'admin')
        <div class="mb-3">
            <a href="{{ route('layanan.create') }}"
               class="btn btn-primary">
                + Tambah Layanan
            </a>
        </div>
    @endif

    <form action="{{ route('layanan.index') }}"
          method="GET" class="row g-2 mb-3">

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
            <button class="btn btn-dark w-100">
                Cari
            </button>
        </div>

        @foreach($errors->all() as $error)
            <div class="text-danger small">{{ $error }}</div>
        @endforeach
    </form>

    <div class="d-flex flex-wrap gap-2 mb-4">

        <a href="{{ route('layanan.index', ['cari' => $cari]) }}"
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

    <div class="row g-4">

        @forelse($data as $item)

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm">

                    @if($item->gambar)
                        <img src="{{ asset('storage/' . $item->gambar) }}"
                             class="card-img-top"
                             alt="{{ $item->nama_layanan }}"
                             style="height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center
                                    justify-content-center"
                             style="height: 200px;">
                            <span class="text-muted">
                                Belum ada gambar
                            </span>
                        </div>
                    @endif

                    <div class="card-body">

                        <small class="text-muted">
                            {{ $item->kategori->nama_kategori }}
                        </small>

                        <h5 class="card-title mt-2">
                            {{ $item->nama_layanan }}
                        </h5>

                        <p class="fw-bold text-primary mb-1">
                            Rp{{ number_format($item->harga, 0, ',', '.') }}
                        </p>

                        <p class="text-muted small">
                            {{ $item->durasi }} menit
                        </p>

                        @if($role === 'admin')
                            @if($item->status_aktif)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        @endif

                    </div>

                    <div class="card-footer bg-white">

                        <a href="{{ route('layanan.show', $item->id) }}"
                           class="btn btn-outline-primary btn-sm w-100">
                            Lihat Detail
                        </a>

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

                        @elseif(!$role && auth()->guest())

                            <a href="{{ route('login') }}"
                            class="btn btn-primary btn-sm w-100 mt-2">
                                Login untuk Reservasi
                            </a>

                        @endif

                        @if($role === 'admin')
                            <div class="d-flex gap-2 mt-2">

                                <a href="{{ route('layanan.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm flex-fill">
                                    Edit
                                </a>

                                <form action="{{ route('layanan.destroy', $item->id) }}"
                                      method="POST"
                                      class="flex-fill"
                                      onsubmit="return confirm('Yakin hapus layanan ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm w-100">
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
                <div class="alert alert-info">
                    Layanan tidak ditemukan.
                </div>
            </div>
        @endforelse

    </div>

    <div class="mt-4">
        {{ $data->links('pagination::bootstrap-5') }}
    </div>

</div>
@endsection
