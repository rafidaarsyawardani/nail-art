@php
    $isEdit = isset($jadwal);

    $adaRiwayat = $isEdit && $jadwal->reservasi_count > 0;
@endphp

{{-- Validasi jadwal --}}
@error('jadwal')

    <div class="alert alert-danger">

        <i class="bi bi-exclamation-circle me-2"></i>

        {{ $message }}

    </div>

@enderror

<div class="row g-3">

    {{-- Nailist --}}
    <div class="col-12">

        <label for="nailist_id" class="form-label">

            Nailist
            <span class="text-danger">*</span>

        </label>

        @if($isEdit)

            <input type="text"
                   id="nailist_id"
                   class="form-control"
                   value="{{ $jadwal->nailist->nama_nailist }}"
                   readonly>

            <div class="form-text">

                <i class="bi bi-lock me-1"></i>

                Nailist pada jadwal yang sudah dibuat tidak dapat diganti.

            </div>

        @else

            <select name="nailist_id"
                    id="nailist_id"
                    class="form-select @error('nailist_id') is-invalid @enderror"
                    required>

                <option value="">
                    Pilih Nailist
                </option>

                @foreach($nailist as $n)

                    <option value="{{ $n->id }}"
                        @selected(old('nailist_id') == $n->id)>

                        {{ $n->nama_nailist }}

                    </option>

                @endforeach

            </select>

            @error('nailist_id')

                <div class="invalid-feedback">
                    {{ $message }}
                </div>

            @enderror

            <div class="form-text">
                Pilih nailist yang akan diberikan jadwal.
            </div>

            @if($nailist->isEmpty())

                <div class="alert alert-warning mt-3 mb-0">

                    <i class="bi bi-exclamation-triangle me-1"></i>

                    Belum ada nailist aktif yang tersedia.

                </div>

            @endif

        @endif

    </div>

    {{-- Informasi riwayat reservasi --}}
    @if($adaRiwayat)

        <div class="col-12">

            <div class="alert alert-warning mb-0">

                <i class="bi bi-lock me-2"></i>

                Jadwal ini memiliki riwayat reservasi.
                Anda hanya dapat mengubah status ketersediaan.

            </div>

        </div>

    @endif

    {{-- Waktu mulai --}}
    <div class="col-md-6">

        <label for="mulai" class="form-label">

            Waktu Mulai
            <span class="text-danger">*</span>

        </label>

        <input type="datetime-local"
               name="mulai"
               id="mulai"
               class="form-control @error('mulai') is-invalid @enderror"
               value="{{ $adaRiwayat
                   ? $jadwal->mulai->format('Y-m-d\TH:i:s')
                   : old('mulai', $isEdit
                       ? $jadwal->mulai->format('Y-m-d\TH:i')
                       : '') }}"
               @if($adaRiwayat)
                   step="1"
                   readonly
               @endif
               required>

        @error('mulai')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

        <div class="form-text">
            Waktu mulai harus setelah waktu saat ini.
        </div>

    </div>

    {{-- Waktu selesai --}}
    <div class="col-md-6">

        <label for="selesai" class="form-label">

            Waktu Selesai
            <span class="text-danger">*</span>

        </label>

        <input type="datetime-local"
               name="selesai"
               id="selesai"
               class="form-control @error('selesai') is-invalid @enderror"
               value="{{ $adaRiwayat
                   ? $jadwal->selesai->format('Y-m-d\TH:i:s')
                   : old('selesai', $isEdit
                       ? $jadwal->selesai->format('Y-m-d\TH:i')
                       : '') }}"
               @if($adaRiwayat)
                   step="1"
                   readonly
               @endif
               required>

        @error('selesai')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

        <div class="form-text">
            Waktu selesai harus setelah waktu mulai.
        </div>

    </div>

    {{-- Total durasi jadwal --}}
    <div class="col-12">

        <div class="jadwal-duration-box">

            <div class="jadwal-duration-info">

                <div class="jadwal-duration-icon">

                    <i class="bi bi-clock"></i>

                </div>

                <div>

                    <div class="jadwal-duration-label">
                        Total Durasi Jadwal
                    </div>

                    <small class="text-muted">
                        Dihitung berdasarkan waktu mulai dan selesai.
                    </small>

                </div>

            </div>

            <strong id="total_durasi_jadwal"
                    class="jadwal-duration-value"
                    aria-live="polite">

                0 menit

            </strong>

        </div>

        <div id="info_durasi_jadwal"
             class="text-danger small mt-2"
             aria-live="polite">
        </div>

    </div>

    {{-- Status ketersediaan --}}
    <div class="col-12">

        <label for="status" class="form-label">

            Status Ketersediaan
            <span class="text-danger">*</span>

        </label>

        <select name="status"
                id="status"
                class="form-select @error('status') is-invalid @enderror"
                required>

            <option value="tersedia"
                @selected(
                    old('status', $jadwal->status ?? 'tersedia') === 'tersedia'
                )>

                Tersedia

            </option>

            <option value="tidak_tersedia"
                @selected(
                    old('status', $jadwal->status ?? '') === 'tidak_tersedia'
                )>

                Tidak Tersedia

            </option>

        </select>

        @error('status')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

        <div class="form-text">

            Jadwal yang tidak tersedia tidak dapat dipilih
            oleh customer saat melakukan reservasi.

        </div>

    </div>

</div>

{{-- Tombol aksi --}}
<div class="master-form-actions">

    <a href="{{ route('jadwal-nailist.index') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-2"></i>
        Kembali

    </a>

    <button type="submit"
            class="btn btn-primary"
            @disabled(!$isEdit && $nailist->isEmpty())>

        <i class="bi bi-save me-2"></i>

        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jadwal' }}

    </button>

</div>

@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const mulai = document.getElementById('mulai');

        const selesai = document.getElementById('selesai');

        const totalDurasi = document.getElementById(
            'total_durasi_jadwal'
        );

        const infoDurasi = document.getElementById(
            'info_durasi_jadwal'
        );

        // Menghitung durasi jadwal
        function hitungDurasi() {

            selesai.setCustomValidity('');

            infoDurasi.textContent = '';

            if (!mulai.value || !selesai.value) {

                totalDurasi.textContent = '0 menit';

                return;

            }

            const waktuMulai = new Date(mulai.value);

            const waktuSelesai = new Date(selesai.value);

            if (waktuSelesai <= waktuMulai) {

                const pesan =
                    'Waktu selesai harus setelah waktu mulai.';

                totalDurasi.textContent = '0 menit';

                infoDurasi.textContent = pesan;

                selesai.setCustomValidity(pesan);

                return;

            }

            const durasi = Math.floor(
                (waktuSelesai - waktuMulai) / 60000
            );

            totalDurasi.textContent = durasi + ' menit';

        }

        mulai.addEventListener('input', hitungDurasi);

        selesai.addEventListener('input', hitungDurasi);

        // Menghitung durasi ketika halaman dibuka
        hitungDurasi();

    });
</script>

@endpush
