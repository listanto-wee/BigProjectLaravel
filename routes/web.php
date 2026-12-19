<?php

use App\Http\Controllers\Inventaris\ProductController as InvProductController;
use App\Http\Controllers\Inventaris\ProductUnitController as InvUnitController;
use App\Http\Controllers\Inventaris\MaintenanceController as InvMaintenanceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\katalogController;
use App\Http\Controllers\ListController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\MakeOrderController;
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

    return view('home.index');

});

Route::get('/home',[katalogController::class, 'index'])
    ->name('home.index');

Route::view('/cust', 'cust');

Route::middleware(['admin.only'])->group(function () {
    Route::resource('customers', CustomerController::class);
});

Route::get('/home', [KatalogController::class, 'index'])
    ->name('home.index');

Route::get('/customers',[CustomerController::class, 'index'])
    ->name('customers.index');





    Route::view('/dash', 'dashboard' );
    Route::view('/det', 'home.detail' );
    Route::get('/det/{id}', [katalogController::class, 'detail']);
    Route::post('/make', [MakeOrderController::class, 'store'])->name('make-order.store');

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
// ===== INVENTARIS (Anggota 4) =====
Route::prefix('inventaris')->name('inventaris.')->group(function () {
    Route::redirect('/', '/inventaris/products');

    Route::resource('products', InvProductController::class);

    Route::get('products/{product}/units/create', [InvUnitController::class, 'create'])->name('units.create');
    Route::post('products/{product}/units', [InvUnitController::class, 'store'])->name('units.store');
    Route::get('units/{unit}/edit', [InvUnitController::class, 'edit'])->name('units.edit');
    Route::put('units/{unit}', [InvUnitController::class, 'update'])->name('units.update');
    Route::delete('units/{unit}', [InvUnitController::class, 'destroy'])->name('units.destroy');

    Route::get('maintenance', [InvMaintenanceController::class, 'index'])->name('maintenance.index');
    Route::get('units/{unit}/maintenance/create', [InvMaintenanceController::class, 'create'])->name('maintenance.create');
    Route::post('units/{unit}/maintenance', [InvMaintenanceController::class, 'store'])->name('maintenance.store');
    Route::patch('maintenance/{maintenance}/complete', [InvMaintenanceController::class, 'complete'])->name('maintenance.complete');
});


Route::get('/myorder/{id}', [ListController::class, 'myorder']);


Route::post('/order/{id}/cancel', [MakeOrderController::class, 'cancel'])
    ->name('order.cancel');

    Route::prefix('make-order')->name('make-order.')->group(function () {
    Route::get('/', [MakeOrderController::class, 'index'])->name('index');
    Route::post('/', [MakeOrderController::class, 'store'])->name('store');
});
use App\Http\Controllers\CalendarController;

Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
Route::post('/bookings', [CalendarController::class, 'store'])->name('bookings.store');
Route::patch('/bookings/{booking}', [CalendarController::class, 'update'])->name('bookings.update');
Route::patch('/bookings/{booking}/status', [CalendarController::class, 'updateStatus'])->name('bookings.updateStatus');
Route::delete('/bookings/{booking}', [CalendarController::class, 'destroy'])->name('bookings.destroy');


