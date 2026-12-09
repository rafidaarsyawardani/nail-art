@extends('layouts.app')

@section('content')
<div class="container">

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm">

                <div class="card-header">
                    <h5 class="mb-0">Form Pengajuan Konsultasi Nail Art</h5>
                </div>

                <div class="card-body">

                    <p class="text-muted">
                        Isi formulir berikut untuk mendapatkan rekomendasi
                        desain nail art sesuai kondisi kuku dan budget kamu.
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Terjadi kesalahan:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('konsultasi.store') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        {{-- Kategori Layanan --}}
                        <div class="mb-3">
                            <label for="kategori_id" class="form-label">
                                Kategori Layanan
                            </label>

                            <select name="kategori_id"
                                    id="kategori_id"
                                    class="form-select"
                                    required>

                                <option value="">-- Pilih Kategori --</option>

                                @foreach ($kategori as $item)
                                    <option value="{{ $item->id }}"
                                        {{ old('kategori_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama_kategori }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        {{-- Foto Kondisi Kuku --}}
                        <div class="mb-3">
                            <label for="foto_kondisi" class="form-label">
                                Foto Kondisi Kuku
                            </label>

                            <input type="file"
                                   name="foto_kondisi"
                                   id="foto_kondisi"
                                   class="form-control"
                                   accept="image/jpeg,image/png,image/webp"
                                   required>

                            <small class="text-muted">
                                Wajib diisi. Format JPG, JPEG, PNG, atau WEBP.
                                Maksimal 5 MB.
                            </small>
                        </div>

                        {{-- Foto Referensi --}}
                        <div class="mb-3">
                            <label for="foto_referensi" class="form-label">
                                Foto Referensi Desain
                                <span class="text-muted">(Opsional)</span>
                            </label>

                            <input type="file"
                                   name="foto_referensi"
                                   id="foto_referensi"
                                   class="form-control"
                                   accept="image/jpeg,image/png,image/webp">

                            <small class="text-muted">
                                Unggah contoh desain nail art yang kamu inginkan.
                                Maksimal 5 MB.
                            </small>
                        </div>

                        {{-- Budget --}}
                        <div class="mb-3">
                            <label class="form-label">
                                Rentang Budget (Rp)
                            </label>

                            <div class="row">
                                <div class="col-md-6">
                                    <input type="number"
                                           name="budget_min"
                                           class="form-control"
                                           placeholder="Budget minimum"
                                           min="0"
                                           value="{{ old('budget_min') }}"
                                           required>
                                </div>

                                <div class="col-md-6">
                                    <input type="number"
                                           name="budget_max"
                                           class="form-control"
                                           placeholder="Budget maksimum"
                                           min="0"
                                           value="{{ old('budget_max') }}"
                                           required>
                                </div>
                            </div>
                        </div>

                        {{-- Permintaan Khusus --}}
                        <div class="mb-3">
                            <label for="permintaan_khusus" class="form-label">
                                Permintaan Khusus
                                <span class="text-muted">(Opsional)</span>
                            </label>

                            <textarea name="permintaan_khusus"
                                      id="permintaan_khusus"
                                      class="form-control"
                                      rows="4"
                                      maxlength="1000"
                                      placeholder="Contoh: ingin desain minimalis dengan warna pastel...">{{ old('permintaan_khusus') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('konsultasi.index') }}"
                               class="btn btn-secondary">
                                Kembali
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Kirim Pengajuan
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
