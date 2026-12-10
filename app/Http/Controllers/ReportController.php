<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ReportController extends Controller
{
    public function layananTerlaris(Request $request)
    {
        // Validasi periode laporan
        $periode = Validator::make([
            'tanggal_mulai' => $request->input('tanggal_mulai')
                ?? now()->startOfMonth()->toDateString(),

            'tanggal_akhir' => $request->input('tanggal_akhir')
                ?? now()->toDateString(),

        ], [
            'tanggal_mulai' => 'required|date_format:Y-m-d',

            'tanggal_akhir' =>
                'required|date_format:Y-m-d|after_or_equal:tanggal_mulai',

        ], [
            'tanggal_mulai.required' =>
                'Tanggal awal wajib diisi.',

            'tanggal_mulai.date_format' =>
                'Format tanggal awal tidak valid.',

            'tanggal_akhir.required' =>
                'Tanggal akhir wajib diisi.',

            'tanggal_akhir.date_format' =>
                'Format tanggal akhir tidak valid.',

            'tanggal_akhir.after_or_equal' =>
                'Tanggal akhir tidak boleh sebelum tanggal awal.',

        ])->validate();

        $tanggalMulai = $periode['tanggal_mulai'];
        $tanggalAkhir = $periode['tanggal_akhir'];

        // Ringkasan reservasi dalam periode
        $ringkasan = DB::table('reservasi')
            ->whereDate('created_at', '>=', $tanggalMulai)
            ->whereDate('created_at', '<=', $tanggalAkhir)
            ->selectRaw('COUNT(*) as total_reservasi')
            ->selectRaw("
                COALESCE(
                    SUM(
                        CASE
                            WHEN status NOT IN ('rejected', 'cancelled')
                            THEN total_harga
                            ELSE 0
                        END
                    ), 0
                ) as total_nilai_transaksi
            ")
            ->selectRaw("
                COUNT(
                    CASE
                        WHEN status = 'completed'
                        THEN 1
                    END
                ) as total_selesai
            ")
            ->first();

        // Total pembayaran yang telah diverifikasi
        $ringkasan->total_dibayar = DB::table('pembayaran')
            ->where('status', 'terverifikasi')
            ->whereDate('waktu_verifikasi', '>=', $tanggalMulai)
            ->whereDate('waktu_verifikasi', '<=', $tanggalAkhir)
            ->sum('nominal');

        // Grafik nilai reservasi harian
        $grafik = DB::table('reservasi')
            ->selectRaw('DATE(created_at) as tanggal')
            ->selectRaw('SUM(total_harga) as total_pendapatan')
            ->whereDate('created_at', '>=', $tanggalMulai)
            ->whereDate('created_at', '<=', $tanggalAkhir)
            ->whereNotIn('status', [
                'rejected',
                'cancelled',
            ])
            ->groupByRaw('DATE(created_at)')
            ->orderBy('tanggal')
            ->get();

        // Grafik penerimaan pembayaran harian
        $grafikPembayaran = DB::table('pembayaran')
            ->selectRaw('DATE(waktu_verifikasi) as tanggal')
            ->selectRaw('SUM(nominal) as total_pembayaran')
            ->where('status', 'terverifikasi')
            ->whereDate('waktu_verifikasi', '>=', $tanggalMulai)
            ->whereDate('waktu_verifikasi', '<=', $tanggalAkhir)
            ->groupByRaw('DATE(waktu_verifikasi)')
            ->orderBy('tanggal')
            ->get();

        // Nilai maksimum grafik
        $nilaiMaksimumGrafik = max(
            1,
            (float) $grafik->max('total_pendapatan'),
            (float) $grafikPembayaran->max('total_pembayaran')
        );

        // Lima layanan dengan jumlah pemesanan terbanyak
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
            ->selectRaw(
                'SUM(detail_reservasi.jumlah) as total_terjual'
            )
            ->selectRaw(
                'SUM(detail_reservasi.subtotal) as total_nilai_layanan'
            )
            ->whereDate(
                'reservasi.created_at',
                '>=',
                $tanggalMulai
            )
            ->whereDate(
                'reservasi.created_at',
                '<=',
                $tanggalAkhir
            )
            ->whereNotIn('reservasi.status', [
                'rejected',
                'cancelled',
            ])
            ->groupBy(
                'layanan.id',
                'layanan.nama_layanan',
                'kategori_layanan.nama_kategori'
            )
            ->orderByDesc('total_terjual')
            ->orderByDesc('total_nilai_layanan')
            ->orderBy('layanan.id')
            ->limit(5)
            ->get();

        // Seluruh transaksi reservasi dalam periode
        $transaksi = DB::table('reservasi')
            ->leftJoin(
                'users',
                'reservasi.user_id',
                '=',
                'users.id'
            )
            ->leftJoin(
                'nailist',
                'reservasi.nailist_id',
                '=',
                'nailist.id'
            )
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
            ->whereDate(
                'reservasi.created_at',
                '>=',
                $tanggalMulai
            )
            ->whereDate(
                'reservasi.created_at',
                '<=',
                $tanggalAkhir
            )
            ->orderByDesc('reservasi.created_at')
            ->orderByDesc('reservasi.id')
            ->paginate(10)
            ->withQueryString();

        // Pembatalan yang disetujui dalam periode
        $totalPembatalan = DB::table('pembatalan')
            ->where('status', 'approved')
            ->whereDate('confirmed_at', '>=', $tanggalMulai)
            ->whereDate('confirmed_at', '<=', $tanggalAkhir)
            ->count();

        // Konsultasi yang diajukan dalam periode
        $totalKonsultasi = DB::table('konsultasi')
            ->whereDate('created_at', '>=', $tanggalMulai)
            ->whereDate('created_at', '<=', $tanggalAkhir)
            ->count();

        return view('reports.layanan-terlaris', [
            'tanggalMulai' => $tanggalMulai,
            'tanggalAkhir' => $tanggalAkhir,
            'ringkasan' => $ringkasan,
            'grafik' => $grafik,
            'grafikPembayaran' => $grafikPembayaran,
            'nilaiMaksimumGrafik' => $nilaiMaksimumGrafik,
            'layananTerlaris' => $layananTerlaris,
            'transaksi' => $transaksi,
            'totalPembatalan' => $totalPembatalan,
            'totalKonsultasi' => $totalKonsultasi,
        ]);
    }
}
