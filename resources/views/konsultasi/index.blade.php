@extends('layouts.app')

@section('title', 'Daftar Konsultasi')

@section('content')
<div class="container">

    {{-- Judul halaman --}}
    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-3 mb-4">

        <div>

            <h3>
                @if($role === 'customer')
                    Riwayat Konsultasi Saya
                @elseif($role === 'nailist')
                    Konsultasi Saya
                @else
                    Daftar Konsultasi Nail Art
                @endif
            </h3>

            <p class="text-muted mb-0">

                @if($role === 'customer')
                    Riwayat konsultasi yang pernah kamu ajukan.
                @elseif($role === 'nailist')
                    Daftar konsultasi Customer yang ditugaskan kepadamu.
                @else
                    Pemantauan seluruh konsultasi Customer dan Nailist.
                @endif

            </p>

        </div>

        {{-- Pengajuan khusus Customer --}}
        @if($role === 'customer')

            <a href="{{ route('konsultasi.create') }}"
               class="btn btn-primary">

                <i class="bi bi-plus-circle"></i>
                Ajukan Konsultasi

            </a>

        @endif

    </div>

    {{-- Notifikasi berhasil --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi gagal --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Pesan validasi --}}
    @if($errors->any())
        <div class="alert alert-danger">

            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    {{-- Informasi khusus Admin --}}
    @if($role === 'admin')

        <div class="alert alert-info">

            <i class="bi bi-info-circle"></i>

            Administrator hanya memantau konsultasi.
            Respons dan rekomendasi diberikan oleh Nailist
            yang dipilih Customer.

        </div>

    @endif

    {{-- Tabel konsultasi --}}
    <div class="card shadow-sm">

        <div class="card-body">

            @if($data->isEmpty())

                <div class="text-center py-5">

                    <i class="bi bi-chat-dots fs-1 text-muted"></i>

                    <h5 class="mt-3">
                        Belum Ada Konsultasi
                    </h5>

                    <p class="text-muted mb-3">

                        @if($role === 'customer')
                            Kamu belum pernah mengajukan konsultasi.
                        @elseif($role === 'nailist')
                            Belum ada konsultasi yang ditugaskan kepadamu.
                        @else
                            Data konsultasi belum tersedia.
                        @endif

                    </p>

                    @if($role === 'customer')

                        <a href="{{ route('konsultasi.create') }}"
                           class="btn btn-primary">

                            Ajukan Konsultasi

                        </a>

                    @endif

                </div>

            @else

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">

                            <tr>
                                <th>No.</th>

                                @if($role !== 'customer')
                                    <th>Customer</th>
                                @endif

                                @if($role !== 'nailist')
                                    <th>Nailist</th>
                                @endif

                                <th>Kategori</th>
                                <th>Budget</th>
                                <th>Rekomendasi Layanan</th>
                                <th>Status</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Aksi</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach($data as $item)

                                <tr>

                                    {{-- Nomor urut --}}
                                    <td>
                                        {{ $data->firstItem() + $loop->index }}
                                    </td>

                                    {{-- Nama Customer --}}
                                    @if($role !== 'customer')

                                        <td>
                                            {{ $item->user?->name ?? '-' }}
                                        </td>

                                    @endif

                                    {{-- Nama Nailist --}}
                                    @if($role !== 'nailist')

                                        <td>

                                            {{ $item->nailist?->nama_nailist ?? '-' }}

                                            @if($item->pemberiRespons)

                                                <div class="small text-muted mt-1">

                                                    Direspons oleh:
                                                    {{ $item->pemberiRespons->name }}

                                                </div>

                                            @endif

                                        </td>

                                    @endif

                                    {{-- Kategori layanan --}}
                                    <td>
                                        {{ $item->kategori?->nama_kategori ?? '-' }}
                                    </td>

                                    {{-- Budget Customer --}}
                                    <td>

                                        Rp{{ number_format($item->budget_min, 0, ',', '.') }}

                                        -

                                        Rp{{ number_format($item->budget_max, 0, ',', '.') }}

                                    </td>

                                    {{-- Rekomendasi Nailist --}}
                                    <td>

                                        @if($item->layanan)

                                            <div class="fw-semibold">
                                                {{ $item->layanan->nama_layanan }}
                                            </div>

                                            @if($item->estimasi_harga !== null)

                                                <small class="text-muted">

                                                    Estimasi:
                                                    Rp{{ number_format($item->estimasi_harga, 0, ',', '.') }}

                                                </small>

                                            @endif

                                        @else

                                            <span class="text-muted">
                                                Belum ada rekomendasi
                                            </span>

                                        @endif

                                    </td>

                                    {{-- Status konsultasi --}}
                                    <td>

                                        @switch($item->status)

                                            @case('pending')

                                                <span class="badge bg-warning text-dark">
                                                    Menunggu Respons
                                                </span>

                                                @break

                                            @case('responded')

                                                <span class="badge bg-success">
                                                    Sudah Direspons
                                                </span>

                                                @break

                                            @case('completed')

                                                <span class="badge bg-secondary">
                                                    Selesai
                                                </span>

                                                @break

                                            @default

                                                <span class="badge bg-secondary">
                                                    {{ ucfirst($item->status) }}
                                                </span>

                                        @endswitch

                                    </td>

                                    {{-- Tanggal pengajuan --}}
                                    <td>

                                        {{ $item->created_at?->format('d-m-Y H:i') ?? '-' }}

                                    </td>

                                    {{-- Tombol aksi --}}
                                    <td>

                                        @if($role === 'nailist' &&
                                            $item->status === 'pending')

                                            <a href="{{ route('konsultasi.show', $item->id) }}"
                                               class="btn btn-primary btn-sm">

                                                <i class="bi bi-chat-dots"></i>
                                                Respons

                                            </a>

                                        @else

                                            <a href="{{ route('konsultasi.show', $item->id) }}"
                                               class="btn btn-info btn-sm text-white">

                                                <i class="bi bi-eye"></i>
                                                Detail

                                            </a>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

            {{-- Pagination Bootstrap 5 --}}
            <div class="mt-3">

                {{ $data->links('pagination::bootstrap-5') }}

            </div>

        </div>

    </div>

</div>
@endsection
