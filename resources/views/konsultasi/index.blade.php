@extends('layouts.app')

@section('content')
<div class="container">

    {{-- Judul Halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>
                @if (session('user_role') === 'admin')
                    Daftar Konsultasi Customer
                @else
                    Riwayat Konsultasi Saya
                @endif
            </h3>

            <p class="text-muted mb-0">
                Kelola dan lihat pengajuan konsultasi nail art.
            </p>
        </div>

        {{-- Tombol khusus Customer --}}
        @if (session('user_role') === 'customer')
            <a href="{{ route('konsultasi.create') }}"
               class="btn btn-primary">
                + Ajukan Konsultasi
            </a>
        @endif
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Daftar Konsultasi --}}
    <div class="card shadow-sm">
        <div class="card-header">
            <strong>Data Konsultasi</strong>
        </div>

        <div class="card-body">

            @if ($konsultasis->isEmpty())

                <div class="text-center py-4">
                    <h5>Belum Ada Pengajuan Konsultasi</h5>

                    <p class="text-muted">
                        Pengajuan konsultasi belum tersedia.
                    </p>

                    @if (session('user_role') === 'customer')
                        <a href="{{ route('konsultasi.create') }}"
                           class="btn btn-primary">
                            Ajukan Konsultasi Sekarang
                        </a>
                    @endif
                </div>

            @else

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>No.</th>

                                @if (session('user_role') === 'admin')
                                    <th>Customer</th>
                                @endif

                                <th>Kategori</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($konsultasis as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    @if (session('user_role') === 'admin')
                                        <td>
                                            {{ $item->user->name ?? '-' }}
                                        </td>
                                    @endif

                                    <td>
                                        {{ $item->kategori->nama_kategori ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $item->created_at->format('d-m-Y H:i') }}
                                    </td>

                                    <td>
                                        @if ($item->status === 'pending')
                                            <span class="badge bg-warning text-dark">
                                                Menunggu Respons
                                            </span>
                                        @elseif ($item->status === 'completed')
                                            <span class="badge bg-success">
                                                Selesai
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ ucfirst($item->status) }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <a href="{{ route('konsultasi.show', $item->id) }}"
                                           class="btn btn-sm btn-info text-white">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            @endif

        </div>
    </div>

</div>
@endsection
