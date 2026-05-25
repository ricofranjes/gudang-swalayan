<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\StockReportController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\StokOpnameController;
use App\Http\Controllers\SupplierController;

// halaman awal: langsung ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// dashboard gudang
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// route yang butuh login
Route::middleware('auth')->group(function () {

    // profile breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // laporan stok (view only untuk semua user)
    
    // laporan barang masuk & keluar (view only untuk semua user)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    
    // Create item (bisa diakses semua user untuk modal)
    Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
    Route::post('/items', [ItemController::class, 'store'])->name('items.store');

    // Notifications & Requests (Shared)
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    Route::post('/notifications/opname/{opnameId}/read', [NotificationController::class, 'markOpnameAsRead'])->name('notifications.opname.read');

    // System Reports (Shared)
    Route::get('/notifications/system/expired', [NotificationController::class, 'systemExpired'])->name('notifications.system.expired');
    Route::get('/notifications/system/expired/{movement}', [NotificationController::class, 'showExpired'])->name('notifications.system.expired.show');
});

// Kepala Gudang Routes
Route::middleware(['auth', 'kepala.gudang'])->group(function () {
    // Export Excel (must be before resource routes)
    Route::get('/items/export', [ItemController::class, 'export'])->name('items.export');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('/stock/report/export', [StockReportController::class, 'export'])->name('stock.report.export');

    Route::resource('items', ItemController::class)->except(['create']);
    Route::get('/items/{item}/batches', [ItemController::class, 'showBatches'])->name('items.batches');
    Route::resource('categories', CategoryController::class);
    Route::resource('suppliers', SupplierController::class);

    // tambah stok per-item (form + submit)
    Route::get('items/{item}/add-stock', [ItemController::class, 'addStockForm'])->name('items.add-stock-form');
    Route::post('items/{item}/add-stock', [ItemController::class, 'addStock'])->name('items.add-stock');

    // stok masuk (tambah stok banyak via barcode)
    Route::get('/stock', [ItemController::class, 'stockForm'])->name('stock.form');
    Route::post('/stock/process', [ItemController::class, 'stockProcess'])->name('stock.process');
    Route::post('/stock/commit', [ItemController::class, 'stockCommit'])->name('stock.commit');
    Route::post('/stock/clear', [ItemController::class, 'stockClear'])->name('stock.clear');
    Route::post('/stock/remove-item', [ItemController::class, 'stockRemoveItem'])->name('stock.remove-item');

    // tambah stok individual
    Route::get('/stock/add', [ItemController::class, 'addStockForm'])->name('stock.add-form');
    Route::get('/stock/find', [ItemController::class, 'findStockItem'])->name('stock.find-item');
    Route::post('/stock/add-to-cart', [ItemController::class, 'addToCart'])->name('stock.add-to-cart');
    Route::post('/stock/remove-from-cart', [ItemController::class, 'removeFromCart'])->name('stock.remove-from-cart');
    Route::post('/stock/clear-cart', [ItemController::class, 'clearCart'])->name('stock.clear-cart');
    Route::post('/stock/commit-cart', [ItemController::class, 'commitCart'])->name('stock.commit-cart');

    // retur stok (bulk input sama seperti tambah stok)
    Route::get('/stock/retur', [ItemController::class, 'returStockForm'])->name('stock.retur.form');
    Route::post('/stock/retur/commit', [ItemController::class, 'returCommit'])->name('stock.retur.commit');
    
    // retur stok individual (legacy)
    Route::get('/stock/retur/find', [ItemController::class, 'findReturItem'])->name('stock.retur.find-item');
    Route::post('/stock/retur/add-to-cart', [ItemController::class, 'addToReturCart'])->name('stock.retur.add-to-cart');
    Route::post('/stock/retur/remove-from-cart', [ItemController::class, 'removeFromReturCart'])->name('stock.retur.remove-from-cart');
    Route::post('/stock/retur/clear-cart', [ItemController::class, 'clearReturCart'])->name('stock.retur.clear-cart');
    Route::post('/stock/retur/commit-cart', [ItemController::class, 'commitReturCart'])->name('stock.retur.commit-cart');

    // User Management
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

    // Stok Opname - Approval (Kepala Gudang only)
    Route::post('/stok-opname/{opname}/approve', [StokOpnameController::class, 'approve'])->name('stok-opname.approve');
    Route::post('/stok-opname/{opname}/reject', [StokOpnameController::class, 'reject'])->name('stok-opname.reject');

    // Auto Deduct Near Expiry (Manual Trigger)
    Route::post('/expiry/auto-deduct', [NotificationController::class, 'triggerAutoDeduct'])->name('expiry.auto-deduct');

    // Notifications & Requests Management (Kepala Gudang only features)
    Route::get('/notifications/pending', [NotificationController::class, 'pendingRequests'])->name('notifications.pending');



    // Request Management (Kepala Gudang)
    Route::get('/requests', [RequestController::class, 'index'])->name('requests.index');
    Route::post('/requests/{stockRequest}/approve', [RequestController::class, 'approve'])->name('requests.approve');
    Route::post('/requests/{stockRequest}/reject', [RequestController::class, 'reject'])->name('requests.reject');
    
    // Laporan Hasil Pengurangan Stok Otomatis (Kepala Gudang)
    Route::get('/reports/stock-movements', [ReportController::class, 'stockMovements'])->name('reports.stock-movements');
    
    // Laporan Input & Retur Barang (Per Supplier Grouped)
    Route::get('/reports/supplier-transactions', [ReportController::class, 'supplierTransactions'])->name('reports.supplier-transactions');
    
    // Laporan Hasil Sistem Otomatis (Kepala Gudang)
    Route::get('/reports/system-movements', [ReportController::class, 'systemMovements'])->name('reports.system-movements');
    
    // Laporan Transaksi Lengkap (Kepala Gudang)
    Route::get('/reports/transactions', [ReportController::class, 'transactions'])->name('reports.transactions');
    
    });

