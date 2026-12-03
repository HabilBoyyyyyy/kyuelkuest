<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Dashboard\LearnerDashboard;
use App\Models\QuizQuestion;
use App\Models\User;
use Database\Seeders\BadgeSeeder;
use Database\Seeders\CurriculumSeeder;
use Database\Seeders\DatasetSeeder;
use Database\Seeders\DetectiveGameSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_visit_the_dashboard(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('dashboard'));
        $response->assertOk();
    }

    public function test_seeded_dashboard_renders_interactive_sections_in_english_and_indonesian(): void
    {
        $this->seed([BadgeSeeder::class, DatasetSeeder::class, CurriculumSeeder::class, DetectiveGameSeeder::class]);

        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('dashboard'));
        $response->assertOk();
        $response->assertSee('Next Up');
        $response->assertSee('Quick SQL Warm-up');
        $response->assertSee('SQL Detective Cases');
        $response->assertSee('#level-database-fundamentals');

        // Today's Quest heading appears once (duplicate telemetry card removed)
        $decodedHtml = html_entity_decode($response->getContent(), ENT_QUOTES, 'UTF-8');
        $this->assertSame(1, substr_count($decodedHtml, ">Today's Quest</h2>"));

        // Verify Indonesian locale rendering
        $this->post(route('locale.switch', 'id'));
        $idResponse = $this->get(route('dashboard'));
        $idResponse->assertOk();
        $idResponse->assertSee('Berikutnya');
        $idResponse->assertSee('Pemanasan SQL Cepat');
        $idResponse->assertSee('Kasus Detektif SQL');
    }

    public function test_dashboard_livewire_interactive_actions_work_safely(): void
    {
        $this->seed([BadgeSeeder::class, DatasetSeeder::class, CurriculumSeeder::class, DetectiveGameSeeder::class]);

        $user = User::factory()->create();
        $this->actingAs($user);

        $firstQuestion = QuizQuestion::query()->orderBy('id')->firstOrFail();

        $component = Livewire::test(LearnerDashboard::class)
            ->assertSet('levelFilter', 'all')
            ->assertSet('dailyGoal', 2)
            ->assertSet('warmupQuestionId', $firstQuestion->id)
            ->call('setLevelFilter', 'completed')
            ->assertSet('levelFilter', 'completed')
            ->assertSee('No levels match this filter yet.')
            ->call('setLevelFilter', 'invalid-value')
            ->assertSet('levelFilter', 'completed')
            ->call('setDailyGoal', 5)
            ->assertSet('dailyGoal', 5)
            ->call('setDailyGoal', 99)
            ->assertSet('dailyGoal', 5)
            ->call('selectWarmupOption', (int) $firstQuestion->correct_option_index)
            ->call('checkWarmup')
            ->assertSet('warmupChecked', true)
            ->assertSee('Spot on!')
            ->call('nextWarmup')
            ->assertSet('warmupChecked', false)
            ->assertSet('warmupSelectedOption', null);

        $this->assertNotSame($firstQuestion->id, $component->get('warmupQuestionId'));
    }
}
