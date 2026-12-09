@extends('layouts.app')

@section('title', 'Pengajuan Konsultasi')

@section('content')
<div class="container">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-sm">

                <div class="card-header">
                    <h5 class="mb-0">
                        Form Pengajuan Konsultasi Nail Art
                    </h5>
                </div>

                <div class="card-body">

                    <p class="text-muted">
                        Isi formulir berikut untuk berkonsultasi dengan
                        Nailist mengenai desain nail art yang kamu inginkan.
                    </p>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <strong>Periksa kembali formulir:</strong>

                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if($nailist->isEmpty())
                        <div class="alert alert-warning">
                            Belum ada Nailist yang tersedia untuk konsultasi.
                        </div>
                    @endif

                    <form action="{{ route('konsultasi.store') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        {{-- Pilihan Nailist --}}
                        <div class="mb-3">

                            <label for="nailist_id" class="form-label">
                                Pilih Nailist
                                <span class="text-danger">*</span>
                            </label>

                            <select name="nailist_id"
                                    id="nailist_id"
                                    class="form-select @error('nailist_id') is-invalid @enderror"
                                    required>

                                <option value="">
                                    -- Pilih Nailist --
                                </option>

                                @foreach($nailist as $item)

                                    <option value="{{ $item->id }}"
                                        @selected(old('nailist_id') == $item->id)>

                                        {{ $item->nama_nailist }}

                                        @if($item->spesialisasi)
                                            - {{ $item->spesialisasi }}
                                        @endif

                                    </option>

                                @endforeach

                            </select>

                            @error('nailist_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted">
                                Konsultasi akan ditangani oleh Nailist
                                yang kamu pilih.
                            </small>

                        </div>

                        {{-- Pilihan kategori --}}
                        <div class="mb-3">

                            <label for="kategori_id" class="form-label">
                                Kategori Nail Art
                                <span class="text-danger">*</span>
                            </label>

                            <select name="kategori_id"
                                    id="kategori_id"
                                    class="form-select @error('kategori_id') is-invalid @enderror"
                                    required>

                                <option value="">
                                    -- Pilih Kategori --
                                </option>

                                @foreach($kategori as $item)

                                    <option value="{{ $item->id }}"
                                        @selected(old('kategori_id') == $item->id)>

                                        {{ $item->nama_kategori }}

                                    </option>

                                @endforeach

                            </select>

                            @error('kategori_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Foto kondisi kuku --}}
                        <div class="mb-3">

                            <label for="foto_kondisi" class="form-label">
                                Foto Kondisi Kuku
                                <span class="text-danger">*</span>
                            </label>

                            <input type="file"
                                   name="foto_kondisi"
                                   id="foto_kondisi"
                                   class="form-control @error('foto_kondisi') is-invalid @enderror"
                                   accept=".jpg,.jpeg,.png,.webp"
                                   required>

                            @error('foto_kondisi')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted">
                                Format JPG, JPEG, PNG, atau WEBP.
                                Maksimal 5 MB.
                            </small>

                        </div>

                        {{-- Foto referensi desain --}}
                        <div class="mb-3">

                            <label for="foto_referensi" class="form-label">
                                Foto Referensi Desain
                            </label>

                            <input type="file"
                                   name="foto_referensi"
                                   id="foto_referensi"
                                   class="form-control @error('foto_referensi') is-invalid @enderror"
                                   accept=".jpg,.jpeg,.png,.webp">

                            @error('foto_referensi')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted">
                                Opsional. Format JPG, JPEG, PNG,
                                atau WEBP. Maksimal 5 MB.
                            </small>

                        </div>

                        {{-- Informasi privasi --}}
                        <div class="alert alert-info">

                            <i class="bi bi-shield-lock"></i>

                            Foto konsultasi disimpan secara privat
                            dan hanya dapat diakses oleh kamu,
                            Nailist yang menangani konsultasi,
                            serta Administrator yang berwenang.

                        </div>

                        {{-- Budget konsultasi --}}
                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label for="budget_min" class="form-label">
                                    Budget Minimum (Rp)
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="number"
                                       name="budget_min"
                                       id="budget_min"
                                       class="form-control @error('budget_min') is-invalid @enderror"
                                       min="0"
                                       max="2147483647"
                                       step="1"
                                       value="{{ old('budget_min') }}"
                                       placeholder="Contoh: 50000"
                                       required>

                                @error('budget_min')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="col-md-6 mb-3">

                                <label for="budget_max" class="form-label">
                                    Budget Maksimum (Rp)
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="number"
                                       name="budget_max"
                                       id="budget_max"
                                       class="form-control @error('budget_max') is-invalid @enderror"
                                       min="0"
                                       max="2147483647"
                                       step="1"
                                       value="{{ old('budget_max') }}"
                                       placeholder="Contoh: 150000"
                                       required>

                                @error('budget_max')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <small class="text-muted">
                                    Tidak boleh kurang dari budget minimum.
                                </small>

                            </div>

                        </div>

                        {{-- Permintaan khusus --}}
                        <div class="mb-3">

                            <label for="permintaan_khusus"
                                   class="form-label">
                                Permintaan Khusus
                            </label>

                            <textarea name="permintaan_khusus"
                                      id="permintaan_khusus"
                                      class="form-control @error('permintaan_khusus') is-invalid @enderror"
                                      rows="4"
                                      maxlength="2000"
                                      placeholder="Contoh: ingin desain minimalis dengan warna pastel...">{{ old('permintaan_khusus') }}</textarea>

                            @error('permintaan_khusus')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted">
                                Opsional, maksimal 2000 karakter.
                            </small>

                        </div>

                        <hr>

                        {{-- Tombol aksi --}}
                        <div class="d-flex justify-content-between gap-2">

                            <a href="{{ route('konsultasi.index') }}"
                               class="btn btn-secondary">
                                Kembali
                            </a>

                            <button type="submit"
                                    class="btn btn-primary"
                                    @disabled($nailist->isEmpty())>

                                Kirim Konsultasi

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>

</div>
@endsection