// User Biasa Routes (View Only)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // Shared Request Detail
    Route::get('/requests/{id}/detail', [RequestController::class, 'detail'])->name('requests.detail');
    Route::post('/requests/{stockRequest}/complete', [RequestController::class, 'complete'])->name('requests.complete');
    
    // Request Barang (Pegawai)
    Route::middleware(['pegawai'])->group(function () {
        Route::get('/requests/create', [RequestController::class, 'create'])->name('requests.create');
        Route::post('/requests', [RequestController::class, 'store'])->name('requests.store');
        Route::get('/requests/my', [RequestController::class, 'myRequests'])->name('requests.my');
        Route::get('/requests/{id}/show', [RequestController::class, 'show'])->name('requests.show');
        Route::get('/requests/{id}/modal', [RequestController::class, 'showModal'])->name('requests.modal');
        // Riwayat permintaan dipetakan ke myRequests jika tidak ada request-history.index di rute lain
        Route::get('/request-history', [RequestController::class, 'myRequests'])->name('request-history.index');
    });

    // Stok Opname Routes (Akses dicek di Controller)
    Route::get('/stok-opname', [StokOpnameController::class, 'index'])->name('stok-opname.index');
    Route::get('/stok-opname/create', [StokOpnameController::class, 'create'])->name('stok-opname.create');
    Route::post('/stok-opname', [StokOpnameController::class, 'store'])->name('stok-opname.store');
    Route::get('/stok-opname/{opname}', [StokOpnameController::class, 'show'])->name('stok-opname.show');
    Route::get('/stok-opname/{opname}/edit', [StokOpnameController::class, 'edit'])->name('stok-opname.edit');
    Route::put('/stok-opname/{opname}', [StokOpnameController::class, 'update'])->name('stok-opname.update');
    Route::delete('/stok-opname/{opname}', [StokOpnameController::class, 'destroy'])->name('stok-opname.destroy');

    // Lightweight/User Stock Opname UI (Alternative)
    Route::get('/stock-opname/create-user', [\App\Http\Controllers\StockOpname\UserStockOpnameController::class, 'create'])->name('stock-opname.user.create');
    Route::post('/stock-opname/user', [\App\Http\Controllers\StockOpname\UserStockOpnameController::class, 'store'])->name('stock-opname.user.store');
    Route::get('/stock-opname/batch-items', [\App\Http\Controllers\StockOpname\UserStockOpnameController::class, 'batchItems'])->name('stock-opname.batch.items');

});

    // Kepala Gudang review routes
    Route::middleware(['auth','kepala.gudang'])->group(function(){
        Route::get('/stock-opname/review', [App\Http\Controllers\StockOpname\KepalaStockOpnameController::class, 'index'])->name('stock-opname.kepala.index');
        Route::get('/stock-opname/review/{stockOpname}', [App\Http\Controllers\StockOpname\KepalaStockOpnameController::class, 'show'])->name('stock-opname.kepala.show');
        Route::post('/stock-opname/review/{stockOpname}/approve', [App\Http\Controllers\StockOpname\KepalaStockOpnameController::class, 'approve'])->name('stock-opname.kepala.approve');
    });

require __DIR__.'/auth.php';
