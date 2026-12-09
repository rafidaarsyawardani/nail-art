<?php
namespace App\Http\Controllers;

use App\Models\Nailist;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class NailistController extends Controller
{
    // Menampilkan daftar nailist
    public function index(Request $request)
    {
        $filter = $request->validate([
            'cari' => 'nullable|string|max:100',
        ]);

        $cari = $filter['cari'] ?? '';

        $query = Nailist::query();

        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('nama_nailist', 'ilike', '%' . $cari . '%')
                  ->orWhere('spesialisasi', 'ilike', '%' . $cari . '%');
            });
        }

        $data = $query->orderBy('nama_nailist')
            ->paginate(8)
            ->withQueryString();

        return view('nailist.index', compact('data', 'cari'));
    }

    // Menampilkan form tambah nailist
    public function create()
    {
        $nailist = new Nailist();
        $nailist->status_aktif = true;

        return view('nailist.create', compact('nailist'));
    }

    // Menyimpan nailist baru
    public function store(Request $request)
    {
        $data = $this->validasi($request);

        Nailist::create($data);

        return redirect()->route('nailist.index')
            ->with('success', 'Nailist berhasil ditambahkan.');
    }

    // Menampilkan detail nailist
    public function show(Nailist $nailist)
    {
        return view('nailist.show', compact('nailist'));
    }

    // Menampilkan form edit nailist
    public function edit(Nailist $nailist)
    {
        return view('nailist.edit', compact('nailist'));
    }

    // Memperbarui data nailist
    public function update(Request $request, Nailist $nailist)
    {
        $data = $this->validasi($request);

        $nailist->update($data);

        return redirect()->route('nailist.index')
            ->with('success', 'Nailist berhasil diubah.');
    }

    // Menghapus data nailist
    public function destroy(Nailist $nailist)
    {
        if ($nailist->reservasi()->exists()) {
            return back()->with(
                'error',
                'Nailist sudah digunakan dalam reservasi. Nonaktifkan saja.'
            );
        }

        if ($nailist->jadwal()->exists()) {
            return back()->with(
                'error',
                'Nailist masih memiliki jadwal. Nonaktifkan saja.'
            );
        }

        try {
            $nailist->delete();
        } catch (QueryException $e) {
            if ($e->getCode() === '23503') {
                return back()->with(
                    'error',
                    'Nailist masih digunakan oleh data lain.'
                );
            }

            throw $e;
        }

        return redirect()->route('nailist.index')
            ->with('success', 'Nailist berhasil dihapus.');
    }

    // Validasi input nailist
    private function validasi(Request $request)
    {
        return $request->validate([
            'nama_nailist' => 'required|string|min:3|max:100',
            'spesialisasi' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string|max:1000',
            'status_aktif' => 'required|boolean',
        ], [
            'nama_nailist.required' => 'Nama nailist wajib diisi.',
            'nama_nailist.min' => 'Nama nailist minimal 3 karakter.',
            'nama_nailist.max' => 'Nama nailist maksimal 100 karakter.',
            'spesialisasi.max' => 'Spesialisasi maksimal 100 karakter.',
            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter.',
            'status_aktif.required' => 'Status nailist wajib dipilih.',
            'status_aktif.boolean' => 'Status nailist tidak valid.',
        ]);
    }
}