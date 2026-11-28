<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role', 20)->default('learner')->after('password');
            $table->string('preferred_locale', 5)->default('en')->after('role');
            $table->unsignedInteger('xp_total')->default(0)->after('preferred_locale');
            $table->unsignedInteger('current_streak')->default(0)->after('xp_total');
            $table->unsignedInteger('longest_streak')->default(0)->after('current_streak');
            $table->date('last_activity_date')->nullable()->after('longest_streak');
            $table->boolean('leaderboard_opt_in')->default(false)->after('last_activity_date');
            $table->boolean('is_active')->default(true)->after('leaderboard_opt_in');

            $table->index(['leaderboard_opt_in', 'xp_total'], 'idx_users_leaderboard_xp');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex('idx_users_leaderboard_xp');
            $table->dropColumn([
                'role',
                'preferred_locale',
                'xp_total',
                'current_streak',
                'longest_streak',
                'last_activity_date',
                'leaderboard_opt_in',
                'is_active',
            ]);
        });
    }
};
