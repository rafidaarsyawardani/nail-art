@extends('layouts.app')

@section('title', 'Detail Kategori Layanan')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="mb-4">
        <h2>Detail Kategori Layanan</h2>
        <p class="text-muted">
            Informasi kategori dan layanan yang terkait.
        </p>
    </div>

    {{-- Informasi kategori --}}
    <div class="card mb-4">

        <div class="card-body p-4">

            <h5 class="fw-semibold mb-4">
                Informasi Kategori
            </h5>

            <div class="row mb-3">
                <div class="col-md-3 text-muted">
                    Kode Kategori
                </div>
                <div class="col-md-9 fw-semibold">
                    {{ $kategori->kode_kategori }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3 text-muted">
                    Nama Kategori
                </div>
                <div class="col-md-9 fw-semibold">
                    {{ $kategori->nama_kategori }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3 text-muted">
                    Jumlah Layanan
                </div>
                <div class="col-md-9">
                    {{ $layanan->total() }} layanan
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3 text-muted">
                    Tanggal Dibuat
                </div>
                <div class="col-md-9">
                    {{ $kategori->created_at->format('d/m/Y H:i') }}
                </div>
            </div>

            <div class="row">
                <div class="col-md-3 text-muted">
                    Terakhir Diperbarui
                </div>
                <div class="col-md-9">
                    {{ $kategori->updated_at->format('d/m/Y H:i') }}
                </div>
            </div>

        </div>

    </div>

    {{-- Daftar layanan terkait --}}
    <div class="card mb-4">

        <div class="card-body p-4">

            <h5 class="fw-semibold mb-4">
                Daftar Layanan Terkait
            </h5>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Layanan</th>
                            <th>Harga</th>
                            <th>Durasi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($layanan as $item)

                            <tr>
                                <td>
                                    {{ $layanan->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $item->nama_layanan }}
                                </td>

                                <td>
                                    Rp{{ number_format($item->harga, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $item->durasi }} menit
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4"
                                    class="text-center text-muted py-4">
                                    Belum ada layanan pada kategori ini.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            {{ $layanan->links('pagination::bootstrap-5') }}

        </div>

    </div>

    {{-- Tombol kembali --}}
    <a href="{{ route('kategori-layanan.index') }}"
       class="btn btn-secondary">
        Kembali
    </a>

</div>

@endsection
