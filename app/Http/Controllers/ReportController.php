<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function layananTerlaris()
    {
        $layananTerlaris = DB::table('detail_reservasi')
            ->join('reservasi', 'detail_reservasi.reservasi_id', '=', 'reservasi.id')
            ->join('layanan', 'detail_reservasi.layanan_id', '=', 'layanan.id')
            ->join('kategori_layanan', 'layanan.kategori_id', '=', 'kategori_layanan.id')
            ->select(
                'layanan.id',
                'layanan.nama_layanan',
                'kategori_layanan.nama_kategori',
                DB::raw('SUM(detail_reservasi.jumlah) as total_terjual'),
                DB::raw('SUM(detail_reservasi.subtotal) as total_pendapatan')
            )
            ->whereNotIn('reservasi.status', ['rejected', 'cancelled'])
            ->groupBy(
                'layanan.id',
                'layanan.nama_layanan',
                'kategori_layanan.nama_kategori'
            )
            ->orderByDesc('total_terjual')
            ->get();

        return view('reports.layanan-terlaris', compact('layananTerlaris'));
    }
}
