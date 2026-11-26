<?php

use App\Modules\BaiHoc\Controllers\BaiHocController;
use App\Modules\Frontend\Controllers\AboutController;
use App\Modules\Frontend\Controllers\HomeController;
use App\Modules\Frontend\Controllers\LoginController;
use App\Modules\Frontend\Controllers\TrackingController;
use App\Modules\OrderTracking\Controllers\DonHang\SearchDonHangController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware([
    'web',
])->name('frontend.')->group(function () {

    Route::get('/', function () {
        return view('welcome2');
    })->name('index');

    Route::get('/about', function() {
        return view('about');
    })->name('about');

    Route::get('/wel', function() {
        return view('welcome2');
    });

    Route::get('/qr-don-hang/{id}', [SearchDonHangController::class, 'qrIndex'])->name('qr-don-hang');

    Route::get('/search-don-hang', [SearchDonHangController::class, 'index'])->name('search-don-hang');
});
