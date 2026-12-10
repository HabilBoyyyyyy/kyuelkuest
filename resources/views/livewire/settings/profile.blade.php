<section class="w-full space-y-6">
    @include('partials.settings-heading')

    <x-settings.layout>
        {{-- Card 1: Learner Identity, Animated SVG XP Ring & Earned Badges --}}
        <section class="rounded-2xl border border-border bg-surface p-5 sm:p-6 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5">
                <div class="flex items-center gap-4 min-w-0">
                    <div class="relative shrink-0">
                        <svg viewBox="0 0 88 88" class="h-20 w-20 select-none" aria-hidden="true">
                            <circle cx="44" cy="44" r="36" fill="var(--color-bg)" stroke="var(--color-border)" stroke-width="5.5" />
                            <circle cx="44" cy="44" r="36"
                                    fill="none"
                                    stroke="var(--color-primary)"
                                    stroke-width="5.5"
                                    stroke-linecap="round"
                                    stroke-dasharray="{{ $ringCircumference }}"
                                    stroke-dashoffset="{{ $ringOffset }}"
                                    transform="rotate(-90 44 44)"
                                    class="svg-ring-progress" />
                            <text x="44" y="49" text-anchor="middle" font-size="20" font-weight="800" fill="var(--color-text)">{{ $initials }}</text>
                        </svg>
                    </div>

                    <div class="min-w-0 space-y-1">
                        <h2 class="font-display text-xl font-extrabold text-text truncate">{{ $user->name }}</h2>
                        <p class="text-sm text-text-muted truncate">{{ $user->email }}</p>
                        <div class="flex flex-wrap items-center gap-2 pt-0.5 text-xs">
                            <span class="rounded-full border border-border bg-bg px-2.5 py-0.5 font-medium text-text-muted">
                                {{ __('settings.member_since', ['date' => $memberSince]) }}
                            </span>
                            <span class="rounded-full border border-xp/30 bg-xp/10 px-2.5 py-0.5 font-mono font-bold text-xp tabular-nums">
                                {{ __('settings.xp_to_next', ['xp' => $xpRemaining]) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Real Progress Metrics Grid --}}
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                <div class="rounded-xl border border-border bg-bg px-3.5 py-3 space-y-0.5">
                    <span class="text-xs font-medium text-text-muted">{{ __('settings.stat_xp') }}</span>
                    <p class="font-mono text-base font-extrabold text-xp tabular-nums">{{ number_format($stats['xpTotal']) }}</p>
                </div>
                <div class="rounded-xl border border-border bg-bg px-3.5 py-3 space-y-0.5">
                    <span class="text-xs font-medium text-text-muted">{{ __('settings.stat_streak') }}</span>
                    <p class="font-mono text-base font-extrabold text-primary tabular-nums">{{ $stats['currentStreak'] }}d</p>
                    <p class="text-xs text-text-muted tabular-nums">{{ __('settings.stat_best_streak', ['count' => $stats['longestStreak']]) }}</p>
                </div>
                <div class="rounded-xl border border-border bg-bg px-3.5 py-3 space-y-0.5">
                    <span class="text-xs font-medium text-text-muted">{{ __('settings.stat_lessons') }}</span>
                    <p class="font-mono text-base font-extrabold text-secondary tabular-nums">{{ $stats['lessonsCompleted'] }}</p>
                </div>
                <div class="rounded-xl border border-border bg-bg px-3.5 py-3 space-y-0.5">
                    <span class="text-xs font-medium text-text-muted">{{ __('settings.stat_exercises') }}</span>
                    <p class="font-mono text-base font-extrabold text-text tabular-nums">{{ $stats['exercisesSolved'] }}</p>
                </div>
                <div class="rounded-xl border border-border bg-bg px-3.5 py-3 space-y-0.5 col-span-2 sm:col-span-1">
                    <span class="text-xs font-medium text-text-muted">{{ __('settings.stat_cases') }}</span>
                    <p class="font-mono text-base font-extrabold text-game tabular-nums">{{ $stats['casesSolved'] }}</p>
                </div>
            </div>

            {{-- Earned Badges Shelf --}}
            <div class="border-t border-border pt-5 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="font-display text-sm font-bold text-text">{{ __('settings.badges_heading') }}</h3>
                    <span class="rounded-full bg-xp/15 px-2.5 py-0.5 font-mono text-xs font-bold text-xp tabular-nums">
                        {{ __('settings.badges_count', ['count' => count($badges)]) }}
                    </span>
                </div>

                @if (empty($badges))
                    <div class="rounded-xl border border-border/80 bg-bg p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <p class="text-xs text-text-muted leading-relaxed">{{ __('settings.badges_empty') }}</p>
                        <a href="{{ route('roadmap') }}"
                           class="shrink-0 inline-flex min-h-[36px] items-center gap-1.5 rounded-xl border border-border bg-surface px-3 py-1.5 text-xs font-semibold text-primary hover:border-primary transition-colors">
                            <span>{{ __('settings.badges_explore') }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach ($badges as $badge)
                            <div class="rounded-xl border border-xp/30 bg-bg p-3 flex items-start gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-xp/15 text-xp" aria-hidden="true">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15 9 22 9 16.5 14 18.5 21 12 17 5.5 21 7.5 14 2 9 9 9 12 2"/></svg>
                                </span>
                                <div class="min-w-0 space-y-0.5">
                                    <p class="text-xs font-bold text-text truncate">{{ $badge['name'] }}</p>
                                    <p class="text-xs text-text-muted leading-snug">{{ $badge['description'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- Card 2: Account Information Form --}}
        <section class="rounded-2xl border border-border bg-surface p-5 sm:p-6 space-y-5">
            <div class="space-y-1">
                <h2 class="font-display text-lg font-extrabold text-text">{{ __('settings.account_heading') }}</h2>
                <p class="text-sm text-text-muted">{{ __('settings.account_subheading') }}</p>
            </div>

            <form wire:submit="updateProfileInformation" class="space-y-4 max-w-xl">
                <label class="block space-y-1.5">
                    <span class="text-xs font-semibold text-text">{{ __('settings.name_label') }}</span>
                    <input type="text"
                           name="name"
                           wire:model="name"
                           required
                           autofocus
                           autocomplete="name"
                           class="w-full min-h-[42px] rounded-xl border border-border bg-bg px-3.5 py-2 text-sm text-text focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/25" />
                    @error('name')
                        <p class="text-xs font-semibold text-danger">{{ $message }}</p>
                    @enderror
                </label>

                <div class="space-y-2">
                    <label class="block space-y-1.5">
                        <span class="text-xs font-semibold text-text">{{ __('settings.email_label') }}</span>
                        <input type="email"
                               name="email"
                               wire:model="email"
                               required
                               autocomplete="email"
                               class="w-full min-h-[42px] rounded-xl border border-border bg-bg px-3.5 py-2 text-sm text-text focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/25" />
                        @error('email')
                            <p class="text-xs font-semibold text-danger">{{ $message }}</p>
                        @enderror
                    </label>

                    @if ($this->hasUnverifiedEmail)
                        <div class="rounded-xl border border-warning/40 bg-warning/[0.07] p-3 text-xs text-text space-y-1.5">
                            <p>{{ __('settings.unverified_email') }}</p>
                            <button type="button"
                                    wire:click.prevent="resendVerificationNotification"
                                    class="font-semibold text-primary underline hover:no-underline cursor-pointer">
                                {{ __('settings.resend_verification') }}
                            </button>
                            @if ($verificationSentMessage)
                                <p class="font-semibold text-success">{{ $verificationSentMessage }}</p>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <button type="submit"
                            wire:loading.attr="disabled"
                            class="btn-game inline-flex min-h-[42px] items-center rounded-xl bg-primary px-5 py-2 text-xs font-bold text-on-primary shadow-[0_2px_0_var(--color-primary-hover)] hover:bg-primary-hover disabled:opacity-60 cursor-pointer">
                        {{ __('settings.save_profile') }}
                    </button>

                    @if ($profileSavedMessage)
                        <span role="status" class="inline-flex items-center gap-1.5 rounded-full bg-success/15 px-3 py-1 text-xs font-semibold text-success">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                            {{ $profileSavedMessage }}
                        </span>
                    @endif
                </div>
            </form>
        </section>

        {{-- Card 3: Learning Preferences --}}
        <section class="rounded-2xl border border-border bg-surface p-5 sm:p-6 space-y-5">
            <div class="space-y-1">
                <h2 class="font-display text-lg font-extrabold text-text">{{ __('settings.preferences_heading') }}</h2>
                <p class="text-sm text-text-muted">{{ __('settings.preferences_subheading') }}</p>
            </div>

            <form wire:submit="updateLearningPreferences" class="space-y-5 max-w-xl">
                <div class="space-y-2">
                    <span class="block text-xs font-semibold text-text">{{ __('settings.language_label') }}</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="flex items-start gap-3 rounded-xl border p-3.5 cursor-pointer transition-colors {{ $preferred_locale === 'en' ? 'border-primary bg-primary/[0.06]' : 'border-border bg-bg hover:border-primary/50' }}">
                            <input type="radio" name="preferred_locale" value="en" wire:model.live="preferred_locale" class="mt-0.5 accent-[var(--color-primary)]" />
                            <div class="space-y-0.5">
                                <span class="block text-sm font-bold text-text">English</span>
                                <span class="block text-xs text-text-muted">{{ __('settings.language_en_desc') }}</span>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 rounded-xl border p-3.5 cursor-pointer transition-colors {{ $preferred_locale === 'id' ? 'border-primary bg-primary/[0.06]' : 'border-border bg-bg hover:border-primary/50' }}">
                            <input type="radio" name="preferred_locale" value="id" wire:model.live="preferred_locale" class="mt-0.5 accent-[var(--color-primary)]" />
                            <div class="space-y-0.5">
                                <span class="block text-sm font-bold text-text">Bahasa Indonesia</span>
                                <span class="block text-xs text-text-muted">{{ __('settings.language_id_desc') }}</span>
                            </div>
                        </label>
                    </div>
                </div>

                <label class="flex items-center justify-between gap-4 rounded-xl border border-border bg-bg p-4 cursor-pointer">
                    <div class="space-y-0.5">
                        <span class="block text-sm font-bold text-text">{{ __('settings.leaderboard_label') }}</span>
                        <span class="block text-xs text-text-muted leading-relaxed">{{ __('settings.leaderboard_desc') }}</span>
                    </div>
                    <input type="checkbox"
                           name="leaderboard_opt_in"
                           wire:model="leaderboard_opt_in"
                           class="h-5 w-5 shrink-0 rounded border-border accent-[var(--color-primary)] cursor-pointer" />
                </label>

                <div class="flex flex-wrap items-center gap-3">
                    <button type="submit"
                            wire:loading.attr="disabled"
                            class="inline-flex min-h-[42px] items-center rounded-xl border border-secondary bg-secondary px-5 py-2 text-xs font-bold text-on-secondary hover:opacity-90 disabled:opacity-60 transition-opacity cursor-pointer">
                        {{ __('settings.save_preferences') }}
                    </button>

                    @if ($preferencesSavedMessage)
                        <span role="status" class="inline-flex items-center gap-1.5 rounded-full bg-success/15 px-3 py-1 text-xs font-semibold text-success">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                            {{ $preferencesSavedMessage }}
                        </span>
                    @endif
                </div>
            </form>
        </section>

        {{-- Card 4: Danger Zone --}}
        @if ($this->showDeleteUser)
            <livewire:settings.delete-user-form />
        @endif
    </x-settings.layout>
</section>
