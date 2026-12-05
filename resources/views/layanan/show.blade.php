@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card shadow-sm">
        <div class="row g-0">

            <div class="col-md-6">

                @if($layanan->gambar)
                    <img src="{{ asset('storage/' . $layanan->gambar) }}"
                         alt="{{ $layanan->nama_layanan }}"
                         class="img-fluid rounded"
                         style="width: 100%; height: 400px; object-fit: cover;">
                @else
                    <div class="bg-light d-flex align-items-center
                                justify-content-center"
                         style="height: 400px;">
                        Belum ada gambar
                    </div>
                @endif

            </div>

            <div class="col-md-6">
                <div class="card-body p-4">

                    <p class="text-muted">
                        {{ $layanan->kategori->nama_kategori }}
                    </p>

                    <h2>{{ $layanan->nama_layanan }}</h2>

                    <h3 class="text-primary">
                        Rp{{ number_format($layanan->harga, 0, ',', '.') }}
                    </h3>

                    <hr>

                    <p>
                        <strong>Model:</strong>
                        {{ ucfirst($layanan->model ?? '-') }}
                    </p>

                    <p>
                        <strong>Durasi:</strong>
                        {{ $layanan->durasi }} menit
                    </p>

                    <p>
                        <strong>Deskripsi:</strong>
                    </p>

                    <p>
                        {{ $layanan->deskripsi ?? 'Belum ada deskripsi.' }}
                    </p>

                    @guest

                        <a href="{{ route('login') }}"
                           class="btn btn-primary">
                            Login untuk Reservasi
                        </a>

                    @else

                        @if(session('user_role') === 'customer' && $layanan->status_aktif)

                            @if(in_array($layanan->kategori->kode_kategori, [
                                'press_on',
                                'kuku_asli'
                            ]))

                                <a href="{{ route('reservasi.create', [
                                    'layanan_id' => $layanan->id
                                ]) }}"
                                   class="btn btn-primary">
                                    Pesan Sekarang
                                </a>

                            @else

                                <a href="{{ route('reservasi.create') }}"
                                   class="btn btn-primary">
                                    Pilih dalam Reservasi
                                </a>

                            @endif

                        @endif

                    @endguest

                    <a href="{{ route('layanan.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
