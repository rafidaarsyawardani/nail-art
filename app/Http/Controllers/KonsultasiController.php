<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use App\Models\KategoriLayanan;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class KonsultasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Konsultasi::with(['user', 'kategori', 'layanan', 'admin']);

        if (session('user_role') === 'customer') {
            $query->where('user_id', $request->user()->id);
        }

        $konsultasis = $query->latest()->get();

        return view('konsultasi.index', compact('konsultasis'));
    }
    public function create()
    {
        $kategori = KategoriLayanan::all();

        return view('konsultasi.create', compact('kategori'));
    }    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategori_layanan,id',
            'foto_kondisi' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'foto_referensi' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'budget_min' => 'required|integer|min:0',
            'budget_max' => 'required|integer|gte:budget_min',
            'permintaan_khusus' => 'nullable|string|max:1000',
        ]);

        $fotoKondisi = null;
        $fotoReferensi = null;

        try {
            $fotoKondisi = $request->file('foto_kondisi')
                ->store('konsultasi/kondisi', 'public');

            if ($request->hasFile('foto_referensi')) {
                $fotoReferensi = $request->file('foto_referensi')
                    ->store('konsultasi/referensi', 'public');
            }

            DB::transaction(function () use (
                $validated,
                $request,
                $fotoKondisi,
                $fotoReferensi
            ) {
                Konsultasi::create([
                    'user_id' => $request->user()->id,
                    'kategori_id' => $validated['kategori_id'],
                    'foto_kondisi' => $fotoKondisi,
                    'foto_referensi' => $fotoReferensi,
                    'budget_min' => $validated['budget_min'],
                    'budget_max' => $validated['budget_max'],
                    'permintaan_khusus' => $validated['permintaan_khusus'] ?? null,
                    'status' => 'pending',
                ]);
            });
        } catch (\Throwable $e) {
            if ($fotoKondisi) {
                Storage::disk('public')->delete($fotoKondisi);
            }

            if ($fotoReferensi) {
                Storage::disk('public')->delete($fotoReferensi);
            }

            throw $e;
        }

        return redirect()
            ->route('konsultasi.index')
            ->with('success', 'Pengajuan konsultasi berhasil dikirim.');
    }
    public function show(Request $request, $id)
    {
        $konsultasi = Konsultasi::with([
            'user',
            'kategori',
            'layanan',
            'admin',
        ])->findOrFail($id);

        // Customer hanya boleh melihat konsultasi miliknya
        if (
            session('user_role') === 'customer' &&
            $konsultasi->user_id !== $request->user()->id
        ) {
            abort(403, 'Akses ditolak.');
        }

        // Mengambil layanan aktif sesuai kategori konsultasi
        $layanan = Layanan::where('kategori_id', $konsultasi->kategori_id)
            ->where('status_aktif', true)
            ->get();

        return view('konsultasi.show', compact(
            'konsultasi',
            'layanan'
        ));
    }
    public function respond(Request $request, $id)
    {
        $validated = $request->validate([
            'layanan_id' => 'nullable|exists:layanan,id',
            'rekomendasi_desain' => 'required|string',
            'estimasi_harga' => 'required|integer|min:0',
            'estimasi_durasi' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated, $request, $id) {
            $konsultasi = Konsultasi::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($konsultasi->status !== 'pending') {
                abort(403, 'Konsultasi sudah ditangani.');
            }

            // Pastikan layanan rekomendasi berasal dari kategori yang dipilih
            if (!empty($validated['layanan_id'])) {
                $layanan = Layanan::findOrFail($validated['layanan_id']);

                if ($layanan->kategori_id !== $konsultasi->kategori_id) {
                    abort(422, 'Layanan tidak sesuai dengan kategori konsultasi.');
                }
            }

            $konsultasi->update([
                'layanan_id' => $validated['layanan_id'] ?? null,
                'rekomendasi_desain' => $validated['rekomendasi_desain'],
                'estimasi_harga' => $validated['estimasi_harga'],
                'estimasi_durasi' => $validated['estimasi_durasi'],
                'admin_id' => $request->user()->id,
                'status' => 'completed',
                'responded_at' => now(),
            ]);
        });

        return redirect()
            ->route('konsultasi.show', $id)
            ->with('success', 'Hasil konsultasi berhasil dikirim.');
    }

}
