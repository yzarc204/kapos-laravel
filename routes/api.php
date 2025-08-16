<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SaleInvoiceController;
use App\Http\Controllers\PurchaseInvoiceController;
use App\Http\Controllers\DebtPaymentController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Product routes
Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index']);
    Route::get('/search', [ProductController::class, 'search']);
    Route::get('/{product}', [ProductController::class, 'show']);
    Route::post('/', [ProductController::class, 'store']);
    Route::put('/{product}', [ProductController::class, 'update']);
    Route::delete('/{product}', [ProductController::class, 'destroy']);
    Route::get('/low-stock', [ProductController::class, 'getLowStock']);
    Route::get('/expiring-soon', [ProductController::class, 'getExpiringSoon']);
});

// Customer routes
Route::prefix('customers')->group(function () {
    Route::get('/', [CustomerController::class, 'index']);
    Route::get('/search', [CustomerController::class, 'search']);
    Route::get('/{customer}', [CustomerController::class, 'show']);
    Route::post('/', [CustomerController::class, 'store']);
    Route::put('/{customer}', [CustomerController::class, 'update']);
    Route::delete('/{customer}', [CustomerController::class, 'destroy']);
    Route::get('/{customer}/purchase-history', [CustomerController::class, 'getPurchaseHistory']);
});

// Sale Invoice routes
Route::prefix('sale-invoices')->group(function () {
    Route::get('/', [SaleInvoiceController::class, 'index']);
    Route::get('/{saleInvoice}', [SaleInvoiceController::class, 'show']);
    Route::post('/', [SaleInvoiceController::class, 'store']);
    Route::put('/{saleInvoice}', [SaleInvoiceController::class, 'update']);
    Route::delete('/{saleInvoice}', [SaleInvoiceController::class, 'destroy']);
    Route::get('/{saleInvoice}/pdf', [SaleInvoiceController::class, 'generatePDF']);
});

// Purchase Invoice routes
Route::prefix('purchase-invoices')->group(function () {
    Route::get('/', [PurchaseInvoiceController::class, 'index']);
    Route::get('/{purchaseInvoice}', [PurchaseInvoiceController::class, 'show']);
    Route::post('/', [PurchaseInvoiceController::class, 'store']);
    Route::put('/{purchaseInvoice}', [PurchaseInvoiceController::class, 'update']);
    Route::delete('/{purchaseInvoice}', [PurchaseInvoiceController::class, 'destroy']);
});

// Debt Payment routes
Route::prefix('debt-payments')->group(function () {
    Route::get('/', [DebtPaymentController::class, 'index']);
    Route::get('/{debtPayment}', [DebtPaymentController::class, 'show']);
    Route::post('/', [DebtPaymentController::class, 'store']);
    Route::put('/{debtPayment}', [DebtPaymentController::class, 'update']);
    Route::delete('/{debtPayment}', [DebtPaymentController::class, 'destroy']);
});

// Report routes
Route::prefix('reports')->group(function () {
    Route::get('/revenue', [ReportController::class, 'revenue']);
    Route::get('/inventory', [ReportController::class, 'inventory']);
    Route::get('/sales', [ReportController::class, 'sales']);
    Route::get('/top-products', [ReportController::class, 'topProducts']);
    Route::get('/low-stock-alerts', [ReportController::class, 'lowStockAlerts']);
    Route::get('/expiring-products', [ReportController::class, 'expiringProducts']);
});
