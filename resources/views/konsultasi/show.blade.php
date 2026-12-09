@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Detail Konsultasi Nail Art</h3>
            <p class="text-muted mb-0">
                Informasi pengajuan dan hasil konsultasi.
            </p>
        </div>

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

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATUS KONSULTASI --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1">Status Konsultasi</h5>
                <small class="text-muted">
                    Diajukan pada
                    {{ $konsultasi->created_at->format('d-m-Y H:i') }}
                </small>
            </div>

            @if ($konsultasi->status === 'pending')
                <span class="badge bg-warning text-dark">
                    Menunggu Respons
                </span>
            @elseif ($konsultasi->status === 'responded')
                <span class="badge bg-success">
                    Sudah Direspons
                </span>
            @elseif ($konsultasi->status === 'completed')
                <span class="badge bg-secondary">
                    Selesai
                </span>
            @endif
        </div>
    </div>

    {{-- INFORMASI PENGAJUAN --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h5 class="mb-0">Informasi Pengajuan</h5>
        </div>

        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-4 fw-bold">Customer</div>
                <div class="col-md-8">
                    {{ $konsultasi->user->name ?? '-' }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 fw-bold">Nailist Pilihan</div>
                <div class="col-md-8">
                    {{ $konsultasi->nailist->nama_nailist ?? '-' }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 fw-bold">Kategori</div>
                <div class="col-md-8">
                    {{ $konsultasi->kategori->nama_kategori ?? '-' }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 fw-bold">Budget</div>
                <div class="col-md-8">
                    Rp{{ number_format($konsultasi->budget_min, 0, ',', '.') }}
                    -
                    Rp{{ number_format($konsultasi->budget_max, 0, ',', '.') }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 fw-bold">Permintaan Khusus</div>
                <div class="col-md-8">
                    {{ $konsultasi->permintaan_khusus ?: '-' }}
                </div>
            </div>

            <hr>

            <h6 class="mb-3">Foto Kondisi Kuku</h6>
            <img src="{{ asset('storage/' . $konsultasi->foto_kondisi) }}"
                 alt="Foto kondisi kuku"
                 class="img-fluid rounded mb-3"
                 style="max-width: 300px;">

            @if ($konsultasi->foto_referensi)
                <h6 class="mb-3">Foto Referensi Desain</h6>
                <img src="{{ asset('storage/' . $konsultasi->foto_referensi) }}"
                     alt="Foto referensi desain"
                     class="img-fluid rounded"
                     style="max-width: 300px;">
            @endif

        </div>
    </div>

    {{-- FORM RESPONS NAILIST --}}
    @if ($role === 'nailist' && $konsultasi->status === 'pending')
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h5 class="mb-0">Berikan Respons Konsultasi</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('konsultasi.respond', $konsultasi->id) }}"
                      method="POST">

                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label for="layanan_id" class="form-label">
                            Rekomendasi Layanan
                        </label>

                        <select name="layanan_id"
                                id="layanan_id"
                                class="form-select"
                                required>
                            <option value="">-- Pilih Layanan --</option>

                            @foreach ($layanan as $item)
                                <option value="{{ $item->id }}"
                                    {{ old('layanan_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_layanan }}
                                </option>
                            @endforeach
                        </select>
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

                    <div class="row">
                        <div class="col-md-6 mb-3">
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

                        <div class="col-md-6 mb-3">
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
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Kirim Respons
                    </button>

                </form>

            </div>
        </div>
    @endif

    {{-- HASIL RESPONS NAILIST --}}
    @if (in_array($konsultasi->status, ['responded', 'completed']))
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h5 class="mb-0">Hasil Konsultasi dari Nailist</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <strong>Layanan Rekomendasi</strong>
                    <p class="mb-0">
                        {{ $konsultasi->layanan->nama_layanan ?? '-' }}
                    </p>
                </div>

                <div class="mb-3">
                    <strong>Rekomendasi Desain</strong>
                    <p class="mb-0">
                        {{ $konsultasi->rekomendasi_desain ?? '-' }}
                    </p>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Estimasi Harga</strong>
                        <p class="mb-0">
                            Rp{{ number_format($konsultasi->estimasi_harga ?? 0, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Estimasi Durasi</strong>
                        <p class="mb-0">
                            {{ $konsultasi->estimasi_durasi ?? '-' }} menit
                        </p>
                    </div>
                </div>

                @if ($konsultasi->responded_at)
                    <small class="text-muted">
                        Direspons pada
                        {{ $konsultasi->responded_at->format('d-m-Y H:i') }}
                    </small>
                @endif

            </div>
        </div>
    @endif

    {{-- CUSTOMER MENYELESAIKAN KONSULTASI --}}
    @if ($role === 'customer' && $konsultasi->status === 'responded')
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Konsultasi Sudah Direspons</h5>

                <p class="text-muted">
                    Jika sudah membaca rekomendasi Nailist dan konsultasi
                    selesai, kamu dapat menyelesaikan konsultasi ini.
                </p>

                <form action="{{ route('konsultasi.complete', $konsultasi->id) }}"
                      method="POST">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="btn btn-success"
                            onclick="return confirm('Yakin ingin menyelesaikan konsultasi ini?')">
                        Selesaikan Konsultasi
                    </button>

                </form>
            </div>
        </div>
    @endif

</div>
@endsection
