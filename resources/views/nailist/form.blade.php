
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Nama nailist --}}
<div class="mb-3">
    <label for="nama_nailist" class="form-label">
        Nama Nailist
    </label>

    <input type="text"
           id="nama_nailist"
           name="nama_nailist"
           value="{{ old('nama_nailist', $nailist->nama_nailist) }}"
           class="form-control"
           minlength="3"
           maxlength="100"
           placeholder="Masukkan nama nailist"
           required>
</div>

{{-- Spesialisasi --}}
<div class="mb-3">
    <label for="spesialisasi" class="form-label">
        Spesialisasi
    </label>

    <input type="text"
           id="spesialisasi"
           name="spesialisasi"
           value="{{ old('spesialisasi', $nailist->spesialisasi) }}"
           class="form-control"
           maxlength="100"
           placeholder="Contoh: Custom Nail Art">
</div>

{{-- Deskripsi --}}
<div class="mb-3">
    <label for="deskripsi" class="form-label">
        Deskripsi
    </label>

    <textarea id="deskripsi"
              name="deskripsi"
              class="form-control"
              maxlength="1000"
              rows="4"
              placeholder="Masukkan deskripsi nailist">{{ old('deskripsi', $nailist->deskripsi) }}</textarea>
</div>

{{-- Status aktif --}}
<div class="mb-3">
    <label for="status_aktif" class="form-label">
        Status Nailist
    </label>

    <select id="status_aktif"
            name="status_aktif"
            class="form-select"
            required>

        <option value="1"
            @selected(old('status_aktif', $nailist->status_aktif ?? 1) == 1)>
            Aktif
        </option>

        <option value="0"
            @selected(old('status_aktif', $nailist->status_aktif ?? 1) == 0)>
            Nonaktif
        </option>

    </select>
</div>

<button type="submit" class="btn btn-primary">
    Simpan
</button>

<a href="{{ route('nailist.index') }}"
   class="btn btn-secondary">
    Kembali
</a>