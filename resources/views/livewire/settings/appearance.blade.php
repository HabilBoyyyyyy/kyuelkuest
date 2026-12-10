<section class="w-full space-y-6">
    @include('partials.settings-heading')

    <x-settings.layout>
        {{-- Card 1: Interactive 3-Mode Theme Studio synced with kyuelkuest-theme --}}
        <section class="rounded-2xl border border-border bg-surface p-5 sm:p-6 space-y-5"
                 x-data="{
                     mode: localStorage.getItem('kyuelkuest-theme') || 'system',
                     reducedMotion: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
                     selectTheme(nextMode) {
                         this.mode = nextMode;
                         const root = document.documentElement;
                         root.classList.add('theme-switching');

                         if (nextMode === 'system') {
                             localStorage.removeItem('kyuelkuest-theme');
                         } else {
                             localStorage.setItem('kyuelkuest-theme', nextMode);
                         }

                         const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                         const isDark = nextMode === 'dark' || (nextMode === 'system' && prefersDark);
                         if (isDark) {
                             root.setAttribute('data-theme', 'dark');
                         } else {
                             root.removeAttribute('data-theme');
                         }

                         const meta = document.getElementById('theme-color-meta');
                         if (meta) {
                             meta.setAttribute('content', isDark ? '#0e0e10' : '#f7f7f8');
                         }

                         window.dispatchEvent(new CustomEvent('kyuelkuest-theme-changed', {
                             detail: { isDark, mode: nextMode }
                         }));
                         requestAnimationFrame(() => requestAnimationFrame(() => root.classList.remove('theme-switching')));
                     }
                 }"
                 x-on:kyuelkuest-theme-changed.window="
                     if ($event.detail?.mode) {
                         mode = $event.detail.mode;
                     } else {
                         mode = $event.detail?.isDark ? 'dark' : 'light';
                     }
                 ">
            <div class="space-y-1">
                <h2 class="font-display text-lg font-extrabold text-text">{{ __('settings.appearance_heading') }}</h2>
                <p class="text-sm text-text-muted">{{ __('settings.appearance_subheading') }}</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4" role="radiogroup" aria-label="{{ __('settings.appearance_heading') }}">
                {{-- Light Mode Preview Card --}}
                <button type="button"
                        role="radio"
                        :aria-checked="(mode === 'light').toString()"
                        x-on:click="selectTheme('light')"
                        class="text-left rounded-2xl border p-4 space-y-3 transition-all cursor-pointer"
                        :class="mode === 'light' ? 'border-primary bg-primary/[0.06] ring-2 ring-primary/20' : 'border-border bg-bg hover:border-primary/60'">
                    <svg viewBox="0 0 180 96" class="w-full h-24 rounded-xl border border-border overflow-hidden select-none" aria-hidden="true">
                        <rect width="180" height="96" fill="#f7f7f8" />
                        <rect x="0" y="0" width="44" height="96" fill="#ffffff" />
                        <line x1="44" y1="0" x2="44" y2="96" stroke="#e4e4e7" stroke-width="1" />
                        <rect x="8" y="12" width="28" height="7" rx="3.5" fill="#10b981" />
                        <rect x="8" y="25" width="24" height="5" rx="2.5" fill="#d4d4d8" />
                        <rect x="8" y="35" width="26" height="5" rx="2.5" fill="#d4d4d8" />
                        <rect x="54" y="12" width="116" height="44" rx="7" fill="#ffffff" stroke="#e4e4e7" stroke-width="1" />
                        <rect x="62" y="21" width="46" height="6" rx="3" fill="#10b981" />
                        <rect x="62" y="32" width="84" height="5" rx="2.5" fill="#cbd5e1" />
                        <rect x="62" y="42" width="60" height="5" rx="2.5" fill="#06b6d4" />
                        <rect x="54" y="64" width="54" height="20" rx="6" fill="#ffffff" stroke="#e4e4e7" stroke-width="1" />
                        <rect x="116" y="64" width="54" height="20" rx="6" fill="#ffffff" stroke="#e4e4e7" stroke-width="1" />
                    </svg>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-display text-sm font-extrabold text-text">{{ __('settings.theme_light') }}</span>
                        <span x-show="mode === 'light'" x-cloak class="rounded-full bg-primary px-2 py-0.5 text-xs font-bold text-on-primary">{{ __('settings.theme_active') }}</span>
                    </div>
                    <p class="text-xs text-text-muted leading-relaxed">{{ __('settings.theme_light_desc') }}</p>
                </button>

                {{-- Dark Mode Preview Card --}}
                <button type="button"
                        role="radio"
                        :aria-checked="(mode === 'dark').toString()"
                        x-on:click="selectTheme('dark')"
                        class="text-left rounded-2xl border p-4 space-y-3 transition-all cursor-pointer"
                        :class="mode === 'dark' ? 'border-primary bg-primary/[0.06] ring-2 ring-primary/20' : 'border-border bg-bg hover:border-primary/60'">
                    <svg viewBox="0 0 180 96" class="w-full h-24 rounded-xl border border-border overflow-hidden select-none" aria-hidden="true">
                        <rect width="180" height="96" fill="#0e0e10" />
                        <rect x="0" y="0" width="44" height="96" fill="#18181b" />
                        <line x1="44" y1="0" x2="44" y2="96" stroke="#27272a" stroke-width="1" />
                        <rect x="8" y="12" width="28" height="7" rx="3.5" fill="#34d399" />
                        <rect x="8" y="25" width="24" height="5" rx="2.5" fill="#3f3f46" />
                        <rect x="8" y="35" width="26" height="5" rx="2.5" fill="#3f3f46" />
                        <rect x="54" y="12" width="116" height="44" rx="7" fill="#18181b" stroke="#27272a" stroke-width="1" />
                        <rect x="62" y="21" width="46" height="6" rx="3" fill="#34d399" />
                        <rect x="62" y="32" width="84" height="5" rx="2.5" fill="#52525b" />
                        <rect x="62" y="42" width="60" height="5" rx="2.5" fill="#22d3ee" />
                        <rect x="54" y="64" width="54" height="20" rx="6" fill="#18181b" stroke="#27272a" stroke-width="1" />
                        <rect x="116" y="64" width="54" height="20" rx="6" fill="#18181b" stroke="#27272a" stroke-width="1" />
                    </svg>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-display text-sm font-extrabold text-text">{{ __('settings.theme_dark') }}</span>
                        <span x-show="mode === 'dark'" x-cloak class="rounded-full bg-primary px-2 py-0.5 text-xs font-bold text-on-primary">{{ __('settings.theme_active') }}</span>
                    </div>
                    <p class="text-xs text-text-muted leading-relaxed">{{ __('settings.theme_dark_desc') }}</p>
                </button>

                {{-- System Auto Preview Card --}}
                <button type="button"
                        role="radio"
                        :aria-checked="(mode === 'system').toString()"
                        x-on:click="selectTheme('system')"
                        class="text-left rounded-2xl border p-4 space-y-3 transition-all cursor-pointer"
                        :class="mode === 'system' ? 'border-primary bg-primary/[0.06] ring-2 ring-primary/20' : 'border-border bg-bg hover:border-primary/60'">
                    <svg viewBox="0 0 180 96" class="w-full h-24 rounded-xl border border-border overflow-hidden select-none" aria-hidden="true">
                        <rect x="0" y="0" width="90" height="96" fill="#f7f7f8" />
                        <rect x="90" y="0" width="90" height="96" fill="#0e0e10" />
                        <line x1="90" y1="0" x2="90" y2="96" stroke="#10b981" stroke-width="1.5" />
                        <rect x="12" y="18" width="66" height="60" rx="7" fill="#ffffff" stroke="#e4e4e7" stroke-width="1" />
                        <rect x="20" y="28" width="38" height="6" rx="3" fill="#10b981" />
                        <rect x="20" y="40" width="48" height="5" rx="2.5" fill="#cbd5e1" />
                        <rect x="102" y="18" width="66" height="60" rx="7" fill="#18181b" stroke="#27272a" stroke-width="1" />
                        <rect x="110" y="28" width="38" height="6" rx="3" fill="#34d399" />
                        <rect x="110" y="40" width="48" height="5" rx="2.5" fill="#52525b" />
                    </svg>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-display text-sm font-extrabold text-text">{{ __('settings.theme_system') }}</span>
                        <span x-show="mode === 'system'" x-cloak class="rounded-full bg-primary px-2 py-0.5 text-xs font-bold text-on-primary">{{ __('settings.theme_active') }}</span>
                    </div>
                    <p class="text-xs text-text-muted leading-relaxed">{{ __('settings.theme_system_desc') }}</p>
                </button>
            </div>
        </section>

        {{-- Card 2: Interface Language Switcher --}}
        <section class="rounded-2xl border border-border bg-surface p-5 sm:p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="space-y-1">
                    <h2 class="font-display text-lg font-extrabold text-text">{{ __('settings.interface_language_heading') }}</h2>
                    <p class="text-sm text-text-muted">{{ __('settings.interface_language_subheading') }}</p>
                </div>

                @if ($localeSavedMessage)
                    <span role="status" class="inline-flex items-center gap-1.5 rounded-full bg-success/15 px-3 py-1 text-xs font-semibold text-success">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                        {{ $localeSavedMessage }}
                    </span>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-w-xl">
                <button type="button"
                        wire:click="setLocale('en')"
                        aria-pressed="{{ $preferred_locale === 'en' ? 'true' : 'false' }}"
                        class="text-left rounded-xl border p-4 flex items-center justify-between gap-3 transition-colors cursor-pointer {{ $preferred_locale === 'en' ? 'border-primary bg-primary/[0.06]' : 'border-border bg-bg hover:border-primary/60' }}">
                    <div class="space-y-0.5">
                        <p class="text-sm font-bold text-text">English</p>
                        <p class="text-xs text-text-muted">{{ __('settings.language_en_desc') }}</p>
                    </div>
                    @if ($preferred_locale === 'en')
                        <span class="rounded-full bg-primary px-2.5 py-0.5 text-xs font-bold text-on-primary">{{ __('settings.theme_active') }}</span>
                    @endif
                </button>

                <button type="button"
                        wire:click="setLocale('id')"
                        aria-pressed="{{ $preferred_locale === 'id' ? 'true' : 'false' }}"
                        class="text-left rounded-xl border p-4 flex items-center justify-between gap-3 transition-colors cursor-pointer {{ $preferred_locale === 'id' ? 'border-primary bg-primary/[0.06]' : 'border-border bg-bg hover:border-primary/60' }}">
                    <div class="space-y-0.5">
                        <p class="text-sm font-bold text-text">Bahasa Indonesia</p>
                        <p class="text-xs text-text-muted">{{ __('settings.language_id_desc') }}</p>
                    </div>
                    @if ($preferred_locale === 'id')
                        <span class="rounded-full bg-primary px-2.5 py-0.5 text-xs font-bold text-on-primary">{{ __('settings.theme_active') }}</span>
                    @endif
                </button>
            </div>
        </section>

        {{-- Card 3: Read-only OS Reduced Motion Indicator --}}
        <section class="rounded-2xl border border-border bg-surface p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                 x-data="{ reduced: window.matchMedia('(prefers-reduced-motion: reduce)').matches }">
            <div class="space-y-1">
                <h2 class="font-display text-base font-extrabold text-text">{{ __('settings.motion_heading') }}</h2>
                <p class="text-xs sm:text-sm text-text-muted">{{ __('settings.motion_subheading') }}</p>
            </div>
            <span class="shrink-0 inline-flex items-center gap-1.5 rounded-full border border-border bg-bg px-3 py-1 text-xs font-semibold text-text"
                  x-text="reduced ? @js(__('settings.motion_reduced')) : @js(__('settings.motion_standard'))"></span>
        </section>
    </x-settings.layout>
</section>
