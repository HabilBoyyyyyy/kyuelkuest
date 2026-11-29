<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Level;
use App\Services\LocalizationService;
use Illuminate\Contracts\View\View;

class LandingController extends Controller
{
    public function __invoke(LocalizationService $loc): View
    {
        $locale = app()->getLocale();

        $levels = Level::query()
            ->orderBy('order_index')
            ->get()
            ->map(fn (Level $level): array => [
                'order' => str_pad((string) $level->order_index, 2, '0', STR_PAD_LEFT),
                'title' => $loc->pick($level->title, $locale),
                'description' => $loc->pick($level->description, $locale),
                'is_published' => (bool) $level->is_published,
            ])
            ->all();

        return view('landing', [
            'levels' => $levels,
        ]);
    }
}
