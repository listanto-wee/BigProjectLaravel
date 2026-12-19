<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\katalogController;
use App\Http\Controllers\ListController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\MakeOrderController;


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

    return view('home.index');

});

Route::get('/home', [katalogController::class, 'index'])
    ->name('home.index');




    Route::view('/dash', 'dashboard' );
    Route::view('/det', 'home.detail' );
    Route::get('/det/{id}', [katalogController::class, 'detail']);

// Route Modul List Order (Anggota 2)
Route::prefix('orders')->name('orders.')->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('index');
    Route::get('/create', [OrderController::class, 'create'])->name('create');
    Route::post('/', [OrderController::class, 'store'])->name('store');
    Route::get('/{order}', [OrderController::class, 'show'])->name('show');
    Route::get('/{order}/edit', [OrderController::class, 'edit'])->name('edit');
    Route::put('/{order}', [OrderController::class, 'update'])->name('update');
    Route::patch('/{order}', [OrderController::class, 'update']);
    Route::delete('/{order}', [OrderController::class, 'destroy'])->name('destroy');

    // Pembayaran & Pengembalian Barang
    Route::post('/{order}/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::post('/{order}/return', [OrderController::class, 'processReturn'])->name('return');
});




    Route::get('/myorder/{id}', [ListController::class, 'myorder']);



    Route::post('/make', [MakeOrderController::class, 'store'])
        ->name('make-order.store');


Route::post('/order/{id}/cancel', [MakeOrderController::class, 'cancel'])
    ->name('order.cancel');
