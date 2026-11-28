@props([
    'state' => 'available', // completed | active | available | locked
    'href' => '#',
    'title' => '',
    'xp' => 50,
])

@php
    $fillVar = match ($state) {
        'completed' => 'var(--color-success)',
        'active' => 'var(--color-primary)',
        'locked' => 'var(--color-surface-elevated)',
        default => 'var(--color-secondary)',
    };
    $lipVar = match ($state) {
        'completed' => '#145028',
        'active' => 'var(--color-primary-hover)',
        'locked' => 'var(--color-border)',
        default => '#074B51',
    };
    $iconColor = $state === 'locked' ? 'var(--color-text-muted)' : 'var(--color-on-primary)';
@endphp

<a href="{{ $href }}"
   class="group inline-flex items-center gap-4 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-xl p-2 transition hover:-translate-y-0.5">
    <div class="relative shrink-0">
        @if ($state === 'active')
            <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-primary px-2.5 py-0.5 font-mono text-[10px] font-bold tracking-wider text-on-primary shadow">
                {{ __('curriculum.start_pill') }}
            </span>
        @endif

        <svg class="h-20 w-[72px]" viewBox="0 0 72 80" fill="none" aria-hidden="true">
            {{-- Tactile bottom shadow lip --}}
            <polygon points="36,8 68,24 68,58 36,74 4,58 4,24" fill="{{ $lipVar }}" />
            {{-- Top hexagon face --}}
            <polygon points="36,4 68,20 68,52 36,68 4,52 4,20" fill="{{ $fillVar }}" />
        </svg>

        <div class="pointer-events-none absolute inset-0 flex items-center justify-center pb-1.5" style="color: {{ $iconColor }}">
            @if ($state === 'completed')
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            @elseif ($state === 'locked')
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            @else
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
            @endif
        </div>
    </div>

    <div class="text-left space-y-1">
        <p class="font-display text-sm sm:text-base font-bold text-text group-hover:text-primary transition">
            {{ $title }}
        </p>
        <div class="flex items-center gap-2 font-mono text-xs text-text-muted">
            <span class="text-xp font-semibold">+{{ $xp }} XP</span>
            @if ($state === 'completed')
                <span class="text-success">&middot; {{ __('curriculum.completed') }}</span>
            @endif
        </div>
    </div>
</a>
