@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')

@php
    $statusReservasi = [
        'pending' => 'Menunggu Konfirmasi',
        'confirmed' => 'Dikonfirmasi',
        'in_progress' => 'Sedang Dikerjakan',
        'completed' => 'Selesai',
        'rejected' => 'Ditolak',
        'cancelled' => 'Dibatalkan',
    ];

    $warnaReservasi = [
        'pending' => 'badge-soft-warning',
        'confirmed' => 'dashboard-badge-confirmed',
        'in_progress' => 'badge-soft-info',
        'completed' => 'badge-soft-success',
        'rejected' => 'badge-soft-danger',
        'cancelled' => 'badge-soft-secondary',
    ];

    $statusPembayaran = [
        'belum_bayar' => 'Belum Bayar',
        'dp_terbayar' => 'DP Terbayar',
        'lunas' => 'Lunas',
    ];

    $warnaPembayaran = [
        'belum_bayar' => 'badge-soft-warning',
        'dp_terbayar' => 'badge-soft-info',
        'lunas' => 'badge-soft-success',
    ];

    $daftarRingkasan = [
        [
            'ikon' => 'bi-calendar-check',
            'label' => 'Total Reservasi',
            'nilai' => number_format(
                $ringkasan->total_reservasi ?? 0, 0, ',', '.'
            ),
            'keterangan' => 'Seluruh status reservasi',
        ],
        [
            'ikon' => 'bi-receipt',
            'label' => 'Nilai Reservasi',
            'nilai' => 'Rp' . number_format(
                $ringkasan->total_nilai_transaksi ?? 0, 0, ',', '.'
            ),
            'keterangan' => 'Tidak termasuk penolakan dan pembatalan',
        ],
        [
            'ikon' => 'bi-wallet2',
            'label' => 'Pembayaran Terverifikasi',
            'nilai' => 'Rp' . number_format(
                $ringkasan->total_dibayar ?? 0, 0, ',', '.'
            ),
            'keterangan' => 'DP dan pelunasan terverifikasi',
        ],
        [
            'ikon' => 'bi-check-circle',
            'label' => 'Reservasi Selesai',
            'nilai' => number_format(
                $ringkasan->total_selesai ?? 0, 0, ',', '.'
            ),
            'keterangan' => 'Reservasi berstatus selesai',
        ],
        [
            'ikon' => 'bi-calendar-x',
            'label' => 'Pembatalan Disetujui',
            'nilai' => number_format(
                $totalPembatalan, 0, ',', '.'
            ),
            'keterangan' => 'Disetujui dalam periode laporan',
        ],
        [
            'ikon' => 'bi-chat-dots',
            'label' => 'Total Konsultasi',
            'nilai' => number_format(
                $totalKonsultasi, 0, ',', '.'
            ),
            'keterangan' => 'Konsultasi yang diajukan customer',
        ],
    ];

    $jumlahTerbanyak = max(
        1,
        (int) $layananTerlaris->max('total_terjual')
    );

    $dataReservasi = $grafik->pluck(
        'total_pendapatan',
        'tanggal'
    );

    $dataPembayaran = $grafikPembayaran->pluck(
        'total_pembayaran',
        'tanggal'
    );

    $tanggalGrafik = $dataReservasi->keys()
        ->merge($dataPembayaran->keys())
        ->unique()
        ->sort()
        ->values();

    $labelGrafik = $tanggalGrafik->map(function ($tanggal) {
        return \Illuminate\Support\Carbon::parse($tanggal)
            ->format('d/m/Y');
    });

    $nilaiGrafikReservasi = $tanggalGrafik->map(
        fn ($tanggal) => (float) $dataReservasi->get($tanggal, 0)
    );

    $nilaiGrafikPembayaran = $tanggalGrafik->map(
        fn ($tanggal) => (float) $dataPembayaran->get($tanggal, 0)
    );
@endphp

