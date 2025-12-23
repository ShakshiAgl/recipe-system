<?php

use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\WorkOrderController;
use Illuminate\Support\Facades\Route;

// Main page at root URL (uses layouts.app with a dashboard-style frontend)
Route::get('/', function () {
    return view('home');
});

// Materials (raw items) CRUD
Route::resource('materials', MaterialController::class)
    ->only(['index', 'create', 'store', 'edit', 'update']);

// Inventory management (set stock for materials)
Route::prefix('inventory')->name('inventory.')->group(function () {
    Route::get('/', [InventoryController::class, 'index'])->name('index');
    Route::get('/{material}/edit', [InventoryController::class, 'edit'])->name('edit');
    Route::put('/{material}', [InventoryController::class, 'update'])->name('update');
});

// BOM / Work Orders module
Route::prefix('work-orders')->name('work-orders.')->group(function () {
    Route::get('/', [WorkOrderController::class, 'index'])->name('index');
    Route::get('/create', [WorkOrderController::class, 'create'])->name('create');
    Route::post('/', [WorkOrderController::class, 'store'])->name('store');
    Route::post('/{workOrder}/start', [WorkOrderController::class, 'start'])->name('start');

    // Optional real-time material availability check
    Route::post('/check-materials', [WorkOrderController::class, 'checkMaterials'])
        ->name('check-materials');

    // Auto-fill recipe (BOM) for a product and quantity
    Route::post('/product-recipe', [WorkOrderController::class, 'recipeForProduct'])
        ->name('product-recipe');
});
