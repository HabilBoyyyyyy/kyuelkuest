<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="space-y-1 max-w-[68ch]">
            <p class="font-mono text-xs uppercase tracking-widest text-text-muted">01 &mdash; 05 / {{ __('nav.journey') }}</p>
            <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-text">{{ __('curriculum.roadmap_title') }}</h1>
            <p class="text-sm text-text-muted">{{ __('curriculum.roadmap_subtitle') }}</p>
        </div>

        <div class="inline-flex rounded-lg border border-border bg-surface p-1 self-start">
            <button type="button" wire:click="setViewMode('winding')"
                    class="rounded-md px-3.5 py-1.5 text-xs font-semibold transition cursor-pointer {{ $viewMode === 'winding' ? 'bg-primary text-on-primary' : 'text-text-muted hover:text-text' }}">
                {{ __('curriculum.view_winding') }}
            </button>
            <button type="button" wire:click="setViewMode('list')"
                    class="rounded-md px-3.5 py-1.5 text-xs font-semibold transition cursor-pointer {{ $viewMode === 'list' ? 'bg-primary text-on-primary' : 'text-text-muted hover:text-text' }}">
                {{ __('curriculum.view_list') }}
            </button>
        </div>
    </div>

    @foreach ($levels as $level)
        <section class="rounded-xl border border-border bg-surface p-6 space-y-6 {{ $level['is_published'] ? '' : 'opacity-65' }}">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border pb-4">
                <div class="space-y-1">
                    <span class="font-mono text-xs font-semibold text-secondary">LEVEL {{ $level['order'] }} / 05</span>
                    <h2 class="font-display text-xl font-bold text-text">{{ $level['title'] }}</h2>
                    <p class="text-sm text-text-muted max-w-[68ch]">{{ $level['description'] }}</p>
                </div>

                @if (! $level['is_published'])
                    <span class="rounded-full bg-surface-elevated px-3 py-1 font-mono text-xs font-semibold text-text-muted">
                        {{ __('curriculum.coming_soon') }}
                    </span>
                @endif
            </div>

            @if ($level['is_published'])
                @foreach ($level['modules'] as $module)
                    <div class="space-y-4">
                        <div class="space-y-0.5">
                            <h3 class="font-display text-base font-bold text-text">{{ $module['title'] }}</h3>
                            <p class="text-xs text-text-muted">{{ $module['description'] }}</p>
                        </div>

                        @if ($viewMode === 'winding')
                            <div class="flex flex-col items-start sm:items-center gap-3 py-2">
                                @foreach ($module['lessons'] as $idx => $lesson)
                                    @php $offsetClass = $idx % 2 === 0 ? 'sm:-translate-x-16' : 'sm:translate-x-16'; @endphp
                                    <div class="transition {{ $offsetClass }}">
                                        <x-journey-node
                                            :state="$lesson['state']"
                                            :href="route('lessons.show', $lesson['slug'])"
                                            :title="str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) . '. ' . $lesson['title']"
                                            :xp="$lesson['xp_reward']"
                                        />
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="divide-y divide-border rounded-lg border border-border bg-bg">
                                @foreach ($module['lessons'] as $idx => $lesson)
                                    <a href="{{ route('lessons.show', $lesson['slug']) }}"
                                       class="flex items-center justify-between gap-4 px-4 py-3.5 hover:bg-surface-elevated transition">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <span class="font-mono text-xs font-semibold text-text-muted">
                                                {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                            </span>
                                            <span class="font-medium text-sm text-text truncate">{{ $lesson['title'] }}</span>
                                        </div>
                                        <div class="flex items-center gap-2 shrink-0">
                                            <span class="rounded-full bg-surface-elevated px-2.5 py-0.5 font-mono text-[11px] text-xp font-semibold">+{{ $lesson['xp_reward'] }} XP</span>
                                            @if ($lesson['state'] === 'completed')
                                                <span class="rounded-full bg-success px-2.5 py-0.5 text-[11px] font-semibold text-on-primary">{{ __('curriculum.completed') }}</span>
                                            @endif
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            @endif
        </section>
    @endforeach
</div>
