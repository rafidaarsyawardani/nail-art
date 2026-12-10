{{-- Informasi nailist --}}
<div class="row g-3">

    {{-- Nama nailist --}}
    <div class="col-md-6">

        <label for="nama_nailist" class="form-label">
            Nama Nailist <span class="text-danger">*</span>
        </label>

        <input type="text"
               id="nama_nailist"
               name="nama_nailist"
               value="{{ old('nama_nailist', $nailist->nama_nailist) }}"
               class="form-control @error('nama_nailist') is-invalid @enderror"
               minlength="3"
               maxlength="100"
               placeholder="Masukkan nama nailist"
               required>

        @error('nama_nailist')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

    </div>

    {{-- Spesialisasi --}}
    <div class="col-md-6">

        <label for="spesialisasi" class="form-label">
            Spesialisasi
        </label>

        <select id="spesialisasi"
                name="spesialisasi"
                class="form-select @error('spesialisasi') is-invalid @enderror">

            <option value="">Pilih Spesialisasi</option>

            @foreach($daftarSpesialisasi as $spesialisasi)

                <option value="{{ $spesialisasi }}"
                    @selected(old('spesialisasi', $nailist->spesialisasi) == $spesialisasi)>

                    {{ $spesialisasi }}

                </option>

            @endforeach

        </select>

        @error('spesialisasi')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

        <div class="form-text">
            Pilih spesialisasi utama nailist.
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
                  maxlength="1000"
                  rows="4"
                  placeholder="Tuliskan deskripsi dan keahlian nailist...">{{ old('deskripsi', $nailist->deskripsi) }}</textarea>

        @error('deskripsi')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

    </div>

    {{-- Status nailist --}}
    <div class="col-12">

        <label for="status_aktif" class="form-label">
            Status Nailist <span class="text-danger">*</span>
        </label>

        <select id="status_aktif"
                name="status_aktif"
                class="form-select @error('status_aktif') is-invalid @enderror"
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

        @error('status_aktif')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

        <div class="form-text">
            Nailist nonaktif tidak dapat login dan tidak tersedia
            pada pilihan reservasi customer.
        </div>

    </div>

</div>

<hr class="my-4">

{{-- Informasi akun login --}}
<div class="mb-4">

    <h5 class="fw-semibold mb-1">
        Akun Login Nailist
    </h5>

    <p class="text-muted small mb-0">
        Kelola email dan password untuk akses akun nailist.
    </p>

</div>

@if($nailist->exists && !$nailist->user_id)

    <div class="alert alert-warning">

        <i class="bi bi-exclamation-triangle me-2"></i>

        Nailist ini belum memiliki akun login.
        Silakan lengkapi email dan password untuk membuat akun.

    </div>

@endif

<div class="row g-3">

    {{-- Email --}}
    <div class="col-12">

        <label for="email" class="form-label">
            Email <span class="text-danger">*</span>
        </label>

        <input type="email"
               name="email"
               id="email"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $nailist->user?->email) }}"
               maxlength="255"
               placeholder="Masukkan email nailist"
               autocomplete="off"
               required>

        @error('email')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

        <div class="form-text">
            Email digunakan untuk login sebagai nailist.
        </div>

    </div>

    {{-- Password --}}
    <div class="col-md-6">

        <label for="password" class="form-label">

            {{ $nailist->user_id ? 'Password Baru' : 'Password' }}

            @if(!$nailist->user_id)

                <span class="text-danger">*</span>

            @endif

        </label>

        <div class="input-group has-validation">

            <input type="password"
                   name="password"
                   id="password"
                   class="form-control @error('password') is-invalid @enderror"
                   minlength="8"
                   placeholder="Masukkan password"
                   autocomplete="new-password"
                   @if(!$nailist->user_id) required @endif>

            <button type="button"
                    class="btn btn-outline-secondary"
                    onclick="toggleNailistPassword('password', this)"
                    aria-label="Tampilkan password">

                <i class="bi bi-eye"></i>

            </button>

            @error('password')

                <div class="invalid-feedback">
                    {{ $message }}
                </div>

            @enderror

        </div>

        @if($nailist->user_id)

            <div class="form-text">
                Kosongkan jika tidak ingin mengubah password lama.
            </div>

        @else

            <div class="form-text">
                Password minimal 8 karakter.
            </div>

        @endif

    </div>

    {{-- Konfirmasi password --}}
    <div class="col-md-6">

        <label for="password_confirmation" class="form-label">

            Konfirmasi Password

            @if(!$nailist->user_id)

                <span class="text-danger">*</span>

            @endif

        </label>

        <div class="input-group has-validation">

            <input type="password"
                   name="password_confirmation"
                   id="password_confirmation"
                   class="form-control @error('password_confirmation') is-invalid @enderror"
                   minlength="8"
                   placeholder="Masukkan kembali password"
                   autocomplete="new-password"
                   @if(!$nailist->user_id) required @endif>

            <button type="button"
                    class="btn btn-outline-secondary"
                    onclick="toggleNailistPassword('password_confirmation', this)"
                    aria-label="Tampilkan konfirmasi password">

                <i class="bi bi-eye"></i>

            </button>

            @error('password_confirmation')

                <div class="invalid-feedback">
                    {{ $message }}
                </div>

            @enderror

        </div>

    </div>

</div>

{{-- Informasi role --}}
<div class="alert alert-info d-flex align-items-center gap-2 mt-4 mb-0">

    <i class="bi bi-info-circle"></i>

    <span>
        Akun pengguna akan mendapatkan role Nailist secara otomatis.
    </span>

</div>

{{-- Tombol aksi --}}
<div class="master-form-actions">

    <a href="{{ route('nailist.index') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-2"></i>
        Kembali

    </a>

    <button type="submit" class="btn btn-primary">

        <i class="bi bi-check-lg me-2"></i>

        {{ $nailist->exists ? 'Simpan Perubahan' : 'Simpan' }}

    </button>

</div>

@push('scripts')

<script>
    function toggleNailistPassword(id, button) {

        const input = document.getElementById(id);
        const icon = button.querySelector('i');

        const isPassword = input.type === 'password';

        input.type = isPassword ? 'text' : 'password';

        icon.classList.toggle('bi-eye', !isPassword);
        icon.classList.toggle('bi-eye-slash', isPassword);

        button.setAttribute(
            'aria-label',
            isPassword ? 'Sembunyikan password' : 'Tampilkan password'
        );

    }
</script>

@endpush
