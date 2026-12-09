<?php

namespace App\Http\Controllers;

use App\Models\KategoriLayanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class KategoriLayananController extends Controller
{
    private const KATEGORI_BAWAAN = [
        'press_on',
        'kuku_asli',
        'manicure',
        'pedicure',
        'add_ons'
    ];

    // Menampilkan dan mencari kategori
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100'
        ]);

        $search = $request->input('search');

        $data = KategoriLayanan::withCount('layanan')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_kategori', 'ilike', "%{$search}%")
                      ->orWhere('nama_kategori', 'ilike', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('kategori-layanan.index', compact('data'));
    }

    // Menampilkan form tambah
    public function create()
    {
        return view('kategori-layanan.create');
    }

    // Menyimpan kategori baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_kategori' => [
                'required',
                'string',
                'max:30',
                'regex:/^[a-z0-9_]+$/',
                'unique:kategori_layanan,kode_kategori'
            ],
            'nama_kategori' => 'required|string|max:100'
        ]);

        KategoriLayanan::create($validated);

        return redirect()->route('kategori-layanan.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Menampilkan detail kategori
    public function show(KategoriLayanan $kategori_layanan)
    {
        $kategori = $kategori_layanan;

        $layanan = $kategori->layanan()
            ->paginate(10);

        return view('kategori-layanan.show',
            compact('kategori', 'layanan'));
    }

    // Menampilkan form edit
    public function edit(KategoriLayanan $kategori_layanan)
    {
        $kategori = $kategori_layanan;

        return view('kategori-layanan.edit', compact('kategori'));
    }

    // Memperbarui kategori
    public function update(
        Request $request,
        KategoriLayanan $kategori_layanan
    ) {
        $validated = $request->validate([
            'kode_kategori' => [
                'required',
                'string',
                'max:30',
                'regex:/^[a-z0-9_]+$/',
                Rule::unique('kategori_layanan', 'kode_kategori')
                    ->ignore($kategori_layanan->id)
            ],
            'nama_kategori' => 'required|string|max:100'
        ]);

        // Melindungi kode kategori yang digunakan reservasi
        if (
            in_array(
                $kategori_layanan->kode_kategori,
                self::KATEGORI_BAWAAN,
                true
            ) ||
            $kategori_layanan->layanan()->exists()
        ) {
            if (
                $validated['kode_kategori'] !==
                $kategori_layanan->kode_kategori
            ) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'kode_kategori' =>
                        'Kode kategori ini tidak boleh diubah.'
                    ]);
            }
        }

        $kategori_layanan->update($validated);

        return redirect()->route('kategori-layanan.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // Menghapus kategori
    public function destroy(KategoriLayanan $kategori_layanan)
    {
        if (
            in_array(
                $kategori_layanan->kode_kategori,
                self::KATEGORI_BAWAAN,
                true
            )
        ) {
            return back()->with(
                'error',
                'Kategori bawaan tidak dapat dihapus.'
            );
        }

        if ($kategori_layanan->layanan()->exists()) {
            return back()->with(
                'error',
                'Kategori masih digunakan oleh data layanan.'
            );
        }

        try {
            $kategori_layanan->delete();
        } catch (QueryException $e) {
            if ($e->getCode() !== '23503') {
                throw $e;
            }

            return back()->with(
                'error',
                'Kategori masih digunakan oleh data lain.'
            );
        }

        return redirect()->route('kategori-layanan.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
