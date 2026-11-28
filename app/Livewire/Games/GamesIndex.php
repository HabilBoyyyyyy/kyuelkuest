<?php

declare(strict_types=1);

namespace App\Livewire\Games;

use App\Enums\GameType;
use App\Models\GameCase;
use App\Services\LocalizationService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.kyuelkuest')]
class GamesIndex extends Component
{
    public function render(LocalizationService $loc): View
    {
        $user = auth()->user();
        $locale = app()->getLocale();

        $cases = GameCase::query()
            ->withCount('steps')
            ->where('is_published', true)
            ->where('game_type', GameType::Detective)
            ->orderBy('id')
            ->get();

        $progressByCase = $user->gameProgress()
            ->get()
            ->keyBy('game_case_id');

        $detectiveCards = $cases->map(function (GameCase $case) use ($progressByCase, $loc, $locale): array {
            $progress = $progressByCase->get($case->id);

            return [
                'slug' => $case->slug,
                'title' => $loc->pick($case->title, $locale),
                'story_intro' => $loc->pick($case->story_intro, $locale),
                'xp_reward' => (int) $case->xp_reward,
                'total_steps' => (int) $case->steps_count,
                'current_step' => (int) ($progress?->current_step_order ?? 1),
                'status' => $progress?->status ?? 'not_started',
            ];
        })->all();

        return view('livewire.games.games-index', [
            'detectiveCards' => $detectiveCards,
        ])->title(__('games.hub_title'));
    }
}
