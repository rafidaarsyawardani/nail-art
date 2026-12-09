<?php

namespace App\Http\Controllers;

use App\Models\Pembatalan;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PembatalanController extends Controller
{
    // Menampilkan daftar pengajuan pembatalan
    public function index()
    {
        $pembatalan = Pembatalan::with([
            'reservasi',
            'user'
        ])->latest()->get();

        return view('pembatalan.index', compact('pembatalan'));
    }

    // Menampilkan detail pembatalan
    public function show(string $id)
    {
        $pembatalan = Pembatalan::with([
            'reservasi.user',
            'reservasi.nailist',
            'reservasi.jadwal',
            'user',
            'admin'
        ])->findOrFail($id);

        return view('pembatalan.show', compact('pembatalan'));
    }

    // Menampilkan form pengajuan pembatalan
    public function create(Request $request, string $id)
    {
        $reservasi = Reservasi::findOrFail($id);

        // Customer hanya dapat membatalkan reservasi miliknya
        if ($reservasi->user_id != $request->user()->id) {
            abort(403, 'Akses ditolak.');
        }

        if (!in_array($reservasi->status, [
            'pending',
            'confirmed'
        ], true)) {
            return redirect()
                ->route('reservasi.show', $reservasi->id)
                ->with('error', 'Reservasi tidak dapat dibatalkan.');
        }

        $sudahMengajukan = $reservasi->pembatalan()
            ->whereIn('status', [
                'pending',
                'approved'
            ])
            ->exists();

        if ($sudahMengajukan) {
            return redirect()
                ->route('reservasi.show', $reservasi->id)
                ->with('error', 'Pengajuan pembatalan sudah tersedia.');
        }

        return view('pembatalan.create', compact('reservasi'));
    }

    // Menyimpan pengajuan pembatalan
    public function store(Request $request, string $id)
    {
        return DB::transaction(function () use ($request, $id) {

            $reservasi = Reservasi::lockForUpdate()
                ->findOrFail($id);

            // Memeriksa kepemilikan reservasi
            if ($reservasi->user_id != $request->user()->id) {
                abort(403, 'Akses ditolak.');
            }

            // Memeriksa status reservasi
            if (!in_array($reservasi->status, [
                'pending',
                'confirmed'
            ], true)) {
                return redirect()
                    ->route('reservasi.show', $reservasi->id)
                    ->with('error', 'Reservasi tidak dapat dibatalkan.');
            }

            // Mencegah pengajuan pembatalan ganda
            $sudahMengajukan = $reservasi->pembatalan()
                ->whereIn('status', [
                    'pending',
                    'approved'
                ])
                ->exists();

            if ($sudahMengajukan) {
                return redirect()
                    ->route('reservasi.show', $reservasi->id)
                    ->with('error', 'Pengajuan pembatalan sudah tersedia.');
            }

            $data = $request->validate([
                'alasan' => 'required|string',
            ], [
                'alasan.required' => 'Alasan pembatalan wajib diisi.',
                'alasan.string' => 'Alasan pembatalan harus berupa teks.',
            ]);

            Pembatalan::create([
                'reservasi_id' => $reservasi->id,
                'user_id' => $request->user()->id,
                'alasan' => $data['alasan'],
                'status' => 'pending',
            ]);

            return redirect()
                ->route('reservasi.show', $reservasi->id)
                ->with('success', 'Pengajuan pembatalan berhasil dikirim.');
        });
    }

    // Admin menyetujui pembatalan
    public function approve(string $id)
    {
        DB::transaction(function () use ($id) {

            $pembatalan = Pembatalan::lockForUpdate()
                ->findOrFail($id);

            if ($pembatalan->status !== 'pending') {
                abort(422, 'Pengajuan pembatalan sudah diproses.');
            }

            $reservasi = Reservasi::lockForUpdate()
                ->findOrFail($pembatalan->reservasi_id);

            if (!in_array($reservasi->status, [
                'pending',
                'confirmed'
            ], true)) {
                abort(422, 'Status reservasi tidak dapat dibatalkan.');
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
        });

        return redirect()
            ->route('pembatalan.show', $id)
            ->with('success', 'Pengajuan pembatalan berhasil disetujui.');
    }

    // Admin menolak pembatalan
    public function reject(string $id)
    {
        DB::transaction(function () use ($id) {

            $pembatalan = Pembatalan::lockForUpdate()
                ->findOrFail($id);

            if ($pembatalan->status !== 'pending') {
                abort(422, 'Pengajuan pembatalan sudah diproses.');
            }

            $pembatalan->update([
                'status' => 'rejected',
                'confirmed_by' => Auth::id(),
                'confirmed_at' => now(),
            ]);
        });

        return redirect()
            ->route('pembatalan.show', $id)
            ->with('success', 'Pengajuan pembatalan berhasil ditolak.');
    }
}
