<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\LicenseType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dataset extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'setup_sql',
        'schema_preview_json',
        'source_url',
        'license_type',
        'attribution_text',
    ];

    protected function casts(): array
    {
        return [
            'schema_preview_json' => 'array',
            'license_type' => LicenseType::class,
        ];
    }

    public function exercises(): HasMany
    {
        return $this->hasMany(Exercise::class);
    }

    public function gameCases(): HasMany
    {
        return $this->hasMany(GameCase::class);
    }
}
