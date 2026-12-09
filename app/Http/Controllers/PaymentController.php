<?php
namespace App\Http\Controllers;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    // Menampilkan tagihan DP customer
    public function createDp(string $id)
    {
        $reservasi = Reservasi::with('pembayaran')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        // Reservasi harus masih pending atau sudah confirmed
        if (!in_array($reservasi->status, ['pending', 'confirmed'], true)) {
            return redirect()
                ->route('reservasi.show', $id)
                ->with('error', 'Reservasi tidak dapat melakukan pembayaran DP.');
        }

        $dp = (int) ceil($reservasi->total_harga * 0.5);

        // Memeriksa pengajuan DP sebelumnya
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

    // Menyimpan pembayaran DP customer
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
        ]);

        DB::transaction(function () use ($request, $id, $data) {

            $reservasi = Reservasi::where(
                'user_id',
                $request->user()->id
            )
                ->lockForUpdate()
                ->findOrFail($id);

            // Memeriksa status reservasi
            if (!in_array($reservasi->status, ['pending', 'confirmed'], true)) {
                throw ValidationException::withMessages([
                    'reservasi' => 'Reservasi tidak dapat melakukan pembayaran DP.',
                ]);
            }

            // Mencegah pembayaran DP ganda
            $sudahAda = $reservasi->pembayaran()
                ->where('jenis_pembayaran', 'dp')
                ->exists();

            if ($sudahAda) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Pembayaran DP sudah diajukan.',
                ]);
            }

            // Menghitung DP sebesar 50%
            $nominalDp = (int) ceil(
                $reservasi->total_harga * 0.5
            );

            // Menyimpan bukti pembayaran
            $path = $request->file('bukti_pembayaran')
                ->store('bukti-pembayaran', 'public');

            // Mencatat transaksi DP
            $reservasi->pembayaran()->create([
                'user_id' => $request->user()->id,
                'nominal' => $nominalDp,
                'jenis_pembayaran' => 'dp',
                'bukti_pembayaran' => $path,
                'metode_pembayaran' => $data['metode_pembayaran'],
                'status' => 'menunggu',
            ]);
        });

        return redirect()
            ->route('reservasi.show', $id)
            ->with(
                'success',
                'Bukti pembayaran DP berhasil dikirim dan menunggu verifikasi admin.'
            );
    }

    // Verifikasi pembayaran DP oleh Admin
    public function verifikasiDp(Request $request, string $id)
    {
        $data = $request->validate([
            'catatan_admin' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($request, $id, $data) {

            $pembayaran = Pembayaran::lockForUpdate()
                ->findOrFail($id);

            $reservasi = Reservasi::lockForUpdate()
                ->findOrFail($pembayaran->reservasi_id);

            // Memastikan transaksi merupakan DP
            if ($pembayaran->jenis_pembayaran !== 'dp') {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Transaksi ini bukan pembayaran DP.',
                ]);
            }

            // Memastikan pembayaran belum diproses
            if ($pembayaran->status !== 'menunggu') {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Pembayaran sudah diproses.',
                ]);
            }

            // Memastikan status reservasi sesuai
            if (!in_array($reservasi->status, ['pending', 'confirmed'], true)) {
                throw ValidationException::withMessages([
                    'reservasi' => 'Reservasi tidak dalam status yang sesuai.',
                ]);
            }

            // Memperbarui status pembayaran
            $pembayaran->update([
                'status' => 'terverifikasi',
                'diverifikasi_oleh' => $request->user()->id,
                'waktu_verifikasi' => now(),
                'catatan_admin' => $data['catatan_admin'] ?? null,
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
        ]);

        DB::transaction(function () use ($request, $id, $data) {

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
                        'DP belum diverifikasi oleh admin.',
                ]);
            }

            // Menghitung sisa tagihan
            $sisaTagihan = $reservasi->total_harga
                - $reservasi->total_dibayar;

            if ($sisaTagihan <= 0) {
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

            // Mencatat pembayaran pelunasan
            $reservasi->pembayaran()->create([
                'user_id' => $reservasi->user_id,
                'nominal' => $sisaTagihan,
                'jenis_pembayaran' => 'pelunasan',
                'metode_pembayaran' => $data['metode_pembayaran'],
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

    // Menampilkan riwayat pembayaran customer
    public function riwayat()
    {
        $pembayaran = Pembayaran::with('reservasi')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('pembayaran.riwayat', [
            'pembayaran' => $pembayaran,
        ]);
    }

    // Menampilkan halaman pengelolaan pembayaran untuk Admin
    public function index()
    {
        // Pengajuan DP yang menunggu verifikasi
        $pengajuanDp = Pembayaran::with([
            'user',
            'reservasi',
        ])
            ->where('jenis_pembayaran', 'dp')
            ->where('status', 'menunggu')
            ->latest()
            ->get();

        // Reservasi selesai yang belum lunas dan DP-nya sudah terverifikasi
        $reservasiBelumLunas = Reservasi::with([
            'user',
            'pembayaran',
        ])
            ->where('status', 'completed')
            ->where('status_pembayaran', '!=', 'lunas')
            ->whereHas('pembayaran', function ($query) {
                $query->where('jenis_pembayaran', 'dp')
                    ->where('status', 'terverifikasi');
            })
            ->get();

        return view('pembayaran.index', [
            'pengajuanDp' => $pengajuanDp,
            'reservasiBelumLunas' => $reservasiBelumLunas,
        ]);
    }
}