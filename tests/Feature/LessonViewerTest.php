<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Curriculum\QuizPanel;
use App\Models\Lesson;
use App\Models\User;
use Database\Seeders\BadgeSeeder;
use Database\Seeders\CurriculumSeeder;
use Database\Seeders\DatasetSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LessonViewerTest extends TestCase
{
    use RefreshDatabase;

    public function test_lesson_1_renders_in_focus_mode_for_guests_without_sidebar_and_keeps_theme_and_lang_controls(): void
    {
        $this->seed([BadgeSeeder::class, DatasetSeeder::class, CurriculumSeeder::class]);

        $response = $this->get(route('lessons.show', 'what-is-a-database'));
        $response->assertOk();

        // Focus mode hides both desktop sidebar and mobile bottom navigation
        $response->assertDontSee('aria-label="Main navigation"', false);
        $response->assertDontSee('aria-label="Mobile navigation"', false);

        // Top bar keeps language switcher and theme toggle accessible
        $response->assertSee('aria-label="Toggle theme"', false);
        $response->assertSee(route('locale.switch', 'id'), false);

        // Guest preview on non-Lesson-1 redirects to login
        $this->get(route('lessons.show', 'filtering-with-where'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_learner_sees_interactive_studio_in_en_and_id(): void
    {
        $this->seed([BadgeSeeder::class, DatasetSeeder::class, CurriculumSeeder::class]);

        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('lessons.show', 'what-is-a-database'));
        $response->assertOk();
        $response->assertSee('Learn');
        $response->assertSee('Examples');
        $response->assertSee('Practice');
        $response->assertSee('Quiz');
        $response->assertSee('Load &amp; Run', false);
        $response->assertSee('Run Broken Query');
        $response->assertSee('SQL Helper');

        $this->post(route('locale.switch', 'id'));
        $idResponse = $this->get(route('lessons.show', 'what-is-a-database'));
        $idResponse->assertOk();
        $idResponse->assertSee('Materi');
        $idResponse->assertSee('Muat &amp; Jalankan', false);
        $idResponse->assertSee('Jalankan Kueri Salah');
        $idResponse->assertSee('Bantuan SQL');
    }

    public function test_quiz_panel_grades_answers_and_awards_xp_once(): void
    {
        $this->seed([BadgeSeeder::class, DatasetSeeder::class, CurriculumSeeder::class]);

        $user = User::factory()->create();
        $this->actingAs($user);

        $lesson = Lesson::query()->with('quizQuestions')->where('slug', 'what-is-a-database')->firstOrFail();
        $wrongAnswers = [];
        $rightAnswers = [];

        foreach ($lesson->quizQuestions as $q) {
            $correct = (int) $q->correct_option_index;
            $rightAnswers[$q->id] = $correct;
            $wrongAnswers[$q->id] = ($correct + 1) % 4;
        }

        // Wrong attempt fails and allows retry
        Livewire::test(QuizPanel::class, ['lessonId' => $lesson->id])
            ->set('selectedAnswers', $wrongAnswers)
            ->call('submit')
            ->assertSet('submitted', true)
            ->assertSet('passed', false)
            ->assertSet('xpAwarded', 0)
            ->call('retry')
            ->assertSet('submitted', false)
            ->assertSet('selectedAnswers', []);

        // Passing attempt awards lesson XP once
        Livewire::test(QuizPanel::class, ['lessonId' => $lesson->id])
            ->set('selectedAnswers', $rightAnswers)
            ->call('submit')
            ->assertSet('submitted', true)
            ->assertSet('passed', true)
            ->assertSet('xpAwarded', (int) $lesson->xp_reward);

        $this->assertSame((int) $lesson->xp_reward, (int) $user->fresh()->xp_total);
    }
}
