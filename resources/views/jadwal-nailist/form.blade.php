@php
    $isEdit = isset($jadwal);

    $adaRiwayat = $isEdit &&
        $jadwal->reservasi()->exists();
@endphp

{{-- Nailist --}}
<div class="mb-3">

    <label class="form-label">
        Nailist <span class="text-danger">*</span>
    </label>

    @if($isEdit)

        <input type="text"
               class="form-control"
               value="{{ $jadwal->nailist->nama_nailist }}"
               readonly>

    @else

        <select name="nailist_id"
                class="form-select @error('nailist_id') is-invalid @enderror"
                required>

            <option value="">Pilih Nailist</option>

            @foreach($nailist as $n)

                <option value="{{ $n->id }}"
                    @selected(old('nailist_id') == $n->id)>

                    {{ $n->nama_nailist }}

                </option>

            @endforeach

        </select>

    @endif

    @error('nailist_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

{{-- Informasi riwayat reservasi --}}
@if($adaRiwayat)

    <div class="alert alert-warning">
        Jadwal ini memiliki riwayat reservasi.
        Anda hanya dapat mengubah status ketersediaan.
    </div>

@endif

<div class="row">

    {{-- Waktu mulai --}}
    <div class="col-md-6 mb-3">

        <label for="mulai" class="form-label">
            Waktu Mulai <span class="text-danger">*</span>
        </label>

        <input type="datetime-local"
               name="mulai"
               id="mulai"
               class="form-control @error('mulai') is-invalid @enderror"
               value="{{ old('mulai', isset($jadwal)
                   ? $jadwal->mulai->format('Y-m-d\TH:i')
                   : '') }}"
               @if($adaRiwayat) readonly @endif
               required>

        @error('mulai')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

    {{-- Waktu selesai --}}
    <div class="col-md-6 mb-3">

        <label for="selesai" class="form-label">
            Waktu Selesai <span class="text-danger">*</span>
        </label>

        <input type="datetime-local"
               name="selesai"
               id="selesai"
               class="form-control @error('selesai') is-invalid @enderror"
               value="{{ old('selesai', isset($jadwal)
                   ? $jadwal->selesai->format('Y-m-d\TH:i')
                   : '') }}"
               @if($adaRiwayat) readonly @endif
               required>

        @error('selesai')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

</div>

{{-- Status ketersediaan --}}
<div class="mb-3">

    <label for="status" class="form-label">
        Status Ketersediaan <span class="text-danger">*</span>
    </label>

    <select name="status"
            id="status"
            class="form-select @error('status') is-invalid @enderror"
            required>

        <option value="tersedia"
            @selected(old('status', $jadwal->status ?? 'tersedia') === 'tersedia')>

            Tersedia

        </option>

        <option value="tidak_tersedia"
            @selected(old('status', $jadwal->status ?? '') === 'tidak_tersedia')>

            Tidak Tersedia

        </option>

    </select>

    <small class="text-muted">
        Jadwal yang tidak tersedia tidak dapat dipilih oleh customer.
    </small>

    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

{{-- Tombol aksi --}}
<div class="d-flex gap-2 mt-4">

    <button type="submit" class="btn btn-primary">
        Simpan
    </button>

    <a href="{{ route('jadwal-nailist.index') }}"
       class="btn btn-secondary">
        Kembali
    </a>

</div>
