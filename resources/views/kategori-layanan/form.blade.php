<div class="row g-3">

    {{-- Kode kategori --}}
    <div class="col-12">

        <label for="kode_kategori" class="form-label">
            Kode Kategori <span class="text-danger">*</span>
        </label>

        <input type="text"
               id="kode_kategori"
               name="kode_kategori"
               class="form-control @error('kode_kategori') is-invalid @enderror"
               value="{{ old('kode_kategori', $kategori->kode_kategori ?? '') }}"
               placeholder="Contoh: nail_extension"
               maxlength="30"
               autocomplete="off"
               required>

        @error('kode_kategori')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

        <div class="form-text">
            Gunakan huruf kecil, angka, dan underscore (_).
            Maksimal 30 karakter.
        </div>

    </div>

    {{-- Nama kategori --}}
    <div class="col-12">

        <label for="nama_kategori" class="form-label">
            Nama Kategori <span class="text-danger">*</span>
        </label>

        <input type="text"
               id="nama_kategori"
               name="nama_kategori"
               class="form-control @error('nama_kategori') is-invalid @enderror"
               value="{{ old('nama_kategori', $kategori->nama_kategori ?? '') }}"
               placeholder="Contoh: Nail Extension"
               maxlength="100"
               autocomplete="off"
               required>

        @error('nama_kategori')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

        <div class="form-text">
            Masukkan nama kategori yang mudah dipahami customer.
        </div>

    </div>

</div>
