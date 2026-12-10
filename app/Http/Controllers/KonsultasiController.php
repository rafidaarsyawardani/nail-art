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
    // Daftar konsultasi berdasarkan role
    public function index(Request $request)
    {
        $role = session('user_role');

        $filter = $request->validate([
            'cari' => 'nullable|string|max:100',
            'status' => 'nullable|in:pending,responded,completed',
            'kategori_id' => 'nullable|integer|exists:kategori_layanan,id',
            'tanggal' => 'nullable|date_format:Y-m-d',
        ]);

        $cari = $filter['cari'] ?? null;
        $status = $filter['status'] ?? null;
        $kategoriId = $filter['kategori_id'] ?? null;
        $tanggal = $filter['tanggal'] ?? null;

        $query = Konsultasi::with([
            'user',
            'nailist',
            'kategori',
            'layanan',
            'pemberiRespons',
        ]);

        // Membatasi data berdasarkan role
        if ($role === 'customer') {

            $query->where(
                'user_id',
                $request->user()->id
            );

        } elseif ($role === 'nailist') {

            $nailist = $request->user()->nailist;

            abort_unless(
                $nailist && $nailist->status_aktif,
                403,
                'Akses ditolak.'
            );

            $query->where(
                'nailist_id',
                $nailist->id
            );

        } elseif ($role !== 'admin') {

            abort(403, 'Akses ditolak.');

        }

        // Pencarian konsultasi
        if ($cari !== null) {

            $query->where(function ($q) use ($cari, $role) {

                $q->whereHas('kategori', function ($kategori) use ($cari) {

                    $kategori->where(
                        'nama_kategori',
                        'ilike',
                        '%' . $cari . '%'
                    );

                });

                $q->orWhereHas('layanan', function ($layanan) use ($cari) {

                    $layanan->where(
                        'nama_layanan',
                        'ilike',
                        '%' . $cari . '%'
                    );

                });

                if ($role !== 'customer') {

                    $q->orWhereHas('user', function ($user) use ($cari) {

                        $user->where(
                            'name',
                            'ilike',
                            '%' . $cari . '%'
                        );

                    });

                }

                if ($role !== 'nailist') {

                    $q->orWhereHas('nailist', function ($nailist) use ($cari) {

                        $nailist->where(
                            'nama_nailist',
                            'ilike',
                            '%' . $cari . '%'
                        );

                    });

                }

            });

        }

        // Filter status konsultasi
        if ($status !== null) {
            $query->where('status', $status);
        }

        // Filter kategori layanan
        if ($kategoriId !== null) {
            $query->where('kategori_id', $kategoriId);
        }

        // Filter tanggal pengajuan
        if ($tanggal !== null) {
            $query->whereDate('created_at', $tanggal);
        }

        $data = $query->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $kategori = KategoriLayanan::orderBy(
            'nama_kategori'
        )->get();

        return view('konsultasi.index', [
            'data' => $data,
            'role' => $role,
            'cari' => $cari,
            'status' => $status,
            'kategori' => $kategori,
            'kategoriId' => $kategoriId,
            'tanggal' => $tanggal,
        ]);
    }

    // Form pengajuan konsultasi Customer
    public function create()
    {
        abort_unless(
            session('user_role') === 'customer',
            403,
            'Akses ditolak.'
        );

        // Nailist aktif yang memiliki akun login
        $nailist = Nailist::where('status_aktif', true)
            ->whereHas('user.userRole.role', function ($query) {

                $query->where('nama_role', 'nailist');

            })
            ->orderBy('nama_nailist')
            ->get();

        $kategori = KategoriLayanan::orderBy(
            'nama_kategori'
        )->get();

        return view('konsultasi.create', [
            'nailist' => $nailist,
            'kategori' => $kategori,
        ]);
    }

    // Menyimpan pengajuan konsultasi
    public function store(Request $request)
    {
        abort_unless(
            session('user_role') === 'customer',
            403,
            'Akses ditolak.'
        );

        $data = $request->validate([
            'nailist_id' =>
                'required|integer|exists:nailist,id',

            'kategori_id' =>
                'required|integer|exists:kategori_layanan,id',

            'foto_kondisi' =>
                'required|image|mimes:jpg,jpeg,png,webp|max:5120',

            'foto_referensi' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            'budget_min' =>
                'required|integer|min:0|max:2147483647',

            'budget_max' =>
                'required|integer|gte:budget_min|max:2147483647',

            'permintaan_khusus' =>
                'nullable|string|max:2000',

        ], [
            'nailist_id.required' =>
                'Pilih Nailist terlebih dahulu.',

            'kategori_id.required' =>
                'Pilih kategori layanan.',

            'foto_kondisi.required' =>
                'Foto kondisi kuku wajib diunggah.',

            'foto_kondisi.max' =>
                'Ukuran foto kondisi maksimal 5 MB.',

            'foto_referensi.max' =>
                'Ukuran foto referensi maksimal 5 MB.',

            'budget_max.gte' =>
                'Budget maksimal tidak boleh kurang dari budget minimal.',
        ]);

        $fotoKondisi = null;
        $fotoReferensi = null;

        try {

            $konsultasi = DB::transaction(function () use (
                $request,
                $data,
                &$fotoKondisi,
                &$fotoReferensi
            ) {

                // Memastikan Nailist aktif dan memiliki akun
                $nailist = Nailist::where('status_aktif', true)
                    ->whereHas('user.userRole.role', function ($query) {

                        $query->where('nama_role', 'nailist');

                    })
                    ->lockForUpdate()
                    ->find($data['nailist_id']);

                if (!$nailist) {

                    throw ValidationException::withMessages([
                        'nailist_id' =>
                            'Nailist tidak aktif atau belum memiliki akun login.'
                    ]);

                }

                // Menyimpan foto kondisi secara privat
                $fotoKondisi = $request->file('foto_kondisi')
                    ->store('konsultasi/kondisi', 'local');

                if (!$fotoKondisi) {

                    throw ValidationException::withMessages([
                        'foto_kondisi' =>
                            'Foto kondisi gagal disimpan.'
                    ]);

                }

                // Menyimpan foto referensi jika tersedia
                if ($request->hasFile('foto_referensi')) {

                    $fotoReferensi = $request
                        ->file('foto_referensi')
                        ->store('konsultasi/referensi', 'local');

                    if (!$fotoReferensi) {

                        throw ValidationException::withMessages([
                            'foto_referensi' =>
                                'Foto referensi gagal disimpan.'
                        ]);

                    }

                }

                // Menyimpan data konsultasi
                return Konsultasi::create([
                    'user_id' => $request->user()->id,
                    'nailist_id' => $nailist->id,
                    'kategori_id' => $data['kategori_id'],
                    'foto_kondisi' => $fotoKondisi,
                    'foto_referensi' => $fotoReferensi,
                    'budget_min' => $data['budget_min'],
                    'budget_max' => $data['budget_max'],
                    'permintaan_khusus' =>
                        $data['permintaan_khusus'] ?? null,
                    'status' => 'pending',
                ]);

            });

        } catch (\Throwable $e) {

            // Menghapus foto apabila transaksi gagal
            if ($fotoKondisi) {
                Storage::disk('local')->delete($fotoKondisi);
            }

            if ($fotoReferensi) {
                Storage::disk('local')->delete($fotoReferensi);
            }

            throw $e;

        }

        return redirect()
            ->route('konsultasi.show', $konsultasi->id)
            ->with(
                'success',
                'Konsultasi berhasil diajukan.'
            );
    }

    // Menampilkan detail konsultasi
    public function show(Request $request, string $id)
    {
        $role = session('user_role');

        $konsultasi = Konsultasi::with([
            'user',
            'nailist',
            'kategori',
            'layanan',
            'pemberiRespons',
        ])->findOrFail($id);

        $this->periksaAkses($request, $konsultasi);

        $layanan = collect();

        // Layanan untuk form respons Nailist
        if (
            $role === 'nailist' &&
            $konsultasi->status === 'pending'
        ) {

            $layanan = Layanan::where('status_aktif', true)
                ->orderBy('nama_layanan')
                ->get();

        }

        return view('konsultasi.show', [
            'konsultasi' => $konsultasi,
            'role' => $role,
            'layanan' => $layanan,
        ]);
    }

    // Nailist memberikan respons konsultasi
    public function respond(Request $request, string $id)
    {
        abort_unless(
            session('user_role') === 'nailist',
            403,
            'Akses ditolak.'
        );

        $data = $request->validate([
            'layanan_id' =>
                'required|integer|exists:layanan,id',

            'rekomendasi_desain' =>
                'required|string|max:3000',

            'estimasi_harga' =>
                'required|integer|min:0|max:2147483647',

            'estimasi_durasi' =>
                'required|integer|min:1|max:2147483647',
        ]);

        DB::transaction(function () use (
            $request,
            $id,
            $data
        ) {

            // Mengambil Nailist berdasarkan akun yang login
            $nailist = Nailist::where(
                'user_id',
                $request->user()->id
            )
                ->where('status_aktif', true)
                ->lockForUpdate()
                ->first();

            abort_unless(
                $nailist,
                403,
                'Akses ditolak.'
            );

            $konsultasi = Konsultasi::lockForUpdate()
                ->findOrFail($id);

            // Memastikan konsultasi ditugaskan kepada Nailist ini
            abort_unless(
                $konsultasi->nailist_id == $nailist->id,
                403,
                'Akses ditolak.'
            );

            // Mencegah respons ganda
            if ($konsultasi->status !== 'pending') {

                throw ValidationException::withMessages([
                    'status' =>
                        'Konsultasi ini sudah direspons.'
                ]);

            }

            // Memastikan layanan masih aktif
            $layanan = Layanan::where('status_aktif', true)
                ->find($data['layanan_id']);

            if (!$layanan) {

                throw ValidationException::withMessages([
                    'layanan_id' =>
                        'Layanan tidak aktif atau tidak tersedia.'
                ]);

            }

            // Menyimpan respons konsultasi
            $konsultasi->update([
                'layanan_id' => $layanan->id,
                'rekomendasi_desain' =>
                    $data['rekomendasi_desain'],
                'estimasi_harga' =>
                    $data['estimasi_harga'],
                'estimasi_durasi' =>
                    $data['estimasi_durasi'],
                'status' => 'responded',
                'responded_by' => $request->user()->id,
                'responded_at' => now(),
            ]);

        });

        return redirect()
            ->route('konsultasi.show', $id)
            ->with(
                'success',
                'Respons konsultasi berhasil dikirim.'
            );
    }

    // Customer menyelesaikan konsultasi
    public function complete(Request $request, string $id)
    {
        abort_unless(
            session('user_role') === 'customer',
            403,
            'Akses ditolak.'
        );

        DB::transaction(function () use ($request, $id) {

            $konsultasi = Konsultasi::lockForUpdate()
                ->findOrFail($id);

            // Memeriksa kepemilikan konsultasi
            abort_unless(
                $konsultasi->user_id == $request->user()->id,
                403,
                'Akses ditolak.'
            );

            // Memastikan konsultasi sudah direspons
            if ($konsultasi->status !== 'responded') {

                throw ValidationException::withMessages([
                    'status' =>
                        'Hanya konsultasi yang sudah direspons yang dapat diselesaikan.'
                ]);

            }

            $konsultasi->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

        });

        return redirect()
            ->route('konsultasi.show', $id)
            ->with(
                'success',
                'Konsultasi berhasil diselesaikan.'
            );
    }

    // Menampilkan foto konsultasi secara aman
    public function foto(
        Request $request,
        string $id,
        string $jenis
    ) {
        $konsultasi = Konsultasi::findOrFail($id);

        $this->periksaAkses($request, $konsultasi);

        $path = match ($jenis) {
            'kondisi' => $konsultasi->foto_kondisi,
            'referensi' => $konsultasi->foto_referensi,
            default => null,
        };

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        abort_unless(
            $path && $disk->exists($path),
            404,
            'Foto tidak ditemukan.'
        );

        return $disk->response(
            $path,
            null,
            [
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    // Memeriksa hak akses terhadap konsultasi
    private function periksaAkses(
        Request $request,
        Konsultasi $konsultasi
    ): void
    {
        $role = session('user_role');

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
    }

    // Admin memantau seluruh konsultasi
    public function adminIndex(Request $request)
    {
        abort_unless(
            session('user_role') === 'admin',
            403,
            'Akses ditolak.'
        );

        return $this->index($request);
    }
}
