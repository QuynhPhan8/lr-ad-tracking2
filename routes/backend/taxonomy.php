<?php

use App\Modules\Cms\Controllers\Backend\CategoryController;
use App\Modules\Cms\Controllers\Backend\PostController;
use App\Modules\Cms\Controllers\Backend\TagController;
use App\Modules\Taxonomy\Controllers\Backend\TermController;
use Illuminate\Support\Facades\Route;

Route::prefix('term')
    ->name('term.')
    ->controller(TermController::class)
    ->group(function () {
        Route::get('/{type}', 'index')->name('index');
        Route::get('/find/{id}', 'find')->name('find');
        Route::get('/autocomplete/{type}', 'autocomplete')->name('autocomplete');
        Route::post('/store', 'store')->name('store');
        Route::put('/{item}', 'update')->name('update');
        Route::delete('/{item}', 'destroy')->name('destroy');
});