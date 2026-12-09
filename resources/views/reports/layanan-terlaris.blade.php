@extends('layouts.app')

@section('content')
<div class="container-fluid px-3 px-md-4">

    {{-- JUDUL LAPORAN --}}
    <div class="mb-4">
        <h2 class="fw-bold">Laporan Nail Art Studio</h2>
        <p class="text-muted mb-0">
            Ringkasan penjualan dan aktivitas reservasi Nail Art Studio.
        </p>
    </div>

    {{-- FILTER PERIODE --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <form action="{{ route('reports.layanan-terlaris') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Tanggal Awal
                        </label>
                        <input
                            type="date"
                            name="tanggal_mulai"
                            class="form-control"
                            value="{{ $tanggalMulai }}"
                        >
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Tanggal Akhir
                        </label>
                        <input
                            type="date"
                            name="tanggal_akhir"
                            class="form-control"
                            value="{{ $tanggalAkhir }}"
                        >
                    </div>

                    <div class="col-md-4">
                        <button type="submit" class="btn btn-dark">
                            <i class="bi bi-funnel"></i>
                            Terapkan Filter
                        </button>

                        <a href="{{ route('reports.layanan-terlaris') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>

            @if ($errors->any())
                <div class="alert alert-danger mt-3 mb-0">
                    {{ $errors->first() }}
                </div>
            @endif
        </div>
    </div>

    {{-- KARTU RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-3">
            <div class="card border-0 rounded-4 h-100"
                 style="background: #F3DCE9;">
                <div class="card-body">
                    <div class="text-muted mb-2">
                        Total Reservasi
                    </div>
                    <h2 class="fw-bold mb-0">
                        {{ $ringkasan->total_reservasi ?? 0 }}
                    </h2>
                    <small class="text-muted">Seluruh status reservasi</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card border-0 rounded-4 h-100"
                 style="background: #E5F0E1;">
                <div class="card-body">
                    <div class="text-muted mb-2">
                        Subtotal Penjualan
                    </div>
                    <h4 class="fw-bold mb-0">
                        Rp{{ number_format($ringkasan->total_nilai_transaksi ?? 0, 0, ',', '.') }}
                    </h4>
                    <small class="text-muted">Tidak termasuk pembatalan dan penolakan</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card border-0 rounded-4 h-100"
                 style="background: #F6E8D5;">
                <div class="card-body">
                    <div class="text-muted mb-2">
                        Pembayaran Diterima
                    </div>
                    <h4 class="fw-bold mb-0">
                        Rp{{ number_format($ringkasan->total_dibayar ?? 0, 0, ',', '.') }}
                    </h4>
                    <small class="text-muted">Total pembayaran tercatat</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card border-0 rounded-4 h-100"
                 style="background: #E9DFF5;">
                <div class="card-body">
                    <div class="text-muted mb-2">
                        Total Pembatalan
                    </div>
                    <h2 class="fw-bold mb-0">
                        {{ $totalPembatalan }}
                    </h2>
                    <small class="text-muted">Pembatalan disetujui</small>
                </div>
            </div>
        </div>

    </div>

    {{-- TOTAL KONSULTASI --}}
    <div class="row mb-4">
        <div class="col-md-4 col-lg-3">
            <div class="card border-0 rounded-4"
                 style="background: #E9DFF5;">
                <div class="card-body">
                    <div class="text-muted mb-2">
                        Total Konsultasi
                    </div>
                    <h2 class="fw-bold mb-0">
                        {{ $totalKonsultasi }}
                    </h2>
                    <small class="text-muted">Konsultasi pada periode ini</small>
                </div>
            </div>
        </div>
    </div>

    {{-- GRAFIK PENJUALAN --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-1">
                Grafik Penjualan
            </h5>
            <p class="text-muted small mb-4">
                Nilai transaksi berdasarkan tanggal reservasi.
            </p>

            @forelse ($grafik as $item)
                @php
                    $persentase = ($item->total_pendapatan / $nilaiMaksimumGrafik) * 100;
                @endphp

                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-medium">
                            {{ date('d M Y', strtotime($item->tanggal)) }}
                        </span>
                        <span class="fw-semibold">
                            Rp{{ number_format($item->total_pendapatan, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="progress rounded-pill"
                         style="height: 14px; background: #F0E5EC;">
                        <div class="progress-bar rounded-pill"
                             role="progressbar"
                             style="width: {{ $persentase }}%; background: #B56D96;">
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted text-center mb-0">
                    Belum ada data penjualan pada periode ini.
                </p>
            @endforelse

        </div>
    </div>

    {{-- 5 LAYANAN TERLARIS --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-1">
                5 Layanan Terpopuler
            </h5>
            <p class="text-muted small mb-4">
                Layanan dengan jumlah penjualan terbanyak.
            </p>

            @php
                $jumlahTerbanyak = max(
                    1,
                    (int) $layananTerlaris->max('total_terjual')
                );
            @endphp

            @forelse ($layananTerlaris as $item)
                @php
                    $persentase = ($item->total_terjual / $jumlahTerbanyak) * 100;
                @endphp

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <div class="fw-semibold">
                                {{ $item->nama_layanan }}
                            </div>
                            <small class="text-muted">
                                {{ $item->nama_kategori }}
                            </small>
                        </div>

                        <strong>{{ $item->total_terjual }}</strong>
                    </div>

                    <div class="progress rounded-pill"
                         style="height: 12px; background: #F0E5EC;">
                        <div class="progress-bar rounded-pill"
                             role="progressbar"
                             style="width: {{ $persentase }}%; background: #B56D96;">
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted text-center">
                    Belum ada layanan terjual.
                </p>
            @endforelse

        </div>
    </div>

    {{-- LAPORAN TRANSAKSI PENJUALAN --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-1">
                Laporan Transaksi Penjualan
            </h5>
            <p class="text-muted small mb-3">
                Riwayat transaksi reservasi berdasarkan periode yang dipilih.
            </p>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Customer</th>
                            <th>Nailist</th>
                            <th>Total Harga</th>
                            <th>Dibayar</th>
                            <th>Status Reservasi</th>
                            <th>Status Pembayaran</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($transaksi as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ date('d-m-Y H:i', strtotime($item->created_at)) }}
                                </td>

                                <td>{{ $item->nama_customer ?? '-' }}</td>

                                <td>{{ $item->nama_nailist ?? '-' }}</td>

                                <td>
                                    Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                                </td>

                                <td>
                                    Rp{{ number_format($item->total_dibayar, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if ($item->status === 'confirmed')
                                        <span class="badge bg-success">Confirmed</span>
                                    @elseif ($item->status === 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif ($item->status === 'rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                    @elseif ($item->status === 'cancelled')
                                        <span class="badge bg-secondary">Cancelled</span>
                                    @else
                                        <span class="badge bg-light text-dark">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ ucfirst(str_replace('_', ' ', $item->status_pembayaran)) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada transaksi pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>
@endsection
