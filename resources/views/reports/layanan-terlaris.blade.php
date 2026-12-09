@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Laporan Layanan Terlaris</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Layanan</th>
                <th>Kategori</th>
                <th>Total Terjual</th>
                <th>Nilai Layanan</th>
            </tr>
        </thead>

        <tbody>
            @forelse($layananTerlaris as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_layanan }}</td>
                    <td>{{ $item->nama_kategori }}</td>
                    <td>{{ $item->total_terjual }}</td>
                    <td>Rp{{ number_format($item->total_pendapatan, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">
                        Belum ada data layanan terjual.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
