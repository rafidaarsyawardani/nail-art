<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use App\Models\Nailist;
use App\Models\Layanan;
use App\Models\KategoriLayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class KonsultasiController extends Controller
{
    // CUSTOMER: daftar konsultasi miliknya
    public function index(Request $request)
    {
        $role = session('user_role');

        // ADMIN: melihat seluruh konsultasi
        if ($role === 'admin') {
            $data = Konsultasi::with([
                'user',
                'nailist',
                'kategori',
                'layanan'
            ])
                ->latest()
                ->paginate(10);

            return view('konsultasi.index', compact('data', 'role'));
        }

        // CUSTOMER: melihat konsultasi miliknya
        if ($role === 'customer') {
            $data = Konsultasi::with([
                'nailist',
                'kategori',
                'layanan'
            ])
                ->where('user_id', $request->user()->id)
                ->latest()
                ->paginate(10);

            return view('konsultasi.index', compact('data', 'role'));
        }

        // NAILIST: melihat konsultasi yang ditugaskan kepadanya
        if ($role === 'nailist') {
            $nailist = $request->user()->nailist;

            abort_unless(
                $nailist && $nailist->status_aktif,
                403,
                'Akses ditolak.'
            );

            $data = Konsultasi::with([
                'user',
                'kategori',
                'layanan'
            ])
                ->where('nailist_id', $nailist->id)
                ->latest()
                ->paginate(10);

            return view('konsultasi.index', compact('data', 'role'));
        }

        abort(403, 'Akses ditolak.');
    }

    // CUSTOMER: form pengajuan konsultasi
    public function create()
    {
        abort_unless(
            session('user_role') === 'customer',
            403,
            'Akses ditolak.'
        );

        $nailist = Nailist::where('status_aktif', true)
            ->orderBy('nama_nailist')
            ->get();

        $kategori = KategoriLayanan::orderBy('nama_kategori')
            ->get();

        return view('konsultasi.create', compact(
            'nailist',
            'kategori'
        ));
    }

    // CUSTOMER: menyimpan pengajuan konsultasi
    public function store(Request $request)
    {
        abort_unless(
            session('user_role') === 'customer',
            403,
            'Akses ditolak.'
        );

        $data = $request->validate([
            'nailist_id' => 'required|integer|exists:nailist,id',
            'kategori_id' => 'required|integer|exists:kategori_layanan,id',
            'foto_kondisi' => 'required|image|max:5120',
            'foto_referensi' => 'nullable|image|max:5120',
            'budget_min' => 'required|integer|min:0',
            'budget_max' => 'required|integer|gte:budget_min',
            'permintaan_khusus' => 'nullable|string|max:2000',
        ]);

        $nailist = Nailist::where('status_aktif', true)
            ->findOrFail($data['nailist_id']);

        $fotoKondisi = $request->file('foto_kondisi')
            ->store('konsultasi/kondisi', 'public');

        $fotoReferensi = $request->hasFile('foto_referensi')
            ? $request->file('foto_referensi')
                ->store('konsultasi/referensi', 'public')
            : null;

        try {
            $konsultasi = Konsultasi::create([
                'user_id' => $request->user()->id,
                'nailist_id' => $nailist->id,
                'kategori_id' => $data['kategori_id'],
                'foto_kondisi' => $fotoKondisi,
                'foto_referensi' => $fotoReferensi,
                'budget_min' => $data['budget_min'],
                'budget_max' => $data['budget_max'],
                'permintaan_khusus' => $data['permintaan_khusus'] ?? null,
                'status' => 'pending',
            ]);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($fotoKondisi);

            if ($fotoReferensi) {
                Storage::disk('public')->delete($fotoReferensi);
            }

            throw $e;
        }

        return redirect()
            ->route('konsultasi.show', $konsultasi->id)
            ->with('success', 'Konsultasi berhasil diajukan.');
    }

    // CUSTOMER / NAILIST: melihat detail konsultasi
    public function show(Request $request, string $id)
    {
        $role = session('user_role');

        $konsultasi = Konsultasi::with([
            'user',
            'nailist',
            'kategori',
            'layanan'
        ])->findOrFail($id);

        if ($role === 'customer') {
            abort_unless(
                $konsultasi->user_id == $request->user()->id,
                403,
                'Akses ditolak.'
            );
        } elseif ($role === 'nailist') {
            $nailist = $request->user()->nailist;

            abort_unless(
                $nailist &&
                $nailist->status_aktif &&
                $konsultasi->nailist_id == $nailist->id,
                403,
                'Akses ditolak.'
            );
        } elseif ($role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $layanan = collect();

        if ($role === 'nailist') {
            $layanan = Layanan::where('status_aktif', true)
                ->orderBy('nama_layanan')
                ->get();
        }

        return view('konsultasi.show', compact(
            'konsultasi',
            'role',
            'layanan'
        ));
    }

    // NAILIST: memberikan respons konsultasi
    public function respond(Request $request, string $id)
    {
        abort_unless(
            session('user_role') === 'nailist',
            403,
            'Akses ditolak.'
        );

        $data = $request->validate([
            'layanan_id' => 'required|integer|exists:layanan,id',
            'rekomendasi_desain' => 'required|string|max:3000',
            'estimasi_harga' => 'required|integer|min:0',
            'estimasi_durasi' => 'required|integer|min:1',
        ]);

        $nailist = $request->user()->nailist;

        abort_unless(
            $nailist && $nailist->status_aktif,
            403,
            'Akses ditolak.'
        );

        DB::transaction(function () use ($id, $data, $nailist) {
            $konsultasi = Konsultasi::where('nailist_id', $nailist->id)
                ->lockForUpdate()
                ->findOrFail($id);

            if ($konsultasi->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Konsultasi ini sudah direspons.'
                ]);
            }

            $layanan = Layanan::where('status_aktif', true)
                ->findOrFail($data['layanan_id']);

            $konsultasi->update([
                'layanan_id' => $layanan->id,
                'rekomendasi_desain' => $data['rekomendasi_desain'],
                'estimasi_harga' => $data['estimasi_harga'],
                'estimasi_durasi' => $data['estimasi_durasi'],
                'status' => 'responded',
                'responded_at' => now(),
            ]);
        });

        return redirect()
            ->route('konsultasi.show', $id)
            ->with('success', 'Respons konsultasi berhasil dikirim.');
    }

    // CUSTOMER: menyelesaikan konsultasi
    public function complete(Request $request, string $id)
    {
        abort_unless(
            session('user_role') === 'customer',
            403,
            'Akses ditolak.'
        );

        $konsultasi = Konsultasi::where(
            'user_id',
            $request->user()->id
        )->findOrFail($id);

        if ($konsultasi->status !== 'responded') {
            throw ValidationException::withMessages([
                'status' => 'Hanya konsultasi yang sudah direspons yang dapat diselesaikan.'
            ]);
        }

        $konsultasi->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return redirect()
            ->route('konsultasi.show', $id)
            ->with('success', 'Konsultasi berhasil diselesaikan.');
    }

    // ADMIN: memantau seluruh konsultasi
    public function adminIndex()
    {
        abort_unless(
            session('user_role') === 'admin',
            403,
            'Akses ditolak.'
        );

        $data = Konsultasi::with([
            'user',
            'nailist',
            'kategori',
            'layanan'
        ])
            ->latest()
            ->paginate(10);

        $role = 'admin';

        return view('konsultasi.index', compact('data', 'role'));
    }
}
