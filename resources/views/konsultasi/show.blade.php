@extends('layouts.app')

@section('content')
<div class="container">

    <div class="row justify-content-center">
        <div class="col-md-9">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3>Detail Konsultasi</h3>

                <a href="{{ route('konsultasi.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <strong>Informasi Pengajuan</strong>
                </div>

                <div class="card-body">

                    <p>
                        <strong>Customer:</strong>
                        {{ $konsultasi->user->name ?? '-' }}
                    </p>

                    <p>
                        <strong>Kategori:</strong>
                        {{ $konsultasi->kategori->nama_kategori ?? '-' }}
                    </p>

                    <p>
                        <strong>Tanggal Pengajuan:</strong>
                        {{ $konsultasi->created_at->format('d-m-Y H:i') }}
                    </p>

                    <p>
                        <strong>Status:</strong>

                        @if ($konsultasi->status === 'pending')
                            <span class="badge bg-warning text-dark">
                                Menunggu Respons
                            </span>
                        @else
                            <span class="badge bg-success">
                                Selesai
                            </span>
                        @endif
                    </p>

                    <hr>

                    <h6>Foto Kondisi Kuku</h6>

                    <img src="{{ asset('storage/' . $konsultasi->foto_kondisi) }}"
                         alt="Foto kondisi kuku"
                         class="img-fluid rounded mb-3"
                         style="max-height: 250px;">

                    @if ($konsultasi->foto_referensi)
                        <h6>Foto Referensi Desain</h6>

                        <img src="{{ asset('storage/' . $konsultasi->foto_referensi) }}"
                             alt="Foto referensi desain"
                             class="img-fluid rounded mb-3"
                             style="max-height: 250px;">
                    @endif

                    <hr>

                    <p>
                        <strong>Budget Minimum:</strong>
                        Rp{{ number_format($konsultasi->budget_min, 0, ',', '.') }}
                    </p>

                    <p>
                        <strong>Budget Maksimum:</strong>
                        Rp{{ number_format($konsultasi->budget_max, 0, ',', '.') }}
                    </p>

                    <p>
                        <strong>Permintaan Khusus:</strong><br>
                        {{ $konsultasi->permintaan_khusus ?: '-' }}
                    </p>

                </div>
            </div>

            {{-- Hasil Konsultasi --}}
            @if ($konsultasi->status === 'completed')

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <strong>Hasil Konsultasi</strong>
                    </div>

                    <div class="card-body">

                        <p>
                            <strong>Rekomendasi Layanan:</strong>
                            {{ $konsultasi->layanan->nama_layanan ?? '-' }}
                        </p>

                        @if ($konsultasi->layanan && $konsultasi->layanan->gambar)
                            <div class="mb-3">
                                <img
                                    src="{{ asset('storage/' . $konsultasi->layanan->gambar) }}"
                                    alt="{{ $konsultasi->layanan->nama_layanan }}"
                                    class="img-fluid rounded shadow-sm"
                                    style="max-width: 350px; max-height: 300px; object-fit: cover;">
                            </div>
                        @endif

                        <p>
                            <strong>Rekomendasi Desain:</strong><br>
                            {{ $konsultasi->rekomendasi_desain }}
                        </p>

                        <p>
                            <strong>Estimasi Harga:</strong>
                            Rp{{ number_format($konsultasi->estimasi_harga, 0, ',', '.') }}
                        </p>

                        <p>
                            <strong>Estimasi Durasi:</strong>
                            {{ $konsultasi->estimasi_durasi }} menit
                        </p>

                        <p>
                            <strong>Ditangani oleh:</strong>
                            {{ $konsultasi->admin->name ?? '-' }}
                        </p>

                        <p class="mb-0">
                            <strong>Waktu Respons:</strong>
                            {{ $konsultasi->responded_at?->format('d-m-Y H:i') ?? '-' }}
                        </p>

                    </div>
                </div>

            @endif

            {{-- Form Respons Khusus Admin --}}
            @if (
                session('user_role') === 'admin' &&
                $konsultasi->status === 'pending'
            )

                            <div class="card shadow-sm mb-4">

                                <div class="card-header">
                                    <strong>Berikan Hasil Konsultasi</strong>
                                </div>

                                <div class="card-body">

                                    <form action="{{ route('konsultasi.respond', $konsultasi->id) }}"
                                        method="POST">

                                        @csrf

                                <div class="mb-3">
                                    <label class="form-label">
                                        Rekomendasi Layanan
                                    </label>

                                    <p class="text-muted small">
                                        Pilih layanan yang ingin direkomendasikan kepada customer.
                                    </p>

                                    <div class="row g-3">

                                        @foreach ($layanan as $item)
                                            <div class="col-md-6 col-lg-4">

                                                <label class="card h-100 shadow-sm"
                                                    style="cursor: pointer;">

                                                    <div class="card-body">

                                                        <div class="form-check mb-2">
                                                            <input
                                                                class="form-check-input"
                                                                type="radio"
                                                                name="layanan_id"
                                                                id="layanan_{{ $item->id }}"
                                                                value="{{ $item->id }}"
                                                                {{ old('layanan_id') == $item->id ? 'checked' : '' }}>

                                                            <strong>
                                                                {{ $item->nama_layanan }}
                                                            </strong>
                                                        </div>

                                                        @if ($item->gambar)
                                                            <img
                                                                src="{{ asset('storage/' . $item->gambar) }}"
                                                                alt="{{ $item->nama_layanan }}"
                                                                class="img-fluid rounded w-100"
                                                                style="height: 150px; object-fit: cover;">
                                                        @else
                                                            <div class="bg-light rounded d-flex
                                                                        align-items-center justify-content-center"
                                                                style="height: 150px;">
                                                                <span class="text-muted small">
                                                                    Belum ada gambar
                                                                </span>
                                                            </div>
                                                        @endif

                                                        <p class="text-primary fw-bold mt-2 mb-0">
                                                            Rp{{ number_format($item->harga, 0, ',', '.') }}
                                                        </p>

                                                        <small class="text-muted">
                                                            {{ $item->durasi }} menit
                                                        </small>

                                                    </div>

                                                </label>

                                            </div>
                                        @endforeach

                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="rekomendasi_desain" class="form-label">
                                    Rekomendasi Desain
                                </label>

                                <textarea name="rekomendasi_desain"
                                          id="rekomendasi_desain"
                                          class="form-control"
                                          rows="4"
                                          required>{{ old('rekomendasi_desain') }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="estimasi_harga" class="form-label">
                                    Estimasi Harga (Rp)
                                </label>

                                <input type="number"
                                       name="estimasi_harga"
                                       id="estimasi_harga"
                                       class="form-control"
                                       min="0"
                                       value="{{ old('estimasi_harga') }}"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label for="estimasi_durasi" class="form-label">
                                    Estimasi Durasi (Menit)
                                </label>

                                <input type="number"
                                       name="estimasi_durasi"
                                       id="estimasi_durasi"
                                       class="form-control"
                                       min="1"
                                       value="{{ old('estimasi_durasi') }}"
                                       required>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Kirim Hasil Konsultasi
                            </button>

                        </form>

                    </div>
                </div>

            @endif

        </div>
    </div>

</div>
@endsection
