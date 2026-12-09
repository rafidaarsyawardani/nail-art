@extends('layouts.app')

@section('title', 'Detail Nailist')

@section('content')
<div class="container">

    <div class="card shadow-sm">

        <div class="card-header">
            Detail Nailist
        </div>

        <div class="card-body">

            {{-- Informasi master Nailist --}}
            <h5 class="fw-semibold mb-3">
                Informasi Nailist
            </h5>

            <div class="table-responsive">

                <table class="table table-bordered">

                    <tr>
                        <th width="30%">Nama Nailist</th>
                        <td>{{ $nailist->nama_nailist }}</td>
                    </tr>

                    <tr>
                        <th>Spesialisasi</th>
                        <td>{{ $nailist->spesialisasi ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $nailist->deskripsi ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>
                            @if($nailist->status_aktif)
                                <span class="badge bg-success">
                                    Aktif
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Jumlah Jadwal</th>
                        <td>
                            {{ $nailist->jadwal()->count() }}
                        </td>
                    </tr>

                    <tr>
                        <th>Jumlah Reservasi</th>
                        <td>
                            {{ $nailist->reservasi()->count() }}
                        </td>
                    </tr>

                    <tr>
                        <th>Dibuat Pada</th>
                        <td>
                            {{ $nailist->created_at?->format('d-m-Y H:i') }}
                        </td>
                    </tr>

                    <tr>
                        <th>Terakhir Diubah</th>
                        <td>
                            {{ $nailist->updated_at?->format('d-m-Y H:i') }}
                        </td>
                    </tr>

                </table>

            </div>

            <hr class="my-4">

            {{-- Informasi akun login Nailist --}}
            <h5 class="fw-semibold mb-3">
                Informasi Akun Login
            </h5>

            <div class="table-responsive">

                <table class="table table-bordered">

                    <tr>
                        <th width="30%">Email</th>
                        <td>
                            {{ $nailist->user?->email ?? 'Belum memiliki akun' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Role</th>
                        <td>
                            {{ ucfirst($nailist->user?->userRole?->role?->nama_role ?? '-') }}
                        </td>
                    </tr>

                    <tr>
                        <th>Status Akun</th>
                        <td>

                            @if(!$nailist->user)

                                <span class="badge bg-warning text-dark">
                                    Belum Terhubung
                                </span>

                            @elseif($nailist->user->userRole?->role?->nama_role !== 'nailist')

                                <span class="badge bg-danger">
                                    Role Tidak Sesuai
                                </span>

                            @elseif($nailist->status_aktif)

                                <span class="badge bg-success">
                                    Aktif
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    Nonaktif
                                </span>

                            @endif

                        </td>
                    </tr>

                </table>

            </div>

            {{-- Informasi jika Nailist belum memiliki akun --}}
            @if(!$nailist->user)

                <div class="alert alert-warning">
                    Nailist ini belum memiliki akun login.
                    Silakan klik Edit untuk membuat akun Nailist.
                </div>

            @endif

            {{-- Tombol aksi --}}
            <div class="d-flex gap-2 mt-3">

                <a href="{{ route('nailist.edit', $nailist->id) }}"
                   class="btn btn-warning">
                    Edit
                </a>

                <a href="{{ route('nailist.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </div>

        </div>

    </div>

</div>
@endsection
