
@extends('layouts.app')

@section('title', 'Detail Reservasi')

@section('content')

<div class="container py-4">

    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">

            {{-- Judul halaman --}}
            <div class="mb-4">
                <h2 class="mb-2">Detail Reservasi</h2>
                <p class="text-muted mb-0">
                    Berikut informasi lengkap reservasi dan layanan Anda.
                </p>
            </div>

            {{-- Notifikasi --}}
            @if(session('success'))
                <div class="alert alert-success mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Informasi reservasi --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">

                    <h5 class="fw-semibold mb-4">
                        Informasi Reservasi
                    </h5>

                    <div class="row g-4">

                        <div class="col-md-6">

                            <div class="mb-3">
                                <div class="text-muted small mb-1">
                                    Customer
                                </div>
                                <div class="fw-medium">
                                    {{ $reservasi->user->name }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="text-muted small mb-1">
                                    Nailist
                                </div>
                                <div class="fw-medium">
                                    {{ $reservasi->nailist->nama_nailist }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="text-muted small mb-1">
                                    Tanggal Reservasi
                                </div>
                                <div class="fw-medium">
                                    {{ $reservasi->jadwal->mulai->format('d/m/Y') }}
                                </div>
                            </div>

                            <div>
                                <div class="text-muted small mb-1">
                                    Waktu Reservasi
                                </div>
                                <div class="fw-medium">
                                    {{ $reservasi->jadwal->mulai->format('H:i') }}
                                    -
                                    {{ $reservasi->jadwal->selesai->format('H:i') }}
                                    WIB
                                </div>
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="mb-3">
                                <div class="text-muted small mb-1">
                                    Status Reservasi
                                </div>

                                @switch($reservasi->status)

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

                                    @case('rejected')
                                        <span class="badge bg-danger">
                                            Ditolak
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

                                    @case('cancelled')
                                        <span class="badge bg-secondary">
                                            Dibatalkan
                                        </span>
                                        @break

                                    @default
                                        {{ $reservasi->status }}

                                @endswitch
                            </div>

                            <div class="mb-3">
                                <div class="text-muted small mb-1">
                                    Status Pembayaran
                                </div>
                                <div class="fw-medium">
                                    {{ ucfirst(str_replace(
                                        '_',
                                        ' ',
                                        $reservasi->status_pembayaran
                                    )) }}
                                </div>
                            </div>

                            <div>
                                <div class="text-muted small mb-1">
                                    Tanggal Pemesanan
                                </div>
                                <div class="fw-medium">
                                    {{ $reservasi->created_at->format('d/m/Y H:i') }}
                                </div>
                            </div>

                        </div>

                    </div>

                </div>
            </div>

            {{-- Rincian layanan --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">

                    <h5 class="fw-semibold mb-4">
                        Rincian Layanan
                    </h5>

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th>Layanan</th>
                                    <th>Harga</th>
                                    <th>Durasi</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($reservasi->detail as $d)

                                    <tr>
                                        <td>
                                            {{ $d->layanan->nama_layanan }}
                                        </td>

                                        <td>
                                            Rp{{ number_format($d->harga, 0, ',', '.') }}
                                        </td>

                                        <td>
                                            {{ $d->durasi }} menit
                                        </td>

                                        <td>
                                            {{ $d->jumlah }}
                                        </td>

                                        <td>
                                            Rp{{ number_format($d->subtotal, 0, ',', '.') }}
                                        </td>
                                    </tr>

                                @endforeach

                            </tbody>

                            <tfoot class="table-light">

                                <tr>
                                    <th colspan="4">
                                        Total Harga
                                    </th>
                                    <th class="text-primary">
                                        Rp{{ number_format($reservasi->total_harga, 0, ',', '.') }}
                                    </th>
                                </tr>

                                <tr>
                                    <th colspan="4">
                                        Total Durasi
                                    </th>
                                    <th>
                                        {{ $reservasi->total_durasi }} menit
                                    </th>
                                </tr>

                            </tfoot>

                        </table>

                    </div>

                </div>
            </div>

            {{-- Informasi konfirmasi --}}
            @if($reservasi->waktu_konfirmasi)

                <div class="card shadow-sm mb-4">
                    <div class="card-body p-4">

                        <h5 class="fw-semibold mb-4">
                            Informasi Konfirmasi
                        </h5>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <div class="text-muted small mb-1">
                                    Diproses Oleh
                                </div>
                                <div>
                                    {{ $reservasi->konfirmator?->name ?? '-' }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="text-muted small mb-1">
                                    Waktu Konfirmasi
                                </div>
                                <div>
                                    {{ $reservasi->waktu_konfirmasi->format('d/m/Y H:i') }}
                                </div>
                            </div>

                            @if($reservasi->alasan_penolakan)
                                <div class="col-12">
                                    <div class="text-muted small mb-1">
                                        Alasan Penolakan
                                    </div>
                                    <div>
                                        {{ $reservasi->alasan_penolakan }}
                                    </div>
                                </div>
                            @endif

                            @if($reservasi->waktu_perubahan_status)

                                <div class="col-md-6">
                                    <div class="text-muted small mb-1">
                                        Status Terakhir Diubah Oleh
                                    </div>
                                    <div>
                                        {{ $reservasi->pengubahStatus?->name ?? '-' }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="text-muted small mb-1">
                                        Terakhir Diperbarui
                                    </div>
                                    <div>
                                        {{ $reservasi->waktu_perubahan_status->format('d/m/Y H:i') }}
                                    </div>
                                </div>

                            @endif

                        </div>

                    </div>
                </div>

            @endif

            {{-- Aksi khusus Admin --}}
            @if($role === 'admin')

                @if(in_array($reservasi->status, [
                    'pending',
                    'confirmed',
                    'in_progress'
                ]))

                    <div class="card shadow-sm mb-4">
                        <div class="card-body p-4">

                            <h5 class="fw-semibold mb-3">
                                Tindakan Reservasi
                            </h5>

                            @if($reservasi->status === 'pending')

                                <p class="text-muted">
                                    Periksa informasi dan jadwal reservasi
                                    sebelum memberikan konfirmasi.
                                </p>

                                <div class="d-flex flex-wrap gap-2">

                                    <form action="{{ route('reservasi.konfirmasi', $reservasi->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-success"
                                                onclick="return confirm('Konfirmasi reservasi ini?')">
                                            Konfirmasi
                                        </button>
                                    </form>

                                    <button type="button"
                                            class="btn btn-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalTolak">
                                        Tolak
                                    </button>

                                </div>

                            @elseif($reservasi->status === 'confirmed')

                                <p class="text-muted">
                                    Reservasi telah dikonfirmasi.
                                    Perbarui status ketika pengerjaan dimulai.
                                </p>

                                <form action="{{ route('reservasi.mulai', $reservasi->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn btn-primary"
                                            onclick="return confirm('Mulai pengerjaan reservasi ini?')">
                                        Mulai Pengerjaan
                                    </button>
                                </form>

                            @elseif($reservasi->status === 'in_progress')

                                <p class="text-muted">
                                    Layanan sedang dikerjakan.
                                    Selesaikan reservasi setelah pengerjaan selesai.
                                </p>

                                <form action="{{ route('reservasi.selesai', $reservasi->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn btn-success"
                                            onclick="return confirm('Selesaikan pengerjaan reservasi ini?')">
                                        Selesaikan Pengerjaan
                                    </button>
                                </form>

                            @endif

                        </div>
                    </div>

                @endif

            @endif

            {{-- Informasi khusus Customer --}}
            @if($role === 'customer')

                @switch($reservasi->status)

                    @case('pending')
                        <div class="alert alert-info mb-4">
                            Reservasi telah diajukan.
                            Silakan menunggu konfirmasi dari Admin.
                        </div>
                        @break

                    @case('confirmed')
                        <div class="alert alert-success mb-4">
                            Reservasi telah dikonfirmasi.
                            Silakan datang sesuai jadwal yang ditentukan.
                        </div>
                        @break

                    @case('rejected')
                        <div class="alert alert-danger mb-4">
                            Mohon maaf, reservasi Anda ditolak.
                            Silakan periksa alasan penolakan.
                        </div>
                        @break

                    @case('in_progress')
                        <div class="alert alert-info mb-4">
                            Layanan Anda sedang dalam pengerjaan.
                        </div>
                        @break

                    @case('completed')
                        <div class="alert alert-success mb-4">
                            Pengerjaan layanan telah selesai.
                            Terima kasih telah menggunakan layanan kami.
                        </div>
                        @break

                    @case('cancelled')
                        <div class="alert alert-secondary mb-4">
                            Reservasi telah dibatalkan.
                        </div>
                        @break

                @endswitch

            @endif

            {{-- Informasi khusus Nailist --}}
            @if($role === 'nailist')

                @switch($reservasi->status)

                    @case('pending')
                        <div class="alert alert-warning mb-4">
                            Reservasi ini masih menunggu konfirmasi Admin.
                        </div>
                        @break

                    @case('confirmed')
                        <div class="alert alert-success mb-4">
                            Reservasi telah dikonfirmasi.
                            Persiapkan layanan sesuai jadwal dan rincian reservasi.
                        </div>
                        @break

                    @case('in_progress')
                        <div class="alert alert-info mb-4">
                            Reservasi sedang dalam proses pengerjaan.
                        </div>
                        @break

                    @case('completed')
                        <div class="alert alert-success mb-4">
                            Pengerjaan reservasi telah selesai.
                        </div>
                        @break

                    @case('rejected')
                        <div class="alert alert-danger mb-4">
                            Reservasi ini telah ditolak oleh Admin.
                        </div>
                        @break

                    @case('cancelled')
                        <div class="alert alert-secondary mb-4">
                            Reservasi ini telah dibatalkan.
                        </div>
                        @break

                @endswitch

            @endif

            {{-- Tombol kembali --}}
            <div class="d-flex justify-content-start mt-4">

                <a href="{{ route(
                    $role === 'nailist'
                        ? 'nailist.reservasi.index'
                        : 'reservasi.index'
                ) }}"
                   class="btn btn-secondary px-4">
                    Kembali
                </a>

            </div>

        </div>
    </div>

</div>

{{-- Modal penolakan reservasi --}}
@if($role === 'admin' && $reservasi->status === 'pending')

    <div class="modal fade"
         id="modalTolak"
         tabindex="-1"
         aria-labelledby="modalTolakLabel"
         aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <form action="{{ route('reservasi.tolak', $reservasi->id) }}"
                      method="POST">

                    @csrf
                    @method('PATCH')

                    <div class="modal-header">

                        <h5 class="modal-title" id="modalTolakLabel">
                            Tolak Reservasi
                        </h5>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="modal">
                        </button>

                    </div>

                    <div class="modal-body">

                        <label for="alasan_penolakan"
                               class="form-label">
                            Alasan Penolakan
                            <span class="text-danger">*</span>
                        </label>

                        <textarea name="alasan_penolakan"
                                  id="alasan_penolakan"
                                  class="form-control"
                                  rows="4"
                                  minlength="5"
                                  maxlength="500"
                                  placeholder="Masukkan alasan penolakan reservasi"
                                  required>{{ old('alasan_penolakan') }}</textarea>

                        <small class="text-muted">
                            Alasan penolakan akan ditampilkan kepada customer.
                        </small>

                    </div>

                    <div class="modal-footer">

                        <button type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit"
                                class="btn btn-danger">
                            Tolak Reservasi
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endif

@endsection
