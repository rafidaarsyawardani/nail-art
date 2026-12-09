@extends('layouts.app')

@section('title', 'Laporan Nail Art Studio')

@section('content')
<div class="container-fluid px-3 px-md-4">

    {{-- Judul laporan --}}
    <div class="mb-4">

        <h2 class="fw-bold">
            Laporan Nail Art Studio
        </h2>

        <p class="text-muted mb-0">
            Ringkasan reservasi, pembayaran, pembatalan,
            dan konsultasi Nail Art Studio.
        </p>

    </div>

    {{-- Filter periode --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body">

            <form action="{{ route('reports.layanan-terlaris') }}"
                  method="GET">

                <div class="row g-3 align-items-end">

                    <div class="col-md-4">

                        <label for="tanggal_mulai"
                               class="form-label fw-semibold">
                            Tanggal Awal
                        </label>

                        <input type="date"
                               name="tanggal_mulai"
                               id="tanggal_mulai"
                               class="form-control @error('tanggal_mulai') is-invalid @enderror"
                               value="{{ old('tanggal_mulai', $tanggalMulai) }}">

                        @error('tanggal_mulai')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="col-md-4">

                        <label for="tanggal_akhir"
                               class="form-label fw-semibold">
                            Tanggal Akhir
                        </label>

                        <input type="date"
                               name="tanggal_akhir"
                               id="tanggal_akhir"
                               class="form-control @error('tanggal_akhir') is-invalid @enderror"
                               value="{{ old('tanggal_akhir', $tanggalAkhir) }}">

                        @error('tanggal_akhir')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="col-md-4">

                        <div class="d-flex flex-wrap gap-2">

                            <button type="submit"
                                    class="btn btn-dark">

                                <i class="bi bi-funnel"></i>
                                Terapkan Filter

                            </button>

                            <a href="{{ route('reports.layanan-terlaris') }}"
                               class="btn btn-outline-secondary">
                                Reset
                            </a>

                        </div>

                    </div>

                </div>

            </form>

            @if($errors->any())

                <div class="alert alert-danger mt-3 mb-0">

                    <ul class="mb-0">

                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif

        </div>

    </div>

    {{-- Informasi periode --}}
    <div class="mb-4">

        <span class="text-muted">

            <i class="bi bi-calendar-range"></i>

            Periode:

            <strong>
                {{ date('d-m-Y', strtotime($tanggalMulai)) }}
                sampai
                {{ date('d-m-Y', strtotime($tanggalAkhir)) }}
            </strong>

        </span>

    </div>

    {{-- Kartu ringkasan --}}
    <div class="row g-3 mb-4">

        {{-- Total reservasi --}}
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

                    <small class="text-muted">
                        Seluruh status reservasi
                    </small>

                </div>

            </div>

        </div>

        {{-- Nilai reservasi --}}
        <div class="col-6 col-lg-3">

            <div class="card border-0 rounded-4 h-100"
                 style="background: #E5F0E1;">

                <div class="card-body">

                    <div class="text-muted mb-2">
                        Total Nilai Reservasi
                    </div>

                    <h4 class="fw-bold mb-0">

                        Rp{{ number_format(
                            $ringkasan->total_nilai_transaksi ?? 0,
                            0,
                            ',',
                            '.'
                        ) }}

                    </h4>

                    <small class="text-muted">
                        Tidak termasuk reservasi ditolak
                        dan dibatalkan
                    </small>

                </div>

            </div>

        </div>

        {{-- Pembayaran diterima --}}
        <div class="col-6 col-lg-3">

            <div class="card border-0 rounded-4 h-100"
                 style="background: #F6E8D5;">

                <div class="card-body">

                    <div class="text-muted mb-2">
                        Pembayaran Terverifikasi
                    </div>

                    <h4 class="fw-bold mb-0">

                        Rp{{ number_format(
                            $ringkasan->total_dibayar ?? 0,
                            0,
                            ',',
                            '.'
                        ) }}

                    </h4>

                    <small class="text-muted">
                        DP dan pelunasan yang diverifikasi
                        dalam periode ini
                    </small>

                </div>

            </div>

        </div>

        {{-- Total pembatalan --}}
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

                    <small class="text-muted">
                        Disetujui Admin dalam periode ini
                    </small>

                </div>

            </div>

        </div>

        {{-- Total konsultasi --}}
        <div class="col-6 col-lg-3">

            <div class="card border-0 rounded-4 h-100"
                 style="background: #E9DFF5;">

                <div class="card-body">

                    <div class="text-muted mb-2">
                        Total Konsultasi
                    </div>

                    <h2 class="fw-bold mb-0">
                        {{ $totalKonsultasi }}
                    </h2>

                    <small class="text-muted">
                        Konsultasi yang diajukan Customer
                    </small>

                </div>

            </div>

        </div>

    </div>

    {{-- Keterangan laporan --}}
    <div class="alert alert-info mb-4">

        <i class="bi bi-info-circle"></i>

        Nilai reservasi dihitung berdasarkan tanggal pemesanan,
        sedangkan pembayaran terverifikasi dihitung berdasarkan
        tanggal verifikasi Admin.

        Nilai pembayaran belum dikurangi pengembalian dana.

    </div>

    {{-- Grafik nilai reservasi --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-1">
                Grafik Nilai Reservasi Harian
            </h5>

            <p class="text-muted small mb-4">
                Nilai reservasi berdasarkan tanggal pemesanan,
                tidak termasuk reservasi ditolak dan dibatalkan.
            </p>

            @forelse($grafik as $item)

                @php
                    $persentase = min(
                        100,
                        max(
                            0,
                            ($item->total_pendapatan / $nilaiMaksimumGrafik) * 100
                        )
                    );
                @endphp

                <div class="mb-4">

                    <div class="d-flex justify-content-between mb-2">

                        <span class="fw-medium">

                            {{ date('d M Y', strtotime($item->tanggal)) }}

                        </span>

                        <span class="fw-semibold">

                            Rp{{ number_format(
                                $item->total_pendapatan,
                                0,
                                ',',
                                '.'
                            ) }}

                        </span>

                    </div>

                    <div class="progress rounded-pill"
                         style="height: 14px; background: #F0E5EC;">

                        <div class="progress-bar rounded-pill"
                             role="progressbar"
                             aria-label="Nilai reservasi harian"
                             aria-valuenow="{{ $persentase }}"
                             aria-valuemin="0"
                             aria-valuemax="100"
                             style="width: {{ $persentase }}%; background: #B56D96;">
                        </div>

                    </div>

                </div>

            @empty

                <p class="text-muted text-center mb-0">
                    Belum ada data reservasi pada periode ini.
                </p>

            @endforelse

        </div>

    </div>

    {{-- Lima layanan terpopuler --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-1">
                5 Layanan Terpopuler
            </h5>

            <p class="text-muted small mb-4">
                Layanan dengan jumlah pemesanan terbanyak,
                tidak termasuk reservasi ditolak dan dibatalkan.
            </p>

            @php
                $jumlahTerbanyak = max(
                    1,
                    (int) $layananTerlaris->max('total_terjual')
                );
            @endphp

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

                <div class="mb-4">

                    <div class="d-flex justify-content-between
                                align-items-center mb-2">

                        <div>

                            <div class="fw-semibold">

                                {{ $loop->iteration }}.
                                {{ $item->nama_layanan }}

                            </div>

                            <small class="text-muted">
                                {{ $item->nama_kategori }}
                            </small>

                        </div>

                        <strong>
                            {{ $item->total_terjual }} kali
                        </strong>

                    </div>

                    <div class="progress rounded-pill"
                         style="height: 12px; background: #F0E5EC;">

                        <div class="progress-bar rounded-pill"
                             role="progressbar"
                             aria-label="Jumlah pemesanan layanan"
                             aria-valuenow="{{ $persentase }}"
                             aria-valuemin="0"
                             aria-valuemax="100"
                             style="width: {{ $persentase }}%; background: #B56D96;">
                        </div>

                    </div>

                    <div class="small text-muted mt-2">

                        Total nilai:

                        Rp{{ number_format(
                            $item->total_nilai_layanan,
                            0,
                            ',',
                            '.'
                        ) }}

                    </div>

                </div>

            @empty

                <p class="text-muted text-center mb-0">
                    Belum ada layanan yang dipesan.
                </p>

            @endforelse

        </div>

    </div>

    {{-- Laporan transaksi reservasi --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-1">
                Laporan Transaksi Reservasi
            </h5>

            <p class="text-muted small mb-3">
                Riwayat seluruh reservasi berdasarkan periode
                yang dipilih, dengan status pembayaran saat ini.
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
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($transaksi as $item)

                            <tr>

                                <td>
                                    {{ $transaksi->firstItem() + $loop->index }}
                                </td>

                                <td>

                                    {{ date(
                                        'd-m-Y H:i',
                                        strtotime($item->created_at)
                                    ) }}

                                </td>

                                <td>
                                    {{ $item->nama_customer ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->nama_nailist ?? '-' }}
                                </td>

                                <td>

                                    Rp{{ number_format(
                                        $item->total_harga,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </td>

                                <td>

                                    Rp{{ number_format(
                                        $item->total_dibayar,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </td>

                                {{-- Status reservasi --}}
                                <td>

                                    @switch($item->status)

                                        @case('pending')

                                            <span class="badge bg-warning text-dark">
                                                Menunggu Konfirmasi
                                            </span>

                                            @break

                                        @case('confirmed')

                                            <span class="badge bg-success">
                                                Dikonfirmasi
                                            </span>

                                            @break

                                        @case('in_progress')

                                            <span class="badge bg-info text-dark">
                                                Sedang Dikerjakan
                                            </span>

                                            @break

                                        @case('completed')

                                            <span class="badge bg-success">
                                                Selesai
                                            </span>

                                            @break

                                        @case('rejected')

                                            <span class="badge bg-danger">
                                                Ditolak
                                            </span>

                                            @break

                                        @case('cancelled')

                                            <span class="badge bg-secondary">
                                                Dibatalkan
                                            </span>

                                            @break

                                        @default

                                            <span class="badge bg-secondary">
                                                {{ ucfirst($item->status) }}
                                            </span>

                                    @endswitch

                                </td>

                                {{-- Status pembayaran --}}
                                <td>

                                    @switch($item->status_pembayaran)

                                        @case('belum_bayar')

                                            <span class="badge bg-warning text-dark">
                                                Belum Bayar
                                            </span>

                                            @break

                                        @case('dp_terbayar')

                                            <span class="badge bg-info text-dark">
                                                DP Terbayar
                                            </span>

                                            @break

                                        @case('lunas')

                                            <span class="badge bg-success">
                                                Lunas
                                            </span>

                                            @break

                                        @default

                                            <span class="badge bg-secondary">

                                                {{ ucfirst(str_replace(
                                                    '_',
                                                    ' ',
                                                    $item->status_pembayaran ?? '-'
                                                )) }}

                                            </span>

                                    @endswitch

                                </td>

                                {{-- Detail reservasi --}}
                                <td>

                                    <a href="{{ route('reservasi.show', $item->id) }}"
                                       class="btn btn-outline-primary btn-sm">

                                        <i class="bi bi-eye"></i>
                                        Detail

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="9"
                                    class="text-center text-muted py-4">

                                    Belum ada transaksi pada periode ini.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="mt-3">

                {{ $transaksi->links('pagination::bootstrap-5') }}

            </div>

        </div>

    </div>

</div>
@endsection
