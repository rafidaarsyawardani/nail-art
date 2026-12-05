<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LayananController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])
    ->middleware(['auth', 'role:admin,customer'])
    ->name('home');

// Katalog layanan untuk semua pengguna
Route::get('/layanan', [LayananController::class, 'index'])
    ->name('layanan.index');

// Khusus Admin
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::resource('layanan', LayananController::class)
        ->except(['index', 'show']);

    Route::get('/uji-admin', function () {
        return 'Halaman khusus Admin';
    });
});

// Detail layanan untuk semua pengguna
Route::get('/layanan/{id}', [LayananController::class, 'show'])
    ->whereNumber('id')
    ->name('layanan.show');

// Khusus Customer
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/uji-customer', function () {
        return 'Halaman khusus Customer';
    });
});

// Admin dan Customer
Route::middleware(['auth', 'role:admin,customer'])->group(function () {
    Route::get('/uji-bersama', function () {
        return 'Halaman Admin dan Customer';
    });
});
