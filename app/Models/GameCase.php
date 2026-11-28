<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\GameType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GameCase extends Model
{
    protected $fillable = [
        'level_id',
        'dataset_id',
        'slug',
        'game_type',
        'title',
        'story_intro',
        'time_limit_seconds',
        'xp_reward',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'game_type' => GameType::class,
            'title' => 'array',
            'story_intro' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class);
    }

    public function steps(): HasMany
    {
        return $this->hasMany(GameStep::class)->orderBy('step_order');
    }

    public function userProgress(): HasMany
    {
        return $this->hasMany(UserGameProgress::class);
    }
}
