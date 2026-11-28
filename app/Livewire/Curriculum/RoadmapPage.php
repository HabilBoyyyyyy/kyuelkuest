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
    public string $viewMode = 'winding';

    public function setViewMode(string $mode): void
    {
        if (in_array($mode, ['winding', 'list'], true)) {
            $this->viewMode = $mode;
        }
    }

    public function render(CurriculumService $curriculum): View
    {
        return view('livewire.curriculum.roadmap-page', [
            'levels' => $curriculum->getRoadmapForUser(auth()->user()),
        ])->title(__('curriculum.roadmap_title'));
    }
}
