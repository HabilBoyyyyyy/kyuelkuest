<?php

declare(strict_types=1);

namespace App\Livewire\Playground;

use App\Models\Dataset;
use App\Models\Exercise;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class SqlPlayground extends Component
{
    #[Locked]
    public ?int $exerciseId = null;

    #[Locked]
    public ?int $datasetId = null;

    public string $starterSql = '';

    public function mount(?int $exerciseId = null, ?int $datasetId = null, string $starterSql = ''): void
    {
        $this->exerciseId = $exerciseId;
        $this->datasetId = $datasetId;
        $this->starterSql = $starterSql;
    }

    public function render(): View
    {
        $exercise = $this->exerciseId
            ? Exercise::query()->with('dataset')->find($this->exerciseId)
            : null;

        $dataset = $exercise?->dataset
            ?? ($this->datasetId ? Dataset::query()->find($this->datasetId) : Dataset::query()->first());

        $initialSql = $this->starterSql !== ''
            ? $this->starterSql
            : ($exercise?->starter_sql ?? "SELECT * FROM students;\n");

        return view('livewire.playground.sql-playground', [
            'dataset' => $dataset,
            'initialSql' => $initialSql,
            'schemaTables' => $dataset?->schema_preview_json ?? [],
        ]);
    }
}
