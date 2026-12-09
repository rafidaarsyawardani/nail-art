<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\NailistController;
use App\Http\Controllers\KategoriLayananController;
use App\Http\Controllers\KonfirmasiReservasiController;
use App\Http\Controllers\JadwalNailistController;

// Halaman utama
Route::get('/', function () {
    if (Auth::check() &&
        in_array(session('user_role'), ['admin', 'nailist'])) {
        return redirect()->route('home');
    }

    return view('guest.index');
});

// Autentikasi
Auth::routes();

// Dashboard Admin dan Customer
Route::get('/home', [HomeController::class, 'index'])
    ->middleware(['auth', 'role:admin,customer'])
    ->name('home');

// Katalog layanan untuk semua pengguna
Route::get('/layanan', [LayananController::class, 'index'])
    ->name('layanan.index');

// Khusus Admin
Route::middleware(['auth', 'role:admin'])->group(function () {

    // CRUD Master Layanan (M1)
    Route::resource('layanan', LayananController::class)
        ->except(['index', 'show']);

    // CRUD Master Nailist (M3)
    Route::resource('nailist', NailistController::class);

    // CRUD Master Kategori Layanan (M2)
    Route::resource('kategori-layanan', KategoriLayananController::class)
        ->parameters([
            'kategori-layanan' => 'kategori_layanan'
        ]);

    Route::get('/uji-admin', function () {
        return 'Halaman khusus Admin';
    });

    // T2 - Konfirmasi reservasi dan status pengerjaan
    Route::patch('/reservasi/{id}/konfirmasi',
        [KonfirmasiReservasiController::class, 'konfirmasi'])
        ->whereNumber('id')
        ->name('reservasi.konfirmasi');

    Route::patch('/reservasi/{id}/tolak',
        [KonfirmasiReservasiController::class, 'tolak'])
        ->whereNumber('id')
        ->name('reservasi.tolak');

    Route::patch('/reservasi/{id}/mulai',
        [KonfirmasiReservasiController::class, 'mulai'])
        ->whereNumber('id')
        ->name('reservasi.mulai');

    Route::patch('/reservasi/{id}/selesai',
        [KonfirmasiReservasiController::class, 'selesai'])
        ->whereNumber('id')
        ->name('reservasi.selesai');

    // T2 - Pengelolaan jadwal nailist
    Route::resource('jadwal-nailist', JadwalNailistController::class)
        ->except(['show'])
        ->parameters(['jadwal-nailist' => 'id']);
});

// Detail layanan untuk semua pengguna
Route::get('/layanan/{id}', [LayananController::class, 'show'])
    ->whereNumber('id')
    ->name('layanan.show');

// Khusus Customer
Route::middleware(['auth', 'role:customer'])->group(function () {

    // Form reservasi (T1)
    Route::get('/reservasi/create', [
        ReservasiController::class,
        'create'
    ])->name('reservasi.create');

    // Menyimpan transaksi reservasi (T1)
    Route::post('/reservasi', [
        ReservasiController::class,
        'store'
    ])->name('reservasi.store');

    Route::get('/uji-customer', function () {
        return 'Halaman khusus Customer';
    });

});

// Admin dan Customer
Route::middleware(['auth', 'role:admin,customer'])->group(function () {

    // Daftar dan riwayat reservasi
    Route::get('/reservasi', [
        ReservasiController::class,
        'index'
    ])->name('reservasi.index');

    // Detail reservasi
    Route::get('/reservasi/{id}', [
        ReservasiController::class,
        'show'
    ])->whereNumber('id')->name('reservasi.show');

    Route::get('/uji-bersama', function () {
        return 'Halaman Admin dan Customer';
    });

});
