<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryMovementController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockEntryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware(['auth', 'role:owner,worker'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Productos - lectura para ambos roles
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');

    // Rutas exclusivas del Dueño (owner)
    Route::middleware('role:owner')->group(function () {
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
        Route::post('/products/{product}/adjust', [ProductController::class, 'adjust'])->name('products.adjust');

        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('brands', BrandController::class)->except(['show']);
        Route::resource('suppliers', SupplierController::class)->except(['show']);

        Route::post('/entries/{entry}/cancel', [StockEntryController::class, 'cancel'])->name('entries.cancel');
        Route::post('/sales/{sale}/cancel', [SaleController::class, 'cancel'])->name('sales.cancel');

        Route::resource('users', UserController::class)->except(['show', 'destroy']);
        Route::patch('/users/{user}/toggle', [UserController::class, 'toggleActive'])->name('users.toggle');
    });

    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

    // Clientes y Vehículos (ambos roles pueden registrar clientes y vehículos en mostrador)
    Route::resource('customers', CustomerController::class)->except(['destroy']);
    Route::post('/customers/{customer}/vehicles', [CustomerController::class, 'storeVehicle'])->name('customers.vehicles.store');
    Route::delete('/customers/{customer}/vehicles/{vehicle}', [CustomerController::class, 'destroyVehicle'])->name('customers.vehicles.destroy');

    // Entradas de inventario (compras / recepciones)
    Route::resource('entries', StockEntryController::class)->only(['index', 'create', 'store', 'show']);

    // Salidas / Ventas
    Route::resource('sales', SaleController::class)->only(['index', 'create', 'store', 'show']);

    // Kardex / Historial de movimientos
    Route::get('/movements', [InventoryMovementController::class, 'index'])->name('movements.index');
});
