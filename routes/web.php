<?php

use App\Http\Controllers\LocaleSwitchController;
use App\Livewire\Curriculum\LessonViewer;
use App\Livewire\Curriculum\RoadmapPage;
use App\Livewire\Dashboard\LearnerDashboard;
use App\Livewire\Games\DetectiveGamePlayer;
use App\Livewire\Games\GamesIndex;
use App\Livewire\Playground\StandalonePlayground;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', LearnerDashboard::class)->name('dashboard');

    // Temporary placeholders wired up in Phases 5, 6, and 8
    Route::get('/roadmap', RoadmapPage::class)->name('roadmap');
    Route::get('/playground', StandalonePlayground::class)->name('playground');
    Route::get('/games', GamesIndex::class)->name('games.index');
    Route::get('/games/detective/{slug}', DetectiveGamePlayer::class)->name('games.detective');
});

Route::get('/lessons/{slug}', LessonViewer::class)->name('lessons.show');

Route::post('/locale/{locale}', LocaleSwitchController::class)
    ->middleware('throttle:30,1')
    ->name('locale.switch');

Route::view('/ui-check', 'ui-check')->name('ui-check');

require __DIR__.'/settings.php';
