@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label class="form-label">Kategori Layanan</label>

    <select name="kategori_id"
            class="form-select" required>

        <option value="">-- Pilih Kategori --</option>

        @foreach($kategori as $k)
            <option value="{{ $k->id }}"
                @selected(old('kategori_id', $layanan->kategori_id) == $k->id)>
                {{ $k->nama_kategori }}
            </option>
        @endforeach

    </select>
</div>

<div class="mb-3">
    <label class="form-label">Nama Layanan</label>

    <input type="text"
           name="nama_layanan"
           value="{{ old('nama_layanan', $layanan->nama_layanan) }}"
           class="form-control"
           maxlength="100" required>
</div>

<div class="mb-3">
    <label class="form-label">Model Nail Art</label>

    <select name="model" class="form-select">
        <option value="">-- Tidak ada model --</option>

        @foreach(['polos', 'motif', 'custom'] as $model)
            <option value="{{ $model }}"
                @selected(old('model', $layanan->model) == $model)>
                {{ ucfirst($model) }}
            </option>
        @endforeach
    </select>

    <small class="text-muted">
        Wajib untuk kategori Press On dan Kuku Asli.
    </small>
</div>

<div class="mb-3">
    <label class="form-label">Harga (Rp)</label>

    <input type="number"
           name="harga"
           value="{{ old('harga', $layanan->harga) }}"
           class="form-control"
           min="0" max="10000000" required>
</div>

<div class="mb-3">
    <label class="form-label">Durasi (Menit)</label>

    <input type="number"
           name="durasi"
           value="{{ old('durasi', $layanan->durasi) }}"
           class="form-control"
           min="1" max="480" required>
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>

    <textarea name="deskripsi"
              class="form-control"
              maxlength="1000"
              rows="4">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label">Gambar Layanan</label>

    @if($layanan->gambar)
        <div class="mb-2">
            <img src="{{ asset('storage/' . $layanan->gambar) }}"
                 alt="Gambar layanan"
                 class="img-thumbnail"
                 style="width: 180px;">
        </div>
    @endif

    <input type="file"
           name="gambar"
           class="form-control"
           accept=".jpg,.jpeg,.png,.webp">

    <small class="text-muted">
        JPG, JPEG, PNG, atau WebP. Maksimal 2 MB.
        Kosongkan jika tidak ingin mengganti gambar.
    </small>
</div>

<div class="mb-3">
    <label class="form-label">Status Layanan</label>

    <select name="status_aktif" class="form-select">
        <option value="1"
            @selected(old('status_aktif', $layanan->status_aktif ?? 1) == 1)>
            Aktif
        </option>

        <option value="0"
            @selected(old('status_aktif', $layanan->status_aktif ?? 1) == 0)>
            Nonaktif
        </option>
    </select>
</div>

<button type="submit" class="btn btn-primary">
    Simpan
</button>

<a href="{{ route('layanan.index') }}"
   class="btn btn-secondary">
    Kembali
</a>
