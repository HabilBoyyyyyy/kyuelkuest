<?php

declare(strict_types=1);

namespace Tests\Feature;

use Database\Seeders\CurriculumSeeder;
use Database\Seeders\DatasetSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_alternating_hero_svgs_backdrop_and_footer_in_en_and_id(): void
    {
        $this->seed([DatasetSeeder::class, CurriculumSeeder::class]);

        $response = $this->get(route('home'));
        $response->assertOk();

        $html = $response->getContent();
        $this->assertIsString($html);

        $this->assertStringContainsString('landing-sky-wash', $html);
        $this->assertStringContainsString('landing-dot-veil', $html);
        $this->assertStringContainsString('data-landing-sky', $html);
        $this->assertStringContainsString('data-hero-stage', $html);
        $this->assertStringContainsString('data-hero-slide="query"', $html);
        $this->assertStringContainsString('data-hero-slide="flow"', $html);
        $this->assertStringContainsString('data-hero-slide="mastery"', $html);
        $this->assertStringContainsString('data-hero-slide="detective"', $html);
        $this->assertStringContainsString('kyuelkuest-hero-query-loop.svg', $html);
        $this->assertStringContainsString('kyuelkuest-hero-query-loop-light.svg', $html);
        $this->assertStringContainsString('kyuelkuest-hero-query-loop-dark-mobile.svg', $html);
        $this->assertStringContainsString('kyuelkuest-hero-query-loop-light-mobile.svg', $html);
        $this->assertStringContainsString('kyuelkuest-dataflow.svg', $html);
        $this->assertStringContainsString('kyuelkuest-dataflow-light.svg', $html);
        $this->assertStringContainsString('kyuelkuest-dataflow-dark-mobile.svg', $html);
        $this->assertStringContainsString('kyuelkuest-dataflow-light-mobile.svg', $html);
        $this->assertStringContainsString('kyuelkuest-error-to-mastery-loop.svg', $html);
        $this->assertStringContainsString('kyuelkuest-error-to-mastery-loop-light.svg', $html);
        $this->assertStringContainsString('kyuelkuest-error-to-mastery-loop-dark-mobile.svg', $html);
        $this->assertStringContainsString('kyuelkuest-error-to-mastery-loop-light-mobile.svg', $html);
        $this->assertStringContainsString('kyuelkuest-sql-detective-clue-scanner.svg', $html);
        $this->assertStringContainsString('kyuelkuest-sql-detective-clue-scanner-light.svg', $html);
        $this->assertStringContainsString('kyuelkuest-sql-detective-clue-scanner-dark-mobile.svg', $html);
        $this->assertStringContainsString('kyuelkuest-sql-detective-clue-scanner-light-mobile.svg', $html);
        $this->assertStringContainsString('href="#main-content"', $html);
        $this->assertStringContainsString('id="main-content"', $html);
        $this->assertStringContainsString('data-theme-toggle', $html);
        $this->assertStringContainsString('data-mobile-nav-toggle', $html);
        $this->assertStringContainsString('id="landing-mobile-nav"', $html);
        $this->assertStringContainsString('id="sql-demo-panel"', $html);
        $this->assertStringContainsString('aria-live="polite"', $html);
        $this->assertStringContainsString('data-scroll-svg-stage', $html);
        $this->assertStringContainsString('kk-dw-root', $html);
        $this->assertStringContainsString('kk-lw-root', $html);
        $this->assertStringContainsString('kk-dt-root', $html);
        $this->assertStringContainsString('kk-lt-root', $html);
        $this->assertStringContainsString('data-click-spark', $html);
        $this->assertStringContainsString('Execution flow', $html);
        $this->assertStringContainsString('Quick start', $html);
        $this->assertStringContainsString('data-path-tablist', $html);
        $this->assertStringContainsString('data-back-to-top', $html);
        $this->assertStringContainsString('data-locale-form', $html);
        $this->assertStringContainsString('kyuelkuest-restore-scroll', $html);
        $this->assertStringContainsString('id="landing-scenarios"', $html);
        $this->assertStringContainsString('id="landing-levels"', $html);
        $this->assertStringContainsString('id="level-panel"', $html);
        $this->assertStringContainsString('7 parts · auto-graded', $html);
        $this->assertStringContainsString('+150 XP · 4 chapters', $html);

        $this->assertStringNotContainsString('data-spotlight-card', $html);
        $this->assertStringNotContainsString('data-magnet', $html);
        $this->assertStringNotContainsString('data-tilt-card', $html);
        $this->assertStringNotContainsString('wide:overflow-hidden', $html);
        $this->assertStringNotContainsString('border-t-primary', $html);
        $this->assertStringNotContainsString('border-t-game', $html);
        $this->assertStringNotContainsString('4 ms · <span', $html);
        $this->assertStringNotContainsString('data-hero-tab', $html);
        $this->assertStringContainsString('lg:px-12 lg:pb-16 xl:px-16', $html);

        $this->withSession(['locale' => 'id'])
            ->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder(['Belajar', 'SQL', 'langsung', 'di', 'browser.'])
            ->assertSee('7 bagian · dinilai otomatis')
            ->assertSee('+150 XP · 4 bab')
            ->assertSee('Ruang Kerja')
            ->assertSee('Kurikulum PostgreSQL interaktif')
            ->assertSee('Kembali ke atas');
    }

    public function test_all_hero_dataflow_and_query_loop_svg_variants_exist_and_are_valid(): void
    {
        $svgFiles = [
            'kyuelkuest-dataflow.svg',
            'kyuelkuest-dataflow-light.svg',
            'kyuelkuest-dataflow-dark-mobile.svg',
            'kyuelkuest-dataflow-light-mobile.svg',
            'kyuelkuest-hero-query-loop.svg',
            'kyuelkuest-hero-query-loop-light.svg',
            'kyuelkuest-hero-query-loop-dark-mobile.svg',
            'kyuelkuest-hero-query-loop-light-mobile.svg',
            'kyuelkuest-error-to-mastery-loop.svg',
            'kyuelkuest-error-to-mastery-loop-light.svg',
            'kyuelkuest-error-to-mastery-loop-dark-mobile.svg',
            'kyuelkuest-error-to-mastery-loop-light-mobile.svg',
            'kyuelkuest-sql-detective-clue-scanner.svg',
            'kyuelkuest-sql-detective-clue-scanner-light.svg',
            'kyuelkuest-sql-detective-clue-scanner-dark-mobile.svg',
            'kyuelkuest-sql-detective-clue-scanner-light-mobile.svg',
        ];

        foreach ($svgFiles as $file) {
            $path = public_path('images/hero/'.$file);
            $this->assertFileExists($path);

            $raw = File::get($path);
            $this->assertStringContainsString('<svg ', $raw, "Expected <svg> element in {$file}");
            $this->assertStringContainsString('</svg>', $raw, "Expected closing </svg> in {$file}");
        }

        $landingSvgs = [
            'kyuelkuest-practice-flow.svg',
            'kyuelkuest-practice-flow-light.svg',
            'kyuelkuest-practice-flow-dark-mobile.svg',
            'kyuelkuest-practice-flow-light-mobile.svg',
        ];

        foreach ($landingSvgs as $file) {
            $path = public_path('images/landing/'.$file);
            $this->assertFileExists($path);

            $raw = File::get($path);
            $this->assertStringContainsString('<svg ', $raw, "Expected <svg> element in {$file}");
            $this->assertStringContainsString('</svg>', $raw, "Expected closing </svg> in {$file}");
        }
    }

    public function test_platform_uses_quest_compass_icon_and_favicons(): void
    {
        $sourceIcon = public_path('images/icon/KyuelKuest Quest Compass Icon.svg');
        $faviconSvg = public_path('favicon.svg');
        $faviconIco = public_path('favicon.ico');
        $touchIcon = public_path('apple-touch-icon.png');

        $this->assertFileExists($sourceIcon);
        $this->assertFileExists($faviconSvg);
        $this->assertFileExists($faviconIco);
        $this->assertFileExists($touchIcon);

        $faviconMarkup = File::get($faviconSvg);
        $this->assertStringContainsString('viewBox="0 0 512 512"', $faviconMarkup);
        $this->assertStringContainsString('#3fd5de', $faviconMarkup);
        $this->assertStringNotContainsString('#FF2D20', $faviconMarkup);

        $html = $this->get(route('home'))->assertOk()->getContent();
        $this->assertIsString($html);
        $this->assertStringContainsString('viewBox="0 0 512 512"', $html);
        $this->assertStringContainsString('#3fd5de', $html);
        $this->assertStringNotContainsString('cx="16" cy="12"', $html);
    }
}
