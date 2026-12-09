<?php

namespace App\Http\Controllers;

use App\Models\Pembatalan;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembatalanController extends Controller
{

    public function index()
    {
        $pembatalan = Pembatalan::with([
            'reservasi',
            'user'
        ])->latest()->get();

        return view('pembatalan.index', compact('pembatalan'));
    }
    public function show($id)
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
    public function create(Request $request, $id)
    {
        $reservasi = Reservasi::findOrFail($id);

        if ($reservasi->user_id != $request->user()->id) {
            abort(403, 'Unauthorized action.');
        }

        if (!in_array($reservasi->status, [
            'pending',
            'confirmed'
        ])) {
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
    public function store(Request $request, $id)
    {
        $reservasi = Reservasi::findOrFail($id);

        if ($reservasi->user_id != $request->user()->id) {
            abort(403, 'Unauthorized action.');
        }

        if (!in_array($reservasi->status, [
            'pending',
            'confirmed'
        ])) {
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

        $data = $request->validate([
            'alasan' => 'required|string'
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
    } 
    public function approve($id)
    {
        DB::transaction(function () use ($id) {

            $pembatalan = Pembatalan::lockForUpdate()
                ->findOrFail($id);

            if ($pembatalan->status !== 'pending') {
                abort(422, 'Pengajuan pembatalan sudah diproses.');
            }

            $reservasi = Reservasi::lockForUpdate()
                ->findOrFail($pembatalan->reservasi_id);

            if (!in_array($reservasi->status, ['pending', 'confirmed'])) {
                abort(422, 'Status reservasi tidak dapat dibatalkan.');
            }

            $pembatalan->update([
                'status' => 'approved',
                'confirmed_by' => auth()->id(),
                'confirmed_at' => now(),
            ]);

            $reservasi->update([
                'status' => 'cancelled',
            ]);
        });

        return redirect()
            ->route('pembatalan.show', $id)
            ->with('success', 'Pengajuan pembatalan berhasil disetujui.');
    }
    public function reject($id)
    {
        DB::transaction(function () use ($id) {

            $pembatalan = Pembatalan::lockForUpdate()
                ->findOrFail($id);

            if ($pembatalan->status !== 'pending') {
                abort(422, 'Pengajuan pembatalan sudah diproses.');
            }

            $pembatalan->update([
                'status' => 'rejected',
                'confirmed_by' => auth()->id(),
                'confirmed_at' => now(),
            ]);
        });

        return redirect()
            ->route('pembatalan.show', $id)
            ->with('success', 'Pengajuan pembatalan berhasil ditolak.');
    }
}