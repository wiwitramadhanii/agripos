<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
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

// Halaman setelah login
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    // Dashboard Owner
    Route::get('/owner/dashboard', [DashboardController::class, 'owner'])
        ->name('owner.dashboard');

    // Dashboard Admin
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->name('admin.dashboard');

    // Dashboard Kasir
    Route::get('/kasir/dashboard', [DashboardController::class, 'kasir'])
        ->name('kasir.dashboard');

    // Dashboard utama / daftar cabang
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    
    // Cabang
    Route::resource('branches', BranchController::class);
    Route::post('/branches/select', [DashboardController::class, 'selectBranch'])
        ->name('branches.select');

});

// Route::get('/', function () {
//     return redirect()->route('dashboard');
// });

// Route::get('/dashboard', [DashboardController::class, 'index'])
//     ->name('dashboard');

// Route::resource('branches', BranchController::class);

// Route::post('/pilih-cabang', [DashboardController::class, 'selectBranch'])
//     ->name('branches.select');