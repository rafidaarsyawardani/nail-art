<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function layananTerlaris(Request $request)
    {
        // Validasi filter tanggal
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        // Default periode: awal bulan sampai hari ini
        $tanggalMulai = $request->tanggal_mulai
            ?? now()->startOfMonth()->toDateString();

        $tanggalAkhir = $request->tanggal_akhir
            ?? now()->toDateString();

        // Ringkasan seluruh reservasi dalam periode
        $ringkasan = DB::table('reservasi')
            ->whereDate('created_at', '>=', $tanggalMulai)
            ->whereDate('created_at', '<=', $tanggalAkhir)
            ->selectRaw('COUNT(*) as total_reservasi')
            ->selectRaw("
                SUM(
                    CASE
                        WHEN status NOT IN ('rejected', 'cancelled')
                        THEN total_harga
                        ELSE 0
                    END
                ) as total_nilai_transaksi
            ")
            ->selectRaw('SUM(total_dibayar) as total_dibayar')
            ->first();

        // Grafik nilai reservasi harian
        $grafik = DB::table('reservasi')
            ->selectRaw('DATE(created_at) as tanggal')
            ->selectRaw('SUM(total_harga) as total_pendapatan')
            ->whereDate('created_at', '>=', $tanggalMulai)
            ->whereDate('created_at', '<=', $tanggalAkhir)
            ->whereNotIn('status', ['rejected', 'cancelled'])
            ->groupByRaw('DATE(created_at)')
            ->orderBy('tanggal')
            ->get();

        $nilaiMaksimumGrafik = max(
            1,
            (float) $grafik->max('total_pendapatan')
        );

        // Lima layanan terlaris
        $layananTerlaris = DB::table('detail_reservasi')
            ->join(
                'reservasi',
                'detail_reservasi.reservasi_id',
                '=',
                'reservasi.id'
            )
            ->join(
                'layanan',
                'detail_reservasi.layanan_id',
                '=',
                'layanan.id'
            )
            ->join(
                'kategori_layanan',
                'layanan.kategori_id',
                '=',
                'kategori_layanan.id'
            )
            ->select(
                'layanan.id',
                'layanan.nama_layanan',
                'kategori_layanan.nama_kategori'
            )
            ->selectRaw('SUM(detail_reservasi.jumlah) as total_terjual')
            ->selectRaw('SUM(detail_reservasi.subtotal) as total_nilai_layanan')
            ->whereDate('reservasi.created_at', '>=', $tanggalMulai)
            ->whereDate('reservasi.created_at', '<=', $tanggalAkhir)
            ->whereNotIn('reservasi.status', ['rejected', 'cancelled'])
            ->groupBy(
                'layanan.id',
                'layanan.nama_layanan',
                'kategori_layanan.nama_kategori'
            )
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        // Seluruh transaksi dalam periode, termasuk semua status
        $transaksi = DB::table('reservasi')
            ->leftJoin('users', 'reservasi.user_id', '=', 'users.id')
            ->leftJoin('nailist', 'reservasi.nailist_id', '=', 'nailist.id')
            ->select(
                'reservasi.id',
                'reservasi.created_at',
                'reservasi.total_harga',
                'reservasi.total_dibayar',
                'reservasi.status',
                'reservasi.status_pembayaran',
                'users.name as nama_customer',
                'nailist.nama_nailist'
            )
            ->whereDate('reservasi.created_at', '>=', $tanggalMulai)
            ->whereDate('reservasi.created_at', '<=', $tanggalAkhir)
            ->orderByDesc('reservasi.created_at')
            ->get();

        
        // Total pembatalan yang disetujui dalam periode
        $totalPembatalan = DB::table('pembatalan')
            ->where('status', 'approved')
            ->whereDate('created_at', '>=', $tanggalMulai)
            ->whereDate('created_at', '<=', $tanggalAkhir)
            ->count();

        // Total konsultasi dalam periode
        $totalKonsultasi = DB::table('konsultasis')
            ->whereDate('created_at', '>=', $tanggalMulai)
            ->whereDate('created_at', '<=', $tanggalAkhir)
            ->count();
            
        return view('reports.layanan-terlaris', compact(
            'tanggalMulai',
            'tanggalAkhir',
            'ringkasan',
            'grafik',
            'nilaiMaksimumGrafik',
            'layananTerlaris',
            'transaksi',
            'totalPembatalan',
            'totalKonsultasi'
        ));
    }
}
