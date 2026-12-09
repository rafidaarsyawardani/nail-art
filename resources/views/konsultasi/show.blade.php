@extends('layouts.app')

@section('title', 'Detail Konsultasi')

@section('content')
<div class="container">

    {{-- Judul halaman --}}
    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-3 mb-4">

        <div>
            <h3>Detail Konsultasi #{{ $konsultasi->id }}</h3>

            <p class="text-muted mb-0">
                Informasi pengajuan dan hasil konsultasi Nail Art.
            </p>
        </div>

        <a href="{{ route('konsultasi.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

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

    {{-- Pesan validasi --}}
    @if($errors->any())
        <div class="alert alert-danger">

            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    {{-- Informasi khusus Admin --}}
    @if($role === 'admin')

        <div class="alert alert-info">

            <i class="bi bi-info-circle"></i>

            Administrator hanya dapat memantau konsultasi.
            Respons diberikan oleh Nailist yang dipilih Customer.

        </div>

    @endif

    {{-- Status konsultasi --}}
    <div class="card shadow-sm mb-4">

        <div class="card-body d-flex flex-wrap
                    justify-content-between align-items-center gap-3">

            <div>

                <h5 class="mb-1">
                    Status Konsultasi
                </h5>

                <small class="text-muted">

                    Diajukan pada
                    {{ $konsultasi->created_at?->format('d-m-Y H:i') }}

                </small>

            </div>

            @switch($konsultasi->status)

                @case('pending')

                    <span class="badge bg-warning text-dark">
                        Menunggu Respons
                    </span>

                    @break

                @case('responded')

                    <span class="badge bg-success">
                        Sudah Direspons
                    </span>

                    @break

                @case('completed')

                    <span class="badge bg-secondary">
                        Selesai
                    </span>

                    @break

                @default

                    <span class="badge bg-secondary">
                        {{ ucfirst($konsultasi->status) }}
                    </span>

            @endswitch

        </div>

    </div>

    {{-- Informasi pengajuan --}}
    <div class="card shadow-sm mb-4">

        <div class="card-header">

            <h5 class="mb-0">
                Informasi Pengajuan
            </h5>

        </div>

        <div class="card-body">

            <div class="row mb-3">

                <div class="col-md-4 fw-bold">
                    Customer
                </div>

                <div class="col-md-8">
                    {{ $konsultasi->user?->name ?? '-' }}
                </div>

            </div>

            <div class="row mb-3">

                <div class="col-md-4 fw-bold">
                    Nailist Pilihan
                </div>

                <div class="col-md-8">
                    {{ $konsultasi->nailist?->nama_nailist ?? '-' }}
                </div>

            </div>

            <div class="row mb-3">

                <div class="col-md-4 fw-bold">
                    Kategori
                </div>

                <div class="col-md-8">
                    {{ $konsultasi->kategori?->nama_kategori ?? '-' }}
                </div>

            </div>

            <div class="row mb-3">

                <div class="col-md-4 fw-bold">
                    Budget
                </div>

                <div class="col-md-8">

                    Rp{{ number_format($konsultasi->budget_min, 0, ',', '.') }}

                    -

                    Rp{{ number_format($konsultasi->budget_max, 0, ',', '.') }}

                </div>

            </div>

            <div class="row mb-3">

                <div class="col-md-4 fw-bold">
                    Permintaan Khusus
                </div>

                <div class="col-md-8"
                     style="white-space: pre-wrap;">{{ $konsultasi->permintaan_khusus ?: '-' }}</div>

            </div>

            <hr>

            {{-- Foto konsultasi privat --}}
            <div class="row g-4">

                <div class="col-md-6">

                    <h6 class="mb-3">
                        Foto Kondisi Kuku
                    </h6>

                    @if($konsultasi->foto_kondisi)

                        <a href="{{ route('konsultasi.foto', [
                            'id' => $konsultasi->id,
                            'jenis' => 'kondisi'
                        ]) }}"
                           target="_blank"
                           rel="noopener noreferrer">

                            <img src="{{ route('konsultasi.foto', [
                                'id' => $konsultasi->id,
                                'jenis' => 'kondisi'
                            ]) }}"
                                 alt="Foto kondisi kuku"
                                 class="img-fluid rounded border"
                                 style="max-height: 300px; object-fit: contain;">

                        </a>

                    @else

                        <p class="text-muted">
                            Foto tidak tersedia.
                        </p>

                    @endif

                </div>

                <div class="col-md-6">

                    <h6 class="mb-3">
                        Foto Referensi Desain
                    </h6>

                    @if($konsultasi->foto_referensi)

                        <a href="{{ route('konsultasi.foto', [
                            'id' => $konsultasi->id,
                            'jenis' => 'referensi'
                        ]) }}"
                           target="_blank"
                           rel="noopener noreferrer">

                            <img src="{{ route('konsultasi.foto', [
                                'id' => $konsultasi->id,
                                'jenis' => 'referensi'
                            ]) }}"
                                 alt="Foto referensi desain"
                                 class="img-fluid rounded border"
                                 style="max-height: 300px; object-fit: contain;">

                        </a>

                    @else

                        <p class="text-muted">
                            Tidak ada foto referensi.
                        </p>

                    @endif

                </div>

            </div>

            <div class="small text-muted mt-3">

                <i class="bi bi-shield-lock"></i>

                Foto konsultasi hanya dapat diakses oleh
                pengguna yang memiliki hak akses.

            </div>

        </div>

    </div>

    {{-- Form respons khusus Nailist --}}
    @if($role === 'nailist' &&
        $konsultasi->status === 'pending')

        <div class="card shadow-sm mb-4">

            <div class="card-header">

                <h5 class="mb-0">
                    Berikan Respons Konsultasi
                </h5>

            </div>

            <div class="card-body">

                <p class="text-muted">
                    Berikan rekomendasi berdasarkan permintaan,
                    foto referensi, dan budget Customer.
                </p>

                @if($layanan->isEmpty())

                    <div class="alert alert-warning">
                        Belum ada layanan aktif yang dapat direkomendasikan.
                    </div>

                @endif

                <form action="{{ route('konsultasi.respond', $konsultasi->id) }}"
                      method="POST">

                    @csrf
                    @method('PATCH')

                    {{-- Rekomendasi layanan --}}
                    <div class="mb-3">

                        <label for="layanan_id" class="form-label">
                            Rekomendasi Layanan
                            <span class="text-danger">*</span>
                        </label>

                        <select name="layanan_id"
                                id="layanan_id"
                                class="form-select @error('layanan_id') is-invalid @enderror"
                                required>

                            <option value="">
                                -- Pilih Layanan --
                            </option>

                            @foreach($layanan as $item)

                                <option value="{{ $item->id }}"
                                    @selected(old('layanan_id') == $item->id)>

                                    {{ $item->nama_layanan }}

                                    - Rp{{ number_format($item->harga, 0, ',', '.') }}

                                    ({{ $item->durasi }} menit)

                                </option>

                            @endforeach

                        </select>

                        @error('layanan_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Rekomendasi desain --}}
                    <div class="mb-3">

                        <label for="rekomendasi_desain"
                               class="form-label">

                            Rekomendasi Desain
                            <span class="text-danger">*</span>

                        </label>

                        <textarea name="rekomendasi_desain"
                                  id="rekomendasi_desain"
                                  class="form-control @error('rekomendasi_desain') is-invalid @enderror"
                                  rows="5"
                                  maxlength="3000"
                                  placeholder="Tuliskan rekomendasi desain untuk Customer..."
                                  required>{{ old('rekomendasi_desain') }}</textarea>

                        @error('rekomendasi_desain')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <small class="text-muted">
                            Maksimal 3000 karakter.
                        </small>

                    </div>

                    {{-- Estimasi harga dan durasi --}}
                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label for="estimasi_harga"
                                   class="form-label">

                                Estimasi Harga (Rp)
                                <span class="text-danger">*</span>

                            </label>

                            <input type="number"
                                   name="estimasi_harga"
                                   id="estimasi_harga"
                                   class="form-control @error('estimasi_harga') is-invalid @enderror"
                                   min="0"
                                   max="2147483647"
                                   step="1"
                                   value="{{ old('estimasi_harga') }}"
                                   required>

                            @error('estimasi_harga')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="col-md-6 mb-3">

                            <label for="estimasi_durasi"
                                   class="form-label">

                                Estimasi Durasi (Menit)
                                <span class="text-danger">*</span>

                            </label>

                            <input type="number"
                                   name="estimasi_durasi"
                                   id="estimasi_durasi"
                                   class="form-control @error('estimasi_durasi') is-invalid @enderror"
                                   min="1"
                                   max="2147483647"
                                   step="1"
                                   value="{{ old('estimasi_durasi') }}"
                                   required>

                            @error('estimasi_durasi')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                    <div class="alert alert-info">

                        Respons akan dicatat atas nama:

                        <strong>
                            {{ Auth::user()->name }}
                        </strong>

                    </div>

                    <button type="submit"
                            class="btn btn-primary"
                            @disabled($layanan->isEmpty())
                            onclick="return confirm('Kirim respons konsultasi ini?')">

                        <i class="bi bi-send"></i>
                        Kirim Respons

                    </button>

                </form>

            </div>

        </div>

    @endif

    {{-- Hasil respons Nailist --}}
    @if(in_array($konsultasi->status, [
        'responded',
        'completed'
    ], true))

        <div class="card shadow-sm mb-4">

            <div class="card-header">

                <h5 class="mb-0">
                    Hasil Konsultasi dari Nailist
                </h5>

            </div>

            <div class="card-body">

                {{-- Identitas pemberi respons --}}
                <div class="row mb-3">

                    <div class="col-md-4 fw-bold">
                        Direspons Oleh
                    </div>

                    <div class="col-md-8">

                        {{ $konsultasi->pemberiRespons?->name
                            ?? 'Tidak tercatat' }}

                    </div>

                </div>

                <div class="row mb-3">

                    <div class="col-md-4 fw-bold">
                        Waktu Respons
                    </div>

                    <div class="col-md-8">

                        {{ $konsultasi->responded_at?->format('d-m-Y H:i')
                            ?? '-' }}

                    </div>

                </div>

                <hr>

                {{-- Layanan rekomendasi --}}
                <div class="mb-3">

                    <strong>Layanan Rekomendasi</strong>

                    <p class="mb-0">
                        {{ $konsultasi->layanan?->nama_layanan ?? '-' }}
                    </p>

                </div>

                {{-- Rekomendasi desain --}}
                <div class="mb-3">

                    <strong>Rekomendasi Desain</strong>

                    <p class="mb-0"
                       style="white-space: pre-wrap;">{{ $konsultasi->rekomendasi_desain ?? '-' }}</p>

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <strong>Estimasi Harga</strong>

                        <p class="mb-0">

                            @if($konsultasi->estimasi_harga !== null)

                                Rp{{ number_format(
                                    $konsultasi->estimasi_harga,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            @else

                                -

                            @endif

                        </p>

                    </div>

                    <div class="col-md-6 mb-3">

                        <strong>Estimasi Durasi</strong>

                        <p class="mb-0">

                            @if($konsultasi->estimasi_durasi !== null)

                                {{ $konsultasi->estimasi_durasi }} menit

                            @else

                                -

                            @endif

                        </p>

                    </div>

                </div>

                <div class="alert alert-info mb-0">

                    Harga dan durasi tersebut merupakan estimasi
                    dari Nailist. Total reservasi dihitung berdasarkan
                    layanan yang dipilih pada form reservasi.

                </div>

            </div>

        </div>

    @endif

    {{-- Informasi konsultasi menunggu respons --}}
    @if($role === 'customer' &&
        $konsultasi->status === 'pending')

        <div class="alert alert-warning">

            Konsultasi berhasil diajukan.
            Silakan menunggu respons dari

            <strong>
                {{ $konsultasi->nailist?->nama_nailist ?? 'Nailist' }}.
            </strong>

        </div>

    @endif

    {{-- Tindakan khusus Customer --}}
    @if($role === 'customer' &&
        in_array($konsultasi->status, [
            'responded',
            'completed'
        ], true))

        <div class="card shadow-sm mb-4">

            <div class="card-body">

                <h5>
                    Tindakan Selanjutnya
                </h5>

                <p class="text-muted">
                    Kamu dapat melanjutkan rekomendasi Nailist
                    menjadi reservasi layanan Nail Art.
                </p>

                @if(!$konsultasi->nailist?->status_aktif)

                    <div class="alert alert-warning">

                        Nailist yang menangani konsultasi ini
                        sedang tidak aktif.

                    </div>

                @endif

                <div class="d-flex flex-wrap gap-2">

                    {{-- Lanjutkan ke form reservasi --}}
                    @if($konsultasi->nailist?->status_aktif)

                        <a href="{{ route('reservasi.create', [
                            'konsultasi_id' => $konsultasi->id
                        ]) }}"
                           class="btn btn-primary">

                            <i class="bi bi-calendar-check"></i>
                            Lanjutkan Reservasi

                        </a>

                    @endif

                    {{-- Selesaikan konsultasi tanpa reservasi --}}
                    @if($konsultasi->status === 'responded')

                        <form action="{{ route('konsultasi.complete', $konsultasi->id) }}"
                              method="POST">

                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                    class="btn btn-success"
                                    onclick="return confirm('Yakin ingin menyelesaikan konsultasi ini?')">

                                <i class="bi bi-check-circle"></i>
                                Selesaikan Konsultasi

                            </button>

                        </form>

                    @endif

                </div>

            </div>

        </div>

    @endif

    {{-- Informasi konsultasi selesai --}}
    @if($konsultasi->status === 'completed')

        <div class="alert alert-success">

            <strong>Konsultasi telah selesai.</strong>

            @if($konsultasi->completed_at)

                <div class="small mt-1">

                    Diselesaikan pada
                    {{ $konsultasi->completed_at->format('d-m-Y H:i') }}

                </div>

            @endif

        </div>

    @endif

    {{-- Tombol kembali --}}
    <div class="mb-4">

        <a href="{{ route('konsultasi.index') }}"
           class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>
            Kembali ke Daftar Konsultasi

        </a>

    </div>

</div>
@endsection
