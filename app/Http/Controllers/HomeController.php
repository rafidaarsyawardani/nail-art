<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Layanan;
use App\Models\KategoriLayanan;
use App\Models\Nailist;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $role = session('user_role');

        // Dashboard Admin
        if ($role === 'admin') {

            $totalReservasi = Reservasi::count();

            // Jumlah reservasi berdasarkan status
            $statusReservasi = [
                'pending' => Reservasi::where('status', 'pending')->count(),
                'confirmed' => Reservasi::where('status', 'confirmed')->count(),
                'in_progress' => Reservasi::where('status', 'in_progress')->count(),
                'completed' => Reservasi::where('status', 'completed')->count(),
                'rejected' => Reservasi::where('status', 'rejected')->count(),
                'cancelled' => Reservasi::where('status', 'cancelled')->count(),
            ];

            $menungguKonfirmasi = $statusReservasi['pending'];

            $reservasiSelesai = $statusReservasi['completed'];

            $nailistAktif = Nailist::where(
                'status_aktif', true
            )->count();

            $totalLayanan = Layanan::where(
                'status_aktif', true
            )->count();

            $totalKategori = KategoriLayanan::count();

            $reservasiTerbaru = Reservasi::with([
                'user',
                'nailist',
                'jadwal'
            ])
                ->latest()
                ->limit(5)
                ->get();

            return view('dashboard.admin', compact(
                'totalReservasi',
                'menungguKonfirmasi',
                'reservasiSelesai',
                'nailistAktif',
                'totalLayanan',
                'totalKategori',
                'reservasiTerbaru',
                'statusReservasi'
            ));
        }

        // Dashboard Customer
        if ($role === 'customer') {

            $userId = $request->user()->id;

            $totalReservasi = Reservasi::where(
                'user_id', $userId
            )->count();

            $menungguKonfirmasi = Reservasi::where(
                'user_id', $userId
            )->where('status', 'pending')->count();

            $reservasiSelesai = Reservasi::where(
                'user_id', $userId
            )->where('status', 'completed')->count();

            $reservasiTerbaru = Reservasi::with([
                'nailist',
                'jadwal'
            ])
                ->where('user_id', $userId)
                ->latest()
                ->limit(5)
                ->get();

            return view('dashboard.customer', compact(
                'totalReservasi',
                'menungguKonfirmasi',
                'reservasiSelesai',
                'reservasiTerbaru'
            ));
        }

        // Dashboard Nailist
        if ($role === 'nailist') {

            $nailist = $request->user()->nailist;

            abort_unless(
                $nailist && $nailist->status_aktif,
                403,
                'Akses ditolak.'
            );

            $nailistId = $nailist->id;

            $totalReservasi = Reservasi::where(
                'nailist_id', $nailistId
            )->count();

            $menungguKonfirmasi = Reservasi::where(
                'nailist_id', $nailistId
            )->where('status', 'pending')->count();

            $reservasiSelesai = Reservasi::where(
                'nailist_id', $nailistId
            )->where('status', 'completed')->count();

            $reservasiTerbaru = Reservasi::with([
                'user',
                'jadwal'
            ])
                ->where('nailist_id', $nailistId)
                ->latest()
                ->limit(5)
                ->get();

            return view('dashboard.nailist', compact(
                'nailist',
                'totalReservasi',
                'menungguKonfirmasi',
                'reservasiSelesai',
                'reservasiTerbaru'
            ));
        }

        abort(403, 'Akses ditolak.');
    }
}
