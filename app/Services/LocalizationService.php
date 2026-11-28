<?php

declare(strict_types=1);

namespace App\Services;

class LocalizationService
{
    /**
     * Pick the active locale value from a bilingual JSON array, falling back to English.
     *
     * @param  array<string, mixed>|null  $translations
     */
    public function pick(?array $translations, ?string $locale = null): string
    {
        if (empty($translations)) {
            return '';
        }

        $active = $locale ?? app()->getLocale();

        if (isset($translations[$active]) && is_string($translations[$active]) && $translations[$active] !== '') {
            return $translations[$active];
        }

        if (isset($translations['en']) && is_string($translations['en'])) {
            return $translations['en'];
        }

        $first = reset($translations);

        return is_string($first) ? $first : '';
    }
}
