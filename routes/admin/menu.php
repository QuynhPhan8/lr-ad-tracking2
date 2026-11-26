<?php

use App\Modules\Menu\Controllers\AdminMenuController;
use App\Modules\Menu\Controllers\AdminMenuItemController;
use Illuminate\Support\Facades\Route;

Route::prefix('menu')->name('menu.')->group(function () {
    Route::get('/', [AdminMenuController::class, 'index'])->name('index');
    Route::get('/create', [AdminMenuController::class, 'create'])->name('create');
    Route::post('/store', [AdminMenuController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [AdminMenuController::class, 'edit'])->name('edit');
    Route::put('/{item}', [AdminMenuController::class, 'update'])->name('update');
    Route::delete('/{item}', [AdminMenuController::class, 'destroy'])->name('destroy');

    Route::post('/search-item', [AdminMenuController::class, 'searchItem'])->name('search-item');

    Route::get('/{menu}/items', [AdminMenuItemController::class, 'index'])->name('items');
    Route::post('/{menu}/items/store', [AdminMenuItemController::class,'store'])->name('items.store');
});
