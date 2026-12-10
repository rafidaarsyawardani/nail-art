<?php

namespace App\Http\Controllers;

use App\Models\JadwalNailist;
use App\Models\Nailist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;

class JadwalNailistController extends Controller
{
    // Menampilkan daftar jadwal
    public function index(Request $request)
    {
        $filter = $request->validate([
            'nailist_id' => 'nullable|integer|exists:nailist,id',
            'tanggal' => 'nullable|date_format:Y-m-d',
            'status' => 'nullable|in:tersedia,tidak_tersedia,dipesan,menunggu_konfirmasi,lewat',
            'sort' => 'nullable|in:asc,desc',
        ]);

        $sort = $filter['sort'] ?? 'desc';
        $nailistId = $filter['nailist_id'] ?? null;
        $tanggal = $filter['tanggal'] ?? null;
        $status = $filter['status'] ?? null;

        $sekarang = now();

        $query = JadwalNailist::with('nailist')
            ->withCount('reservasi')
            ->withCount([
                'reservasi as reservasi_aktif_count' => function ($q) {
                    $q->whereNotIn('status', [
                        'rejected',
                        'cancelled',
                    ]);
                }
            ]);

        // Filter nailist
        if ($nailistId !== null) {
            $query->where('nailist_id', $nailistId);
        }

        // Filter tanggal mulai jadwal
        if ($tanggal !== null) {
            $query->whereDate('mulai', $tanggal);
        }

        // Filter status jadwal
        if ($status === 'dipesan') {

            $query->where('status', 'dipesan');

        } elseif ($status !== null) {

            $query->where('status', '!=', 'dipesan');

            if ($status === 'menunggu_konfirmasi') {

                $query->whereHas('reservasi', function ($q) {
                    $q->whereNotIn('status', [
                        'rejected',
                        'cancelled',
                    ]);
                });

            } else {

                $query->whereDoesntHave('reservasi', function ($q) {
                    $q->whereNotIn('status', [
                        'rejected',
                        'cancelled',
                    ]);
                });

                if ($status === 'lewat') {

                    $query->where('selesai', '<=', $sekarang);

                } elseif ($status === 'tersedia') {

                    $query->where('status', 'tersedia')
                        ->where('mulai', '>', $sekarang)
                        ->where('selesai', '>', $sekarang)
                        ->whereHas('nailist', function ($q) {
                            $q->where('status_aktif', true);
                        });

                } elseif ($status === 'tidak_tersedia') {

                    $query->where('selesai', '>', $sekarang)
                        ->where(function ($q) use ($sekarang) {

                            $q->where('status', 'tidak_tersedia')
                                ->orWhere('mulai', '<=', $sekarang)
                                ->orWhereHas('nailist', function ($n) {
                                    $n->where('status_aktif', false);
                                });

                        });

                }

            }

        }

        $data = $query->orderBy('mulai', $sort)
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $nailist = Nailist::orderBy('nama_nailist')
            ->get();

        return view('jadwal-nailist.index', [
            'data' => $data,
            'nailist' => $nailist,
            'sort' => $sort,
            'nailistId' => $nailistId,
            'tanggal' => $tanggal,
            'status' => $status,
        ]);
    }

    // Menampilkan form tambah jadwal
    public function create()
    {
        $nailist = Nailist::where('status_aktif', true)
            ->orderBy('nama_nailist')
            ->get();

        return view('jadwal-nailist.create', [
            'nailist' => $nailist,
        ]);
    }

