<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizQuestion extends Model
{
    protected $fillable = [
        'lesson_id',
        'order_index',
        'question',
        'options_json',
        'correct_option_index',
        'explanation',
    ];

    protected function casts(): array
    {
        return [
            'question' => 'array',
            'options_json' => 'array',
            'explanation' => 'array',
        ];
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }
}
