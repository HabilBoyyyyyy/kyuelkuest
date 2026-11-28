<?php

use App\Http\Controllers\LocaleSwitchController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::post('/locale/{locale}', LocaleSwitchController::class)
    ->middleware('throttle:30,1')
    ->name('locale.switch');

Route::view('/ui-check', 'ui-check')->name('ui-check');

require __DIR__.'/settings.php';
