<?php

namespace App\Http\Controllers;

use App\Models\Pembatalan;
use App\Models\Reservasi;
use App\Models\JadwalNailist;
use App\Models\Nailist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PembatalanController extends Controller
{
    // Menampilkan daftar pengajuan pembatalan
    public function index(Request $request)
    {
        $filter = $request->validate([
            'cari' => 'nullable|string|max:100',
            'status' => 'nullable|in:pending,approved,rejected',
            'tanggal' => 'nullable|date_format:Y-m-d',
        ]);

        $cari = $filter['cari'] ?? null;
        $status = $filter['status'] ?? null;
        $tanggal = $filter['tanggal'] ?? null;

        $query = Pembatalan::with([
            'reservasi',
            'user',
        ]);

        // Pencarian customer atau ID reservasi
        if ($cari !== null) {
            $query->where(function ($q) use ($cari) {

                $q->whereHas('user', function ($user) use ($cari) {
                    $user->where(
                        'name',
                        'ilike',
                        '%' . $cari . '%'
                    );
                });

                if (ctype_digit($cari)) {
                    $q->orWhereRaw(
                        'CAST(reservasi_id AS TEXT) = ?',
                        [$cari]
                    );
                }

            });
        }

        // Filter status pembatalan
        if ($status !== null) {
            $query->where('status', $status);
        }

        // Filter tanggal pengajuan
        if ($tanggal !== null) {
            $query->whereDate('created_at', $tanggal);
        }

        $pembatalan = $query->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('pembatalan.index', [
            'pembatalan' => $pembatalan,
            'cari' => $cari,
            'status' => $status,
            'tanggal' => $tanggal,
        ]);
    }

    // Menampilkan detail pembatalan
    public function show(string $id)
    {
        $pembatalan = Pembatalan::with([
            'reservasi.user',
            'reservasi.nailist',
            'reservasi.jadwal',
            'user',
            'admin',
        ])->findOrFail($id);

        return view('pembatalan.show', [
            'pembatalan' => $pembatalan,
        ]);
    }

    // Menampilkan form pengajuan pembatalan
    public function create(Request $request, string $id)
    {
        $reservasi = Reservasi::with([
            'user',
            'nailist',
            'jadwal',
            'detail.layanan',
        ])->findOrFail($id);

        // Memeriksa kepemilikan reservasi
        if ($reservasi->user_id != $request->user()->id) {
            abort(403, 'Akses ditolak.');
        }

        // Memeriksa status reservasi
        if (!in_array($reservasi->status, [
            'pending',
            'confirmed',
        ], true)) {
            return redirect()
                ->route('reservasi.show', $reservasi->id)
                ->with(
                    'error',
                    'Reservasi tidak dapat dibatalkan.'
                );
        }

        // Memeriksa pengajuan sebelumnya
        $sudahMengajukan = $reservasi->pembatalan()
            ->whereIn('status', [
                'pending',
                'approved',
            ])
            ->exists();

        if ($sudahMengajukan) {
            return redirect()
                ->route('reservasi.show', $reservasi->id)
                ->with(
                    'error',
                    'Pengajuan pembatalan sudah tersedia.'
                );
        }

        return view('pembatalan.create', [
            'reservasi' => $reservasi,
        ]);
    }

    // Menyimpan pengajuan pembatalan
    public function store(Request $request, string $id)
    {
        $data = $request->validate([
            'alasan' => 'required|string|min:5|max:500',
        ], [
            'alasan.required' =>
                'Alasan pembatalan wajib diisi.',

            'alasan.string' =>
                'Alasan pembatalan harus berupa teks.',

            'alasan.min' =>
                'Alasan pembatalan minimal 5 karakter.',

            'alasan.max' =>
                'Alasan pembatalan maksimal 500 karakter.',
        ]);

        return DB::transaction(function () use (
            $request,
            $id,
            $data
        ) {

            $reservasi = Reservasi::lockForUpdate()
                ->findOrFail($id);

            // Memeriksa kepemilikan reservasi
            if ($reservasi->user_id != $request->user()->id) {
                abort(403, 'Akses ditolak.');
            }

            // Memeriksa status reservasi
            if (!in_array($reservasi->status, [
                'pending',
                'confirmed',
            ], true)) {
                return redirect()
                    ->route('reservasi.show', $reservasi->id)
                    ->with(
                        'error',
                        'Reservasi tidak dapat dibatalkan.'
                    );
            }

            // Mencegah pengajuan pembatalan ganda
            $sudahMengajukan = $reservasi->pembatalan()
                ->whereIn('status', [
                    'pending',
                    'approved',
                ])
                ->exists();

            if ($sudahMengajukan) {
                return redirect()
                    ->route('reservasi.show', $reservasi->id)
                    ->with(
                        'error',
                        'Pengajuan pembatalan sudah tersedia.'
                    );
            }

            // Menyimpan pengajuan pembatalan
            Pembatalan::create([
                'reservasi_id' => $reservasi->id,
                'user_id' => $request->user()->id,
                'alasan' => $data['alasan'],
                'status' => 'pending',
            ]);

            return redirect()
                ->route('reservasi.show', $reservasi->id)
                ->with(
                    'success',
                    'Pengajuan pembatalan berhasil dikirim.'
                );
        });
    }

    // Admin menyetujui pembatalan
    public function approve(string $id)
    {
        $awalPembatalan = Pembatalan::findOrFail($id);

        DB::transaction(function () use (
            $id,
            $awalPembatalan
        ) {

            $awalReservasi = Reservasi::findOrFail(
                $awalPembatalan->reservasi_id
            );

            // Mengunci nailist
            $nailist = Nailist::lockForUpdate()
                ->findOrFail($awalReservasi->nailist_id);

            // Mengunci jadwal
            $jadwal = JadwalNailist::lockForUpdate()
                ->findOrFail($awalReservasi->jadwal_id);

            // Mengunci reservasi
            $reservasi = Reservasi::lockForUpdate()
                ->findOrFail($awalReservasi->id);

            // Mengunci pengajuan pembatalan
            $pembatalan = Pembatalan::where(
                    'reservasi_id',
                    $reservasi->id
                )
                ->lockForUpdate()
                ->findOrFail($id);

            // Memastikan pengajuan belum diproses
            if ($pembatalan->status !== 'pending') {
                throw ValidationException::withMessages([
                    'pembatalan' =>
                        'Pengajuan pembatalan sudah diproses.',
                ]);
            }

            // Memeriksa status reservasi
            if (!in_array($reservasi->status, [
                'pending',
                'confirmed',
            ], true)) {
                throw ValidationException::withMessages([
                    'reservasi' =>
                        'Status reservasi tidak dapat dibatalkan.',
                ]);
            }

            // Memastikan data jadwal masih sesuai
            if (
                $reservasi->jadwal_id != $jadwal->id ||
                $reservasi->nailist_id != $nailist->id ||
                $jadwal->nailist_id != $nailist->id
            ) {
                throw ValidationException::withMessages([
                    'jadwal' =>
                        'Data jadwal reservasi tidak sesuai.',
                ]);
            }

            // Memperbarui status pengajuan pembatalan
            $pembatalan->update([
                'status' => 'approved',
                'confirmed_by' => Auth::id(),
                'confirmed_at' => now(),
            ]);

            // Memperbarui status reservasi
            $reservasi->update([
                'status' => 'cancelled',
            ]);

            // Memeriksa reservasi lain pada jadwal yang sama
            $masihDigunakan = $jadwal->reservasi()
                ->whereNotIn('status', [
                    'rejected',
                    'cancelled',
                ])
                ->exists();

            // Mengembalikan ketersediaan jadwal
            if (
                !$masihDigunakan &&
                $jadwal->status === 'dipesan'
            ) {
                $jadwal->update([
                    'status' =>
                        $jadwal->mulai->gt(now()) &&
                        $nailist->status_aktif
                            ? 'tersedia'
                            : 'tidak_tersedia',
                ]);
            }
        });

        return redirect()
            ->route('pembatalan.show', $id)
            ->with(
                'success',
                'Pengajuan pembatalan berhasil disetujui.'
            );
    }

    // Admin menolak pembatalan
    public function reject(string $id)
    {
        DB::transaction(function () use ($id) {

            $pembatalan = Pembatalan::lockForUpdate()
                ->findOrFail($id);

            // Memastikan pengajuan belum diproses
            if ($pembatalan->status !== 'pending') {
                throw ValidationException::withMessages([
                    'pembatalan' =>
                        'Pengajuan pembatalan sudah diproses.',
                ]);
            }

            // Memperbarui status pengajuan pembatalan
            $pembatalan->update([
                'status' => 'rejected',
                'confirmed_by' => Auth::id(),
                'confirmed_at' => now(),
            ]);
        });

        return redirect()
            ->route('pembatalan.show', $id)
            ->with(
                'success',
                'Pengajuan pembatalan berhasil ditolak.'
            );
    }
}
