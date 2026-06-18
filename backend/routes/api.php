<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\NotificationController;

// Rutas públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas con auth:api (usando JWT)
Route::group(['middleware' => 'auth:api'], function () {
    
    // Auth
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // ========================================
    // COMPANY SERVICE
    // ========================================
    Route::prefix('company')->group(function () {
        // Rutas FIJAS de companies
        Route::post('/companies', [CompanyController::class, 'createCompany']);
        Route::get('/companies', [CompanyController::class, 'getCompanies']);
        
        // Rutas FIJAS de branches
        Route::post('/branches', [CompanyController::class, 'createBranch']);
        Route::get('/branches', [CompanyController::class, 'getBranches']);
        
        // Rutas con {id} - Companies
        Route::get('/companies/{id}', [CompanyController::class, 'getCompany']);
        Route::put('/companies/{id}', [CompanyController::class, 'updateCompany']);
        Route::delete('/companies/{id}', [CompanyController::class, 'deleteCompany']);
        
        // Rutas con {id} - Branches
        Route::get('/branches/{id}', [CompanyController::class, 'getBranch']);
        Route::put('/branches/{id}', [CompanyController::class, 'updateBranch']);
        Route::delete('/branches/{id}', [CompanyController::class, 'deleteBranch']);
    });
    
    // ========================================
    // PRODUCT SERVICE ✅ (ya está bien)
    // ========================================
    Route::prefix('products')->group(function () {
        // Rutas FIJAS
        Route::post('/', [ProductController::class, 'createProduct']);
        Route::get('/', [ProductController::class, 'getProducts']);
        
        Route::post('/categories', [ProductController::class, 'createCategory']);
        Route::get('/categories', [ProductController::class, 'getCategories']);
        
        Route::post('/brands', [ProductController::class, 'createBrand']);
        Route::get('/brands', [ProductController::class, 'getBrands']);
        
        // Rutas con {id} - Products
        Route::get('/{id}', [ProductController::class, 'getProduct']);
        Route::put('/{id}', [ProductController::class, 'updateProduct']);
        Route::delete('/{id}', [ProductController::class, 'deleteProduct']);
        
        // Rutas con {id} - Categories
        Route::get('/categories/{id}', [ProductController::class, 'getCategory']);
        Route::put('/categories/{id}', [ProductController::class, 'updateCategory']);
        Route::delete('/categories/{id}', [ProductController::class, 'deleteCategory']);
        
        // Rutas con {id} - Brands
        Route::get('/brands/{id}', [ProductController::class, 'getBrand']);
        Route::put('/brands/{id}', [ProductController::class, 'updateBrand']);
        Route::delete('/brands/{id}', [ProductController::class, 'deleteBrand']);
    });
    
    // ========================================
    // INVENTORY SERVICE ✅ (bien, no hay conflicto)
    // ========================================
    Route::prefix('inventory')->group(function () {
        Route::get('/stock/{productId}', [InventoryController::class, 'getProductStock']);
        Route::get('/balance', [InventoryController::class, 'getBalance']);
        Route::get('/kardex/{productId}', [InventoryController::class, 'getKardex']);
        Route::post('/input', [InventoryController::class, 'addStock']);
        Route::post('/output', [InventoryController::class, 'removeStock']);
        Route::post('/transfer', [InventoryController::class, 'transferStock']);
        Route::post('/load-excel', [InventoryController::class, 'loadExcel']);
    });
    
    // ========================================
    // SALES SERVICE (CORREGIDO)
    // ========================================
    Route::prefix('sales')->group(function () {
        // Rutas FIJAS primero
        Route::post('/', [SaleController::class, 'createSale']);
        Route::get('/', [SaleController::class, 'getSales']);
        Route::get('/products/available', [SaleController::class, 'getAvailableProducts']);
        
        // Rutas con {id} al final
        Route::get('/{id}', [SaleController::class, 'getSale']);
        Route::put('/{id}/cancel', [SaleController::class, 'cancelSale']);
    });
    
    // ========================================
    // CUSTOMER SERVICE (CORREGIDO)
    // ========================================
    Route::prefix('customers')->group(function () {
        // Rutas FIJAS primero
        Route::post('/', [CustomerController::class, 'createCustomer']);
        Route::get('/', [CustomerController::class, 'getCustomers']);
        
        // Rutas con {id} y sub-rutas específicas (más específicas primero)
        Route::get('/{id}/history', [CustomerController::class, 'getCustomerHistory']);
        Route::post('/{id}/points', [CustomerController::class, 'assignPoints']);
        Route::post('/{id}/redeem', [CustomerController::class, 'redeemPoints']);
        
        // Rutas con {id} genéricas (menos específicas, al final)
        Route::get('/{id}', [CustomerController::class, 'getCustomer']);
        Route::put('/{id}', [CustomerController::class, 'updateCustomer']);
    });
    
    // ========================================
    // NOTIFICATION SERVICE ✅ (bien)
    // ========================================
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'getNotifications']);
        Route::get('/customer/{customerId}', [NotificationController::class, 'getCustomerNotifications']);
        Route::get('/{id}', [NotificationController::class, 'getNotification']);
    });
});