<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SessionController;

// Halaman utama langsung diarahkan ke login
Route::redirect('/', '/login');

// Halaman login
Route::get('/login', [SessionController::class, 'index'])->name('login');
// Proses login
Route::post('/login', [SessionController::class, 'authenticate'])
    ->name('login.process');

// Logout
Route::get('/logout', [SessionController::class, 'logout']);

Route::get('/welcome', function () {

    if (session('role') != 'admin') {
        abort(403, 'Akses ditolak!');
    }

    return view('welcome');

});

Route::get('/home', [katalogController::class, 'index'])
    ->name('home.index');

Route::view('/home', 'home');

Route::view('/dash', 'dashboard' );
Route::view('/det', 'home.detail' );
