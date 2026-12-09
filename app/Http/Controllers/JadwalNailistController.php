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
            'sort' => 'nullable|in:asc,desc',
        ]);

        $sort = $filter['sort'] ?? 'desc';

        $data = JadwalNailist::with('nailist')
            ->withCount('reservasi')
            ->withCount([
                'reservasi as reservasi_aktif_count' => function ($query) {
                    $query->whereNotIn('status', [
                        'rejected',
                        'cancelled'
                    ]);
                }
            ])
            ->when($filter['nailist_id'] ?? null, function ($query, $id) {
                $query->where('nailist_id', $id);
            })
            ->orderBy('mulai', $sort)
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $nailist = Nailist::orderBy('nama_nailist')->get();

        return view('jadwal-nailist.index', compact(
            'data',
            'nailist',
            'sort'
        ));
    }

    // Menampilkan form tambah jadwal
    public function create()
    {
        $nailist = Nailist::where('status_aktif', true)
            ->orderBy('nama_nailist')
            ->get();

        return view('jadwal-nailist.create', compact('nailist'));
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

            if (!$nailist->status_aktif) {
                throw ValidationException::withMessages([
                    'nailist_id' => 'Nailist tidak aktif.'
                ]);
            }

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
            ->findOrFail($id);

        if ($this->sudahDipesan($jadwal)) {
            return redirect()->route('jadwal-nailist.index')
                ->with('error', 'Jadwal sudah digunakan dalam reservasi.');
        }

        return view('jadwal-nailist.edit', compact('jadwal'));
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

            if ($this->sudahDipesan($jadwal)) {
                throw ValidationException::withMessages([
                    'jadwal' => 'Jadwal sudah digunakan dalam reservasi.'
                ]);
            }

            if (!$nailist->status_aktif &&
                $data['status'] === 'tersedia') {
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

            $data['nailist_id'] = $jadwal->nailist_id;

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

                if ($jadwal->reservasi()->exists()) {
                    throw ValidationException::withMessages([
                        'jadwal' => 'Jadwal tidak dapat dihapus karena memiliki riwayat reservasi.'
                    ]);
                }

                $jadwal->delete();
            });

        } catch (QueryException $e) {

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
                    'cancelled'
                ])
                ->exists();
    }
}
