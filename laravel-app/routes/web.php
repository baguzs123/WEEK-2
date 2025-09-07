<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Praktikum Cloud Computing ITK
|--------------------------------------------------------------------------
|
| Konfigurasi routes untuk aplikasi web Laravel dengan Tailwind CSS
| Routes ini akan digunakan untuk navigasi antar halaman dalam aplikasi
|
*/

// Route untuk halaman utama (home page)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Route untuk testing purposes - bisa dihapus nanti
Route::get('/test', function () {
    return response()->json([
        'message' => 'Laravel API test berhasil!',
        'timestamp' => now()->toISOString(),
        'environment' => app()->environment(),
        'php_version' => PHP_VERSION,
        'laravel_version' => app()->version()
    ]);
})->name('test');