@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Daftar Konsultasi Nail Art</h3>
            <p class="text-muted mb-0">
                @if ($role === 'customer')
                    Riwayat konsultasi yang pernah kamu ajukan.
                @elseif ($role === 'nailist')
                    Daftar konsultasi dari Customer yang ditugaskan kepadamu.
                @else
                    Pemantauan seluruh konsultasi Customer dan Nailist.
                @endif
            </p>
        </div>

        @if ($role === 'customer')
            <a href="{{ route('konsultasi.create') }}"
               class="btn btn-primary">
                Ajukan Konsultasi
            </a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            @if ($data->isEmpty())
                <div class="text-center py-5">
                    <h5>Belum Ada Konsultasi</h5>
                    <p class="text-muted mb-0">
                        Data konsultasi belum tersedia.
                    </p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No.</th>

                                @if ($role !== 'customer')
                                    <th>Customer</th>
                                @endif

                                @if ($role !== 'nailist')
                                    <th>Nailist</th>
                                @endif

                                <th>Kategori</th>
                                <th>Budget</th>
                                <th>Status</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($data as $index => $item)
                                <tr>
                                    <td>
                                        {{ $data->firstItem() + $index }}
                                    </td>

                                    @if ($role !== 'customer')
                                        <td>
                                            {{ $item->user->name ?? '-' }}
                                        </td>
                                    @endif

                                    @if ($role !== 'nailist')
                                        <td>
                                            {{ $item->nailist->nama_nailist ?? '-' }}
                                        </td>
                                    @endif

                                    <td>
                                        {{ $item->kategori->nama_kategori ?? '-' }}
                                    </td>

                                    <td>
                                        Rp{{ number_format($item->budget_min, 0, ',', '.') }}
                                        -
                                        Rp{{ number_format($item->budget_max, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        @if ($item->status === 'pending')
                                            <span class="badge bg-warning text-dark">
                                                Menunggu Respons
                                            </span>
                                        @elseif ($item->status === 'responded')
                                            <span class="badge bg-success">
                                                Sudah Direspons
                                            </span>
                                        @elseif ($item->status === 'completed')
                                            <span class="badge bg-secondary">
                                                Selesai
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $item->created_at->format('d-m-Y H:i') }}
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

                <div class="mt-3">
                    {{ $data->links() }}
                </div>
            @endif

        </div>
    </div>

</div>
@endsection
