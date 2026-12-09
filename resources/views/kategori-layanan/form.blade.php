{{-- Kode Kategori --}}
<div class="mb-3">

    <label for="kode_kategori" class="form-label">
        Kode Kategori
        <span class="text-danger">*</span>
    </label>

    <input type="text"
           id="kode_kategori"
           name="kode_kategori"
           class="form-control @error('kode_kategori') is-invalid @enderror"
           value="{{ old('kode_kategori', $kategori->kode_kategori ?? '') }}"
           placeholder="Contoh: nail_extension"
           maxlength="30"
           required>

    @error('kode_kategori')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

    <small class="text-muted">
        Gunakan huruf kecil, angka, dan underscore (_).
    </small>

</div>

{{-- Nama Kategori --}}
<div class="mb-3">

    <label for="nama_kategori" class="form-label">
        Nama Kategori
        <span class="text-danger">*</span>
    </label>

    <input type="text"
           id="nama_kategori"
           name="nama_kategori"
           class="form-control @error('nama_kategori') is-invalid @enderror"
           value="{{ old('nama_kategori', $kategori->nama_kategori ?? '') }}"
           placeholder="Contoh: Nail Extension"
           maxlength="100"
           required>

    @error('nama_kategori')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>
