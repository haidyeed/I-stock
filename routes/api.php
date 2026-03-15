<?php

use App\Http\Controllers\Dashboard\{InventoryItemController,WarehouseController, StockController, StockTransferController};
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;


Route::post("register",[UserController::class,'register']);

Route::post('login', [UserController::class,'login'])->name('login');

Route::group(['middleware' => 'auth:api'], function(){

    //User routes
    Route::post('/logout', [UserController::class, 'logout'])->name('user.logout');

    //Inventory Item routes
    Route::apiResource('inventoryItems', InventoryItemController::class);
    Route::get('/inventoryItems', [InventoryItemController::class, 'show'])->name('list.inventory.items'); //to override index method by show method
    Route::get('/inventoryItem/search', [InventoryItemController::class, 'search'])->name('search.inventory.items');

    //Warehouse routes
    Route::apiResource('warehouses', WarehouseController::class);
    Route::get('/warehouses', [WarehouseController::class, 'show'])->name('list.warehouses'); //to override index method by show method

    //Stock routes
    Route::apiResource('stocks', StockController::class);
    Route::get('/stocks', [StockController::class, 'show'])->name('list.stocks'); //to override index method by show method

    //Sock Transfer routes
    Route::get('/stock-transfers', [StockTransferController::class, 'show'])->name('list.stock.transfers'); //to override index method by show method
    Route::get('/stock-transfers/{id}', [StockTransferController::class, 'show'])->name('view.stock.transfers');
    Route::post('/stock-transfers', [StockTransferController::class, 'store'])->name('store.stock.transfers'); 


});