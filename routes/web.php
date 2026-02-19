<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Guest)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return redirect()->route('login');
    });

    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard - All authenticated users can access
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Admin Only Routes
    |--------------------------------------------------------------------------
    | Only admin can access user management and supplier management
    */
    Route::middleware('role:admin')->group(function () {
        // User Management
        Route::resource('users', \App\Http\Controllers\UserController::class)->names('users');

        // Supplier Management
        Route::resource('suppliers', \App\Http\Controllers\SupplierController::class)->names('suppliers');
    });

    /*
    |--------------------------------------------------------------------------
    | Admin & Gudang Routes
    |--------------------------------------------------------------------------
    | Admin and Gudang can access products (full CRUD), scan, print barcode, and transactions
    */
    Route::middleware('role:admin,gudang')->group(function () {
        // Barcode scanning - MUST be before resource route
        Route::get('/products/scan', [\App\Http\Controllers\ProductController::class, 'scan'])->name('products.scan');
        Route::post('/products/scan', [\App\Http\Controllers\ProductController::class, 'processScan'])->name('products.scan.process');

        // Print Barcode
        Route::get('/products/{product}/print-barcode', [\App\Http\Controllers\ProductController::class, 'printBarcode'])->name('products.print-barcode');

        // Products - Full CRUD access
        Route::resource('products', \App\Http\Controllers\ProductController::class)->names('products');

        // Transactions - Incoming (Barang Masuk)
        Route::get('/transactions/incoming', [\App\Http\Controllers\TransactionController::class, 'incoming'])->name('transactions.incoming');
        Route::post('/transactions/incoming', [\App\Http\Controllers\TransactionController::class, 'storeIncoming'])->name('transactions.incoming.store');

        // Transactions - Outgoing (Barang Keluar)
        Route::get('/transactions/outgoing', [\App\Http\Controllers\TransactionController::class, 'outgoing'])->name('transactions.outgoing');
        Route::post('/transactions/outgoing', [\App\Http\Controllers\TransactionController::class, 'storeOutgoing'])->name('transactions.outgoing.store');

        // Transaction History
        Route::get('/transactions', [\App\Http\Controllers\TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transactions/{transaction}', [\App\Http\Controllers\TransactionController::class, 'show'])->name('transactions.show');
    });

    /*
    |--------------------------------------------------------------------------
    | Pemilik Routes (Read-Only)
    |--------------------------------------------------------------------------
    | Pemilik can only view product list (read-only access)
    */
    Route::middleware('role:admin,gudang,pemilik')->group(function () {
        // Products - Read Only for Pemilik (index already in admin,gudang group)
        // This ensures pemilik can access products.index
        Route::get('/products-view', [\App\Http\Controllers\ProductController::class, 'index'])->name('products.view');
    });

    /*
    |--------------------------------------------------------------------------
    | Reports Routes (Admin & Pemilik can view reports)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin,pemilik')->group(function () {
        Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/stock', [\App\Http\Controllers\ReportController::class, 'stock'])->name('reports.stock');
        Route::get('/reports/transactions', [\App\Http\Controllers\ReportController::class, 'transactions'])->name('reports.transactions');
    });
});
