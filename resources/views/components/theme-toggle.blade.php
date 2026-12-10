@props([
    'variant' => 'sidebar',
])

<button
    type="button"
    x-data="{
        isDark: document.documentElement.getAttribute('data-theme') === 'dark',
        toggle() {
            const root = document.documentElement;
            root.classList.add('theme-switching');
            const nextDark = !this.isDark;
            const next = nextDark ? 'dark' : 'light';
            root.setAttribute('data-theme', next);
            localStorage.setItem('kyuelkuest-theme', next);
            const meta = document.getElementById('theme-color-meta');
            if (meta) meta.setAttribute('content', nextDark ? '#0e0e10' : '#f7f7f8');
            window.dispatchEvent(new CustomEvent('kyuelkuest-theme-changed', { detail: { isDark: nextDark, mode: next } }));
            requestAnimationFrame(() => requestAnimationFrame(() => root.classList.remove('theme-switching')));
        }
    }"
    x-on:kyuelkuest-theme-changed.window="isDark = $event.detail.isDark"
    x-on:click="toggle()"
    :aria-pressed="isDark.toString()"
    title="{{ __('nav.switch_theme') }}"
    aria-label="{{ __('nav.switch_theme') }}"
    {{ $attributes->merge([
        'class' => $variant === 'header'
            ? 'min-h-[36px] min-w-[36px] inline-flex items-center justify-center rounded-xl border border-border bg-surface text-text hover:border-primary transition-colors duration-150 cursor-pointer'
            : 'min-h-[38px] lg:w-11 flex items-center justify-center rounded-xl border border-border bg-bg px-2.5 py-1.5 text-xs font-medium text-text hover:border-primary hover:bg-surface-elevated transition-colors duration-150 cursor-pointer',
    ]) }}
>
    <svg x-show="isDark" x-cloak class="h-4 w-4 text-xp" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
        <circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
    </svg>
    <svg x-show="!isDark" class="h-4 w-4 text-text" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
    </svg>
</button>
