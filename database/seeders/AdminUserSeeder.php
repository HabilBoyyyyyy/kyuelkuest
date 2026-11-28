<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrNew([
            'email' => env('ADMIN_SEED_EMAIL', 'admin@kyuelkuest.test'),
        ]);

        if (! $admin->exists) {
            $admin->forceFill([
                'name' => 'KyuelKuest Admin',
                'password' => Hash::make((string) env('ADMIN_SEED_PASSWORD', 'password')),
                'role' => UserRole::Admin,
                'preferred_locale' => 'en',
                'is_active' => true,
            ])->save();
        }
    }
}
