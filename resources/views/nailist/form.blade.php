@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<h5 class="fw-semibold mb-3">
    Informasi Nailist
</h5>

{{-- Nama Nailist --}}
<div class="mb-3">
    <label for="nama_nailist" class="form-label">
        Nama Nailist
        <span class="text-danger">*</span>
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
<div class="mb-3">
    <label for="spesialisasi" class="form-label">
        Spesialisasi
    </label>

    <input type="text"
           id="spesialisasi"
           name="spesialisasi"
           value="{{ old('spesialisasi', $nailist->spesialisasi) }}"
           class="form-control @error('spesialisasi') is-invalid @enderror"
           maxlength="100"
           placeholder="Contoh: Custom Nail Art">

    @error('spesialisasi')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

{{-- Deskripsi --}}
<div class="mb-3">
    <label for="deskripsi" class="form-label">
        Deskripsi
    </label>

    <textarea id="deskripsi"
              name="deskripsi"
              class="form-control @error('deskripsi') is-invalid @enderror"
              maxlength="1000"
              rows="4"
              placeholder="Masukkan deskripsi nailist">{{ old('deskripsi', $nailist->deskripsi) }}</textarea>

    @error('deskripsi')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

{{-- Status aktif --}}
<div class="mb-3">
    <label for="status_aktif" class="form-label">
        Status Nailist
        <span class="text-danger">*</span>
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

    <small class="text-muted">
        Nailist nonaktif tidak dapat login dan tidak tersedia
        pada pilihan reservasi Customer.
    </small>
</div>

<hr class="my-4">

{{-- Informasi akun login --}}
<h5 class="fw-semibold mb-3">
    Akun Login Nailist
</h5>

@if($nailist->exists && !$nailist->user_id)
    <div class="alert alert-warning">
        Nailist ini belum memiliki akun login.
        Silakan lengkapi email dan password untuk membuat akun.
    </div>
@endif

{{-- Email --}}
<div class="mb-3">

    <label for="email" class="form-label">
        Email
        <span class="text-danger">*</span>
    </label>

    <input type="email"
           name="email"
           id="email"
           class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $nailist->user?->email) }}"
           maxlength="255"
           placeholder="Masukkan email Nailist"
           autocomplete="off"
           required>

    @error('email')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

    <small class="text-muted">
        Email digunakan untuk login sebagai Nailist.
    </small>

</div>

{{-- Password --}}
<div class="mb-3">

    <label for="password" class="form-label">
        {{ $nailist->user_id ? 'Password Baru' : 'Password' }}

        @if(!$nailist->user_id)
            <span class="text-danger">*</span>
        @endif
    </label>

    <input type="password"
           name="password"
           id="password"
           class="form-control @error('password') is-invalid @enderror"
           minlength="8"
           placeholder="Masukkan password"
           autocomplete="new-password"
           @if(!$nailist->user_id) required @endif>

    @error('password')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

    @if($nailist->user_id)
        <small class="text-muted">
            Kosongkan jika tidak ingin mengubah password lama.
        </small>
    @else
        <small class="text-muted">
            Password minimal 8 karakter.
        </small>
    @endif

</div>

{{-- Konfirmasi password --}}
<div class="mb-3">

    <label for="password_confirmation" class="form-label">
        Konfirmasi Password

        @if(!$nailist->user_id)
            <span class="text-danger">*</span>
        @endif
    </label>

    <input type="password"
           name="password_confirmation"
           id="password_confirmation"
           class="form-control"
           minlength="8"
           placeholder="Masukkan kembali password"
           autocomplete="new-password"
           @if(!$nailist->user_id) required @endif>

</div>

{{-- Informasi role --}}
<div class="alert alert-info">
    Akun pengguna akan mendapatkan role Nailist secara otomatis.
</div>

{{-- Tombol aksi --}}
<div class="d-flex gap-2 mt-4">

    <button type="submit" class="btn btn-primary">
        Simpan
    </button>

    <a href="{{ route('nailist.index') }}"
       class="btn btn-secondary">
        Kembali
    </a>

</div>
