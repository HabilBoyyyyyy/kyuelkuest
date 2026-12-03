<?php

declare(strict_types=1);

namespace App\Livewire\Curriculum;

use App\Services\CurriculumService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.kyuelkuest')]
class RoadmapPage extends Component
{
    private const ALLOWED_VIEW_MODES = ['winding', 'list'];

    private const ALLOWED_STATUS_FILTERS = ['all', 'todo', 'completed'];

    public string $viewMode = 'winding';

    public string $selectedLevel = 'all';

    public string $statusFilter = 'all';

    public string $search = '';

    public function mount(): void
    {
        $saved = (string) session('roadmap_view_mode', 'winding');
        $this->viewMode = in_array($saved, self::ALLOWED_VIEW_MODES, true) ? $saved : 'winding';
    }

    public function setViewMode(string $mode): void
    {
        if (in_array($mode, self::ALLOWED_VIEW_MODES, true)) {
            $this->viewMode = $mode;
            session()->put('roadmap_view_mode', $mode);
        }
    }

    public function selectLevel(string $slug): void
    {
        $this->selectedLevel = trim($slug) !== '' ? trim($slug) : 'all';
    }

    public function setStatusFilter(string $status): void
    {
        if (in_array($status, self::ALLOWED_STATUS_FILTERS, true)) {
            $this->statusFilter = $status;
        }
    }

    public function resetFilters(): void
    {
        $this->selectedLevel = 'all';
        $this->statusFilter = 'all';
        $this->search = '';
    }

    public function render(CurriculumService $curriculum): View
    {
        $allLevels = $curriculum->getRoadmapForUser(auth()->user());

        $validSlugs = array_column($allLevels, 'slug');
        if ($this->selectedLevel !== 'all' && ! in_array($this->selectedLevel, $validSlugs, true)) {
            $this->selectedLevel = 'all';
        }

        $totalLessons = 0;
        $completedLessons = 0;
        $totalExercises = 0;
        $solvedExercises = 0;
        $totalQuizzes = 0;
        $passedQuizzes = 0;
        $activeLesson = null;
        $firstLesson = null;
        $allLessonsFlat = [];
        $levelSummaries = [];

        foreach ($allLevels as $level) {
            $levelSummaries[] = [
                'order' => $level['order'],
                'slug' => $level['slug'],
                'title' => $level['title'],
                'done' => $level['done'],
                'total' => $level['total'],
                'percent' => $level['percent'],
                'is_published' => $level['is_published'],
            ];

            if (! $level['is_published']) {
                continue;
            }

            foreach ($level['modules'] as $module) {
                foreach ($module['lessons'] as $lesson) {
                    $totalLessons++;
                    if ($lesson['state'] === 'completed') {
                        $completedLessons++;
                    }
                    $totalExercises += $lesson['exercises_count'];
                    $solvedExercises += $lesson['exercises_solved'];
                    if ($lesson['quiz_count'] > 0) {
                        $totalQuizzes++;
                        if ($lesson['quiz_passed']) {
                            $passedQuizzes++;
                        }
                    }

                    if ($firstLesson === null) {
                        $firstLesson = $lesson;
                    }
                    if ($activeLesson === null && $lesson['state'] === 'active') {
                        $activeLesson = $lesson;
                    }

                    $allLessonsFlat[$lesson['slug']] = $lesson;
                }
            }
        }

        $activeLesson ??= $firstLesson;
        $overallPercent = $totalLessons > 0 ? (int) round(($completedLessons / $totalLessons) * 100) : 0;

        $needle = mb_strtolower(trim($this->search));
        $hasActiveFilter = $this->selectedLevel !== 'all' || $this->statusFilter !== 'all' || $needle !== '';

        $visibleLevels = [];
        foreach ($allLevels as $level) {
            if ($this->selectedLevel !== 'all' && $level['slug'] !== $this->selectedLevel) {
                continue;
            }

            if (! $level['is_published']) {
                if ($this->statusFilter === 'all' && $needle === '') {
                    $visibleLevels[] = $level;
                }

                continue;
            }

            $filteredModules = [];
            foreach ($level['modules'] as $module) {
                $filteredLessons = [];
                foreach ($module['lessons'] as $lesson) {
                    if ($this->statusFilter === 'todo' && $lesson['state'] === 'completed') {
                        continue;
                    }
                    if ($this->statusFilter === 'completed' && $lesson['state'] !== 'completed') {
                        continue;
                    }
                    if ($needle !== '') {
                        $haystack = mb_strtolower(
                            $lesson['step_code'].' '.$lesson['title'].' '.$module['title'].' '.$level['title']
                        );
                        if (! str_contains($haystack, $needle)) {
                            continue;
                        }
                    }
                    $filteredLessons[] = $lesson;
                }

                if ($filteredLessons !== []) {
                    $module['lessons'] = $filteredLessons;
                    $filteredModules[] = $module;
                }
            }

            if ($filteredModules !== []) {
                $level['modules'] = $filteredModules;
                $visibleLevels[] = $level;
            }
        }

        return view('livewire.curriculum.roadmap-page', [
            'levels' => $visibleLevels,
            'levelSummaries' => $levelSummaries,
            'totalLessons' => $totalLessons,
            'completedLessons' => $completedLessons,
            'overallPercent' => $overallPercent,
            'totalExercises' => $totalExercises,
            'solvedExercises' => $solvedExercises,
            'totalQuizzes' => $totalQuizzes,
            'passedQuizzes' => $passedQuizzes,
            'activeLesson' => $activeLesson,
            'allLessonsFlat' => $allLessonsFlat,
            'hasActiveFilter' => $hasActiveFilter,
        ])->title(__('curriculum.roadmap_title'));
    }
}
