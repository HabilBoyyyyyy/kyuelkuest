<?php

declare(strict_types=1);

namespace App\Livewire\Games;

use App\Models\GameCase;
use App\Models\UserGameProgress;
use App\Services\GamificationService;
use App\Services\LocalizationService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.kyuelkuest')]
class DetectiveGamePlayer extends Component
{
    #[Locked]
    public int $gameCaseId;

    public int $currentStepOrder = 1;

    public bool $isCompleted = false;

    public bool $finalStepQueryVerified = false;

    public string $verdictInput = '';

    public ?string $verdictError = null;

    public int $xpAwarded = 0;

    /** @var array<int, string> */
    public array $newBadges = [];

    public function mount(string $slug): void
    {
        $case = GameCase::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $this->gameCaseId = $case->id;

        $progress = UserGameProgress::query()->firstOrCreate(
            ['user_id' => auth()->id(), 'game_case_id' => $case->id],
            ['current_step_order' => 1, 'status' => 'in_progress']
        );

        $this->currentStepOrder = (int) $progress->current_step_order;
        $this->isCompleted = $progress->status === 'completed';
    }

    public function completeCurrentStep(): void
    {
        $case = GameCase::query()->with('steps')->findOrFail($this->gameCaseId);
        $maxStep = (int) $case->steps->max('step_order');
        $activeStep = $case->steps->firstWhere('step_order', $this->currentStepOrder);

        if (! $activeStep) {
            return;
        }

        // If this step requires a final culprit verdict text, unlock the verdict box
        if ($activeStep->expected_answer_text !== null) {
            $this->finalStepQueryVerified = true;

            return;
        }

        if ($this->currentStepOrder < $maxStep) {
            $this->currentStepOrder++;

            UserGameProgress::query()
                ->where('user_id', auth()->id())
                ->where('game_case_id', $this->gameCaseId)
                ->update([
                    'current_step_order' => $this->currentStepOrder,
                ]);
        }
    }

    public function submitFinalVerdict(GamificationService $gamification): void
    {
        $this->verdictError = null;

        $case = GameCase::query()->with('steps')->findOrFail($this->gameCaseId);
        $finalStep = $case->steps->firstWhere('step_order', $this->currentStepOrder);

        if (! $finalStep || ! $finalStep->expected_answer_text) {
            return;
        }

        $expected = mb_strtolower(trim($finalStep->expected_answer_text));
        $submitted = mb_strtolower(trim($this->verdictInput));

        if ($submitted !== $expected) {
            $this->verdictError = __('games.wrong_verdict');

            return;
        }

        $result = $gamification->recordGameCompletion(auth()->user(), $case);
        $this->isCompleted = true;
        $this->xpAwarded = $result['xp_awarded'];
        $this->newBadges = $result['new_badges'];
    }

    public function render(LocalizationService $loc): View
    {
        $case = GameCase::query()->with(['dataset', 'steps'])->findOrFail($this->gameCaseId);
        $locale = app()->getLocale();
        $steps = $case->steps;
        $activeStep = $steps->firstWhere('step_order', $this->currentStepOrder) ?? $steps->last();

        $unlockedClues = $steps
            ->filter(fn ($s): bool => $this->isCompleted || $s->step_order < $this->currentStepOrder)
            ->map(fn ($s): array => [
                'order' => $s->step_order,
                'narrative' => $loc->pick($s->narrative, $locale),
            ])
            ->values()
            ->all();

        return view('livewire.games.detective-game-player', [
            'case' => $case,
            'caseTitle' => $loc->pick($case->title, $locale),
            'storyIntro' => $loc->pick($case->story_intro, $locale),
            'totalSteps' => $steps->count(),
            'activeStep' => $activeStep,
            'activeNarrative' => $activeStep ? $loc->pick($activeStep->narrative, $locale) : '',
            'activePrompt' => $activeStep ? $loc->pick($activeStep->prompt, $locale) : '',
            'activeHints' => $activeStep ? ($activeStep->hints_json[$locale] ?? $activeStep->hints_json['en'] ?? []) : [],
            'unlockedClues' => $unlockedClues,
            'schemaTables' => $case->dataset->schema_preview_json ?? [],
        ])->title($loc->pick($case->title, $locale));
    }
}
