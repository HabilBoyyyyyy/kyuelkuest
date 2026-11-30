<x-layouts::auth :title="__('auth.two_factor_title')" stage="security">
    <div
        class="flex flex-col gap-8"
        x-cloak
        x-data="{
            showRecoveryInput: @js($errors->has('recovery_code')),
            code: '',
            recovery_code: '',
            init() {
                this.focusActiveInput();
            },
            focusActiveInput() {
                this.$nextTick(() => {
                    const input = this.showRecoveryInput ? this.$refs.recovery_code : this.$refs.code;
                    input?.focus();
                });
            },
            onCodeInput(event) {
                this.code = event.target.value.replace(/\D/g, '').slice(0, 6);
                event.target.value = this.code;
            },
            toggleInput() {
                this.showRecoveryInput = !this.showRecoveryInput;
                this.code = '';
                this.recovery_code = '';
                this.focusActiveInput();
            },
        }"
    >
        <div x-show="!showRecoveryInput">
            <x-auth.heading
                :title="__('auth.two_factor_title')"
                :description="__('auth.two_factor_description')"
            />
        </div>

        <div x-show="showRecoveryInput">
            <x-auth.heading
                :title="__('auth.recovery_title')"
                :description="__('auth.recovery_description')"
            />
        </div>

        <form method="POST" action="{{ route('two-factor.login.store') }}" class="flex flex-col gap-5">
            @csrf

            {{-- One input instead of six: paste, autofill and screen readers work natively. --}}
            <div x-show="!showRecoveryInput" class="space-y-1.5 text-left">
                <label for="auth-code" class="block text-sm font-medium text-text">
                    {{ __('auth.otp_label') }}
                </label>
                <input
                    id="auth-code"
                    type="text"
                    name="code"
                    x-ref="code"
                    :value="code"
                    @input="onCodeInput($event)"
                    x-bind:required="!showRecoveryInput"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    spellcheck="false"
                    @error('code') aria-invalid="true" aria-describedby="auth-code-error" @enderror
                    class="h-14 w-full rounded-md border bg-bg px-4 font-mono text-2xl font-semibold tracking-[0.4em] text-text tabular-nums transition-colors duration-100 hover:border-text-muted focus:border-primary {{ $errors->has('code') ? 'border-danger' : 'border-border' }}"
                />

                @error('code')
                    <p id="auth-code-error" class="text-xs font-medium text-danger" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div x-show="showRecoveryInput" class="space-y-1.5 text-left">
                <label for="auth-recovery-code" class="block text-sm font-medium text-text">
                    {{ __('auth.recovery_label') }}
                </label>
                <input
                    id="auth-recovery-code"
                    type="text"
                    name="recovery_code"
                    x-ref="recovery_code"
                    x-bind:required="showRecoveryInput"
                    autocomplete="one-time-code"
                    placeholder="{{ __('auth.recovery_placeholder') }}"
                    x-model="recovery_code"
                    class="h-12 w-full rounded-md border bg-bg px-4 font-mono text-[15px] text-text placeholder:text-text-muted/70 transition-colors duration-100 hover:border-text-muted focus:border-primary {{ $errors->has('recovery_code') ? 'border-danger' : 'border-border' }}"
                />

                @error('recovery_code')
                    <p class="text-xs font-medium text-danger" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <x-auth.submit>
                {{ __('auth.two_factor_submit') }}
            </x-auth.submit>

            <div class="text-sm">
                <button
                    type="button"
                    class="min-h-8 cursor-pointer font-medium text-text-muted underline-offset-4 transition-colors duration-100 hover:text-primary hover:underline"
                    @click="toggleInput()"
                >
                    <span x-show="!showRecoveryInput">{{ __('auth.use_recovery') }}</span>
                    <span x-show="showRecoveryInput" x-cloak>{{ __('auth.use_otp') }}</span>
                </button>
            </div>
        </form>
    </div>
</x-layouts::auth>
