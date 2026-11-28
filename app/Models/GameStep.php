<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameStep extends Model
{
    protected $fillable = [
        'game_case_id',
        'step_order',
        'narrative',
        'prompt',
        'reference_solution_sql',
        'verify_query_sql',
        'order_sensitive',
        'expected_answer_text',
        'hints_json',
    ];

    protected function casts(): array
    {
        return [
            'narrative' => 'array',
            'prompt' => 'array',
            'order_sensitive' => 'boolean',
            'hints_json' => 'array',
        ];
    }

    public function gameCase(): BelongsTo
    {
        return $this->belongsTo(GameCase::class);
    }
}
