<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\CustomerController;

// Halaman utama langsung diarahkan ke login
Route::redirect('/', '/login');

// Halaman login
Route::get('/login', [SessionController::class, 'index'])->name('login');
// Proses login
Route::post('/login', [SessionController::class, 'authenticate'])
    ->name('login.process');

// Logout
Route::get('/logout', [SessionController::class, 'logout']);

Route::get('/dash', function () {

    if (session('role') != 'admin') {
        abort(403, 'Akses ditolak!');
    }

    return view('tailwind.admin');

});


Route::view('/cust', 'cust');

Route::middleware(['admin.only'])->group(function () {
    Route::resource('customers', CustomerController::class);
});




    Route::view('/dash', 'dashboard' );
    Route::view('/det', 'home.detail' );
    Route::get('/det/{id}', [katalogController::class, 'detail']);
  