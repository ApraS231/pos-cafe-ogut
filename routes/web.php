<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| AREA GUEST (KASIR / POS)
|--------------------------------------------------------------------------
| Halaman ini bisa diakses tanpa perlu login.
*/

Route::get('/', [PosController::class, 'index'])->name('pos.index');
Route::post('/checkout', [PosController::class, 'checkout'])->name('pos.checkout');


/*
|--------------------------------------------------------------------------
| AREA ADMIN
|--------------------------------------------------------------------------
| Halaman ini dilindungi oleh middleware 'auth' (harus login) 
| dan middleware 'admin' (harus memiliki role admin).
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Halaman Dashboard Admin
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // CRUD Manajemen Menu Produk (Otomatis membuat route index, create, store, edit, update, destroy)
    Route::resource('products', ProductController::class);

    // Halaman Log Transaksi
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

});


/*
|--------------------------------------------------------------------------
| AREA PROFILE & AUTHENTICATION (Bawaan Laravel Breeze)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
