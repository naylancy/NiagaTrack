<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CourierController;
use App\Http\Controllers\CsaMonitorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicTrackingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ShippingMethodController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public & Guest Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();

        return match ($user->role) {
            'admin' => redirect()->route('dashboard'),
            'kasir' => redirect()->route('pos.index'),
            'gudang' => redirect()->route('warehouse.index'),
            'kurir' => redirect()->route('courier.index'),
            default => redirect()->route('dashboard'),
        };
    }

    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Standalone Public Tracking (OpenStreetMap + Leaflet.js, No Login Required)
Route::get('/track-order', [PublicTrackingController::class, 'index'])->name('tracking.public');
Route::get('/api/tracking/{invoice}/coords', [PublicTrackingController::class, 'apiLiveCoords'])->middleware('throttle:60,1')->name('tracking.api.coords');

/*
|--------------------------------------------------------------------------
| Authenticated System Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // User Profile (Accessible by all roles: admin, kasir, gudang, kurir)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // General Dashboard (Accessible by Admin and Kasir, or redirects)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('role:admin,kasir');
    Route::get('/api/dashboard/sales-chart', [DashboardController::class, 'apiSalesChart'])->name('dashboard.sales-chart')->middleware('role:admin,kasir');

    // POS & Cashier Module
    Route::middleware(['role:admin,kasir'])->group(function () {
        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::post('/pos/checkout', [PosController::class, 'store'])->name('pos.store');
        Route::get('/pos/daily-shift', [PosController::class, 'dailyShift'])->name('pos.daily-shift');
    });
    // Receipt can be viewed by admin, kasir, gudang
    Route::get('/pos/receipt/{transaction}', [PosController::class, 'receipt'])->name('pos.receipt')->middleware('role:admin,kasir,gudang');

    // Transactions Module
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index')->middleware('role:admin,kasir');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show')->middleware('role:admin,kasir,gudang');
    Route::post('/transactions/{transaction}/payment', [TransactionController::class, 'updatePayment'])->name('transactions.update-payment')->middleware('role:admin,kasir');
    Route::post('/transactions/{transaction}/void', [TransactionController::class, 'voidTransaction'])->name('transactions.void')->middleware('role:admin');

    // Products Catalog
    Route::get('/products', [ProductController::class, 'index'])->name('products.index')->middleware('role:admin,kasir,gudang');
    Route::get('/api/products/search', [ProductController::class, 'apiSearch'])->name('products.search');

    Route::middleware(['role:admin'])->group(function () {
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

        // Master Categories
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Master Shipping Methods
        Route::get('/shipping-methods', [ShippingMethodController::class, 'index'])->name('shipping-methods.index');
        Route::post('/shipping-methods', [ShippingMethodController::class, 'store'])->name('shipping-methods.store');
        Route::put('/shipping-methods/{shippingMethod}', [ShippingMethodController::class, 'update'])->name('shipping-methods.update');
        Route::delete('/shipping-methods/{shippingMethod}', [ShippingMethodController::class, 'destroy'])->name('shipping-methods.destroy');

        // Financial Reports & Native CSV Export
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export-csv');
        Route::get('/reports/print', [ReportController::class, 'printReport'])->name('reports.print');

        // User Management
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::post('/users/{user}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');

        // CSA (Computer Security & Assurance) Monitor
        Route::get('/csa-monitor', [CsaMonitorController::class, 'index'])->name('csa.monitor');
        Route::post('/csa-monitor/simulate-error', [CsaMonitorController::class, 'simulateError'])->name('csa.simulate-error');
    });

    // Warehouse Module
    Route::middleware(['role:admin,gudang'])->group(function () {
        Route::get('/warehouse', [WarehouseController::class, 'index'])->name('warehouse.index');
        Route::post('/warehouse/orders/{transaction}/status', [WarehouseController::class, 'updateOrderStatus'])->name('warehouse.orders.update-status');
        Route::get('/warehouse/orders/{transaction}/delivery-order', [WarehouseController::class, 'deliveryOrder'])->name('warehouse.delivery-order');
        Route::get('/warehouse/inbound', [WarehouseController::class, 'inbound'])->name('warehouse.inbound');
        Route::post('/warehouse/inbound', [WarehouseController::class, 'storeInbound'])->name('warehouse.inbound.store');
        Route::get('/warehouse/opname', [WarehouseController::class, 'opname'])->name('warehouse.opname');
        Route::post('/warehouse/opname', [WarehouseController::class, 'storeOpname'])->name('warehouse.opname.store');
        Route::get('/warehouse/stock-card', [WarehouseController::class, 'stockCard'])->name('warehouse.stock-card');
    });

    // Courier Module
    Route::middleware(['role:admin,kurir'])->group(function () {
        Route::get('/courier/tasks', [CourierController::class, 'index'])->name('courier.index');
        Route::post('/courier/update-location', [CourierController::class, 'updateLocation'])->name('courier.update-location');
        Route::post('/courier/add-checkpoint', [CourierController::class, 'addCheckpoint'])->name('courier.add-checkpoint');
        Route::post('/courier/orders/{transaction}/complete', [CourierController::class, 'completeDelivery'])->name('courier.complete');
    });
});