<div class="container-fluid report-page">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>

            <h1 class="page-title">
                Laporan Penjualan
            </h1>

            <p class="page-description">
                Pantau transaksi, pembayaran, dan performa layanan Dear Nails.
            </p>

        </div>

    </div>

    {{-- Validasi --}}
    @if($errors->any())

        <div class="alert alert-danger">

            <div class="fw-semibold mb-2">
                Periksa kembali periode laporan.
            </div>

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- Filter periode --}}
    <div class="card report-card mb-4">

        <div class="card-header">

            <h5 class="fw-semibold mb-1">
                Periode Laporan
            </h5>

            <p class="text-muted small mb-0">
                Tentukan rentang tanggal laporan yang ingin ditampilkan.
            </p>

        </div>

        <div class="card-body">

            <form action="{{ route('reports.layanan-terlaris') }}"
                  method="GET">

                <div class="row g-3 align-items-end">

                    {{-- Tanggal awal --}}
                    <div class="col-lg-4 col-md-6">

                        <label for="tanggal_mulai" class="form-label">
                            Tanggal Awal
                        </label>

                        <input type="date"
                               name="tanggal_mulai"
                               id="tanggal_mulai"
                               class="form-control @error('tanggal_mulai') is-invalid @enderror"
                               value="{{ old('tanggal_mulai', $tanggalMulai) }}"
                               required>

                        @error('tanggal_mulai')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    {{-- Tanggal akhir --}}
                    <div class="col-lg-4 col-md-6">

                        <label for="tanggal_akhir" class="form-label">
                            Tanggal Akhir
                        </label>

                        <input type="date"
                               name="tanggal_akhir"
                               id="tanggal_akhir"
                               class="form-control @error('tanggal_akhir') is-invalid @enderror"
                               value="{{ old('tanggal_akhir', $tanggalAkhir) }}"
                               required>

                        @error('tanggal_akhir')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    {{-- Tombol filter --}}
                    <div class="col-lg-4">

                        <div class="d-flex gap-2">

                            <button type="submit"
                                    class="btn btn-primary flex-fill">

                                <i class="bi bi-funnel me-1"></i>
                                Tampilkan

                            </button>

                            <a href="{{ route('reports.layanan-terlaris') }}"
                               class="btn btn-outline-secondary flex-fill">

                                <i class="bi bi-arrow-clockwise me-1"></i>
                                Reset

                            </a>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- Informasi periode --}}
    <div class="report-period mb-4">

        <div class="report-period-icon">

            <i class="bi bi-calendar-range"></i>

        </div>

        <div>

            <div class="report-period-label">
                Periode Laporan Aktif
            </div>

            <div class="report-period-value">

                {{ \Illuminate\Support\Carbon::parse(
                    $tanggalMulai
                )->format('d/m/Y') }}

                -

                {{ \Illuminate\Support\Carbon::parse(
                    $tanggalAkhir
                )->format('d/m/Y') }}

            </div>

        </div>

    </div>

    {{-- Ringkasan laporan --}}
    <div class="row g-3 mb-4">

        @foreach($daftarRingkasan as $item)

            <div class="col-12 col-sm-6 col-xl-4">

                <div class="card report-stat-card h-100">

                    <div class="card-body report-stat-body">

                        <div class="report-stat-icon">

                            <i class="bi {{ $item['ikon'] }}"></i>

                        </div>

                        <div class="report-stat-value">

                            {{ $item['nilai'] }}

                        </div>

                        <div class="report-stat-label">

                            {{ $item['label'] }}

                        </div>

                        <div class="report-stat-description">

                            {{ $item['keterangan'] }}

                        </div>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

    {{-- Keterangan laporan --}}
    <div class="report-notice mb-4">

        <div class="report-notice-icon">

            <i class="bi bi-info-circle"></i>

        </div>

        <div>

            <h6>Informasi Perhitungan Laporan</h6>

            <p>

                Nilai reservasi dihitung berdasarkan tanggal
                pemesanan, sedangkan pembayaran terverifikasi
                dihitung berdasarkan tanggal verifikasi admin.

                Nilai pembayaran belum dikurangi pengembalian dana.

            </p>

        </div>

    </div>

    {{-- Grafik transaksi harian --}}
    <div class="card report-card mb-4">

        <div class="card-header">

            <h5 class="fw-semibold mb-1">
                Grafik Transaksi Harian
            </h5>

            <p class="text-muted small mb-0">
                Perbandingan nilai reservasi dan pembayaran
                terverifikasi berdasarkan tanggal.
            </p>

        </div>

        <div class="card-body">

            @if($tanggalGrafik->isNotEmpty())

                <div class="report-chart-wrapper">

                    <canvas id="grafikTransaksi"
                            role="img"
                            aria-label="Grafik nilai reservasi dan pembayaran harian">
                    </canvas>

                </div>

                <p id="grafik-error"
                   class="text-muted text-center mb-0 mt-3"
                   hidden>

                    Grafik tidak dapat ditampilkan.

                </p>

            @else

                <div class="empty-state">

                    <i class="bi bi-bar-chart empty-state-icon"></i>

                    <h5>Belum Ada Data Transaksi</h5>

                    <p class="mb-0">
                        Belum ada nilai reservasi atau pembayaran
                        terverifikasi pada periode ini.
                    </p>

                </div>

            @endif

        </div>

    </div>

    {{-- Lima layanan terlaris --}}
    <div class="card report-card mb-4">

        <div class="card-header">

            <h5 class="fw-semibold mb-1">
                5 Layanan Terlaris
            </h5>

            <p class="text-muted small mb-0">

                Berdasarkan jumlah pemesanan layanan,
                tidak termasuk reservasi ditolak dan dibatalkan.

            </p>

        </div>

        <div class="card-body">

            @forelse($layananTerlaris as $item)

                @php
                    $persentase = min(
                        100,
                        max(
                            0,
                            ($item->total_terjual / $jumlahTerbanyak) * 100
                        )
                    );
                @endphp

                <div class="report-ranking-item">

                    <div class="report-ranking-header">

                        <div class="report-ranking-info">

                            <span class="report-ranking-number">

                                {{ $loop->iteration }}

                            </span>

                            <div>

                                <div class="report-ranking-name">

                                    {{ $item->nama_layanan }}

                                </div>

                                <div class="report-ranking-category">

                                    {{ $item->nama_kategori }}

                                </div>

                            </div>

                        </div>

                        <div class="report-ranking-count">

                            {{ number_format(
                                $item->total_terjual,
                                0, ',', '.'
                            ) }}

                            pesanan

                        </div>

                    </div>

                    <div class="progress report-ranking-progress"
                         role="progressbar"
                         aria-label="Jumlah pemesanan {{ $item->nama_layanan }}"
                         aria-valuenow="{{ $persentase }}"
                         aria-valuemin="0"
                         aria-valuemax="100">

                        <div class="progress-bar"
                             style="width: {{ $persentase }}%">
                        </div>

                    </div>

                    <div class="report-ranking-price">

                        Total nilai layanan:

                        <strong>

                            Rp{{ number_format(
                                $item->total_nilai_layanan,
                                0, ',', '.'
                            ) }}

                        </strong>

                    </div>

                </div>

            @empty

                <div class="empty-state">

                    <i class="bi bi-stars empty-state-icon"></i>

                    <h5>Belum Ada Layanan Terlaris</h5>

                    <p class="mb-0">
                        Belum ada layanan yang dipesan pada periode ini.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

    {{-- Daftar transaksi --}}
    <div class="card report-card mb-4">

        <div class="card-header d-flex flex-wrap
                    justify-content-between align-items-center gap-2">

            <div>

                <h5 class="fw-semibold mb-1">
                    Laporan Transaksi Reservasi
                </h5>

                <p class="text-muted small mb-0">
                    Rincian reservasi dalam periode yang dipilih
                    beserta status pembayaran saat ini.
                </p>

            </div>

            <span class="badge badge-soft-primary">

                {{ $transaksi->total() }} transaksi

            </span>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead>

                        <tr>

                            <th class="text-center">No.</th>
                            <th>ID Reservasi</th>
                            <th>Tanggal</th>
                            <th>Customer</th>
                            <th>Nailist</th>
                            <th>Total Harga</th>
                            <th>Sudah Dibayar</th>
                            <th>Status Reservasi</th>
                            <th>Status Pembayaran</th>
                            <th class="text-center">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($transaksi as $item)

                            <tr>

                                {{-- Nomor --}}
                                <td class="text-center">

                                    {{ $transaksi->firstItem() + $loop->index }}

                                </td>

                                {{-- ID reservasi --}}
                                <td>

                                    <a href="{{ route('reservasi.show', $item->id) }}"
                                       class="fw-medium text-decoration-none">

                                        #{{ $item->id }}

                                    </a>

                                </td>

                                {{-- Tanggal --}}
                                <td class="text-nowrap">

                                    {{ $item->created_at
                                        ? \Illuminate\Support\Carbon::parse(
                                            $item->created_at
                                        )->format('d/m/Y H:i')
                                        : '-' }}

                                </td>

                                {{-- Customer --}}
                                <td class="fw-medium">

                                    {{ $item->nama_customer ?? '-' }}

                                </td>

                                {{-- Nailist --}}
                                <td>

                                    {{ $item->nama_nailist ?? '-' }}

                                </td>

                                {{-- Total harga --}}
                                <td class="fw-semibold text-nowrap">

                                    Rp{{ number_format(
                                        $item->total_harga,
                                        0, ',', '.'
                                    ) }}

                                </td>

                                {{-- Total dibayar --}}
                                <td class="text-success text-nowrap">

                                    Rp{{ number_format(
                                        $item->total_dibayar,
                                        0, ',', '.'
                                    ) }}

                                </td>

                                {{-- Status reservasi --}}
                                <td>

                                    <span class="badge text-nowrap
                                        {{ $warnaReservasi[$item->status]
                                            ?? 'badge-soft-secondary' }}">

                                        {{ $statusReservasi[$item->status]
                                            ?? ucfirst($item->status) }}

                                    </span>

                                </td>

                                {{-- Status pembayaran --}}
                                <td>

                                    <span class="badge text-nowrap
                                        {{ $warnaPembayaran[$item->status_pembayaran]
                                            ?? 'badge-soft-secondary' }}">

                                        {{ $statusPembayaran[$item->status_pembayaran]
                                            ?? ucfirst(str_replace(
                                                '_',
                                                ' ',
                                                $item->status_pembayaran ?? '-'
                                            )) }}

                                    </span>

                                </td>

                                {{-- Tombol aksi --}}
                                <td>

                                    <div class="action-group">

                                        <a href="{{ route('reservasi.show', $item->id) }}"
                                           class="btn btn-outline-primary btn-action"
                                           title="Detail Reservasi"
                                           aria-label="Detail Reservasi">

                                            <i class="bi bi-eye"></i>

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="10">

                                    <div class="empty-state">

                                        <i class="bi bi-receipt empty-state-icon"></i>

                                        <h5>Belum Ada Transaksi</h5>

                                        <p class="mb-3">

                                            Tidak ada transaksi reservasi
                                            dalam periode yang dipilih.

                                        </p>

                                        <a href="{{ route('reports.layanan-terlaris') }}"
                                           class="btn btn-outline-primary btn-sm">

                                            <i class="bi bi-arrow-clockwise me-1"></i>
                                            Reset Periode

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            @if($transaksi->hasPages())

                <div class="mt-4">

                    {{ $transaksi->links('pagination::bootstrap-5') }}

                </div>

            @endif

        </div>

    </div>

