<?php

use App\Modules\Cms\Controllers\Backend\CategoryController;
use App\Modules\Cms\Controllers\Backend\PostController;
use App\Modules\Cms\Controllers\Backend\TagController;
use Illuminate\Support\Facades\Route;

Route::prefix('post')
    ->name('post.')
    ->controller(PostController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/view/{name?}', 'index')->name('view');
        Route::get('/my-posts', 'myPosts')->name('my-posts');
        Route::get('/my-posts/view/{name?}', 'myPosts')->name('my-posts.view');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{item}', 'edit')->withTrashed()->name('edit');
        Route::put('/{item}', 'update')->withTrashed()->name('update');
        Route::put('/{item}/restore', 'restore')->withTrashed()->name('restore');
        Route::delete('/{item}', 'destroy')->withTrashed()->name('destroy');

        Route::post('/bulk-delete', 'bulk_delete')->withTrashed()->name('bulk_delete');
        Route::post('/bulk-restore', 'bulk_restore')->withTrashed()->name('bulk_restore');
        Route::post('/bulk-force-delete', 'bulk_force_delete')->withTrashed()->name('bulk_force_delete');
});