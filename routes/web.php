<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\StockController;
use Illuminate\Support\Facades\Route;

// Halaman awal
Route::get('/', function () {
    return redirect()->route('login');
});

// Login
Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');

});

// Logout
Route::middleware('auth')->group(function () {

    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

});

// ROUTE OWNER
Route::middleware(['auth'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {

        // MANAJEMEN CABANG
        Route::resource('branches', BranchController::class);

        // MANAJEMEN KARYAWAN
        Route::prefix('employee')
            ->name('employee.')
            ->group(function () {

                Route::get('/', [KaryawanController::class, 'index'])
                    ->name('index');

                Route::get('/create', [KaryawanController::class, 'create'])
                    ->name('create');

                Route::post('/', [KaryawanController::class, 'store'])
                    ->name('store');

                Route::get('/{id}', [KaryawanController::class, 'show'])
                    ->name('show');

                Route::get('/{id}/edit', [KaryawanController::class, 'edit'])
                    ->name('edit');

                Route::put('/{id}', [KaryawanController::class, 'update'])
                    ->name('update');

                Route::delete('/{id}', [KaryawanController::class, 'destroy'])
                    ->name('destroy');

                Route::patch('/{id}/toggle-status', [KaryawanController::class, 'toggleStatus'])
                    ->name('toggleStatus');
            });

            // MANAJEMEN KATEGORI PRODUK
            Route::resource('categories', CategoryController::class)->except(['show']);

            // MANAJEMEN PRODUK
            Route::resource('products', ProductController::class);

            // MANAJEMEN STOK
            Route::get('/stocks', [StockController::class, 'index'])->name('stocks.index');
            Route::get('/stocks/in', [StockController::class, 'createIn'])->name('stocks.create-in');
            Route::post('/stocks/in', [StockController::class, 'storeIn'])->name('stocks.store-in');
            Route::get('/stocks/out', [StockController::class, 'createOut'])->name('stocks.create-out');
            Route::post('/stocks/out', [StockController::class, 'storeOut'])->name('stocks.store-out');
            Route::get('/stocks/history', [StockController::class, 'history'])->name('stocks.history');

            // MANAJEMEN PEMBELIAN
            Route::resource('purchases', PurchaseController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
            Route::get('/purchases/products/{branch}', [PurchaseController::class,'getProducts'])->name('purchases.products');
});


// DASHBOARD
Route::middleware(['auth'])->group(function () {

    // Dashboard Owner
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('owner.dashboard');

    // Memilih cabang
    Route::post('/owner/switch-branch', [DashboardController::class, 'switchBranch'])
        ->name('owner.switchBranch');

    // Dashboard Admin
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->name('admin.dashboard');

    // Dashboard Kasir
    Route::get('/kasir/dashboard', [DashboardController::class, 'kasir'])
        ->name('kasir.dashboard');

});

