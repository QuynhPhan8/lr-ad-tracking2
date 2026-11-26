<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('language/{language}', function ($language) {
    Session()->put('locale', $language);

    return redirect()->back();
})->name('language');

require __DIR__.'/auth.php';

require __DIR__.'/frontend/frontend.php';
require __DIR__.'/backend/backend.php';
require __DIR__.'/admin/admin.php';
