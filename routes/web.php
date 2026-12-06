<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\KitchenController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TableController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Redirect root ke dashboard atau pos berdasarkan role
Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    if (Auth::user()->role === 'admin') {
        return redirect()->route('dashboard');
    }

    if (Auth::user()->role === 'kasir') {
        return redirect()->route('pos.index');
    }

    if (Auth::user()->role === 'admin_dapur') {
        return redirect()->route('kitchen.index');
    }

    if (Auth::user()->role === 'admin_pembersih_meja') {
        return redirect()->route('tables.index');
    }
});

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    // FITUR ADMIN PEMBERSIH MEJA
    Route::middleware('role:admin_pembersih_meja')->group(function () {
        Route::get('/tables', [TableController::class, 'index'])
        ->name('tables.index');

        Route::post('/tables/{table}/dirty', [TableController::class, 'dirty'])
        ->name('tables.dirty');
    
        Route::post('/tables/{table}/clean', [TableController::class, 'clean'])
        ->name('tables.clean');
    });

    // FITUR ADMIN DAPUR
    Route::middleware('role:admin_dapur')->group(function () {
        Route::get('/kitchen', [KitchenController::class, 'index'])
        ->name('kitchen.index');

        Route::post('/kitchen/{transaction}/start', [KitchenController::class, 'start'])
        ->name('kitchen.start');
        
        Route::post('/kitchen/{transaction}/complete', [KitchenController::class, 'complete'])
        ->name('kitchen.complete');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

   // FITUR KASIR
    // Hanya Kasir yang bisa membuka POS dan membuat transaksi
    Route::middleware('role:kasir')->group(function () {

        Route::get('/pos', [PosController::class, 'index'])
            ->name('pos.index');

        Route::post('/transactions', [TransactionController::class, 'store'])
            ->name('transactions.store');
    });

    // Bisa diakses Kasir dan Admin / Owner
    Route::middleware('role:kasir,admin')->group(function () {

        Route::get('/transactions', [TransactionController::class, 'index'])
            ->name('transactions.index');

        Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])
            ->name('transactions.show');

        Route::get('/transactions/{transaction}/receipt', [TransactionController::class, 'receipt'])
            ->name('transactions.receipt');
    });

    // FITUR ADMIN (Hanya dapat diakses oleh Admin / Pemilik)
    Route::middleware('role:admin')->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Master Kategori
        Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);

        Route::resource('products', ProductController::class);

        // Manajemen Stok & Barang Masuk
        Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
        Route::get('/stock/in', [StockController::class, 'createIn'])->name('stock.in');
        Route::post('/stock/in', [StockController::class, 'storeIn'])->name('stock.in.store');
        Route::get('/stock/history', [StockController::class, 'history'])->name('stock.history');

        // Keuangan
        Route::get('/finance', [ReportController::class, 'finance'])->name('finance.index');

        // Laporan & Rekap
        Route::get('/reports/daily', [ReportController::class, 'daily'])->name('reports.daily');
        Route::get('/reports/monthly', [ReportController::class, 'monthly'])->name('reports.monthly');
        Route::get('/reports/products', [ReportController::class, 'products'])->name('reports.products');

        // Manajemen Pengguna
        Route::resource('users', UserController::class)->except(['show']);
    });
});