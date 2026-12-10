@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<div class="container-fluid admin-dashboard">

    {{-- Judul halaman --}}
    <div class="page-header">

        <div>
            <h1 class="page-title">Dashboard</h1>

            <p class="page-description">
                Ringkasan aktivitas dan operasional studio.
            </p>
        </div>

        <div class="dashboard-date">
            <i class="bi bi-calendar3 me-2"></i>
            {{ now()->locale('id')->translatedFormat('d F Y') }}
        </div>

    </div>

    {{-- Data statistik --}}
    @php
        $statistik = [
            [
                'judul' => 'Total Reservasi',
                'jumlah' => $totalReservasi,
                'icon' => 'bi-clipboard-check'
            ],
            [
                'judul' => 'Menunggu Konfirmasi',
                'jumlah' => $menungguKonfirmasi,
                'icon' => 'bi-clock-history'
            ],
            [
                'judul' => 'Reservasi Selesai',
                'jumlah' => $reservasiSelesai,
                'icon' => 'bi-check-circle'
            ],
            [
                'judul' => 'Nailist Aktif',
                'jumlah' => $nailistAktif,
                'icon' => 'bi-people'
            ],
        ];
    @endphp

    {{-- Kartu statistik --}}
    <div class="row g-3 mb-4">

        @foreach($statistik as $item)

            <div class="col-6 col-lg-3">

                <div class="card dashboard-card h-100">

                    <div class="card-body dashboard-stat-body text-center py-4">

                        <div class="dashboard-icon mx-auto mb-3">
                            <i class="bi {{ $item['icon'] }}"></i>
                        </div>

                        <h3 class="dashboard-number mb-2">
                            {{ $item['jumlah'] }}
                        </h3>

                        <div class="dashboard-label">
                            {{ $item['judul'] }}
                        </div>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

    {{-- Grafik dan informasi studio --}}
    <div class="row g-4 mb-4">

        {{-- Grafik reservasi --}}
        <div class="col-lg-7">

            <div class="card dashboard-card h-100">

                <div class="card-body dashboard-panel-body">

                    <h5 class="fw-semibold mb-1">
                        Status Reservasi
                    </h5>

                    <p class="text-muted small mb-4">
                        Distribusi reservasi berdasarkan status.
                    </p>

                    <div class="dashboard-chart mx-auto">

                        <canvas id="reservasiChart"
                                role="img"
                                aria-label="Grafik status reservasi">
                        </canvas>

                        <div class="chart-center">

                            <h3 class="fw-semibold mb-0">
                                {{ $totalReservasi }}
                            </h3>

                            <small class="text-muted">
                                Total Reservasi
                            </small>

                        </div>

                    </div>

                    @php
                        $legenda = [
                            ['Menunggu', 'pending', '#E4BB59'],
                            ['Dikonfirmasi', 'confirmed', '#A491C5'],
                            ['Dikerjakan', 'in_progress', '#8BB7CD'],
                            ['Selesai', 'completed', '#79A98B'],
                            ['Ditolak', 'rejected', '#D9828D'],
                            ['Dibatalkan', 'cancelled', '#B6B1AD'],
                        ];
                    @endphp

                    <div class="row g-3 mt-3 dashboard-legend">

                        @foreach($legenda as $item)

                            <div class="col-6">

                                <div class="d-flex align-items-center gap-2">

                                    <span class="chart-dot"
                                          style="background-color: {{ $item[2] }}">
                                    </span>

                                    <small class="text-muted">
                                        {{ $item[0] }}
                                    </small>

                                    <span class="fw-semibold ms-auto">
                                        {{ $statusReservasi[$item[1]] ?? 0 }}
                                    </span>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>

            </div>

        </div>

        {{-- Informasi studio --}}
        <div class="col-lg-5">

            <div class="card dashboard-card studio-card h-100">

                <img src="{{ asset('images/guest-nail.jpg') }}"
                     class="studio-image"
                     alt="Koleksi nail art Dear Nails Studio">

                <div class="card-body dashboard-panel-body studio-details">

                    <h4 class="text-center mb-2">
                        Dear Nails Studio
                    </h4>

                    <p class="text-muted text-center small">
                        Informasi layanan studio
                    </p>

                    <hr>

                    <div class="row text-center g-3">

                        <div class="col-6 border-end">

                            <div class="dashboard-icon mx-auto mb-2">
                                <i class="bi bi-stars"></i>
                            </div>

                            <h3 class="dashboard-number mb-1">
                                {{ $totalLayanan }}
                            </h3>

                            <small class="text-muted">
                                Layanan Aktif
                            </small>

                        </div>

                        <div class="col-6">

                            <div class="dashboard-icon mx-auto mb-2">
                                <i class="bi bi-tags"></i>
                            </div>

                            <h3 class="dashboard-number mb-1">
                                {{ $totalKategori }}
                            </h3>

                            <small class="text-muted">
                                Kategori Layanan
                            </small>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Reservasi terbaru --}}
    <div class="card dashboard-card mb-4">

        <div class="card-body dashboard-panel-body">

            <div class="d-flex flex-wrap justify-content-between
                        align-items-center gap-3 mb-4">

                <div>

                    <h5 class="fw-semibold mb-1">
                        Reservasi Terbaru
                    </h5>

                    <p class="text-muted small mb-0">
                        Lima reservasi terakhir yang masuk.
                    </p>

                </div>

                <a href="{{ route('reservasi.index') }}"
                   class="btn btn-outline-primary btn-sm">

                    Lihat Semua
                    <i class="bi bi-arrow-right ms-1"></i>

                </a>

            </div>

            <div class="table-responsive">

                <table class="table dashboard-table
                              align-middle text-center mb-0">

                    <thead>

                        <tr>
                            <th>No.</th>
                            <th>Customer</th>
                            <th>Nailist</th>
                            <th>Jadwal</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($reservasiTerbaru as $item)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $item->user->name }}
                                </td>

                                <td>
                                    {{ $item->nailist->nama_nailist }}
                                </td>

                                <td>

                                    <div>
                                        {{ $item->jadwal->mulai->format('d/m/Y') }}
                                    </div>

                                    <small class="text-muted">

                                        {{ $item->jadwal->mulai->format('H:i') }}
                                        -
                                        {{ $item->jadwal->selesai->format('H:i') }}

                                    </small>

                                </td>

                                <td class="fw-medium">
                                    Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                                </td>

                                <td>

                                    @switch($item->status)

                                        @case('pending')
                                            <span class="badge badge-soft-warning">
                                                Menunggu Konfirmasi
                                            </span>
                                            @break

                                        @case('confirmed')
                                            <span class="badge dashboard-badge-confirmed">
                                                Dikonfirmasi
                                            </span>
                                            @break

                                        @case('in_progress')
                                            <span class="badge badge-soft-info">
                                                Sedang Dikerjakan
                                            </span>
                                            @break

                                        @case('completed')
                                            <span class="badge badge-soft-success">
                                                Selesai
                                            </span>
                                            @break

                                        @case('rejected')
                                            <span class="badge badge-soft-danger">
                                                Ditolak
                                            </span>
                                            @break

                                        @case('cancelled')
                                            <span class="badge badge-soft-secondary">
                                                Dibatalkan
                                            </span>
                                            @break

                                        @default
                                            <span class="badge badge-soft-secondary">
                                                {{ ucfirst($item->status) }}
                                            </span>

                                    @endswitch

                                </td>

                                <td>

                                    <a href="{{ route('reservasi.show', $item->id) }}"
                                       class="btn btn-outline-primary btn-action"
                                       title="Detail Reservasi"
                                       aria-label="Detail Reservasi">

                                        <i class="bi bi-eye"></i>

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7"
                                    class="text-center text-muted py-5">

                                    <i class="bi bi-clipboard fs-3 d-block mb-2"></i>

                                    Belum ada data reservasi.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.9/dist/chart.umd.min.js"></script>

