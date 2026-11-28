<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonTranslation extends Model
{
    protected $fillable = [
        'lesson_id',
        'locale',
        'title',
        'objectives_json',
        'analogy_md',
        'technical_md',
        'examples_json',
        'mistakes_json',
        'is_complete',
    ];

    protected function casts(): array
    {
        return [
            'objectives_json' => 'array',
            'examples_json' => 'array',
            'mistakes_json' => 'array',
            'is_complete' => 'boolean',
        ];
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }
}
