<?php

use App\Http\Controllers\DashboardController;
use App\Http\Middleware\HandleInertiaRequests;
use App\Modules\Dashboard\Controllers\BackendDashboard;
use App\Modules\OrderTracking\Controllers\DonHang\ShowDonHangController;
use Illuminate\Support\Facades\Route;

Route::middleware([
    'web',
    'can_access_backend',
    'verified',
    HandleInertiaRequests::class,
])->prefix('cms')->name('backend.')->group(function () {

    Route::get('/', [ShowDonHangController::class, 'index'])->name('index');
    Route::post('/store', [DashboardController::class, 'store'])->name('store');

    require __DIR__. '/taxonomy.php';
    require __DIR__. '/cms.php';
    require __DIR__. '/user-view.php';
    require __DIR__. '/order.php';
});
