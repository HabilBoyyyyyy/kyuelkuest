<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AuthDesignAndLocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_pages_use_kyuelkuest_fonts_and_avoid_banned_patterns(): void
    {
        $user = User::factory()->withTwoFactor()->create();

        $responses = [
            'login' => $this->get(route('login')),
            'register' => $this->get(route('register')),
            'password.request' => $this->get(route('password.request')),
            'password.reset' => $this->get(route('password.reset', ['token' => 'sample-token', 'email' => $user->email])),
            'two-factor.login' => $this->withSession(['login.id' => $user->id])->get(route('two-factor.login')),
            'password.confirm' => $this->actingAs($user)->get(route('password.confirm')),
        ];

        foreach ($responses as $name => $response) {
            $response->assertOk();
            $html = $response->getContent();

            $this->assertIsString($html, "Expected HTML string for {$name}");
            $this->assertStringContainsString('Hanken+Grotesk', $html, "Missing Hanken Grotesk on {$name}");
            $this->assertStringContainsString('Unbounded', $html, "Missing Unbounded on {$name}");
            $this->assertStringContainsString('JetBrains+Mono', $html, "Missing JetBrains Mono on {$name}");
            $this->assertStringContainsString('data-auth-dither', $html, "Missing dither canvas on {$name}");
            $this->assertStringContainsString('data-auth-noise', $html, "Missing noise canvas on {$name}");

            $this->assertStringNotContainsString('Instrument+Serif', $html, "Unexpected Instrument Serif on {$name}");
            $this->assertStringNotContainsString('Instrument+Sans', $html, "Unexpected Instrument Sans on {$name}");
            $this->assertStringNotContainsString('family=Inter', $html, "Unexpected Inter font on {$name}");
            $this->assertStringNotContainsString('rounded-full', $html, "Unexpected pill corner class on {$name}");
        }
    }

    public function test_auth_pages_render_english_and_indonesian_copy(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Log in')
            ->assertSee('Try Lesson 1 without an account');

        $this->withSession(['locale' => 'id'])
            ->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk')
            ->assertSee('Coba Pelajaran 1 tanpa daftar');

        $this->withSession(['locale' => 'id'])
            ->get(route('register'))
            ->assertOk()
            ->assertSee('Buat akun');
    }

    public function test_auth_pages_render_light_and_dark_artwork_when_present(): void
    {
        $flows = [
            'login' => 'login',
            'register' => 'register',
            'forgot' => 'password.request',
        ];

        $verifiedAny = false;

        foreach ($flows as $context => $routeName) {
            $light = public_path("images/auth/auth-{$context}-light.svg");
            $dark = public_path("images/auth/auth-{$context}-dark.svg");

            if (File::exists($light) && File::exists($dark)) {
                $verifiedAny = true;

                $this->get(route($routeName))
                    ->assertOk()
                    ->assertDontSee('data-auth-placeholder', false)
                    ->assertSee("images/auth/auth-{$context}-light.svg")
                    ->assertSee("images/auth/auth-{$context}-dark.svg");
            }
        }

        if (! $verifiedAny && File::exists(public_path('images/auth/auth-visual-light.svg')) && File::exists(public_path('images/auth/auth-visual-dark.svg'))) {
            $verifiedAny = true;

            $this->get(route('login'))
                ->assertOk()
                ->assertDontSee('data-auth-placeholder', false)
                ->assertSee('images/auth/auth-visual-light.svg')
                ->assertSee('images/auth/auth-visual-dark.svg');
        }

        $this->assertTrue($verifiedAny, 'Expected at least one light/dark auth SVG pair in public/images/auth.');
    }

    public function test_auth_artwork_shows_placeholder_until_image_is_placed_in_public_images_auth(): void
    {
        $originalPublicPath = public_path();
        $tempPublic = storage_path('framework/testing/public-auth-'.uniqid('', true));
        $authDir = $tempPublic.DIRECTORY_SEPARATOR.'images'.DIRECTORY_SEPARATOR.'auth';

        File::ensureDirectoryExists($authDir);
        File::ensureDirectoryExists($tempPublic.DIRECTORY_SEPARATOR.'build');
        if (File::exists($originalPublicPath.DIRECTORY_SEPARATOR.'build'.DIRECTORY_SEPARATOR.'manifest.json')) {
            File::copy(
                $originalPublicPath.DIRECTORY_SEPARATOR.'build'.DIRECTORY_SEPARATOR.'manifest.json',
                $tempPublic.DIRECTORY_SEPARATOR.'build'.DIRECTORY_SEPARATOR.'manifest.json',
            );
        }
        app()->usePublicPath($tempPublic);

        $singlePath = $authDir.DIRECTORY_SEPARATOR.'auth-visual.png';
        $lightPath = $authDir.DIRECTORY_SEPARATOR.'auth-visual-light.png';
        $darkPath = $authDir.DIRECTORY_SEPARATOR.'auth-visual-dark.png';

        try {
            $this->get(route('login'))
                ->assertOk()
                ->assertSee('data-auth-placeholder', false)
                ->assertSee('public/images/auth/auth-visual.png');

            File::put($singlePath, 'png-placeholder-bytes');

            $this->get(route('login'))
                ->assertOk()
                ->assertDontSee('data-auth-placeholder', false)
                ->assertSee('images/auth/auth-visual.png');

            File::put($lightPath, 'png-light');
            File::put($darkPath, 'png-dark');

            $this->get(route('login'))
                ->assertOk()
                ->assertSee('images/auth/auth-visual-light.png')
                ->assertSee('images/auth/auth-visual-dark.png');
        } finally {
            app()->usePublicPath($originalPublicPath);
            File::deleteDirectory($tempPublic);
        }
    }
}
