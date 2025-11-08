<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;


Route::get('/', function () {
    return view('welcome');
});


Route::middleware(['auth'])->group(function () {
    
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    
    Route::resource('orders', OrderController::class);
    Route::resource('products', ProductController::class);
    Route::resource('reservations', ReservationController::class);
    
    
    Route::post('products/{product}/toggle-availability', [ProductController::class, 'toggleAvailability'])->name('products.toggle-availability');
    
    
    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::get('/', [InventoryController::class, 'index'])->name('index');
        Route::get('/movements/create', [InventoryController::class, 'createMovement'])->name('movements.create');
        Route::post('/movements', [InventoryController::class, 'storeMovement'])->name('movements.store');
        Route::get('/movements/history', [InventoryController::class, 'movementsHistory'])->name('movements.history');
        Route::get('/reports/low-stock', [InventoryController::class, 'lowStockReport'])->name('reports.low-stock');
        Route::get('/reports/valuation', [InventoryController::class, 'inventoryValuation'])->name('reports.valuation');
    });

    
    Route::post('/reservations/{reservation}/status', [ReservationController::class, 'updateStatus'])->name('reservations.update-status');
    Route::get('/reservations-calendar', [ReservationController::class, 'calendar'])->name('reservations.calendar');
    Route::post('/reservations/check-availability', [ReservationController::class, 'checkAvailability'])->name('reservations.check-availability');

    
    Route::middleware(['admin'])->group(function () {
        Route::get('/admin', function () {
            if (Auth::check() && Auth::user()->role === 'admin') {
                $users = \App\Models\User::all();
                return view('admin.dashboard', compact('users'));
            }
            return redirect('/dashboard')->with('error', 'Acceso denegado.');
        })->name('admin.dashboard');
    });

    
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/sales', [ReportController::class, 'sales'])->name('sales');
        Route::get('/financial', [ReportController::class, 'financial'])->name('financial');
        Route::get('/inventory', [ReportController::class, 'inventory'])->name('inventory');
        Route::get('/reservations', [ReportController::class, 'reservations'])->name('reservations');
        Route::get('/custom', [ReportController::class, 'custom'])->name('custom');
        Route::post('/custom/generate', [ReportController::class, 'generateCustomReport'])->name('custom.generate');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});