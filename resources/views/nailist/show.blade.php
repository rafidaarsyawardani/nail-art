
@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card shadow-sm">

        <div class="card-header">
            Detail Nailist
        </div>

        <div class="card-body">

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
@endsection