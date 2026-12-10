<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\KategoriLayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;

class LayananController extends Controller
{
    // Menampilkan daftar layanan
    public function index(Request $request)
    {
        $filter = $request->validate([
            'cari' => 'nullable|string|max:100',
            'kategori_id' => 'nullable|integer|exists:kategori_layanan,id',
            'status' => 'nullable|in:1,0',
        ]);

        $cari = $filter['cari'] ?? '';
        $kategoriId = $filter['kategori_id'] ?? null;
        $status = $filter['status'] ?? null;

        $role = $request->user()?->userRole?->role?->nama_role;

        $query = Layanan::with('kategori');

        // Filter status berdasarkan role
        if ($role !== 'admin') {
            $query->where('status_aktif', true);

            $status = null;
        } elseif ($status !== null) {
            $query->where('status_aktif', (bool) $status);
        }

        // Filter nama layanan
        if ($cari !== '') {
            $query->where(
                'nama_layanan',
                'ilike',
                '%' . $cari . '%'
            );
        }

        // Filter kategori layanan
        if ($kategoriId) {
            $query->where('kategori_id', $kategoriId);
        }

        $data = $query->orderBy('nama_layanan')
            ->paginate(8)
            ->withQueryString();

        $kategori = KategoriLayanan::orderBy('nama_kategori')
            ->get();

        return view('layanan.index', [
            'data' => $data,
            'cari' => $cari,
            'kategori' => $kategori,
            'kategoriId' => $kategoriId,
            'status' => $status,
            'role' => $role,
        ]);
    }

    // Menampilkan form tambah layanan
    public function create()
    {
        $kategori = KategoriLayanan::orderBy('nama_kategori')
            ->get();

        $layanan = new Layanan();

        return view('layanan.create', [
            'kategori' => $kategori,
            'layanan' => $layanan,
        ]);
    }

    // Menyimpan layanan baru
    public function store(Request $request)
    {
        $data = $this->validasi($request);

        unset($data['gambar']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->simpanGambar($request);
        }

        try {
            Layanan::create($data);
        } catch (\Throwable $e) {
            if (!empty($data['gambar'])) {
                Storage::disk('public')->delete($data['gambar']);
            }

            throw $e;
        }

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    // Menampilkan detail layanan
    public function show(Request $request, string $id)
    {
        $layanan = Layanan::with('kategori')->findOrFail($id);

        $role = $request->user()?->userRole?->role?->nama_role;

        if (!$layanan->status_aktif && $role !== 'admin') {
            abort(404);
        }

        return view('layanan.show', [
            'layanan' => $layanan,
        ]);
    }

    // Menampilkan form edit layanan
    public function edit(string $id)
    {
        $layanan = Layanan::findOrFail($id);

        $kategori = KategoriLayanan::orderBy('nama_kategori')
            ->get();

        return view('layanan.edit', [
            'layanan' => $layanan,
            'kategori' => $kategori,
        ]);
    }

    // Memperbarui layanan
    public function update(Request $request, string $id)
    {
        $layanan = Layanan::findOrFail($id);

        $data = $this->validasi($request);

        unset($data['gambar']);

        $gambarLama = $layanan->gambar;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->simpanGambar($request);
        }

        try {
            $layanan->update($data);
        } catch (\Throwable $e) {
            if (!empty($data['gambar'])) {
                Storage::disk('public')->delete($data['gambar']);
            }

            throw $e;
        }

        if (!empty($data['gambar']) && $gambarLama) {
            Storage::disk('public')->delete($gambarLama);
        }

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil diubah.');
    }

    // Menghapus layanan
    public function destroy(string $id)
    {
        $layanan = Layanan::findOrFail($id);

        if (
            Schema::hasTable('detail_reservasi') &&
            $layanan->detailReservasi()->exists()
        ) {
            return back()->with(
                'error',
                'Layanan sudah digunakan dalam reservasi. Nonaktifkan saja.'
            );
        }

        $gambar = $layanan->gambar;

        try {
            $layanan->delete();
        } catch (QueryException $e) {
            if ($e->getCode() === '23503') {
                return back()->with(
                    'error',
                    'Layanan masih digunakan oleh data lain.'
                );
            }

            throw $e;
        }

        if ($gambar) {
            Storage::disk('public')->delete($gambar);
        }

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }

    // Validasi input layanan
    private function validasi(Request $request)
    {
        $data = $request->validate([
            'kategori_id' => 'required|integer|exists:kategori_layanan,id',
            'nama_layanan' => 'required|string|min:3|max:100',
            'model' => 'nullable|in:polos,motif,custom',
            'harga' => 'required|integer|min:0|max:10000000',
            'durasi' => 'required|integer|min:1|max:480',
            'deskripsi' => 'nullable|string|max:1000',
            'status_aktif' => 'required|boolean',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori tidak ditemukan.',
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.min' => 'Harga tidak boleh negatif.',
            'durasi.required' => 'Durasi wajib diisi.',
            'durasi.min' => 'Durasi minimal 1 menit.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar tidak didukung.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $kategori = KategoriLayanan::findOrFail(
            $data['kategori_id']
        );

        if (in_array(
            $kategori->kode_kategori,
            ['press_on', 'kuku_asli']
        )) {
            if (empty($data['model'])) {
                throw ValidationException::withMessages([
                    'model' => 'Model nail art wajib dipilih.'
                ]);
            }
        } else {
            $data['model'] = null;
        }

        return $data;
    }

    // Menyimpan gambar layanan
    private function simpanGambar(Request $request)
    {
        $path = $request->file('gambar')
            ->store('layanan', 'public');

        if (!$path) {
            throw ValidationException::withMessages([
                'gambar' => 'Gambar gagal disimpan.'
            ]);
        }

        return $path;
    }
}
