<?php

use App\Modules\TableView\Controllers\UpdateUserView;
use Illuminate\Support\Facades\Route;

Route::prefix('user-view')
    ->name('user-view.')
    ->group(function () {
        Route::post('/', UpdateUserView::class)->name('save');
});