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

    // CRUD Master Layanan
    Route::resource('layanan', LayananController::class)
        ->except(['index', 'show']);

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
