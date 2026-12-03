<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Curriculum\RoadmapPage;
use App\Models\Exercise;
use App\Models\Lesson;
use App\Models\User;
use App\Services\CurriculumService;
use App\Services\GamificationService;
use Database\Seeders\BadgeSeeder;
use Database\Seeders\CurriculumSeeder;
use Database\Seeders\DatasetSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RoadmapTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_roadmap(): void
    {
        $this->get(route('roadmap'))->assertRedirect(route('login'));
    }

    public function test_seeded_roadmap_renders_winding_path_and_companion_rail_in_en_and_id(): void
    {
        $this->seed([BadgeSeeder::class, DatasetSeeder::class, CurriculumSeeder::class]);

        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('roadmap'));
        $response->assertOk();
        $response->assertSee('SQL Learning Journey');
        $response->assertSee('Journey Progress');
        $response->assertSee('Lesson Preview');
        $response->assertSee('1.1');

        $this->post(route('locale.switch', 'id'));
        $idResponse = $this->get(route('roadmap'));
        $idResponse->assertOk();
        $idResponse->assertSee('Perjalanan Belajar SQL');
        $idResponse->assertSee('Progres Perjalanan');
        $idResponse->assertSee('Pratinjau Pelajaran');
    }

    public function test_roadmap_view_mode_persists_and_filters_work_accurately(): void
    {
        $this->seed([BadgeSeeder::class, DatasetSeeder::class, CurriculumSeeder::class]);

        $user = User::factory()->create();
        $this->actingAs($user);

        Livewire::test(RoadmapPage::class)
            ->assertSet('viewMode', 'winding')
            ->call('setViewMode', 'list')
            ->assertSet('viewMode', 'list')
            ->call('selectLevel', 'basic-sql')
            ->assertSet('selectedLevel', 'basic-sql')
            ->assertSee('id="level-basic-sql"', false)
            ->assertDontSee('id="level-database-fundamentals"', false)
            ->assertDontSee('What is a Database?')
            ->set('search', 'WHERE')
            ->assertSee('Filtering Rows with WHERE')
            ->call('setStatusFilter', 'completed')
            ->assertSee('No lessons match your current filter.')
            ->call('resetFilters')
            ->assertSet('selectedLevel', 'all')
            ->assertSet('statusFilter', 'all')
            ->assertSet('search', '')
            ->assertSee('Database Fundamentals');

        $this->assertSame('list', session('roadmap_view_mode'));

        // A fresh mount restores the saved view mode from session
        Livewire::test(RoadmapPage::class)
            ->assertSet('viewMode', 'list');
    }

    public function test_curriculum_service_reports_exercise_and_quiz_completion_per_lesson(): void
    {
        $this->seed([BadgeSeeder::class, DatasetSeeder::class, CurriculumSeeder::class]);

        $user = User::factory()->create();
        $lesson = Lesson::query()->where('slug', 'what-is-a-database')->firstOrFail();
        $exercise = Exercise::query()->where('lesson_id', $lesson->id)->firstOrFail();

        $gamification = app(GamificationService::class);
        $gamification->recordExerciseCompletion($user, $exercise, 'SELECT * FROM books;', 1, 0);
        $gamification->recordQuizSubmission($user->fresh(), $lesson, 100);

        $roadmap = app(CurriculumService::class)->getRoadmapForUser($user->fresh(), 'en');
        $firstLesson = $roadmap[0]['modules'][0]['lessons'][0];

        $this->assertSame('1.1', $firstLesson['step_code']);
        $this->assertSame('completed', $firstLesson['state']);
        $this->assertSame(1, $firstLesson['exercises_solved']);
        $this->assertTrue($firstLesson['quiz_passed']);
    }
}
