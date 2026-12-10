@extends('layouts.app')

@section('title', 'Reservasi Nail Art')

@section('content')

<div class="container py-4 reservasi-page">

    {{-- Judul halaman --}}
    <div class="reservasi-header">

        <p class="reservasi-section-label">
            BOOK YOUR APPOINTMENT
        </p>

        <h1 class="page-title">
            Reservasi Nail Art
        </h1>

        <p class="page-description">
            Pilih layanan, nailist, dan jadwal sesuai keinginanmu.
        </p>

    </div>

    {{-- Notifikasi --}}
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            <i class="bi bi-check-circle me-2"></i>

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Tutup">
            </button>

        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show">

            <i class="bi bi-exclamation-circle me-2"></i>

            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Tutup">
            </button>

        </div>

    @endif

    {{-- Validasi --}}
    @if($errors->any())

        <div class="alert alert-danger">

            <div class="fw-semibold mb-2">

                <i class="bi bi-exclamation-circle me-1"></i>
                Reservasi belum dapat diproses.

            </div>

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- Informasi konsultasi --}}
    @if($konsultasi)

        <div class="card reservasi-konsultasi-card mb-4">

            <div class="card-header">

                <h5 class="mb-0">

                    <i class="bi bi-chat-dots me-2"></i>

                    Reservasi dari Konsultasi #{{ $konsultasi->id }}

                </h5>

            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-6">

                        <div class="reservasi-info-label">
                            Nailist
                        </div>

                        <div class="reservasi-info-value">
                            {{ $konsultasi->nailist?->nama_nailist ?? '-' }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="reservasi-info-label">
                            Rekomendasi Layanan
                        </div>

                        <div class="reservasi-info-value">
                            {{ $konsultasi->layanan?->nama_layanan ?? '-' }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="reservasi-info-label">
                            Estimasi Harga
                        </div>

                        <div class="reservasi-info-value">

                            @if($konsultasi->estimasi_harga !== null)

                                Rp{{ number_format(
                                    $konsultasi->estimasi_harga,
                                    0, ',', '.'
                                ) }}

                            @else

                                -

                            @endif

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="reservasi-info-label">
                            Estimasi Durasi
                        </div>

                        <div class="reservasi-info-value">

                            @if($konsultasi->estimasi_durasi !== null)

                                {{ $konsultasi->estimasi_durasi }} menit

                            @else

                                -

                            @endif

                        </div>

                    </div>

                    <div class="col-12">

                        <div class="reservasi-info-label">
                            Rekomendasi Desain
                        </div>

                        <p class="reservasi-rekomendasi mb-0">
                            {{ $konsultasi->rekomendasi_desain ?? '-' }}
                        </p>

                    </div>

                </div>

                <div class="alert alert-info mt-4 mb-0">

                    <i class="bi bi-info-circle me-1"></i>

                    Nailist otomatis dipilih berdasarkan konsultasi.
                    Paket rekomendasi juga otomatis dipilih jika masih
                    aktif dan termasuk paket utama.

                    Harga dan durasi akhir mengikuti layanan
                    yang kamu pilih.

                </div>

            </div>

        </div>

    @endif

    {{-- Form reservasi --}}
    <form action="{{ route('reservasi.store') }}"
          method="POST"
          id="form-reservasi">

        @csrf

        @if($konsultasi)

            <input type="hidden"
                   name="konsultasi_id"
                   value="{{ $konsultasi->id }}">

        @endif

        {{-- Paket utama --}}
        <div class="card reservasi-step-card mb-4">

            <div class="card-header">

                <div class="reservasi-step-heading">

                    <span class="reservasi-step-number">
                        1
                    </span>

                    <div>

                        <h5>Pilih Paket Utama</h5>

                        <p>
                            Pilih satu layanan nail art yang kamu inginkan.
                        </p>

                    </div>

                </div>

            </div>

            <div class="card-body">

                <div class="row g-3">

                    @forelse($paket as $p)

                        <div class="col-6 col-md-4">

                            <label class="reservasi-service-card h-100">

                                <div class="reservasi-service-image">

                                    @if($p->gambar)

                                        <img src="{{ asset('storage/' . $p->gambar) }}"
                                             alt="{{ $p->nama_layanan }}"
                                             loading="lazy">

                                    @else

                                        <div class="reservasi-image-placeholder">

                                            <i class="bi bi-image"></i>

                                            <span>Belum ada gambar</span>

                                        </div>

                                    @endif

                                    <div class="reservasi-service-check">

                                        <input type="radio"
                                               name="layanan_id"
                                               value="{{ $p->id }}"
                                               class="form-check-input pilihan-layanan"
                                               data-harga="{{ $p->harga }}"
                                               data-durasi="{{ $p->durasi }}"
                                               @checked(old('layanan_id', $pilihan) == $p->id)
                                               required>

                                    </div>

                                </div>

                                <div class="reservasi-service-body">

                                    <p class="reservasi-service-category">
                                        {{ $p->kategori->nama_kategori }}
                                    </p>

                                    <h6 class="reservasi-service-name">
                                        {{ $p->nama_layanan }}
                                    </h6>

                                    @if($konsultasi &&
                                        $konsultasi->layanan_id == $p->id)

                                        <div class="mb-2">

                                            <span class="badge badge-soft-success">
                                                Rekomendasi Nailist
                                            </span>

                                        </div>

                                    @endif

                                    <p class="reservasi-service-price">

                                        Rp{{ number_format(
                                            $p->harga, 0, ',', '.'
                                        ) }}

                                    </p>

                                    <p class="reservasi-service-duration">

                                        <i class="bi bi-clock me-1"></i>

                                        {{ $p->durasi }} menit

                                    </p>

                                </div>

                            </label>

                        </div>

                    @empty

                        <div class="col-12">

                            <div class="empty-state">

                                <i class="bi bi-inbox empty-state-icon"></i>

                                <h5>Paket Belum Tersedia</h5>

                                <p class="mb-0">
                                    Belum ada paket utama yang dapat dipesan.
                                </p>

                            </div>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

        {{-- Layanan tambahan --}}
        <div class="card reservasi-step-card mb-4">

            <div class="card-header">

                <div class="reservasi-step-heading">

                    <span class="reservasi-step-number">
                        2
                    </span>

                    <div>

                        <h5>

                            Layanan Tambahan

                            <span class="reservasi-optional">
                                Opsional
                            </span>

                        </h5>

                        <p>
                            Lengkapi perawatan kukumu dengan layanan tambahan.
                        </p>

                    </div>

                </div>

            </div>

            <div class="card-body">

                <div class="row g-3">

                    @forelse($tambahan as $t)

                        <div class="col-6 col-md-4">

                            <label class="reservasi-service-card h-100">

                                <div class="reservasi-service-image
                                            reservasi-addon-image">

                                    @if($t->gambar)

                                        <img src="{{ asset('storage/' . $t->gambar) }}"
                                             alt="{{ $t->nama_layanan }}"
                                             loading="lazy">

                                    @else

                                        <div class="reservasi-image-placeholder">

                                            <i class="bi bi-image"></i>

                                            <span>Belum ada gambar</span>

                                        </div>

                                    @endif

                                    <div class="reservasi-service-check">

                                        <input type="checkbox"
                                               name="tambahan[]"
                                               value="{{ $t->id }}"
                                               class="form-check-input pilihan-layanan"
                                               data-harga="{{ $t->harga }}"
                                               data-durasi="{{ $t->durasi }}"
                                               @checked(in_array(
                                                   $t->id,
                                                   (array) old('tambahan', [])
                                               ))>

                                    </div>

                                </div>

                                <div class="reservasi-service-body">

                                    <p class="reservasi-service-category">
                                        {{ $t->kategori->nama_kategori }}
                                    </p>

                                    <h6 class="reservasi-service-name">
                                        {{ $t->nama_layanan }}
                                    </h6>

                                    @if($konsultasi &&
                                        $konsultasi->layanan_id == $t->id)

                                        <div class="mb-2">

                                            <span class="badge badge-soft-success">
                                                Rekomendasi Nailist
                                            </span>

                                        </div>

                                    @endif

                                    <p class="reservasi-service-price">

                                        Rp{{ number_format(
                                            $t->harga, 0, ',', '.'
                                        ) }}

                                    </p>

                                    <p class="reservasi-service-duration">

                                        <i class="bi bi-clock me-1"></i>

                                        {{ $t->durasi }} menit

                                    </p>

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

        {{-- Nailist dan jadwal --}}
        <div class="card reservasi-step-card mb-4">

            <div class="card-header">

                <div class="reservasi-step-heading">

                    <span class="reservasi-step-number">
                        3
                    </span>

                    <div>

                        <h5>Pilih Nailist dan Jadwal</h5>

                        <p>
                            Tentukan nailist dan waktu pengerjaan yang tersedia.
                        </p>

                    </div>

                </div>

            </div>

            <div class="card-body">

                @if($nailist->isEmpty())

                    <div class="alert alert-warning">

                        <i class="bi bi-exclamation-triangle me-1"></i>

                        Belum ada nailist aktif yang tersedia.

                    </div>

                @endif

                <div class="row g-3">

                    {{-- Pilihan nailist --}}
                    <div class="col-md-6">

                        <label for="nailist_id" class="form-label">

                            Nailist
                            <span class="text-danger">*</span>

                        </label>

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
                                Pilih Nailist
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

                            <div class="form-text">

                                <i class="bi bi-lock me-1"></i>

                                Nailist ditentukan berdasarkan
                                konsultasi sebelumnya.

                            </div>

                        @else

                            <div class="form-text">
                                Pilih nailist yang kamu inginkan.
                            </div>

                        @endif

                    </div>

                    {{-- Pilihan jadwal --}}
                    <div class="col-md-6">

                        <label for="jadwal_id" class="form-label">

                            Tanggal dan Jam Reservasi
                            <span class="text-danger">*</span>

                        </label>

                        <select name="jadwal_id"
                                id="jadwal_id"
                                class="form-select @error('jadwal_id') is-invalid @enderror"
                                required>

                            <option value="">
                                Pilih Jadwal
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

                        <div class="form-text">
                            Jadwal menyesuaikan nailist yang dipilih.
                        </div>

                        <p id="info_jadwal"
                           class="text-danger small mt-2 mb-0"
                           aria-live="polite">
                        </p>

                    </div>

                </div>

            </div>

        </div>

        {{-- Ringkasan reservasi --}}
        <div class="card reservasi-summary-card">

            <div class="card-header">

                <div class="reservasi-step-heading">

                    <span class="reservasi-step-number">
                        4
                    </span>

                    <div>

                        <h5>Ringkasan Reservasi</h5>

                        <p>
                            Periksa kembali pesananmu sebelum
                            melanjutkan pembayaran.
                        </p>

                    </div>

                </div>

            </div>

            <div class="card-body">

                <div class="row g-4 align-items-stretch">

                    {{-- Rincian pembayaran --}}
                    <div class="col-md-7">

                        <div class="reservasi-summary-row">

                            <span>

                                <i class="bi bi-clock me-1"></i>

                                Total Durasi

                            </span>

                            <strong id="total_durasi">
                                0 menit
                            </strong>

                        </div>

                        <div class="reservasi-summary-divider"></div>

                        <div class="reservasi-summary-row">

                            <span>DP (50%)</span>

                            <strong id="total_dp"
                                    class="reservasi-dp">

                                Rp0

                            </strong>

                        </div>

                        <div class="reservasi-summary-row mt-3">

                            <span>Sisa Pembayaran</span>

                            <strong id="sisa_pembayaran">
                                Rp0
                            </strong>

                        </div>

                    </div>

                    {{-- Total harga --}}
                    <div class="col-md-5">

                        <div class="reservasi-total-box">

                            <span>Total Harga</span>

                            <h3 id="total_harga">
                                Rp0
                            </h3>

                        </div>

                    </div>

                </div>

                {{-- Informasi pembayaran --}}
                <div class="reservasi-payment-info">

                    <div class="reservasi-payment-icon">

                        <i class="bi bi-shield-check"></i>

                    </div>

                    <div>

                        <h6>Informasi Pembayaran</h6>

                        <p>

                            Setelah membuat reservasi, kamu akan
                            diarahkan ke halaman pembayaran DP
                            sebesar 50%.

                            Reservasi akan dikonfirmasi admin
                            setelah pembayaran DP diverifikasi.

                        </p>

                    </div>

                </div>

                {{-- Tombol aksi --}}
                <div class="reservasi-summary-actions">

                    @if($konsultasi)

                        <a href="{{ route('konsultasi.show', $konsultasi->id) }}"
                           class="btn btn-outline-secondary">

                            <i class="bi bi-arrow-left me-2"></i>

                            Kembali ke Konsultasi

                        </a>

                    @else

                        <a href="{{ route('layanan.index') }}"
                           class="btn btn-outline-secondary">

                            <i class="bi bi-arrow-left me-2"></i>

                            Kembali ke Katalog

                        </a>

                    @endif

                    <button type="submit"
                            id="btn-reservasi"
                            class="btn btn-primary"
                            @disabled(
                                $paket->isEmpty() ||
                                $nailist->isEmpty() ||
                                $jadwal->isEmpty()
                            )>

                        <i class="bi bi-calendar-check me-2"></i>

                        Reservasi dan Bayar DP

                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const form = document.getElementById('form-reservasi');

        const pilihanLayanan = form.querySelectorAll(
            '.pilihan-layanan'
        );

        const nailist = document.getElementById('nailist_id');

        const jadwal = document.getElementById('jadwal_id');

        const infoJadwal = document.getElementById('info_jadwal');

        const tombolReservasi = document.getElementById(
            'btn-reservasi'
        );

        // Format rupiah
        function formatRupiah(nominal) {

            return 'Rp' + nominal.toLocaleString('id-ID');

        }

        // Menghitung harga, durasi, dan DP
        function hitungTotal() {

            let harga = 0;
            let durasi = 0;

            pilihanLayanan.forEach(function (item) {

                const card = item.closest(
                    '.reservasi-service-card'
                );

                card.classList.toggle(
                    'selected',
                    item.checked
                );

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

            let pesan = '';

            if (nailist.value && jadwal.disabled) {

                pesan = 'Belum ada jadwal tersedia untuk nailist ini.';

            } else if (
                jadwal.value &&
                slot &&
                durasi > Number(slot.dataset.durasi)
            ) {

                pesan = 'Durasi layanan melebihi waktu jadwal.';

                jadwal.setCustomValidity(pesan);

            }

            infoJadwal.textContent = pesan;

            const paketDipilih = form.querySelector(
                'input[name="layanan_id"]:checked'
            );

            tombolReservasi.disabled =
                !paketDipilih ||
                !nailist.value ||
                !jadwal.value ||
                jadwal.disabled ||
                !jadwal.validity.valid;

        }

        // Menampilkan jadwal berdasarkan nailist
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

            jadwal.disabled = !nailist.value || jumlah === 0;

            if (!nailist.value) {

                jadwal.options[0].textContent =
                    'Pilih Nailist Terlebih Dahulu';

            } else if (jumlah === 0) {

                jadwal.options[0].textContent =
                    'Tidak Ada Jadwal Tersedia';

            } else {

                jadwal.options[0].textContent =
                    'Pilih Jadwal';

            }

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

        // Konfirmasi sebelum menyimpan reservasi
        form.addEventListener('submit', function (event) {

            hitungTotal();

            if (
                tombolReservasi.disabled ||
                !form.checkValidity()
            ) {

                event.preventDefault();

                form.reportValidity();

                return;

            }

            if (!confirm('Ajukan reservasi ini?')) {

                event.preventDefault();

            } else {

                tombolReservasi.disabled = true;

            }

        });

        // Menjalankan filter ketika halaman dibuka
        filterJadwal();

    });
</script>

@endpush

@endsection
