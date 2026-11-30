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

    public function test_landing_page_renders_unified_sky_motion_and_footer_in_en_and_id(): void
    {
        $this->seed([DatasetSeeder::class, CurriculumSeeder::class]);

        $response = $this->get(route('home'));
        $response->assertOk();

        $html = $response->getContent();
        $this->assertIsString($html);

        $this->assertStringContainsString('landing-sky-wash', $html);
        $this->assertStringContainsString('data-landing-sky', $html);
        $this->assertStringContainsString('data-draw-path', $html);
        $this->assertStringContainsString('data-tilt-card', $html);
        $this->assertStringContainsString('data-back-to-top', $html);
        $this->assertStringContainsString('data-locale-form', $html);
        $this->assertStringContainsString('kyuelkuest-restore-scroll', $html);
        $this->assertStringContainsString('id="landing-scenarios"', $html);
        $this->assertStringContainsString('id="landing-levels"', $html);
        $this->assertStringContainsString('id="level-panel"', $html);
        $this->assertStringContainsString('object-contain object-right', $html);

        $this->assertStringNotContainsString('wide:overflow-hidden', $html);
        $this->assertStringNotContainsString('border-t-primary', $html);
        $this->assertStringNotContainsString('border-t-game', $html);
        $this->assertStringNotContainsString('4 ms · <span', $html);

        $this->withSession(['locale' => 'id'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Kurikulum PostgreSQL interaktif')
            ->assertSee('Kembali ke atas');
    }

    public function test_hero_svgs_have_no_flag_halo_blob_or_hard_background_seam(): void
    {
        $heroFiles = [
            'kyuelkuest-hero-light.svg',
            'kyuelkuest-hero-dark.svg',
            'kyuelkuest-hero-light-mobile.svg',
            'kyuelkuest-hero-dark-mobile.svg',
        ];

        foreach ($heroFiles as $file) {
            $path = public_path('images/hero/'.$file);
            $this->assertFileExists($path);

            $svg = File::get($path);
            $this->assertStringNotContainsString('class="halo"', $svg, "Unexpected flag halo blob in {$file}");
            $this->assertStringNotContainsString('fill="url(#bg)"', $svg, "Unexpected solid background rect in {$file}");
            $this->assertStringNotContainsString('fill="url(#gl)"', $svg, "Unexpected wash ellipse in {$file}");
        }
    }
}
