<?php

declare(strict_types=1);

namespace App\Livewire\Playground;

use App\Models\Dataset;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.kyuelkuest')]
class StandalonePlayground extends Component
{
    public int $selectedDatasetId = 0;

    public function mount(): void
    {
        $first = Dataset::query()->orderBy('id')->first();
        $this->selectedDatasetId = $first?->id ?? 0;
    }

    public function selectDataset(int $id): void
    {
        $this->selectedDatasetId = $id;
    }

    public function render(): View
    {
        $datasets = Dataset::query()->orderBy('id')->get();
        $activeDataset = $datasets->firstWhere('id', $this->selectedDatasetId) ?? $datasets->first();

        return view('livewire.playground.standalone-playground', [
            'datasets' => $datasets,
            'activeDataset' => $activeDataset,
        ])->title(__('playground.title'));
    }
}
