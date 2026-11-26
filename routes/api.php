<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{CategoryController, ProductController, StockController, InventoryController, MovementController};
Route::get('/categories/tree', [CategoryController::class, 'tree']);
Route::get('/products', [ProductController::class, 'index']);
Route::post('/stock/adjust', [StockController::class, 'adjust']);
Route::get('/inventory/summary', [InventoryController::class, 'summary']);
Route::get('/inventory/low-stock', [InventoryController::class, 'lowStock']);
Route::get('/products/{product}/movements', [MovementController::class, 'index']);
