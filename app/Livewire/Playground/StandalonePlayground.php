<?php

declare(strict_types=1);

namespace App\Livewire\Playground;

use App\Models\Dataset;
use App\Services\SqlSchemaIntrospector;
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

    public function render(SqlSchemaIntrospector $introspector): View
    {
        $datasets = Dataset::query()->orderBy('id')->get();
        $activeDataset = $datasets->firstWhere('id', $this->selectedDatasetId) ?? $datasets->first();
        $locale = app()->getLocale();

        $datasetTableCounts = [];
        $activeSchema = ['tables' => [], 'relationships' => []];

        foreach ($datasets as $ds) {
            $parsed = $introspector->parseSchema($ds->setup_sql, $ds->schema_preview_json);
            $datasetTableCounts[$ds->id] = count($parsed['tables']);
            if ($activeDataset && $ds->id === $activeDataset->id) {
                $activeSchema = $parsed;
            }
        }

        $erd = $introspector->buildErdLayout($activeSchema['tables'], $activeSchema['relationships']);
        $recipes = $introspector->buildRecipes($activeSchema['tables'], $activeSchema['relationships'], $locale);

        return view('livewire.playground.standalone-playground', [
            'datasets' => $datasets,
            'datasetTableCounts' => $datasetTableCounts,
            'activeDataset' => $activeDataset,
            'erdNodes' => $erd['nodes'],
            'erdEdges' => $erd['edges'],
            'erdHeight' => $erd['height'],
            'recipes' => $recipes,
            'locale' => $locale,
        ])->title(__('playground.title'));
    }
}
