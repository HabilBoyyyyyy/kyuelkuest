<?php

declare(strict_types=1);

namespace App\Livewire\Dashboard;

use App\Enums\ContentStatus;
use App\Models\Badge;
use App\Models\GameCase;
use App\Models\Level;
use App\Models\QuizQuestion;
use App\Services\CurriculumService;
use App\Services\GamificationService;
use App\Services\LocalizationService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.kyuelkuest')]
class LearnerDashboard extends Component
{
    private const ALLOWED_DAILY_GOALS = [1, 2, 3, 5];

    private const ALLOWED_LEVEL_FILTERS = ['all', 'in_progress', 'completed'];

    public string $levelFilter = 'all';

    public int $dailyGoal = 2;

    public ?int $warmupQuestionId = null;

    public ?int $warmupSelectedOption = null;

    public bool $warmupChecked = false;

    public function mount(): void
    {
        $savedGoal = (int) session('learner_daily_goal', 2);
        $this->dailyGoal = in_array($savedGoal, self::ALLOWED_DAILY_GOALS, true) ? $savedGoal : 2;

        $this->warmupQuestionId = $this->resolveInitialWarmupQuestionId();
    }

    public function setLevelFilter(string $filter): void
    {
        if (in_array($filter, self::ALLOWED_LEVEL_FILTERS, true)) {
            $this->levelFilter = $filter;
        }
    }

    public function setDailyGoal(int $goal): void
    {
        if (in_array($goal, self::ALLOWED_DAILY_GOALS, true)) {
            $this->dailyGoal = $goal;
            session()->put('learner_daily_goal', $goal);
        }
    }

    public function selectWarmupOption(int $index): void
    {
        if (! $this->warmupChecked && $index >= 0 && $index <= 10) {
            $this->warmupSelectedOption = $index;
        }
    }

    public function checkWarmup(): void
    {
        if ($this->warmupSelectedOption !== null) {
            $this->warmupChecked = true;
        }
    }

    public function nextWarmup(): void
    {
        $questionIds = QuizQuestion::query()
            ->whereHas('lesson', fn ($q) => $q->where('status', ContentStatus::Published))
            ->orderBy('id')
            ->pluck('id')
            ->all();

        if ($questionIds === []) {
            $this->warmupQuestionId = null;
            $this->warmupSelectedOption = null;
            $this->warmupChecked = false;

            return;
        }

        $currentIdx = array_search($this->warmupQuestionId, $questionIds, true);
        $nextIdx = ($currentIdx === false) ? 0 : (($currentIdx + 1) % count($questionIds));

        $this->warmupQuestionId = $questionIds[$nextIdx];
        $this->warmupSelectedOption = null;
        $this->warmupChecked = false;
    }

