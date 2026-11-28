<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ContentStatus;
use App\Models\Lesson;
use App\Models\LessonTranslation;
use App\Models\Level;
use App\Models\User;
use League\CommonMark\GithubFlavoredMarkdownConverter;

class CurriculumService
{
    public function __construct(
        private readonly LocalizationService $loc
    ) {}

    /**
     * Resolve the active locale translation for a lesson with automatic EN fallback.
     *
     * @return array{translation: LessonTranslation|null, is_fallback: bool}
     */
    public function resolveLessonTranslation(Lesson $lesson, ?string $locale = null): array
    {
        $activeLocale = $locale ?? app()->getLocale();
        $translations = $lesson->translations;

        $exact = $translations->first(
            fn (LessonTranslation $t): bool => $t->locale === $activeLocale && $t->is_complete
        );

        if ($exact) {
            return ['translation' => $exact, 'is_fallback' => false];
        }

        $fallback = $translations->first(
            fn (LessonTranslation $t): bool => $t->locale === 'en'
        ) ?? $translations->first();

        return [
            'translation' => $fallback,
            'is_fallback' => $activeLocale !== 'en' && $fallback !== null,
        ];
    }

    /**
     * Convert lesson Markdown safely (strips raw HTML & blocks unsafe links to prevent XSS).
     */
    public function renderSafeMarkdown(string $markdown): string
    {
        $converter = new GithubFlavoredMarkdownConverter([
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        return (string) $converter->convert($markdown);
    }

    /**
     * Build the full 5-level roadmap tree with user progress states.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getRoadmapForUser(?User $user, ?string $locale = null): array
    {
        $activeLocale = $locale ?? app()->getLocale();

        $levels = Level::query()
            ->with([
                'modules' => fn ($q) => $q->orderBy('order_index'),
                'modules.lessons' => fn ($q) => $q->where('status', ContentStatus::Published)->orderBy('order_index'),
                'modules.lessons.translations',
            ])
            ->orderBy('order_index')
            ->get();

        $completedLessonIds = $user
            ? array_flip($user->lessonProgress()->where('status', 'completed')->pluck('lesson_id')->all())
            : [];

        $activeAssigned = false;
        $result = [];

        foreach ($levels as $level) {
            $modulesData = [];

            foreach ($level->modules as $module) {
                $lessonsData = [];

                foreach ($module->lessons as $lesson) {
                    $resolved = $this->resolveLessonTranslation($lesson, $activeLocale);
                    $isCompleted = isset($completedLessonIds[$lesson->id]);

                    if ($isCompleted) {
                        $state = 'completed';
                    } elseif (! $activeAssigned && $level->is_published) {
                        $state = 'active';
                        $activeAssigned = true;
                    } else {
                        $state = 'available';
                    }

                    $lessonsData[] = [
                        'id' => $lesson->id,
                        'slug' => $lesson->slug,
                        'title' => $resolved['translation']?->title ?? $lesson->slug,
                        'xp_reward' => (int) $lesson->xp_reward,
                        'state' => $state,
                        'is_fallback' => $resolved['is_fallback'],
                    ];
                }

                $modulesData[] = [
                    'slug' => $module->slug,
                    'title' => $this->loc->pick($module->title, $activeLocale),
                    'description' => $this->loc->pick($module->description, $activeLocale),
                    'lessons' => $lessonsData,
                ];
            }

            $result[] = [
                'order' => str_pad((string) $level->order_index, 2, '0', STR_PAD_LEFT),
                'slug' => $level->slug,
                'title' => $this->loc->pick($level->title, $activeLocale),
                'description' => $this->loc->pick($level->description, $activeLocale),
                'is_published' => (bool) $level->is_published,
                'modules' => $modulesData,
            ];
        }

        return $result;
    }
}
