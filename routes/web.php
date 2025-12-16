<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Buyer\ProductRequestController as BuyerProductRequestController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RequestManagementController;
use App\Http\Controllers\Admin\SupplierController;
use Illuminate\Support\Facades\Route;

// Landing page
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Buyer routes
Route::middleware(['auth', 'role:buyer'])->prefix('buyer')->name('buyer.')->group(function () {
    Route::get('requests', [BuyerProductRequestController::class, 'index'])->name('requests.index');
    Route::get('requests/create', [BuyerProductRequestController::class, 'create'])->name('requests.create');
    Route::post('requests', [BuyerProductRequestController::class, 'store'])->name('requests.store');
    Route::get('requests/{productRequest}', [BuyerProductRequestController::class, 'show'])->name('requests.show');
    
    Route::post('offers/{offer}/accept', [BuyerProductRequestController::class, 'acceptOffer'])->name('offers.accept');
    Route::post('offers/{offer}/reject', [BuyerProductRequestController::class, 'rejectOffer'])->name('offers.reject');
    Route::post('requests/{productRequest}/confirm-receipt', [BuyerProductRequestController::class, 'confirmReceipt'])->name('requests.confirm_receipt');
    
    // Supplier browsing
    Route::get('suppliers', [\App\Http\Controllers\Buyer\SupplierController::class, 'index'])->name('suppliers.index');
    Route::get('suppliers/{supplier}', [\App\Http\Controllers\Buyer\SupplierController::class, 'show'])->name('suppliers.show');
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Request Management
    Route::get('requests', [RequestManagementController::class, 'index'])->name('requests.index');
    Route::get('requests/{productRequest}', [RequestManagementController::class, 'show'])->name('requests.show');
    Route::post('requests/{productRequest}/status', [RequestManagementController::class, 'updateStatus'])->name('requests.update_status');
    Route::post('requests/{productRequest}/offers', [RequestManagementController::class, 'storeOffer'])->name('requests.offers.store');
    Route::post('requests/{productRequest}/fulfillment', [RequestManagementController::class, 'updateFulfillment'])->name('requests.fulfillment.update');
    
    // Supplier Management
    Route::get('suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
    Route::get('suppliers/create', [SupplierController::class, 'create'])->name('suppliers.create');
    Route::post('suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
    Route::get('suppliers/{supplier}', [SupplierController::class, 'show'])->name('suppliers.show');
    Route::get('suppliers/{supplier}/edit', [SupplierController::class, 'edit'])->name('suppliers.edit');
    Route::put('suppliers/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');
    Route::delete('suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');
    Route::post('suppliers/{supplier}/promote', [SupplierController::class, 'promote'])->name('suppliers.promote');
    Route::post('suppliers/{supplier}/demote', [SupplierController::class, 'demote'])->name('suppliers.demote');
});
