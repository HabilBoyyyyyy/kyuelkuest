@props([
    'optionsRoute' => 'passkey.login-options',
    'submitRoute' => 'passkey.login',
    'label' => __('auth.passkey_button'),
    'loadingLabel' => __('auth.passkey_loading'),
    'separator' => __('auth.or_email'),
])

@assets
@vite('resources/js/passkeys.js')
@endassets

<div
    x-data="{
        supported: false,
        loading: false,
        error: null,
        updateSupport() {
            this.supported = Boolean(window.Passkeys?.isSupported());
        },
        init() {
            this.updateSupport();

            window.addEventListener('passkeys:ready', () => this.updateSupport(), { once: true });
        },
        async verify() {
            this.loading = true;
            this.error = null;
            try {
                const response = await window.Passkeys.verify({
                    routes: {
                        options: '{{ route($optionsRoute) }}',
                        submit: '{{ route($submitRoute) }}',
                    },
                });
                const target = response.redirect || '/dashboard';
                if (window.Livewire?.navigate) {
                    window.Livewire.navigate(target);
                } else {
                    window.location.assign(target);
                }
            } catch (e) {
                if (e.constructor?.name !== 'UserCancelledError') {
                    this.error = e.message;
                }
            } finally {
                this.loading = false;
            }
        },
    }"
>
    <template x-if="supported">
        <div class="space-y-5">
            <div class="grid gap-2">
                <button
                    type="button"
                    class="inline-flex h-12 w-full cursor-pointer items-center justify-center gap-2 rounded-md border border-border bg-bg px-4 text-[15px] font-semibold text-text transition-colors duration-100 hover:bg-surface-elevated active:translate-y-px disabled:cursor-not-allowed disabled:opacity-55"
                    x-on:click="verify()"
                    x-bind:disabled="loading"
                >
                    <svg class="h-4 w-4 shrink-0 text-secondary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4" />
                        <path d="M14 13.12c0 2.38 0 6.38-1 8.88" />
                        <path d="M17.29 21.02c.12-.6.43-2.3.5-3.02" />
                        <path d="M2 12a10 10 0 0 1 18-6" />
                        <path d="M2 16h.01" />
                        <path d="M21.8 16c.2-2 .131-5.354 0-6" />
                        <path d="M5 19.5C5.5 18 6 15 6 12a6 6 0 0 1 .34-2" />
                        <path d="M8.65 22c.21-.66.45-1.32.57-2" />
                        <path d="M9 6.8a6 6 0 0 1 9 5.2v2" />
                    </svg>
                    <span x-show="!loading">{{ $label }}</span>
                    <span x-show="loading" x-cloak>{{ $loadingLabel }}</span>
                </button>
                <p x-show="error" x-text="error" x-cloak class="text-left text-xs font-medium text-danger" role="alert"></p>
            </div>

            <div class="relative flex items-center gap-3">
                <div class="h-px flex-1 bg-border"></div>
                <span class="text-xs text-text-muted">
                    {{ $separator }}
                </span>
                <div class="h-px flex-1 bg-border"></div>
            </div>
        </div>
    </template>
</div>
