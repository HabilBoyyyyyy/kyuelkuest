<?php

namespace Tests\Feature\Settings;

use App\Livewire\Settings\Profile;
use App\Models\Badge;
use App\Models\User;
use Database\Seeders\BadgeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $this->actingAs($user = User::factory()->create());

        $this->get('/settings/profile')->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = Livewire::test(Profile::class)
            ->set('name', 'Test User')
            ->set('email', 'test@example.com')
            ->call('updateProfileInformation');

        $response->assertHasNoErrors();

        $user->refresh();

        $this->assertEquals('Test User', $user->name);
        $this->assertEquals('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_email_is_stored_in_lowercase_so_the_user_can_still_log_in(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        Livewire::test(Profile::class)
            ->set('name', 'Test User')
            ->set('email', 'Test@Example.com')
            ->call('updateProfileInformation')
            ->assertHasNoErrors();

        $this->assertEquals('test@example.com', $user->refresh()->email);

        $this->post(route('logout'));

        $this->post(route('login.store'), [
            'email' => 'Test@Example.com',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
    }

    public function test_email_must_be_unique_regardless_of_case(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->actingAs(User::factory()->create());

        Livewire::test(Profile::class)
            ->set('name', 'Test User')
            ->set('email', 'Taken@Example.com')
            ->call('updateProfileInformation')
            ->assertHasErrors(['email']);
    }

    public function test_email_verification_status_is_unchanged_when_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = Livewire::test(Profile::class)
            ->set('name', 'Test User')
            ->set('email', $user->email)
            ->call('updateProfileInformation');

        $response->assertHasNoErrors();

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = Livewire::test('settings.delete-user-form')
            ->set('password', 'password')
            ->call('deleteUser');

        $response
            ->assertHasNoErrors()
            ->assertRedirect('/');

        $this->assertNull($user->fresh());
        $this->assertFalse(auth()->check());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = Livewire::test('settings.delete-user-form')
            ->set('password', 'wrong-password')
            ->call('deleteUser');

        $response->assertHasErrors(['password']);

        $this->assertNotNull($user->fresh());
    }

    public function test_profile_renders_learner_stats_badges_and_bilingual_copy(): void
    {
        $this->seed([BadgeSeeder::class]);

        $user = User::factory()->create([
            'xp_total' => 325,
            'current_streak' => 5,
            'longest_streak' => 9,
        ]);
        $badge = Badge::query()->firstOrFail();
        $user->badges()->attach($badge->id, ['awarded_at' => now()]);

        $this->actingAs($user);

        $response = $this->get(route('profile.edit'));
        $response->assertOk();
        $response->assertSee('Account &amp; Settings', false);
        $response->assertSee('325');
        $response->assertSee('5d');
        $response->assertSee('Earned Badges');
        $response->assertSee($badge->name['en']);

        $this->post(route('locale.switch', 'id'));
        $idResponse = $this->get(route('profile.edit'));
        $idResponse->assertOk();
        $idResponse->assertSee('Akun &amp; Pengaturan', false);
        $idResponse->assertSee('Lencana Diraih');
    }

    public function test_learning_preferences_persist_locale_and_leaderboard_opt_in(): void
    {
        $user = User::factory()->create([
            'preferred_locale' => 'en',
            'leaderboard_opt_in' => false,
        ]);

        $this->actingAs($user);

        Livewire::test(Profile::class)
            ->set('preferred_locale', 'id')
            ->set('leaderboard_opt_in', true)
            ->call('updateLearningPreferences')
            ->assertHasNoErrors()
            ->assertSet('preferencesSavedMessage', __('settings.preferences_updated', [], 'id'));

        $fresh = $user->fresh();
        $this->assertSame('id', $fresh->preferred_locale);
        $this->assertTrue((bool) $fresh->leaderboard_opt_in);
        $this->assertSame('id', session('locale'));
    }
}
