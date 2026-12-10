<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\DetailReservasi;
use App\Models\Layanan;
use App\Models\Nailist;
use App\Models\JadwalNailist;
use App\Models\Konsultasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservasiController extends Controller
{
    // Daftar reservasi berdasarkan role
    public function index(Request $request)
    {
        $role = session('user_role');

        $filter = $request->validate([
            'cari' => 'nullable|string|max:100',

            'status' => 'nullable|in:pending,confirmed,in_progress,completed,rejected,cancelled',

            'status_pembayaran' => 'nullable|string|max:50',

            'tanggal' => 'nullable|date_format:Y-m-d',

            'nailist_id' => 'nullable|integer|exists:nailist,id',
        ]);

        $cari = $filter['cari'] ?? '';
        $status = $filter['status'] ?? null;
        $statusPembayaran = $filter['status_pembayaran'] ?? null;
        $tanggal = $filter['tanggal'] ?? null;
        $nailistId = $filter['nailist_id'] ?? null;

        $query = Reservasi::with([
            'user',
            'nailist',
            'jadwal',
        ]);

        // Membatasi data berdasarkan role
        if ($role === 'customer') {

            $query->where('user_id', $request->user()->id);

        } elseif ($role === 'nailist') {

            $nailist = $request->user()->nailist;

            abort_unless(
                $nailist && $nailist->status_aktif,
                403,
                'Akses ditolak.'
            );

            $query->where('nailist_id', $nailist->id);

        } elseif ($role !== 'admin') {

            abort(403, 'Akses ditolak.');
        }

        // Mengambil pilihan status pembayaran sesuai hak akses
        $daftarStatusPembayaran = (clone $query)
            ->whereNotNull('status_pembayaran')
            ->distinct()
            ->orderBy('status_pembayaran')
            ->pluck('status_pembayaran');

        // Pencarian customer dan nailist
        if ($cari !== '') {

            $query->where(function ($q) use ($cari, $role) {

                $q->whereHas('nailist', function ($n) use ($cari) {
                    $n->where(
                        'nama_nailist',
                        'ilike',
                        '%' . $cari . '%'
                    );
                });

                if (in_array($role, ['admin', 'nailist'], true)) {

                    $q->orWhereHas('user', function ($u) use ($cari) {
                        $u->where(
                            'name',
                            'ilike',
                            '%' . $cari . '%'
                        );
                    });

                }

            });
        }

        // Filter status reservasi
        if ($status !== null) {
            $query->where('status', $status);
        }

        // Filter status pembayaran
        if ($statusPembayaran !== null) {
            $query->where('status_pembayaran', $statusPembayaran);
        }

        // Filter tanggal berdasarkan jadwal reservasi
        if ($tanggal !== null) {

            $query->whereHas('jadwal', function ($q) use ($tanggal) {
                $q->whereDate('mulai', $tanggal);
            });

        }

        // Filter nailist khusus admin
        if ($role === 'admin' && $nailistId !== null) {
            $query->where('nailist_id', $nailistId);
        }

        // Pilihan nailist untuk filter admin
        $daftarNailist = collect();

        if ($role === 'admin') {

            $daftarNailist = Nailist::orderBy('nama_nailist')
                ->get();

        } else {

            $nailistId = null;

        }

        $data = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('reservasi.index', [
            'data' => $data,
            'role' => $role,
            'cari' => $cari,
            'status' => $status,
            'statusPembayaran' => $statusPembayaran,
            'tanggal' => $tanggal,
            'nailistId' => $nailistId,
            'daftarNailist' => $daftarNailist,
            'daftarStatusPembayaran' => $daftarStatusPembayaran,
        ]);
    }

    // Menampilkan form reservasi
    public function create(Request $request)
    {
        $request->validate([
            'konsultasi_id' => 'nullable|integer|min:1',
        ]);

        $konsultasi = null;

        // Memeriksa apakah reservasi berasal dari konsultasi
        if ($request->filled('konsultasi_id')) {

            $konsultasi = Konsultasi::with([
                'nailist',
                'layanan',
                'pemberiRespons'
            ])->findOrFail(
                $request->integer('konsultasi_id')
            );

            // Konsultasi harus milik Customer yang login
            abort_unless(
                $konsultasi->user_id == $request->user()->id,
                403,
                'Akses ditolak.'
            );

            // Konsultasi harus sudah mendapatkan respons
            if (!in_array($konsultasi->status, [
                'responded',
                'completed'
            ], true)) {
                return redirect()
                    ->route('konsultasi.show', $konsultasi->id)
                    ->with(
                        'error',
                        'Konsultasi belum mendapatkan respons Nailist.'
                    );
            }
        }

        // Mengambil paket utama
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

        // Mengambil layanan tambahan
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

        // Mengambil Nailist aktif yang memiliki akun
        $queryNailist = Nailist::where('status_aktif', true)
            ->whereHas('user.userRole.role', function ($q) {
                $q->where('nama_role', 'nailist');
            });

        // Jika berasal dari konsultasi, gunakan Nailist yang sama
        if ($konsultasi) {
            $queryNailist->where(
                'id',
                $konsultasi->nailist_id
            );
        }

        $nailist = $queryNailist
            ->orderBy('nama_nailist')
            ->get();

        if ($konsultasi && $nailist->isEmpty()) {
            return redirect()
                ->route('konsultasi.show', $konsultasi->id)
                ->with(
                    'error',
                    'Nailist konsultasi sedang tidak tersedia.'
                );
        }

        // Mengambil jadwal yang masih tersedia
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

        // Pilihan layanan dari katalog
        $pilihan = $request->integer('layanan_id');

        // Pilihan Nailist otomatis dari konsultasi
        $pilihanNailist = null;

        if ($konsultasi) {

            $pilihanNailist = $konsultasi->nailist_id;

            // Otomatis memilih rekomendasi jika merupakan paket utama aktif
            $pilihan = $paket->contains(
                'id',
                $konsultasi->layanan_id
            )
                ? $konsultasi->layanan_id
                : null;
        }

        return view('reservasi.create', [
            'paket' => $paket,
            'tambahan' => $tambahan,
            'nailist' => $nailist,
            'jadwal' => $jadwal,
            'pilihan' => $pilihan,
            'pilihanNailist' => $pilihanNailist,
            'konsultasi' => $konsultasi,
        ]);
    }

    // Menyimpan transaksi reservasi
    public function store(Request $request)
    {
        $data = $request->validate([
            'konsultasi_id' =>
                'nullable|integer|min:1|exists:konsultasi,id',

            'layanan_id' =>
                'required|integer|exists:layanan,id',

            'tambahan' =>
                'nullable|array|max:10',

            'tambahan.*' =>
                'required|integer|distinct|exists:layanan,id',

            'nailist_id' =>
                'required|integer|exists:nailist,id',

            'jadwal_id' =>
                'required|integer|exists:jadwal_nailist,id',

        ], [
            'layanan_id.required' =>
                'Pilih paket utama.',

            'nailist_id.required' =>
                'Pilih Nailist.',

            'jadwal_id.required' =>
                'Pilih jadwal reservasi.',

            'tambahan.*.distinct' =>
                'Layanan tambahan tidak boleh dipilih dua kali.',

            'konsultasi_id.exists' =>
                'Data konsultasi tidak ditemukan.',
        ]);

        $reservasi = DB::transaction(function () use (
            $data,
            $request
        ) {

            $nailist = Nailist::lockForUpdate()
                ->findOrFail($data['nailist_id']);

            // Memastikan Nailist mempunyai akun dengan role yang sesuai
            $akunValid = $nailist->user()
                ->whereHas('userRole.role', function ($q) {
                    $q->where('nama_role', 'nailist');
                })
                ->exists();

            if (!$nailist->status_aktif || !$akunValid) {
                throw ValidationException::withMessages([
                    'nailist_id' =>
                        'Nailist tidak aktif atau belum memiliki akun login.'
                ]);
            }

            $jadwal = JadwalNailist::lockForUpdate()
                ->findOrFail($data['jadwal_id']);

            $konsultasi = null;

            // Validasi ulang konsultasi pada server
            if (!empty($data['konsultasi_id'])) {

                $konsultasi = Konsultasi::lockForUpdate()
                    ->findOrFail($data['konsultasi_id']);

                // Mencegah penggunaan konsultasi milik Customer lain
                abort_unless(
                    $konsultasi->user_id == $request->user()->id,
                    403,
                    'Akses ditolak.'
                );

                if (!in_array($konsultasi->status, [
                    'responded',
                    'completed'
                ], true)) {
                    throw ValidationException::withMessages([
                        'konsultasi_id' =>
                            'Konsultasi belum mendapatkan respons.'
                    ]);
                }

                // Nailist reservasi harus sama dengan Nailist konsultasi
                if ($konsultasi->nailist_id != $nailist->id) {
                    throw ValidationException::withMessages([
                        'nailist_id' =>
                            'Nailist harus sesuai dengan konsultasi.'
                    ]);
                }
            }

            // Memeriksa ketersediaan jadwal
            if (
                $jadwal->nailist_id != $nailist->id ||
                $jadwal->status !== 'tersedia' ||
                $jadwal->mulai->lte(now())
            ) {
                throw ValidationException::withMessages([
                    'jadwal_id' => 'Jadwal tidak tersedia.'
                ]);
            }

            // Mencegah pemesanan jadwal ganda
            $sudahDipesan = Reservasi::where(
                'jadwal_id',
                $jadwal->id
            )->whereNotIn('status', [
                'rejected',
                'cancelled'
            ])->exists();

            if ($sudahDipesan) {
                throw ValidationException::withMessages([
                    'jadwal_id' =>
                        'Jadwal sudah dipesan Customer lain.'
                ]);
            }

            $idPaket = (int) $data['layanan_id'];

            $idTambahan = array_map(
                'intval',
                $data['tambahan'] ?? []
            );

            if (in_array($idPaket, $idTambahan, true)) {
                throw ValidationException::withMessages([
                    'tambahan' =>
                        'Paket utama tidak boleh dipilih sebagai tambahan.'
                ]);
            }

            $ids = array_merge(
                [$idPaket],
                $idTambahan
            );

            // Mengambil harga dan durasi langsung dari database
            $layanan = Layanan::with('kategori')
                ->whereIn('id', $ids)
                ->where('status_aktif', true)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($layanan->count() !== count($ids)) {
                throw ValidationException::withMessages([
                    'layanan_id' =>
                        'Ada layanan yang tidak aktif atau tidak valid.'
                ]);
            }

            // Memeriksa kategori paket utama dan tambahan
            foreach ($layanan as $l) {

                $kode = $l->kategori->kode_kategori;

                if (
                    $l->id == $idPaket &&
                    !in_array($kode, [
                        'press_on',
                        'kuku_asli'
                    ], true)
                ) {
                    throw ValidationException::withMessages([
                        'layanan_id' =>
                            'Paket utama tidak sesuai.'
                    ]);
                }

                if (
                    $l->id != $idPaket &&
                    !in_array($kode, [
                        'manicure',
                        'pedicure',
                        'add_ons'
                    ], true)
                ) {
                    throw ValidationException::withMessages([
                        'tambahan' =>
                            'Layanan tambahan tidak sesuai.'
                    ]);
                }
            }

            $totalHarga = $layanan->sum('harga');

            $totalDurasi = $layanan->sum('durasi');

            // Memeriksa kecukupan durasi jadwal
            if (
                $jadwal->mulai->copy()
                    ->addMinutes($totalDurasi)
                    ->gt($jadwal->selesai)
            ) {
                throw ValidationException::withMessages([
                    'jadwal_id' =>
                        'Durasi layanan melebihi waktu jadwal.'
                ]);
            }

            // Menyimpan header reservasi
            $reservasi = Reservasi::create([
                'user_id' => $request->user()->id,
                'nailist_id' => $nailist->id,
                'jadwal_id' => $jadwal->id,

                // Kosong jika reservasi dilakukan langsung
                'konsultasi_id' => $konsultasi?->id,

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

        // Melanjutkan ke pembayaran DP milik Velisa
        return redirect()
            ->route('pembayaran.dp', $reservasi->id)
            ->with(
                'success',
                'Reservasi berhasil dibuat. Silakan lakukan pembayaran DP sebesar 50%.'
            );
    }

    // Menampilkan detail reservasi berdasarkan hak akses
    public function show(Request $request, string $id)
    {
        $role = session('user_role');

        $reservasi = Reservasi::with([
            'user',
            'nailist',
            'jadwal',
            'detail.layanan',
            'pembayaran',
            'pembatalan',
            'konfirmator',
            'pengubahStatus',
            'konsultasi'
        ])->findOrFail($id);

        // Customer hanya dapat melihat reservasi miliknya
        if ($role === 'customer') {

            if ($reservasi->user_id != $request->user()->id) {
                abort(403, 'Akses ditolak.');
            }
        }

        // Nailist hanya melihat reservasi yang ditugaskan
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

        // Admin dapat melihat seluruh detail reservasi
        elseif ($role !== 'admin') {

            abort(403, 'Akses ditolak.');
        }

        return view('reservasi.show', [
            'reservasi' => $reservasi,
            'role' => $role,
        ]);
    }
}
