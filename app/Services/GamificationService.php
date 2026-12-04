<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ContentStatus;
use App\Models\Badge;
use App\Models\Exercise;
use App\Models\GameCase;
use App\Models\Lesson;
use App\Models\Level;
use App\Models\User;
use App\Models\UserExerciseCompletion;
use App\Models\UserGameProgress;
use App\Models\UserLessonProgress;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class GamificationService
{
    /**
     * Record a passing exercise attempt with strict one-time XP idempotency.
     *
     * @return array{xp_awarded: int, already_completed: bool, new_badges: array<int, string>, streak: int}
     */
    public function recordExerciseCompletion(
        User $user,
        Exercise $exercise,
        string $submittedSql,
        int $attemptsCount = 1,
        int $hintsUsed = 0
    ): array {
        return DB::transaction(function () use ($user, $exercise, $submittedSql, $attemptsCount, $hintsUsed): array {
            $existing = UserExerciseCompletion::query()
                ->where('user_id', $user->id)
                ->where('exercise_id', $exercise->id)
                ->first();

            if ($existing) {
                $existing->update([
                    'submitted_sql' => $submittedSql,
                    'attempts_count' => $existing->attempts_count + max(1, $attemptsCount),
                    'hints_used' => max($existing->hints_used, $hintsUsed),
                ]);

                return [
                    'xp_awarded' => 0,
                    'already_completed' => true,
                    'new_badges' => [],
                    'streak' => (int) $user->current_streak,
                ];
            }

            $xp = (int) $exercise->xp_reward;

            UserExerciseCompletion::query()->create([
                'user_id' => $user->id,
                'exercise_id' => $exercise->id,
                'submitted_sql' => $submittedSql,
                'attempts_count' => max(1, $attemptsCount),
                'hints_used' => max(0, $hintsUsed),
                'xp_awarded' => $xp,
                'completed_at' => now(),
            ]);

            $user->forceFill([
                'xp_total' => (int) $user->xp_total + $xp,
            ])->save();

            $this->touchDailyStreak($user);
            $this->syncLessonProgress($user, $exercise->lesson_id);
            $newBadges = $this->evaluateBadges($user, $attemptsCount);

            return [
                'xp_awarded' => $xp,
                'already_completed' => false,
                'new_badges' => $newBadges,
                'streak' => (int) $user->fresh()->current_streak,
            ];
        });
    }

    /**
     * Record a quiz submission and award lesson XP once when passed (>= 70%).
     *
     * @return array{passed: bool, xp_awarded: int, new_badges: array<int, string>}
     */
    public function recordQuizSubmission(User $user, Lesson $lesson, int $scorePercent): array
    {
        return DB::transaction(function () use ($user, $lesson, $scorePercent): array {
            $passed = $scorePercent >= 70;

            $progress = UserLessonProgress::query()->firstOrNew([
                'user_id' => $user->id,
                'lesson_id' => $lesson->id,
            ]);

            $wasAlreadyPassed = $progress->quiz_passed_at !== null;
            $xpAwarded = 0;

            $progress->quiz_score = max((int) ($progress->quiz_score ?? 0), $scorePercent);

            if ($passed && ! $wasAlreadyPassed) {
                $progress->quiz_passed_at = now();
                $xpAwarded = (int) $lesson->xp_reward;
                $user->forceFill(['xp_total' => (int) $user->xp_total + $xpAwarded])->save();
                $this->touchDailyStreak($user);
            }

            $progress->status = $progress->status ?: 'in_progress';
            $progress->save();

            $this->syncLessonProgress($user, $lesson->id);
            $newBadges = $passed ? $this->evaluateBadges($user) : [];

            return [
                'passed' => $passed,
                'xp_awarded' => $xpAwarded,
                'new_badges' => $newBadges,
            ];
        });
    }

    /**
     * Record a completed SQL game case with one-time XP idempotency.
     *
     * @return array{xp_awarded: int, new_badges: array<int, string>}
     */
    public function recordGameCompletion(User $user, GameCase $gameCase, ?int $elapsedSeconds = null): array
    {
        return DB::transaction(function () use ($user, $gameCase, $elapsedSeconds): array {
            $progress = UserGameProgress::query()->firstOrNew([
                'user_id' => $user->id,
                'game_case_id' => $gameCase->id,
            ]);

            $alreadyCompleted = $progress->status === 'completed';
            $xpAwarded = 0;

            $progress->status = 'completed';
            $progress->completed_at = $progress->completed_at ?? now();

            if ($elapsedSeconds !== null && $elapsedSeconds > 0) {
                $currentBest = $progress->best_time_seconds !== null ? (int) $progress->best_time_seconds : null;
                if ($currentBest === null || $elapsedSeconds < $currentBest) {
                    $progress->best_time_seconds = $elapsedSeconds;
                }
            }

            if (! $alreadyCompleted) {
                $xpAwarded = (int) $gameCase->xp_reward;
                $progress->xp_awarded = $xpAwarded;
                $user->forceFill(['xp_total' => (int) $user->xp_total + $xpAwarded])->save();
                $this->touchDailyStreak($user);
            }

            $progress->save();

            $newBadges = $this->evaluateBadges($user);

            return [
                'xp_awarded' => $xpAwarded,
                'new_badges' => $newBadges,
            ];
        });
    }

    public function touchDailyStreak(User $user): void
    {
        $today = Carbon::today();
        $lastDate = $user->last_activity_date ? Carbon::parse($user->last_activity_date)->startOfDay() : null;

        if ($lastDate && $lastDate->equalTo($today)) {
            return;
        }

        if ($lastDate && $lastDate->equalTo($today->copy()->subDay())) {
            $newStreak = (int) $user->current_streak + 1;
        } else {
            $newStreak = 1;
        }

        $user->forceFill([
            'current_streak' => $newStreak,
            'longest_streak' => max((int) $user->longest_streak, $newStreak),
            'last_activity_date' => $today->toDateString(),
        ])->save();
    }

    /**
     * Evaluate and award any newly unlocked badges for the user.
     *
     * @return array<int, string>
     */
    public function evaluateBadges(User $user, int $latestAttempts = 1): array
    {
        $earnedIds = $user->badges()->pluck('badges.id')->all();
        $candidates = Badge::query()->whereNotIn('id', $earnedIds)->get();

        if ($candidates->isEmpty()) {
            return [];
        }

        $exercisesCount = $user->exerciseCompletions()->count();
        $gamesCount = $user->gameProgress()->where('status', 'completed')->count();
        $streak = (int) $user->current_streak;
        $newlyUnlocked = [];
        $loc = app(LocalizationService::class);

        foreach ($candidates as $badge) {
            $unlocked = match ($badge->criteria_type) {
                'exercises_completed' => $exercisesCount >= $badge->criteria_value,
                'recovered_attempt' => $latestAttempts >= 2,
                'streak_days' => $streak >= $badge->criteria_value,
                'games_completed' => $gamesCount >= $badge->criteria_value,
                'level_completed' => $this->hasCompletedLevel($user, (int) $badge->criteria_value),
                default => false,
            };

            if ($unlocked) {
                $user->badges()->syncWithoutDetaching([
                    $badge->id => ['awarded_at' => now()],
                ]);
                $newlyUnlocked[] = $loc->pick($badge->name);
            }
        }

        return $newlyUnlocked;
    }

    /**
     * Return a 28-day activity calendar for the right companion rail.
     *
     * @return array<int, array{date: string, day: int, weekday: int, active: bool, is_today: bool, count: int, exercises: int, quizzes: int, games: int}>
     */
    public function getRecentActivityDates(User $user, int $days = 28): array
    {
        $start = Carbon::today()->subDays($days - 1);
        $startAt = $start->copy()->startOfDay();

        $exerciseCounts = [];
        foreach ($user->exerciseCompletions()->where('completed_at', '>=', $startAt)->pluck('completed_at') as $dt) {
            $key = Carbon::parse($dt)->toDateString();
            $exerciseCounts[$key] = ($exerciseCounts[$key] ?? 0) + 1;
        }

        $quizCounts = [];
        foreach ($user->lessonProgress()->whereNotNull('quiz_passed_at')->where('quiz_passed_at', '>=', $startAt)->pluck('quiz_passed_at') as $dt) {
            $key = Carbon::parse($dt)->toDateString();
            $quizCounts[$key] = ($quizCounts[$key] ?? 0) + 1;
        }

        $gameCounts = [];
        foreach ($user->gameProgress()->whereNotNull('completed_at')->where('completed_at', '>=', $startAt)->pluck('completed_at') as $dt) {
            $key = Carbon::parse($dt)->toDateString();
            $gameCounts[$key] = ($gameCounts[$key] ?? 0) + 1;
        }

        $lastActivityKey = $user->last_activity_date
            ? Carbon::parse($user->last_activity_date)->toDateString()
            : null;

        $calendar = [];
        for ($i = 0; $i < $days; $i++) {
            $day = $start->copy()->addDays($i);
            $key = $day->toDateString();
            $exCount = $exerciseCounts[$key] ?? 0;
            $qzCount = $quizCounts[$key] ?? 0;
            $gmCount = $gameCounts[$key] ?? 0;
            $hasFallback = $lastActivityKey === $key;
            $total = max($exCount + $qzCount + $gmCount, $hasFallback ? 1 : 0);

            $calendar[] = [
                'date' => $key,
                'day' => (int) $day->format('j'),
                'weekday' => (int) $day->format('N'),
                'active' => $total > 0,
                'is_today' => $day->isToday(),
                'count' => $total,
                'exercises' => $exCount,
                'quizzes' => $qzCount,
                'games' => $gmCount,
            ];
        }

        return $calendar;
    }

    private function syncLessonProgress(User $user, int $lessonId): void
    {
        $lesson = Lesson::query()->withCount('exercises')->find($lessonId);
        if (! $lesson) {
            return;
        }

        $solvedCount = $user->exerciseCompletions()
            ->whereHas('exercise', fn ($q) => $q->where('lesson_id', $lessonId))
            ->count();

        $progress = UserLessonProgress::query()->firstOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lessonId],
            ['status' => 'in_progress']
        );

        $allExercisesSolved = $lesson->exercises_count === 0 || $solvedCount >= $lesson->exercises_count;

        if ($allExercisesSolved && $progress->quiz_passed_at !== null && $progress->status !== 'completed') {
            $progress->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);
        }
    }

    private function hasCompletedLevel(User $user, int $levelOrderIndex): bool
    {
        $level = Level::query()->where('order_index', $levelOrderIndex)->first();
        if (! $level) {
            return false;
        }

        $lessonIds = Lesson::query()
            ->where('status', ContentStatus::Published)
            ->whereHas('module', fn ($q) => $q->where('level_id', $level->id))
            ->pluck('id');

        if ($lessonIds->isEmpty()) {
            return false;
        }

        $completedCount = $user->lessonProgress()
            ->whereIn('lesson_id', $lessonIds)
            ->where('status', 'completed')
            ->count();

        return $completedCount >= $lessonIds->count();
    }
}
