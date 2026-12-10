<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ContentStatus;
use App\Models\Lesson;
use App\Models\LessonTranslation;
use App\Models\Level;
use App\Models\User;
use League\CommonMark\GithubFlavoredMarkdownConverter;

class CurriculumService
{
    public function __construct(
        private readonly LocalizationService $loc
    ) {}

    /**
     * Resolve the active locale translation for a lesson with automatic EN fallback.
     *
     * @return array{translation: LessonTranslation|null, is_fallback: bool}
     */
    public function resolveLessonTranslation(Lesson $lesson, ?string $locale = null): array
    {
        $activeLocale = $locale ?? app()->getLocale();
        $translations = $lesson->translations;

        $exact = $translations->first(
            fn (LessonTranslation $t): bool => $t->locale === $activeLocale && $t->is_complete
        );

        if ($exact) {
            return ['translation' => $exact, 'is_fallback' => false];
        }

        $fallback = $translations->first(
            fn (LessonTranslation $t): bool => $t->locale === 'en'
        ) ?? $translations->first();

        return [
            'translation' => $fallback,
            'is_fallback' => $activeLocale !== 'en' && $fallback !== null,
        ];
    }

    /**
     * Convert lesson Markdown safely (strips raw HTML & blocks unsafe links to prevent XSS).
     */
    public function renderSafeMarkdown(string $markdown): string
    {
        $converter = new GithubFlavoredMarkdownConverter([
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        return (string) $converter->convert($markdown);
    }

    /**
     * Build the full 7-level roadmap tree with user progress states and activity counts.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getRoadmapForUser(?User $user, ?string $locale = null): array
    {
        $activeLocale = $locale ?? app()->getLocale();

        $levels = Level::query()
            ->with([
                'modules' => fn ($q) => $q->orderBy('order_index'),
                'modules.lessons' => fn ($q) => $q
                    ->where('status', ContentStatus::Published)
                    ->orderBy('order_index')
                    ->withCount(['exercises', 'quizQuestions']),
                'modules.lessons.translations',
            ])
            ->orderBy('order_index')
            ->get();

        $progressByLesson = $user
            ? $user->lessonProgress()->get()->keyBy('lesson_id')
            : collect();

        $solvedExercisesByLesson = $user
            ? $user->exerciseCompletions()
                ->join('exercises', 'exercises.id', '=', 'user_exercise_completions.exercise_id')
                ->selectRaw('exercises.lesson_id, COUNT(*) as solved_count')
                ->groupBy('exercises.lesson_id')
                ->pluck('solved_count', 'lesson_id')
                ->all()
            : [];

        $activeAssigned = false;
        $result = [];

        foreach ($levels as $level) {
            $levelOrderInt = (int) $level->order_index;
            $levelOrderStr = str_pad((string) $levelOrderInt, 2, '0', STR_PAD_LEFT);
            $levelTitle = $this->loc->pick($level->title, $activeLocale);
            $levelConcepts = match ($levelOrderInt) {
                1 => ['TABLES', 'DDL', 'KEYS'],
                2 => ['SELECT', 'WHERE', 'ORDER BY'],
                3 => ['COUNT/SUM', 'CASE', 'HAVING'],
                4 => ['JOIN', 'UNION', 'TRANSACTIONS'],
                5 => ['SUBQUERY', 'CTE', 'INDEX'],
                6 => ['OVER', 'RANK', 'LAG/LEAD'],
                7 => ['JSONB', 'FUNNEL', 'COHORT'],
                default => ['SQL'],
            };
            $levelLessonIndex = 0;
            $levelTotal = 0;
            $levelDone = 0;
            $modulesData = [];

            foreach ($level->modules as $module) {
                $moduleTitle = $this->loc->pick($module->title, $activeLocale);
                $lessonsData = [];
                $moduleDone = 0;

                foreach ($module->lessons as $lesson) {
                    $levelLessonIndex++;
                    $levelTotal++;
                    $resolved = $this->resolveLessonTranslation($lesson, $activeLocale);
                    $lessonProgress = $progressByLesson->get($lesson->id);
                    $isCompleted = $lessonProgress?->status === 'completed';

                    if ($isCompleted) {
                        $state = 'completed';
                        $levelDone++;
                        $moduleDone++;
                    } elseif (! $activeAssigned && $level->is_published) {
                        $state = 'active';
                        $activeAssigned = true;
                    } else {
                        $state = 'available';
                    }

                    $exercisesCount = (int) $lesson->exercises_count;
                    $exercisesSolved = min($exercisesCount, (int) ($solvedExercisesByLesson[$lesson->id] ?? 0));
                    $quizCount = (int) $lesson->quiz_questions_count;
                    $quizPassed = $lessonProgress?->quiz_passed_at !== null;
                    $isInProgress = ! $isCompleted && ($exercisesSolved > 0 || $quizPassed || $lessonProgress?->status === 'in_progress');

                    $partsTotal = ($exercisesCount > 0 ? 1 : 0) + ($quizCount > 0 ? 1 : 0);
                    $partsDone = ($exercisesCount > 0 && $exercisesSolved >= $exercisesCount ? 1 : 0) + ($quizPassed ? 1 : 0);
                    $progressPercent = $isCompleted ? 100 : ($partsTotal > 0 ? (int) round(($partsDone / $partsTotal) * 100) : 0);

                    $lessonsData[] = [
                        'id' => $lesson->id,
                        'slug' => $lesson->slug,
                        'step_code' => $level->order_index.'.'.$levelLessonIndex,
                        'title' => $resolved['translation']?->title ?? $lesson->slug,
                        'xp_reward' => (int) $lesson->xp_reward,
                        'state' => $state,
                        'icon_key' => $this->resolveLessonIconKey($lesson->slug),
                        'progress_percent' => $progressPercent,
                        'is_fallback' => $resolved['is_fallback'],
                        'exercises_count' => $exercisesCount,
                        'exercises_solved' => $exercisesSolved,
                        'quiz_count' => $quizCount,
                        'quiz_passed' => $quizPassed,
                        'quiz_score' => $lessonProgress?->quiz_score !== null ? (int) $lessonProgress->quiz_score : null,
                        'is_in_progress' => $isInProgress,
                        'level_order' => $levelOrderStr,
                        'level_title' => $levelTitle,
                        'module_title' => $moduleTitle,
                    ];
                }

                $modulesData[] = [
                    'slug' => $module->slug,
                    'title' => $moduleTitle,
                    'description' => $this->loc->pick($module->description, $activeLocale),
                    'done' => $moduleDone,
                    'total' => count($lessonsData),
                    'lessons' => $lessonsData,
                ];
            }

            $result[] = [
                'order' => $levelOrderStr,
                'slug' => $level->slug,
                'title' => $levelTitle,
                'description' => $this->loc->pick($level->description, $activeLocale),
                'concepts' => $levelConcepts,
                'is_published' => (bool) $level->is_published,
                'done' => $levelDone,
                'total' => $levelTotal,
                'percent' => $levelTotal > 0 ? (int) round(($levelDone / $levelTotal) * 100) : 0,
                'modules' => $modulesData,
            ];
        }

        return $result;
    }

    private function resolveLessonIconKey(string $slug): string
    {
        $s = strtolower($slug);

        return match (true) {
            str_contains($s, 'database') || str_contains($s, 'table') || str_contains($s, 'row') || str_contains($s, 'creating') || str_contains($s, 'view') => 'table',
            str_contains($s, 'key') || str_contains($s, 'relation') || str_contains($s, 'normaliz') || str_contains($s, 'transaction') => 'key',
            str_contains($s, 'where') || str_contains($s, 'filter') || str_contains($s, 'null') || str_contains($s, 'boolean') || str_contains($s, 'range') => 'filter',
            str_contains($s, 'order') || str_contains($s, 'sort') || str_contains($s, 'limit') || str_contains($s, 'case') || str_contains($s, 'dml') || str_contains($s, 'insert') => 'sliders',
            str_contains($s, 'group') || str_contains($s, 'aggregat') || str_contains($s, 'having') || str_contains($s, 'count') || str_contains($s, 'rollup') || str_contains($s, 'pivot') => 'layers',
            str_contains($s, 'join') || str_contains($s, 'union') || str_contains($s, 'set') => 'git-merge',
            str_contains($s, 'subquer') || str_contains($s, 'cte') || str_contains($s, 'with') || str_contains($s, 'jsonb') => 'braces',
            str_contains($s, 'window') || str_contains($s, 'rank') || str_contains($s, 'index') || str_contains($s, 'lag') || str_contains($s, 'running') || str_contains($s, 'sliding') || str_contains($s, 'ntile') => 'activity',
            str_contains($s, 'clean') || str_contains($s, 'dedup') || str_contains($s, 'time-series') || str_contains($s, 'cohort') || str_contains($s, 'funnel') || str_contains($s, 'rfm') || str_contains($s, 'outlier') || str_contains($s, 'analytic') => 'bar-chart',
            default => 'terminal',
        };
    }
}
