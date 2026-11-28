<?php

declare(strict_types=1);

namespace App\Livewire\Dashboard;

use App\Enums\ContentStatus;
use App\Models\Badge;
use App\Models\Level;
use App\Services\GamificationService;
use App\Services\LocalizationService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.kyuelkuest')]
class LearnerDashboard extends Component
{
    public function render(GamificationService $gamification, LocalizationService $loc): View
    {
        $user = auth()->user();

        $levels = Level::query()
            ->with(['modules.lessons' => fn ($q) => $q->where('status', ContentStatus::Published)->orderBy('order_index')])
            ->orderBy('order_index')
            ->get();

        $completedLessonIds = $user->lessonProgress()
            ->where('status', 'completed')
            ->pluck('lesson_id')
            ->all();
        $completedLookup = array_flip($completedLessonIds);

        $totalPublishedLessons = 0;
        $completedPublishedLessons = 0;
        $nextLessonSlug = null;
        $levelCards = [];

        foreach ($levels as $level) {
            $levelLessons = $level->modules->flatMap->lessons;
            $levelTotal = $levelLessons->count();
            $levelDone = $levelLessons->filter(fn ($lesson): bool => isset($completedLookup[$lesson->id]))->count();

            if ($level->is_published) {
                $totalPublishedLessons += $levelTotal;
                $completedPublishedLessons += $levelDone;

                if ($nextLessonSlug === null) {
                    $firstIncomplete = $levelLessons->first(fn ($lesson): bool => ! isset($completedLookup[$lesson->id]));
                    if ($firstIncomplete) {
                        $nextLessonSlug = $firstIncomplete->slug;
                    }
                }
            }

            $levelCards[] = [
                'order' => str_pad((string) $level->order_index, 2, '0', STR_PAD_LEFT),
                'slug' => $level->slug,
                'title' => $loc->pick($level->title),
                'description' => $loc->pick($level->description),
                'is_published' => (bool) $level->is_published,
                'done' => $levelDone,
                'total' => $levelTotal,
                'percent' => $levelTotal > 0 ? (int) round(($levelDone / $levelTotal) * 100) : 0,
            ];
        }

        $overallPercent = $totalPublishedLessons > 0
            ? (int) round(($completedPublishedLessons / $totalPublishedLessons) * 100)
            : 0;

        $todaySolved = $user->exerciseCompletions()
            ->whereDate('completed_at', Carbon::today())
            ->count();

        $earnedBadgeIds = $user->badges()->pluck('badges.id')->all();
        $earnedLookup = array_flip($earnedBadgeIds);

        $badges = Badge::query()->get()->map(fn (Badge $badge): array => [
            'slug' => $badge->slug,
            'name' => $loc->pick($badge->name),
            'description' => $loc->pick($badge->description),
            'earned' => isset($earnedLookup[$badge->id]),
        ])->all();

        return view('livewire.dashboard.learner-dashboard', [
            'user' => $user,
            'levelCards' => $levelCards,
            'totalPublishedLessons' => $totalPublishedLessons,
            'completedPublishedLessons' => $completedPublishedLessons,
            'overallPercent' => $overallPercent,
            'nextLessonSlug' => $nextLessonSlug,
            'calendarDays' => $gamification->getRecentActivityDates($user),
            'todaySolved' => $todaySolved,
            'dailyGoal' => 2,
            'badges' => $badges,
        ])->title(__('learner.title'));
    }
}