    public function render(
        GamificationService $gamification,
        LocalizationService $loc,
        CurriculumService $curriculum
    ): View {
        $user = auth()->user();
        $locale = app()->getLocale();

        $levels = Level::query()
            ->with([
                'modules' => fn ($q) => $q->orderBy('order_index'),
                'modules.lessons' => fn ($q) => $q
                    ->where('status', ContentStatus::Published)
                    ->orderBy('order_index')
                    ->withCount('exercises'),
                'modules.lessons.translations',
            ])
            ->orderBy('order_index')
            ->get();

        $completedLessonIds = $user->lessonProgress()
            ->where('status', 'completed')
            ->pluck('lesson_id')
            ->all();
        $completedLookup = array_flip($completedLessonIds);

        $totalPublishedLessons = 0;
        $completedPublishedLessons = 0;
        $nextLesson = null;
        $activeAssigned = false;
        $levelCards = [];
        $completedLevelOrders = [];

        foreach ($levels as $level) {
            $levelTitle = $loc->pick($level->title, $locale);
            $levelLessonsData = [];
            $levelTotal = 0;
            $levelDone = 0;
            $containsNext = false;

            foreach ($level->modules as $module) {
                $moduleTitle = $loc->pick($module->title, $locale);

                foreach ($module->lessons as $lesson) {
                    $levelTotal++;
                    $isCompleted = isset($completedLookup[$lesson->id]);
                    if ($isCompleted) {
                        $levelDone++;
                    }

                    $resolved = $curriculum->resolveLessonTranslation($lesson, $locale);
                    $lessonTitle = $resolved['translation']?->title ?? $lesson->slug;

                    if ($isCompleted) {
                        $lessonState = 'completed';
                    } elseif (! $activeAssigned && $level->is_published) {
                        $lessonState = 'active';
                        $activeAssigned = true;
                        $containsNext = true;

                        $nextLesson = [
                            'slug' => $lesson->slug,
                            'title' => $lessonTitle,
                            'level_order' => str_pad((string) $level->order_index, 2, '0', STR_PAD_LEFT),
                            'level_title' => $levelTitle,
                            'module_title' => $moduleTitle,
                            'xp_reward' => (int) $lesson->xp_reward,
                            'exercises_count' => (int) $lesson->exercises_count,
                        ];
                    } else {
                        $lessonState = 'available';
                    }

                    $levelLessonsData[] = [
                        'slug' => $lesson->slug,
                        'title' => $lessonTitle,
                        'xp_reward' => (int) $lesson->xp_reward,
                        'exercises_count' => (int) $lesson->exercises_count,
                        'state' => $lessonState,
                    ];
                }
            }

            if ($level->is_published) {
                $totalPublishedLessons += $levelTotal;
                $completedPublishedLessons += $levelDone;
                if ($levelTotal > 0 && $levelDone >= $levelTotal) {
                    $completedLevelOrders[(int) $level->order_index] = true;
                }
            }

            $levelCards[] = [
                'order' => str_pad((string) $level->order_index, 2, '0', STR_PAD_LEFT),
                'slug' => $level->slug,
                'title' => $levelTitle,
                'description' => $loc->pick($level->description, $locale),
                'is_published' => (bool) $level->is_published,
                'done' => $levelDone,
                'total' => $levelTotal,
                'percent' => $levelTotal > 0 ? (int) round(($levelDone / $levelTotal) * 100) : 0,
                'is_active_focus' => $containsNext,
                'lessons' => $levelLessonsData,
            ];
        }

        $publishedCards = array_values(array_filter($levelCards, fn (array $c): bool => $c['is_published']));
        $upcomingCards = array_values(array_filter($levelCards, fn (array $c): bool => ! $c['is_published']));

        $filterCounts = [
            'all' => count($publishedCards),
            'in_progress' => count(array_filter($publishedCards, fn (array $c): bool => $c['total'] > 0 && $c['done'] < $c['total'])),
            'completed' => count(array_filter($publishedCards, fn (array $c): bool => $c['total'] > 0 && $c['done'] >= $c['total'])),
        ];

        $filteredPublishedCards = match ($this->levelFilter) {
            'in_progress' => array_values(array_filter($publishedCards, fn (array $c): bool => $c['total'] > 0 && $c['done'] < $c['total'])),
            'completed' => array_values(array_filter($publishedCards, fn (array $c): bool => $c['total'] > 0 && $c['done'] >= $c['total'])),
            default => $publishedCards,
        };

        $overallPercent = $totalPublishedLessons > 0
            ? (int) round(($completedPublishedLessons / $totalPublishedLessons) * 100)
            : 0;

        $todaySolved = $user->exerciseCompletions()
            ->whereDate('completed_at', Carbon::today())
            ->count();

        $totalExercisesCount = $user->exerciseCompletions()->count();
        $hasRecoveredAttempt = $user->exerciseCompletions()->where('attempts_count', '>=', 2)->exists();

        $gameProgressMap = $user->gameProgress()->get()->keyBy('game_case_id');
        $detectiveCases = GameCase::query()
            ->where('is_published', true)
            ->withCount('steps')
            ->orderBy('id')
            ->get()
            ->map(function (GameCase $case) use ($gameProgressMap, $loc, $locale): array {
                $progress = $gameProgressMap->get($case->id);
                $status = 'not_started';
                if ($progress?->status === 'completed') {
                    $status = 'completed';
                } elseif ($progress !== null) {
                    $status = 'in_progress';
                }

                return [
                    'slug' => $case->slug,
                    'title' => $loc->pick($case->title, $locale),
                    'story_intro' => $loc->pick($case->story_intro, $locale),
                    'xp_reward' => (int) $case->xp_reward,
                    'steps_count' => (int) $case->steps_count,
                    'current_step' => (int) ($progress?->current_step_order ?? 0),
                    'status' => $status,
                ];
            })
            ->all();

        $solvedGamesCount = count(array_filter($detectiveCases, fn (array $c): bool => $c['status'] === 'completed'));
        $totalGamesCount = count($detectiveCases);

        $earnedBadgeIds = $user->badges()->pluck('badges.id')->all();
        $earnedLookup = array_flip($earnedBadgeIds);

        $badges = Badge::query()
            ->orderBy('id')
            ->get()
            ->map(function (Badge $badge) use (
                $earnedLookup,
                $loc,
                $locale,
                $totalExercisesCount,
                $hasRecoveredAttempt,
                $user,
                $solvedGamesCount,
                $completedLevelOrders
            ): array {
                $earned = isset($earnedLookup[$badge->id]);
                $target = max(1, (int) $badge->criteria_value);

                $current = match ($badge->criteria_type) {
                    'exercises_completed' => $totalExercisesCount,
                    'recovered_attempt' => $hasRecoveredAttempt ? 1 : 0,
                    'streak_days' => (int) $user->current_streak,
                    'games_completed' => $solvedGamesCount,
                    'level_completed' => isset($completedLevelOrders[(int) $badge->criteria_value]) ? 1 : 0,
                    default => 0,
                };

                if ($badge->criteria_type === 'level_completed') {
                    $target = 1;
                }

                $clampedCurrent = $earned ? $target : min($current, $target);
                $percent = $earned ? 100 : (int) round(($clampedCurrent / $target) * 100);

                return [
                    'slug' => $badge->slug,
                    'name' => $loc->pick($badge->name, $locale),
                    'description' => $loc->pick($badge->description, $locale),
                    'icon_key' => $badge->icon_key,
                    'earned' => $earned,
                    'current' => $clampedCurrent,
                    'target' => $target,
                    'percent' => $percent,
                ];
            })
            ->sort(function (array $a, array $b): int {
                if ($a['earned'] !== $b['earned']) {
                    return $b['earned'] <=> $a['earned'];
                }

                return $b['percent'] <=> $a['percent'];
            })
            ->values()
            ->all();

        $warmup = $this->buildWarmupData($loc, $curriculum, $locale);

        return view('livewire.dashboard.learner-dashboard', [
            'user' => $user,
            'activeLevelCards' => $filteredPublishedCards,
            'upcomingLevelCards' => $upcomingCards,
            'filterCounts' => $filterCounts,
            'totalPublishedLessons' => $totalPublishedLessons,
            'completedPublishedLessons' => $completedPublishedLessons,
            'overallPercent' => $overallPercent,
            'nextLesson' => $nextLesson,
            'detectiveCases' => $detectiveCases,
            'solvedGamesCount' => $solvedGamesCount,
            'totalGamesCount' => $totalGamesCount,
            'warmup' => $warmup,
            'calendarDays' => $gamification->getRecentActivityDates($user),
            'todaySolved' => $todaySolved,
            'dailyGoal' => $this->dailyGoal,
            'badges' => $badges,
        ])->title(__('learner.title'));
    }

