<section class="rounded-2xl border border-danger/35 bg-danger/[0.04] p-5 sm:p-6 space-y-4"
         x-data="{ open: @js($errors->isNotEmpty()), showPwd: false }"
         x-on:keydown.escape.window="open = false">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1 max-w-[58ch]">
            <h2 class="font-display text-lg font-extrabold text-danger">{{ __('settings.delete_heading') }}</h2>
            <p class="text-sm text-text-muted">{{ __('settings.delete_subheading') }}</p>
        </div>

        <button type="button"
                x-on:click="open = true"
                class="shrink-0 inline-flex min-h-[42px] items-center rounded-xl bg-danger px-4 py-2 text-xs font-bold text-on-primary hover:opacity-90 transition-opacity cursor-pointer">
            {{ __('settings.delete_button') }}
        </button>
    </div>

    <div x-show="open"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/55 backdrop-blur-xs"
         role="dialog"
         aria-modal="true"
         aria-labelledby="delete-account-modal-title"
         x-on:click.self="open = false">
        <div class="w-full max-w-md rounded-2xl border border-border bg-surface p-6 shadow-2xl space-y-5">
            <div class="space-y-2">
                <h3 id="delete-account-modal-title" class="font-display text-lg font-extrabold text-text">{{ __('settings.delete_modal_title') }}</h3>
                <p class="text-sm text-text-muted leading-relaxed">{{ __('settings.delete_modal_body') }}</p>
            </div>

            <form method="POST" wire:submit="deleteUser" class="space-y-4">
                <label class="block space-y-1.5">
                    <span class="text-xs font-semibold text-text">{{ __('settings.delete_password_label') }}</span>
                    <div class="relative">
                        <input :type="showPwd ? 'text' : 'password'"
                               name="password"
                               wire:model="password"
                               required
                               class="w-full min-h-[42px] rounded-xl border border-border bg-bg pl-3.5 pr-11 py-2 text-sm text-text focus:border-danger focus:outline-none focus:ring-2 focus:ring-danger/25" />
                        <button type="button"
                                x-on:click="showPwd = !showPwd"
                                aria-label="Toggle password visibility"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-lg p-1.5 text-text-muted hover:text-text cursor-pointer">
                            <svg x-show="!showPwd" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg x-show="showPwd" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs font-semibold text-danger">{{ $message }}</p>
                    @enderror
                </label>

                <div class="flex items-center justify-end gap-2.5">
                    <button type="button"
                            x-on:click="open = false"
                            class="min-h-[40px] rounded-xl border border-border bg-bg px-4 py-2 text-xs font-semibold text-text hover:border-primary cursor-pointer">
                        {{ __('settings.cancel') }}
                    </button>
                    <button type="submit"
                            class="min-h-[40px] rounded-xl bg-danger px-4 py-2 text-xs font-bold text-on-primary hover:opacity-90 cursor-pointer">
                        {{ __('settings.delete_button') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
