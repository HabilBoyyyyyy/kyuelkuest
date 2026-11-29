<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\CurriculumSeeder;
use Database\Seeders\DatasetSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KyuelKuestSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_learner_receives_403_on_filament_admin_panel(): void
    {
        $learner = User::factory()->create();

        $this->actingAs($learner)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_active_admin_can_access_filament_admin_panel(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill([
            'role' => UserRole::Admin,
            'is_active' => true,
        ])->save();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk();
    }

    public function test_deactivated_user_is_logged_out_and_redirected_to_login(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['is_active' => false])->save();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_guest_can_preview_lesson_1_but_is_redirected_on_other_lessons(): void
    {
        $this->seed([DatasetSeeder::class, CurriculumSeeder::class]);

        $this->get(route('lessons.show', 'what-is-a-database'))
            ->assertOk();

        $this->get(route('lessons.show', 'filtering-with-where'))
            ->assertRedirect(route('login'));
    }
}
