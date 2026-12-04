<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Games\DetectiveGamePlayer;
use App\Models\GameCase;
use App\Models\User;
use App\Models\UserGameProgress;
use Database\Seeders\BadgeSeeder;
use Database\Seeders\CurriculumSeeder;
use Database\Seeders\DatasetSeeder;
use Database\Seeders\DetectiveGameSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PDO;
use Tests\TestCase;

class DetectiveGamesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_detective_games(): void
    {
        $this->get(route('games.index'))->assertRedirect(route('login'));
        $this->get(route('games.detective', 'missing-campus-coffee-fund'))->assertRedirect(route('login'));
    }

    public function test_games_index_renders_agency_hub_stats_mini_erd_and_no_raw_backticks_in_en_and_id(): void
    {
        $this->seed([BadgeSeeder::class, DatasetSeeder::class, CurriculumSeeder::class, DetectiveGameSeeder::class]);

        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('games.index'));
        $response->assertOk();
        $response->assertSee('SQL Detective Agency');
        $response->assertSee('Agency Rank');
        $response->assertSee('Junior Analyst');
        $response->assertSee('Case #01: The Missing Campus Coffee Fund');
        $response->assertSee('Case #02: The Midnight Warehouse Heist');
        $response->assertDontSee('GAME MODE / SQL DETECTIVE');
        $response->assertDontSee('`employees`', false);

        $this->post(route('locale.switch', 'id'));
        $idResponse = $this->get(route('games.index'));
        $idResponse->assertOk();
        $idResponse->assertSee('Agensi Detektif SQL');
        $idResponse->assertSee('Peringkat Agen');
        $idResponse->assertSee('Analis Pemula');
    }

    public function test_detective_player_renders_focus_mode_svg_caseboard_pipeline_erd_and_case_agnostic_copy(): void
    {
        $this->seed([BadgeSeeder::class, DatasetSeeder::class, CurriculumSeeder::class, DetectiveGameSeeder::class]);

        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('games.detective', 'midnight-warehouse-heist'));
        $response->assertOk();
        $response->assertSee('Case #02: The Midnight Warehouse Heist');
        $response->assertSee('Bramantyo Adi');
        $response->assertSee('Case Briefing');
        $response->assertSee('Active Mission');
        $response->assertSee('Schema Map');
        $response->assertSee('PostgreSQL Query Pipeline');
        $response->assertSee('Back to Games');
        $response->assertDontSee('campus coffee fund');
        $response->assertDontSee('`badge_swipes`', false);

        $this->post(route('locale.switch', 'id'));
        $idResponse = $this->get(route('games.detective', 'midnight-warehouse-heist'));
        $idResponse->assertOk();
        $idResponse->assertSee('Misi Aktif');
        $idResponse->assertSee('Papan Bukti');
        $idResponse->assertSee('Peta Skema');
    }

    public function test_detective_case_gameplay_progression_verdict_best_time_and_replay_work_safely(): void
    {
        $this->seed([BadgeSeeder::class, DatasetSeeder::class, CurriculumSeeder::class, DetectiveGameSeeder::class]);

        $user = User::factory()->create(['xp_total' => 0]);
        $this->actingAs($user);

        $component = Livewire::test(DetectiveGamePlayer::class, ['slug' => 'missing-campus-coffee-fund'])
            ->assertSet('currentStepOrder', 1)
            ->call('completeCurrentStep')
            ->assertSet('currentStepOrder', 2)
            ->assertDispatched('detective-step-changed')
            ->call('jumpToStep', 1)
            ->assertSet('currentStepOrder', 1)
            ->call('jumpToStep', 2)
            ->call('completeCurrentStep')
            ->assertSet('currentStepOrder', 3)
            ->call('completeCurrentStep')
            ->assertSet('currentStepOrder', 4)
            ->call('completeCurrentStep')
            ->assertSet('finalStepQueryVerified', true)
            ->set('verdictInput', 'Wrong Suspect')
            ->call('submitFinalVerdict', 95)
            ->assertSet('isCompleted', false)
            ->assertSee('Chapter 4')
            ->set('verdictInput', '  kevin halim  ')
            ->call('submitFinalVerdict', 95)
            ->assertSet('isCompleted', true)
            ->assertSet('xpAwarded', 150);

        $case = GameCase::query()->where('slug', 'missing-campus-coffee-fund')->firstOrFail();
        $progress = UserGameProgress::query()
            ->where('user_id', $user->id)
            ->where('game_case_id', $case->id)
            ->firstOrFail();

        $this->assertSame('completed', $progress->status);
        $this->assertSame(95, (int) $progress->best_time_seconds);
        $this->assertSame(150, (int) $user->fresh()->xp_total);

        // Replay mode resets playback to Chapter 1 without revoking XP or duplicating XP on re-solve
        $component->call('replayCase')
            ->assertSet('isReplaying', true)
            ->assertSet('currentStepOrder', 1)
            ->assertDispatched('detective-step-changed')
            ->call('completeCurrentStep')
            ->call('completeCurrentStep')
            ->call('completeCurrentStep')
            ->set('verdictInput', 'Kevin Halim')
            ->call('submitFinalVerdict', 60)
            ->assertSet('isCompleted', true)
            ->assertSet('isReplaying', false)
            ->assertSet('xpAwarded', 0);

        $this->assertSame(60, (int) $progress->fresh()->best_time_seconds);
        $this->assertSame(150, (int) $user->fresh()->xp_total);
    }

    public function test_all_seeded_detective_reference_solutions_execute_cleanly_in_sql(): void
    {
        $this->seed([DatasetSeeder::class, DetectiveGameSeeder::class]);

        $cases = GameCase::query()->with(['dataset', 'steps'])->where('is_published', true)->get();
        $this->assertGreaterThanOrEqual(2, $cases->count());

        foreach ($cases as $case) {
            $pdo = new PDO('sqlite::memory:');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->exec($case->dataset->setup_sql);

            foreach ($case->steps as $step) {
                $rows = $pdo->query($step->reference_solution_sql)->fetchAll(PDO::FETCH_ASSOC);
                $this->assertNotEmpty($rows, "Reference SQL failed or returned empty for {$case->slug} step {$step->step_order}");

                if ($step->expected_answer_text !== null) {
                    $flatValues = array_map(
                        static fn ($v): string => mb_strtolower(trim((string) $v)),
                        array_merge(...array_map('array_values', $rows))
                    );
                    $this->assertContains(
                        mb_strtolower(trim($step->expected_answer_text)),
                        $flatValues,
                        "Expected culprit '{$step->expected_answer_text}' not returned on {$case->slug} final step."
                    );
                }
            }
        }
    }
}
