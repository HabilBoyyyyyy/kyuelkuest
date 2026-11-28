<?php

declare(strict_types=1);

namespace App\Livewire\Curriculum;

use App\Enums\ContentStatus;
use App\Models\Lesson;
use App\Services\CurriculumService;
use App\Services\LocalizationService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.kyuelkuest')]
class LessonViewer extends Component
{
    #[Locked]
    public string $slug;

    public string $mobileTab = 'lesson';

    public function mount(string $slug): void
    {
        $this->slug = $slug;

        // Allow guests to preview Lesson 1; require login for all other lessons.
        if (! auth()->check() && $slug !== 'what-is-a-database') {
            $this->redirectRoute('login', navigate: false);
        }
    }

    public function render(CurriculumService $curriculum, LocalizationService $loc): View
    {
        $lesson = Lesson::query()
            ->with(['module.level', 'translations', 'exercises.dataset'])
            ->where('slug', $this->slug)
            ->where('status', ContentStatus::Published)
            ->firstOrFail();

        $resolved = $curriculum->resolveLessonTranslation($lesson);
        $translation = $resolved['translation'];
        $exercise = $lesson->exercises->first();
        $locale = app()->getLocale();

        return view('livewire.curriculum.lesson-viewer', [
            'lesson' => $lesson,
            'translation' => $translation,
            'isFallback' => $resolved['is_fallback'],
            'analogyHtml' => $translation ? $curriculum->renderSafeMarkdown($translation->analogy_md) : '',
            'technicalHtml' => $translation ? $curriculum->renderSafeMarkdown($translation->technical_md) : '',
            'exercise' => $exercise,
            'exercisePrompt' => $exercise ? $loc->pick($exercise->prompt, $locale) : '',
            'exerciseHints' => $exercise ? ($exercise->hints_json[$locale] ?? $exercise->hints_json['en'] ?? []) : [],
            'schemaTables' => $exercise?->dataset?->schema_preview_json ?? [],
        ])->title($translation?->title ?? 'Lesson');
    }
}
