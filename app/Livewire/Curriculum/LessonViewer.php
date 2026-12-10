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

    public int $selectedExerciseOrder = 1;

    public string $mobileTab = 'lesson';

    public function mount(string $slug): void
    {
        $this->slug = $slug;

        // Allow guests to preview Lesson 1; require login for all other lessons.
        if (! auth()->check() && $slug !== 'what-is-a-database') {
            $this->redirectRoute('login', navigate: false);
        }
    }

    public function selectExercise(int $order): void
    {
        $lesson = Lesson::query()
            ->with('exercises')
            ->where('slug', $this->slug)
            ->where('status', ContentStatus::Published)
            ->first();

        if (! $lesson) {
            return;
        }

        $validOrders = $lesson->exercises
            ->pluck('order_index')
            ->map(fn ($v): int => (int) $v)
            ->all();

        if (in_array($order, $validOrders, true)) {
            $this->selectedExerciseOrder = $order;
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
        $exercises = $lesson->exercises;
        $exercise = $exercises->firstWhere('order_index', $this->selectedExerciseOrder) ?? $exercises->first();
        if ($exercise) {
            $this->selectedExerciseOrder = (int) $exercise->order_index;
        }
        $locale = app()->getLocale();

        $orderedSlugs = Lesson::query()
            ->where('lessons.status', ContentStatus::Published)
            ->join('modules', 'lessons.module_id', '=', 'modules.id')
            ->join('levels', 'modules.level_id', '=', 'levels.id')
            ->orderBy('levels.order_index')
            ->orderBy('modules.order_index')
            ->orderBy('lessons.order_index')
            ->pluck('lessons.slug')
            ->all();

        $currentIndex = array_search($lesson->slug, $orderedSlugs, true);
        $prevLessonSlug = ($currentIndex !== false && $currentIndex > 0) ? $orderedSlugs[$currentIndex - 1] : null;
        $nextLessonSlug = ($currentIndex !== false && isset($orderedSlugs[$currentIndex + 1])) ? $orderedSlugs[$currentIndex + 1] : null;

        $user = auth()->user();
        $solvedExerciseIds = $user && $exercises->isNotEmpty()
            ? $user->exerciseCompletions()
                ->whereIn('exercise_id', $exercises->pluck('id'))
                ->pluck('exercise_id')
                ->all()
            : [];
        $solvedLookup = array_flip($solvedExerciseIds);

        $solvedOrders = [];
        foreach ($exercises as $ex) {
            $solvedOrders[(int) $ex->order_index] = isset($solvedLookup[$ex->id]);
        }

        $exerciseAlreadySolved = $exercise ? isset($solvedLookup[$exercise->id]) : false;

        $nextExerciseOrder = null;
        if ($exercise) {
            $nextEx = $exercises->first(fn ($ex): bool => (int) $ex->order_index > (int) $exercise->order_index);
            $nextExerciseOrder = $nextEx ? (int) $nextEx->order_index : null;
        }

        $quizAlreadyPassed = $user
            ? $user->lessonProgress()->where('lesson_id', $lesson->id)->whereNotNull('quiz_passed_at')->exists()
            : false;

        $lessonTitle = $translation?->title ?? 'Lesson';
        $levelTitle = $lesson->module?->level ? $loc->pick($lesson->module->level->title, $locale) : '';
        $moduleTitle = $lesson->module ? $loc->pick($lesson->module->title, $locale) : '';
        $backUrl = $user ? route('roadmap') : route('home');

        return view('livewire.curriculum.lesson-viewer', [
            'lesson' => $lesson,
            'translation' => $translation,
            'isFallback' => $resolved['is_fallback'],
            'analogyHtml' => $translation ? $curriculum->renderSafeMarkdown($translation->analogy_md) : '',
            'technicalHtml' => $translation ? $curriculum->renderSafeMarkdown($translation->technical_md) : '',
            'exercises' => $exercises,
            'exercise' => $exercise,
            'solvedOrders' => $solvedOrders,
            'nextExerciseOrder' => $nextExerciseOrder,
            'exercisePrompt' => $exercise ? $loc->pick($exercise->prompt, $locale) : '',
            'exerciseHints' => $exercise ? ($exercise->hints_json[$locale] ?? $exercise->hints_json['en'] ?? []) : [],
            'schemaTables' => $exercise?->dataset?->schema_preview_json ?? [],
            'prevLessonSlug' => $prevLessonSlug,
            'nextLessonSlug' => $nextLessonSlug,
            'exerciseAlreadySolved' => $exerciseAlreadySolved,
            'quizAlreadyPassed' => $quizAlreadyPassed,
            'levelTitle' => $levelTitle,
            'moduleTitle' => $moduleTitle,
        ])->title($lessonTitle)->layoutData([
            'focusMode' => true,
            'focusBackUrl' => $backUrl,
            'focusBackLabel' => __('curriculum.back_to_journey'),
            'focusContext' => $lessonTitle,
            'focusPrevUrl' => $prevLessonSlug ? route('lessons.show', $prevLessonSlug) : null,
            'focusNextUrl' => $nextLessonSlug ? route('lessons.show', $nextLessonSlug) : null,
        ]);
    }
}
