<?php

use App\Http\Controllers\LocaleSwitchController;
use App\Livewire\Dashboard\LearnerDashboard;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', LearnerDashboard::class)->name('dashboard');

    // Temporary placeholders wired up in Phases 5, 6, and 8
    Route::redirect('/roadmap', '/dashboard')->name('roadmap');
    Route::redirect('/playground', '/dashboard')->name('playground');
    Route::redirect('/games', '/dashboard')->name('games.index');
});

Route::post('/locale/{locale}', LocaleSwitchController::class)
    ->middleware('throttle:30,1')
    ->name('locale.switch');

Route::view('/ui-check', 'ui-check')->name('ui-check');

require __DIR__.'/settings.php';
