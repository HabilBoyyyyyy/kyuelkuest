<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('levels', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->unsignedSmallInteger('order_index');
            $table->json('title');
            $table->json('description');
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->index(['is_published', 'order_index']);
        });

        Schema::create('modules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('level_id')->constrained()->cascadeOnDelete();
            $table->string('slug', 100)->unique();
            $table->unsignedSmallInteger('order_index');
            $table->json('title');
            $table->json('description');
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->index(['level_id', 'order_index']);
        });

        Schema::create('lessons', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('module_id')->constrained()->cascadeOnDelete();
            $table->string('slug', 120)->unique();
            $table->unsignedSmallInteger('order_index');
            $table->string('status', 20)->default('draft');
            $table->unsignedInteger('xp_reward')->default(50);
            $table->json('sources_json')->nullable();
            $table->timestamps();

            $table->index(['module_id', 'order_index']);
        });

        Schema::create('lesson_translations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 5);
            $table->string('title', 200);
            $table->json('objectives_json');
            $table->text('analogy_md');
            $table->text('technical_md');
            $table->json('examples_json');
            $table->json('mistakes_json');
            $table->boolean('is_complete')->default(true);
            $table->timestamps();

            $table->unique(['lesson_id', 'locale']);
        });

        Schema::create('datasets', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('name', 150);
            $table->text('setup_sql');
            $table->json('schema_preview_json');
            $table->string('source_url', 500)->nullable();
            $table->string('license_type', 30);
            $table->text('attribution_text')->nullable();
            $table->timestamps();
        });

        Schema::create('exercises', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->foreignId('dataset_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('order_index')->default(1);
            $table->json('prompt');
            $table->text('starter_sql')->nullable();
            $table->text('reference_solution_sql');
            $table->string('check_type', 20)->default('select_result');
            $table->text('verify_query_sql')->nullable();
            $table->boolean('order_sensitive')->default(false);
            $table->boolean('strict_column_names')->default(false);
            $table->json('hints_json');
            $table->unsignedInteger('xp_reward')->default(50);
            $table->timestamps();

            $table->index(['lesson_id', 'order_index']);
        });

        Schema::create('quiz_questions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('order_index')->default(1);
            $table->json('question');
            $table->json('options_json');
            $table->unsignedSmallInteger('correct_option_index');
            $table->json('explanation');
            $table->timestamps();

            $table->index(['lesson_id', 'order_index']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_questions');
        Schema::dropIfExists('exercises');
        Schema::dropIfExists('datasets');
        Schema::dropIfExists('lesson_translations');
        Schema::dropIfExists('lessons');
        Schema::dropIfExists('modules');
        Schema::dropIfExists('levels');
    }
};
