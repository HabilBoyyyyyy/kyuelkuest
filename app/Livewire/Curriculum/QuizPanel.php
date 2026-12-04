<?php

declare(strict_types=1);

namespace App\Livewire\Curriculum;

use App\Models\Lesson;
use App\Services\GamificationService;
use App\Services\LocalizationService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class QuizPanel extends Component
{
    #[Locked]
    public int $lessonId;

    #[Locked]
    public ?string $nextLessonSlug = null;

    /** @var array<int, int|string> */
    public array $selectedAnswers = [];

    public bool $submitted = false;

    public int $scorePercent = 0;

    public bool $passed = false;

    public int $xpAwarded = 0;

    /** @var array<int, string> */
    public array $newBadges = [];

    public function mount(int $lessonId, ?string $nextLessonSlug = null): void
    {
        $this->lessonId = $lessonId;
        $this->nextLessonSlug = $nextLessonSlug;
    }

    public function submit(GamificationService $gamification): void
    {
        $lesson = Lesson::query()->with('quizQuestions')->findOrFail($this->lessonId);
        $questions = $lesson->quizQuestions;

        if ($questions->isEmpty()) {
            return;
        }

        $correct = 0;
        foreach ($questions as $question) {
            $picked = $this->selectedAnswers[$question->id] ?? null;
            if ($picked !== null && (int) $picked === (int) $question->correct_option_index) {
                $correct++;
            }
        }

        $this->scorePercent = (int) round(($correct / $questions->count()) * 100);
        $this->passed = $this->scorePercent >= 70;
        $this->submitted = true;

        if (auth()->check()) {
            $result = $gamification->recordQuizSubmission(auth()->user(), $lesson, $this->scorePercent);
            $this->xpAwarded = $result['xp_awarded'];
            $this->newBadges = $result['new_badges'];
        }
    }

    public function retry(): void
    {
        $this->selectedAnswers = [];
        $this->submitted = false;
        $this->scorePercent = 0;
        $this->passed = false;
        $this->xpAwarded = 0;
        $this->newBadges = [];
    }

    public function render(LocalizationService $loc): View
    {
        $lesson = Lesson::query()->with('quizQuestions')->findOrFail($this->lessonId);
        $locale = app()->getLocale();

        $questions = $lesson->quizQuestions->map(function ($q) use ($loc, $locale): array {
            $options = $q->options_json[$locale] ?? $q->options_json['en'] ?? [];

            return [
                'id' => $q->id,
                'question' => $loc->pick($q->question, $locale),
                'options' => $options,
                'correct_index' => (int) $q->correct_option_index,
                'explanation' => $loc->pick($q->explanation, $locale),
            ];
        })->all();

        return view('livewire.curriculum.quiz-panel', [
            'questions' => $questions,
        ]);
    }
}