<script>
    const statusReservasi = @json($statusReservasi);

    const jumlah = [
        Number(statusReservasi.pending ?? 0),
        Number(statusReservasi.confirmed ?? 0),
        Number(statusReservasi.in_progress ?? 0),
        Number(statusReservasi.completed ?? 0),
        Number(statusReservasi.rejected ?? 0),
        Number(statusReservasi.cancelled ?? 0)
    ];

    const warna = [
        '#E4BB59',
        '#A491C5',
        '#8BB7CD',
        '#79A98B',
        '#D9828D',
        '#B6B1AD'
    ];

    const kosong = jumlah.every(value => value === 0);

    if (typeof Chart !== 'undefined') {

        new Chart(document.getElementById('reservasiChart'), {

            type: 'doughnut',

            data: {
                labels: kosong ? ['Belum ada reservasi'] : [
                    'Menunggu Konfirmasi',
                    'Dikonfirmasi',
                    'Sedang Dikerjakan',
                    'Selesai',
                    'Ditolak',
                    'Dibatalkan'
                ],

                datasets: [{
                    data: kosong ? [1] : jumlah,
                    backgroundColor: kosong ? ['#EEE7E2'] : warna,
                    borderWidth: 3,
                    borderColor: '#FFFFFF',
                    hoverOffset: kosong ? 0 : 5
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '76%',

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        enabled: !kosong
                    }
                }
            }

        });

    }
</script>

@endsection
