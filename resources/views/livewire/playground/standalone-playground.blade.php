<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 border-b border-border pb-5">
        <div class="space-y-1.5 max-w-[68ch]">
            <p class="section-label text-secondary" translate="no">SANDBOX / POSTGRESQL 17 (WASM)</p>
            <h1 class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight text-text">{{ __('playground.title') }}</h1>
            <p class="text-sm sm:text-base text-text-muted">{{ __('playground.subtitle') }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-2"
             role="group"
             aria-label="{{ __('playground.choose_dataset') }}">
            @foreach ($datasets as $ds)
                @php $isSelected = $activeDataset && $activeDataset->id === $ds->id; @endphp
                <button
                    type="button"
                    wire:click="selectDataset({{ $ds->id }})"
                    aria-pressed="{{ $isSelected ? 'true' : 'false' }}"
                    class="inline-flex min-h-[38px] items-center gap-1.5 rounded-xl border px-3.5 py-1.5 text-xs font-semibold transition-colors duration-150 cursor-pointer {{ $isSelected ? 'border-primary bg-primary text-on-primary shadow-[0_2px_0_var(--color-primary-hover)]' : 'border-border bg-surface text-text-muted hover:border-primary hover:text-text' }}"
                >
                    @if ($isSelected)
                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                    @endif
                    <span>{{ $ds->name }}</span>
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
