@extends('layouts.app')

@section('content')
<div class="container">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Form Pengajuan Konsultasi Nail Art</h5>
                </div>

                <div class="card-body">

                    <p class="text-muted">
                        Isi formulir berikut untuk berkonsultasi dengan Nailist
                        mengenai desain nail art yang kamu inginkan.
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Periksa kembali formulir:</strong>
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

                        <div class="mb-3">
                            <label for="nailist_id" class="form-label">
                                Pilih Nailist
                            </label>

                            <select name="nailist_id"
                                    id="nailist_id"
                                    class="form-select"
                                    required>
                                <option value="">-- Pilih Nailist --</option>

                                @foreach ($nailist as $item)
                                    <option value="{{ $item->id }}"
                                        {{ old('nailist_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama_nailist }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="kategori_id" class="form-label">
                                Kategori Nail Art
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

                        <div class="mb-3">
                            <label for="foto_kondisi" class="form-label">
                                Foto Kondisi Kuku
                            </label>

                            <input type="file"
                                   name="foto_kondisi"
                                   id="foto_kondisi"
                                   class="form-control"
                                   accept="image/*"
                                   required>

                            <small class="text-muted">
                                Wajib diisi. Format gambar, maksimal 5 MB.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label for="foto_referensi" class="form-label">
                                Foto Referensi Desain
                            </label>

                            <input type="file"
                                   name="foto_referensi"
                                   id="foto_referensi"
                                   class="form-control"
                                   accept="image/*">

                            <small class="text-muted">
                                Opsional. Unggah gambar desain yang kamu inginkan.
                            </small>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="budget_min" class="form-label">
                                    Budget Minimum (Rp)
                                </label>

                                <input type="number"
                                       name="budget_min"
                                       id="budget_min"
                                       class="form-control"
                                       min="0"
                                       value="{{ old('budget_min') }}"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="budget_max" class="form-label">
                                    Budget Maksimum (Rp)
                                </label>

                                <input type="number"
                                       name="budget_max"
                                       id="budget_max"
                                       class="form-control"
                                       min="0"
                                       value="{{ old('budget_max') }}"
                                       required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="permintaan_khusus" class="form-label">
                                Permintaan Khusus
                            </label>

                            <textarea name="permintaan_khusus"
                                      id="permintaan_khusus"
                                      class="form-control"
                                      rows="4"
                                      placeholder="Contoh: ingin desain minimalis dengan warna pastel...">{{ old('permintaan_khusus') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('konsultasi.index') }}"
                               class="btn btn-secondary">
                                Kembali
                            </a>

                            <button type="submit" class="btn btn-primary">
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
