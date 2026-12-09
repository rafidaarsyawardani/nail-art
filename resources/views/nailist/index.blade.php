@extends('layouts.app')

@section('title', 'Data Master Nailist')

@section('content')
<div class="container">

    <div class="text-center mb-4">
        <h2>Data Master Nailist</h2>
        <p class="text-muted">
            Kelola data nailist, spesialisasi, dan akun login.
        </p>
    </div>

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

    <div class="mb-3">
        <a href="{{ route('nailist.create') }}"
           class="btn btn-primary">
            + Tambah Nailist
        </a>
    </div>

    {{-- Pencarian nailist --}}
    <form action="{{ route('nailist.index') }}"
          method="GET"
          class="row g-2 mb-4">

        <div class="col-md-8">
            <input type="text"
                   name="cari"
                   value="{{ $cari }}"
                   class="form-control"
                   maxlength="100"
                   placeholder="Cari nama atau spesialisasi nailist...">
        </div>

        <div class="col-md-2">
            <button type="submit"
                    class="btn btn-dark w-100">
                Cari
            </button>
        </div>

        <div class="col-md-2">
            <a href="{{ route('nailist.index') }}"
               class="btn btn-outline-secondary w-100">
                Reset
            </a>
        </div>

        @error('cari')
            <div class="text-danger small">
                {{ $message }}
            </div>
        @enderror

    </form>

    {{-- Tabel data nailist --}}
    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Nailist</th>
                            <th>Spesialisasi</th>
                            <th>Email</th>
                            <th>Status Nailist</th>
                            <th>Status Akun</th>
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
                                    {{ $item->nama_nailist }}
                                </td>

                                <td>
                                    {{ $item->spesialisasi ?? '-' }}
                                </td>

                                {{-- Email akun login --}}
                                <td>
                                    {{ $item->user?->email ?? '-' }}
                                </td>

                                {{-- Status master nailist --}}
                                <td>
                                    @if($item->status_aktif)
                                        <span class="badge bg-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                {{-- Status akun login --}}
                                <td>
                                    @if(!$item->user)

                                        <span class="badge bg-warning text-dark">
                                            Belum Terhubung
                                        </span>

                                    @elseif($item->user->userRole?->role?->nama_role !== 'nailist')

                                        <span class="badge bg-danger">
                                            Role Tidak Sesuai
                                        </span>

                                    @elseif($item->status_aktif)

                                        <span class="badge bg-success">
                                            Aktif
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            Nonaktif
                                        </span>

                                    @endif
                                </td>

                                {{-- Tombol aksi --}}
                                <td>
                                    <div class="d-flex flex-wrap gap-2">

                                        <a href="{{ route('nailist.show', $item->id) }}"
                                           class="btn btn-info btn-sm">
                                            Detail
                                        </a>

                                        <a href="{{ route('nailist.edit', $item->id) }}"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('nailist.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus nailist beserta akun loginnya?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7"
                                    class="text-center text-muted">
                                    Data nailist tidak ditemukan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $data->links('pagination::bootstrap-5') }}
    </div>

</div>
@endsection
