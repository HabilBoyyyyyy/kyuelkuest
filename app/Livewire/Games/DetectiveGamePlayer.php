<?php

declare(strict_types=1);

namespace App\Livewire\Games;

use App\Models\GameCase;
use App\Models\GameStep;
use App\Models\UserGameProgress;
use App\Services\GamificationService;
use App\Services\LocalizationService;
use App\Services\SqlSchemaIntrospector;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.kyuelkuest')]
class DetectiveGamePlayer extends Component
{
    #[Locked]
    public int $gameCaseId;

    public int $currentStepOrder = 1;

    public int $highestUnlockedStep = 1;

    public bool $isCompleted = false;

    public bool $isReplaying = false;

    public bool $finalStepQueryVerified = false;

    public string $verdictInput = '';

    public ?string $verdictError = null;

    public int $xpAwarded = 0;

    /** @var array<int, string> */
    public array $newBadges = [];

    public function mount(string $slug): void
    {
        $case = GameCase::query()
            ->with('steps')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $this->gameCaseId = $case->id;

        $progress = UserGameProgress::query()->firstOrCreate(
            ['user_id' => auth()->id(), 'game_case_id' => $case->id],
            ['current_step_order' => 1, 'status' => 'in_progress']
        );

        $maxStep = max(1, (int) $case->steps->max('step_order'));
        $this->isCompleted = $progress->status === 'completed';
        $this->currentStepOrder = min((int) $progress->current_step_order, $maxStep);
        $this->highestUnlockedStep = $this->isCompleted ? $maxStep : $this->currentStepOrder;
    }

    public function jumpToStep(int $stepOrder): void
    {
        $case = GameCase::query()->with('steps')->findOrFail($this->gameCaseId);
        $maxStep = max(1, (int) $case->steps->max('step_order'));
        $allowedMax = ($this->isCompleted && ! $this->isReplaying) ? $maxStep : $this->highestUnlockedStep;

        if ($stepOrder < 1 || $stepOrder > $allowedMax) {
            return;
        }

        $targetStep = $case->steps->firstWhere('step_order', $stepOrder);
        if (! $targetStep) {
            return;
        }

        $this->currentStepOrder = $stepOrder;
        $this->verdictError = null;
        $this->dispatchStepChanged($targetStep, app(LocalizationService::class), app()->getLocale());
    }

    public function replayCase(): void
    {
        $case = GameCase::query()->with('steps')->findOrFail($this->gameCaseId);
        $firstStep = $case->steps->firstWhere('step_order', 1) ?? $case->steps->first();

        $this->isReplaying = true;
        $this->currentStepOrder = 1;
        $this->highestUnlockedStep = 1;
        $this->finalStepQueryVerified = false;
        $this->verdictInput = '';
        $this->verdictError = null;
        $this->xpAwarded = 0;
        $this->newBadges = [];

        if ($firstStep) {
            $this->dispatchStepChanged($firstStep, app(LocalizationService::class), app()->getLocale());
        }
    }

    public function completeCurrentStep(): void
    {
        $case = GameCase::query()->with('steps')->findOrFail($this->gameCaseId);
        $maxStep = (int) $case->steps->max('step_order');
        $activeStep = $case->steps->firstWhere('step_order', $this->currentStepOrder);

        if (! $activeStep) {
            return;
        }

        if ($activeStep->expected_answer_text !== null) {
            $this->finalStepQueryVerified = true;

            return;
        }

        if ($this->currentStepOrder < $maxStep) {
            $this->currentStepOrder++;
            $this->highestUnlockedStep = max($this->highestUnlockedStep, $this->currentStepOrder);

            if (! $this->isReplaying && ! $this->isCompleted) {
                UserGameProgress::query()
                    ->where('user_id', auth()->id())
                    ->where('game_case_id', $this->gameCaseId)
                    ->update([
                        'current_step_order' => $this->highestUnlockedStep,
                    ]);
            }

            $nextStep = $case->steps->firstWhere('step_order', $this->currentStepOrder);
            if ($nextStep) {
                $this->dispatchStepChanged($nextStep, app(LocalizationService::class), app()->getLocale());
            }
        }
    }

    public function submitFinalVerdict(GamificationService $gamification, int $elapsedSeconds = 0): void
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
            $this->verdictError = __('games.wrong_verdict', ['step' => $this->currentStepOrder]);

