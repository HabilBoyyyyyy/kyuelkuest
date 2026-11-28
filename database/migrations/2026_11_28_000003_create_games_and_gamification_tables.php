<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_cases', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('level_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('dataset_id')->constrained()->restrictOnDelete();
            $table->string('slug', 120)->unique();
            $table->string('game_type', 20)->default('detective');
            $table->json('title');
            $table->json('story_intro');
            $table->unsignedInteger('time_limit_seconds')->nullable();
            $table->unsignedInteger('xp_reward')->default(150);
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->index(['game_type', 'is_published']);
        });

        Schema::create('game_steps', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('game_case_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('step_order');
            $table->json('narrative');
            $table->json('prompt');
            $table->text('reference_solution_sql')->nullable();
            $table->text('verify_query_sql')->nullable();
            $table->boolean('order_sensitive')->default(false);
            $table->string('expected_answer_text', 255)->nullable();
            $table->json('hints_json');
            $table->timestamps();

            $table->unique(['game_case_id', 'step_order']);
        });

        Schema::create('badges', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->json('name');
            $table->json('description');
            $table->string('icon_key', 50);
            $table->string('criteria_type', 40);
            $table->unsignedInteger('criteria_value')->default(1);
            $table->timestamps();
        });

        Schema::create('user_lesson_progress', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->string('status', 20)->default('in_progress');
            $table->unsignedSmallInteger('quiz_score')->nullable();
            $table->timestamp('quiz_passed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'lesson_id']);
        });

        Schema::create('user_exercise_completions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('exercise_id')->constrained()->cascadeOnDelete();
            $table->text('submitted_sql');
            $table->unsignedInteger('attempts_count')->default(1);
            $table->unsignedSmallInteger('hints_used')->default(0);
            $table->unsignedInteger('xp_awarded')->default(0);
            $table->timestamp('completed_at')->useCurrent();
            $table->timestamps();

            $table->unique(['user_id', 'exercise_id']);
        });

        Schema::create('user_game_progress', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('game_case_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('current_step_order')->default(1);
            $table->string('status', 20)->default('in_progress');
            $table->unsignedInteger('best_time_seconds')->nullable();
            $table->unsignedInteger('xp_awarded')->default(0);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'game_case_id']);
        });

        Schema::create('user_badges', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('badge_id')->constrained()->cascadeOnDelete();
            $table->timestamp('awarded_at')->useCurrent();
            $table->timestamps();

            $table->unique(['user_id', 'badge_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_badges');
        Schema::dropIfExists('user_game_progress');
        Schema::dropIfExists('user_exercise_completions');
        Schema::dropIfExists('user_lesson_progress');
        Schema::dropIfExists('badges');
        Schema::dropIfExists('game_steps');
        Schema::dropIfExists('game_cases');
    }
};
