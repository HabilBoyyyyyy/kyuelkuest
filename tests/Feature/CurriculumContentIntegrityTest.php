<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Curriculum\LessonViewer;
use App\Models\Badge;
use App\Models\Dataset;
use App\Models\Exercise;
use App\Models\GameCase;
use App\Models\Lesson;
use App\Models\Level;
use App\Models\QuizQuestion;
use App\Models\User;
use Database\Seeders\BadgeSeeder;
use Database\Seeders\CurriculumSeeder;
use Database\Seeders\DatasetSeeder;
use Database\Seeders\DetectiveGameSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CurriculumContentIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_7_level_curriculum_detective_cases_and_badges_seed_cleanly(): void
    {
        $this->seed([
            BadgeSeeder::class,
            DatasetSeeder::class,
            CurriculumSeeder::class,
            DetectiveGameSeeder::class,
        ]);

        $this->assertSame(7, Level::query()->count());
        $this->assertSame(11, Dataset::query()->count());
        $this->assertSame(46, Lesson::query()->count());
        $this->assertSame(91, Exercise::query()->count());
        $this->assertSame(138, QuizQuestion::query()->count());
        $this->assertSame(22, Badge::query()->count());
        $this->assertSame(6, GameCase::query()->count());

        $levels = Level::query()->orderBy('order_index')->get();
        $this->assertSame([
            'database-fundamentals',
            'basic-sql',
            'aggregation-and-grouping',
            'joins-sets-and-dml',
            'subqueries-ctes-and-design',
            'window-functions-mastery',
            'data-analyst-ds-track',
        ], $levels->pluck('slug')->all());

        $lessons = Lesson::query()->with(['translations', 'exercises', 'quizQuestions'])->get();

        foreach ($lessons as $lesson) {
            $expectedExerciseCount = $lesson->slug === 'what-is-a-database' ? 1 : 2;
            $this->assertCount($expectedExerciseCount, $lesson->exercises, "Unexpected exercise count on {$lesson->slug}");
            $this->assertCount(3, $lesson->quizQuestions, "Expected 3 quiz questions on {$lesson->slug}");

            foreach (['en', 'id'] as $locale) {
                $t = $lesson->translations->firstWhere('locale', $locale);
                $this->assertNotNull($t, "Missing {$locale} translation on {$lesson->slug}");
                $this->assertNotEmpty($t->title);
                $this->assertNotEmpty($t->analogy_md);
                $this->assertNotEmpty($t->technical_md);
                $this->assertGreaterThanOrEqual(2, count($t->objectives_json ?? []));
                $this->assertGreaterThanOrEqual(2, count($t->examples_json ?? []));
                $this->assertGreaterThanOrEqual(1, count($t->mistakes_json ?? []));
            }
        }
    }

    public function test_lesson_viewer_supports_multi_exercise_stepping(): void
    {
        $this->seed([
            BadgeSeeder::class,
            DatasetSeeder::class,
            CurriculumSeeder::class,
        ]);

        $user = User::factory()->create();

        $this->actingAs($user);

        Livewire::test(LessonViewer::class, ['slug' => 'filtering-with-where'])
            ->assertSet('selectedExerciseOrder', 1)
            ->assertViewHas('nextExerciseOrder', 2)
            ->call('selectExercise', 2)
            ->assertSet('selectedExerciseOrder', 2)
            ->assertViewHas('nextExerciseOrder', null);
    }
}
