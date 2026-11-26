<?php

use App\Modules\ActionLog\Controllers\ActionLogController;
use App\Modules\System\Controllers\ActivityLogController;
use Illuminate\Support\Facades\Route;

Route::prefix('activity-log')->name('activity-log.')->group(function () {
    Route::get('/{type?}', [ActionLogController::class, 'index'])->name('index');
    Route::get('/history/{type}/{id}', [ActionLogController::class, 'history'])->name('history');
});
