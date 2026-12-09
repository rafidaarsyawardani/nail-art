<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\PembatalanController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\ReportController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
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
    
    // Daftar pengajuan pembatalan (T4)
    Route::get('/pembatalan', [
        PembatalanController::class,
        'index'
    ])->name('pembatalan.index');

    // Detail pengajuan pembatalan (T4)
    Route::get('/pembatalan/{id}', [
        PembatalanController::class,
        'show'
    ])->whereNumber('id')->name('pembatalan.show');

    Route::post('/pembatalan/{id}/approve', [PembatalanController::class, 'approve'])
        ->whereNumber('id')
        ->name('pembatalan.approve');

    Route::post('/pembatalan/{id}/reject', [PembatalanController::class, 'reject'])
        ->whereNumber('id')
        ->name('pembatalan.reject');

    // Memberikan hasil konsultasi (T5)
    Route::post('/konsultasi/{id}/respond', [
        KonsultasiController::class,
        'respond'
    ])->whereNumber('id')->name('konsultasi.respond');    

    Route::get('/uji-admin', function () {
        return 'Halaman khusus Admin';
    });
    
    // Laporan layanan terlaris (Anggota 4)
    Route::get('/laporan/layanan-terlaris', [
        ReportController::class,
        'layananTerlaris'
    ])->name('reports.layanan-terlaris');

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

    Route::get('/reservasi/{id}/pembatalan/create', [
        PembatalanController::class,
        'create'
    ])->whereNumber('id')->name('pembatalan.create');

    Route::post('/reservasi/{id}/pembatalan', [
        PembatalanController::class,
        'store'
    ])->whereNumber('id')->name('pembatalan.store');

    // Form pengajuan konsultasi (T5)
    Route::get('/konsultasi/create', [
        KonsultasiController::class,
        'create'
    ])->name('konsultasi.create');

    // Menyimpan pengajuan konsultasi (T5)
    Route::post('/konsultasi', [
        KonsultasiController::class,
        'store'
    ])->name('konsultasi.store');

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

    // Daftar konsultasi (T5)
    Route::get('/konsultasi', [
        KonsultasiController::class,
        'index'
    ])->name('konsultasi.index');

    // Detail konsultasi (T5)
    Route::get('/konsultasi/{id}', [
        KonsultasiController::class,
        'show'
    ])->whereNumber('id')->name('konsultasi.show');

});
