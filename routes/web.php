<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PosController;
use Illuminate\Support\Facades\Route;

// Autentikasi Login & Logout
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Halaman utama (Kasir hanya bisa akses tampilan Kasir; Admin bisa semua tab)
    Route::get('/', [AdminController::class, 'index'])->name('pos.index');
    Route::get('/kasir', [AdminController::class, 'index'])->name('pos.kasir');

    // Transaksi Kasir & List Orderan (bisa diakses Kasir & Admin)
    Route::post('/kasir/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
    Route::get('/kasir/orders/{order}', [PosController::class, 'showOrder'])->name('pos.orders.show');
    Route::patch('/kasir/orders/{order}/prep-status', [PosController::class, 'updatePrepStatus'])->name('pos.orders.prep');
    Route::delete('/kasir/orders/{order}', [PosController::class, 'destroyOrder'])->name('pos.orders.delete');

    // Area Khusus Admin
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');

        // Menu, Stok Menu, Harga Jual, Foto & Harga Modal (HPP)
        Route::post('/menus', [AdminController::class, 'storeMenu'])->name('menus.store');
        Route::post('/menus/{menu}/update', [AdminController::class, 'updateMenu'])->name('menus.update');
        Route::patch('/menus/{menu}/quick', [AdminController::class, 'quickUpdateMenuStockPrice'])->name('menus.quick');
        Route::put('/menus/{menu}/recipe', [AdminController::class, 'updateMenuRecipe'])->name('menus.recipe');
        Route::delete('/menus/{menu}', [AdminController::class, 'deleteMenu'])->name('menus.delete');

        // Stok Bahan & Barang (Inventory)
        Route::post('/ingredients', [AdminController::class, 'storeIngredient'])->name('ingredients.store');
        Route::post('/ingredients/{ingredient}/adjust', [AdminController::class, 'adjustIngredientStock'])->name('ingredients.adjust');
        Route::delete('/ingredients/{ingredient}', [AdminController::class, 'deleteIngredient'])->name('ingredients.delete');

        // Pengeluaran & Rekapitulasi Harian
        Route::post('/expenses', [AdminController::class, 'storeExpense'])->name('expenses.store');
        Route::delete('/expenses/{expense}', [AdminController::class, 'deleteExpense'])->name('expenses.delete');
        Route::post('/orders/{order}/cancel', [AdminController::class, 'cancelOrder'])->name('orders.cancel');
        Route::get('/recap/export-csv', [AdminController::class, 'exportDailyCsv'])->name('recap.export');

        // Kelola User (Admin & Kasir)
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
    });
});
