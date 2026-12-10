<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    // Menampilkan tagihan DP Customer
    public function createDp(string $id)
    {
        $reservasi = Reservasi::with('pembayaran')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        if (!in_array($reservasi->status, ['pending', 'confirmed'], true)) {
            return redirect()
                ->route('reservasi.show', $id)
                ->with('error', 'Reservasi tidak dapat melakukan pembayaran DP.');
        }

        $dp = (int) ceil($reservasi->total_harga * 0.5);

        $pembayaranDp = $reservasi->pembayaran
            ->firstWhere('jenis_pembayaran', 'dp');

        if ($pembayaranDp) {
            return redirect()
                ->route('reservasi.show', $id)
                ->with('error', 'Pengajuan pembayaran DP sudah tersedia.');
        }

        return view('pembayaran.dp', [
            'reservasi' => $reservasi,
            'dp' => $dp,
        ]);
    }

    // Menyimpan pembayaran DP Customer
    public function storeDp(Request $request, string $id)
    {
        $data = $request->validate([
            'bukti_pembayaran' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
            'metode_pembayaran' => [
                'required',
                'in:qris,transfer_bank',
            ],
        ], [
            'bukti_pembayaran.required' =>
                'Bukti pembayaran wajib diunggah.',
            'bukti_pembayaran.image' =>
                'Bukti pembayaran harus berupa gambar.',
            'bukti_pembayaran.mimes' =>
                'Format gambar harus JPG, JPEG, atau PNG.',
            'bukti_pembayaran.max' =>
                'Ukuran gambar maksimal 2 MB.',
            'metode_pembayaran.required' =>
                'Metode pembayaran wajib dipilih.',
            'metode_pembayaran.in' =>
                'Metode pembayaran tidak valid.',
        ]);

        $path = null;

        try {
            DB::transaction(function () use (
                $request,
                $id,
                $data,
                &$path
            ) {
                // Customer hanya dapat membayar reservasi sendiri
                $reservasi = Reservasi::where(
                    'user_id',
                    $request->user()->id
                )
                    ->lockForUpdate()
                    ->findOrFail($id);

                // Memeriksa status reservasi
                if (!in_array($reservasi->status, [
                    'pending',
                    'confirmed'
                ], true)) {
                    throw ValidationException::withMessages([
                        'reservasi' =>
                            'Reservasi tidak dapat melakukan pembayaran DP.',
                    ]);
                }

                // Mencegah pembayaran DP ganda
                $sudahAda = $reservasi->pembayaran()
                    ->where('jenis_pembayaran', 'dp')
                    ->exists();

                if ($sudahAda) {
                    throw ValidationException::withMessages([
                        'pembayaran' =>
                            'Pembayaran DP sudah diajukan.',
                    ]);
                }

                // Menghitung nominal DP dari database
                $nominalDp = (int) ceil(
                    $reservasi->total_harga * 0.5
                );

                // Menyimpan bukti pembayaran
                $path = $request->file('bukti_pembayaran')
                    ->store('bukti-pembayaran', 'public');

                if (!$path) {
                    throw ValidationException::withMessages([
                        'bukti_pembayaran' =>
                            'Bukti pembayaran gagal disimpan.',
                    ]);
                }

                // Mencatat transaksi DP
                $reservasi->pembayaran()->create([
                    'user_id' => $request->user()->id,
                    'nominal' => $nominalDp,
                    'jenis_pembayaran' => 'dp',
                    'bukti_pembayaran' => $path,
                    'metode_pembayaran' =>
                        $data['metode_pembayaran'],
                    'status' => 'menunggu',
                ]);
            });
        } catch (\Throwable $e) {
            // Menghapus file apabila transaksi gagal
            if ($path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        return redirect()
            ->route('reservasi.show', $id)
            ->with(
                'success',
                'Bukti pembayaran DP berhasil dikirim dan menunggu verifikasi Admin.'
            );
    }

    // Verifikasi pembayaran DP oleh Admin
    public function verifikasiDp(Request $request, string $id)
    {
        $data = $request->validate([
            'catatan_admin' => 'nullable|string|max:500',
        ]);

        $reservasiId = Pembayaran::findOrFail($id)
            ->reservasi_id;

        DB::transaction(function () use (
            $request,
            $id,
            $data,
            $reservasiId
        ) {
            // Mengunci reservasi terlebih dahulu
            $reservasi = Reservasi::lockForUpdate()
                ->findOrFail($reservasiId);

            // Mengunci transaksi pembayaran
            $pembayaran = Pembayaran::where(
                'reservasi_id',
                $reservasi->id
            )
                ->lockForUpdate()
                ->findOrFail($id);

            // Memastikan transaksi merupakan DP
            if ($pembayaran->jenis_pembayaran !== 'dp') {
                throw ValidationException::withMessages([
                    'pembayaran' =>
                        'Transaksi ini bukan pembayaran DP.',
                ]);
            }

            // Memastikan pembayaran belum diproses
            if ($pembayaran->status !== 'menunggu') {
                throw ValidationException::withMessages([
                    'pembayaran' =>
                        'Pembayaran sudah diproses.',
                ]);
            }

            // Memastikan pembayaran milik Customer terkait
            if ($pembayaran->user_id != $reservasi->user_id) {
                throw ValidationException::withMessages([
                    'pembayaran' =>
                        'Data pembayaran tidak sesuai dengan reservasi.',
                ]);
            }

            // Memastikan status reservasi sesuai
            if (!in_array($reservasi->status, [
                'pending',
                'confirmed'
            ], true)) {
                throw ValidationException::withMessages([
                    'reservasi' =>
                        'Reservasi tidak dalam status yang sesuai.',
                ]);
            }

            // Memeriksa nominal DP
            $nominalDp = (int) ceil(
                $reservasi->total_harga * 0.5
            );

            if ($pembayaran->nominal != $nominalDp) {
                throw ValidationException::withMessages([
                    'pembayaran' =>
                        'Nominal pembayaran DP tidak sesuai.',
                ]);
            }

            // Memastikan belum ada DP lain yang terverifikasi
            $dpTerverifikasi = $reservasi->pembayaran()
                ->where('jenis_pembayaran', 'dp')
                ->where('status', 'terverifikasi')
                ->exists();

            if ($dpTerverifikasi) {
                throw ValidationException::withMessages([
                    'pembayaran' =>
                        'DP reservasi ini sudah terverifikasi.',
                ]);
            }

            // Memperbarui status pembayaran
            $pembayaran->update([
                'status' => 'terverifikasi',
                'diverifikasi_oleh' => $request->user()->id,
                'waktu_verifikasi' => now(),
                'catatan_admin' =>
                    $data['catatan_admin'] ?? null,
            ]);

            // Memperbarui status pembayaran reservasi
            $reservasi->update([
                'status_pembayaran' => 'dp_terbayar',
                'total_dibayar' => $pembayaran->nominal,
            ]);
        });

        return back()->with(
            'success',
            'Pembayaran DP berhasil diverifikasi.'
        );
    }

    // Mencatat pelunasan setelah pengerjaan selesai
    public function catatPelunasan(Request $request, string $id)
    {
        $data = $request->validate([
            'metode_pembayaran' => [
                'required',
                'in:tunai,qris,transfer_bank',
            ],
        ], [
            'metode_pembayaran.required' =>
                'Metode pembayaran wajib dipilih.',
            'metode_pembayaran.in' =>
                'Metode pembayaran tidak valid.',
        ]);

        DB::transaction(function () use (
            $request,
            $id,
            $data
        ) {
            $reservasi = Reservasi::lockForUpdate()
                ->findOrFail($id);

            // Memastikan pengerjaan sudah selesai
            if ($reservasi->status !== 'completed') {
                throw ValidationException::withMessages([
                    'reservasi' =>
                        'Pelunasan hanya dapat dilakukan setelah nail art selesai.',
                ]);
            }

            // Memastikan DP sudah diverifikasi
            $dpTerverifikasi = $reservasi->pembayaran()
                ->where('jenis_pembayaran', 'dp')
                ->where('status', 'terverifikasi')
                ->exists();

            if (!$dpTerverifikasi) {
                throw ValidationException::withMessages([
                    'pembayaran' =>
                        'DP belum diverifikasi oleh Admin.',
                ]);
            }

            // Menghitung sisa tagihan
            $sisaTagihan = $reservasi->total_harga
                - $reservasi->total_dibayar;

            if (
                $sisaTagihan <= 0 ||
                $reservasi->status_pembayaran === 'lunas'
            ) {
                throw ValidationException::withMessages([
                    'pembayaran' =>
                        'Reservasi sudah lunas.',
                ]);
            }

            // Mencegah pencatatan pelunasan ganda
            $sudahLunas = $reservasi->pembayaran()
                ->where('jenis_pembayaran', 'pelunasan')
                ->exists();

            if ($sudahLunas) {
                throw ValidationException::withMessages([
                    'pembayaran' =>
                        'Pelunasan sudah pernah dicatat.',
                ]);
            }

            // Mencatat transaksi pelunasan
            $reservasi->pembayaran()->create([
                'user_id' => $reservasi->user_id,
                'nominal' => $sisaTagihan,
                'jenis_pembayaran' => 'pelunasan',
                'metode_pembayaran' =>
                    $data['metode_pembayaran'],
                'status' => 'terverifikasi',
                'diverifikasi_oleh' => $request->user()->id,
                'waktu_verifikasi' => now(),
                'dicatat_oleh' => $request->user()->id,
                'bukti_pembayaran' => null,
            ]);

            // Memperbarui total pembayaran reservasi
            $reservasi->update([
                'total_dibayar' => $reservasi->total_harga,
                'status_pembayaran' => 'lunas',
            ]);
        });

        return back()->with(
            'success',
            'Pelunasan berhasil dicatat. Reservasi sudah lunas.'
        );
    }

    // Menampilkan riwayat pembayaran Customer
    public function riwayat(Request $request)
    {
        $filter = $request->validate([
            'jenis' => 'nullable|in:dp,pelunasan',
            'status' => 'nullable|in:menunggu,terverifikasi',
        ]);

        $jenis = $filter['jenis'] ?? null;
        $status = $filter['status'] ?? null;

        $pembayaran = Pembayaran::with('reservasi')
            ->where('user_id', Auth::id())
            ->when($jenis !== null, function ($query) use ($jenis) {
                $query->where('jenis_pembayaran', $jenis);
            })
            ->when($status !== null, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pembayaran.riwayat', [
            'pembayaran' => $pembayaran,
            'jenis' => $jenis,
            'status' => $status,
        ]);
    }

    // Menampilkan halaman pembayaran Admin
    public function index(Request $request)
    {
        $filter = $request->validate([
            'cari' => 'nullable|string|max:100',
        ]);

        $cari = $filter['cari'] ?? null;

        // Pengajuan DP yang menunggu verifikasi
        $pengajuanDp = Pembayaran::with([
                'user',
                'reservasi',
            ])
            ->where('jenis_pembayaran', 'dp')
            ->where('status', 'menunggu')
            ->whereHas('reservasi', function ($query) {
                $query->whereIn('status', [
                    'pending',
                    'confirmed',
                ]);
            })
            ->when($cari !== null, function ($query) use ($cari) {

                $query->where(function ($q) use ($cari) {

                    $q->whereHas('user', function ($user) use ($cari) {
                        $user->where('name', 'ilike', '%' . $cari . '%');
                    });

                    if (ctype_digit($cari)) {
                        $q->orWhere('reservasi_id', $cari);
                    }

                });

            })
            ->latest()
            ->paginate(10, ['*'], 'dp_page')
            ->withQueryString();

        // Reservasi selesai yang belum lunas
        $reservasiBelumLunas = Reservasi::with([
                'user',
                'pembayaran',
            ])
            ->where('status', 'completed')
            ->where('status_pembayaran', '!=', 'lunas')
            ->whereColumn('total_harga', '>', 'total_dibayar')
            ->whereHas('pembayaran', function ($query) {
                $query->where('jenis_pembayaran', 'dp')
                    ->where('status', 'terverifikasi');
            })
            ->when($cari !== null, function ($query) use ($cari) {

                $query->where(function ($q) use ($cari) {

                    $q->whereHas('user', function ($user) use ($cari) {
                        $user->where('name', 'ilike', '%' . $cari . '%');
                    });

                    if (ctype_digit($cari)) {
                        $q->orWhere('id', $cari);
                    }

                });

            })
            ->latest()
            ->paginate(10, ['*'], 'pelunasan_page')
            ->withQueryString();

        return view('pembayaran.index', [
            'pengajuanDp' => $pengajuanDp,
            'reservasiBelumLunas' => $reservasiBelumLunas,
            'cari' => $cari,
        ]);
    }
}
