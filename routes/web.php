<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportBackupController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WebSettingController;
use App\Http\Controllers\RecycleBinController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Transaction Routes (accessible by all authenticated users)
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions/history', [TransactionController::class, 'history'])->name('transactions.history');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::get('/transactions/{transaction}/print', [TransactionController::class, 'print'])->name('transactions.print');
    Route::get('/transactions/{transaction}/print80mm', [TransactionController::class, 'print80mm'])->name('transactions.print80mm');
    
    // Barcode image route (accessible by all authenticated users)
    // Menggunakan where untuk menerima karakter khusus dalam barcode
    Route::get('/products/barcode/{barcode}', [ProductController::class, 'generateBarcode'])
        ->where('barcode', '.*')
        ->name('products.barcode-image');
    
    // Admin + Superadmin Routes
    Route::middleware('role:admin,superadmin')->group(function () {
        // Product Routes
        Route::resource('products', ProductController::class);
        Route::get('/products/{product}/barcode/print', [ProductController::class, 'printBarcode'])
            ->name('products.barcode.print');
        Route::post('/products/{product}/restock', [ProductController::class, 'restock'])->name('products.restock');
        Route::get('/api/products/barcode', [ProductController::class, 'getByBarcode'])->name('products.barcode');
        Route::get('/api/products/generate-barcode', [ProductController::class, 'generateRandomBarcode'])->name('products.generate-barcode');
        
        // Category Routes
        Route::resource('categories', CategoryController::class);
        
        // User Routes
        Route::resource('users', UserController::class);
        
        // Report Routes
        Route::get('/reports/dashboard', [ReportController::class, 'dashboard'])->name('reports.dashboard');
        Route::get('/reports/daily', [ReportController::class, 'daily'])->name('reports.daily');
        Route::get('/reports/weekly', [ReportController::class, 'weekly'])->name('reports.weekly');
        Route::get('/reports/monthly', [ReportController::class, 'monthly'])->name('reports.monthly');
        Route::get('/reports/best-selling', [ReportController::class, 'bestSelling'])->name('reports.best-selling');
        Route::get('/reports/transaction-history', [ReportController::class, 'transactionHistory'])->name('reports.transaction-history');

        // Web Settings (Store info, logo, receipt)
        Route::get('/settings/web', [WebSettingController::class, 'edit'])->name('settings.web.edit');
        Route::post('/settings/web', [WebSettingController::class, 'update'])->name('settings.web.update');
    });

    // Superadmin Only Routes (Backup Laporan)
    Route::middleware('role:superadmin')->group(function () {
        Route::get('/reports/backup', [ReportBackupController::class, 'index'])->name('reports.backup');
        Route::post('/reports/backup/download', [ReportBackupController::class, 'download'])->name('reports.backup.download');

        // Recycle Bin (Soft Delete Management)
        Route::get('/recycle-bin/users', [RecycleBinController::class, 'users'])->name('recycle-bin.users');
        Route::post('/recycle-bin/users/{id}/restore', [RecycleBinController::class, 'restoreUser'])->name('recycle-bin.users.restore');
        Route::post('/recycle-bin/users/{id}/force-delete', [RecycleBinController::class, 'forceDeleteUser'])->name('recycle-bin.users.force-delete');

        Route::get('/recycle-bin/categories', [RecycleBinController::class, 'categories'])->name('recycle-bin.categories');
        Route::post('/recycle-bin/categories/{id}/restore', [RecycleBinController::class, 'restoreCategory'])->name('recycle-bin.categories.restore');
        Route::post('/recycle-bin/categories/{id}/force-delete', [RecycleBinController::class, 'forceDeleteCategory'])->name('recycle-bin.categories.force-delete');

        Route::get('/recycle-bin/products', [RecycleBinController::class, 'products'])->name('recycle-bin.products');
        Route::post('/recycle-bin/products/{id}/restore', [RecycleBinController::class, 'restoreProduct'])->name('recycle-bin.products.restore');
        Route::post('/recycle-bin/products/{id}/force-delete', [RecycleBinController::class, 'forceDeleteProduct'])->name('recycle-bin.products.force-delete');
    });
});
