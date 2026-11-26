<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\System\FormController;
use App\Http\Middleware\HandleInertiaRequests;
use App\Modules\Dashboard\Controllers\AdminDashboard;
use App\Modules\Settings\Controllers\SettingController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware([
    'admin',
    'verified',
    HandleInertiaRequests::class,
])->prefix('admin')->name('admin.')->group(function () {

    //Route::get('/', [AdminDashboard::class, 'index'])->name('index');
    Route::get('/', [SettingController::class, 'index'])->name('index');

    require __DIR__.'/menu.php';

    require __DIR__.'/auth.php';
    require __DIR__.'/activity-log.php';
    require __DIR__.'/settings.php';

    require __DIR__.'/playground.php';

});
