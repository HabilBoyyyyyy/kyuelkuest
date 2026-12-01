@props([
    'state' => 'available', // completed | active | available | locked
    'href' => '#',
    'title' => '',
    'xp' => 50,
    'stagger' => 0,
])

@php
    $circleColors = match ($state) {
        'completed' => 'bg-success text-on-primary shadow-[0_3px_0_color-mix(in_srgb,var(--color-success)_68%,#000000)]',
        'active' => 'bg-primary text-on-primary shadow-[0_4px_0_var(--color-primary-hover)]',
        'locked' => 'bg-surface-elevated text-text-muted border-2 border-border',
        default => 'bg-secondary text-on-secondary shadow-[0_3px_0_color-mix(in_srgb,var(--color-secondary)_68%,#000000)]',
    };
    $stateLabel = match ($state) {
        'completed' => __('curriculum.completed'),
        'active' => __('curriculum.active'),
        'locked' => __('curriculum.locked'),
        default => __('curriculum.available'),
    };
    $cardClass = $state === 'active'
        ? 'border-primary/50 bg-primary/[0.06] shadow-sm'
        : 'border-border/80 bg-bg hover:border-primary/60';
@endphp

<a href="{{ $href }}"
   style="--stagger: {{ (int) $stagger }}"
   class="animate-stagger group flex sm:inline-flex min-h-[72px] items-center gap-4 rounded-2xl border px-4 py-3.5 transition-[transform,border-color,background-color] duration-150 hover:-translate-y-0.5 focus-visible:ring-2 focus-visible:ring-primary {{ $cardClass }}">
    <div class="relative shrink-0">
        @if ($state === 'active')
            <span class="absolute -top-3.5 left-1/2 -translate-x-1/2 z-10 rounded-full bg-primary px-2.5 py-0.5 font-mono text-xs font-bold tracking-wider text-on-primary shadow-sm whitespace-nowrap">
                {{ __('curriculum.start_pill') }}
            </span>
        @endif

        <span class="journey-circle {{ $circleColors }}" data-state="{{ $state }}" aria-hidden="true">
            @if ($state === 'completed')
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            @elseif ($state === 'locked')
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            @else
                <svg class="h-6 w-6 translate-x-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
            @endif
        </span>
    </div>

    <div class="text-left space-y-1.5 min-w-0 sm:max-w-[260px]">
        <p class="font-display text-sm sm:text-base font-extrabold text-text group-hover:text-primary transition-colors duration-150 leading-snug">
            {{ $title }}
        </p>
        <div class="flex flex-wrap items-center gap-2 font-mono text-xs text-text-muted tabular-nums">
            <span class="rounded-md bg-xp/15 px-2 py-0.5 text-xs text-xp font-bold">+{{ $xp }} XP</span>
            <span class="{{ $state === 'completed' ? 'text-success font-bold' : ($state === 'active' ? 'text-primary font-bold' : '') }}">
                {{ $stateLabel }}
            </span>
        </div>
    </div>
</a>
