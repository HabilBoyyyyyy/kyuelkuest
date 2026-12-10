<div class="rounded-xl border border-border bg-bg p-4 sm:p-5 space-y-4"
     wire:cloak
     x-data="{
         showRecoveryCodes: false,
         copiedAll: false,
         async copyCodes(codes) {
             if (!navigator.clipboard || !codes.length) return;
             await navigator.clipboard.writeText(codes.join('\n'));
             this.copiedAll = true;
             setTimeout(() => this.copiedAll = false, 1600);
         },
         downloadCodes(codes) {
             if (!codes.length) return;
             const blob = new Blob([codes.join('\n') + '\n'], { type: 'text/plain;charset=utf-8' });
             const url = URL.createObjectURL(blob);
             const a = document.createElement('a');
             a.href = url;
             a.download = 'kyuelkuest-recovery-codes.txt';
             a.click();
             URL.revokeObjectURL(url);
         }
     }">
    <div class="space-y-1">
        <h3 class="font-display text-sm font-bold text-text">{{ __('settings.recovery_title') }}</h3>
        <p class="text-xs text-text-muted leading-relaxed">{{ __('settings.recovery_subtitle') }}</p>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        <button type="button"
                x-show="!showRecoveryCodes"
                wire:click="viewRecoveryCodes"
                x-on:click="showRecoveryCodes = true"
                aria-expanded="false"
                aria-controls="recovery-codes-section"
                class="min-h-[38px] rounded-xl bg-primary px-4 py-1.5 text-xs font-bold text-on-primary hover:bg-primary-hover cursor-pointer">
            {{ __('settings.view_recovery_codes') }}
        </button>

        <button type="button"
                x-show="showRecoveryCodes"
                x-cloak
                x-on:click="showRecoveryCodes = false"
                aria-expanded="true"
                aria-controls="recovery-codes-section"
                class="min-h-[38px] rounded-xl border border-border bg-surface px-4 py-1.5 text-xs font-semibold text-text hover:border-primary cursor-pointer">
            {{ __('settings.hide_recovery_codes') }}
        </button>

        @if (filled($recoveryCodes))
            <button type="button"
                    x-show="showRecoveryCodes"
                    x-cloak
                    wire:click="regenerateRecoveryCodes"
                    class="min-h-[38px] rounded-xl border border-border bg-surface px-3.5 py-1.5 text-xs font-semibold text-text hover:border-secondary cursor-pointer">
                {{ __('settings.regenerate_codes') }}
            </button>

            <button type="button"
                    x-show="showRecoveryCodes"
                    x-cloak
                    x-on:click="copyCodes(@js($recoveryCodes))"
                    class="min-h-[38px] rounded-xl border border-border bg-surface px-3.5 py-1.5 text-xs font-semibold text-text hover:border-primary cursor-pointer">
                <span x-text="copiedAll ? @js(__('settings.copied')) : @js(__('settings.copy_all'))"></span>
            </button>

            <button type="button"
                    x-show="showRecoveryCodes"
                    x-cloak
                    x-on:click="downloadCodes(@js($recoveryCodes))"
                    class="min-h-[38px] rounded-xl border border-border bg-surface px-3.5 py-1.5 text-xs font-semibold text-text hover:border-secondary cursor-pointer">
                {{ __('settings.download_txt') }}
            </button>
        @endif
    </div>

    <div x-show="showRecoveryCodes" x-cloak id="recovery-codes-section" class="space-y-3">
        @error('recoveryCodes')
            <div class="rounded-xl border border-danger/35 bg-danger/[0.08] p-3 text-xs font-semibold text-danger">{{ $message }}</div>
        @enderror

        @if (filled($recoveryCodes))
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 p-3.5 font-mono text-xs rounded-xl border border-border bg-surface"
                 role="list"
                 aria-label="{{ __('settings.recovery_title') }}">
                @foreach ($recoveryCodes as $code)
                    <div role="listitem" class="select-text text-text" translate="no">{{ $code }}</div>
                @endforeach
            </div>
            <p class="text-xs text-text-muted leading-relaxed">{{ __('settings.recovery_hint') }}</p>
        @endif
    </div>
</div>
