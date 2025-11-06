<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController; // Pastikan controller di-import

Route::get('/', function () {
    return view('welcome'); // Halaman utama (Home)
});

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/tentang', function () {
    return view('tentang');
});

Route::get('/layanan', function () {
    return view('layanan');
});

Route::get('/artikel', function () {
    return view('artikel');
});

// Menggunakan controller untuk halaman Hubungi
Route::get('/hubungi', [ContactController::class, 'index'])->name('hubungi');
Route::post('/hubungi/kirim', [ContactController::class, 'send'])->name('hubungi.kirim');
