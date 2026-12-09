@extends('layouts.app')

@section('title', 'Jadwal Nailist')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="mb-4">
        <h2>Jadwal Nailist</h2>
        <p class="text-muted">
            Kelola jadwal dan ketersediaan nailist.
        </p>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">

        <div class="card-body p-4">

            {{-- Tombol tambah dan filter --}}
            <div class="d-flex flex-wrap
                        justify-content-between
                        align-items-center gap-3 mb-4">

                <a href="{{ route('jadwal-nailist.create') }}"
                   class="btn btn-primary">

                    <i class="bi bi-plus-lg me-1"></i>
                    Tambah Jadwal

                </a>

                <form action="{{ route('jadwal-nailist.index') }}"
                      method="GET"
                      class="d-flex flex-wrap gap-2">

                    {{-- Mempertahankan urutan tanggal --}}
                    <input type="hidden"
                           name="sort"
                           value="{{ $sort }}">

                    <select name="nailist_id"
                            class="form-select w-auto">

                        <option value="">
                            Semua Nailist
                        </option>

                        @foreach($nailist as $n)
                            <option value="{{ $n->id }}"
                                @selected(request('nailist_id') == $n->id)>

                                {{ $n->nama_nailist }}

                            </option>
                        @endforeach

                    </select>

                    <button type="submit"
                            class="btn btn-dark">
                        Filter
                    </button>

                    <a href="{{ route('jadwal-nailist.index') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>

                </form>

            </div>

            {{-- Tabel jadwal --}}
            <div class="table-responsive">

                <table class="table table-bordered align-middle text-center">

                    <thead class="table-light">

                        <tr>
                            <th>No.</th>
                            <th>Nailist</th>

                            {{-- Pengurutan tanggal --}}
                            <th aria-sort="{{ $sort === 'asc'
                                ? 'ascending'
                                : 'descending' }}">

                                <a href="{{ route('jadwal-nailist.index', [
                                    'nailist_id' => request('nailist_id'),
                                    'sort' => $sort === 'asc' ? 'desc' : 'asc'
                                ]) }}"
                                   class="text-dark text-decoration-none
                                          d-inline-flex align-items-center gap-2"
                                   title="Ubah urutan tanggal">

                                    Tanggal

                                    <i class="bi {{ $sort === 'asc'
                                        ? 'bi-arrow-up'
                                        : 'bi-arrow-down' }}"></i>

                                </a>

                            </th>

                            <th>Jam Mulai</th>
                            <th>Jam Selesai</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($data as $item)

                            <tr>

                                <td>
                                    {{ $data->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $item->nailist->nama_nailist }}
                                </td>

                                <td>
                                    {{ $item->mulai->format('d/m/Y') }}

                                    @if(!$item->mulai->isSameDay($item->selesai))
                                        -
                                        {{ $item->selesai->format('d/m/Y') }}
                                    @endif
                                </td>

                                <td>
                                    {{ $item->mulai->format('H:i') }}
                                </td>

                                <td>
                                    {{ $item->selesai->format('H:i') }}
                                </td>

                                <td>
                                    {{ (int) $item->mulai->diffInMinutes($item->selesai) }}
                                    menit
                                </td>

                                {{-- Status jadwal --}}
                                <td>

                                    @if($item->status === 'dipesan')

                                        <span class="badge bg-primary">
                                            Dipesan
                                        </span>

                                    @elseif($item->reservasi_aktif_count > 0)

                                        <span class="badge bg-warning text-dark">
                                            Menunggu Konfirmasi
                                        </span>

                                    @elseif($item->selesai->lte(now()))

                                        <span class="badge bg-secondary">
                                            Lewat
                                        </span>

                                    @elseif(
                                        $item->status === 'tidak_tersedia' ||
                                        !$item->nailist->status_aktif ||
                                        $item->mulai->lte(now())
                                    )

                                        <span class="badge bg-secondary">
                                            Tidak Tersedia
                                        </span>

                                    @else

                                        <span class="badge bg-success">
                                            Tersedia
                                        </span>

                                    @endif

                                </td>

                                {{-- Tombol aksi --}}
                                <td>

                                    <div class="d-flex gap-1">

                                        @if(
                                            $item->reservasi_aktif_count > 0 ||
                                            $item->status === 'dipesan'
                                        )

                                            <span class="text-muted small">
                                                <i class="bi bi-lock"></i>
                                                Terkunci
                                            </span>

                                        @else

                                            @if($item->mulai->gt(now()))

                                                <a href="{{ route('jadwal-nailist.edit', $item->id) }}"
                                                   class="btn btn-warning btn-sm">

                                                    <i class="bi bi-pencil-square"></i>
                                                    Edit

                                                </a>

                                            @endif

                                            @if($item->reservasi_count === 0)

                                                <form action="{{ route('jadwal-nailist.destroy', $item->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-danger btn-sm">

                                                        <i class="bi bi-trash"></i>
                                                        Hapus

                                                    </button>

                                                </form>

                                            @endif

                                            @if(
                                                $item->mulai->lte(now()) &&
                                                $item->reservasi_count > 0
                                            )

                                                <span class="text-muted small">
                                                    Riwayat Jadwal
                                                </span>

                                            @endif

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8"
                                    class="text-center text-muted py-4">

                                    Belum ada data jadwal nailist.

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            {{ $data->links('pagination::bootstrap-5') }}

        </div>

    </div>

</div>

@endsection
