@php
    $navLinks = [
        [
            'route' => 'profile.edit',
            'active' => request()->routeIs('profile.*'),
            'label' => __('settings.nav_profile'),
            'icon' => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        ],
        [
            'route' => 'appearance.edit',
            'active' => request()->routeIs('appearance.*'),
            'label' => __('settings.nav_appearance'),
            'icon' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>',
        ],
        [
            'route' => 'security.edit',
            'active' => request()->routeIs('security.*'),
            'label' => __('settings.nav_security'),
            'icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        ],
    ];
@endphp

<div class="grid grid-cols-1 lg:grid-cols-[240px_minmax(0,1fr)] gap-6 items-start">
    <aside class="rounded-2xl border border-border bg-surface p-2.5 lg:sticky lg:top-[4.5rem]">
        <nav class="grid grid-cols-3 lg:grid-cols-1 gap-1.5" aria-label="{{ __('settings.nav_label') }}">
            @foreach ($navLinks as $link)
                <a href="{{ route($link['route']) }}"
                   wire:navigate
                   aria-current="{{ $link['active'] ? 'page' : 'false' }}"
                   class="flex min-h-[42px] items-center justify-center lg:justify-start gap-2.5 rounded-xl px-3 py-2 text-xs sm:text-sm font-semibold transition-colors duration-150 {{ $link['active'] ? 'bg-primary text-on-primary shadow-[0_2px_0_var(--color-primary-hover)]' : 'text-text-muted hover:bg-bg hover:text-text' }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        {!! $link['icon'] !!}
                    </svg>
                    <span class="truncate">{{ $link['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </aside>

    <div class="min-w-0 space-y-6">
        @if (! empty($heading) || ! empty($subheading))
            <div class="space-y-1">
                @if (! empty($heading))
                    <h2 class="font-display text-xl font-extrabold text-text">{{ $heading }}</h2>
                @endif
                @if (! empty($subheading))
                    <p class="text-sm text-text-muted">{{ $subheading }}</p>
                @endif
            </div>
        @endif

        <div class="space-y-6">
            {{ $slot }}
        </div>
    </div>
</div>
