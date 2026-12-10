<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Lesson;
use App\Services\CurriculumService;
use Database\Seeders\CurriculumSeeder;
use Database\Seeders\DatasetSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationAndCurriculumTest extends TestCase
{
    use RefreshDatabase;

    public function test_locale_switcher_updates_session_and_rejects_invalid_locales(): void
    {
        $this->post(route('locale.switch', 'id'))
            ->assertRedirect();

        $this->assertSame('id', session('locale'));

        $this->post(route('locale.switch', 'xx'))
            ->assertStatus(400);
    }

    public function test_all_46_lessons_load_complete_bilingual_translations_and_service_falls_back_when_missing(): void
    {
        $this->seed([DatasetSeeder::class, CurriculumSeeder::class]);
        $curriculum = app(CurriculumService::class);

        $lessons = Lesson::query()->with('translations')->orderBy('id')->get();
        $this->assertCount(46, $lessons);

        foreach ($lessons as $lesson) {
            $en = $curriculum->resolveLessonTranslation($lesson, 'en');
            $this->assertFalse($en['is_fallback'], "Lesson {$lesson->slug} should have EN translation.");
            $this->assertSame('en', $en['translation']?->locale);

            $id = $curriculum->resolveLessonTranslation($lesson, 'id');
            $this->assertFalse($id['is_fallback'], "Lesson {$lesson->slug} should have ID translation.");
            $this->assertSame('id', $id['translation']?->locale);
        }

        // Verify graceful fallback to English when an Indonesian translation is unavailable
        $sampleLesson = Lesson::query()->where('slug', 'filtering-with-where')->firstOrFail();
        $sampleLesson->translations()->where('locale', 'id')->delete();
        $sampleLesson->load('translations');

        $fallback = $curriculum->resolveLessonTranslation($sampleLesson, 'id');
        $this->assertTrue($fallback['is_fallback']);
        $this->assertSame('en', $fallback['translation']?->locale);
    }

    public function test_markdown_renderer_strips_raw_script_tags_to_prevent_xss(): void
    {
        $html = app(CurriculumService::class)->renderSafeMarkdown(
            "Hello **world** <script>alert('xss')</script>"
        );

        $this->assertStringContainsString('<strong>world</strong>', $html);
        $this->assertStringNotContainsString('<script>', $html);
    }
}
