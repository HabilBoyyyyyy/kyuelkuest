<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Exercise;
use App\Models\GameCase;
use App\Models\User;
use App\Services\GamificationService;
use Carbon\Carbon;
use Database\Seeders\BadgeSeeder;
use Database\Seeders\CurriculumSeeder;
use Database\Seeders\DatasetSeeder;
use Database\Seeders\DetectiveGameSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GamificationServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_exercise_completion_awards_xp_once_and_prevents_replay_farming(): void
    {
        $this->seed([BadgeSeeder::class, DatasetSeeder::class, CurriculumSeeder::class]);

        $user = User::factory()->create();
        $exercise = Exercise::query()->firstOrFail();
        $service = app(GamificationService::class);

        $first = $service->recordExerciseCompletion($user, $exercise, 'SELECT * FROM books;', 1, 0);
        $this->assertFalse($first['already_completed']);
        $this->assertSame((int) $exercise->xp_reward, $first['xp_awarded']);
        $this->assertSame((int) $exercise->xp_reward, (int) $user->fresh()->xp_total);
        $this->assertSame(1, (int) $user->fresh()->current_streak);
        $this->assertTrue($user->badges()->where('slug', 'first-query')->exists());

        // Re-submitting the same exercise must grant 0 extra XP
        $second = $service->recordExerciseCompletion($user->fresh(), $exercise, 'SELECT * FROM books;', 1, 0);
        $this->assertTrue($second['already_completed']);
        $this->assertSame(0, $second['xp_awarded']);
        $this->assertSame((int) $exercise->xp_reward, (int) $user->fresh()->xp_total);
    }

    public function test_daily_streak_increments_across_consecutive_days(): void
    {
        $user = User::factory()->create();
        $user->forceFill([
            'current_streak' => 1,
            'longest_streak' => 1,
            'last_activity_date' => Carbon::yesterday()->toDateString(),
        ])->save();

        app(GamificationService::class)->touchDailyStreak($user);

        $fresh = $user->fresh();
        $this->assertSame(2, (int) $fresh->current_streak);
        $this->assertSame(2, (int) $fresh->longest_streak);
        $this->assertSame(Carbon::today()->toDateString(), $fresh->last_activity_date->toDateString());
    }

    public function test_detective_case_completion_awards_one_time_xp_and_unlocks_badge(): void
    {
        $this->seed([BadgeSeeder::class, DatasetSeeder::class, CurriculumSeeder::class, DetectiveGameSeeder::class]);

        $user = User::factory()->create();
        $case = GameCase::query()->where('slug', 'missing-campus-coffee-fund')->firstOrFail();
        $service = app(GamificationService::class);

        $first = $service->recordGameCompletion($user, $case);
        $this->assertSame(150, $first['xp_awarded']);
        $this->assertTrue($user->badges()->where('slug', 'junior-detective')->exists());

        // Replaying the solved case must grant 0 extra XP
        $replay = $service->recordGameCompletion($user->fresh(), $case);
        $this->assertSame(0, $replay['xp_awarded']);
        $this->assertSame(150, (int) $user->fresh()->xp_total);
    }

    public function test_recent_activity_calendar_includes_games_exercises_and_counts(): void
    {
        $this->seed([BadgeSeeder::class, DatasetSeeder::class, CurriculumSeeder::class, DetectiveGameSeeder::class]);

        $user = User::factory()->create();
        $exercise = Exercise::query()->firstOrFail();
        $case = GameCase::query()->where('slug', 'missing-campus-coffee-fund')->firstOrFail();
        $service = app(GamificationService::class);

        $service->recordExerciseCompletion($user, $exercise, 'SELECT * FROM books;', 1, 0);
        $service->recordGameCompletion($user->fresh(), $case);

        $calendar = $service->getRecentActivityDates($user->fresh());
        $todayCell = collect($calendar)->firstWhere('is_today', true);

        $this->assertCount(28, $calendar);
        $this->assertNotNull($todayCell);
        $this->assertTrue($todayCell['active']);
        $this->assertSame(1, $todayCell['exercises']);
        $this->assertSame(1, $todayCell['games']);
        $this->assertSame(2, $todayCell['count']);
    }
}
