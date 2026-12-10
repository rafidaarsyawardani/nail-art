{{-- Informasi layanan --}}
<div class="row g-3">

    {{-- Kategori layanan --}}
    <div class="col-md-6">

        <label for="kategori_id" class="form-label">
            Kategori Layanan <span class="text-danger">*</span>
        </label>

        <select id="kategori_id"
                name="kategori_id"
                class="form-select @error('kategori_id') is-invalid @enderror"
                required>

            <option value="">Pilih Kategori</option>

            @foreach($kategori as $k)

                <option value="{{ $k->id }}"
                    data-kode="{{ $k->kode_kategori }}"
                    @selected(old('kategori_id', $layanan->kategori_id) == $k->id)>

                    {{ $k->nama_kategori }}

                </option>

            @endforeach

        </select>

        @error('kategori_id')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    {{-- Nama layanan --}}
    <div class="col-md-6">

        <label for="nama_layanan" class="form-label">
            Nama Layanan <span class="text-danger">*</span>
        </label>

        <input type="text"
               id="nama_layanan"
               name="nama_layanan"
               value="{{ old('nama_layanan', $layanan->nama_layanan) }}"
               class="form-control @error('nama_layanan') is-invalid @enderror"
               placeholder="Masukkan nama layanan"
               minlength="3"
               maxlength="100"
               required>

        @error('nama_layanan')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    {{-- Model nail art --}}
    <div class="col-12" id="model-wrapper">

        <label for="model" class="form-label">
            Model Nail Art <span class="text-danger">*</span>
        </label>

        <select id="model"
                name="model"
                class="form-select @error('model') is-invalid @enderror">

            <option value="">Pilih Model</option>

            @foreach(['polos', 'motif', 'custom'] as $model)

                <option value="{{ $model }}"
                    @selected(old('model', $layanan->model) == $model)>

                    {{ ucfirst($model) }}

                </option>

            @endforeach

        </select>

        <div class="form-text">
            Wajib untuk kategori Press On dan Kuku Asli.
        </div>

        @error('model')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    {{-- Harga --}}
    <div class="col-md-6">

        <label for="harga" class="form-label">
            Harga <span class="text-danger">*</span>
        </label>

        <div class="input-group has-validation">

            <span class="input-group-text">Rp</span>

            <input type="number"
                   id="harga"
                   name="harga"
                   value="{{ old('harga', $layanan->harga) }}"
                   class="form-control @error('harga') is-invalid @enderror"
                   placeholder="Masukkan harga"
                   min="0"
                   max="10000000"
                   required>

            @error('harga')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

    </div>

    {{-- Durasi --}}
    <div class="col-md-6">

        <label for="durasi" class="form-label">
            Durasi <span class="text-danger">*</span>
        </label>

        <div class="input-group has-validation">

            <input type="number"
                   id="durasi"
                   name="durasi"
                   value="{{ old('durasi', $layanan->durasi) }}"
                   class="form-control @error('durasi') is-invalid @enderror"
                   placeholder="Masukkan durasi"
                   min="1"
                   max="480"
                   required>

            <span class="input-group-text">Menit</span>

            @error('durasi')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

    </div>

    {{-- Deskripsi --}}
    <div class="col-12">

        <label for="deskripsi" class="form-label">
            Deskripsi
        </label>

        <textarea id="deskripsi"
                  name="deskripsi"
                  class="form-control @error('deskripsi') is-invalid @enderror"
                  placeholder="Tuliskan deskripsi layanan..."
                  maxlength="1000"
                  rows="4">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>

        @error('deskripsi')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    {{-- Gambar layanan --}}
    <div class="col-12">

        <label for="gambar" class="form-label">
            Gambar Layanan
        </label>

        <div class="layanan-upload-panel">

            <div class="layanan-preview">

                <img id="gambar-preview"
                     src="{{ $layanan->gambar
                         ? asset('storage/' . $layanan->gambar)
                         : '' }}"
                     class="layanan-preview-image {{ !$layanan->gambar ? 'd-none' : '' }}"
                     alt="Preview gambar layanan">

                <div id="gambar-placeholder"
                     class="layanan-preview-placeholder {{ $layanan->gambar ? 'd-none' : '' }}">

                    <i class="bi bi-image"></i>

                    <span>Preview Gambar</span>

                </div>

            </div>

            <div class="layanan-upload-content">

                <input type="file"
                       id="gambar"
                       name="gambar"
                       class="form-control @error('gambar') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp">

                @error('gambar')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <div class="form-text">

                    Format JPG, JPEG, PNG, atau WebP.
                    Maksimal 2 MB.

                </div>

                @if($layanan->gambar)

                    <div class="form-text">
                        Kosongkan jika tidak ingin mengganti gambar.
                    </div>

                @endif

            </div>

        </div>

    </div>

    {{-- Status layanan --}}
    <div class="col-md-6">

        <label for="status_aktif" class="form-label">
            Status Layanan <span class="text-danger">*</span>
        </label>

        <select id="status_aktif"
                name="status_aktif"
                class="form-select @error('status_aktif') is-invalid @enderror"
                required>

            <option value="1"
                @selected(old('status_aktif', $layanan->status_aktif ?? 1) == 1)>

                Aktif

            </option>

            <option value="0"
                @selected(old('status_aktif', $layanan->status_aktif ?? 1) == 0)>

                Nonaktif

            </option>

        </select>

        <div class="form-text">
            Layanan nonaktif tidak ditampilkan kepada customer.
        </div>

        @error('status_aktif')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

</div>

{{-- Tombol aksi --}}
<div class="layanan-form-actions">

    <a href="{{ route('layanan.index') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-2"></i>
        Kembali

    </a>

    <button type="submit" class="btn btn-primary">

        <i class="bi bi-check-lg me-2"></i>
        Simpan

    </button>

</div>

@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Menampilkan model sesuai kategori
        const kategori = document.getElementById('kategori_id');
        const model = document.getElementById('model');
        const modelWrapper = document.getElementById('model-wrapper');

        function aturModel() {
            const kode = kategori.selectedOptions[0]?.dataset.kode;

            const wajibModel = ['press_on', 'kuku_asli'].includes(kode);

            modelWrapper.classList.toggle('d-none', !wajibModel);

            model.required = wajibModel;
            model.disabled = !wajibModel;

            if (!wajibModel) {
                model.value = '';
            }
        }

        kategori.addEventListener('change', aturModel);

        aturModel();

        // Menampilkan preview gambar
        const gambar = document.getElementById('gambar');
        const preview = document.getElementById('gambar-preview');
        const placeholder = document.getElementById('gambar-placeholder');

        const gambarAwal = preview.getAttribute('src');

        gambar.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {
                preview.src = gambarAwal;

                preview.classList.toggle('d-none', !gambarAwal);
                placeholder.classList.toggle('d-none', !!gambarAwal);

                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {

                preview.src = event.target.result;

                preview.classList.remove('d-none');
                placeholder.classList.add('d-none');

            };

            reader.readAsDataURL(file);

        });

    });
</script>

@endpush
