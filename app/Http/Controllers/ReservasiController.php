<?php
namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\DetailReservasi;
use App\Models\Layanan;
use App\Models\Nailist;
use App\Models\JadwalNailist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservasiController extends Controller
{
    public function index(Request $request)
    {
        $role = session('user_role');

        $query = Reservasi::with([
            'user',
            'nailist',
            'jadwal'
        ])->latest();

        // Customer hanya melihat reservasi miliknya
        if ($role === 'customer') {
            $query->where(
                'user_id',
                $request->user()->id
            );
        }

        // Nailist hanya melihat reservasi yang ditugaskan
        elseif ($role === 'nailist') {

            $nailist = $request->user()->nailist;

            abort_unless(
                $nailist && $nailist->status_aktif,
                403,
                'Akses ditolak.'
            );

            $query->where(
                'nailist_id',
                $nailist->id
            );
        }

        // Admin dapat melihat semua reservasi
        elseif ($role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $data = $query->paginate(10);

        return view('reservasi.index', [
            'data' => $data,
            'role' => $role,
        ]);
    }

    public function create(Request $request)
    {
        $paket = Layanan::with('kategori')
            ->where('status_aktif', true)
            ->whereHas('kategori', function ($q) {
                $q->whereIn('kode_kategori', [
                    'press_on',
                    'kuku_asli'
                ]);
            })
            ->orderBy('nama_layanan')
            ->get();

        $tambahan = Layanan::with('kategori')
            ->where('status_aktif', true)
            ->whereHas('kategori', function ($q) {
                $q->whereIn('kode_kategori', [
                    'manicure',
                    'pedicure',
                    'add_ons'
                ]);
            })
            ->orderBy('nama_layanan')
            ->get();

        $nailist = Nailist::where('status_aktif', true)
            ->orderBy('nama_nailist')
            ->get();

        $jadwal = JadwalNailist::with('nailist')
            ->where('status', 'tersedia')
            ->where('mulai', '>', now())
            ->whereIn('nailist_id', $nailist->pluck('id'))
            ->whereNotIn(
                'id',
                Reservasi::whereNotIn('status', [
                    'rejected',
                    'cancelled'
                ])->select('jadwal_id')
            )
            ->orderBy('mulai')
            ->get();

        $pilihan = $request->integer('layanan_id');

        return view('reservasi.create', [
            'paket' => $paket,
            'tambahan' => $tambahan,
            'nailist' => $nailist,
            'jadwal' => $jadwal,
            'pilihan' => $pilihan,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'layanan_id' => 'required|integer|exists:layanan,id',
            'tambahan' => 'nullable|array|max:10',
            'tambahan.*' => 'required|integer|distinct|exists:layanan,id',
            'nailist_id' => 'required|integer|exists:nailist,id',
            'jadwal_id' => 'required|integer|exists:jadwal_nailist,id',
        ], [
            'layanan_id.required' => 'Pilih paket utama.',
            'nailist_id.required' => 'Pilih nailist.',
            'jadwal_id.required' => 'Pilih jadwal reservasi.',
            'tambahan.*.distinct' => 'Layanan tambahan tidak boleh dipilih dua kali.',
        ]);

        $reservasi = DB::transaction(function () use ($data, $request) {

            $nailist = Nailist::lockForUpdate()
                ->findOrFail($data['nailist_id']);

            $jadwal = JadwalNailist::lockForUpdate()
                ->findOrFail($data['jadwal_id']);

            if (
                !$nailist->status_aktif ||
                $jadwal->nailist_id != $nailist->id ||
                $jadwal->status !== 'tersedia' ||
                $jadwal->mulai->lte(now())
            ) {
                throw ValidationException::withMessages([
                    'jadwal_id' => 'Jadwal tidak tersedia.'
                ]);
            }

            $sudahDipesan = Reservasi::where(
                'jadwal_id',
                $jadwal->id
            )->whereNotIn('status', [
                'rejected',
                'cancelled'
            ])->exists();

            if ($sudahDipesan) {
                throw ValidationException::withMessages([
                    'jadwal_id' => 'Jadwal sudah dipesan Customer lain.'
                ]);
            }

            $idPaket = (int) $data['layanan_id'];

            $idTambahan = array_map(
                'intval',
                $data['tambahan'] ?? []
            );

            if (in_array($idPaket, $idTambahan, true)) {
                throw ValidationException::withMessages([
                    'tambahan' => 'Paket utama tidak boleh dipilih sebagai tambahan.'
                ]);
            }

            $ids = array_merge(
                [$idPaket],
                $idTambahan
            );

            $layanan = Layanan::with('kategori')
                ->whereIn('id', $ids)
                ->where('status_aktif', true)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($layanan->count() !== count($ids)) {
                throw ValidationException::withMessages([
                    'layanan_id' => 'Ada layanan yang tidak aktif atau tidak valid.'
                ]);
            }

            foreach ($layanan as $l) {

                $kode = $l->kategori->kode_kategori;

                if (
                    $l->id == $idPaket &&
                    !in_array($kode, [
                        'press_on',
                        'kuku_asli'
                    ])
                ) {
                    throw ValidationException::withMessages([
                        'layanan_id' => 'Paket utama tidak sesuai.'
                    ]);
                }

                if (
                    $l->id != $idPaket &&
                    !in_array($kode, [
                        'manicure',
                        'pedicure',
                        'add_ons'
                    ])
                ) {
                    throw ValidationException::withMessages([
                        'tambahan' => 'Layanan tambahan tidak sesuai.'
                    ]);
                }
            }

            $totalHarga = $layanan->sum('harga');
            $totalDurasi = $layanan->sum('durasi');

            if (
                $jadwal->mulai->copy()
                    ->addMinutes($totalDurasi)
                    ->gt($jadwal->selesai)
            ) {
                throw ValidationException::withMessages([
                    'jadwal_id' => 'Durasi layanan melebihi waktu jadwal.'
                ]);
            }

            // Menyimpan header reservasi
            $reservasi = Reservasi::create([
                'user_id' => $request->user()->id,
                'nailist_id' => $nailist->id,
                'jadwal_id' => $jadwal->id,
                'total_harga' => $totalHarga,
                'total_durasi' => $totalDurasi,
                'status' => 'pending',
                'status_pembayaran' => 'belum_bayar',
                'total_dibayar' => 0,
            ]);

            // Menyimpan detail layanan
            foreach ($layanan as $l) {
                DetailReservasi::create([
                    'reservasi_id' => $reservasi->id,
                    'layanan_id' => $l->id,
                    'harga' => $l->harga,
                    'durasi' => $l->durasi,
                    'jumlah' => 1,
                    'subtotal' => $l->harga,
                ]);
            }

            return $reservasi;
        });

        return redirect()
            ->route('pembayaran.dp', $reservasi->id)
            ->with(
                'success',
                'Reservasi berhasil dibuat. Silakan lakukan pembayaran DP sebesar 50%.'
            );
    }

    public function show(Request $request, string $id)
    {
        $role = session('user_role');

        $reservasi = Reservasi::with([
            'user',
            'nailist',
            'jadwal',
            'detail.layanan'
        ])->findOrFail($id);

        // Customer hanya dapat melihat reservasi miliknya
        if ($role === 'customer') {

            if ($reservasi->user_id != $request->user()->id) {
                abort(403, 'Akses ditolak.');
            }
        }

        // Nailist hanya dapat melihat reservasi yang ditugaskan
        elseif ($role === 'nailist') {

            $nailist = $request->user()->nailist;

            if (
                !$nailist ||
                !$nailist->status_aktif ||
                $reservasi->nailist_id != $nailist->id
            ) {
                abort(403, 'Akses ditolak.');
            }
        }

        // Admin dapat melihat semua detail reservasi
        elseif ($role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        return view('reservasi.show', [
            'reservasi' => $reservasi,
            'role' => $role,
        ]);
    }
}