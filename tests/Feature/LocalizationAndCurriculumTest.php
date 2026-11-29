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

    public function test_level_1_loads_indonesian_and_level_2_falls_back_to_english(): void
    {
        $this->seed([DatasetSeeder::class, CurriculumSeeder::class]);
        $curriculum = app(CurriculumService::class);

        $level1Lesson = Lesson::query()->with('translations')->where('slug', 'what-is-a-database')->firstOrFail();
        $res1 = $curriculum->resolveLessonTranslation($level1Lesson, 'id');
        $this->assertFalse($res1['is_fallback']);
        $this->assertSame('id', $res1['translation']?->locale);

        $level2Lesson = Lesson::query()->with('translations')->where('slug', 'filtering-with-where')->firstOrFail();
        $res2 = $curriculum->resolveLessonTranslation($level2Lesson, 'id');
        $this->assertTrue($res2['is_fallback']);
        $this->assertSame('en', $res2['translation']?->locale);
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
