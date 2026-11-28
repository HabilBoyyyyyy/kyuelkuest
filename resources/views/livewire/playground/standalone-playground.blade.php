<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="space-y-1 max-w-[68ch]">
            <p class="font-mono text-xs uppercase tracking-widest text-text-muted">SANDBOX / POSTGRESQL (WASM)</p>
            <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-text">{{ __('playground.title') }}</h1>
            <p class="text-sm text-text-muted">{{ __('playground.subtitle') }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @foreach ($datasets as $ds)
                <button
                    type="button"
                    wire:click="selectDataset({{ $ds->id }})"
                    class="rounded-lg border px-3 py-1.5 text-xs font-semibold transition cursor-pointer {{ $activeDataset && $activeDataset->id === $ds->id ? 'border-primary bg-primary text-on-primary' : 'border-border bg-surface text-text-muted hover:text-text' }}"
                >
                    {{ $ds->name }}
                </button>
            @endforeach
        </div>
    </div>

    @if ($activeDataset)
        <livewire:playground.sql-playground
            :dataset-id="$activeDataset->id"
            :key="'standalone-ds-' . $activeDataset->id"
        />
    @endif
</div>
