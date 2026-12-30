
<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\TransactionHistoryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');

});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Dashboard Owner
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('owner.dashboard');

    // Owner memilih cabang
    Route::post('/owner/switch-branch', [DashboardController::class, 'switchBranch'])
        ->name('owner.switchBranch');

    // Dashboard Admin
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->name('admin.dashboard');

    // Dashboard Kasir
    Route::get('/cashier', [DashboardController::class, 'cashier'])
        ->name('cashier.index');

});

/*
|--------------------------------------------------------------------------
| ROUTE OWNER
|--------------------------------------------------------------------------
| Semua method pada controller di dalam grup ini tetap harus
| memeriksa role owner sebelum menjalankan operasi.
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {

        // Manajemen cabang
        Route::resource('branches', BranchController::class);

        // Manajemen karyawan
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

        // Manajemen kategori
        Route::resource('categories', CategoryController::class)
            ->except(['show']);

        // Manajemen produk
        Route::resource('products', ProductController::class);

        // Manajemen stok
        Route::get('/stocks', [StockController::class, 'index'])
            ->name('stocks.index');

        Route::get('/stocks/in', [StockController::class, 'createIn'])
            ->name('stocks.create-in');

        Route::post('/stocks/in', [StockController::class, 'storeIn'])
            ->name('stocks.store-in');

        Route::get('/stocks/out', [StockController::class, 'createOut'])
            ->name('stocks.create-out');

        Route::post('/stocks/out', [StockController::class, 'storeOut'])
            ->name('stocks.store-out');

        Route::get('/stocks/history', [StockController::class, 'history'])
            ->name('stocks.history');

        // Manajemen pembelian
        Route::resource('purchases', PurchaseController::class)
            ->only([
                'index',
                'create',
                'store',
                'edit',
                'update',
                'destroy'
            ]);

        Route::get('/purchases/products/{branch}', [PurchaseController::class, 'getProducts'])
            ->name('purchases.products');

        Route::post('/owner/switch-branch', [DashboardController::class, 'switchBranch'])
            ->name('owner.switchBranch');

    });

/*
|--------------------------------------------------------------------------
| ROUTE KASIR
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('cashier')
    ->name('cashier.')
    ->group(function () {

        // Halaman kasir
        Route::get('/', [CashierController::class, 'index'])
            ->name('index');

        // Pencarian produk
        Route::get('/search-products', [CashierController::class, 'searchProducts'])
            ->name('search');

        // Checkout
        Route::post('/checkout', [CashierController::class, 'checkout'])
            ->name('checkout');

        // Detail transaksi
        Route::get('/transaction/{id}', [CashierController::class, 'show'])
            ->name('show');

        // Buku piutang
        Route::get('/receivables', [CashierController::class, 'receivables'])
            ->name('receivables');

        // Laporan piutang
        Route::get('/receivables/report', [CashierController::class, 'receivablesReport'])
            ->name('receivables.report');

        // Pembayaran piutang
        Route::post('/receivables/payment', [CashierController::class, 'storeReceivablePayment'])
            ->name('receivables.payment');

        // Detail piutang
        Route::get('/receivables/{id}', [CashierController::class, 'showReceivable'])
            ->name('receivables.show');

        // Riwayat transaksi
        Route::get('/transactions', [TransactionHistoryController::class, 'index'])
            ->name('transactions.index');

        // Detail riwayat transaksi
        Route::get('/transactions/{id}', [TransactionHistoryController::class, 'show'])
            ->name('transactions.show');

        // Cetak struk
        Route::get('/transactions/{id}/receipt', [TransactionHistoryController::class, 'receipt'])
            ->name('transactions.receipt');

    });
