<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserGameProgress extends Model
{
    protected $table = 'user_game_progress';

    protected $fillable = [
        'user_id',
        'game_case_id',
        'current_step_order',
        'status',
        'best_time_seconds',
        'xp_awarded',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function gameCase(): BelongsTo
    {
        return $this->belongsTo(GameCase::class);
    }
}