</div>

@push('scripts')

@if($tanggalGrafik->isNotEmpty())

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

@endif

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const tanggalMulai = document.getElementById(
            'tanggal_mulai'
        );

        const tanggalAkhir = document.getElementById(
            'tanggal_akhir'
        );

        // Validasi rentang tanggal
        function periksaTanggal() {

            tanggalAkhir.min = tanggalMulai.value;

            tanggalAkhir.setCustomValidity('');

            if (
                tanggalMulai.value &&
                tanggalAkhir.value &&
                tanggalAkhir.value < tanggalMulai.value
            ) {

                tanggalAkhir.setCustomValidity(
                    'Tanggal akhir tidak boleh sebelum tanggal awal.'
                );

            }

        }

        tanggalMulai.addEventListener(
            'change',
            periksaTanggal
        );

        tanggalAkhir.addEventListener(
            'change',
            periksaTanggal
        );

        periksaTanggal();

        // Grafik transaksi harian
        const canvas = document.getElementById(
            'grafikTransaksi'
        );

        if (!canvas) {
            return;
        }

        if (typeof Chart === 'undefined') {

            canvas.hidden = true;

            document.getElementById('grafik-error')
                .hidden = false;

            return;

        }

        const labels = @json($labelGrafik);

        const nilaiReservasi = @json($nilaiGrafikReservasi);

        const nilaiPembayaran = @json($nilaiGrafikPembayaran);

        function formatRupiah(nominal) {

            return 'Rp' + Number(nominal)
                .toLocaleString('id-ID');

        }

        new Chart(canvas, {

            type: 'bar',

            data: {

                labels: labels,

                datasets: [
                    {
                        label: 'Nilai Reservasi',
                        data: nilaiReservasi,
                        backgroundColor: '#E83E96',
                        borderRadius: 5,
                        maxBarThickness: 36
                    },
                    {
                        label: 'Pembayaran Terverifikasi',
                        data: nilaiPembayaran,
                        backgroundColor: '#79A98B',
                        borderRadius: 5,
                        maxBarThickness: 36
                    }
                ]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                interaction: {
                    mode: 'index',
                    intersect: false
                },

                plugins: {

                    legend: {

                        position: 'top',

                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 20,

                            font: {
                                family: 'Poppins',
                                size: 11
                            }
                        }

                    },

                    tooltip: {

                        callbacks: {

                            label: function (context) {

                                return context.dataset.label +
                                    ': ' +
                                    formatRupiah(context.parsed.y);

                            }

                        }

                    }

                },

                scales: {

                    x: {

                        grid: {
                            display: false
                        },

                        ticks: {

                            autoSkip: true,

                            maxTicksLimit: 12,

                            maxRotation: 0,

                            color: '#756C66',

                            font: {
                                family: 'Poppins',
                                size: 10
                            }

                        }

                    },

                    y: {

                        beginAtZero: true,

                        grid: {
                            color: '#E5D8CD'
                        },

                        ticks: {

                            color: '#756C66',

                            font: {
                                family: 'Poppins',
                                size: 10
                            },

                            callback: function (value) {

                                return formatRupiah(value);

                            }

                        }

                    }

                }

            }

        });

    });
</script>

@endpush

@endsection
