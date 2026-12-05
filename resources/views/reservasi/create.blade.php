@extends('layouts.app')

@section('content')
<div class="container">

    <div class="text-center mb-4">
        <h2>Reservasi Nail Art</h2>
        <p class="text-muted">
            Pilih layanan dan jadwal sesuai keinginanmu
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('reservasi.store') }}"
          method="POST">

        @csrf

        <div class="card mb-4">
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
                        <p>Belum ada paket yang tersedia.</p>
                    @endforelse

                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header fw-bold">
                2. Pilih Layanan Tambahan (Opsional)
            </div>

            <div class="card-body">
                <div class="row g-3">

                    @foreach($tambahan as $t)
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

                                    <p class="text-primary mb-1">
                                        Rp{{ number_format($t->harga, 0, ',', '.') }}
                                    </p>

                                    <small>
                                        {{ $t->durasi }} menit
                                    </small>

                                </div>
                            </label>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header fw-bold">
                3. Pilih Nailist dan Jadwal
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label">
                        Nailist
                    </label>

                    <select name="nailist_id"
                            id="nailist_id"
                            class="form-select"
                            required>

                        <option value="">
                            -- Pilih Nailist --
                        </option>

                        @foreach($nailist as $n)
                            <option value="{{ $n->id }}"
                                @selected(old('nailist_id') == $n->id)>

                                {{ $n->nama_nailist }}
                                - {{ $n->spesialisasi }}

                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Tanggal dan Jam Reservasi
                    </label>

                    <select name="jadwal_id"
                            id="jadwal_id"
                            class="form-select"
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

                    <small class="text-muted">
                        Pilih nailist terlebih dahulu.
                        Jadwal akan menyesuaikan pilihanmu.
                    </small>

                    <p id="info_jadwal"
                       class="text-danger small mt-2 mb-0">
                    </p>
                </div>

            </div>
        </div>

        <div class="card mb-4">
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

                <p class="text-muted small">
                    Reservasi akan menunggu konfirmasi Admin.
                </p>

                <button type="submit"
                        class="btn btn-primary w-100"
                        onclick="return confirm('Ajukan reservasi ini?')">
                    Buat Reservasi
                </button>

                <a href="{{ route('layanan.index') }}"
                   class="btn btn-outline-secondary w-100 mt-2">
                    Kembali ke Katalog
                </a>

            </div>
        </div>

    </form>

</div>

<script>
    const pilihanLayanan = document.querySelectorAll(
        '.pilihan-layanan'
    );

    const nailist = document.getElementById('nailist_id');
    const jadwal = document.getElementById('jadwal_id');
    const infoJadwal = document.getElementById('info_jadwal');

    function hitungTotal() {
        let harga = 0;
        let durasi = 0;

        pilihanLayanan.forEach(function (item) {
            if (item.checked) {
                harga += Number(item.dataset.harga);
                durasi += Number(item.dataset.durasi);
            }
        });

        document.getElementById('total_harga').textContent =
            'Rp' + harga.toLocaleString('id-ID');

        document.getElementById('total_durasi').textContent =
            durasi + ' menit';

        const slot = jadwal.options[jadwal.selectedIndex];

        if (
            jadwal.value &&
            durasi > Number(slot.dataset.durasi)
        ) {
            infoJadwal.textContent =
                'Durasi layanan melebihi waktu jadwal.';
        } else {
            infoJadwal.textContent = '';
        }
    }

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

        if (jadwal.options[jadwal.selectedIndex].disabled) {
            jadwal.value = '';
        }

        jadwal.options[0].textContent =
            nailist.value && jumlah === 0
                ? 'Tidak ada jadwal tersedia'
                : '-- Pilih Jadwal --';

        hitungTotal();
    }

    pilihanLayanan.forEach(function (item) {
        item.addEventListener('change', hitungTotal);
    });

    nailist.addEventListener('change', filterJadwal);
    jadwal.addEventListener('change', hitungTotal);

    filterJadwal();
</script>

@endsection
