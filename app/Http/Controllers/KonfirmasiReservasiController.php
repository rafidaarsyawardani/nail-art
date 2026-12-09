<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Nailist;
use App\Models\JadwalNailist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KonfirmasiReservasiController extends Controller
{
    // Menyetujui reservasi
    public function konfirmasi(Request $request, string $id)
    {
        DB::transaction(function () use ($request, $id) {

            $data = Reservasi::findOrFail($id);

            $nailist = Nailist::lockForUpdate()
                ->findOrFail($data->nailist_id);

            $jadwal = JadwalNailist::lockForUpdate()
                ->findOrFail($data->jadwal_id);

            $reservasi = Reservasi::lockForUpdate()
                ->findOrFail($id);

            // Memeriksa status reservasi
            if ($reservasi->status !== 'pending') {
                throw ValidationException::withMessages([
                    'reservasi' => 'Reservasi sudah diproses.'
                ]);
            }

            // Memastikan DP sudah diverifikasi Admin
            $dpTerverifikasi = $reservasi->pembayaran()
                ->where('jenis_pembayaran', 'dp')
                ->where('status', 'terverifikasi')
                ->exists();

            if (
                !$dpTerverifikasi ||
                $reservasi->status_pembayaran !== 'dp_terbayar'
            ) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Reservasi belum dapat dikonfirmasi karena DP belum diverifikasi Admin.'
                ]);
            }

            // Memeriksa ketersediaan Nailist dan jadwal
            if (
                !$nailist->status_aktif ||
                $jadwal->nailist_id != $nailist->id ||
                $jadwal->status !== 'tersedia' ||
                $jadwal->mulai->lte(now())
            ) {
                throw ValidationException::withMessages([
                    'reservasi' => 'Jadwal Nailist tidak tersedia.'
                ]);
            }

            // Memeriksa kecukupan durasi
            if (
                $jadwal->mulai->copy()
                    ->addMinutes($reservasi->total_durasi)
                    ->gt($jadwal->selesai)
            ) {
                throw ValidationException::withMessages([
                    'reservasi' => 'Durasi layanan melebihi waktu jadwal.'
                ]);
            }

            // Memeriksa bentrok rentang waktu
            $bentrok = Reservasi::where(
                    'nailist_id', $nailist->id
                )
                ->where('id', '!=', $reservasi->id)
                ->whereIn('status', [
                    'confirmed',
                    'in_progress',
                    'completed'
                ])
                ->whereHas('jadwal', function ($query) use ($jadwal) {
                    $query->where('mulai', '<', $jadwal->selesai)
                        ->where('selesai', '>', $jadwal->mulai);
                })
                ->exists();

            if ($bentrok) {
                throw ValidationException::withMessages([
                    'reservasi' => 'Jadwal bentrok dengan reservasi lain.'
                ]);
            }

            // Memperbarui status reservasi
            $reservasi->update([
                'status' => 'confirmed',
                'dikonfirmasi_oleh' => $request->user()->id,
                'waktu_konfirmasi' => now(),
                'alasan_penolakan' => null,
                'status_diubah_oleh' => $request->user()->id,
                'waktu_perubahan_status' => now(),
            ]);

            // Memperbarui status jadwal
            $jadwal->update([
                'status' => 'dipesan',
            ]);
        });

        return back()->with(
            'success',
            'Reservasi berhasil dikonfirmasi.'
        );
    }

    // Menolak reservasi
    public function tolak(Request $request, string $id)
    {
        $data = $request->validate([
            'alasan_penolakan' => 'required|string|min:5|max:500',
        ], [
            'alasan_penolakan.required' =>
                'Alasan penolakan wajib diisi.',

            'alasan_penolakan.min' =>
                'Alasan penolakan minimal 5 karakter.',

            'alasan_penolakan.max' =>
                'Alasan penolakan maksimal 500 karakter.',
        ]);

        DB::transaction(function () use ($request, $id, $data) {

            $reservasi = Reservasi::lockForUpdate()
                ->findOrFail($id);

            if ($reservasi->status !== 'pending') {
                throw ValidationException::withMessages([
                    'reservasi' => 'Reservasi sudah diproses.'
                ]);
            }

            // Memperbarui status penolakan
            $reservasi->update([
                'status' => 'rejected',
                'dikonfirmasi_oleh' => $request->user()->id,
                'waktu_konfirmasi' => now(),
                'alasan_penolakan' => $data['alasan_penolakan'],
                'status_diubah_oleh' => $request->user()->id,
                'waktu_perubahan_status' => now(),
            ]);
        });

        return back()->with(
            'success',
            'Reservasi berhasil ditolak.'
        );
    }

    // Memulai pengerjaan
    public function mulai(Request $request, string $id)
    {
        DB::transaction(function () use ($request, $id) {

            $reservasi = Reservasi::lockForUpdate()
                ->findOrFail($id);

            // Memastikan reservasi sudah dikonfirmasi
            if ($reservasi->status !== 'confirmed') {
                throw ValidationException::withMessages([
                    'reservasi' => 'Reservasi belum dikonfirmasi.'
                ]);
            }

            // Memastikan DP sudah diverifikasi Admin
            $dpTerverifikasi = $reservasi->pembayaran()
                ->where('jenis_pembayaran', 'dp')
                ->where('status', 'terverifikasi')
                ->exists();

            if (
                !$dpTerverifikasi ||
                $reservasi->status_pembayaran !== 'dp_terbayar'
            ) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Pengerjaan belum dapat dimulai karena DP belum dibayar atau belum diverifikasi Admin.'
                ]);
            }

            // Memperbarui status pengerjaan
            $reservasi->update([
                'status' => 'in_progress',
                'status_diubah_oleh' => $request->user()->id,
                'waktu_perubahan_status' => now(),
            ]);
        });

        return back()->with(
            'success',
            'Pengerjaan reservasi berhasil dimulai.'
        );
    }

    // Menyelesaikan pengerjaan
    public function selesai(Request $request, string $id)
    {
        DB::transaction(function () use ($request, $id) {

            $reservasi = Reservasi::lockForUpdate()
                ->findOrFail($id);

            // Memastikan reservasi sedang dikerjakan
            if ($reservasi->status !== 'in_progress') {
                throw ValidationException::withMessages([
                    'reservasi' => 'Reservasi belum dalam pengerjaan.'
                ]);
            }

            // Memperbarui status pengerjaan
            $reservasi->update([
                'status' => 'completed',
                'status_diubah_oleh' => $request->user()->id,
                'waktu_perubahan_status' => now(),
            ]);
        });

        return back()->with(
            'success',
            'Pengerjaan reservasi berhasil diselesaikan.'
        );
    }
}
