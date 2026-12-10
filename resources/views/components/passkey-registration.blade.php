@assets
@vite('resources/js/passkeys.js')
@endassets

<div
    x-data="{
        supported: false,
        showForm: false,
        name: '',
        loading: false,
        error: null,
        updateSupport() {
            this.supported = Boolean(window.Passkeys?.isSupported());
        },
        getDefaultPasskeyName() {
            const ua = navigator.userAgent;

            const browser = [
                { pattern: /Edg|Edge/, name: 'Edge' },
                { pattern: /OPR|Opera|OPiOS/, name: 'Opera' },
                { pattern: /Firefox|FxiOS/, name: 'Firefox' },
                { pattern: /Chrome|CriOS/, name: 'Chrome' },
                { pattern: /Safari/, name: 'Safari' },
            ].find(({ pattern }) => pattern.test(ua))?.name;

            const os = [
                { pattern: /iPhone/, name: 'iPhone' },
                { pattern: /iPad|Macintosh(?=.*Mobile)/, name: 'iPad' },
                { pattern: /Android/, name: 'Android' },
                { pattern: /Mac/, name: 'Mac' },
                { pattern: /Windows/, name: 'Windows' },
            ].find(({ pattern }) => pattern.test(ua))?.name;

            return [browser, os].filter(Boolean).join(' on ') || '';
        },
        init() {
            this.name = this.getDefaultPasskeyName();
            this.updateSupport();

            window.addEventListener('passkeys:ready', () => this.updateSupport(), { once: true });
        },
        async register() {
            if (!this.name.trim()) return;

            this.loading = true;
            this.error = null;

            try {
                await window.Passkeys.register({ name: this.name });
                this.name = '';
                this.showForm = false;
                await $wire.loadPasskeys();
            } catch (e) {
                if (e.constructor?.name !== 'UserCancelledError') {
                    this.error = e.message;
                }
            } finally {
                this.loading = false;
            }
        },
        cancel() {
            this.showForm = false;
            this.name = '';
            this.error = null;
        },
    }"
>
    <template x-if="!supported">
        <p class="text-xs text-text-muted">{{ __('settings.passkeys_unsupported') }}</p>
    </template>

    <template x-if="supported && !showForm">
        <div>
            <button type="button"
                    x-on:click="showForm = true"
                    class="btn-game inline-flex min-h-[40px] items-center gap-1.5 rounded-xl bg-primary px-4 py-2 text-xs font-bold text-on-primary shadow-[0_2px_0_var(--color-primary-hover)] hover:bg-primary-hover cursor-pointer">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                <span>{{ __('settings.add_passkey') }}</span>
            </button>
        </div>
    </template>

    <template x-if="supported && showForm">
        <div class="space-y-3 rounded-xl border border-border bg-bg p-4">
            <label class="block space-y-1.5">
                <span class="text-xs font-semibold text-text">{{ __('settings.passkey_name') }}</span>
                <input type="text"
                       x-model="name"
                       placeholder="{{ __('settings.passkey_placeholder') }}"
                       x-on:keydown.enter.prevent="register()"
                       x-ref="passkeyNameInput"
                       x-init="$nextTick(() => $refs.passkeyNameInput?.focus())"
                       class="w-full min-h-[40px] rounded-xl border border-border bg-surface px-3 py-2 text-sm text-text focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/25" />
            </label>
            <p class="text-xs text-text-muted">{{ __('settings.passkey_name_help') }}</p>

            <p x-show="error" x-text="error" x-cloak class="text-xs font-semibold text-danger"></p>

            <div class="flex items-center gap-2">
                <button type="button"
                        x-on:click="register()"
                        x-bind:disabled="loading || !name.trim()"
                        class="min-h-[38px] rounded-xl bg-primary px-4 py-1.5 text-xs font-bold text-on-primary hover:bg-primary-hover disabled:opacity-50 cursor-pointer">
                    <span x-show="!loading">{{ __('settings.register_passkey') }}</span>
                    <span x-show="loading" x-cloak>{{ __('settings.registering') }}</span>
                </button>
                <button type="button"
                        x-on:click="cancel()"
                        class="min-h-[38px] rounded-xl border border-border bg-surface px-4 py-1.5 text-xs font-semibold text-text-muted hover:text-text cursor-pointer">
                    {{ __('settings.cancel') }}
                </button>
            </div>
        </div>
    </template>
</div>