            return;
        }

        $result = $gamification->recordGameCompletion(
            auth()->user(),
            $case,
            $elapsedSeconds > 0 ? $elapsedSeconds : null
        );
        $this->isCompleted = true;
        $this->isReplaying = false;
        $this->finalStepQueryVerified = true;
        $this->xpAwarded = $result['xp_awarded'];
        $this->newBadges = $result['new_badges'];
    }

    public function render(LocalizationService $loc, SqlSchemaIntrospector $introspector): View
    {
        $case = GameCase::query()->with(['dataset', 'steps'])->findOrFail($this->gameCaseId);
        $locale = app()->getLocale();
        $steps = $case->steps;
        $activeStep = $steps->firstWhere('step_order', $this->currentStepOrder) ?? $steps->last();

        $parsedSchema = $introspector->parseSchema($case->dataset->setup_sql, $case->dataset->schema_preview_json);
        $schemaTables = $parsedSchema['tables'];
        $erd = $introspector->buildErdLayout($schemaTables, $parsedSchema['relationships']);
        $firstTable = $schemaTables[0]['table'] ?? 'students';

        $caseClosed = $this->isCompleted && ! $this->isReplaying;

        $unlockedClues = $steps
            ->filter(fn (GameStep $s): bool => $caseClosed || $s->step_order < $this->highestUnlockedStep)
            ->map(fn (GameStep $s): array => [
                'order' => $s->step_order,
                'narrativeHtml' => $this->formatInlineCode($loc->pick($s->narrative, $locale), false),
            ])
            ->values()
            ->all();

        $totalSteps = max(1, $steps->count());
        $stepsSummary = $steps->values()->map(function (GameStep $step, int $idx) use ($totalSteps, $caseClosed): array {
            $order = (int) $step->step_order;
            $unlocked = $caseClosed || $order <= $this->highestUnlockedStep;
            $solved = $caseClosed || $order < $this->highestUnlockedStep;
            $current = ! $caseClosed && $order === $this->currentStepOrder;

            $x = $totalSteps > 1
                ? (int) round(54 + ($idx * (412 / ($totalSteps - 1))))
                : 260;

            return [
                'order' => $order,
                'x' => $x,
                'y' => ($idx % 2 === 0) ? 46 : 62,
                'unlocked' => $unlocked,
                'solved' => $solved,
                'current' => $current,
            ];
        })->all();

        $rawHints = $activeStep ? ($activeStep->hints_json[$locale] ?? $activeStep->hints_json['en'] ?? []) : [];
        $caseTitle = $loc->pick($case->title, $locale);

        return view('livewire.games.detective-game-player', [
            'case' => $case,
            'caseTitle' => $caseTitle,
            'storyIntroHtml' => $this->formatInlineCode($loc->pick($case->story_intro, $locale), false),
            'totalSteps' => $steps->count(),
            'caseClosed' => $caseClosed,
            'activeStep' => $activeStep,
            'activeNarrativeHtml' => $activeStep ? $this->formatInlineCode($loc->pick($activeStep->narrative, $locale), true) : '',
            'activePromptHtml' => $activeStep ? $this->formatInlineCode($loc->pick($activeStep->prompt, $locale), true) : '',
            'activeHints' => array_map(fn (string $h): string => str_replace('`', '', $h), $rawHints),
            'unlockedClues' => $unlockedClues,
            'stepsSummary' => $stepsSummary,
            'schemaTables' => $schemaTables,
            'erdNodes' => $erd['nodes'],
            'erdEdges' => $erd['edges'],
            'erdHeight' => $erd['height'],
            'suspects' => $this->extractSuspects($case->dataset->setup_sql, $schemaTables),
            'starterSql' => "-- Chapter {$this->currentStepOrder} query\nSELECT * FROM {$firstTable} LIMIT 10;\n",
        ])->title($caseTitle)->layoutData([
            'focusMode' => true,
            'focusBackUrl' => route('games.index'),
            'focusBackLabel' => __('games.back_to_games'),
            'focusContext' => $caseTitle,
        ]);
    }

    private function dispatchStepChanged(GameStep $step, LocalizationService $loc, string $locale): void
    {
        $hints = $step->hints_json[$locale] ?? $step->hints_json['en'] ?? [];
        $cleanHints = array_map(static fn (string $h): string => str_replace('`', '', $h), $hints);

        $this->dispatch(
            'detective-step-changed',
            exercise: $step->reference_solution_sql ? [
                'referenceSql' => $step->reference_solution_sql,
                'checkType' => 'select_result',
                'verifyQuerySql' => $step->verify_query_sql,
                'orderSensitive' => (bool) $step->order_sensitive,
                'strictColumnNames' => false,
            ] : null,
            hints: $cleanHints,
            stepOrder: (int) $step->step_order,
            starterSql: "-- Chapter {$step->step_order} query\nSELECT ",
        );
    }

    private function formatInlineCode(string $text, bool $clickable = false): string
    {
        $escaped = e($text);

        if ($clickable) {
            return preg_replace_callback(
                '/`([^`]+)`/',
                static function (array $match): string {
                    $token = html_entity_decode($match[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $safeAttr = htmlspecialchars($token, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $display = e(Str::limit($token, 44));

                    return '<button type="button" data-insert-token="'.$safeAttr.'" x-on:click="$dispatch(\'insert-sql-token\', { token: $el.dataset.insertToken })" class="inline-flex items-center rounded border border-game/35 bg-game/10 px-1.5 py-0.5 font-mono text-xs font-semibold text-game hover:bg-game hover:text-on-primary transition-colors cursor-pointer" translate="no">'.$display.'</button>';
                },
                $escaped
            ) ?? $escaped;
        }

        return preg_replace(
            '/`([^`]+)`/',
            '<code class="rounded border border-border bg-bg px-1.5 py-0.5 font-mono text-xs font-semibold text-game" translate="no">$1</code>',
            $escaped
        ) ?? $escaped;
    }

    /**
     * Extract candidate people from dataset INSERT rows so learners get an interactive Suspect Pinboard.
     *
     * @param  array<int, array<string, mixed>>  $tables
     * @return array<int, array{name: string, meta: string}>
     */
    private function extractSuspects(string $setupSql, array $tables): array
    {
        $targetTable = null;
        foreach ($tables as $tbl) {
            $name = (string) ($tbl['table'] ?? '');
            if (preg_match('/^(club_members|employees|students|users|customers)$/i', $name)) {
                $targetTable = $name;
                break;
            }
        }

        if ($targetTable === null) {
            foreach ($tables as $tbl) {
                $cols = is_array($tbl['columns'] ?? null) ? $tbl['columns'] : [];
                $colNames = array_column($cols, 'name');
                if (in_array('name', $colNames, true) || in_array('full_name', $colNames, true)) {
                    $targetTable = (string) $tbl['table'];
                    break;
                }
            }
        }

        if ($targetTable === null) {
            return [];
        }

        $pattern = '/INSERT\s+INTO\s+"?'.preg_quote($targetTable, '/').'"?\s*\(([^)]+)\)\s*VALUES\s*(.+?);/is';
        if (! preg_match($pattern, $setupSql, $m)) {
            return [];
        }

        $cols = array_map(
            static fn (string $c): string => trim($c, " \t\n\r\0\x0B\""),
            explode(',', $m[1])
        );
        $nameIdx = array_search('full_name', $cols, true);
        if ($nameIdx === false) {
            $nameIdx = array_search('name', $cols, true);
        }
        if ($nameIdx === false) {
            return [];
        }

        $metaIdx = false;
        foreach (['role', 'department', 'major', 'segment', 'city'] as $candidateMeta) {
            $idx = array_search($candidateMeta, $cols, true);
            if ($idx !== false) {
                $metaIdx = $idx;
                break;
            }
        }

        $suspects = [];
        preg_match_all('/\(([^()]+)\)/', $m[2], $tupleMatches);
        foreach (array_slice($tupleMatches[1], 0, 12) as $tuple) {
            $values = str_getcsv($tuple, ',', "'", '');
            $name = trim((string) ($values[$nameIdx] ?? ''));
            if ($name === '') {
                continue;
            }
            $meta = $metaIdx !== false ? trim((string) ($values[$metaIdx] ?? '')) : '';
            $suspects[] = [
                'name' => $name,
                'meta' => $meta,
            ];
        }

        return $suspects;
    }
}
