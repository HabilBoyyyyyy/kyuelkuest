<section class="w-full space-y-6">
    @include('partials.settings-heading')

    <x-settings.layout>
        {{-- Card 1: Animated SVG Security Shield & Readiness Meter --}}
        <section class="rounded-2xl border border-border bg-surface p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
            <div class="flex items-center gap-4 min-w-0">
                <svg viewBox="0 0 84 84" class="h-20 w-20 shrink-0 select-none" aria-hidden="true">
                    <circle cx="42" cy="42" r="34" fill="var(--color-bg)" stroke="var(--color-border)" stroke-width="5.5" />
                    <circle cx="42" cy="42" r="34"
                            fill="none"
                            stroke="{{ $shieldLevel === 'strong' ? 'var(--color-success)' : ($shieldLevel === 'good' ? 'var(--color-secondary)' : 'var(--color-warning)') }}"
                            stroke-width="5.5"
                            stroke-linecap="round"
                            stroke-dasharray="{{ $ringCircumference }}"
                            stroke-dashoffset="{{ $ringOffset }}"
                            transform="rotate(-90 42 42)"
                            class="svg-ring-progress" />
                    <path d="M42 26l12 5v9c0 8.2-5.1 15.6-12 18-6.9-2.4-12-9.8-12-18v-9l12-5z"
                          fill="color-mix(in srgb, {{ $shieldLevel === 'strong' ? 'var(--color-success)' : ($shieldLevel === 'good' ? 'var(--color-secondary)' : 'var(--color-warning)') }} 18%, transparent)"
                          stroke="{{ $shieldLevel === 'strong' ? 'var(--color-success)' : ($shieldLevel === 'good' ? 'var(--color-secondary)' : 'var(--color-warning)') }}"
                          stroke-width="2"
                          stroke-linejoin="round" />
                </svg>

                <div class="space-y-1.5 min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="font-display text-lg font-extrabold text-text">{{ __('settings.shield_heading') }}</h2>
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $shieldLevel === 'strong' ? 'bg-success/15 text-success' : ($shieldLevel === 'good' ? 'bg-secondary/15 text-secondary' : 'bg-warning/15 text-warning') }}">
                            {{ __('settings.shield_' . $shieldLevel) }}
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm text-text-muted leading-relaxed">{{ __('settings.shield_hint') }}</p>
                    <div class="flex flex-wrap items-center gap-2 pt-0.5 text-xs">
                        <span class="rounded-md border border-border bg-bg px-2 py-0.5 font-medium text-text">{{ __('settings.shield_password_ok') }}</span>
                        @if ($canManageTwoFactor)
                            <span class="rounded-md border px-2 py-0.5 font-medium {{ $twoFactorEnabled ? 'border-success/35 bg-success/10 text-success' : 'border-border bg-bg text-text-muted' }}">
                                {{ $twoFactorEnabled ? __('settings.shield_2fa_on') : __('settings.shield_2fa_off') }}
                            </span>
                        @endif
                        @if ($canManagePasskeys)
                            <span class="rounded-md border px-2 py-0.5 font-mono font-semibold tabular-nums {{ $passkeyCount > 0 ? 'border-secondary/35 bg-secondary/10 text-secondary' : 'border-border bg-bg text-text-muted' }}">
                                {{ __('settings.shield_passkeys_count', ['count' => $passkeyCount]) }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- Card 2: Password Update with Live Client Strength Meter --}}
        <section class="rounded-2xl border border-border bg-surface p-5 sm:p-6 space-y-5"
                 x-data="{
                     showCur: false,
                     showNew: false,
                     showConf: false,
                     newPwd: '',
                     strengthScore() {
                         const p = this.newPwd || '';
                         if (!p.length) return 0;
                         let s = 0;
                         if (p.length >= 8) s++;
                         if (p.length >= 12) s++;
                         if (/[A-Z]/.test(p) && /[a-z]/.test(p)) s++;
                         if (/[0-9]/.test(p) || /[^A-Za-z0-9]/.test(p)) s++;
                         return Math.max(1, s);
                     }
                 }">
            <div class="space-y-1">
                <h2 class="font-display text-lg font-extrabold text-text">{{ __('settings.update_password_title') }}</h2>
                <p class="text-sm text-text-muted">{{ __('settings.update_password_subtitle') }}</p>
            </div>

            <form method="POST" wire:submit="updatePassword" class="space-y-4 max-w-xl">
                <label class="block space-y-1.5">
                    <span class="text-xs font-semibold text-text">{{ __('settings.current_password') }}</span>
                    <div class="relative">
                        <input :type="showCur ? 'text' : 'password'"
                               name="current_password"
                               wire:model="current_password"
                               required
                               autocomplete="current-password"
                               class="w-full min-h-[42px] rounded-xl border border-border bg-bg pl-3.5 pr-11 py-2 text-sm text-text focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/25" />
                        <button type="button" x-on:click="showCur = !showCur" aria-label="Toggle current password" class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-lg p-1.5 text-text-muted hover:text-text cursor-pointer">
                            <svg x-show="!showCur" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg x-show="showCur" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                        </button>
                    </div>
                    @error('current_password')
                        <p class="text-xs font-semibold text-danger">{{ $message }}</p>
                    @enderror
                </label>

                <label class="block space-y-1.5">
                    <span class="text-xs font-semibold text-text">{{ __('settings.new_password') }}</span>
                    <div class="relative">
                        <input :type="showNew ? 'text' : 'password'"
                               name="password"
                               wire:model="password"
                               x-model="newPwd"
                               required
                               autocomplete="new-password"
                               passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                               class="w-full min-h-[42px] rounded-xl border border-border bg-bg pl-3.5 pr-11 py-2 text-sm text-text focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/25" />
                        <button type="button" x-on:click="showNew = !showNew" aria-label="Toggle new password" class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-lg p-1.5 text-text-muted hover:text-text cursor-pointer">
                            <svg x-show="!showNew" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg x-show="showNew" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                        </button>
                    </div>
                    <div x-show="newPwd.length > 0" x-cloak class="space-y-1 pt-1">
                        <div class="grid grid-cols-4 gap-1.5" aria-hidden="true">
                            <template x-for="bar in [1, 2, 3, 4]" :key="bar">
                                <span class="h-1.5 rounded-full transition-colors"
                                      :class="strengthScore() >= bar ? (strengthScore() >= 4 ? 'bg-success' : (strengthScore() >= 3 ? 'bg-secondary' : 'bg-warning')) : 'bg-border'"></span>
                            </template>
                        </div>
                        <p class="text-xs text-text-muted">
                            {{ __('settings.strength_label') }}:
                            <span class="font-semibold"
                                  :class="strengthScore() >= 4 ? 'text-success' : (strengthScore() >= 3 ? 'text-secondary' : 'text-warning')"
                                  x-text="[ '', @js(__('settings.strength_weak')), @js(__('settings.strength_fair')), @js(__('settings.strength_good')), @js(__('settings.strength_strong')) ][strengthScore()]"></span>
                        </p>
                    </div>
                    @error('password')
                        <p class="text-xs font-semibold text-danger">{{ $message }}</p>
                    @enderror
                </label>

                <label class="block space-y-1.5">
                    <span class="text-xs font-semibold text-text">{{ __('settings.confirm_password') }}</span>
                    <div class="relative">
                        <input :type="showConf ? 'text' : 'password'"
                               name="password_confirmation"
                               wire:model="password_confirmation"
                               required
                               autocomplete="new-password"
                               passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                               class="w-full min-h-[42px] rounded-xl border border-border bg-bg pl-3.5 pr-11 py-2 text-sm text-text focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/25" />
                        <button type="button" x-on:click="showConf = !showConf" aria-label="Toggle password confirmation" class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-lg p-1.5 text-text-muted hover:text-text cursor-pointer">
                            <svg x-show="!showConf" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg x-show="showConf" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <p class="text-xs font-semibold text-danger">{{ $message }}</p>
                    @enderror
                </label>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <button type="submit"
                            data-test="update-password-button"
                            wire:loading.attr="disabled"
                            class="btn-game inline-flex min-h-[42px] items-center rounded-xl bg-primary px-5 py-2 text-xs font-bold text-on-primary shadow-[0_2px_0_var(--color-primary-hover)] hover:bg-primary-hover disabled:opacity-60 cursor-pointer">
                        {{ __('settings.save_password') }}
                    </button>

                    @if ($passwordSavedMessage)
                        <span role="status" class="inline-flex items-center gap-1.5 rounded-full bg-success/15 px-3 py-1 text-xs font-semibold text-success">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                            {{ $passwordSavedMessage }}
                        </span>
                    @endif
                </div>
            </form>
        </section>

        {{-- Card 3: Two-Factor Authentication --}}
        @if ($canManageTwoFactor)
            <section class="rounded-2xl border border-border bg-surface p-5 sm:p-6 space-y-5">
                <div class="space-y-1">
                    <h2 class="font-display text-lg font-extrabold text-text">{{ __('settings.two_factor_title') }}</h2>
                    <p class="text-sm text-text-muted">{{ __('settings.two_factor_subtitle') }}</p>
                </div>

                @if ($twoFactorEnabled)
                    <div class="space-y-4">
                        <p class="text-sm text-text leading-relaxed">{{ __('settings.two_factor_enabled_desc') }}</p>

                        <div>
                            <button type="button"
                                    wire:click="disable"
                                    class="inline-flex min-h-[40px] items-center rounded-xl bg-danger px-4 py-2 text-xs font-bold text-on-primary hover:opacity-90 cursor-pointer">
                                {{ __('settings.disable_2fa') }}
                            </button>
                        </div>

                        <livewire:settings.two-factor.recovery-codes :$requiresConfirmation />
                    </div>
                @else
                    <div class="space-y-4">
                        <p class="text-sm text-text-muted leading-relaxed">{{ __('settings.two_factor_disabled_desc') }}</p>

                        <button type="button"
                                wire:click="enable"
                                class="btn-game inline-flex min-h-[40px] items-center rounded-xl bg-primary px-4 py-2 text-xs font-bold text-on-primary shadow-[0_2px_0_var(--color-primary-hover)] hover:bg-primary-hover cursor-pointer">
                            {{ __('settings.enable_2fa') }}
                        </button>
                    </div>
                @endif
            </section>
        @endif

        {{-- Card 4: Passkeys --}}
        @if ($canManagePasskeys)
            <section class="rounded-2xl border border-border bg-surface p-5 sm:p-6 space-y-5">
                <div class="space-y-1">
                    <h2 class="font-display text-lg font-extrabold text-text">{{ __('settings.passkeys_title') }}</h2>
                    <p class="text-sm text-text-muted">{{ __('settings.passkeys_subtitle') }}</p>
                </div>

                <div class="space-y-4">
                    <div class="rounded-xl border border-border bg-bg overflow-hidden">
                        @forelse ($passkeys as $passkey)
                            <div class="flex items-center justify-between gap-3 p-4 {{ ! $loop->last ? 'border-b border-border' : '' }}">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-surface border border-border text-text-muted" aria-hidden="true">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>
                                    </span>
                                    <div class="min-w-0 space-y-0.5">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="text-sm font-bold text-text truncate">{{ $passkey['name'] }}</p>
                                            @if ($passkey['authenticator'])
                                                <span class="rounded-md border border-border bg-surface px-2 py-0.5 text-xs font-medium text-text-muted">{{ $passkey['authenticator'] }}</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-text-muted">
                                            {{ __('settings.added_time', ['time' => $passkey['created_at_diff']]) }}
                                            @if ($passkey['last_used_at_diff'])
                                                / {{ __('settings.last_used_time', ['time' => $passkey['last_used_at_diff']]) }}
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <button type="button"
                                        wire:click="confirmDelete({{ $passkey['id'] }})"
                                        aria-label="{{ __('settings.remove_passkey') }}"
                                        class="rounded-xl p-2 text-danger hover:bg-danger/10 transition-colors cursor-pointer">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                </button>
                            </div>
                        @empty
                            <div class="p-6 text-center space-y-2">
                                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-surface border border-border text-text-muted" aria-hidden="true">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>
                                </span>
                                <p class="text-sm font-bold text-text">{{ __('settings.no_passkeys_title') }}</p>
                                <p class="text-xs text-text-muted">{{ __('settings.no_passkeys_subtitle') }}</p>
                            </div>
                        @endforelse
                    </div>

                    <x-passkey-registration />
                </div>
            </section>
        @endif
    </x-settings.layout>

    {{-- Accessible Alpine Modal: Two-Factor Setup --}}
    @if ($canManageTwoFactor)
        <div x-show="$wire.showModal"
             x-cloak
             x-on:keydown.escape.window="$wire.closeModal()"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/55 backdrop-blur-xs"
             role="dialog"
             aria-modal="true"
             aria-labelledby="two-factor-modal-title"
             x-on:click.self="$wire.closeModal()">
            <div class="w-full max-w-md rounded-2xl border border-border bg-surface p-6 shadow-2xl space-y-5">
                <div class="text-center space-y-1.5">
                    <h3 id="two-factor-modal-title" class="font-display text-lg font-extrabold text-text">{{ $this->modalConfig['title'] }}</h3>
                    <p class="text-xs sm:text-sm text-text-muted leading-relaxed">{{ $this->modalConfig['description'] }}</p>
                </div>

                @if ($showVerificationStep)
                    <div class="space-y-4">
                        <label class="block space-y-1.5 text-center">
                            <span class="text-xs font-semibold text-text">{{ __('settings.otp_label') }}</span>
                            <input type="text"
                                   name="code"
                                   wire:model="code"
                                   inputmode="numeric"
                                   maxlength="6"
                                   autocomplete="one-time-code"
                                   autofocus
                                   class="w-full min-h-[44px] text-center tracking-[0.4em] font-mono text-lg font-bold rounded-xl border border-border bg-bg px-3.5 py-2 text-text focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/25" />
                            @error('code')
                                <p class="text-xs font-semibold text-danger">{{ $message }}</p>
                            @enderror
                        </label>

                        <div class="flex items-center gap-3">
                            <button type="button"
                                    wire:click="resetVerification"
                                    class="flex-1 min-h-[40px] rounded-xl border border-border bg-bg px-4 py-2 text-xs font-semibold text-text hover:border-primary cursor-pointer">
                                {{ __('settings.back') }}
                            </button>
                            <button type="button"
                                    wire:click="confirmTwoFactor"
                                    x-bind:disabled="$wire.code.length < 6"
                                    class="flex-1 min-h-[40px] rounded-xl bg-primary px-4 py-2 text-xs font-bold text-on-primary hover:bg-primary-hover disabled:opacity-50 cursor-pointer">
                                {{ __('settings.confirm') }}
                            </button>
                        </div>
                    </div>
                @else
                    @error('setupData')
                        <div class="rounded-xl border border-danger/35 bg-danger/[0.08] p-3 text-xs font-semibold text-danger">{{ $message }}</div>
                    @enderror

                    <div class="flex justify-center">
                        <div class="rounded-2xl border border-border bg-white p-4">
                            @empty($qrCodeSvg)
                                <div class="h-44 w-44 skeleton"></div>
                            @else
                                {!! $qrCodeSvg !!}
                            @endempty
                        </div>
                    </div>

                    <button type="button"
                            @if ($errors->has('setupData')) disabled @endif
                            wire:click="showVerificationIfNecessary"
                            class="w-full min-h-[42px] rounded-xl bg-primary px-4 py-2 text-xs font-bold text-on-primary hover:bg-primary-hover disabled:opacity-50 cursor-pointer">
                        {{ $this->modalConfig['buttonText'] }}
                    </button>

                    @if ($manualSetupKey)
                        <div class="space-y-2"
                             x-data="{
                                 copied: false,
                                 async copyKey() {
                                     if (!navigator.clipboard) return;
                                     await navigator.clipboard.writeText(@js($manualSetupKey));
                                     this.copied = true;
                                     setTimeout(() => this.copied = false, 1500);
                                 }
                             }">
                            <p class="text-center text-xs text-text-muted">{{ __('settings.manual_key_or') }}</p>
                            <div class="flex items-stretch rounded-xl border border-border bg-bg overflow-hidden">
                                <input type="text" readonly value="{{ $manualSetupKey }}" class="flex-1 min-w-0 bg-transparent px-3 py-2 font-mono text-xs text-text outline-none" translate="no" />
                                <button type="button" x-on:click="copyKey()" class="border-l border-border px-3 text-xs font-semibold text-primary hover:bg-surface cursor-pointer">
                                    <span x-text="copied ? @js(__('settings.copied')) : 'Copy'"></span>
                                </button>
                            </div>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    @endif

    {{-- Accessible Alpine Modal: Confirm Passkey Removal --}}
    @if ($canManagePasskeys)
        <div x-show="$wire.showDeleteModal"
             x-cloak
             x-on:keydown.escape.window="$wire.closeDeleteModal()"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/55 backdrop-blur-xs"
             role="dialog"
             aria-modal="true"
             aria-labelledby="delete-passkey-modal-title"
             x-on:click.self="$wire.closeDeleteModal()">
            <div class="w-full max-w-md rounded-2xl border border-border bg-surface p-6 shadow-2xl space-y-5">
                <div class="space-y-2">
                    <h3 id="delete-passkey-modal-title" class="font-display text-lg font-extrabold text-text">{{ __('settings.remove_passkey') }}</h3>
                    <p class="text-sm text-text-muted leading-relaxed">
                        {{ __('settings.remove_passkey_confirm', ['name' => $deletingPasskeyName]) }}
                    </p>
                </div>

                <div class="flex items-center justify-end gap-2.5">
                    <button type="button"
                            wire:click="closeDeleteModal"
                            class="min-h-[40px] rounded-xl border border-border bg-bg px-4 py-2 text-xs font-semibold text-text hover:border-primary cursor-pointer">
                        {{ __('settings.cancel') }}
                    </button>
                    <button type="button"
                            wire:click="deletePasskey"
                            class="min-h-[40px] rounded-xl bg-danger px-4 py-2 text-xs font-bold text-on-primary hover:opacity-90 cursor-pointer">
                        {{ __('settings.remove_passkey') }}
                    </button>
                </div>
            </div>
        </div>
    @endif
</section>
