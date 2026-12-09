@extends('layouts.app')

@section('title', 'Reservasi Nail Art')

@section('content')
<div class="container">

    <div class="text-center mb-4">

        <h2>Reservasi Nail Art</h2>

        <p class="text-muted">
            Pilih layanan dan jadwal sesuai keinginanmu.
        </p>

    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Validasi --}}
    @if($errors->any())
        <div class="alert alert-danger">

            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    {{-- Informasi reservasi dari konsultasi --}}
    @if($konsultasi)

        <div class="card shadow-sm mb-4">

            <div class="card-header fw-bold">
                <i class="bi bi-chat-dots"></i>
                Reservasi dari Konsultasi #{{ $konsultasi->id }}
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6">

                        <p>
                            <strong>Nailist:</strong>
                            {{ $konsultasi->nailist?->nama_nailist ?? '-' }}
                        </p>

                        <p>
                            <strong>Rekomendasi Layanan:</strong>
                            {{ $konsultasi->layanan?->nama_layanan ?? '-' }}
                        </p>

                    </div>

                    <div class="col-md-6">

                        <p>
                            <strong>Estimasi Harga:</strong>

                            @if($konsultasi->estimasi_harga !== null)

                                Rp{{ number_format(
                                    $konsultasi->estimasi_harga,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            @else
                                -
                            @endif
                        </p>

                        <p>
                            <strong>Estimasi Durasi:</strong>

                            @if($konsultasi->estimasi_durasi !== null)
                                {{ $konsultasi->estimasi_durasi }} menit
                            @else
                                -
                            @endif
                        </p>

                    </div>

                </div>

                <p>
                    <strong>Rekomendasi Desain:</strong>
                </p>

                <p style="white-space: pre-wrap;">{{ $konsultasi->rekomendasi_desain ?? '-' }}</p>

                <div class="alert alert-info mb-0">

                    Nailist otomatis dipilih berdasarkan konsultasi.

                    Paket rekomendasi juga otomatis dipilih jika masih
                    aktif dan termasuk paket utama.

                    Harga dan durasi akhir dihitung berdasarkan
                    layanan yang kamu pilih.

                </div>

            </div>

        </div>

    @endif

    <form action="{{ route('reservasi.store') }}"
          method="POST">

        @csrf

        {{-- Menyimpan hubungan dengan konsultasi --}}
        @if($konsultasi)

            <input type="hidden"
                   name="konsultasi_id"
                   value="{{ $konsultasi->id }}">

        @endif

        {{-- 1. Paket utama --}}
        <div class="card mb-4 shadow-sm">

            <div class="card-header fw-bold">
                1. Pilih Paket Utama
            </div>

            <div class="card-body">

                <div class="row g-3">

                    @forelse($paket as $p)

                        <div class="col-md-4">

                            <label class="card h-100"
                                   style="cursor: pointer;">

                                @if($p->gambar)

                                    <img src="{{ asset('storage/' . $p->gambar) }}"
                                         class="card-img-top"
                                         alt="{{ $p->nama_layanan }}"
                                         style="height: 180px; object-fit: cover;">

                                @endif

                                <div class="card-body">

                                    <input type="radio"
                                           name="layanan_id"
                                           value="{{ $p->id }}"
                                           class="form-check-input pilihan-layanan"
                                           data-harga="{{ $p->harga }}"
                                           data-durasi="{{ $p->durasi }}"
                                           @checked(old('layanan_id', $pilihan) == $p->id)
                                           required>

                                    <strong>
                                        {{ $p->nama_layanan }}
                                    </strong>

                                    @if($konsultasi &&
                                        $konsultasi->layanan_id == $p->id)

                                        <div class="mt-2 mb-2">

                                            <span class="badge bg-success">
                                                Rekomendasi Nailist
                                            </span>

                                        </div>

                                    @endif

                                    <p class="text-muted mb-1">
                                        {{ $p->kategori->nama_kategori }}
                                    </p>

                                    <p class="text-primary fw-bold mb-1">
                                        Rp{{ number_format($p->harga, 0, ',', '.') }}
                                    </p>

                                    <small>
                                        {{ $p->durasi }} menit
                                    </small>

                                </div>

                            </label>

                        </div>

                    @empty

                        <div class="col-12">

                            <div class="alert alert-warning mb-0">
                                Belum ada paket yang tersedia.
                            </div>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

        {{-- 2. Layanan tambahan --}}
        <div class="card mb-4 shadow-sm">

            <div class="card-header fw-bold">
                2. Pilih Layanan Tambahan (Opsional)
            </div>

            <div class="card-body">

                <div class="row g-3">

                    @forelse($tambahan as $t)

                        <div class="col-md-4">

                            <label class="card h-100"
                                   style="cursor: pointer;">

                                @if($t->gambar)

                                    <img src="{{ asset('storage/' . $t->gambar) }}"
                                         class="card-img-top"
                                         alt="{{ $t->nama_layanan }}"
                                         style="height: 150px; object-fit: cover;">

                                @endif

                                <div class="card-body">

                                    <input type="checkbox"
                                           name="tambahan[]"
                                           value="{{ $t->id }}"
                                           class="form-check-input pilihan-layanan"
                                           data-harga="{{ $t->harga }}"
                                           data-durasi="{{ $t->durasi }}"
                                           @checked(in_array($t->id, (array) old('tambahan', [])))>

                                    <strong>
                                        {{ $t->nama_layanan }}
                                    </strong>

                                    @if($konsultasi &&
                                        $konsultasi->layanan_id == $t->id)

                                        <div class="mt-2 mb-2">

                                            <span class="badge bg-success">
                                                Rekomendasi Nailist
                                            </span>

                                        </div>

                                    @endif

                                    <p class="text-primary mb-1">
                                        Rp{{ number_format($t->harga, 0, ',', '.') }}
                                    </p>

                                    <small>
                                        {{ $t->durasi }} menit
                                    </small>

                                </div>

                            </label>

                        </div>

                    @empty

                        <div class="col-12">
                            <p class="text-muted mb-0">
                                Belum ada layanan tambahan.
                            </p>
                        </div>

                    @endforelse

                </div>

            </div>

        </div>

        {{-- 3. Nailist dan jadwal --}}
        <div class="card mb-4 shadow-sm">

            <div class="card-header fw-bold">
                3. Pilih Nailist dan Jadwal
            </div>

            <div class="card-body">

                @if($nailist->isEmpty())

                    <div class="alert alert-warning">
                        Belum ada Nailist aktif yang tersedia.
                    </div>

                @endif

                {{-- Pilihan Nailist --}}
                <div class="mb-3">

                    <label for="nailist_id" class="form-label">
                        Nailist
                        <span class="text-danger">*</span>
                    </label>

                    {{-- Nailist konsultasi tetap dikirim ke server --}}
                    @if($konsultasi)

                        <input type="hidden"
                               name="nailist_id"
                               value="{{ $pilihanNailist }}">

                    @endif

                    <select name="nailist_id"
                            id="nailist_id"
                            class="form-select @error('nailist_id') is-invalid @enderror"
                            @disabled($konsultasi !== null)
                            required>

                        <option value="">
                            -- Pilih Nailist --
                        </option>

                        @foreach($nailist as $n)

                            <option value="{{ $n->id }}"
                                @selected(
                                    ($konsultasi
                                        ? $pilihanNailist
                                        : old('nailist_id')) == $n->id
                                )>

                                {{ $n->nama_nailist }}

                                @if($n->spesialisasi)
                                    - {{ $n->spesialisasi }}
                                @endif

                            </option>

                        @endforeach

                    </select>

                    @error('nailist_id')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                    @enderror

                    @if($konsultasi)

                        <small class="text-muted">

                            <i class="bi bi-lock"></i>

                            Nailist telah ditentukan berdasarkan
                            konsultasi sebelumnya.

                        </small>

                    @else

                        <small class="text-muted">
                            Pilih Nailist yang kamu inginkan.
                        </small>

                    @endif

                </div>

                {{-- Pilihan jadwal --}}
                <div class="mb-3">

                    <label for="jadwal_id" class="form-label">
                        Tanggal dan Jam Reservasi
                        <span class="text-danger">*</span>
                    </label>

                    <select name="jadwal_id"
                            id="jadwal_id"
                            class="form-select @error('jadwal_id') is-invalid @enderror"
                            required>

                        <option value="">
                            -- Pilih Jadwal --
                        </option>

                        @foreach($jadwal as $j)

                            <option value="{{ $j->id }}"
                                    data-nailist="{{ $j->nailist_id }}"
                                    data-durasi="{{ $j->mulai->diffInMinutes($j->selesai) }}"
                                    @selected(old('jadwal_id') == $j->id)>

                                {{ $j->mulai->format('d/m/Y') }}

                                |

                                {{ $j->mulai->format('H:i') }}

                                -

                                {{ $j->selesai->format('H:i') }}

                                WIB

                            </option>

                        @endforeach

                    </select>

                    @error('jadwal_id')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                    @enderror

                    <small class="text-muted">
                        Jadwal menyesuaikan Nailist yang dipilih.
                    </small>

                    <p id="info_jadwal"
                       class="text-danger small mt-2 mb-0">
                    </p>

                </div>

            </div>

        </div>

        {{-- 4. Ringkasan reservasi --}}
        <div class="card mb-4 shadow-sm">

            <div class="card-header fw-bold">
                4. Ringkasan Reservasi
            </div>

            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <span>Total Durasi</span>

                    <strong id="total_durasi">
                        0 menit
                    </strong>

                </div>

                <hr>

                <div class="d-flex justify-content-between">

                    <span>Total Harga</span>

                    <h4 id="total_harga"
                        class="text-primary">
                        Rp0
                    </h4>

                </div>

                <div class="d-flex justify-content-between">

                    <span>DP (50%)</span>

                    <strong id="total_dp"
                            class="text-success">
                        Rp0
                    </strong>

                </div>

                <div class="d-flex justify-content-between mt-2">

                    <span>Sisa Pembayaran</span>

                    <strong id="sisa_pembayaran">
                        Rp0
                    </strong>

                </div>

                <hr>

                <div class="alert alert-info">

                    Setelah membuat reservasi, kamu akan diarahkan
                    ke halaman pembayaran DP sebesar 50%.

                    Reservasi akan dikonfirmasi Admin setelah
                    pembayaran DP diverifikasi.

                </div>

                <button type="submit"
                        class="btn btn-primary w-100"
                        @disabled($paket->isEmpty() || $nailist->isEmpty())
                        onclick="return confirm('Ajukan reservasi ini?')">

                    Buat Reservasi dan Bayar DP

                </button>

                @if($konsultasi)

                    <a href="{{ route('konsultasi.show', $konsultasi->id) }}"
                       class="btn btn-outline-secondary w-100 mt-2">

                        Kembali ke Konsultasi

                    </a>

                @else

                    <a href="{{ route('layanan.index') }}"
                       class="btn btn-outline-secondary w-100 mt-2">

                        Kembali ke Katalog

                    </a>

                @endif

            </div>

        </div>

    </form>

</div>

{{-- JavaScript perhitungan reservasi --}}
<script>
    const pilihanLayanan = document.querySelectorAll(
        '.pilihan-layanan'
    );

    const nailist = document.getElementById('nailist_id');

    const jadwal = document.getElementById('jadwal_id');

    const infoJadwal = document.getElementById('info_jadwal');

    // Format rupiah
    function formatRupiah(nominal) {
        return 'Rp' + nominal.toLocaleString('id-ID');
    }

    // Menghitung harga, durasi, dan DP
    function hitungTotal() {

        let harga = 0;
        let durasi = 0;

        pilihanLayanan.forEach(function (item) {

            if (item.checked) {

                harga += Number(item.dataset.harga);

                durasi += Number(item.dataset.durasi);
            }

        });

        const dp = Math.ceil(harga * 0.5);

        const sisa = harga - dp;

        document.getElementById('total_harga').textContent =
            formatRupiah(harga);

        document.getElementById('total_durasi').textContent =
            durasi + ' menit';

        document.getElementById('total_dp').textContent =
            formatRupiah(dp);

        document.getElementById('sisa_pembayaran').textContent =
            formatRupiah(sisa);

        const slot = jadwal.options[jadwal.selectedIndex];

        jadwal.setCustomValidity('');

        if (
            jadwal.value &&
            slot &&
            durasi > Number(slot.dataset.durasi)
        ) {

            const pesan =
                'Durasi layanan melebihi waktu jadwal.';

            infoJadwal.textContent = pesan;

            jadwal.setCustomValidity(pesan);

        } else {

            infoJadwal.textContent = '';
        }
    }

    // Menampilkan jadwal sesuai Nailist yang dipilih
    function filterJadwal() {

        let jumlah = 0;

        Array.from(jadwal.options).forEach(function (option) {

            if (option.value !== '') {

                const sesuai =
                    option.dataset.nailist === nailist.value;

                option.hidden = !sesuai;

                option.disabled = !sesuai;

                if (sesuai) {
                    jumlah++;
                }
            }

        });

        const pilihan = jadwal.options[jadwal.selectedIndex];

        if (!pilihan || pilihan.disabled) {
            jadwal.value = '';
        }

        jadwal.options[0].textContent =
            nailist.value && jumlah === 0
                ? 'Tidak ada jadwal tersedia'
                : '-- Pilih Jadwal --';

        hitungTotal();
    }

    // Menghitung ulang ketika layanan berubah
    pilihanLayanan.forEach(function (item) {

        item.addEventListener(
            'change',
            hitungTotal
        );

    });

    nailist.addEventListener(
        'change',
        filterJadwal
    );

    jadwal.addEventListener(
        'change',
        hitungTotal
    );

    // Menjalankan filter saat halaman pertama kali dibuka
    filterJadwal();
</script>

@endsection
