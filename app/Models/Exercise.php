<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ExerciseCheckType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exercise extends Model
{
    protected $fillable = [
        'lesson_id',
        'dataset_id',
        'order_index',
        'prompt',
        'starter_sql',
        'reference_solution_sql',
        'check_type',
        'verify_query_sql',
        'order_sensitive',
        'strict_column_names',
        'hints_json',
        'xp_reward',
    ];

    protected function casts(): array
    {
        return [
            'prompt' => 'array',
            'check_type' => ExerciseCheckType::class,
            'order_sensitive' => 'boolean',
            'strict_column_names' => 'boolean',
            'hints_json' => 'array',
        ];
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class);
    }

    public function completions(): HasMany
    {
        return $this->hasMany(UserExerciseCompletion::class);
    }
}
