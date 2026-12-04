<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;

// Halaman utama untuk semua pengunjung
Route::get('/', function () {
    return view('welcome');
});

// Routing autentikasi
Auth::routes();

// Halaman setelah berhasil login
Route::get('/home', [HomeController::class, 'index'])
    ->middleware(['auth', 'role:admin,customer'])
    ->name('home');

// Hak akses khusus Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/uji-admin', function () {
        return 'Halaman khusus Admin';
    });
});

// Hak akses khusus Customer
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/uji-customer', function () {
        return 'Halaman khusus Customer';
    });
});

// Hak akses Admin dan Customer
Route::middleware(['auth', 'role:admin,customer'])->group(function () {
    Route::get('/uji-bersama', function () {
        return 'Halaman Admin dan Customer';
    });
});
