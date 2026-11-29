<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\ContentStatus;
use App\Enums\UserRole;
use App\Models\Lesson;
use App\Models\User;
use App\Models\UserExerciseCompletion;
use App\Models\UserGameProgress;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class KyuelKuestStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(
                'Total Learners',
                (string) User::query()->where('role', UserRole::Learner)->count()
            )
                ->description('Active learner accounts')
                ->color('primary'),

            Stat::make(
                'Published Lessons',
                (string) Lesson::query()->where('status', ContentStatus::Published)->count()
            )
                ->description('Live across EN & ID')
                ->color('success'),

            Stat::make(
                'Exercises Solved',
                (string) UserExerciseCompletion::query()->count()
            )
                ->description('Total unique completions')
                ->color('info'),

            Stat::make(
                'Detective Cases Closed',
                (string) UserGameProgress::query()->where('status', 'completed')->count()
            )
                ->description('Completed SQL mysteries')
                ->color('warning'),
        ];
    }
}
