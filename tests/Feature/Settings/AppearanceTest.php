<?php

declare(strict_types=1);

namespace Tests\Feature\Settings;

use App\Livewire\Settings\Appearance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AppearanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_appearance_settings(): void
    {
        $this->get(route('appearance.edit'))->assertRedirect(route('login'));
    }

    public function test_appearance_page_renders_theme_studio_in_en_and_id(): void
    {
        $user = User::factory()->create(['preferred_locale' => 'en']);
        $this->actingAs($user);

        $response = $this->get(route('appearance.edit'));
        $response->assertOk();
        $response->assertSee('Theme &amp; Workspace', false);
        $response->assertSee('Light');
        $response->assertSee('Dark');
        $response->assertSee('System');
        $response->assertDontSee('$flux.appearance');

        $this->post(route('locale.switch', 'id'));
        $idResponse = $this->get(route('appearance.edit'));
        $idResponse->assertOk();
        $idResponse->assertSee('Tema &amp; Ruang Kerja', false);
        $idResponse->assertSee('Terang');
        $idResponse->assertSee('Gelap');
        $idResponse->assertSee('Sistem');
    }

    public function test_appearance_language_switcher_persists_user_locale(): void
    {
        $user = User::factory()->create(['preferred_locale' => 'en']);
        $this->actingAs($user);

        Livewire::test(Appearance::class)
            ->call('setLocale', 'id')
            ->assertSet('preferred_locale', 'id')
            ->assertSet('localeSavedMessage', __('settings.language_saved', [], 'id'));

        $this->assertSame('id', $user->fresh()->preferred_locale);
        $this->assertSame('id', session('locale'));
    }
}
