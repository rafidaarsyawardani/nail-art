<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\NailistController;
use App\Http\Controllers\KategoriLayananController;
use App\Http\Controllers\KonfirmasiReservasiController;
use App\Http\Controllers\JadwalNailistController;
use App\Http\Controllers\PembatalanController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\ReportController;


// ==================================================
// HALAMAN UTAMA
// ==================================================

Route::get('/', function () {

    if (
        Auth::check() &&
        in_array(session('user_role'), ['admin', 'nailist'], true)
    ) {
        return redirect()->route('home');
    }

    return view('guest.index');
});


// ==================================================
// AUTENTIKASI
// ==================================================

Auth::routes();


// ==================================================
// DASHBOARD
// ==================================================

Route::get('/home', [HomeController::class, 'index'])
    ->middleware(['auth', 'role:admin,customer,nailist'])
    ->name('home');


// ==================================================
// KATALOG LAYANAN PUBLIK
// ==================================================

Route::get('/layanan', [LayananController::class, 'index'])
    ->name('layanan.index');

Route::get('/layanan/{id}', [LayananController::class, 'show'])
    ->whereNumber('id')
    ->name('layanan.show');


// ==================================================
// KHUSUS NAILIST
// ==================================================

Route::middleware(['auth', 'role:nailist'])->group(function () {

    Route::get('/uji-nailist', function () {
        return 'Halaman khusus Nailist';
    });

    // Reservasi Saya
    Route::get('/nailist/reservasi',
        [ReservasiController::class, 'index'])
        ->name('nailist.reservasi.index');

    Route::get('/nailist/reservasi/{id}',
        [ReservasiController::class, 'show'])
        ->whereNumber('id')
        ->name('nailist.reservasi.show');

    // Memberikan respons konsultasi
    Route::patch('/konsultasi/{id}/respond',
        [KonsultasiController::class, 'respond'])
        ->whereNumber('id')
        ->name('konsultasi.respond');

});


// ==================================================
// KHUSUS ADMIN
// ==================================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    // M1 - CRUD Master Layanan
    Route::resource('layanan', LayananController::class)
        ->except(['index', 'show']);


    // M2 - CRUD Master Kategori Layanan
    Route::resource('kategori-layanan', KategoriLayananController::class)
        ->parameters([
            'kategori-layanan' => 'kategori_layanan'
        ]);


    // M3 - CRUD Master Nailist
    Route::resource('nailist', NailistController::class);


    // T2 - Pengelolaan jadwal Nailist
    Route::resource('jadwal-nailist', JadwalNailistController::class)
        ->except(['show'])
        ->parameters([
            'jadwal-nailist' => 'id'
        ]);


    // T2 - Konfirmasi reservasi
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


    // T3 - Pengelolaan pembayaran Admin
    Route::get('/pembayaran',
        [PaymentController::class, 'index'])
        ->name('pembayaran.index');

    // Verifikasi pembayaran DP
    Route::patch('/pembayaran/{id}/verifikasi-dp',
        [PaymentController::class, 'verifikasiDp'])
        ->whereNumber('id')
        ->name('pembayaran.verifikasi-dp');

    // Pencatatan pelunasan
    Route::post('/reservasi/{id}/pelunasan',
        [PaymentController::class, 'catatPelunasan'])
        ->whereNumber('id')
        ->name('pembayaran.pelunasan');


    // T4 - Pembatalan reservasi
    Route::get('/pembatalan',
        [PembatalanController::class, 'index'])
        ->name('pembatalan.index');

    Route::get('/pembatalan/{id}',
        [PembatalanController::class, 'show'])
        ->whereNumber('id')
        ->name('pembatalan.show');

    Route::post('/pembatalan/{id}/approve',
        [PembatalanController::class, 'approve'])
        ->whereNumber('id')
        ->name('pembatalan.approve');

    Route::post('/pembatalan/{id}/reject',
        [PembatalanController::class, 'reject'])
        ->whereNumber('id')
        ->name('pembatalan.reject');


    // Laporan Query Builder
    Route::get('/laporan/layanan-terlaris',
        [ReportController::class, 'layananTerlaris'])
        ->name('reports.layanan-terlaris');


    Route::get('/uji-admin', function () {
        return 'Halaman khusus Admin';
    });

});


// ==================================================
// KHUSUS CUSTOMER
// ==================================================

Route::middleware(['auth', 'role:customer'])->group(function () {

    // T1 - Reservasi
    Route::get('/reservasi/create',
        [ReservasiController::class, 'create'])
        ->name('reservasi.create');

    Route::post('/reservasi',
        [ReservasiController::class, 'store'])
        ->name('reservasi.store');


    // T3 - Pembayaran DP
    Route::get('/reservasi/{id}/pembayaran/dp',
        [PaymentController::class, 'createDp'])
        ->whereNumber('id')
        ->name('pembayaran.dp');

    Route::post('/reservasi/{id}/pembayaran/dp',
        [PaymentController::class, 'storeDp'])
        ->whereNumber('id')
        ->name('pembayaran.dp.store');

    // Riwayat pembayaran Customer
    Route::get('/riwayat-pembayaran',
        [PaymentController::class, 'riwayat'])
        ->name('pembayaran.riwayat');


    // T4 - Pengajuan pembatalan
    Route::get('/reservasi/{id}/pembatalan/create',
        [PembatalanController::class, 'create'])
        ->whereNumber('id')
        ->name('pembatalan.create');

    Route::post('/reservasi/{id}/pembatalan',
        [PembatalanController::class, 'store'])
        ->whereNumber('id')
        ->name('pembatalan.store');


    // T5 - Pengajuan konsultasi
    Route::get('/konsultasi/create',
        [KonsultasiController::class, 'create'])
        ->name('konsultasi.create');

    Route::post('/konsultasi',
        [KonsultasiController::class, 'store'])
        ->name('konsultasi.store');

    Route::patch('/konsultasi/{id}/complete',
        [KonsultasiController::class, 'complete'])
        ->whereNumber('id')
        ->name('konsultasi.complete');


    Route::get('/uji-customer', function () {
        return 'Halaman khusus Customer';
    });

});


// ==================================================
// ADMIN DAN CUSTOMER
// ==================================================

Route::middleware(['auth', 'role:admin,customer'])->group(function () {

    // Daftar reservasi
    Route::get('/reservasi',
        [ReservasiController::class, 'index'])
        ->name('reservasi.index');

    // Detail reservasi
    Route::get('/reservasi/{id}',
        [ReservasiController::class, 'show'])
        ->whereNumber('id')
        ->name('reservasi.show');


    Route::get('/uji-bersama', function () {
        return 'Halaman Admin dan Customer';
    });

});


// ==================================================
// ADMIN, CUSTOMER, DAN NAILIST
// ==================================================

Route::middleware(['auth', 'role:admin,customer,nailist'])->group(function () {

    // Daftar konsultasi
    Route::get('/konsultasi',
        [KonsultasiController::class, 'index'])
        ->name('konsultasi.index');

    // Detail konsultasi
    Route::get('/konsultasi/{id}',
        [KonsultasiController::class, 'show'])
        ->whereNumber('id')
        ->name('konsultasi.show');

    // Foto konsultasi dengan pemeriksaan hak akses
    Route::get('/konsultasi/{id}/foto/{jenis}',
        [KonsultasiController::class, 'foto'])
        ->whereNumber('id')
        ->where('jenis', 'kondisi|referensi')
        ->name('konsultasi.foto');

});
