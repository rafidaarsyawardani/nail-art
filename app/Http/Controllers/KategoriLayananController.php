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
        'add_ons',
    ];

    // Menampilkan dan mencari kategori
    public function index(Request $request)
    {
        $filter = $request->validate([
            'search' => 'nullable|string|max:100',
        ]);

        $search = $filter['search'] ?? null;

        $data = KategoriLayanan::withCount('layanan')
            ->when($search !== null, function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where(
                        'kode_kategori',
                        'ilike',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'nama_kategori',
                        'ilike',
                        "%{$search}%"
                    );

                });

            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('kategori-layanan.index', [
            'data' => $data,
            'search' => $search,
        ]);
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
                'unique:kategori_layanan,kode_kategori',
            ],

            'nama_kategori' => [
                'required',
                'string',
                'max:100',
            ],

        ], $this->pesanValidasi());

        KategoriLayanan::create($validated);

        return redirect()
            ->route('kategori-layanan.index')
            ->with(
                'success',
                'Kategori berhasil ditambahkan.'
            );
    }

    // Menampilkan detail kategori
    public function show(KategoriLayanan $kategori_layanan)
    {
        $kategori = $kategori_layanan;

        $kategori->loadCount('layanan');

        $layanan = $kategori->layanan()
            ->orderBy('nama_layanan')
            ->paginate(10)
            ->withQueryString();

        return view('kategori-layanan.show', [
            'kategori' => $kategori,
            'layanan' => $layanan,
        ]);
    }

    // Menampilkan form edit
    public function edit(KategoriLayanan $kategori_layanan)
    {
        return view('kategori-layanan.edit', [
            'kategori' => $kategori_layanan,
        ]);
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
                Rule::unique(
                    'kategori_layanan',
                    'kode_kategori'
                )->ignore($kategori_layanan->id),
            ],

            'nama_kategori' => [
                'required',
                'string',
                'max:100',
            ],

        ], $this->pesanValidasi());

        // Melindungi kode kategori bawaan dan kategori yang digunakan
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
                            'Kode kategori ini tidak boleh diubah.',
                    ]);
            }
        }

        $kategori_layanan->update($validated);

        return redirect()
            ->route('kategori-layanan.index')
            ->with(
                'success',
                'Kategori berhasil diperbarui.'
            );
    }

    // Menghapus kategori
    public function destroy(KategoriLayanan $kategori_layanan)
    {
        // Mencegah penghapusan kategori bawaan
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

        // Memeriksa kategori yang masih memiliki layanan
        if ($kategori_layanan->layanan()->exists()) {

            return back()->with(
                'error',
                'Kategori masih digunakan oleh data layanan.'
            );

        }

        try {

            $kategori_layanan->delete();

        } catch (QueryException $e) {

            // Menangani pelanggaran foreign key PostgreSQL
            if ($e->getCode() !== '23503') {
                throw $e;
            }

            return back()->with(
                'error',
                'Kategori masih digunakan oleh data lain.'
            );
        }

        return redirect()
            ->route('kategori-layanan.index')
            ->with(
                'success',
                'Kategori berhasil dihapus.'
            );
    }

    // Pesan validasi kategori
    private function pesanValidasi(): array
    {
        return [
            'kode_kategori.required' =>
                'Kode kategori wajib diisi.',

            'kode_kategori.string' =>
                'Kode kategori harus berupa teks.',

            'kode_kategori.max' =>
                'Kode kategori maksimal 30 karakter.',

            'kode_kategori.regex' =>
                'Kode kategori hanya boleh berisi huruf kecil, angka, dan underscore.',

            'kode_kategori.unique' =>
                'Kode kategori sudah digunakan.',

            'nama_kategori.required' =>
                'Nama kategori wajib diisi.',

            'nama_kategori.string' =>
                'Nama kategori harus berupa teks.',

            'nama_kategori.max' =>
                'Nama kategori maksimal 100 karakter.',
        ];
    }
}
