<?php

declare(strict_types=1);

namespace App\Livewire\Playground;

use App\Enums\ContentStatus;
use App\Models\Dataset;
use App\Models\Exercise;
use App\Models\Lesson;
use App\Services\GamificationService;
use App\Services\SqlSchemaIntrospector;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Locked;
use Livewire\Component;

class SqlPlayground extends Component
{
    #[Locked]
    public ?int $exerciseId = null;

    #[Locked]
    public ?int $datasetId = null;

    #[Locked]
    public ?int $nextExerciseOrder = null;

    public string $starterSql = '';

    public function mount(?int $exerciseId = null, ?int $datasetId = null, string $starterSql = '', ?int $nextExerciseOrder = null): void
    {
        $this->exerciseId = $exerciseId;
        $this->datasetId = $datasetId;
        $this->starterSql = $starterSql;
        $this->nextExerciseOrder = $nextExerciseOrder;
    }

    /**
     * @return array<string, mixed>
     */
    public function recordExercisePass(
        string $submittedSql,
        int $attemptsCount,
        int $hintsUsed,
        GamificationService $gamification
    ): array {
        if (! $this->exerciseId) {
            return ['ok' => false];
        }

        if (! auth()->check()) {
            return ['ok' => true, 'guest' => true];
        }

        $rateKey = 'exercise-pass:'.auth()->id();
        if (RateLimiter::tooManyAttempts($rateKey, 30)) {
            return ['ok' => false, 'rate_limited' => true];
        }
        RateLimiter::hit($rateKey, 60);

        $exercise = Exercise::query()->findOrFail($this->exerciseId);
        $result = $gamification->recordExerciseCompletion(
            auth()->user(),
            $exercise,
            mb_substr($submittedSql, 0, 5000),
            max(1, $attemptsCount),
            max(0, $hintsUsed)
        );

        return array_merge(['ok' => true, 'guest' => false], $result);
    }

    public function render(SqlSchemaIntrospector $introspector): View
    {
        $exercise = $this->exerciseId
            ? Exercise::query()->with('dataset')->find($this->exerciseId)
            : null;

        $dataset = $exercise?->dataset
            ?? ($this->datasetId ? Dataset::query()->find($this->datasetId) : Dataset::query()->first());

        $parsedSchema = $dataset
            ? $introspector->parseSchema($dataset->setup_sql, $dataset->schema_preview_json)
            : ['tables' => [], 'relationships' => []];
        $schemaTables = $parsedSchema['tables'];
        $firstTable = $schemaTables[0]['table'] ?? 'students';

        $initialSql = $this->starterSql !== ''
            ? $this->starterSql
            : ($exercise?->starter_sql ?? "SELECT * FROM {$firstTable} LIMIT 10;\n");

        $locale = app()->getLocale();
        $hints = $exercise ? ($exercise->hints_json[$locale] ?? $exercise->hints_json['en'] ?? []) : [];

        $nextLessonSlug = null;
        if ($exercise) {
            $orderedSlugs = Lesson::query()
                ->where('status', ContentStatus::Published)
                ->join('modules', 'lessons.module_id', '=', 'modules.id')
                ->join('levels', 'modules.level_id', '=', 'levels.id')
                ->orderBy('levels.order_index')
                ->orderBy('modules.order_index')
                ->orderBy('lessons.order_index')
                ->pluck('lessons.slug')
                ->all();

            $currentLesson = Lesson::query()->find($exercise->lesson_id);
            $idx = $currentLesson ? array_search($currentLesson->slug, $orderedSlugs, true) : false;
            if ($idx !== false && isset($orderedSlugs[$idx + 1])) {
                $nextLessonSlug = $orderedSlugs[$idx + 1];
            }
        }

        return view('livewire.playground.sql-playground', [
            'dataset' => $dataset,
            'exercise' => $exercise,
            'hints' => $hints,
            'nextLessonSlug' => $nextLessonSlug,
            'initialSql' => $initialSql,
            'schemaTables' => $schemaTables,
        ]);
    }
}
