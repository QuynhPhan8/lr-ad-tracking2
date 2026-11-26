<?php

use App\Modules\Playground\Controllers\FormController;
use App\Modules\Playground\Controllers\UIController;

Route::get('/ui-components', [UIController::class, 'index'])->name('ui-components');
Route::get('/form', [FormController::class, 'index'])->name('form');
Route::get('/form/autocomplete', [FormController::class, 'autocomplete'])->name('form.autocomplete');