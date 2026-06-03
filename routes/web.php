<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\SellerInventoryController;
use App\Http\Controllers\CashController;
use App\Http\Controllers\AdminCashController;
use App\Http\Controllers\RestockRequestController;
use App\Http\Controllers\AuditController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('sales', SaleController::class);
    Route::resource('customers', CustomerController::class);

    // Caixa do Vendedor
    Route::get('cash', [CashController::class, 'index'])->name('cash.index');
    Route::post('cash/open', [CashController::class, 'open'])->name('cash.open');
    Route::get('cash/close', [CashController::class, 'showCloseForm'])->name('cash.close.form');
    Route::post('cash/close', [CashController::class, 'close'])->name('cash.close');
    Route::get('cash/{session}', [CashController::class, 'show'])->name('cash.show');

    // Rotas exclusivas de ADMIN
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('products', ProductController::class);
        Route::resource('suppliers', SupplierController::class);
        Route::resource('purchase-orders', PurchaseOrderController::class);
        Route::post('purchase-orders/{purchase_order}/receive', [PurchaseOrderController::class, 'receive'])->name('purchase-orders.receive');
        
        // Caixa Admin
        Route::get('admin/cash', [AdminCashController::class, 'index'])->name('admin.cash.index');
        Route::get('admin/cash/{transfer}', [AdminCashController::class, 'show'])->name('admin.cash.show');
        Route::post('admin/cash/{transfer}/status', [AdminCashController::class, 'updateStatus'])->name('admin.cash.update-status');
        Route::get('admin/cash/session/{session}', [AdminCashController::class, 'session'])->name('admin.cash.session');
        
        Route::get('stock', [StockMovementController::class, 'index'])->name('stock.index');
        Route::get('stock/create', [StockMovementController::class, 'create'])->name('stock.create');
        Route::post('stock', [StockMovementController::class, 'store'])->name('stock.store');
        
        Route::post('restock/{restockRequest}/approve', [RestockRequestController::class, 'approve'])->name('restock.approve');
        Route::post('restock/{restockRequest}/reject', [RestockRequestController::class, 'reject'])->name('restock.reject');
        
        Route::get('audits', [AuditController::class, 'index'])->name('admin.audits.index');
    });

    // Módulo de Vendedores (Acessível a todos autenticados)
    Route::get('my-inventory', [SellerInventoryController::class, 'index'])->name('seller.inventory');
    Route::get('restock', [RestockRequestController::class, 'index'])->name('restock.index');
    Route::get('restock/create', [RestockRequestController::class, 'create'])->name('restock.create');
    Route::post('restock', [RestockRequestController::class, 'store'])->name('restock.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
