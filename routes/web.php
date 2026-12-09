<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\PembatalanController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\NailistController;
use App\Http\Controllers\KategoriLayananController;
use App\Http\Controllers\KonfirmasiReservasiController;
use App\Http\Controllers\JadwalNailistController;

// Halaman utama
Route::get('/', function () {
    if (
        Auth::check() &&
        in_array(session('user_role'), ['admin', 'nailist'])
    ) {
        return redirect()->route('home');
    }

    return view('guest.index');
});

// Autentikasi
Auth::routes();

// Dashboard
Route::get('/home', [HomeController::class, 'index'])
    ->middleware(['auth', 'role:admin,customer,nailist'])
    ->name('home');

// Katalog layanan
Route::get('/layanan', [LayananController::class, 'index'])
    ->name('layanan.index');

Route::get('/layanan/{id}', [LayananController::class, 'show'])
    ->whereNumber('id')
    ->name('layanan.show');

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

    // T2 - Pengelolaan jadwal nailist
    Route::resource('jadwal-nailist', JadwalNailistController::class)
        ->except(['show'])
        ->parameters(['jadwal-nailist' => 'id']);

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

    // T3 - Verifikasi pembayaran DP
    Route::patch('/pembayaran/{id}/verifikasi-dp', [
        PaymentController::class,
        'verifikasiDp'
    ])->whereNumber('id')
      ->name('pembayaran.verifikasi-dp');

    // T3 - Pencatatan pelunasan
    Route::post('/reservasi/{id}/pelunasan', [
        PaymentController::class,
        'catatPelunasan'
    ])->whereNumber('id')
      ->name('pembayaran.pelunasan');

    // T3 - Pengelolaan pembayaran Admin
    Route::get('/pembayaran', [
        PaymentController::class,
        'index'
    ])->name('pembayaran.index');

    // T4 - Pembatalan
    Route::get('/pembatalan', [
        PembatalanController::class, 'index'
    ])->name('pembatalan.index');

    Route::get('/pembatalan/{id}', [
        PembatalanController::class, 'show'
    ])->whereNumber('id')->name('pembatalan.show');

    Route::post('/pembatalan/{id}/approve', [
        PembatalanController::class, 'approve'
    ])->whereNumber('id')->name('pembatalan.approve');

    Route::post('/pembatalan/{id}/reject', [
        PembatalanController::class, 'reject'
    ])->whereNumber('id')->name('pembatalan.reject');

    // Query Builder - Laporan layanan terlaris
    Route::get('/laporan/layanan-terlaris', [
        ReportController::class, 'layananTerlaris'
    ])->name('reports.layanan-terlaris');

    // Pengujian
    Route::get('/uji-admin', function () {
        return 'Halaman khusus Admin';
    });
});

// Khusus Customer
Route::middleware(['auth', 'role:customer'])->group(function () {

    // T1 - Reservasi
    Route::get('/reservasi/create', [
        ReservasiController::class, 'create'
    ])->name('reservasi.create');

    Route::post('/reservasi', [
        ReservasiController::class, 'store'
    ])->name('reservasi.store');

    // T4 - Pengajuan pembatalan
    Route::get('/reservasi/{id}/pembatalan/create', [
        PembatalanController::class, 'create'
    ])->whereNumber('id')->name('pembatalan.create');

    Route::post('/reservasi/{id}/pembatalan', [
        PembatalanController::class, 'store'
    ])->whereNumber('id')->name('pembatalan.store');

    // T5 - Pengajuan konsultasi
    Route::get('/konsultasi/create', [
        KonsultasiController::class, 'create'
    ])->name('konsultasi.create');

    Route::post('/konsultasi', [
        KonsultasiController::class, 'store'
    ])->name('konsultasi.store');

    // T5 - Menyelesaikan konsultasi
    Route::patch('/konsultasi/{id}/complete', [
        KonsultasiController::class, 'complete'
    ])->whereNumber('id')->name('konsultasi.complete');

    // T3 - Menampilkan tagihan DP
    Route::get('/reservasi/{id}/pembayaran/dp', [
        PaymentController::class,
        'createDp'
    ])->whereNumber('id')
      ->name('pembayaran.dp');

    // T3 - Mengirim bukti pembayaran DP
    Route::post('/reservasi/{id}/pembayaran/dp', [
        PaymentController::class,
        'storeDp'
    ])->whereNumber('id')
      ->name('pembayaran.dp.store');

    // T3 - Riwayat pembayaran customer
    Route::get('/riwayat-pembayaran', [
        PaymentController::class,
        'riwayat'
    ])->name('pembayaran.riwayat');

    // Pengujian
    Route::get('/uji-customer', function () {
        return 'Halaman khusus Customer';
    });
});

// Admin dan Customer - Reservasi
Route::middleware(['auth', 'role:admin,customer'])->group(function () {

    Route::get('/reservasi', [
        ReservasiController::class, 'index'
    ])->name('reservasi.index');

    Route::get('/reservasi/{id}', [
        ReservasiController::class, 'show'
    ])->whereNumber('id')->name('reservasi.show');

    Route::get('/uji-bersama', function () {
        return 'Halaman Admin dan Customer';
    });
});

// T5 - Daftar dan detail konsultasi
Route::middleware(['auth', 'role:admin,customer,nailist'])->group(function () {

    Route::get('/konsultasi', [
        KonsultasiController::class, 'index'
    ])->name('konsultasi.index');

    Route::get('/konsultasi/{id}', [
        KonsultasiController::class, 'show'
    ])->whereNumber('id')->name('konsultasi.show');
});

// T5 - Respons konsultasi khusus Nailist
Route::middleware(['auth', 'role:nailist'])->group(function () {

    Route::patch('/konsultasi/{id}/respond', [
        KonsultasiController::class, 'respond'
    ])->whereNumber('id')->name('konsultasi.respond');

});
