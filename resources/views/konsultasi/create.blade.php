@extends('layouts.app')

@section('title', 'Pengajuan Konsultasi')

@section('content')

<div class="container py-4 konsultasi-page">

    {{-- Judul halaman --}}
    <div class="konsultasi-header">

        <p class="reservasi-section-label">
            PERSONAL NAIL CONSULTATION
        </p>

        <h1 class="page-title">
            Pengajuan Konsultasi
        </h1>

        <p class="page-description">
            Diskusikan desain nail art impianmu bersama nailist kami.
        </p>

    </div>

    {{-- Notifikasi --}}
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

    {{-- Validasi --}}
    @if($errors->any())

        <div class="alert alert-danger">

            <div class="fw-semibold mb-2">
                Periksa kembali formulir konsultasi.
            </div>

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    @if($nailist->isEmpty())

        <div class="alert alert-warning">

            <i class="bi bi-exclamation-triangle me-2"></i>

            Belum ada nailist yang tersedia untuk konsultasi.

        </div>

    @endif

    @if($kategori->isEmpty())

        <div class="alert alert-warning">

            Belum ada kategori layanan yang tersedia.

        </div>

    @endif

    {{-- Form konsultasi --}}
    <form action="{{ route('konsultasi.store') }}"
          method="POST"
          enctype="multipart/form-data"
          id="form-konsultasi">

        @csrf

        {{-- Informasi konsultasi --}}
        <div class="card konsultasi-card mb-4">

            <div class="card-header">

                <div class="reservasi-step-heading">

                    <span class="reservasi-step-number">
                        1
                    </span>

                    <div>

                        <h5>Informasi Konsultasi</h5>

                        <p>
                            Tentukan nailist dan kategori layanan yang kamu inginkan.
                        </p>

                    </div>

                </div>

            </div>

            <div class="card-body">

                <div class="row g-3">

                    {{-- Pilihan nailist --}}
                    <div class="col-md-6">

                        <label for="nailist_id" class="form-label">

                            Pilih Nailist
                            <span class="text-danger">*</span>

                        </label>

                        <select name="nailist_id"
                                id="nailist_id"
                                class="form-select @error('nailist_id') is-invalid @enderror"
                                required>

                            <option value="">
                                Pilih Nailist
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

                        <div class="form-text">

                            Konsultasi akan ditangani oleh nailist
                            yang kamu pilih.

                        </div>

                    </div>

                    {{-- Pilihan kategori --}}
                    <div class="col-md-6">

                        <label for="kategori_id" class="form-label">

                            Kategori Layanan
                            <span class="text-danger">*</span>

                        </label>

                        <select name="kategori_id"
                                id="kategori_id"
                                class="form-select @error('kategori_id') is-invalid @enderror"
                                required>

                            <option value="">
                                Pilih Kategori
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

                        <div class="form-text">

                            Pilih kategori nail art yang ingin
                            kamu konsultasikan.

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- Foto konsultasi --}}
        <div class="card konsultasi-card mb-4">

            <div class="card-header">

                <div class="reservasi-step-heading">

                    <span class="reservasi-step-number">
                        2
                    </span>

                    <div>

                        <h5>Foto Konsultasi</h5>

                        <p>
                            Bantu nailist memahami kondisi kuku dan desain pilihanmu.
                        </p>

                    </div>

                </div>

            </div>

            <div class="card-body">

                <div class="row g-4">

                    {{-- Foto kondisi kuku --}}
                    <div class="col-md-6">

                        <label for="foto_kondisi" class="form-label">

                            Foto Kondisi Kuku
                            <span class="text-danger">*</span>

                        </label>

                        <div class="konsultasi-upload-box">

                            <div class="konsultasi-upload-preview"
                                 id="preview-kondisi">

                                <div id="placeholder-kondisi"
                                     class="konsultasi-upload-placeholder">

                                    <i class="bi bi-camera"></i>

                                    <span>
                                        Foto Kondisi Kuku
                                    </span>

                                    <small>
                                        Unggah foto kuku saat ini.
                                    </small>

                                </div>

                                <img id="gambar-kondisi"
                                     alt="Preview foto kondisi kuku"
                                     hidden>

                            </div>

                            <div class="konsultasi-upload-content">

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

                                <div id="error-kondisi"
                                     class="text-danger small mt-2"
                                     aria-live="polite">
                                </div>

                                <button type="button"
                                        id="hapus-kondisi"
                                        class="btn btn-outline-danger btn-sm mt-2"
                                        hidden>

                                    <i class="bi bi-trash me-1"></i>
                                    Hapus Foto

                                </button>

                            </div>

                        </div>

                        <div class="form-text">
                            Wajib diunggah. Pastikan foto terlihat jelas.
                        </div>

                    </div>

                    {{-- Foto referensi desain --}}
                    <div class="col-md-6">

                        <label for="foto_referensi" class="form-label">

                            Foto Referensi Desain

                            <span class="text-muted small">
                                (Opsional)
                            </span>

                        </label>

                        <div class="konsultasi-upload-box">

                            <div class="konsultasi-upload-preview"
                                 id="preview-referensi">

                                <div id="placeholder-referensi"
                                     class="konsultasi-upload-placeholder">

                                    <i class="bi bi-image"></i>

                                    <span>
                                        Referensi Desain
                                    </span>

                                    <small>
                                        Unggah desain nail art pilihanmu.
                                    </small>

                                </div>

                                <img id="gambar-referensi"
                                     alt="Preview foto referensi desain"
                                     hidden>

                            </div>

                            <div class="konsultasi-upload-content">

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

                                <div id="error-referensi"
                                     class="text-danger small mt-2"
                                     aria-live="polite">
                                </div>

                                <button type="button"
                                        id="hapus-referensi"
                                        class="btn btn-outline-danger btn-sm mt-2"
                                        hidden>

                                    <i class="bi bi-trash me-1"></i>
                                    Hapus Foto

                                </button>

                            </div>

                        </div>

                        <div class="form-text">

                            Tambahkan referensi apabila sudah
                            memiliki desain pilihan.

                        </div>

                    </div>

                </div>

                <div class="form-text mt-3">

                    <i class="bi bi-info-circle me-1"></i>

                    Format JPG, JPEG, PNG, atau WEBP.
                    Maksimal 5 MB untuk setiap foto.

                </div>

                {{-- Informasi privasi --}}
                <div class="konsultasi-notice mt-4">

                    <div class="konsultasi-notice-icon">

                        <i class="bi bi-shield-lock"></i>

                    </div>

                    <div>

                        <h6>Privasi Foto Konsultasi</h6>

                        <p>

                            Foto disimpan secara privat dan hanya
                            dapat diakses oleh kamu, nailist yang
                            menangani konsultasi, serta admin
                            yang berwenang.

                        </p>

                    </div>

                </div>

            </div>

        </div>

        {{-- Budget dan preferensi --}}
        <div class="card konsultasi-card mb-4">

            <div class="card-header">

                <div class="reservasi-step-heading">

                    <span class="reservasi-step-number">
                        3
                    </span>

                    <div>

                        <h5>Budget dan Preferensi</h5>

                        <p>
                            Sampaikan kisaran budget dan detail desain yang kamu inginkan.
                        </p>

                    </div>

                </div>

            </div>

            <div class="card-body">

                <div class="row g-3">

                    {{-- Budget minimum --}}
                    <div class="col-md-6">

                        <label for="budget_min" class="form-label">

                            Budget Minimum
                            <span class="text-danger">*</span>

                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                Rp
                            </span>

                            <input type="number"
                                   name="budget_min"
                                   id="budget_min"
                                   class="form-control @error('budget_min') is-invalid @enderror"
                                   min="0"
                                   max="2147483647"
                                   step="1"
                                   value="{{ old('budget_min') }}"
                                   placeholder="50000"
                                   required>

                            @error('budget_min')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                    </div>

                    {{-- Budget maksimum --}}
                    <div class="col-md-6">

                        <label for="budget_max" class="form-label">

                            Budget Maksimum
                            <span class="text-danger">*</span>

                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                Rp
                            </span>

                            <input type="number"
                                   name="budget_max"
                                   id="budget_max"
                                   class="form-control @error('budget_max') is-invalid @enderror"
                                   min="0"
                                   max="2147483647"
                                   step="1"
                                   value="{{ old('budget_max') }}"
                                   placeholder="150000"
                                   required>

                            @error('budget_max')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                        <div id="error-budget"
                             class="text-danger small mt-2"
                             aria-live="polite">
                        </div>

                    </div>

                    {{-- Ringkasan budget --}}
                    <div class="col-12">

                        <div class="konsultasi-budget-summary">

                            <div class="konsultasi-budget-summary-info">

                                <span class="konsultasi-budget-icon">

                                    <i class="bi bi-wallet2"></i>

                                </span>

                                <div>

                                    <div class="konsultasi-budget-label">
                                        Kisaran Budget
                                    </div>

                                    <small class="text-muted">

                                        Acuan rekomendasi layanan
                                        oleh nailist.

                                    </small>

                                </div>

                            </div>

                            <strong id="ringkasan-budget"
                                    class="konsultasi-budget-value"
                                    aria-live="polite">

                                Belum diisi

                            </strong>

                        </div>

                    </div>

                    {{-- Permintaan khusus --}}
                    <div class="col-12">

                        <label for="permintaan_khusus"
                               class="form-label">

                            Permintaan Khusus

                            <span class="text-muted small">
                                (Opsional)
                            </span>

                        </label>

                        <textarea name="permintaan_khusus"
                                  id="permintaan_khusus"
                                  class="form-control @error('permintaan_khusus') is-invalid @enderror"
                                  rows="5"
                                  maxlength="2000"
                                  placeholder="Contoh: Saya ingin desain minimalis dengan warna pastel dan sedikit aksen bunga...">{{ old('permintaan_khusus') }}</textarea>

                        @error('permintaan_khusus')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                        <div class="d-flex flex-wrap
                                    justify-content-between gap-2 mt-2">

                            <div class="form-text mt-0">

                                Jelaskan warna, bentuk, tema,
                                atau preferensi lainnya.

                            </div>

                            <small id="jumlah-karakter"
                                   class="text-muted">

                                0/2000 karakter

                            </small>

                        </div>

                    </div>

                </div>

                {{-- Informasi proses konsultasi --}}
                <div class="konsultasi-notice mt-4">

                    <div class="konsultasi-notice-icon">

                        <i class="bi bi-chat-dots"></i>

                    </div>

                    <div>

                        <h6>Proses Konsultasi</h6>

                        <p>

                            Nailist akan memberikan rekomendasi
                            desain, layanan, estimasi harga,
                            dan durasi pengerjaan berdasarkan
                            informasi yang kamu kirimkan.

                        </p>

                    </div>

                </div>

                {{-- Tombol aksi --}}
                <div class="master-form-actions">

                    <a href="{{ route('konsultasi.index') }}"
                       class="btn btn-outline-secondary">

                        <i class="bi bi-arrow-left me-2"></i>
                        Kembali

                    </a>

                    <button type="submit"
                            id="btn-kirim-konsultasi"
                            class="btn btn-primary"
                            @disabled($nailist->isEmpty() || $kategori->isEmpty())>

                        <i class="bi bi-send me-2"></i>
                        Kirim Konsultasi

                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const form = document.getElementById('form-konsultasi');

        const budgetMin = document.getElementById('budget_min');

        const budgetMax = document.getElementById('budget_max');

        const ringkasanBudget = document.getElementById(
            'ringkasan-budget'
        );

        const errorBudget = document.getElementById(
            'error-budget'
        );

        const permintaan = document.getElementById(
            'permintaan_khusus'
        );

        const jumlahKarakter = document.getElementById(
            'jumlah-karakter'
        );

        const tombolKirim = document.getElementById(
            'btn-kirim-konsultasi'
        );

        // Preview dan validasi foto
        function aturPreviewFoto(jenis) {

            const input = document.getElementById(
                'foto_' + jenis
            );

            const gambar = document.getElementById(
                'gambar-' + jenis
            );

            const placeholder = document.getElementById(
                'placeholder-' + jenis
            );

            const tombolHapus = document.getElementById(
                'hapus-' + jenis
            );

            const error = document.getElementById(
                'error-' + jenis
            );

            let previewUrl = null;

            function resetPreview() {

                if (previewUrl) {

                    URL.revokeObjectURL(previewUrl);

                    previewUrl = null;

                }

                gambar.removeAttribute('src');

                gambar.hidden = true;

                placeholder.hidden = false;

                tombolHapus.hidden = true;

            }

            input.addEventListener('change', function () {

                resetPreview();

                error.textContent = '';

                input.setCustomValidity('');

                const file = input.files[0];

                if (!file) {
                    return;
                }

                tombolHapus.hidden = false;

                const formatValid = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                if (!formatValid.includes(file.type)) {

                    const pesan =
                        'Format foto harus JPG, JPEG, PNG, atau WEBP.';

                    error.textContent = pesan;

                    input.setCustomValidity(pesan);

                    return;

                }

                if (file.size > 5 * 1024 * 1024) {

                    const pesan =
                        'Ukuran foto maksimal 5 MB.';

                    error.textContent = pesan;

                    input.setCustomValidity(pesan);

                    return;

                }

                previewUrl = URL.createObjectURL(file);

                gambar.src = previewUrl;

                gambar.hidden = false;

                placeholder.hidden = true;

            });

            tombolHapus.addEventListener('click', function () {

                input.value = '';

                input.setCustomValidity('');

                error.textContent = '';

                resetPreview();

            });

        }

        // Format nominal rupiah
        function formatRupiah(nominal) {

            return 'Rp' + Number(nominal)
                .toLocaleString('id-ID');

        }

        // Validasi dan ringkasan budget
        function hitungBudget() {

            budgetMax.setCustomValidity('');

            errorBudget.textContent = '';

            if (
                budgetMin.value === '' ||
                budgetMax.value === ''
            ) {

                ringkasanBudget.textContent = 'Belum diisi';

                return;

            }

            const minimum = Number(budgetMin.value);

            const maksimum = Number(budgetMax.value);

            if (
                !budgetMin.validity.valid ||
                !budgetMax.validity.valid
            ) {

                ringkasanBudget.textContent =
                    'Budget belum sesuai';

                return;

            }

            if (maksimum < minimum) {

                const pesan =
                    'Budget maksimum tidak boleh kurang dari budget minimum.';

                budgetMax.setCustomValidity(pesan);

                errorBudget.textContent = pesan;

                ringkasanBudget.textContent =
                    'Budget belum sesuai';

                return;

            }

            ringkasanBudget.textContent =
                formatRupiah(minimum) +
                ' - ' +
                formatRupiah(maksimum);

        }

        // Menghitung karakter permintaan khusus
        function hitungKarakter() {

            const panjang = permintaan.value.length;

            jumlahKarakter.textContent =
                panjang + '/2000 karakter';

            jumlahKarakter.classList.toggle(
                'text-danger',
                panjang >= 2000
            );

        }

        aturPreviewFoto('kondisi');

        aturPreviewFoto('referensi');

        budgetMin.addEventListener('input', hitungBudget);

        budgetMax.addEventListener('input', hitungBudget);

        permintaan.addEventListener('input', hitungKarakter);

        // Konfirmasi sebelum mengirim pengajuan
        form.addEventListener('submit', function (event) {

            hitungBudget();

            if (!form.checkValidity()) {

                event.preventDefault();

                form.reportValidity();

                return;

            }

            if (!confirm(
                'Apakah kamu yakin ingin mengirim pengajuan konsultasi ini?'
            )) {

                event.preventDefault();

                return;

            }

            tombolKirim.disabled = true;

            tombolKirim.textContent =
                'Mengirim Konsultasi...';

        });

        hitungBudget();

        hitungKarakter();

    });
</script>

@endpush

@endsection