    // Menyimpan jadwal baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'nailist_id' => 'required|integer|exists:nailist,id',
            'mulai' => 'required|date|after:now',
            'selesai' => 'required|date|after:mulai',
            'status' => 'required|in:tersedia,tidak_tersedia',
        ], [
            'nailist_id.required' => 'Nailist wajib dipilih.',
            'nailist_id.integer' => 'Nailist tidak valid.',
            'nailist_id.exists' => 'Nailist tidak ditemukan.',

            'mulai.required' => 'Waktu mulai wajib diisi.',
            'mulai.date' => 'Format waktu mulai tidak valid.',
            'mulai.after' => 'Waktu mulai jadwal harus setelah waktu saat ini.',

            'selesai.required' => 'Waktu selesai wajib diisi.',
            'selesai.date' => 'Format waktu selesai tidak valid.',
            'selesai.after' => 'Waktu selesai harus setelah waktu mulai.',

            'status.required' => 'Status ketersediaan wajib dipilih.',
            'status.in' => 'Status ketersediaan tidak valid.',
        ]);

        DB::transaction(function () use ($data) {

            $nailist = Nailist::lockForUpdate()
                ->findOrFail($data['nailist_id']);

            // Memastikan nailist masih aktif
            if (!$nailist->status_aktif) {
                throw ValidationException::withMessages([
                    'nailist_id' => 'Nailist tidak aktif.'
                ]);
            }

            // Memeriksa bentrok jadwal
            $this->cekBentrok($data);

            JadwalNailist::create($data);
        });

        return redirect()->route('jadwal-nailist.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    // Menampilkan form edit jadwal
    public function edit(string $id)
    {
        $jadwal = JadwalNailist::with('nailist')
            ->withCount('reservasi')
            ->findOrFail($id);

        // Jadwal yang digunakan tidak dapat diedit
        if ($this->sudahDipesan($jadwal)) {
            return redirect()->route('jadwal-nailist.index')
                ->with(
                    'error',
                    'Jadwal sudah digunakan dalam reservasi.'
                );
        }

        // Jadwal yang sudah dimulai tidak dapat diedit
        if ($jadwal->mulai->lte(now())) {
            return redirect()->route('jadwal-nailist.index')
                ->with(
                    'error',
                    'Jadwal yang sudah dimulai tidak dapat diedit.'
                );
        }

        return view('jadwal-nailist.edit', [
            'jadwal' => $jadwal,
        ]);
    }

    // Memperbarui jadwal
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'mulai' => 'required|date|after:now',
            'selesai' => 'required|date|after:mulai',
            'status' => 'required|in:tersedia,tidak_tersedia',
        ], [
            'mulai.required' => 'Waktu mulai wajib diisi.',
            'mulai.date' => 'Format waktu mulai tidak valid.',
            'mulai.after' => 'Waktu mulai jadwal harus melebihi waktu saat ini.',

            'selesai.required' => 'Waktu selesai wajib diisi.',
            'selesai.date' => 'Format waktu selesai tidak valid.',
            'selesai.after' => 'Waktu selesai harus setelah waktu mulai.',

            'status.required' => 'Status ketersediaan wajib dipilih.',
            'status.in' => 'Status ketersediaan tidak valid.',
        ]);

        DB::transaction(function () use ($data, $id) {

            $awal = JadwalNailist::findOrFail($id);

            $nailist = Nailist::lockForUpdate()
                ->findOrFail($awal->nailist_id);

            $jadwal = JadwalNailist::lockForUpdate()
                ->findOrFail($id);

            // Mencegah perubahan jadwal yang sudah dimulai
            if ($jadwal->mulai->lte(now())) {
                throw ValidationException::withMessages([
                    'jadwal' => 'Jadwal yang sudah dimulai tidak dapat diperbarui.'
                ]);
            }

            // Mencegah perubahan jadwal yang sudah digunakan
            if ($this->sudahDipesan($jadwal)) {
                throw ValidationException::withMessages([
                    'jadwal' => 'Jadwal sudah digunakan dalam reservasi.'
                ]);
            }

            // Nailist nonaktif tidak dapat memiliki jadwal tersedia
            if (
                !$nailist->status_aktif &&
                $data['status'] === 'tersedia'
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Nailist tidak aktif.'
                ]);
            }

            // Menjaga riwayat waktu reservasi
            if (
                $jadwal->reservasi()->exists() &&
                (
                    !$jadwal->mulai->eq($data['mulai']) ||
                    !$jadwal->selesai->eq($data['selesai'])
                )
            ) {
                throw ValidationException::withMessages([
                    'jadwal' => 'Waktu jadwal tidak dapat diubah karena memiliki riwayat reservasi.'
                ]);
            }

            // Nailist pada jadwal tidak dapat diganti
            $data['nailist_id'] = $jadwal->nailist_id;

            // Memeriksa bentrok dengan jadwal lainnya
            $this->cekBentrok($data, $jadwal->id);

            $jadwal->update($data);
        });

        return redirect()->route('jadwal-nailist.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    // Menghapus jadwal
    public function destroy(string $id)
    {
        try {

            DB::transaction(function () use ($id) {

                $awal = JadwalNailist::findOrFail($id);

                Nailist::lockForUpdate()
                    ->findOrFail($awal->nailist_id);

                $jadwal = JadwalNailist::lockForUpdate()
                    ->findOrFail($id);

                // Mencegah penghapusan jadwal yang sudah dipesan
                if ($jadwal->status === 'dipesan') {
                    throw ValidationException::withMessages([
                        'jadwal' => 'Jadwal yang sudah dipesan tidak dapat dihapus.'
                    ]);
                }

                // Melindungi riwayat reservasi
                if ($jadwal->reservasi()->exists()) {
                    throw ValidationException::withMessages([
                        'jadwal' => 'Jadwal tidak dapat dihapus karena memiliki riwayat reservasi.'
                    ]);
                }

                $jadwal->delete();
            });

        } catch (QueryException $e) {

            // Menangani pelanggaran foreign key PostgreSQL
            if ((string) $e->getCode() !== '23503') {
                throw $e;
            }

            return back()->with(
                'error',
                'Jadwal masih digunakan oleh data lain.'
            );
        }

        return redirect()->route('jadwal-nailist.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }

    // Memeriksa bentrok jadwal
    private function cekBentrok(array $data, $id = null)
    {
        $bentrok = JadwalNailist::where(
                'nailist_id',
                $data['nailist_id']
            )
            ->where('mulai', '<', $data['selesai'])
            ->where('selesai', '>', $data['mulai'])
            ->when($id !== null, function ($query) use ($id) {
                $query->where('id', '!=', $id);
            })
            ->exists();

        if ($bentrok) {
            throw ValidationException::withMessages([
                'mulai' => 'Jadwal bentrok dengan jadwal nailist yang sudah ada.'
            ]);
        }
    }

    // Memeriksa apakah jadwal sudah digunakan
    private function sudahDipesan(JadwalNailist $jadwal)
    {
        return $jadwal->status === 'dipesan' ||
            $jadwal->reservasi()
                ->whereNotIn('status', [
                    'rejected',
                    'cancelled',
                ])
                ->exists();
    }
}
