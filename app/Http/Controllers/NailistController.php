<?php

namespace App\Http\Controllers;

use App\Models\Nailist;
use App\Models\User;
use App\Models\Role;
use App\Models\UserRole;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class NailistController extends Controller
{
    // Pilihan spesialisasi nailist
    private const SPESIALISASI = [
        'Custom Nail Art',
        'Nail Art Polos dan Motif',
        'Press On dan Nail Care',
        'Manicure',
        'Pedicure',
        'All Rounder',
    ];

    // Menampilkan daftar nailist
    public function index(Request $request)
    {
        $filter = $request->validate([
            'cari' => 'nullable|string|max:100',
        ]);

        $cari = $filter['cari'] ?? '';

        $query = Nailist::with('user.userRole.role');

        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('nama_nailist', 'ilike', '%' . $cari . '%')
                  ->orWhere('spesialisasi', 'ilike', '%' . $cari . '%');
            });
        }

        $data = $query->orderBy('nama_nailist')
            ->paginate(8)
            ->withQueryString();

        return view('nailist.index', [
            'data' => $data,
            'cari' => $cari,
        ]);
    }

    // Menampilkan form tambah nailist
    public function create()
    {
        $nailist = new Nailist();
        $nailist->status_aktif = true;

        return view('nailist.create', [
            'nailist' => $nailist,
            'daftarSpesialisasi' => self::SPESIALISASI,
        ]);
    }

    // Menyimpan nailist dan akun login baru
    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($data) {

            $user = $this->buatAkun($data);

            Nailist::create([
                'user_id' => $user->id,
                'nama_nailist' => $data['nama_nailist'],
                'spesialisasi' => $data['spesialisasi'] ?? null,
                'deskripsi' => $data['deskripsi'] ?? null,
                'status_aktif' => $data['status_aktif'],
            ]);
        });

        return redirect()->route('nailist.index')
            ->with('success', 'Nailist dan akun login berhasil ditambahkan.');
    }

    // Menampilkan detail nailist
    public function show(Nailist $nailist)
    {
        $nailist->load('user.userRole.role');

        $nailist->loadCount([
            'jadwal',
            'reservasi',
        ]);

        return view('nailist.show', [
            'nailist' => $nailist,
        ]);
    }

    // Menampilkan form edit nailist
    public function edit(Nailist $nailist)
    {
        $nailist->load('user');

        return view('nailist.edit', [
            'nailist' => $nailist,
            'daftarSpesialisasi' => self::SPESIALISASI,
        ]);
    }

    // Memperbarui data nailist dan akun login
    public function update(Request $request, Nailist $nailist)
    {
        $data = $this->validasi($request, $nailist);

        DB::transaction(function () use ($data, $nailist) {

            $nailist = Nailist::lockForUpdate()
                ->findOrFail($nailist->id);

            $user = $nailist->user;

            if ($user) {

                abort_unless(
                    $user->userRole?->role?->nama_role === 'nailist',
                    409,
                    'Akun yang terhubung bukan akun Nailist.'
                );

                $user->name = $data['nama_nailist'];
                $user->email = $data['email'];

                // Password hanya diubah jika diisi
                if (!empty($data['password'])) {
                    $user->password = Hash::make(
                        $data['password']
                    );
                }

                $user->save();

            } else {

                // Membuat akun untuk nailist lama
                $user = $this->buatAkun($data);
            }

            $nailist->update([
                'user_id' => $user->id,
                'nama_nailist' => $data['nama_nailist'],
                'spesialisasi' => $data['spesialisasi'] ?? null,
                'deskripsi' => $data['deskripsi'] ?? null,
                'status_aktif' => $data['status_aktif'],
            ]);
        });

        return redirect()->route('nailist.index')
            ->with('success', 'Data Nailist dan akun login berhasil diubah.');
    }

    // Menghapus data nailist dan akun terkait
    public function destroy(Nailist $nailist)
    {
        try {

            return DB::transaction(function () use ($nailist) {

                $nailist = Nailist::lockForUpdate()
                    ->findOrFail($nailist->id);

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

                $user = $nailist->user;

                if ($user) {
                    abort_unless(
                        $user->userRole?->role?->nama_role === 'nailist',
                        409,
                        'Akun yang terhubung bukan akun Nailist.'
                    );
                }

                // Menghapus master nailist terlebih dahulu
                $nailist->delete();

                // Menghapus role dan akun login terkait
                if ($user) {

                    UserRole::where(
                        'user_id',
                        $user->id
                    )->delete();

                    $user->delete();
                }

                return redirect()->route('nailist.index')
                    ->with('success', 'Nailist berhasil dihapus.');
            });

        } catch (QueryException $e) {

            if ($e->getCode() === '23503') {
                return back()->with(
                    'error',
                    'Nailist atau akun masih digunakan oleh data lain. Nonaktifkan saja.'
                );
            }

            throw $e;
        }
    }

    // Membuat akun login nailist
    private function buatAkun(array $data): User
    {
        $role = Role::where('nama_role', 'nailist')
            ->firstOrFail();

        $user = User::create([
            'name' => $data['nama_nailist'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        UserRole::create([
            'user_id' => $user->id,
            'role_id' => $role->id,
        ]);

        return $user;
    }

    // Validasi input nailist dan akun login
    private function validasi(
        Request $request,
        ?Nailist $nailist = null
    ): array
    {
        $emailRule = Rule::unique('users', 'email');

        if ($nailist?->user_id) {
            $emailRule->ignore($nailist->user_id);
        }

        return $request->validate([

            'nama_nailist' => 'required|string|min:3|max:100',

            'spesialisasi' => [
                'nullable',
                'string',
                'max:100',
                Rule::in(self::SPESIALISASI),
            ],

            'deskripsi' => 'nullable|string|max:1000',

            'status_aktif' => 'required|boolean',

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                $emailRule,
            ],

            'password' => [
                $nailist?->user_id ? 'nullable' : 'required',
                'string',
                'min:8',
                'confirmed',
            ],

        ], [

            'nama_nailist.required' => 'Nama nailist wajib diisi.',
            'nama_nailist.min' => 'Nama nailist minimal 3 karakter.',
            'nama_nailist.max' => 'Nama nailist maksimal 100 karakter.',

            'spesialisasi.max' => 'Spesialisasi maksimal 100 karakter.',
            'spesialisasi.in' => 'Pilihan spesialisasi tidak valid.',

            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter.',

            'status_aktif.required' => 'Status nailist wajib dipilih.',
            'status_aktif.boolean' => 'Status nailist tidak valid.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',

            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);
    }
}
