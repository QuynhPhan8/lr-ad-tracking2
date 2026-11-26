<?php

use App\Modules\Auth\Controllers\AdminActiveUserController;
use App\Modules\Auth\Controllers\AdminUserController;
use App\Modules\Auth\Controllers\AdminUserPasswordController;
use App\Modules\Auth\Controllers\AdminVerifyEmailController;
use App\Modules\Auth\Controllers\PermissionController;
use App\Modules\Auth\Controllers\RoleController;
use Illuminate\Support\Facades\Route;

Route::prefix('users')
    ->name('users.')
    ->controller(AdminUserController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/view/{name?}', 'index')->name('view');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/{user}/edit', 'edit')->withTrashed()->name('edit');
        Route::put('/{user}', 'update')->name('update');
        Route::put('/{user}/restore', 'restoreUser')->withTrashed()->name('restore');
        Route::delete('/{user}', 'destroy')->withTrashed()->name('destroy');
});

Route::prefix('active-user')
    ->name('active-user.')
    ->controller(AdminActiveUserController::class)
    ->group(function () {
        Route::post('/store', 'store')->name('store');
        Route::delete('/{id}', 'destroy')->name('destroy');
});

Route::put('/user-password/{user}', [AdminUserPasswordController::class, 'update'])
    ->name('user-password.update');

Route::get('/roles', [RoleController::class, 'index']);
Route::get('/permissions', [PermissionController::class, 'index']);

Route::post('/verify-email/{user}', AdminVerifyEmailController::class)->name('users.verify-email');