    private function resolveInitialWarmupQuestionId(): ?int
    {
        $user = auth()->user();

        if ($user) {
            $completedIds = $user->lessonProgress()
                ->where('status', 'completed')
                ->pluck('lesson_id')
                ->all();

            $nextLessonQuestion = QuizQuestion::query()
                ->whereHas('lesson', function ($q) use ($completedIds): void {
                    $q->where('status', ContentStatus::Published)
                        ->whereHas('module.level', fn ($lq) => $lq->where('is_published', true));
                    if ($completedIds !== []) {
                        $q->whereNotIn('lessons.id', $completedIds);
                    }
                })
                ->orderBy('id')
                ->value('id');

            if ($nextLessonQuestion !== null) {
                return (int) $nextLessonQuestion;
            }
        }

        $fallbackId = QuizQuestion::query()
            ->whereHas('lesson', fn ($q) => $q->where('status', ContentStatus::Published))
            ->orderBy('id')
            ->value('id');

        return $fallbackId !== null ? (int) $fallbackId : null;
    }

    /**
     * @return array{id: int, question: string, options: array<int, string>, correct_index: int, explanation: string, lesson_slug: string, lesson_title: string}|null
     */
    private function buildWarmupData(
        LocalizationService $loc,
        CurriculumService $curriculum,
        string $locale
    ): ?array {
        if ($this->warmupQuestionId === null) {
            return null;
        }

        $question = QuizQuestion::query()
            ->with(['lesson.translations'])
            ->find($this->warmupQuestionId);

        if (! $question || ! $question->lesson) {
            return null;
        }

        $options = $question->options_json[$locale] ?? $question->options_json['en'] ?? [];
        $resolvedLesson = $curriculum->resolveLessonTranslation($question->lesson, $locale);

        return [
            'id' => $question->id,
            'question' => $loc->pick($question->question, $locale),
            'options' => is_array($options) ? array_values($options) : [],
            'correct_index' => (int) $question->correct_option_index,
            'explanation' => $loc->pick($question->explanation, $locale),
            'lesson_slug' => $question->lesson->slug,
            'lesson_title' => $resolvedLesson['translation']?->title ?? $question->lesson->slug,
        ];
    }
}
