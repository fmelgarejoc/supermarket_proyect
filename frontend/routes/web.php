<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\NotificationController;
use App\Http\Middleware\AuthenticateApi;
use Illuminate\Support\Facades\Route;

// Auth (rutas públicas)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout']);

// Rutas protegidas (requieren autenticación)
Route::middleware([AuthenticateApi::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    
    // Company
    Route::get('/companies', [CompanyController::class, 'index']);
    Route::get('/companies/create', [CompanyController::class, 'create']);
    Route::post('/companies', [CompanyController::class, 'store']);
    Route::get('/companies/{id}/edit', [CompanyController::class, 'edit']);
    Route::put('/companies/{id}', [CompanyController::class, 'update']);
    Route::delete('/companies/{id}', [CompanyController::class, 'destroy']);

    Route::get('/branches', [CompanyController::class, 'branches']);
    Route::get('/branches/create', [CompanyController::class, 'createBranch']);
    Route::post('/branches', [CompanyController::class, 'storeBranch']);
    
    // Products
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/create', [ProductController::class, 'create']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::get('/products/{id}/edit', [ProductController::class, 'edit']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
    
    Route::get('/categories', [ProductController::class, 'categories']);
    Route::post('/categories', [ProductController::class, 'storeCategory']);
    
    Route::get('/brands', [ProductController::class, 'brands']);
    Route::post('/brands', [ProductController::class, 'storeBrand']);
    
    // Inventory
    Route::get('/inventory', [InventoryController::class, 'index']);
    Route::get('/inventory/stock', [InventoryController::class, 'stock']);
    Route::get('/inventory/kardex/{productId}', [InventoryController::class, 'kardex']);
    Route::post('/inventory/input', [InventoryController::class, 'addStock']);
    Route::post('/inventory/output', [InventoryController::class, 'removeStock']);
    Route::post('/inventory/transfer', [InventoryController::class, 'transfer']);
    Route::post('/inventory/load', [InventoryController::class, 'loadExcel']);
    
    // Sales
    Route::get('/sales', [SaleController::class, 'index']);
    Route::get('/sales/create', [SaleController::class, 'create']);
    Route::post('/sales', [SaleController::class, 'store']);
    Route::get('/sales/{id}', [SaleController::class, 'show']);
    Route::put('/sales/{id}/cancel', [SaleController::class, 'cancel']);
    Route::get('/sales/{id}/invoice', [SaleController::class, 'generateInvoice']); // ✅ NUEVA RUTA
    Route::get('/sales/{id}/preview', [SaleController::class, 'previewInvoice']);
    
    // Customers
    Route::get('/customers', [CustomerController::class, 'index']);
    Route::get('/customers/create', [CustomerController::class, 'create']);
    Route::post('/customers', [CustomerController::class, 'store']);
    Route::get('/customers/{id}', [CustomerController::class, 'show']);
    Route::get('/customers/{id}/history', [CustomerController::class, 'history']);
    Route::post('/customers/{id}/points', [CustomerController::class, 'assignPoints']);
    
    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/customer/{id}', [NotificationController::class, 'customerNotifications']);
});